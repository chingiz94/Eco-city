<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdministrationTest extends PlatformCase
{
    public function test_report_and_filtered_export(): void
    {
        $this->loginAs()->get('/reports')->assertOk()->assertSee('83.3');
        $this->get('/reports/events/5')->assertOk()->assertSee('Присутствовали 10');
        $csv = $this->get('/reports/events/5.csv')->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertSame(10, substr_count($csv, 'Присутствовал'));
        $users = $this->get('/users/export.csv?state=blocked')->assertOk()->streamedContent();
        $this->assertStringContainsString('user30@ecocity.wsk', $users);
        $this->assertStringNotContainsString('user01@ecocity.wsk', $users);
    }

    public function test_image_sizes_and_removal(): void
    {
        Storage::fake('public');
        $this->loginAs()->post('/events/3', ['image' => UploadedFile::fake()->image('tree.png', 900, 700)] + $this->eventData(3))->assertRedirect('/events/3');
        $path = DB::table('events')->where('id', 3)->value('picture');
        foreach (['small' => [400, 225], 'large' => [1200, 675]] as $suffix => $size) {
            $file = "$path-$suffix.webp";
            $this->assertSame($size, array_slice(getimagesize(Storage::disk('public')->path($file)), 0, 2));
        }
        $this->post('/events/3', ['remove' => 1] + $this->eventData(3))->assertRedirect('/events/3');
        Storage::disk('public')->assertMissing("$path-large.webp");
    }

    public function test_blocking_obeys_team_rules(): void
    {
        $this->loginAs()->post('/users/22/block', ['reason' => 'Нарушение'])->assertSessionHasErrors('operation');
        $this->assertDatabaseHas('users', ['id' => 22, 'blocked' => null]);
        $this->post('/users/1/block', ['reason' => 'Нарушение'])->assertSessionHasErrors('operation');
        $this->post('/users/32/block', ['reason' => 'Нарушение'])->assertForbidden();
    }

    public function test_join_cooldown(): void
    {
        $this->loginAs(29)->post('/teams/2/requests')->assertSessionHasErrors('operation');
    }

    public function test_form_rate_limit_and_pending_email(): void
    {
        $data = ['direction_id' => 1, 'availability' => ['Выходные дни'], 'format' => 'solo', 'team' => 'Не сохранять', 'consent' => '1'] + $this->identity();
        $this->post('/volunteer', $data)->assertRedirect('/volunteer/thanks');
        $this->assertDatabaseHas('applications', ['email' => $data['email'], 'team' => null]);
        $this->post('/volunteer', $data)->assertSessionHasErrors('email');
        for ($i = 1; $i <= 2; $i++) {
            $this->post('/volunteer', ['email' => "new$i@example.org"] + $data)->assertRedirect('/volunteer/thanks');
        }
        $this->post('/volunteer', $data)->assertStatus(429);
    }

    public function test_reopen_requires_extension(): void
    {
        $this->loginAs()->post('/events/1/status', ['state' => 'closed'])->assertRedirect();
        $this->post('/events/1/status', ['state' => 'open'])->assertSessionHasErrors('operation');
        $this->post('/events/1', ['closes' => now('Asia/Almaty')->addDays(6)->format('Y-m-d\TH:i')] + $this->eventData(1))->assertRedirect('/events/1');
        $this->post('/events/1/status', ['state' => 'open'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('events', ['id' => 1, 'state' => 'open']);
    }

    public function test_member_cannot_cancel_other_team(): void
    {
        $this->loginAs(1)->delete('/events/1/registrations/2')->assertForbidden();
        $this->loginAs(2)->post('/teams/1/requests/2', ['decision' => 'approve'])->assertForbidden();
    }

    public function test_old_attendance_read_only(): void
    {
        $this->loginAs()->post('/events/5/attendance')->assertSessionHasErrors('operation');
        $this->assertSame(10, DB::table('participants')->where('present', 1)->count());
    }

    public function test_candidates_can_create_teams_and_hand_over(): void
    {
        $this->loginAs(27)->post('/teams', ['name' => '  Новая   команда '])->assertRedirect('/teams/8');
        $this->loginAs(28)->post('/teams', ['name' => 'НОВАЯ КОМАНДА'])->assertSessionHasErrors('name');
        $this->loginAs(1)->post('/teams/1/transfer/2', ['current_password' => 'userpass1'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('memberships', ['leader' => 1, 'user_id' => 2]);
    }
}
