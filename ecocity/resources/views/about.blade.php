@extends('layout',['title'=>'О компании'])
@section('body')
<div class="pair mission"><div><h2>Город, о котором заботятся</h2>
<p>EcoCity организует уборки и посадки деревьев в Астане. Наша цель — сделать участие доступным каждому жителю.</p>
<p>Мы выбираем безопасные участки, выдаём инвентарь и сортируем собранные отходы. Волонтёры помогают заметить проблемы каждого района и возвращаются, чтобы ухаживать за посадками.</p>
<a class="btn" href="{{ auth()->check()?'/events':'/volunteer' }}">Присоединиться →</a></div>
<img src="/images/about-team.jpg" alt="Команда EcoCity"></div>
<h2>Направления работы</h2>
<div class="pair">@foreach($directions as $d)<a class="panel" href="/events?direction={{ $d->id }}">{{ $d->name }} · {{ $d->total }} →</a>@endforeach</div>
<x-stats/>
@endsection
