@php($allowed=App\Services\EventStatusService::allowed($event))
@if($allowed)
<form method="post" class="panel row" action="/events/{{ $event->id }}/status">@csrf
<label>Новый статус<select name="state" required><option value="">Выберите</option>
@foreach($allowed as $next)<option value="{{ $next->value }}">{{ $next->label() }}</option>@endforeach
</select></label>
<x-field name="comment" label="Комментарий или причина отмены" optional/>
<button>Сменить статус</button></form>
@endif
<h3>Регистрации и состав</h3>
@foreach($regs as $reg)
<div class="panel"><b>{{ $reg->name }} · {{ App\Enums\RegistrationState::from($reg->state)->label() }}</b>
<p>{{ $people->get($reg->id,collect())->pluck('name')->implode(', ') }}</p>
<p class="text">{{ $reg->reason }}</p>
@if($reg->active_team&&in_array($event->state,['open','closed']))@includeIf('exclude')@endif
</div>
@endforeach
@if($event->state==='done')
@php($editable=now()->subDays(config('ecocity.attendance_days'))->lte($event->ends))
<form class="panel stack" action="/events/{{ $event->id }}/attendance" method="post">@csrf
<h3>Присутствие</h3>
@foreach($regs->where('state','confirmed') as $reg)
<b>{{ $reg->name }}</b>
@foreach($people->get($reg->id,[]) as $p)
<label><input name="present[]" type="checkbox" value="{{ $p->id }}" @checked($p->present) @disabled(!$editable)>{{ $p->name }}</label>
@endforeach
@endforeach
@if($editable)<button>Сохранить отметки</button>@endif
</form>
@endif
<h3>История статусов</h3>
@foreach($history as $row)
<p>{{ App\Services\Platform::date($row->created_at) }} · {{ $row->name??'Система' }} · {{ App\Enums\EventState::from($row->previous)->label() }} → {{ App\Enums\EventState::from($row->state)->label() }} {{ $row->comment }}</p>
@endforeach
