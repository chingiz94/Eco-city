<?php

namespace Tests\Feature;

use App\Services\RegistrationService;
use Illuminate\Support\Facades\DB;

class MembershipTest extends PlatformCase
{
    public function test_capacity(): void
    {
        $this->assertSame(12, RegistrationService::seats(1));
        $this->loginAs(6)->post('/events/3/registrations')->assertSessionHasErrors('operation');
        $this->assertSame(8, RegistrationService::seats(3));
    }

    public function test_overlap(): void
    {
        $this->loginAs(1)->post('/events/2/registrations')->assertSessionHasErrors('operation');
    }

    public function test_small_team(): void
    {
        $this->loginAs(26)->post('/events/1/registrations')->assertSessionHasErrors('operation');
    }

    public function test_expired(): void
    {
        DB::table('events')->where('id', 3)->update(['closes' => now()->subMinute()]);
        $this->loginAs(6)->post('/events/3/registrations', ['waiting' => 1])->assertSessionHasErrors('operation');
    }

    public function test_queue_order(): void
    {
        $this->loginAs(6)->post('/events/3/registrations', ['waiting' => 1])->assertSessionHasNoErrors();
        DB::table('registrations')->where('event_id', 3)->where('team_id', 2)->update(['created_at' => now()->subDays(5)]);
        DB::table('events')->where('id', 3)->update(['capacity' => 8]);
        $this->loginAs(13)->delete('/events/3/registrations/4')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('registrations', ['team_id' => 2, 'event_id' => 3, 'state' => 'confirmed']);
        $this->assertDatabaseHas('registrations', ['team_id' => 1, 'event_id' => 3, 'state' => 'waiting']);
    }

    public function test_skip_large_queue_entry(): void
    {
        $this->loginAs(6)->post('/events/3/registrations', ['waiting' => 1]);
        DB::table('registrations')->where('event_id', 3)->where('team_id', 2)->update(['created_at' => now()->subDays(5)]);
        $this->loginAs()->post('/events/3', ['capacity' => 13] + $this->eventData(3))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('registrations', ['team_id' => 2, 'event_id' => 3, 'state' => 'waiting']);
        $this->assertDatabaseHas('registrations', ['team_id' => 1, 'event_id' => 3, 'state' => 'confirmed']);
    }

    public function test_join_rollback(): void
    {
        DB::table('events')->where('id', 1)->update(['capacity' => 12]);
        $this->loginAs(1)->post('/teams/1/requests/2', ['decision' => 'approve'])->assertSessionHasErrors('operation');
        $this->assertDatabaseMissing('memberships', ['active_user' => 28]);
        $this->assertDatabaseHas('requests', ['id' => 2, 'state' => 'pending']);
        $this->assertSame(12, RegistrationService::seats(1));
    }

    public function test_frozen(): void
    {
        $this->loginAs(22)->post('/teams/4/remove/22')->assertSessionHasErrors('operation');
        $this->assertDatabaseHas('memberships', ['active_user' => 22]);
    }

    public function test_captain(): void
    {
        $this->loginAs(1)->post('/teams/1/remove/1')->assertSessionHasErrors('operation');
        $this->loginAs(26)->post('/teams/6/remove/26')->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('teams', ['id' => 6, 'ended' => null]);
    }

    public function test_invite(): void
    {
        $url = '/invite/TESTINVITE000000000000000000000000000000';
        $this->get($url.'2')->assertNotFound()->assertSee(__('eco.invite'));
        $this->get($url.'1')->assertOk();
        $this->post('/register', $this->identity())->assertRedirect($url.'1');
        $this->post($url.'1')->assertRedirect('/teams/2');
        DB::table('invites')->where('id', 1)->update(['uses' => 5]);
        $this->get($url.'1')->assertNotFound();
    }

    public function test_other_requests_void(): void
    {
        $this->loginAs(1)->post('/teams/1/requests/2', ['decision' => 'approve'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('requests', ['id' => 3, 'state' => 'void']);
        $this->assertSame(13, RegistrationService::seats(1));
        $this->assertDatabaseHas('participants', ['registration_id' => 5, 'user_id' => 28]);
    }
}
