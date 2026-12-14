<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

class ParentProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // The login email cannot be changed, so it is not validated here.
    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:100'],
            'phoneNumber' => ['required', 'regex:/^(\+?60|0)1[0-9]{8,9}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phoneNumber.regex' => 'Enter a valid Malaysian mobile number, for example 0123456789.',
        ];
    }
}
