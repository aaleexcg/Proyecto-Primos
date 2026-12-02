<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GonzyController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('gonzy', [GonzyController::class, 'index']);