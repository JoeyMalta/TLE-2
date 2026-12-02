<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

//Route for the Shop page
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/purchase', [ShopController::class, 'purchase'])->name('shop.purchase');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/adopt', 'adopt')->name('adopt');

require __DIR__ . '/auth.php';

// payment success pagina, nog met nep data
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
