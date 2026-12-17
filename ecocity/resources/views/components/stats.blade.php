<section class="stats"><h2>EcoCity в цифрах</h2><div class="counts">
@foreach(App\Services\Catalog::stats() as $label=>$n)
<div><strong class="number">{{ $n }}</strong>{{ $label }}</div>
@endforeach
</div></section>
