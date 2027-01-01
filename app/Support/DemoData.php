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
                'childName' => 'Aisyah binti Ahmad',
                'reminderType' => 'Re-screening',
                'isEnabled' => true,
                'dueDate' => now()->addDays(7)->toDateString(),
                'reminderTime' => '09:00',
                'method' => 'email',
                'sentAt' => null,
            ],
            [
                'reminderID' => 2,
                'parentID' => 1,
                'childID' => 2,
                'childName' => 'Hakim bin Ahmad',
                'reminderType' => 'Follow-up',
                'isEnabled' => true,
                'dueDate' => now()->addDays(14)->toDateString(),
                'reminderTime' => '10:30',
                'method' => 'in-app',
                'sentAt' => null,
            ],
            [
                'reminderID' => 3,
                'parentID' => 1,
                'childID' => 2,
                'childName' => 'Hakim bin Ahmad',
                'reminderType' => 'Incomplete Screening',
                'isEnabled' => false,
                'dueDate' => now()->addDays(21)->toDateString(),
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

    public static function therapists(): array
    {
        return [
            ['therapistID' => 1, 'name' => 'Nur Aina Farah', 'specialty' => 'Early childhood support', 'maxActiveCases' => 3],
            ['therapistID' => 2, 'name' => 'Amirul Rahman', 'specialty' => 'Family support', 'maxActiveCases' => 3],
            ['therapistID' => 3, 'name' => 'Lim Wei Lin', 'specialty' => 'Developmental support', 'maxActiveCases' => 2],
        ];
    }

    /**
     * Prototype follow-ups are keyed by screening ID until Phase 1 has child and appointment records.
     *
     * @return array<int, array{therapistID: int|null, appointmentDate: string|null, appointmentTime: string|null, status: string}>
     */
    public static function followUpAppointments(): array
    {
        return [
            101 => [
                'therapistID' => null,
                'appointmentDate' => null,
                'appointmentTime' => null,
                'status' => 'to_contact',
            ],
            103 => [
                'therapistID' => 1,
                'appointmentDate' => now()->addDays(2)->toDateString(),
                'appointmentTime' => '10:00',
                'status' => 'scheduled',
            ],
            104 => [
                'therapistID' => 2,
                'appointmentDate' => null,
                'appointmentTime' => null,
                'status' => 'to_contact',
            ],
            106 => [
                'therapistID' => null,
                'appointmentDate' => null,
                'appointmentTime' => null,
                'status' => 'to_contact',
            ],
        ];
    }

    // =====================================================================
    // P002 Screening  - add your demo data here
        public static function mchatQuestions(): array
    {
        return [
            1 => [
                'text' => 'Sekiranya anda menunding ke arah sesuatu di bilik, adakah anak anda memandang ke arahnya?',
                'example' => '(CONTOHNYA, sekiranya anda menunding ke arah mainan atau haiwan, adakah anak anda memandang ke arah mainan atau haiwan tersebut?)',
                'risk_answer' => 'no',
            ],
            2 => [
                'text' => 'Pernahkah anda terfikir bahawa anak anda mungkin pekak?',
                'example' => '(CONTOHNYA, anak anda tidak bertindak balas apabila dipanggil atau apabila terdapat bunyi kuat?)',
                'risk_answer' => 'yes',
            ],
            3 => [
                'text' => 'Adakah anak anda bermain permainan olok-olok atau pura-pura?',
                'example' => '(CONTOHNYA, pura-pura minum dari cawan kosong, bercakap menggunakan telefon mainan, atau menyuap anak patung?)',
                'risk_answer' => 'no',
            ],
            4 => [
                'text' => 'Adakah anak anda suka memanjat benda-benda?',
                'example' => '(CONTOHNYA, memanjat perabot, alat permainan di taman permainan, atau tangga?)',
                'risk_answer' => 'no',
            ],
            5 => [
                'text' => 'Adakah anak anda membuat pergerakan jari yang luar biasa berhampiran matanya?',
                'example' => '(CONTOHNYA, menggoyangkan jari di hadapan matanya secara berulang kali?)',
                'risk_answer' => 'yes',
            ],
            6 => [
                'text' => 'Adakah anak anda menunding dengan satu jari untuk meminta sesuatu atau mendapatkan pertolongan?',
                'example' => '(CONTOHNYA, menunding ke arah makanan ringan atau mainan yang tidak dapat dicapainya?)',
                'risk_answer' => 'no',
            ],
            7 => [
                'text' => 'Adakah anak anda menunding dengan satu jari untuk menunjukkan sesuatu yang menarik kepada anda?',
                'example' => '(CONTOHNYA, menunding ke arah kapal terbang di langit atau lori besar di jalan raya?)',
                'risk_answer' => 'no',
            ],
            8 => [
                'text' => 'Adakah anak anda berminat dengan kanak-kanak lain?',
                'example' => '(CONTOHNYA, adakah anak anda memerhati kanak-kanak lain, tersenyum kepada mereka, atau pergi ke arah mereka?)',
                'risk_answer' => 'no',
            ],
            9 => [
                'text' => 'Adakah anak anda menunjukkan sesuatu kepada anda dengan membawanya kepada anda atau mengangkatnya untuk anda lihat?',
                'example' => '(CONTOHNYA, menunjukkan sekuntum bunga, haiwan mainan, atau lori mainan—bukan untuk meminta bantuan, hanya untuk berkongsi?)',
                'risk_answer' => 'no',
            ],
            10 => [
                'text' => 'Adakah anak anda bertindak balas apabila anda memanggil namanya?',
                'example' => '(CONTOHNYA, adakah dia mendongak, bercakap atau membebel, atau berhenti melakukan apa yang sedang dibuat apabila anda memanggil namanya?)',
                'risk_answer' => 'no',
            ],
            11 => [
                'text' => 'Apabila anda tersenyum kepada anak anda, adakah dia membalas senyuman anda?',
                'example' => '(CONTOHNYA, tersenyum semula secara spontan apabila melihat senyuman anda?)',
                'risk_answer' => 'no',
            ],
            12 => [
                'text' => 'Adakah anak anda berasa terganggu dengan bunyi bising harian?',
                'example' => '(CONTOHNYA, menjerit atau menangis apabila mendengar bunyi pembersih hampagas atau muzik yang kuat?)',
                'risk_answer' => 'yes',
            ],
            13 => [
                'text' => 'Adakah anak anda sudah boleh berjalan?',
                'example' => '(CONTOHNYA, berjalan sendiri tanpa berpegang pada perabot atau tangan orang lain?)',
                'risk_answer' => 'no',
            ],
            14 => [
                'text' => 'Adakah anak anda memandang mata anda ketika anda bercakap dengannya, bermain dengannya, atau memakaikannya pakaian?',
                'example' => '(CONTOHNYA, membuat hubungan mata secara semula jadi semasa berinteraksi?)',
                'risk_answer' => 'no',
            ],
            15 => [
                'text' => 'Adakah anak anda cuba meniru apa yang anda lakukan?',
                'example' => '(CONTOHNYA, melambai selamat tinggal, bertepuk tangan, atau membuat bunyi lucu seperti anda?)',
                'risk_answer' => 'no',
            ],
            16 => [
                'text' => 'Jika anda menolehkan kepala untuk melihat sesuatu, adakah anak anda melihat sekeliling untuk melihat apa yang sedang anda lihat?',
                'example' => '(CONTOHNYA, mengikut arah pandangan mata atau kepala anda?)',
                'risk_answer' => 'no',
            ],
            17 => [
                'text' => 'Adakah anak anda cuba menarik perhatian anda untuk melihatnya?',
                'example' => '(CONTOHNYA, memandang anda untuk mendapatkan pujian, atau berkata "tengok" atau "lihat ini"?)',
                'risk_answer' => 'no',
            ],
            18 => [
                'text' => 'Adakah anak anda faham apabila anda menyuruhnya melakukan sesuatu?',
                'example' => '(CONTOHNYA, jika anda tidak menunjuk dengan jari, adakah anak anda faham apabila anda berkata "letakkan buku itu di atas kerusi"?)',
                'risk_answer' => 'no',
            ],
            19 => [
                'text' => 'Jika sesuatu yang baharu berlaku, adakah anak anda memandang wajah anda untuk melihat perasaan anda tentang perkara tersebut?',
                'example' => '(CONTOHNYA, jika dia mendengar bunyi pelik atau melihat mainan baharu, adakah dia memandang wajah anda?)',
                'risk_answer' => 'no',
            ],
            20 => [
                'text' => 'Adakah anak anda suka aktiviti yang melibatkan pergerakan?',
                'example' => '(CONTOHNYA, dihayun atau dilambung-lambung lembut di atas lutut anda?)',
                'risk_answer' => 'no',
            ],
        ];
    }

    public static function sampleScreeningHistory(): array
    {
        return [
            [
                'id' => 'SCR-2026-001',
                'child_id' => 1,
                'child_name' => 'Aisyah binti Ahmad',
                'age_months' => 21,
                'date' => '2026-10-12',
                'score' => 1,
                'risk_level' => 'Low',
                'recommendation' => 'Your child scored in the low-risk range. Continue routine developmental monitoring and rescreen after 24 months if needed.',
                'answers' => [],
            ],
            [
                'id' => 'SCR-2026-002',
                'child_id' => 2,
                'child_name' => 'Hakim bin Ahmad',
                'age_months' => 16,
                'date' => '2026-11-28',
                'score' => 4,
                'risk_level' => 'Moderate',
                'recommendation' => 'A follow-up screening is recommended to better understand your child\'s responses.',
                'answers' => [],
            ],
        ];
    }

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

    // ---- P004 upgrade (20 Dec): daily check-in + feelings history -------------
    // DailyCheckIn: checkInID, childID, boardID, date, feeling, drawingFile (optional).
    // One check-in per child per day. Prototype: drawings are kept in the session as image data.

    /** Feelings a child can pick at the daily check-in (feeling => emoji). */
    public static function checkInFeelings(): array
    {
        return [
            'Happy' => '😊',
            'Calm' => '😌',
            'Tired' => '🥱',
            'Sad' => '😢',
            'Scared' => '😨',
            'Angry' => '😠',
        ];
    }

    /** About three weeks of demo check-ins for both demo children (today is left empty). */
    public static function dailyCheckIns(): array
    {
        $patterns = [
            1 => ['Happy', 'Happy', 'Calm', 'Sad', 'Happy', 'Tired', 'Happy', 'Angry', 'Calm', 'Happy',
                  'Happy', 'Sad', 'Calm', 'Happy', 'Tired', 'Happy', 'Scared', 'Happy', 'Calm', 'Happy'],
            2 => ['Calm', 'Angry', 'Tired', 'Happy', 'Sad', 'Calm', 'Happy', 'Angry', 'Sad', 'Calm',
                  'Happy', 'Tired', 'Angry', 'Calm', 'Happy', 'Sad', 'Calm', 'Happy', 'Tired', 'Calm'],
        ];

        $checkIns = [];
        $id = 1;
        foreach ($patterns as $childID => $feelings) {
            foreach ($feelings as $daysAgo => $feeling) {
                $checkIns[] = [
                    'checkInID' => $id++,
                    'childID' => $childID,
                    'boardID' => 1,
                    'date' => date('Y-m-d', strtotime('-'.($daysAgo + 1).' days')),
                    'feeling' => $feeling,
                    'drawingFile' => null,
                ];
            }
        }

        return $checkIns;
    }

    public static function childModeExitPassword(): string
    {
        return '1234';
    }
}
