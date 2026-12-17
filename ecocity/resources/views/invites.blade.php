<h2>Приглашения</h2>
@if(session('link'))<p role="status">{{ session('link') }}</p>@endif
<x-action :url="$url.'/invites'" label="Создать приглашение"/>
@foreach($invites as $invite)
@php($status=match(true){(bool)$invite->revoked=>'Отозвано',$invite->uses>=$invite->quota=>'Исчерпано',now()->gte($invite->expires)=>'Истекло',default=>'Активно'})
<div class="row panel"><b>{{ $status }}</b>{{ App\Services\Platform::date($invite->created_at) }} — {{ App\Services\Platform::date($invite->expires) }} · {{ $invite->uses }} из {{ $invite->quota }}
@if($status==='Активно')<x-action :url="$url.'/invites/'.$invite->id" label="Отозвать"/>@endif
</div>
@endforeach
