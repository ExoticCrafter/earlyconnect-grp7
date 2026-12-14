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

        return redirect()
            ->route('reporting.reminders.index')
            ->with('status', "Reminder #{$reminderID} preferences saved (Prototype only - not persisted to database).");
    }

    public function sendReminder(int $reminderID): RedirectResponse
    {
        return redirect()
            ->route('reporting.reminders.index')
            ->with('status', "Prototype only: Reminder #{$reminderID} notification triggered.");
    }
}