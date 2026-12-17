<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TeamMembershipService extends Platform
{
    private function available($team, $user)
    {
        self::check(! $team->ended, 'Команда расформирована.');
        abort_if($user->admin || $user->blocked, 403);
        if ($membership = self::membership($user->id)) {
            self::check(false, __('eco.member', ['team' => $membership->name]));
        }
        $max = config('ecocity.max_team_size');
        self::check(self::members($team->id)->count() < $max, __('eco.full', ['team' => $team->name, 'max' => $max]));
    }

    private function invalidate($query)
    {
        foreach ($query->where('state', 'pending')->lockForUpdate()->get() as $a) {
            DB::table('requests')->where('id', $a->id)->update(['state' => 'void']);
            Journal::tell([$a->user_id], "Заявка №$a->id аннулирована.");
        }
    }

    public function join($team, $user, bool $captain = false)
    {
        $this->available($team, $user);
        $before = self::members($team->id)->count();
        $data = ['user_id' => $user->id, 'team_id' => $team->id, 'captain' => $captain];
        $id = DB::table('memberships')->insertGetId($data);
        RegistrationService::syncTeam($team->id, $before);
        $this->invalidate(DB::table('requests')->where('user_id', $user->id));
        Journal::record('Вступление', 'memberships', $id, [], $data);
    }

    public function save(array $data, ?int $id)
    {
        return DB::transaction(function () use ($data, $id) {
            $user = self::lock('users', auth()->id());
            if ($id) {
                $old = self::lock('teams', $id);
                Gate::authorize('captain', $id);
                DB::table('teams')->where('id', $id)->update($data);
                Journal::record('Редактирование команды', 'teams', $id, array_intersect_key((array) $old, $data), $data);
            } else {
                $id = DB::table('teams')->insertGetId($data);
                $this->join(self::lock('teams', $id), $user, true);
                Journal::record('Создание команды', 'teams', $id, [], $data);
                DB::afterCommit(fn () => Cache::forget('stats'));
            }

            return $id;
        }, 5);
    }

    public function apply(int $id, bool $withdraw)
    {
        DB::transaction(function () use ($id, $withdraw) {
            $user = self::lock('users', auth()->id());
            $team = self::lock('teams', $id);
            $requests = DB::table('requests')->where('team_id', $id)->where('user_id', $user->id);
            $latest = $requests->latest('id')->lockForUpdate()->first();
            if ($withdraw) {
                abort_unless($latest?->state === 'pending', 404);
                $requests->where('id', $latest->id)->update(['state' => 'withdrawn']);

                return;
            }
            $this->available($team, $user);
            self::check($latest?->state !== 'pending', 'Заявка уже на рассмотрении.');
            $rejected = DB::table('requests')->where('user_id', $user->id)->where('team_id', $id)->where('state', 'rejected')->latest('id')->first();
            if ($rejected) {
                $until = now()->parse($rejected->updated_at)->addHours(config('ecocity.reapply_cooldown_hours'));
                self::check(now()->gte($until), __('eco.repeat', ['team' => $team->name, 'datetime' => self::date($until)]));
            }
            DB::table('requests')->insert(['team_id' => $id, 'user_id' => $user->id]);
            Journal::tell(self::members($id)->where('captain', 1)->pluck('user_id'), "Новая заявка от $user->name в «{$team->name}».");
        }, 5);
    }

    public function review(int $teamId, int $id, bool $approve, ?string $comment)
    {
        DB::transaction(function () use ($teamId, $id, $approve, $comment) {
            $team = self::lock('teams', $teamId);
            Gate::authorize('captain', $teamId);
            $a = self::lock('requests', $id);
            abort_unless($a->team_id === $teamId && $a->state === 'pending', 404);
            $user = self::lock('users', $a->user_id);
            DB::table('requests')->where('id', $id)->update(['state' => $approve ? 'approved' : 'rejected', 'comment' => $comment]);
            if ($approve) {
                $this->join($team, $user);
            }
            Journal::tell([$user->id], "Заявка в «{$team->name}» ".($approve ? 'одобрена.' : 'отклонена.')." $comment");
        }, 5);
    }

    public function transfer(int $team, int $user)
    {
        DB::transaction(function () use ($team, $user) {
            self::lock('teams', $team);
            Gate::authorize('captain', $team);
            abort_unless(self::members($team)->where('user_id', $user)->where('captain', 0)->exists(), 404);
            self::members($team)->where('captain', 1)->update(['captain' => false]);
            self::members($team)->where('user_id', $user)->update(['captain' => true]);
            $name = DB::table('users')->where('id', $user)->value('name');
            Journal::tell(self::members($team)->pluck('user_id'), "Новый капитан — $name.");
            Journal::record('Передача капитанства', 'teams', $team, ['captain' => auth()->id()], ['captain' => $user]);
        }, 5);
    }

    public function leave(int $team, int $user, bool $blocking = false)
    {
        DB::transaction(function () use ($team, $user, $blocking) {
            self::lock('users', $user);
            self::lock('teams', $team);
            $member = self::members($team)->where('user_id', $user)->first() ?? abort(404);
            $self = $user === auth()->id();
            if (! $self && ! Gate::allows('admin')) {
                Gate::authorize('captain', $team);
            }
            $before = self::members($team)->count();
            self::check(! $member->captain || $before === 1, __('eco.captain'));
            $reason = match (true) {
                $blocking => 'Заблокирован',$before === 1 => 'Команда расформирована',$self => 'Вышел сам',Gate::allows('admin') => 'Исключён администратором',default => 'Исключён капитаном'
            };
            $changes = ['reason' => $reason, 'ended' => now()];
            DB::table('memberships')->where('id', $member->id)->update($changes);
            RegistrationService::syncTeam($team, $before);
            if ($before === 1) {
                DB::table('teams')->where('id', $team)->update(['ended' => now()]);
                $this->invalidate(DB::table('requests')->where('team_id', $team));
                DB::table('invites')->where('team_id', $team)->update(['revoked' => 1]);
                DB::afterCommit(fn () => Cache::forget('stats'));
            }
            if (! $self) {
                Journal::tell([$user], "Вы исключены из команды. $reason");
            }
            Journal::record('Выход из команды', 'memberships', $member->id, [], $changes);
        }, 5);
    }
}
