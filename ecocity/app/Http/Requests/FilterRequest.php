<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterRequest extends FormRequest
{
    public function rules(): array
    {
        return ['from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d', 'direction' => 'nullable|integer', 'user' => 'nullable|integer', 'page' => 'nullable|integer|min:1|max:9999999'] + array_fill_keys(['q', 'state', 'sort', 'team', 'free', 'ended', 'entity', 'action'], 'nullable|string|max:255');
    }
}
