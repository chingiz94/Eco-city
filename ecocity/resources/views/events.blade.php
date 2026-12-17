@extends('layout',['title'=>'Экологические мероприятия'])
@section('body')
<p>Выберите направление и удобную дату. Время указано по Астане.</p>
@can('admin')<p><a class="btn" href="/events/new">Создать мероприятие</a></p>@endcan
<form class="filters">
<x-field name="q" label="Название или адрес" :value="request('q')" optional/>
<x-field name="direction" label="Направление" :options="App\Services\Catalog::directions()" :value="request('direction')" optional/>
<label>Статус<select name="state"><option value="">Все</option>
@foreach(App\Enums\EventState::cases() as $s)
@if($s->value!=='draft'||auth()->user()?->admin)<option value="{{ $s->value }}" @selected(request('state')===$s->value)>{{ $s->label() }}</option>@endif
@endforeach</select></label>
@include('period')
<x-field name="sort" label="Сортировать" :options="['date'=>'По дате','free'=>'По свободным местам']" :value="request('sort','date')" optional/>
<label><input type="checkbox" name="free" value="1" @checked(request('free'))>Только со свободными местами</label>
<button>Найти</button><a href="/events">Сбросить</a>
</form>
<x-cards :events="$events"/>
{{ $events->links() }}
@endsection
