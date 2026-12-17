@extends('layout',['title'=>'Отчёты'])
@section('body')
<form class="filters">@include('period')<button>Сформировать</button></form>
<div class="scroll"><table><thead><tr>
@foreach(['Направление','Черновики','Открыто','Закрыто','Завершено','Отменено','Команды','Люди','Заполнение, %','Явка, %'] as $h)<th>{{ $h }}</th>@endforeach
</tr></thead><tbody>
@foreach($rows as $row)
<tr><td>{{ $row->name }}</td>
@foreach(['drafts','opened','closed','done','cancelled','teams','users','occupancy','attendance'] as $field)
<td>{{ $row->$field??($field==='attendance'?'—':0) }}</td>
@endforeach
</tr>
@endforeach
</tbody></table></div>
<div class="pair"><section>
<h2>Топ-10 волонтёров</h2><ol>@foreach($top as $person)<li>{{ $person->name }} · {{ $person->total }}</li>@endforeach</ol></section>
<section><h2>По мероприятиям</h2>
@foreach($events as $e)<p><a href="/reports/events/{{ $e->id }}">{{ $e->name }} →</a></p>@endforeach
{{ $events->links() }}</section></div>
@endsection
