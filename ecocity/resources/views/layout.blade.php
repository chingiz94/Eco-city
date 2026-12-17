<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
@php
$description=$description??($title.' — экологические инициативы и волонтёрские команды Астаны. EcoCity');
$canonical=request()->fullUrlWithoutQuery(request('page')==1?['page']:[]);
$links=['/'=>'Главная','/about'=>'О компании','/events'=>'Мероприятия'];
if(!$me) $links['/volunteer']='Как стать волонтёром';
else {
$links['/teams']='Команды';
if($myTeam) $links['/teams/'.$myTeam->team_id]='Моя команда';
if($me->admin) $links+=['/users'=>'Пользователи','/applications'=>"Заявки волонтёров ($pending)",'/reports'=>'Отчёты','/audit'=>'Журнал'];
$links['/notifications']="Уведомления ($unread)";
$links['/profile']='Профиль';
}
@endphp
<title>{{ $title }} · EcoCity</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ url($cover??'/images/hero.jpg') }}">
<meta property="og:url" content="{{ $canonical }}">
<link rel="icon" href="/logo/ecocity-emblem.svg">
<link rel="stylesheet" href="/site.css">
</head>
<body>
<a class="skip" href="#main">Перейти к содержимому</a>
<header><div class="wrap bar {{ $me?'signed':'' }}">
<a href="/"><img width="151" height="44" alt="EcoCity" src="/logo/ecocity-logo.svg"></a>
<input id="menu" type="checkbox" class="toggle"><label for="menu">☰ Меню</label>
<nav>
@foreach($links as $href=>$label)
<a href="{{ $href }}" @if(request()->is(trim($href,'/')?:'/')||request()->is(trim($href,'/').'/*'))aria-current="page"@endif>{{ $label }}</a>
@endforeach
@guest
<a class="login" href="/login" @if(request()->is('login'))aria-current="page"@endif>Вход</a>
<a class="btn" href="/register" @if(request()->is('register'))aria-current="page"@endif>Регистрация</a>
@else
<x-action url="/logout" label="Выход"/>
@endguest
</nav></div></header>
<main class="wrap" id="main">
@if(session('ok'))<p role="status">{{ session('ok') }}</p>@endif
@if($errors->any())<div role="alert">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@unless(request()->is('/'))<h1>{{ $title }}</h1>@endunless
@yield('body')
</main>
<footer><div class="wrap grid">
<div><img src="/logo/ecocity-logo-white.svg" width="160" alt="EcoCity"><p>© {{ now()->year }} EcoCity</p></div>
<div>Астана, ул. Кенесары, 40, офис 12<br><a href="tel:+77172551234">+7 (7172) 55-12-34</a><br><a href="mailto:info@ecocity.kz">info@ecocity.kz</a></div>
<div><a href="/about">О компании</a> · <a href="/events">Мероприятия</a><br><a href="https://t.me/ecocity">Telegram</a> · <a href="https://instagram.com/ecocity">Instagram</a></div>
</div></footer>
</body></html>
