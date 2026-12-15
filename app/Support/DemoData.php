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

    public static function reminders(): array
    {
        return [
            [
                'reminderID' => 1,
                'parentID' => 1,
                'childID' => 1,
                'childName' => 'Aiman Hakimi',
                'reminderType' => 'Re-screening',
                'isEnabled' => true,
                'dueDate' => '2026-12-20',
                'reminderTime' => '09:00',
                'method' => 'email',
                'sentAt' => null,
            ],
            [
                'reminderID' => 2,
                'parentID' => 1,
                'childID' => 1,
                'childName' => 'Aiman Hakimi',
                'reminderType' => 'Follow-up',
                'isEnabled' => true,
                'dueDate' => '2026-12-14',
                'reminderTime' => '10:30',
                'method' => 'in-app',
                'sentAt' => null,
            ],
            [
                'reminderID' => 3,
                'parentID' => 1,
                'childID' => 2,
                'childName' => 'Siti Sara',
                'reminderType' => 'Incomplete Screening',
                'isEnabled' => false,
                'dueDate' => '2026-12-28',
                'reminderTime' => '08:30',
                'method' => 'in-app',
                'sentAt' => null,
            ],
        ];
    }

    public static function reportingStats(): array
    {
        return [
            'accuracyIncrease' => '15%',
            'todayRecords' => 11,
            'highModerateRatio' => '78%',
            'quarterGoal' => 84,
            'unreadTickets' => 2,
            'clients' => [
                ['name' => 'Ismail Hashim', 'location' => 'Pasir Gudang, Johor', 'highlighted' => false],
                ['name' => 'Ahmad Zaimi', 'location' => 'Skudai, Johor', 'highlighted' => true],
                ['name' => 'Tan Chia Wei', 'location' => 'Kulai, Johor', 'highlighted' => false],
                ['name' => 'Mohd Nasir', 'location' => 'Kota Bharu, Kelantan', 'highlighted' => false],
            ],
            'topStates' => [
                ['state' => 'SELANGOR', 'count' => 291, 'percent' => 95],
                ['state' => 'JOHOR', 'count' => 248, 'percent' => 82],
                ['state' => 'KELANTAN', 'count' => 191, 'percent' => 64],
                ['state' => 'SABAH', 'count' => 130, 'percent' => 45],
            ],
            'contacts' => [
                'MERS 999',
                'Talian Kasih 15999',
                'Hospital Bahagia Ulu Kinta',
                'Klinik Kesihatan Taman Universiti',
            ],
        ];
    }

    public static function screeningRecords(): array
    {
        return [
            ['screeningID' => 101, 'date' => '01/11/2026', 'child' => 'Safwan', 'family' => 'Ahmad Zaimi', 'time' => '07:30 pm', 'totalScore' => 5, 'riskLevel' => 'Moderate'],
            ['screeningID' => 102, 'date' => '01/11/2026', 'child' => 'Jamal', 'family' => 'Zakwan Hisham', 'time' => '09:31 pm', 'totalScore' => 1, 'riskLevel' => 'Low'],
            ['screeningID' => 103, 'date' => '02/11/2026', 'child' => 'Mei Ting', 'family' => 'Tan Chia Wei', 'time' => '10:15 am', 'totalScore' => 11, 'riskLevel' => 'High'],
            ['screeningID' => 104, 'date' => '02/11/2026', 'child' => 'Thisha', 'family' => 'Loganathan', 'time' => '11:45 am', 'totalScore' => 4, 'riskLevel' => 'Moderate'],
            ['screeningID' => 105, 'date' => '03/11/2026', 'child' => 'Aiman', 'family' => 'Mohd Nasir', 'time' => '02:30 pm', 'totalScore' => 0, 'riskLevel' => 'Low'],
            ['screeningID' => 106, 'date' => '03/11/2026', 'child' => 'Jun Jie', 'family' => 'Ng Kok Keong', 'time' => '04:00 pm', 'totalScore' => 9, 'riskLevel' => 'High'],
            ['screeningID' => 107, 'date' => '04/11/2026', 'child' => 'Kavitha', 'family' => 'Ramanathan', 'time' => '05:15 pm', 'totalScore' => 2, 'riskLevel' => 'Low'],
        ];
    }
    // =====================================================================
    // P002 Screening  - add your demo data here
    // P004 Board      - add your demo data here
    // =====================================================================
}
class DemoData
{
    public static function children()
    {
        return [
            [
                'childID' => 1,
                'fullName' => 'Aisyah'
            ]
        ];
    }

    public static function screeningQuestions()
    {
        $questions = [];

        for ($i = 1; $i <= 20; $i++) {

            $questions[] = [
                'questionID' => $i,
                'questionText' => "Placeholder Question {$i}"
            ];
        }

        return $questions;
    }

    public static function screeningHistory()
    {
        return [
            [
                'screeningID' => 1,
                'date' => '2026-12-01',
                'score' => 2,
                'risk' => 'Low'
            ]
        ];
    }
}
