<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Http\Requests\ReviewRequest;
use App\Http\Requests\VolunteerRequest;
use App\Services\ApplicationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;

class ApplicationController extends Controller
{
    public function store(VolunteerRequest $r, ApplicationService $service)
    {
        Gate::authorize('guest');
        $key = 'volunteer:'.$r->ip();
        abort_if(RateLimiter::tooManyAttempts($key, config('ecocity.volunteer_form_rate_limit')), 429);
        if ($r->filled('website')) {
            return redirect('/volunteer/thanks')->with('number', random_int(1000, 9999));
        }
        $id = $service->submit($r->applicationData());
        RateLimiter::hit($key, 3600);

        return redirect('/volunteer/thanks')->with('number', $id);
    }

    public function index(FilterRequest $r)
    {
        $q = DB::table('applications as a')->join('directions as d', 'd.id', 'a.direction_id')->select('a.*', 'd.name as direction');
        if ($state = $r->input('state', 'pending')) {
            $q->where('state', $state);
        }
        if ($r->q) {
            $q->where(fn ($s) => $s->where('a.name', 'like', "%$r->q%")->orWhere('email', 'like', "%$r->q%"));
        }

        return view('applications', ['items' => $q->oldest('a.created_at')->orderBy('a.id')->paginate(15)->withQueryString()]);
    }

    public function review(ReviewRequest $r, int $id, ApplicationService $service)
    {
        Gate::authorize('admin');

        return back()->with('ok', $service->decide($id, $r->validated()));
    }
}
