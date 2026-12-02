<?php

use App\Http\Controllers\Auth\LoginCodeController;
use Illuminate\Support\Facades\Route;

// Inloggen en registreren met e-mail + code, zonder wachtwoord.
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginCodeController::class, 'create'])->name('login');
    Route::post('login', [LoginCodeController::class, 'store'])->middleware('throttle:5,1');

    Route::get('register', [LoginCodeController::class, 'createRegister'])->name('register');
    Route::post('register', [LoginCodeController::class, 'storeRegister'])->middleware('throttle:5,1');

    Route::get('login/code', [LoginCodeController::class, 'showCode'])->name('login.code');
    Route::post('login/code', [LoginCodeController::class, 'checkCode']);
    Route::post('login/code/resend', [LoginCodeController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('login.code.resend');
});

Route::post('logout', [LoginCodeController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');
