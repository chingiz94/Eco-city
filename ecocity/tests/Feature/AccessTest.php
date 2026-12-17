<?php

namespace Tests\Feature;

use App\Mail\Letter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class AccessTest extends PlatformCase
{
    public function test_existing_email(): void
    {
        $this->post('/register', ['email' => ' USER01@EcoCity.WSK '] + $this->identity())->assertSessionHasErrors('email');
    }

    public function test_phone_formats(): void
    {
        $this->post('/register', $this->identity())->assertRedirect('/teams');
        $this->assertDatabaseHas('users', ['phone' => '+77011234567']);
        foreach (['87011234567', '7 701 123 45 67', '+77011234567'] as $phone) {
            $this->post('/profile', ['phone' => $phone] + $this->identity())->assertSessionHasNoErrors();
            $this->assertDatabaseHas('users', ['phone' => '+77011234567']);
        }
    }

    public function test_rights(): void
    {
        $this->loginAs(1);
        foreach (['/events/new', '/users', '/audit', '/reports', '/applications'] as $path) {
            $this->get($path)->assertForbidden();
        }
        $this->post('/events/1/status', ['state' => 'closed'])->assertForbidden();
    }

    public function test_draft_hidden(): void
    {
        $this->loginAs(2)->get('/events/7')->assertNotFound();
    }

    public function test_approval(): void
    {
        Mail::fake();
        $this->loginAs()->post('/applications/2', ['decision' => 'approve'])->assertSessionHasNoErrors();
        $id = DB::table('users')->whereEmail('guest1@ecocity.wsk')->value('id');
        $this->assertDatabaseHas('users', ['id' => $id, 'temporary' => 1]);
        $this->assertDatabaseHas('requests', ['team_id' => 4, 'user_id' => $id]);
        Mail::assertSent(Letter::class, fn ($mail) => $mail->hasTo('guest1@ecocity.wsk'));
        $this->post('/applications/2', ['decision' => 'approve'])->assertSessionHasErrors('operation');
        $this->loginAs($id)->get('/teams')->assertRedirect('/profile/password');
    }

    public function test_guest_and_blocked_access(): void
    {
        $this->get('/teams')->assertRedirect('/login');
        $this->post('/login', ['email' => 'user30@ecocity.wsk', 'password' => 'userpass1'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->get('/logout')->assertStatus(405);
    }

    public function test_private_notices(): void
    {
        $this->loginAs(2)->post('/notifications/read/1')->assertNotFound();
    }

    public function test_honeypot(): void
    {
        $this->post('/volunteer', ['website' => 'spam'])->assertRedirect('/volunteer/thanks');
        $this->assertDatabaseCount('applications', 5);
    }

    public function test_public_pages(): void
    {
        $this->get('/events')->assertOk()->assertSee('Занято 12, свободно 8')->assertDontSee('Озеленение школьного двора');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/events/7');
        $this->get('/')->assertHeader('X-Frame-Options', 'DENY');
        $this->loginAs(5)->get('/profile')->assertDontSee('Весенняя уборка набережной');
    }
}
