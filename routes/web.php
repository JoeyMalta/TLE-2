<?php

use App\Http\Controllers\ProfileController;
use App\Temp\DummyCheckout; // TEMP: remove with app/Temp/DummyCheckout.php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/checkout', function () {
    //temporary dummy data:
    $order = DummyCheckout::order();
    $methods = DummyCheckout::methods();

    return view('checkout', compact('order', 'methods'));
})->name('checkout');

// voor de demo: de pagina wordt redirected naar de payment page, er wordt nog niks opgeslagen
Route::post('/checkout', fn () => redirect()->route('order.success'))->name('checkout.store');
Route::view('/order/success', 'success')->name('order.success'); //success page van joey

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
