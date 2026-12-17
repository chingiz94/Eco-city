@can('volunteer')
@php
$member=App\Services\Platform::membership(auth()->id());
$active=$member?$regs->firstWhere('active_team',$member->team_id):null;
$endpoint='/events/'.$event->id.'/registrations';
$open=$event->state==='open'&&now()->between($event->opens,$event->closes);
@endphp
@if(!$member)<p><a href="/teams">Найти команду →</a></p>
@else
@if($active)
<p>{{ $member->name }} · {{ App\Enums\RegistrationState::from($active->state)->label() }}
@if($active->state==='waiting') · Позиция {{ $waiting->search(fn($i)=>$i->id===$active->id)+1 }}@endif
<br>{{ $people->get($active->id,collect())->contains('user_id',auth()->id())?'Вы в составе заявки.':'Вы не включены в состав.' }}</p>
@if($open&&$member->captain)
<x-action :url="$endpoint.'/'.$active->id" label="Отменить регистрацию">@method('DELETE')</x-action>
@endif
@elseif($open&&$member->captain)
@php($short=App\Services\Platform::members($member->team_id)->count()>$event->free)
<x-action :url="$endpoint" :label="$short?'Встать в лист ожидания':'Зарегистрировать команду'">
<input type="hidden" name="waiting" value="{{ (int)$short }}"></x-action>
@else<p>Команда не зарегистрирована.</p>@endif
@endif
@endcan
