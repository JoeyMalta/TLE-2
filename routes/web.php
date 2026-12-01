<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Payment success pagina (nog zonder echte data, voorbeeldwaarden uit de wireframe)
Route::get('/payment-success', function () {
    return view('payment-success', [
        'animal' => 'Sea Jellyfish (Gary The Third)',
        'amount' => '10,00',
        'paymentMethod' => 'Visa / Mastercard',
        'status' => 'Successful',
        'date' => '11/12/2019',
        'time' => '10:00',
    ]);
})->name('payment.success');
