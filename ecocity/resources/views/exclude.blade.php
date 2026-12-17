<x-action :url="'/events/'.$event->id.'/registrations/'.$reg->id" label="Исключить команду">@method('DELETE')
<x-field name="reason" label="Причина исключения" :id="'why'.$reg->id"/>
</x-action>
