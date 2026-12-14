<?php

namespace App\Support\Account;

/**
 * Dummy data for the P001 prototype (no database yet).
 * Attribute names follow the Database Part 2 data dictionary.
 */
class AccountDemo
{
    public static function parent(): array
    {
        return [
            'parentID' => 1,
            'fullName' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phoneNumber' => '0123456789',
            'consentGiven' => true,
        ];
    }

    public static function children(): array
    {
        return [
            ['childID' => 1, 'parentID' => 1, 'fullName' => 'Aisyah binti Ahmad', 'gender' => 'Female', 'dateOfBirth' => '2025-03-15'],
            ['childID' => 2, 'parentID' => 1, 'fullName' => 'Hakim bin Ahmad', 'gender' => 'Male', 'dateOfBirth' => '2025-08-02'],
        ];
    }

    /** Emails that are already registered (used by the "unique email" rule). */
    public static function registeredEmails(): array
    {
        return ['siti@example.com', 'admin@example.com'];
    }
}
