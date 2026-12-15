<?php

namespace App\Http\Requests\Account;

use Illuminate\Foundation\Http\FormRequest;

// Parent personal information, following the applicant / next-of-kin section (Section A) of the BPPOKU form.
class ParentProfileRequest extends FormRequest
{
    public const CITIZENSHIPS = ['Malaysian', 'Other'];

    public const RELATIONSHIPS = ['Parent', 'Guardian', 'Sibling', 'Other'];

    public const STATES = [
        'Johor', 'Kedah', 'Kelantan', 'Melaka', 'Negeri Sembilan', 'Pahang', 'Perak', 'Perlis', 'Pulau Pinang',
        'Sabah', 'Sarawak', 'Selangor', 'Terengganu', 'W.P. Kuala Lumpur', 'W.P. Labuan', 'W.P. Putrajaya',
    ];

    public const EDUCATION_LEVELS = [
        'None', 'Pre-school', 'Primary school', 'Secondary school', 'Vocational / Technical college',
        'Certificate', 'Diploma', "Bachelor's degree", "Master's degree", 'PhD', 'Other',
    ];

    public const INCOME_BANDS = [
        'Below RM500', 'RM500 - RM999', 'RM1,000 - RM1,999', 'RM2,000 - RM2,999',
        'RM3,000 - RM3,999', 'RM4,000 and above',
    ];

    public function authorize(): bool
    {
        return true;
    }

    // The login email cannot be changed, so it is not validated here.
    public function rules(): array
    {
        return [
            'fullName' => ['required', 'string', 'max:100'],
            'icNumber' => ['required', 'regex:/^\d{6}-?\d{2}-?\d{4}$/'],
            'citizenship' => ['required', 'in:'.implode(',', self::CITIZENSHIPS)],
            'relationshipToChild' => ['required', 'in:'.implode(',', self::RELATIONSHIPS)],
            'phoneNumber' => ['required', 'regex:/^(\+?60|0)1[0-9]{8,9}$/'],
            'address' => ['required', 'string', 'max:255'],
            'postcode' => ['required', 'regex:/^\d{5}$/'],
            'city' => ['required', 'string', 'max:60'],
            'state' => ['required', 'in:'.implode(',', self::STATES)],
            'educationLevel' => ['required', 'in:'.implode(',', self::EDUCATION_LEVELS)],
            'occupation' => ['required', 'string', 'max:100'],
            'monthlyIncome' => ['required', 'in:'.implode(',', self::INCOME_BANDS)],
        ];
    }

    public function messages(): array
    {
        return [
            'icNumber.regex' => 'Enter a 12-digit IC number, for example 900101-01-1234.',
            'phoneNumber.regex' => 'Enter a valid Malaysian mobile number, for example 0123456789.',
            'postcode.regex' => 'The postcode must be 5 digits.',
        ];
    }
}
