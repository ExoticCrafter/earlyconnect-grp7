<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Screening\ScreeningController;

Route::prefix('screening')
    ->name('screening.')
    ->group(function () {
        Route::get('/', [ScreeningController::class, 'startScreening'])->name('index');
        Route::get('/start', [ScreeningController::class, 'startScreening'])->name('start');
        Route::get('/form', [ScreeningController::class, 'form'])->name('form');
        Route::post('/draft', [ScreeningController::class, 'saveScreeningDraft'])->name('draft');
        Route::post('/submit', [ScreeningController::class, 'submitScreening'])->name('submit');
        Route::get('/result', [ScreeningController::class, 'result'])->name('result');
        Route::get('/history', [ScreeningController::class, 'viewScreeningHistory'])->name('history');
        Route::get('/detail/{id}', [ScreeningController::class, 'detail'])->name('detail');
        Route::delete('/history/{id}', [ScreeningController::class, 'deleteScreening'])->name('delete');
        Route::get('/pdf', [ScreeningController::class, 'pdf'])->name('pdf');
    });
