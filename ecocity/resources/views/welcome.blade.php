@extends('layout',['title'=>'Волонтёры Астаны'])
@section('body')
@php($team=auth()->check()?App\Services\Platform::membership(auth()->id()):null)
<section class="hero">
<div class="eyebrow detail"><img src="/icons/leaf.svg" alt="">Эковолонтёры Астаны</div>
<h1>Сделаем город<br><em>чище вместе</em></h1>
<p>Объединяем жителей Астаны, чтобы убирать парки, очищать берега Есиля и сажать деревья.</p>
<div class="row">
@guest<a class="btn" href="/volunteer">Стать волонтёром &nbsp; →</a>@else
<a class="btn" href="{{ $team?($next?'/events/'.$next->id:'/events'):'/teams' }}">{{ $team?($next?'Ближайшая акция':'Выбрать акцию'):'Найти команду' }} →</a>
@endguest
<a href="/events">Все мероприятия</a></div>
</section>
<div class="row heading"><h2>Ближайшие мероприятия</h2><a href="/events">Смотреть все →</a></div>
<x-cards :events="$events"/>
<x-stats/>
<section class="pair mission"><img src="/images/about-team.jpg" alt="Волонтёры EcoCity в парке">
<div><h2>Наша миссия</h2><p>Мы хотим, чтобы забота о природе стала привычкой. Вместе с соседями возвращаем городу чистые места для прогулок и учимся сокращать количество отходов.</p>
@foreach(['team'=>'Знакомьтесь с людьми из своего района','sprout'=>'Учитесь ухаживать за молодыми деревьями','recycle'=>'Осваивайте раздельный сбор на практике'] as $icon=>$benefit)
<p class="detail"><img src="/icons/{{ $icon }}.svg" alt="">{{ $benefit }}</p>
@endforeach
@guest<a href="/volunteer" class="btn">Стать волонтёром →</a>@endguest
</div></section>
@endsection
