<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function rules(): array
    {
        return ['decision' => 'required|in:approve,reject', 'reason' => 'exclude_unless:decision,reject|required|string|min:10|max:1000'];
    }
}
