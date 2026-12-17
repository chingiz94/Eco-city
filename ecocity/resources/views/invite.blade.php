@extends('layout',['title'=>'Приглашение в «'.$team->name.'»'])
@section('body')
<section class="panel">
<p class="text">{{ $team->description }}</p>
<p>Капитан · {{ $captain }} · Участников {{ $size }}</p>
@guest<div class="row"><a class="btn" href="/login">Войти</a><a href="/register">Зарегистрироваться</a></div>
@else<x-action :url="url()->current()" label="Вступить в команду"/>@endguest
</section>
@endsection
