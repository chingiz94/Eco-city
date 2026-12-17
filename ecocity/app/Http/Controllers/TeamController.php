<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Http\Requests\TeamRequest;
use App\Services\Platform;
use App\Services\TeamMembershipService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class TeamController extends Controller
{
    public function __construct(private TeamMembershipService $service) {}

    public function index(FilterRequest $r)
    {
        $q = DB::table('teams as t')->leftJoin('memberships as m', 'm.leader', 't.id')->leftJoin('users as u', 'u.id', 'm.user_id')->select('t.*', 'u.name as leader')->selectSub(DB::table('memberships')->selectRaw('count(*)')->whereColumn('team_id', 't.id')->whereNull('ended'), 'size')->selectSub(DB::table('registrations')->selectRaw('count(*)')->whereColumn('team_id', 't.id')->where('state', 'confirmed'), 'events');
        if (! $r->user()->admin || ! $r->ended) {
            $q->whereNull('t.ended');
        }
        if ($r->q) {
            $q->where('t.name', 'like', "%$r->q%");
        }
        if ($r->free) {
            $q->having('size', '<', config('ecocity.max_team_size'))->whereNull('t.ended');
        }
        if ($r->sort === 'size') {
            $q->orderByDesc('size');
        }

        return view('teams', ['teams' => $q->orderBy('t.name')->paginate(12)->withQueryString(), 'mine' => Platform::membership(auth()->id())]);
    }

    public function show(int $id)
    {
        $team = DB::table('teams')->find($id) ?? abort(404);
        $admin = Gate::allows('admin');
        abort_if($team->ended && ! $admin, 404);
        $members = DB::table('memberships as m')->join('users as u', 'u.id', 'm.user_id')->where('team_id', $id)->when(! $admin, fn ($q) => $q->whereNull('ended'))->orderByDesc('captain')->get(['m.*', 'u.name']);
        $mine = Platform::membership(auth()->id());
        $captain = Gate::allows('captain', $id);
        $requests = DB::table('requests as r')->join('users as u', 'u.id', 'r.user_id')->where('team_id', $id)->where('state', 'pending')->when(! $captain, fn ($q) => $q->where('user_id', auth()->id()))->get(['r.*', 'u.name']);
        $regs = DB::table('registrations as r')->join('events as e', 'e.id', 'r.event_id')->where('team_id', $id)->when(! $admin, fn ($q) => $q->whereNotNull('active_team'))->get(['r.*', 'e.name']);
        $invites = $captain ? DB::table('invites')->where('team_id', $id)->latest()->get() : [];

        return view('team', compact('team', 'members', 'mine', 'captain', 'requests', 'regs', 'invites', 'admin'));
    }

    public function form(?int $id = null)
    {
        Gate::authorize('volunteer');
        if ($id) {
            Gate::authorize('captain', $id);
        } elseif (Platform::membership(auth()->id())) {
            return redirect('/teams')->withErrors(['team' => 'Вы уже в команде.']);
        }

        return view('team-form', ['team' => $id ? DB::table('teams')->find($id) : null]);
    }

    public function save(TeamRequest $r, ?int $id = null)
    {
        Gate::authorize('volunteer');
        if ($id) {
            Gate::authorize('captain', $id);
        }

        return redirect('/teams/'.$this->service->save($r->validated(), $id))->with('ok', 'Команда сохранена.');
    }

    public function apply(int $id)
    {
        Gate::authorize('volunteer');
        $this->service->apply($id, request()->isMethod('delete'));

        return back()->with('ok', 'Статус заявки обновлён.');
    }

    public function review(TeamRequest $r, int $id, int $item)
    {
        Gate::authorize('captain', $id);
        $this->service->review($id, $item, $r->decision === 'approve', $r->comment);

        return back()->with('ok', 'Заявка рассмотрена.');
    }

    public function transfer(TeamRequest $r, int $id, int $user)
    {
        Gate::authorize('captain', $id);
        $this->service->transfer($id, $user);

        return back()->with('ok', 'Права капитана переданы.');
    }

    public function remove(int $id, int $user)
    {
        Gate::authorize('account');
        $this->service->leave($id, $user);

        return redirect($user === auth()->id() ? '/teams' : "/teams/$id")->with('ok', 'Участие завершено.');
    }
}
