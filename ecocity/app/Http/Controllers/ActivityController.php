<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Services\Catalog;
use App\Services\Journal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ActivityController extends Controller
{
    private function mine()
    {
        return DB::table('notices')->where('user_id', auth()->id());
    }

    public function notifications()
    {
        return view('notifications', ['items' => $this->mine()->latest('id')->paginate(15)]);
    }

    public function read(?int $id = null)
    {
        Gate::authorize('account');
        $q = $this->mine();
        if ($id !== null) {
            abort_unless($q->where('id', $id)->exists(), 404);
        }
        $q->where('seen', 0)->update(['seen' => true]);
        if (Gate::allows('admin')) {
            Journal::record('Прочтение', 'notices', $id, ['seen' => 0], ['seen' => 1]);
        }

        return back()->with('ok', 'Прочитано.');
    }

    public function audit(FilterRequest $r)
    {
        $q = Catalog::period(DB::table('audits as a')->leftJoin('users as u', 'u.id', 'a.user_id')->select('a.*', 'u.name'), $r->validated(), 'a.created_at');
        foreach (['entity', 'action'] as $field) {
            if ($r->filled($field)) {
                $q->where($field, $r->$field);
            }
        }
        if ($r->filled('user')) {
            $q->where('a.user_id', $r->user);
        }
        $items = $q->latest('a.id')->paginate(25)->withQueryString();
        $entities = DB::table('audits')->distinct()->pluck('entity', 'entity');
        $actions = DB::table('audits')->distinct()->pluck('action', 'action');

        return view('audit', compact('items', 'entities', 'actions'));
    }
}
