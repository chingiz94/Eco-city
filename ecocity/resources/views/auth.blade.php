@extends('layout')
@section('body')
<form method="post" class="stack panel short">@csrf
@if(request()->is('login'))
<x-field name="email" type="email" label="Электронная почта"/>
<x-field name="password" type="password" label="Пароль"/>
<label><input type="checkbox" name="remember" value="1">Запомнить меня</label>
<button>Войти</button><a href="/register">Создать аккаунт</a>
@else
@if(request()->is('register'))
@include('identity')
@else
@if(auth()->user()->temporary)<p>Для продолжения замените временный пароль.</p>@endif
<x-field name="current_password" type="password" label="Текущий пароль"/>
@endif
<x-field name="password" type="password" label="Новый пароль (от 8 символов, с буквой и цифрой)"/>
<x-field name="password_confirmation" type="password" label="Повторите пароль"/>
<button>{{ request()->is('register')?'Зарегистрироваться':'Сохранить пароль' }}</button>
@endif
</form>
@endsection
