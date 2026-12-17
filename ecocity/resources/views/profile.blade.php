@extends('layout',['title'=>'Мой профиль'])
@section('body')
<div class="pair">
<form method="post" class="panel stack">@csrf
@include('identity',['person'=>auth()->user()])
<button>Сохранить</button><a href="/profile/password">Изменить пароль</a>
</form>
<div class="panel">
Регистрация {{ App\Services\Platform::date(auth()->user()->created_at) }}
@if($team)<p><a href="/teams/{{ $team->team_id }}">{{ $team->name }}</a> {{ $team->captain?' · Капитан':'' }}</p>@endif
@if($preferences)<p>{{ $preferences->name }} · {{ implode(', ',json_decode($preferences->availability)) }}</p>@endif
<h2>Мои мероприятия</h2>
@forelse($events as $event)
<p><a href="/events/{{ $event->id }}">{{ $event->name }}</a><br>{{ App\Services\Platform::date($event->starts) }} · {{ $event->state==='done'?($event->present?'Присутствовал':'Отсутствовал'):'Предстоит' }}</p>
@empty<p>Вы пока не участвовали в мероприятиях.</p>@endforelse
</div></div>
@endsection
