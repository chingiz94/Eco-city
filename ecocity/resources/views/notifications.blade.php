@extends('layout',['title'=>'Уведомления'])
@section('body')
<x-action url="/notifications/read" label="Прочитать все"/>
<hr>
@forelse($items as $notice)
<article class="panel">
<small>{{ App\Services\Platform::date($notice->created_at) }}</small>
@if(!$notice->seen)<span class="badge">Новое</span>@endif
<p class="text">{{ $notice->message }}</p>
@if(!$notice->seen)<x-action :url="'/notifications/read/'.$notice->id" label="Отметить прочитанным"/>@endif
</article>
@empty<p>Уведомлений пока нет.</p>@endforelse
{{ $items->links() }}
@endsection
