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
            'icNumber' => '900101-01-1234',
            'citizenship' => 'Malaysian',
            'relationshipToChild' => 'Parent',
            'address' => 'No. 12, Jalan Melati, Taman Universiti',
            'postcode' => '81300',
            'city' => 'Skudai',
            'state' => 'Johor',
            'educationLevel' => "Bachelor's degree",
            'occupation' => 'Teacher',
            'monthlyIncome' => 'RM3,000 - RM3,999',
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

    // =====================================================================
    // P004 Communication Board (UC007, UC008)
    // One board per parent. Prototype: symbols use an emoji instead of an uploaded picture
    // (custom images and voice recording are left out of the prototype, PM decision 15 Dec).
    // Parent/Child Mode is a screen state kept in the session, not board data (DB P2 rule 9).
    // Child Mode exit password (prototype only): 1234
    // =====================================================================

    public static function board(): array
    {
        return [
            'boardID' => 1,
            'parentID' => 1,
            'adminID' => 1,
            'voice' => 'en-GB',   // en-GB (English) | ms-MY (Bahasa Melayu)
            'volume' => 80,       // 0 to 100
        ];
    }

    /** Fixed category order (DB P2 business rule 5). */
    public static function symbolCategories(): array
    {
        return ['How I Feel', 'Needs', 'Activities', 'People'];
    }

    /** Pictures a parent can choose from in the prototype (instead of uploading one). */
    public static function symbolEmojis(): array
    {
        return ['😊', '😢', '😠', '🥱', '😨', '🤩', '🤕', '😌', '🍎', '🥤', '🚽', '🛏️', '🙋', '🤗', '✋',
                '🧸', '🌳', '📖', '🎵', '🎨', '⚽', '👩', '👨', '👵', '👴', '👧', '👦', '🧑‍🏫', '🐱', '🚗'];
    }

    public static function symbols(): array
    {
        $rows = [
            ['How I Feel', 'Happy', '😊', 'I feel happy'],
            ['How I Feel', 'Sad', '😢', 'I feel sad'],
            ['How I Feel', 'Angry', '😠', 'I feel angry'],
            ['How I Feel', 'Tired', '🥱', 'I am tired'],
            ['How I Feel', 'Scared', '😨', 'I feel scared'],
            ['How I Feel', 'Excited', '🤩', 'I am excited'],
            ['How I Feel', 'Hurt', '🤕', 'I am hurt'],
            ['How I Feel', 'Calm', '😌', 'I feel calm'],
            ['Needs', 'Hungry', '🍎', 'I am hungry'],
            ['Needs', 'Thirsty', '🥤', 'I am thirsty'],
            ['Needs', 'Toilet', '🚽', 'I need the toilet'],
            ['Needs', 'Sleep', '🛏️', 'I want to sleep'],
            ['Needs', 'Help', '🙋', 'Help me, please'],
            ['Activities', 'Play', '🧸', 'I want to play'],
            ['Activities', 'Outside', '🌳', 'I want to go outside'],
            ['Activities', 'Book', '📖', 'Read me a book'],
            ['Activities', 'Music', '🎵', 'I want music'],
            ['People', 'Mum', '👩', 'I want Mum'],
            ['People', 'Dad', '👨', 'I want Dad'],
            ['People', 'Teacher', '🧑‍🏫', 'I want my teacher'],
        ];

        $symbols = [];
        foreach ($rows as $i => [$category, $label, $emoji, $speechText]) {
            $symbols[] = [
                'symbolID' => $i + 1,
                'boardID' => 1,
                'label' => $label,
                'imageFile' => null,   // real build: uploaded PNG/JPG
                'emoji' => $emoji,     // prototype stand-in for imageFile
                'category' => $category,
                'speechText' => $speechText,
            ];
        }

        return $symbols;
    }

    public static function childModeExitPassword(): string
    {
        return '1234';
    }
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
