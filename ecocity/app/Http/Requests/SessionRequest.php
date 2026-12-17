<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SessionRequest extends FormRequest
{
    public function rules(): array
    {
        return $this->is('login') ? ['email' => 'required|email|max:255', 'password' => 'required|string', 'remember' => 'sometimes|boolean'] : ['current_password' => 'required|current_password', 'password' => IdentityRequest::PASSWORD];
    }
}
