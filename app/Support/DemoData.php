<?php

namespace App\Support;

/**
 * Dummy data for the clickable prototype (no database yet).
 * Each module adds its own section below. Attribute names follow the Database Part 2 data dictionary.
 */
class DemoData
{
    // =====================================================================
    // P001 Account
    // Demo logins (real build seeders): parent  test@example.com / password
    //                                   admin   admin@example.com / password
    // =====================================================================

    public static function parent(): array
    {
        return [
            'parentID' => 1,
            'fullName' => 'Siti Aminah',
            'email' => 'test@example.com',
            'phoneNumber' => '0123456789',
            'consentGiven' => true,
        ];
    }

    public static function admin(): array
    {
        return [
            'adminID' => 1,
            'fullName' => 'NGO Administrator',
            'email' => 'admin@example.com',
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
        return [self::parent()['email'], self::admin()['email']];
    }

    // =====================================================================
    // P002 Screening  - add your demo data here
    // P003 Reporting  - add your demo data here
    // P004 Board      - add your demo data here
    // =====================================================================
}
