<?php

namespace App\Http\Controllers\Reporting;

use App\Http\Controllers\Controller;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReminderController extends Controller
{
    public function index(): View
    {
        // [AI PHASE 1 INSTRUCTION]: Replace DemoData::reminders() with Eloquent query scoped to authenticated parent:
        // $reminders = Reminder::with('child')->where('parentID', auth('parent')->id())->get();
        $reminders = DemoData::reminders();

        return view('reporting.reminders', compact('reminders'));
    }

    public function updateReminderSetting(Request $request, int $reminderID): RedirectResponse
    {
        $request->validate([
            'dueDate' => ['required', 'date'],
            'reminderTime' => ['required', 'string'],
            'method' => ['required', 'in:in-app,email'],
        ]);

        // [AI PHASE 1 INSTRUCTION]: Verify ownership ($reminder->parentID === auth('parent')->id()),
        // then update isEnabled ($request->boolean('isEnabled')), dueDate, and method in the `reminders` table.

        return redirect()
            ->route('reporting.reminders')
            ->with('status', "Reminder #{$reminderID} preferences saved (Prototype only - not persisted to database).");
    }

    public function sendReminder(int $reminderID): RedirectResponse
    {
        // [AI PHASE 1 INSTRUCTION]: In Phase 1, sendReminder() becomes a scheduled Artisan command
        // (e.g., `php artisan reminders:send`) checking dueDate <= today, isEnabled == true, and sentAt == null.
        // Dispatch Laravel Mail if method === 'email', store in-app notification record if method === 'in-app',
        // and update `sentAt = now()` to prevent duplicate sends. Remove this prototype manual trigger or restrict to admin testing.

        $reminder = collect(DemoData::reminders())->firstWhere('reminderID', $reminderID);

        $type = $reminder['reminderType'] ?? 'Screening';
        $childName = $reminder['childName'] ?? 'your child';
        $dueDate = $reminder['dueDate'] ?? 'upcoming date';

        return redirect()
            ->route('reporting.reminders')
            ->with('status', "Prototype only: Simulated dispatch for {$type} ({$childName}).")
            ->with('browser_toast', [
                'title' => "EarlyConnect Reminder: {$type}",
                'body' => "Reminder of {$type} for {$childName} (Due: {$dueDate}). Screening only, not a medical diagnosis.",
            ]);
    }
}