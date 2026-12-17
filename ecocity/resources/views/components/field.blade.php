@props(['name','label','type'=>'text','value'=>'','options'=>null,'optional'=>false,'id'=>null])
@php
$id=$id??$name;
$val=$type==='password'?'':old($name,$value);
if(!is_scalar($val))$val='';
@endphp
<label for="{{ $id }}">{{ $label }}
@if($options!==null)
<select id="{{ $id }}" name="{{ $name }}" aria-describedby="{{ $id }}-err" @required(!$optional)>
<option value="">Выберите</option>
@foreach($options as $key=>$text)<option value="{{ $key }}" @selected((string)$key===(string)$val)>{{ $text }}</option>@endforeach
</select>
@elseif($type==='textarea')
<textarea id="{{ $id }}" name="{{ $name }}" aria-describedby="{{ $id }}-err" @required(!$optional) {{ $attributes }}>{{ $val }}</textarea>
@else
<input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $val }}" aria-describedby="{{ $id }}-err" @required(!$optional) {{ $attributes }}>
@endif
<small id="{{ $id }}-err" class="error">{{ $errors->first($name) }}</small></label>
