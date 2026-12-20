<?php

use App\Http\Controllers\Board\CommunicationController;
use App\Http\Middleware\Account\RequireDemoRole;
use App\Http\Middleware\Board\LockChildMode;
use Illuminate\Support\Facades\Route;

// P004 Communication Board (UC007, UC008) - prototype routes. Route names start with "board."
Route::prefix('board')->name('board.')
    ->middleware(RequireDemoRole::class.':parent')
    ->group(function () {
        // Child Mode (UC008). These stay open while Child Mode is on.
        Route::get('/child', [CommunicationController::class, 'childBoard'])->name('child');
        Route::post('/child/exit', [CommunicationController::class, 'exitChildMode'])->name('child.exit');
        Route::get('/child/checkin', [CommunicationController::class, 'dailyCheckIn'])->name('checkin');
        Route::post('/child/checkin', [CommunicationController::class, 'saveDailyCheckIn'])->name('checkin.store');

        // Parent pages (UC007). Locked while Child Mode is on.
        Route::middleware(LockChildMode::class)->group(function () {
            Route::get('/', [CommunicationController::class, 'index'])->name('index');
            Route::get('/history', [CommunicationController::class, 'viewFeelingsHistory'])->name('history');
            Route::put('/settings', [CommunicationController::class, 'updateSettings'])->name('settings.update');

            Route::get('/symbols/create', [CommunicationController::class, 'createSymbol'])->name('symbols.create');
            Route::post('/symbols', [CommunicationController::class, 'saveNewSymbol'])->name('symbols.store');
            Route::get('/symbols/{symbolID}/edit', [CommunicationController::class, 'editSymbol'])->name('symbols.edit');
            Route::put('/symbols/{symbolID}', [CommunicationController::class, 'updateSymbol'])->name('symbols.update');
            Route::delete('/symbols/{symbolID}', [CommunicationController::class, 'deleteSymbol'])->name('symbols.destroy');

            Route::post('/child/enter', [CommunicationController::class, 'enterChildMode'])->name('child.enter');
        });
    });
