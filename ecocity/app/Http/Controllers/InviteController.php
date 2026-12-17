<?php

namespace App\Http\Controllers;

use App\Services\Platform;
use App\Services\TeamMembershipService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class InviteController extends Controller
{
    public function create(int $id)
    {
        Gate::authorize('captain', $id);
        $token = bin2hex(random_bytes(32));
        DB::transaction(function () use ($id, $token) {
            Platform::lock('teams', $id);
            Gate::authorize('captain', $id);
            DB::table('invites')->insert(['team_id' => $id, 'digest' => hash('sha256', $token), 'expires' => now()->addHours(config('ecocity.invite_ttl_hours')), 'quota' => config('ecocity.invite_max_uses')]);
        });

        return back()->with('link', url('/invite/'.$token))->with('ok', 'Скопируйте ссылку ниже. Она показана один раз.');
    }

    public function revoke(int $id, int $invite)
    {
        Gate::authorize('captain', $id);
        abort_unless(DB::table('invites')->where('team_id', $id)->where('id', $invite)->update(['revoked' => 1]), 404);

        return back()->with('ok', 'Приглашение отозвано.');
    }

    private function find(string $token, bool $lock = false)
    {
        $q = DB::table('invites')->where('digest', hash('sha256', $token))->where('revoked', 0)->where('expires', '>', now())->whereColumn('uses', '<', 'quota');

        return ($lock ? $q->lockForUpdate() : $q)->first() ?? abort(404, __('eco.invite'));
    }

    public function show(string $token)
    {
        abort_if(Gate::allows('admin'), 403);
        $i = $this->find($token);
        if (! auth()->check()) {
            session(['url.intended' => url()->current()]);
        }
        $team = DB::table('teams')->find($i->team_id);
        $size = Platform::members($team->id)->count();
        $captain = Platform::members($team->id)->join('users', 'users.id', 'memberships.user_id')->where('captain', 1)->value('name');

        return view('invite', compact('team', 'size', 'captain'));
    }

    public function accept(string $token, TeamMembershipService $service)
    {
        Gate::authorize('volunteer');
        $id = DB::transaction(function () use ($token, $service) {
            $i = $this->find($token, true);
            $service->join(Platform::lock('teams', $i->team_id), Platform::lock('users', auth()->id()));
            DB::table('invites')->where('id', $i->id)->increment('uses');

            return $i->team_id;
        }, 5);

        return redirect("/teams/$id")->with('ok', 'Вы вступили в команду.');
    }
}
