<x-field name="name" label="Имя и фамилия" :value="$person->name??''" autocomplete="name"/>
<x-field name="phone" label="Номер телефона" type="tel" placeholder="+7 (701) 123-45-67" :value="isset($person)?App\Services\Platform::phone($person->phone):''"/>
<x-field name="email" label="Электронная почта" type="email" :value="$person->email??''"/>
