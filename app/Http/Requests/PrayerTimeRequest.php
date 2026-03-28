<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PrayerTimeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'date' => 'nullable|date',
            'timezone' => 'nullable|string', // e.g. 'Asia/Dhaka'

        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}

