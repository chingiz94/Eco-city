<?php

namespace App\Http\Controllers;

use App\Enums\EventState;
use App\Http\Requests\StatusRequest;
use App\Services\EventStatusService;
use Illuminate\Support\Facades\Gate;

class StatusController extends Controller
{
    public function update(StatusRequest $r, int $id, EventStatusService $service)
    {
        Gate::authorize('admin');
        if ($r->is('*/attendance')) {
            $service->attendance($id, $r->validated('present', []));
        } else {
            $service->change($id, EventState::from($r->state), $r->comment);
        }

        return back()->with('ok', 'Изменения сохранены.');
    }
}
