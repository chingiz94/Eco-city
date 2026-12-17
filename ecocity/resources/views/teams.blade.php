@extends('layout',['title'=>'Команды'])
@section('body')
@if(!$mine&&!auth()->user()->admin)<p><a href="/teams/new" class="btn">Создать команду</a></p>@endif
<form class="filters">
<x-field label="Название" name="q" optional :value="request('q')"/>
<x-field label="Сортировка" name="sort" :value="request('sort','name')" :options="['name'=>'По названию','size'=>'По числу участников']" optional/>
<label><input type="checkbox" name="free" value="1" @checked(request('free'))>Есть места</label>
@can('admin')<label><input name="ended" type="checkbox" value="1" @checked(request('ended'))>Включить расформированные</label>@endcan
<button>Найти</button>
</form>
<div class="grid">
@forelse($teams as $t)
<article class="panel"><img src="/icons/team.svg" width="42" alt="">
<h3><a href="/teams/{{ $t->id }}">{{ $t->name }} →</a></h3>
<p>{{ $t->ended?'Расформирована':'Капитан · '.$t->leader }}</p>
<span class="badge">Участники · {{ $t->size }}</span> Акции · {{ $t->events }}</article>
@empty<p>Команд не найдено.</p>@endforelse</div>
{{ $teams->links() }}
@endsection
