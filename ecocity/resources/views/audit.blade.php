@extends('layout',['title'=>'Журнал аудита'])
@section('body')
<form class="filters">
<x-field name="user" label="ID пользователя" type="number" :value="request('user')" optional/>
<x-field name="entity" label="Объект" :options="$entities" :value="request('entity')" optional/>
<x-field name="action" label="Действие" :options="$actions" :value="request('action')" optional/>
@include('period')
<button>Найти</button>
</form>
@forelse($items as $a)
<article class="panel">
<small>{{ App\Services\Platform::date($a->created_at) }} · {{ $a->name??'Система' }} {{ $a->user_id }} · {{ $a->ip }}</small>
<h3>{{ $a->action }} · {{ $a->entity }} {{ $a->object_id }}</h3>
<div class="pair"><div>До {{ $a->before_data }}</div><div>После {{ $a->after_data }}</div></div>
</article>
@empty<p>Записей нет.</p>@endforelse
{{ $items->links() }}
@endsection
