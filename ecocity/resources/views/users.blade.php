@extends('layout',['title'=>'Пользователи'])
@section('body')
<form class="filters">
<x-field name="q" label="Имя, email, телефон" :value="request('q')" optional/>
<x-field name="state" label="Статус" :options="['active'=>'Активен','blocked'=>'Заблокирован']" :value="request('state')" optional/>
<x-field name="team" label="Членство" :options="['yes'=>'В команде','no'=>'Без команды']" :value="request('team')" optional/>
<x-field name="sort" label="Сортировка" :options="['name'=>'Имя А–Я','-name'=>'Имя Я–А','date'=>'Сначала старые','-date'=>'Сначала новые']" :value="request('sort','name')" optional/>
<button>Показать</button>
<a href="{{ url('/users/export.csv').'?'.http_build_query(request()->except('page')) }}">Скачать CSV ↓</a></form>
<div class="scroll"><table><thead><tr><th>Имя</th><th>Контакты</th><th>Команда</th><th>Регистрация</th><th>Статус и действия</th></tr></thead>
<tbody>
@foreach($items as $u)
<tr><td>{{ $u->name }} №{{ $u->id }}</td><td>{{ $u->email }}<br>{{ App\Services\Platform::phone($u->phone) }}</td>
<td>{{ $u->team??'—' }} {{ $u->captain?' · Капитан':'' }}</td><td>{{ App\Services\Platform::date($u->created_at) }}</td>
<td>{{ $u->blocked?'Заблокирован · '.$u->blocked:'Активен' }}
@if(!$u->admin)
@if($u->blocked)<x-action :url="'/users/'.$u->id.'/block'" label="Разблокировать">@method('DELETE')</x-action>
@else<details><summary>Заблокировать</summary>
<x-action :url="'/users/'.$u->id.'/block'" label="Заблокировать"><x-field name="reason" :id="'reason'.$u->id" label="Причина"/></x-action></details>@endif
@endif</td></tr>
@endforeach
</tbody></table></div>{{ $items->links() }}
@endsection
