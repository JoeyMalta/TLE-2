<?php

use App\Http\Controllers\AquariumController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\AquariumItemController;
use App\Models\Donation;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // totaal van alle betaalde donaties voor "Our progress" op de homepage
    return view('welcome', [
        'raised' => Donation::where('status', 'betaald')->sum('amount'),
        // het doel, ook gebruikt voor de slider: hoe meer er binnen is, hoe meer oceaan schoon
        'goal' => 1000000,
        'latestDonation' => auth()->check() ? Donation::where('user_id', auth()->id())->where('status', 'betaald')->latest('created_at')->first() : null
    ]);
})->name('home');

Route::get('/dashboard', [ProfileController::class, 'show'])->middleware('auth')->name('dashboard');

//Route for the Shop page
Route::get('/shop', [ShopController::class, 'index'])->name('shop');

// Doneren (kan ook zonder inloggen)
Route::get('/adopt/{item?}', [DonationController::class, 'adopt'])->name('adopt');
Route::get('/payment', [DonationController::class, 'create'])->name('payment');
Route::post('/payment', [DonationController::class, 'store'])->middleware('throttle:10,1');
Route::get('/payment-success', [DonationController::class, 'success'])->name('payment.success');
Route::get('/payment-success/pdf', [DonationController::class, 'pdf'])->name('payment.pdf');
Route::get('/payment-cancel', [DonationController::class, 'cancel'])->name('payment.cancel');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/purchase-history', [DonationController::class, 'index'])->name('donations.index');


    // Aquarium

    // munt opvangen in je aquarium (throttle: niet eindeloos kunnen spammen)
    Route::post('/aquarium/coin', [AquariumController::class, 'coin'])->middleware('throttle:60,1')->name('aquarium.coin');

    Route::get('/aquarium/{aquariumItem}', [AquariumController::class, 'show'])->name('aquarium.show');
    Route::put('/aquarium/{aquariumItem}', [AquariumController::class, 'update'])->name('aquarium.update');

    // Wanneer een diertje gevoerd is gaat het aantal dat hij gevoerd is omhoog, dit kun je zien op de detail pagina
    Route::post('/aquarium-items/{id}/feed', [AquariumController::class, 'feed'])->name('aquarium-items.feed');
});

require __DIR__ . '/auth.php';
