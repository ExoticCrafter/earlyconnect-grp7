<?php

namespace App\Http\Requests\Board;

use Illuminate\Foundation\Http\FormRequest;

class BoardSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'voice' => ['required', 'in:en-GB,ms-MY'],
            'volume' => ['required', 'integer', 'between:0,100'],
        ];
    }
}
