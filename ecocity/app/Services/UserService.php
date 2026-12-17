<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserService extends Platform
{
    public function query(array $filter)
    {
        $q = DB::table('users as u')->leftJoin('memberships as m', 'm.active_user', 'u.id')->leftJoin('teams as t', 'm.team_id', 't.id')->select('u.id', 'u.name', 'u.email', 'u.phone', 'u.admin', 'u.blocked', 'u.created_at', 'm.captain', 't.name as team');
        if ($term = $filter['q'] ?? null) {
            $number = preg_replace('/\D/', '', $term);
            $number = preg_replace('/^8(\d{10})$/', '7$1', $number);
            $q->where(function ($s) use ($term, $number) {
                $s->where('u.name', 'like', "%$term%")->orWhere('u.email', 'like', "%$term%");
                if ($number !== '') {
                    $s->orWhere('u.phone', 'like', "%$number%");
                }
            });
        }
        if ($state = $filter['state'] ?? null) {
            $q->whereNull('u.blocked', 'and', $state === 'blocked');
        }
        if ($team = $filter['team'] ?? null) {
            $q->whereNull('m.id', 'and', $team === 'yes');
        }
        $sort = $filter['sort'] ?? 'name';

        return $q->orderBy(str_contains($sort, 'date') ? 'u.created_at' : 'u.name', str_starts_with($sort, '-') ? 'desc' : 'asc')->orderBy('u.id');
    }

    public function block(int $id, ?string $reason)
    {
        DB::transaction(function () use ($id, $reason) {
            $user = self::lock('users', $id);
            abort_if($user->admin, 403);
            if ($reason !== null && ($m = self::membership($id))) {
                app(TeamMembershipService::class)->leave($m->team_id, $id, true);
            }
            DB::table('users')->where('id', $id)->update(['blocked' => $reason, 'remember_token' => null]);
            Journal::record($reason === null ? 'Разблокировка' : 'Блокировка', 'users', $id, ['blocked' => $user->blocked], ['blocked' => $reason]);
            DB::afterCommit(fn () => Cache::forget('stats'));
        }, 5);
    }
}
