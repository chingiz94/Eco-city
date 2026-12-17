@extends('layout',['title'=>$team->name])
@section('body')
@php($url='/teams/'.$team->id)
<p class="text">{{ $team->description }}</p>
@if($team->ended)<p>Команда расформирована</p>
@elseif($captain)<a href="{{ $url }}/edit">Редактировать команду</a>
@elseif(!$mine&&!$admin)
<form method="post" action="{{ $url }}/requests">@csrf
@if($requests->count())@method('DELETE')<button>Отозвать заявку</button>@else<button>Подать заявку</button>@endif
</form>
@endif
<h2>Участники и история</h2>
@foreach($members as $member)
<div class="panel">
<strong>{{ $member->name }}</strong> · {{ $member->captain?'Капитан':'Участник' }} с {{ App\Services\Platform::date($member->created_at) }}
@if($member->ended) — {{ App\Services\Platform::date($member->ended) }} · {{ $member->reason }}
@else
@if(($captain&&!$member->captain)||$admin||$member->user_id===auth()->id())
<x-action :url="$url.'/remove/'.$member->user_id" :label="$member->user_id===auth()->id()?'Покинуть команду':'Исключить'"/>
@endif
@if($captain&&!$member->captain)
<details><summary>Передать капитанство</summary>
<x-action :url="$url.'/transfer/'.$member->user_id" label="Передать права">
<x-field label="Ваш пароль" name="current_password" type="password" :id="'pw'.$member->id"/>
</x-action></details>
@endif
@endif
</div>
@endforeach
<h2>Мероприятия команды</h2>
@forelse($regs as $reg)<p><a href="/events/{{ $reg->event_id }}">{{ $reg->name }}</a> · {{ App\Enums\RegistrationState::from($reg->state)->label() }} {{ $reg->reason }}</p>@empty<p>Регистраций нет.</p>@endforelse
@if($captain)
<h2>Заявки на вступление</h2>
@forelse($requests as $req)
<form class="panel row" method="post" action="{{ $url }}/requests/{{ $req->id }}">@csrf
<strong>{{ $req->name }}</strong><button name="decision" value="approve">Одобрить</button>
<x-field label="Комментарий" name="comment" :id="'comment'.$req->id" optional/>
<button name="decision" value="reject">Отклонить</button>
</form>
@empty<p>Новых заявок нет.</p>@endforelse
@includeIf('invites')
@endif
@endsection
