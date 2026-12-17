@extends('layout',['title'=>'Заявки волонтёров'])
@section('body')
<form class="filters"><x-field name="q" label="Имя или email" :value="request('q')" optional/>
<x-field name="state" label="Статус" :value="request('state','pending')" :options="['pending'=>'На рассмотрении','approved'=>'Одобрена','rejected'=>'Отклонена']" optional/>
<button>Показать</button></form>
@forelse($items as $a)
<article class="panel">
<span class="badge">{{ App\Enums\RequestState::from($a->state)->label() }}</span>
<h3>№{{ $a->id }} · {{ $a->name }}</h3>
<p>{{ $a->email }} · {{ App\Services\Platform::phone($a->phone) }} · {{ App\Services\Platform::date($a->created_at) }}</p>
<p>{{ $a->team??'Индивидуально' }} · {{ $a->direction }} · {{ implode(', ',json_decode($a->availability)) }}</p>
<p class="text">{{ $a->comment }} {{ $a->reason }}</p>
@if($a->state==='pending')
<form method="post" class="row" action="/applications/{{ $a->id }}">@csrf
<button name="decision" value="approve">Одобрить</button>
<x-field name="reason" label="Причина отказа (от 10 символов)" :id="'reason'.$a->id" optional/>
<button name="decision" value="reject">Отклонить</button>
</form>
@endif
</article>
@empty<p>Заявок нет.</p>@endforelse
{{ $items->links() }}
@endsection
