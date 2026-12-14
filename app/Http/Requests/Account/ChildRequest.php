<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

class ChildRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:100'],
            'gender' => ['required', 'in:Male,Female'],
            'dateOfBirth' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'dateOfBirth.before_or_equal' => 'The date of birth cannot be in the future.',
        ];
    }
}
