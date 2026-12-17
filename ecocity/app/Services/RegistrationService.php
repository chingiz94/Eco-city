<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class RegistrationService extends Platform
{
    public static function active($team)
    {
        return DB::table('registrations')->where('active_team', $team);
    }

    public static function seats($event)
    {
        return DB::table('registrations as r')->join('participants as p', 'p.registration_id', 'r.id')->where('r.event_id', $event)->where('r.state', 'confirmed')->count();
    }

    public static function window($event)
    {
        self::check($event->state === 'open' && now()->lte($event->closes), __('eco.closed', ['event' => $event->name]));
        self::check(now()->gte($event->opens), __('eco.early', ['event' => $event->name, 'datetime' => self::date($event->opens)]));
    }

    public static function overlap($team, $event)
    {
        return self::active($team)->join('events as e', 'e.id', 'event_id')->where('e.id', '!=', $event->id)->where('e.starts', '<', $event->ends)->where('e.ends', '>', $event->starts)->first(['e.name']);
    }

    public static function snapshot($reg, $ids)
    {
        DB::table('participants')->where('registration_id', $reg)->delete();
        foreach ($ids as $id) {
            DB::table('participants')->insert(['registration_id' => $reg, 'user_id' => $id]);
        }
    }

    public static function change($reg, $state, $reason = null)
    {
        $changes = compact('state', 'reason');
        DB::table('registrations')->where('id', $reg->id)->update($changes);
        Journal::record('Изменение регистрации', 'registrations', $reg->id, ['state' => $reg->state], $changes);
    }

    public static function promote($event): void
    {
        if ($event->state !== 'open' || now()->gt($event->closes) || now()->lt($event->opens)) {
            return;
        }
        $free = $event->capacity - self::seats($event->id);
        $queue = DB::table('registrations')->where('event_id', $event->id)->where('state', 'waiting')->orderBy('created_at')->orderBy('id')->lockForUpdate()->get();
        foreach ($queue as $reg) {
            $ids = self::members($reg->team_id)->pluck('user_id');
            if ($ids->count() > $free || $ids->count() < config('ecocity.min_team_size') || self::overlap($reg->team_id, $event)) {
                continue;
            }
            self::snapshot($reg->id, $ids);
            self::change($reg, 'confirmed');
            $free -= $ids->count();
            Journal::tell($ids, "Из листа ожидания подтверждена регистрация на «{$event->name}».");
        }
    }

    public static function syncTeam($team, $before): void
    {
        $ids = self::members($team)->pluck('user_id');
        $size = $ids->count();
        foreach (self::active($team)->orderBy('event_id')->get() as $item) {
            $e = self::lock('events', $item->event_id);
            $reg = self::lock('registrations', $item->id);
            if (in_array($e->state, ['done', 'cancelled']) || ! $reg->active_team) {
                continue;
            }
            self::check($e->state === 'open' && now()->lte($e->closes), __('eco.frozen', ['event' => $e->name]));
            if (! $size) {
                self::change($reg, 'cancelled');
                self::promote($e);

                continue;
            }
            if ($reg->state === 'confirmed') {
                $min = config('ecocity.min_team_size');
                self::check($size >= $min, __('eco.small', compact('min')));
                $available = $e->capacity - self::seats($e->id);
                $required = $size - $before;
                self::check($available >= $required, __('eco.capacity', ['event' => $e->name] + compact('available', 'required')));
            }
            self::snapshot($reg->id, $ids);
            if ($size < $before) {
                self::promote($e);
            }
        }
    }

    public function register(int $teamId, int $id, bool $waiting)
    {
        return DB::transaction(function () use ($teamId, $id, $waiting) {
            $team = self::lock('teams', $teamId);
            Gate::authorize('captain', $teamId);
            $event = self::lock('events', $id);
            self::window($event);
            $ids = self::members($teamId)->pluck('user_id');
            $required = count($ids);
            $min = config('ecocity.min_team_size');
            self::check($required >= $min, __('eco.small', compact('min')));
            self::check(! self::active($teamId)->where('event_id', $id)->exists(), __('eco.duplicate', ['team' => $team->name]));
            if ($other = self::overlap($teamId, $event)) {
                self::check(false, __('eco.overlap', ['team' => $team->name, 'event' => $other->name]));
            }
            $available = $event->capacity - self::seats($id);
            self::check($waiting || $available >= $required, __('eco.seats', compact('available', 'required')));
            $state = $available >= $required ? 'confirmed' : 'waiting';
            $data = ['team_id' => $teamId, 'event_id' => $id, 'state' => $state];
            $reg = DB::table('registrations')->insertGetId($data);
            self::snapshot($reg, $ids);
            Journal::record('Регистрация команды', 'registrations', $reg, [], $data);
            if ($state === 'confirmed') {
                Journal::tell($ids, "Регистрация на «{$event->name}» подтверждена.");
            }

            return $state;
        }, 5);
    }

    public function cancel(int $id, int $regId, ?string $reason)
    {
        DB::transaction(function () use ($id, $regId, $reason) {
            $team = DB::table('registrations')->where('event_id', $id)->where('id', $regId)->value('team_id') ?? abort(404);
            self::lock('teams', $team);
            $event = self::lock('events', $id);
            $reg = self::lock('registrations', $regId);
            $admin = Gate::allows('admin');
            if (! $admin) {
                Gate::authorize('captain', $team);
                self::window($event);
            }
            self::check($reg->active_team && in_array($event->state, ['open', 'closed']), 'Регистрацию нельзя отменить.');
            self::change($reg, $admin ? 'excluded' : 'cancelled', $reason);
            if ($admin) {
                Journal::tell(self::members($team)->pluck('user_id'), "Команда исключена из «{$event->name}». $reason");
            }
            self::promote($event);
        }, 5);
    }
}
