@extends('layout',['title'=>'Как стать волонтёром'])
@section('body')
<div class="pair mission">
<div><ol><li>Узнайте <a href="/about">о работе EcoCity</a>.</li><li>Отправьте заявку или <a href="/register">зарегистрируйтесь</a>.</li><li>Создайте команду или вступите в одну из существующих.</li><li>Выберите подходящее мероприятие.</li><li>Приходите на акцию вместе с командой.</li></ol>
@auth<p>Вы уже участник сообщества. <a href="/teams">Перейти к командам</a></p>@endauth
</div><img src="/images/volunteer.jpg" alt="Участники экологической акции"></div>
@guest
<h2>Заявка волонтёра</h2>
<form method="post" class="panel stack">@csrf
<div class="grid">@include('identity')</div>
<label class="trap" aria-hidden="true">Сайт<input name="website" tabindex="-1" autocomplete="off"></label>
<a href="/login">Уже есть аккаунт? Войти</a>
<div class="pair">
<fieldset><legend>Формат участия</legend>
@foreach(['solo'=>'Индивидуальное участие','team'=>'Участие в составе команды'] as $key=>$text)
<label><input type="radio" name="format" value="{{ $key }}" required @checked(old('format')===$key) aria-describedby="format-error">{{ $text }}</label>
@endforeach
<small class="error" id="format-error">{{ $errors->first('format') }}</small>
<x-field name="team" label="Название команды при командном участии" optional/>
</fieldset>
<fieldset><legend>Удобное время</legend>
@foreach(App\Http\Requests\VolunteerRequest::TIMES as $time)
<label><input type="checkbox" name="availability[]" value="{{ $time }}" @checked(in_array($time,(array)old('availability',[]))) aria-describedby="time-error">{{ $time }}</label>
@endforeach
<small id="time-error" class="error">{{ $errors->first('availability') }}</small></fieldset>
</div>
<x-field name="direction_id" label="Направление" :options="App\Services\Catalog::directions()"/>
<x-field type="textarea" name="comment" label="Комментарий" optional maxlength="1000"/>
<label><input type="checkbox" required name="consent" value="1" @checked(old('consent')) aria-describedby="consent-error">Соглашаюсь на обработку персональных данных</label>
<small id="consent-error" class="error">{{ $errors->first('consent') }}</small>
<button>Отправить заявку</button>
</form>
@endguest
@endsection
