<?php

use App\Http\Controllers\Reporting\ReminderController;
use App\Http\Controllers\Reporting\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('reporting')->name('reporting.')->group(function () {
    // UC005: Parent Reminders & Notifications
    Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
    Route::put('/reminders/{reminderID}', [ReminderController::class, 'updateReminderSetting'])->name('reminders.update');
    Route::post('/reminders/{reminderID}/send', [ReminderController::class, 'sendReminder'])->name('reminders.send');

    // UC006: NGO Admin Dashboard, Risk Filter & Report Export
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('dashboard');
    Route::get('/records', [ReportController::class, 'filterByRisk'])->name('records');
    Route::get('/export/{format}', [ReportController::class, 'generateReport'])->name('export');
});