<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Platform;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

abstract class PlatformCase extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function loginAs(int $id = 31): static
    {
        return $this->actingAs(User::findOrFail($id));
    }

    protected function identity(): array
    {
        return ['name' => 'Татьяна Ким', 'email' => 'tanya@example.org', 'phone' => '+7 (701) 123-45-67', 'password' => 'pass1234', 'password_confirmation' => 'pass1234'];
    }

    protected function eventData(int $id): array
    {
        $e = (array) DB::table('events')->find($id);
        foreach (['opens', 'closes', 'starts', 'ends'] as $field) {
            $e[$field] = Platform::date($e[$field], 'Y-m-d\TH:i');
        }

        return $e;
    }
}
