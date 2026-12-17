@props(['events'])
<div class="grid">
@forelse($events as $e)
<article class="card">
<div class="photo"><img src="{{ $e->image }}" width="400" height="225" alt=""><span class="badge">{{ App\Enums\EventState::from($e->state)->label() }}</span></div>
<div class="copy">
<strong class="eyebrow">{{ $e->direction }}</strong>
<h3><a href="/events/{{ $e->id }}">{{ $e->name }}</a></h3>
<div class="detail"><img src="/icons/calendar.svg" alt="">{{ App\Services\Platform::date($e->starts) }} – {{ App\Services\Platform::date($e->ends,'H:i') }}</div>
<div class="detail"><img src="/icons/location.svg" alt="">{{ $e->address }}</div>
<p>{{ Str::limit($e->description,197) }}</p>
@if(isset($e->mine))<p>Моя команда · {{ App\Enums\RegistrationState::from($e->mine)->label() }}</p>@endif
<div class="row bottom"><span>Занято {{ $e->used }}, свободно {{ $e->free }}</span><a href="/events/{{ $e->id }}">Подробнее →</a></div>
</div></article>
@empty<p>Пока нет подходящих мероприятий.</p>@endforelse
</div>
