<?php

namespace App\Http\Controllers\Reporting;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReminderController extends Controller
{
    private const REMINDER_TYPES = [
        'Incomplete Screening',
        'Re-screening',
        'Follow-up',
    ];

    public function index(Request $request): View
    {
        $children = $request->session()->get('demo.children', DemoData::children());
        $reminders = $this->remindersFor($request);
        $selectedChild = null;

        if ($request->filled('child_id')) {
            $selectedChild = collect($children)->first(
                fn (array $child): bool => (int) $child['childID'] === $request->integer('child_id')
            );
            abort_if($selectedChild === null, 404);
        }

        $remindersByChild = collect($reminders)->groupBy('childID');
        $todayDate = now()->toDateString();
        $upcomingReminders = collect($reminders)
            ->filter(fn (array $reminder): bool => $reminder['isEnabled'] && $reminder['dueDate'] >= $todayDate)
            ->sortBy(fn (array $reminder): string => $reminder['dueDate'].' '.$reminder['reminderTime'].' '.$reminder['childName'])
            ->values();

        return view('reporting.reminders', [
            'children' => $children,
            'remindersByChild' => $remindersByChild,
            'selectedChild' => $selectedChild,
            'todayDate' => $todayDate,
            'upcomingReminders' => $upcomingReminders->take(5),
            'upcomingReminderCount' => $upcomingReminders->count(),
            'todayReminderCount' => $upcomingReminders
                ->filter(fn (array $reminder): bool => $reminder['dueDate'] === $todayDate)
                ->count(),
            'selectedChildReminders' => $selectedChild
                ? $remindersByChild->get($selectedChild['childID'], collect())
                : collect(),
        ]);
    }

    public function updateReminderSetting(Request $request, int $reminderID): RedirectResponse
    {
        $settingsPrefix = 'settings.'.$reminderID.'.';
        $validated = $request->validate([
            $settingsPrefix.'dueDate' => ['required', 'date', 'after_or_equal:today'],
            $settingsPrefix.'reminderTime' => ['required', 'date_format:H:i'],
            $settingsPrefix.'method' => ['required', 'in:in-app,email'],
            $settingsPrefix.'isEnabled' => ['sometimes', 'boolean'],
        ]);

        $reminders = $this->remindersFor($request);
        $reminderIndex = collect($reminders)->search(
            fn (array $reminder): bool => (int) $reminder['reminderID'] === $reminderID
        );
        abort_if($reminderIndex === false, 404);

        $reminders[$reminderIndex] = array_merge(
            $reminders[$reminderIndex],
            $validated['settings'][$reminderID],
            ['isEnabled' => $request->boolean($settingsPrefix.'isEnabled')]
        );
        $request->session()->put('demo.reminders', $reminders);

        return redirect()
            ->route('reporting.reminders', ['child_id' => $reminders[$reminderIndex]['childID']])
            ->with('status', 'Reminder preferences saved for '.$reminders[$reminderIndex]['childName'].'.');
    }

    public function sendReminder(Request $request, int $reminderID): RedirectResponse
    {
        // [AI PHASE 1 INSTRUCTION]: In Phase 1, sendReminder() becomes a scheduled Artisan command
        // (e.g., `php artisan reminders:send`) checking dueDate <= today, isEnabled == true, and sentAt == null.
        // Dispatch Laravel Mail if method === 'email', store in-app notification record if method === 'in-app',
        // and update `sentAt = now()` to prevent duplicate sends. Remove this prototype manual trigger or restrict to admin testing.

        $reminder = collect($this->remindersFor($request))->firstWhere('reminderID', $reminderID);
        abort_if($reminder === null, 404);

        $type = $reminder['reminderType'];
        $childName = $reminder['childName'];
        $dueDate = $reminder['dueDate'];

        return redirect()
            ->route('reporting.reminders', ['child_id' => $reminder['childID']])
            ->with('status', "Prototype only: Simulated dispatch for {$type} ({$childName}).")
            ->with('browser_toast', [
                'title' => "EarlyConnect Reminder: {$type}",
                'body' => "Reminder of {$type} for {$childName} (Due: {$dueDate}). Screening only, not a medical diagnosis.",
            ]);
    }

    /**
     * Keep prototype reminders aligned with the parent's current child profiles.
     *
     * @return array<int, array<string, mixed>>
     */
    private function remindersFor(Request $request): array
    {
        $children = $request->session()->get('demo.children', DemoData::children());
        $reminders = $request->session()->get('demo.reminders', DemoData::reminders());
        $childIDs = array_map('intval', array_column($children, 'childID'));

        $reminders = array_values(array_filter(
            $reminders,
            fn (array $reminder): bool => in_array((int) ($reminder['childID'] ?? 0), $childIDs, true)
        ));
        $nextReminderID = max(array_map(
            fn (array $reminder): int => (int) $reminder['reminderID'],
            $reminders
        ) ?: [0]) + 1;

        foreach ($children as $child) {
            $childID = (int) $child['childID'];

            foreach (self::REMINDER_TYPES as $reminderType) {
                $reminderIndex = collect($reminders)->search(
                    fn (array $reminder): bool => (int) $reminder['childID'] === $childID
                        && $reminder['reminderType'] === $reminderType
                );

                if ($reminderIndex !== false) {
                    $reminders[$reminderIndex]['childName'] = $child['fullName'];

                    continue;
                }

                $reminders[] = [
                    'reminderID' => $nextReminderID++,
                    'parentID' => $child['parentID'],
                    'childID' => $childID,
                    'childName' => $child['fullName'],
                    'reminderType' => $reminderType,
                    'isEnabled' => false,
                    'dueDate' => now()->addDays(7)->toDateString(),
                    'reminderTime' => '09:00',
                    'method' => 'in-app',
                    'sentAt' => null,
                ];
            }
        }

        $request->session()->put('demo.reminders', $reminders);

        return $reminders;
    }
}
