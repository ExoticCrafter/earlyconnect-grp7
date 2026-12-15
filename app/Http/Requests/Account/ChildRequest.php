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
            'myKidNumber' => ['nullable', 'regex:/^\d{6}-?\d{2}-?\d{4}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'myKidNumber.regex' => 'Enter a 12-digit MyKid number, for example 230312-01-1234.',
            'dateOfBirth.before_or_equal' => 'The date of birth cannot be in the future.',
        ];
    }
}
