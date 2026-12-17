<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class IdentityRequest extends FormRequest
{
    public const PASSWORD = ['required', 'string', 'min:8', 'max:72', 'confirmed', 'regex:/^(?=.*\pL)(?=.*\d).+$/u'];

    protected function prepareForValidation(): void
    {
        if (array_filter($this->only(['name', 'email', 'phone']), 'is_array')) {
            return;
        }
        $phone = preg_replace('/[ \(\)\-]/', '', (string) $this->string('phone'));
        $this->merge(['phone' => preg_replace('/^(?:\+?7|8)(\d{10})$/', '+7$1', $phone), 'name' => Str::squish($this->string('name')), 'email' => Str::lower($this->string('email'))]);
    }

    public function rules(): array
    {
        $id = $this->user()?->id;

        return ['name' => ['required', 'string', 'max:100', 'regex:/^\pL+(?:-\pL+)*(?: \pL+(?:-\pL+)*)+$/u'], 'phone' => ['required', 'string', 'regex:/^\+7\d{10}$/', Rule::unique('users')->ignore($id)], 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($id)]] + ($this->is('register') ? ['password' => self::PASSWORD] : []);
    }

    public function messages(): array
    {
        return ['email.unique' => __('eco.email'), 'name.regex' => 'Укажите имя и фамилию буквами через пробел.', 'phone.regex' => 'Введите телефон в формате +7 (701) 123-45-67.', 'password.regex' => 'Нужны буква и цифра.'];
    }
}
