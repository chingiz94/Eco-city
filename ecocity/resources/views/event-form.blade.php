@extends('layout',['title'=>$event?'Изменить «'.$event->name.'»':'Новое мероприятие'])
@section('body')
<form action="/events{{ $event?'/'.$event->id:'' }}" method="post" enctype="multipart/form-data" class="panel stack">@csrf
@if($event)<input type="hidden" name="version" value="{{ $event->version }}">@endif
<x-field name="name" label="Название" :value="$event->name??''"/>
<x-field name="direction_id" label="Направление" :options="App\Services\Catalog::directions()" :value="$event->direction_id??''"/>
<x-field name="description" type="textarea" label="Описание (от 50 символов)" :value="$event->description??''"/>
<x-field name="address" label="Адрес" :value="$event->address??''"/>
<div class="pair">
@foreach(['starts'=>'Начало мероприятия','ends'=>'Окончание мероприятия','opens'=>'Начало регистрации','closes'=>'Конец регистрации'] as $key=>$label)
<x-field :name="$key" :label="$label.' (Астана)'" type="datetime-local" :value="$event?App\Services\Platform::date($event->$key,'Y-m-d\TH:i'):''"/>
@endforeach
<x-field name="capacity" type="number" label="Лимит участников" :value="$event->capacity??''"/>
<x-field name="image" type="file" label="Фото от 800×450, до 2 МБ" optional/>
</div>
@if($event?->picture)<label><input type="checkbox" name="remove" value="1">Удалить изображение</label>@endif
<button>Сохранить</button>
</form>
@endsection
