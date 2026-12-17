@extends('layout',['title'=>'Отчёт · '.$event->name])
@section('body')
<p>Команд {{ $rows->unique('team')->count() }} · Участников {{ $rows->count() }} из {{ $event->capacity }} · Присутствовали {{ $rows->sum('present') }}</p>
<p><a href="/reports/events/{{ $event->id }}.csv">Скачать CSV ↓</a></p>
<div class="scroll"><table><thead><tr><th>Команда</th><th>Участник</th><th>Присутствие</th></tr></thead>
<tbody>@foreach($rows as $person)<tr><td>{{ $person->team }}</td><td>{{ $person->name }}</td><td>{{ $person->mark }}</td></tr>@endforeach</tbody></table></div>
@endsection
