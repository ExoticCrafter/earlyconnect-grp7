<?php

use App\Http\Controllers\Reporting\FollowUpAppointmentController;
use App\Http\Controllers\Reporting\ReminderController;
use App\Http\Controllers\Reporting\ReportController;
use App\Http\Middleware\Account\RequireDemoRole;
use Illuminate\Support\Facades\Route;

Route::prefix('reporting')->name('reporting.')->group(function () {
    // UC005: Parent Reminders & Notifications
    Route::middleware(RequireDemoRole::class.':parent')->group(function () {
        Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders');
        Route::put('/reminders/{reminderID}', [ReminderController::class, 'updateReminderSetting'])->name('reminders.update');
        Route::post('/reminders/{reminderID}/send', [ReminderController::class, 'sendReminder'])->name('reminders.send');
    });

    // UC006: NGO Admin Dashboard, Risk Filter & Report Export
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/records', [ReportController::class, 'filterByRisk'])->name('records');
    Route::get('/export/{format}', [ReportController::class, 'generateReport'])->name('export');

    Route::middleware(RequireDemoRole::class.':admin')->group(function () {
        Route::get('/follow-ups', [FollowUpAppointmentController::class, 'index'])->name('follow-ups.index');
        Route::get('/follow-ups/{screeningID}', [FollowUpAppointmentController::class, 'edit'])->name('follow-ups.edit');
        Route::put('/follow-ups/{screeningID}', [FollowUpAppointmentController::class, 'update'])->name('follow-ups.update');
    });
});
