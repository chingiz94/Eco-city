<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Services\Catalog;
use App\Services\Platform;
use Illuminate\Support\Facades\DB;

class SiteController extends Controller
{
    public function home()
    {
        $future = Catalog::events()->whereIn('e.state', ['open', 'closed'])->where('e.starts', '>', now());
        $next = auth()->check() && Platform::membership(auth()->id()) ? (clone $future)->having('mine', 'confirmed')->orderBy('starts')->first() : null;
        $events = $future->orderByRaw("e.state='open' desc")->orderBy('starts')->limit(3)->get();

        return view('welcome', compact('events', 'next'));
    }

    public function about()
    {
        $directions = DB::table('directions as d')->leftJoin('events as e', fn ($join) => $join->on('e.direction_id', 'd.id')->where('e.state', '!=', 'draft'))->groupBy('d.id')->selectRaw('d.*,count(e.id) total')->get();

        return view('about', compact('directions'));
    }

    public function events(FilterRequest $r)
    {
        $q = Catalog::period(Catalog::events(), $r->validated());
        if ($r->filled('q')) {
            $q->where(fn ($s) => $s->where('e.name', 'like', "%$r->q%")->orWhere('address', 'like', "%$r->q%"));
        }
        if ($r->direction) {
            $q->where('direction_id', $r->direction);
        }
        if ($r->state) {
            $q->where('e.state', $r->state);
        }
        if ($r->free) {
            $q->having('free', '>', 0);
        }
        if ($r->sort === 'free') {
            $q->orderByDesc('free');
        }
        $events = $q->orderByRaw('starts >= utc_timestamp() desc, abs(timestampdiff(second,utc_timestamp(),starts))')->orderBy('e.id')->paginate(9)->withQueryString();

        return view('events', compact('events'));
    }

    public function show(int $id)
    {
        $event = Catalog::events()->where('e.id', $id)->first() ?? abort(404);
        $event->image = str_replace('-small.webp', '-large.webp', $event->image);
        $regs = DB::table('registrations as r')->join('teams as t', 't.id', 'r.team_id')->where('event_id', $id)->orderBy('r.created_at')->orderBy('r.id')->get(['r.*', 't.name']);
        $people = DB::table('participants as p')->join('users as u', 'u.id', 'p.user_id')->whereIn('registration_id', $regs->pluck('id'))->get(['p.*', 'u.name'])->groupBy('registration_id');
        $history = DB::table('transitions as t')->leftJoin('users as u', 'u.id', 't.user_id')->where('event_id', $id)->orderByDesc('t.id')->get(['t.*', 'u.name']);

        return view('event', compact('event', 'regs', 'people', 'history'));
    }
}
