<?php

namespace Tests\Feature;

use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;

class StatusTest extends PlatformCase
{
    public static function forbidden(): iterable
    {
        foreach ([7 => ['open', 'cancelled'], 1 => ['draft', 'closed', 'cancelled'], 4 => ['open', 'done', 'cancelled'], 5 => [], 6 => []] as $id => $allowed) {
            foreach (array_diff(['draft', 'open', 'closed', 'done', 'cancelled'], $allowed) as $state) {
                yield "$id to $state" => [$id, $state];
            }
        }
    }

    #[DataProvider('forbidden')]
    public function test_transition(int $id, string $state): void
    {
        $this->loginAs()->post("/events/$id/status", ['state' => $state, 'comment' => 'Плохая погода'])->assertSessionHasErrors('operation');
    }

    public function test_early_finish(): void
    {
        $this->loginAs()->post('/events/4/status', ['state' => 'done'])->assertSessionHasErrors('operation');
    }

    public function test_cancel(): void
    {
        Queue::fake();
        $this->loginAs()->post('/events/3/status', ['state' => 'cancelled', 'comment' => 'Штормовое предупреждение'])->assertSessionHasNoErrors();
        $this->assertSame(2, DB::table('registrations')->where('event_id', 3)->where('state', 'aborted')->count());
        Queue::assertPushed(SendQueuedMailable::class, 13);
    }

    public function test_stale_edit(): void
    {
        $form = $this->eventData(3);
        $this->loginAs()->post('/events/3', ['name' => 'Другое название'] + $form)->assertSessionHasNoErrors();
        $this->post('/events/3', $form)->assertSessionHasErrors('operation');
        $this->assertDatabaseHas('events', ['id' => 3, 'name' => 'Другое название', 'version' => 2]);
    }

    public function test_scheduler(): void
    {
        DB::table('events')->where('id', 3)->update(['closes' => now()->subMinute()]);
        $this->artisan('events:close-registrations')->expectsOutput('Закрыто мероприятий: 1')->assertSuccessful();
        $this->assertDatabaseHas('registrations', ['event_id' => 3, 'team_id' => 1, 'state' => 'expired']);
        $this->artisan('events:close-registrations')->expectsOutput('Закрыто мероприятий: 0')->assertSuccessful();
    }
}
