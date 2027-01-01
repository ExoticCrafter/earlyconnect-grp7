<?php

namespace Tests\Feature\Reporting;

use App\Support\DemoData;
use Tests\TestCase;

class ReminderSettingTest extends TestCase
{
    public function test_reminder_page_lists_new_child_profiles_with_reminder_options(): void
    {
        $this->withSession(['role' => 'parent'])
            ->post(route('account.children.store'), [
                'fullName' => 'Nur Aisyah',
                'gender' => 'Female',
                'dateOfBirth' => '2024-06-15',
            ])
            ->assertRedirect(route('account.children.index'));

        $this->get(route('reporting.reminders'))
            ->assertOk()
            ->assertSee('Aisyah binti Ahmad')
            ->assertSee('Hakim bin Ahmad')
            ->assertSee('Nur Aisyah')
            ->assertSeeInOrder(['Upcoming reminders', 'Choose a child'])
            ->assertDontSee('Incomplete Screening');

        $this->get(route('reporting.reminders', ['child_id' => 3]))
            ->assertOk()
            ->assertSee('Upcoming reminders')
            ->assertSee('Nur Aisyah')
            ->assertSee('Hakim bin Ahmad')
            ->assertSee('Incomplete Screening')
            ->assertSee('Re-screening')
            ->assertSee('Follow-up')
            ->assertSee('Appointment with psychologist')
            ->assertSee('Coming soon')
            ->assertViewHas('selectedChild', fn (array $child): bool => $child['childID'] === 3)
            ->assertViewHas('selectedChildReminders', fn ($reminders): bool => $reminders->every(
                fn (array $reminder): bool => $reminder['childID'] === 3
            ));
    }

    public function test_upcoming_summary_shows_the_first_five_enabled_reminders_due_today_or_later(): void
    {
        $this->travelTo('2025-01-01 08:00:00');

        $makeReminder = fn (
            int $reminderID,
            int $childID,
            string $reminderType,
            bool $isEnabled,
            string $dueDate,
            string $reminderTime
        ): array => [
            'reminderID' => $reminderID,
            'parentID' => 1,
            'childID' => $childID,
            'childName' => $childID === 1 ? 'Aisyah binti Ahmad' : 'Hakim bin Ahmad',
            'reminderType' => $reminderType,
            'isEnabled' => $isEnabled,
            'dueDate' => $dueDate,
            'reminderTime' => $reminderTime,
            'method' => 'in-app',
            'sentAt' => null,
        ];

        $this->withSession([
            'role' => 'parent',
            'demo.children' => DemoData::children(),
            'demo.reminders' => [
                $makeReminder(10, 1, 'Re-screening', true, '2025-01-01', '09:00'),
                $makeReminder(11, 2, 'Follow-up', true, '2025-01-01', '08:00'),
                $makeReminder(12, 1, 'Incomplete Screening', true, '2025-01-02', '07:00'),
                $makeReminder(13, 2, 'Incomplete Screening', true, '2025-01-02', '09:00'),
                $makeReminder(14, 1, 'Follow-up', true, '2025-01-03', '10:00'),
                $makeReminder(15, 2, 'Re-screening', true, '2025-01-04', '10:00'),
                $makeReminder(16, 2, 'Follow-up', true, '2024-12-31', '10:00'),
                $makeReminder(17, 1, 'Re-screening', false, '2025-01-01', '07:00'),
            ],
        ]);

        $this->get(route('reporting.reminders'))
            ->assertOk()
            ->assertViewHas('upcomingReminderCount', 6)
            ->assertViewHas('upcomingReminders', fn ($reminders): bool => $reminders
                ->pluck('reminderID')
                ->all() === [11, 10, 12, 13, 14])
            ->assertSee('Due today')
            ->assertSee('Showing the next 5 of 6 upcoming reminders')
            ->assertSee(route('reporting.reminders', ['child_id' => 2]));
    }

    public function test_upcoming_summary_shows_an_empty_state_when_no_reminders_are_enabled(): void
    {
        $this->withSession([
            'role' => 'parent',
            'demo.children' => DemoData::children(),
            'demo.reminders' => [],
        ]);

        $this->get(route('reporting.reminders'))
            ->assertOk()
            ->assertSee('No upcoming reminders')
            ->assertSeeInOrder(['Upcoming reminders', 'Choose a child']);
    }

