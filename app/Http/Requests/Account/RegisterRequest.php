<?php

namespace App\Http\Requests\Account;

use App\Support\Account\AccountDemo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::notIn(AccountDemo::registeredEmails())],
            'phoneNumber' => ['required', 'regex:/^(\+?60|0)1[0-9]{8,9}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'consentGiven' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.not_in' => 'This email is already registered.',
            'phoneNumber.regex' => 'Enter a valid Malaysian mobile number, for example 0123456789.',
            'consentGiven.accepted' => 'You must accept the privacy notice (PDPA) to register.',
        ];
    }
}
