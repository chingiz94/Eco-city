@extends('layout',['title'=>$team?'Редактирование команды':'Новая команда'])
@section('body')
<form class="panel stack" method="post" action="/teams{{ $team?'/'.$team->id:'' }}">@csrf
<x-field name="name" label="Название" :value="$team->name??''"/>
<x-field name="description" type="textarea" label="Описание" :value="$team->description??''" optional/>
<button>Сохранить</button></form>
@endsection
