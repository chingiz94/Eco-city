<?php

namespace App\Http\Requests;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class VolunteerRequest extends IdentityRequest
{
    const TIMES = ['Будние дни утром', 'Будние дни вечером', 'Выходные дни'];

    public function rules(): array
    {
        if ($this->filled('website')) {
            return [];
        }

        return parent::rules() + ['format' => 'required|in:solo,team', 'team' => 'exclude_unless:format,team|required|string|max:50', 'direction_id' => 'required|integer|exists:directions,id', 'availability' => 'required|array|min:1', 'availability.*' => [Rule::in(self::TIMES)], 'comment' => 'nullable|string|max:1000', 'consent' => 'accepted'];
    }

    public function applicationData(): array
    {
        $data = $this->safe()->except(['consent', 'format']);
        $data['availability'] = json_encode($data['availability']);
        if (isset($data['team'])) {
            $data['team'] = Str::squish($data['team']);
        }

        return $data;
    }
}
