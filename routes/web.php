<?php

require __DIR__.'/modules/account.php';
require __DIR__.'/modules/screening.php';
require __DIR__.'/modules/reporting.php';
require __DIR__.'/modules/board.php';
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
