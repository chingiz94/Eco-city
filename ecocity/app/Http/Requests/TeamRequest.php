<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('name'))) {
            $this->merge(['name' => Str::squish($this->string('name'))]);
        }
    }

    public function rules(): array
    {
        if ($this->is('*/transfer/*')) {
            return ['current_password' => 'required|current_password'];
        }
        if ($this->is('*/requests/*')) {
            return ['decision' => 'required|in:approve,reject', 'comment' => 'nullable|string|max:1000'];
        }

        return ['name' => ['required', 'string', 'min:3', 'max:50', Rule::unique('teams', 'active_name')->ignore((int) $this->route('id'))], 'description' => 'nullable|string|max:2000'];
    }
}
