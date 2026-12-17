<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlockRequest extends FormRequest
{
    public function rules(): array
    {
        return ['reason' => $this->isMethod('delete') ? 'prohibited' : 'required|string|max:500'];
    }
}
