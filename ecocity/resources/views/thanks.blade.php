@extends('layout',['title'=>'Спасибо за заявку!'])
@section('body')
<p>Заявка {{ session('number')?'№'.session('number'):'' }} принята. Ответ придёт по электронной почте.</p>
@endsection
