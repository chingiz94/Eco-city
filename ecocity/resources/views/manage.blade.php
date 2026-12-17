<h2>Управление мероприятием</h2>
<div class="row"><a href="/events/{{ $event->id }}/edit">Редактировать</a>
@if($event->state==='draft')<x-action :url="'/events/'.$event->id" label="Удалить черновик">@method('DELETE')</x-action>@endif
</div>
@includeIf('status')
