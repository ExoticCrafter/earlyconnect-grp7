<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Account\ProfileController;
use App\Http\Middleware\Account\RequireDemoRole;
use Illuminate\Support\Facades\Route;

// P001 Account (UC001, UC002) - prototype routes. Route names start with "account."
Route::name('account.')->group(function () {
    Route::get('/register', [AccountController::class, 'showRegister'])->name('register');
    Route::post('/register', [AccountController::class, 'register'])->name('register.store');

    Route::get('/login', [AccountController::class, 'showLogin'])->name('login');
    Route::post('/login/parent', [AccountController::class, 'login'])->defaults('role', 'parent')->name('login.parent');
    Route::post('/login/admin', [AccountController::class, 'login'])->defaults('role', 'admin')->name('login.admin');
    Route::post('/logout', [AccountController::class, 'logout'])->name('logout');

    Route::middleware(RequireDemoRole::class.':parent')->group(function () {
        // Stand-in page for links to other modules whose routes do not exist yet (so no button is dead).
        Route::get('/coming-soon/{page}', [AccountController::class, 'soon'])->name('soon');

        Route::get('/dashboard', [AccountController::class, 'dashboard'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'editParent'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'updateParent'])->name('profile.update');

        Route::get('/children', [ProfileController::class, 'indexChildren'])->name('children.index');
        Route::get('/children/create', [ProfileController::class, 'createChild'])->name('children.create');
        Route::post('/children', [ProfileController::class, 'storeChild'])->name('children.store');
        Route::get('/children/{childID}/edit', [ProfileController::class, 'editChild'])->name('children.edit');
        Route::put('/children/{childID}', [ProfileController::class, 'updateChild'])->name('children.update');
        Route::delete('/children/{childID}', [ProfileController::class, 'destroyChild'])->name('children.destroy');
    });
});
