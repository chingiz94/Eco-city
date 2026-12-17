<?php

namespace App\Http\Requests;

use App\Enums\EventState;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StatusRequest extends FormRequest
{
    public function rules(): array
    {
        return $this->is('*/attendance') ? ['present' => 'sometimes|array', 'present.*' => 'integer|distinct'] : ['state' => ['required', Rule::enum(EventState::class)], 'comment' => 'nullable|string|max:1000'];
    }
}
