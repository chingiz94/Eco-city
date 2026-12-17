<?php

namespace App\Services;

use App\Enums\EventState;
use App\Mail\Cancellation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class EventStatusService extends Platform
{
    public static function allowed($e): array
    {
        return array_filter(EventState::from($e->state)->next(), fn ($next) => match ($next) {
            EventState::Open => now()->lt($e->closes) && ($e->state === 'draft' || (now()->lt($e->starts) && $e->closes > $e->closed_deadline)),
            EventState::Draft => ! DB::table('registrations')->where('event_id', $e->id)->exists(),
            EventState::Done => now()->gte($e->ends),
            default => true
        });
    }

    public function change(int $id, EventState $next, ?string $comment = null, bool $auto = false): bool
    {
        return DB::transaction(function () use ($id, $next, $comment, $auto) {
            $e = self::lock('events', $id);
            if ($auto && ($e->state !== 'open' || now()->lte($e->closes))) {
                return false;
            }
            $old = EventState::from($e->state);
            self::check(in_array($next, self::allowed($e), true), __('eco.transition', ['from' => $old->label(), 'to' => $next->label()]));
            $changes = ['state' => $next->value, 'version' => $e->version + 1];
            $active = DB::table('registrations')->where('event_id', $id)->whereNotNull('active_team')->lockForUpdate()->get();
            if ($next === EventState::Cancelled) {
                self::check(mb_strlen($comment ?? '') >= 10, 'Укажите причину отмены (от 10 символов).');
                $changes['reason'] = $comment;
                $message = "Мероприятие «{$e->name}» отменено. $comment";
                $users = DB::table('participants as p')->join('users as u', 'u.id', 'p.user_id')->whereIn('registration_id', $active->pluck('id'))->pluck('u.email', 'u.id');
                Journal::tell($users->keys(), $message);
                foreach ($users as $email) {
                    Mail::to($email)->queue((new Cancellation('Отмена мероприятия', $message))->afterCommit());
                }
                foreach ($active as $reg) {
                    RegistrationService::change($reg, 'aborted', $comment);
                }
            }
            if ($next === EventState::Closed) {
                $changes['closed_deadline'] = $e->closes;
                foreach ($active->where('state', 'waiting') as $reg) {
                    RegistrationService::change($reg, 'expired');
                    Journal::tell(self::members($reg->team_id)->where('captain', 1)->pluck('user_id'), "Лист ожидания «{$e->name}» истёк.");
                }
            }
            if ($next !== EventState::Cancelled) {
                $ids = DB::table('participants')->whereIn('registration_id', $active->where('state', 'confirmed')->pluck('id'))->pluck('user_id');
                Journal::tell($ids, "«{$e->name}» — ".$next->label());
            }
            DB::table('events')->where('id', $id)->update($changes);
            DB::table('transitions')->insert(['event_id' => $id, 'user_id' => $auto ? null : auth()->id(), 'previous' => $old->value, 'state' => $next->value, 'comment' => $comment]);
            Journal::record('Смена статуса', 'events', $id, array_intersect_key((array) $e, $changes), $changes);
            DB::afterCommit(fn () => Cache::forget('stats'));

            return true;
        }, 5);
    }

    public function attendance(int $id, array $present)
    {
        DB::transaction(function () use ($id, $present) {
            $e = self::lock('events', $id);
            self::check($e->state === 'done' && now()->subDays(config('ecocity.attendance_days'))->lte($e->ends), 'Изменение посещаемости недоступно.');
            $q = DB::table('participants')->whereIn('registration_id', DB::table('registrations')->where('event_id', $id)->where('state', 'confirmed')->select('id'));
            $before = (clone $q)->where('present', 1)->pluck('id')->all();
            self::check(! array_diff($present, $q->pluck('id')->all()), 'Пользователь не входит в снимок.');
            $q->update(['present' => false]);
            $q->whereIn('id', $present)->update(['present' => true]);
            Journal::record('Посещаемость', 'events', $id, ['present' => $before], compact('present'));
            DB::afterCommit(fn () => Cache::forget('stats'));
        });
    }
}
