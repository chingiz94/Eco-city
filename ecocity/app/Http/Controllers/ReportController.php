<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterRequest;
use App\Services\Csv;
use App\Services\Journal;
use App\Services\Reports;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(FilterRequest $r, Reports $reports)
    {
        return view('reports', $reports->overview($r->validated()));
    }

    public function show(int $id, Reports $reports)
    {
        $event = DB::table('events')->find($id) ?? abort(404);
        $q = $reports->event($id);
        if (request()->is('*.csv')) {
            Journal::record('Выгрузка отчёта', 'events', $id);

            return Csv::download("event-$id.csv", ['Мероприятие', 'Команда', 'Участник', 'Присутствие'], $q->lazy(), fn ($p) => [$event->name, $p->team, $p->name, $p->mark]);
        }
        $rows = $q->get();

        return view('report', compact('event', 'rows'));
    }
}
