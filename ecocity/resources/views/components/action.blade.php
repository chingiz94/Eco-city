@props(['url','label'])
<form class="row" action="{{ $url }}" method="post">@csrf
{{ $slot }}<button>{{ $label }}</button></form>
