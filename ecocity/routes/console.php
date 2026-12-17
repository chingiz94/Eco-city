<?php

use App\Enums\EventState;
use App\Services\EventStatusService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('events:close-registrations', function (EventStatusService $service) {
    $count = 0;
    foreach (DB::table('events')->where('state', 'open')->where('closes', '<', now())->lazyById() as $event) {
        if ($service->change($event->id, EventState::Closed, 'Система', true)) {
            $count++;
        }
    }
    $this->info("Закрыто мероприятий: $count");
});
Schedule::command('events:close-registrations')->everyMinute();
