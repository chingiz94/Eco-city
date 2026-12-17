<?php

namespace App\Http\Requests;

use App\Services\Platform;
use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    const DATES = ['starts', 'ends', 'opens', 'closes'];

    public function rules(): array
    {
        $date = 'required|date_format:Y-m-d\TH:i';

        return ['name' => 'required|string|min:5|max:150', 'address' => 'required|string|max:255', 'description' => 'required|string|min:50|max:10000', 'direction_id' => 'required|integer|exists:directions,id', 'capacity' => 'required|integer|min:'.config('ecocity.min_team_size').'|max:1000', 'starts' => $date, 'ends' => $date.'|after:starts', 'opens' => $date, 'closes' => $date.'|after_or_equal:opens|before_or_equal:starts', 'version' => $this->route('id') ? 'required|integer' : 'prohibited', 'image' => 'nullable|file|max:2048|image|mimes:jpg,jpeg,png,webp|dimensions:min_width=800,min_height=450', 'remove' => 'sometimes|boolean'];
    }

    public function after(): array
    {
        return [function ($validator) {
            if (! $validator->errors()->any() && Platform::utc($this->starts)->diffInMinutes(Platform::utc($this->ends)) > 720) {
                $validator->errors()->add('ends', 'Продолжительность не более 12 часов.');
            }
        }];
    }

    public function fields(): array
    {
        $data = $this->safe()->except(['image', 'remove', 'version']);
        foreach (self::DATES as $field) {
            $data[$field] = Platform::utc($data[$field])->toDateTimeString();
        }

        return $data;
    }
}
