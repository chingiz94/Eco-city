@php
$plain=Str::squish(strip_tags($event->description));
$description=mb_strlen($plain)>160?preg_replace('/\s*\S*$/u','',mb_substr($plain,0,159)).'…':$plain;
$state=App\Enums\EventState::from($event->state);
$waiting=$regs->where('state','waiting')->values();
@endphp
@extends('layout',['title'=>$event->name,'cover'=>$event->image,'description'=>$description])
@section('body')
<div class="pair mission">
<img src="{{ $event->image }}" alt="{{ $event->direction }}">
<div><span class="badge">{{ $state->label() }}</span> {{ $event->direction }}
<p class="text">{{ $event->description }}</p>
<p>{{ $event->address }}<br>{{ App\Services\Platform::date($event->starts) }} — {{ App\Services\Platform::date($event->ends) }} · {{ (strtotime($event->ends)-strtotime($event->starts))/60 }} мин.</p>
<p>Регистрация с {{ App\Services\Platform::date($event->opens) }} до {{ App\Services\Platform::date($event->closes) }}</p>
<strong>Занято {{ $event->used }}, свободно {{ $event->free }} · В очереди {{ $waiting->count() }}</strong>
@if($event->reason)<p class="text">Причина отмены — {{ $event->reason }}</p>@endif
@if($event->state==='open'&&now()->lt($event->opens))<p>Регистрация начнётся {{ App\Services\Platform::date($event->opens) }}</p>@endif
@guest<p><a href="/login">Войдите, чтобы зарегистрировать команду →</a></p>@endguest
@includeIf('participate')
</div></div>
<h2>Подтверждённые команды</h2>
@forelse($regs->where('state','confirmed') as $reg)<p>{{ $reg->name }} · {{ $people->get($reg->id,collect())->count() }} чел.</p>@empty<p>Команд пока нет.</p>@endforelse
@can('admin')@includeIf('manage')@endcan
@endsection
