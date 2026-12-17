<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function rules(): array
    {
        if ($this->user()->admin) {
            return ['reason' => 'required|string|max:1000'];
        }

        return ['waiting' => 'sometimes|boolean'];
    }
}