    public function test_reminder_child_name_tracks_profile_edits(): void
    {
        $this->withSession(['role' => 'parent'])
            ->put(route('account.children.update', 1), [
                'fullName' => 'Aisyah Updated',
                'gender' => 'Female',
                'dateOfBirth' => '2025-03-15',
            ])
            ->assertRedirect(route('account.children.index'));

        $this->get(route('reporting.reminders', ['child_id' => 1]))
            ->assertOk()
            ->assertSee('Aisyah Updated')
            ->assertSessionHas('demo.reminders', function (array $reminders): bool {
                $childReminders = collect($reminders)->where('childID', 1);

                return $childReminders->count() === 3
                    && $childReminders->every(fn (array $reminder): bool => $reminder['childName'] === 'Aisyah Updated');
            });
    }

    public function test_reminders_for_a_deleted_child_are_removed(): void
    {
        $this->withSession(['role' => 'parent'])
            ->delete(route('account.children.destroy', 1))
            ->assertRedirect(route('account.children.index'));

        $this->get(route('reporting.reminders'))
            ->assertOk()
            ->assertSee('Hakim bin Ahmad')
            ->assertSessionHas('demo.reminders', function (array $reminders): bool {
                return collect($reminders)->every(fn (array $reminder): bool => $reminder['childID'] !== 1);
            });
    }

    public function test_parent_can_save_preferences_for_a_specific_child_reminder(): void
    {
        $this->withSession([
            'role' => 'parent',
            'demo.children' => DemoData::children(),
        ])->get(route('reporting.reminders'))->assertOk();

        $reminder = collect(session('demo.reminders'))->first(
            fn (array $reminder): bool => $reminder['childID'] === 2
                && $reminder['reminderType'] === 'Re-screening'
        );
        $dueDate = now()->addDays(30)->toDateString();

        $this->put(route('reporting.reminders.update', $reminder['reminderID']), [
            'settings' => [
                $reminder['reminderID'] => [
                    'isEnabled' => '1',
                    'dueDate' => $dueDate,
                    'reminderTime' => '08:15',
                    'method' => 'email',
                ],
            ],
        ])
            ->assertRedirect(route('reporting.reminders', ['child_id' => 2]))
            ->assertSessionHas('status', 'Reminder preferences saved for Hakim bin Ahmad.')
            ->assertSessionHas('demo.reminders', function (array $reminders) use ($dueDate, $reminder): bool {
                $saved = collect($reminders)->firstWhere('reminderID', $reminder['reminderID']);

                return $saved['childID'] === 2
                    && $saved['isEnabled'] === true
                    && $saved['dueDate'] === $dueDate
                    && $saved['reminderTime'] === '08:15'
                    && $saved['method'] === 'email';
            });

        $this->get(route('reporting.reminders', ['child_id' => 2]))
            ->assertOk()
            ->assertSee('2 ON')
            ->assertSee('1 OFF');
    }

    public function test_unchecked_reminder_can_be_disabled(): void
    {
        $this->withSession([
            'role' => 'parent',
            'demo.children' => DemoData::children(),
        ])->get(route('reporting.reminders'))->assertOk();

        $reminder = collect(session('demo.reminders'))->first(
            fn (array $reminder): bool => $reminder['childID'] === 2
                && $reminder['reminderType'] === 'Follow-up'
        );

        $this->put(route('reporting.reminders.update', $reminder['reminderID']), [
            'settings' => [
                $reminder['reminderID'] => [
                    'dueDate' => now()->addDays(30)->toDateString(),
                    'reminderTime' => '10:30',
                    'method' => 'in-app',
                ],
            ],
        ])
            ->assertRedirect(route('reporting.reminders', ['child_id' => 2]))
            ->assertSessionHas('demo.reminders', function (array $reminders) use ($reminder): bool {
                $saved = collect($reminders)->firstWhere('reminderID', $reminder['reminderID']);

                return $saved['isEnabled'] === false;
            });

        $this->get(route('reporting.reminders', ['child_id' => 2]))
            ->assertOk()
            ->assertSee('0 ON')
            ->assertSee('3 OFF');
    }

    public function test_reminder_page_requires_parent_demo_login(): void
    {
        $this->get(route('reporting.reminders'))
            ->assertRedirect(route('account.login'));
    }

    public function test_parent_cannot_select_a_child_outside_their_profiles(): void
    {
        $this->withSession(['role' => 'parent'])
            ->get(route('reporting.reminders', ['child_id' => 999]))
            ->assertNotFound();
    }
}
