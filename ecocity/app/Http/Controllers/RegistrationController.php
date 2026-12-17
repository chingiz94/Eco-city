<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationState;
use App\Http\Requests\RegistrationRequest;
use App\Services\Platform;
use App\Services\RegistrationService;
use Illuminate\Support\Facades\Gate;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $r, int $id, RegistrationService $service)
    {
        Gate::authorize('volunteer');
        $team = Platform::membership(auth()->id())?->team_id ?? abort(403);
        Gate::authorize('captain', $team);
        $state = $service->register($team, $id, $r->boolean('waiting'));

        return back()->with('ok', RegistrationState::from($state)->label());
    }

    public function cancel(RegistrationRequest $r, int $id, int $reg, RegistrationService $service)
    {
        Gate::authorize('account');
        $service->cancel($id, $reg, $r->validated('reason'));

        return back()->with('ok', 'Регистрация отменена.');
    }
}
