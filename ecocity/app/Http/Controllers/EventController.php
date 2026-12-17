<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Services\EventEditor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function form(?int $id = null)
    {
        return view('event-form', ['event' => $id ? (DB::table('events')->find($id) ?? abort(404)) : null]);
    }

    public function save(EventRequest $r, EventEditor $editor, ?int $id = null)
    {
        Gate::authorize('admin');
        $id = $editor->save($r, $id);

        return redirect("/events/$id")->with('ok', 'Мероприятие сохранено.');
    }

    public function delete(int $id, EventEditor $editor)
    {
        Gate::authorize('admin');
        $editor->delete($id);

        return redirect('/events')->with('ok', 'Черновик удалён.');
    }
}
