<?php

namespace App\Http\Requests\Board;

use App\Support\DemoData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SymbolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:50'],
            'category' => ['required', Rule::in(DemoData::symbolCategories())],
            'speechText' => ['nullable', 'string', 'max:100'],
            // Prototype: pick an emoji. Real build: 'imageFile' => required, PNG or JPG (DB P2 rule 6).
            'emoji' => ['required', Rule::in(DemoData::symbolEmojis())],
        ];
    }

    public function messages(): array
    {
        return [
            'label.required' => 'Please fill in all fields.',
            'category.required' => 'Please fill in all fields.',
            'emoji.required' => 'Please choose a picture.',
        ];
    }
}
