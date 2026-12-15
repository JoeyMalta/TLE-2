<?php

use App\Http\Controllers\AquariumController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ShopController;
use App\Models\Donation;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Dave's bedankje: één keer, voor de donatie die je net gedaan hebt (die staat in je sessie)
    $bedankt = auth()->check() && session('donation_id') != session('bedankt_voor')
        && Donation::where('id', session('donation_id'))->where('user_id', auth()->id())->where('status', 'betaald')->exists();

    if ($bedankt) {
        // onthouden, zodat het bedankje de volgende keer weg is
        session(['bedankt_voor' => session('donation_id')]);
    }

    // totaal van alle betaalde donaties voor "Our progress" op de homepage
    return view('welcome', [
        'raised' => Donation::where('status', 'betaald')->sum('amount'),
        // het doel, ook gebruikt voor de slider: hoe meer er binnen is, hoe meer oceaan schoon
        'goal' => 1000000,
        'bedankt' => $bedankt,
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
    // munt opvangen in je aquarium (throttle: niet eindeloos kunnen spammen)
    // throttle:max,minuten,naam: met een eigen naam telt elke route apart. Zonder naam delen alle routes één teller.
    Route::post('/aquarium/coin', [AquariumController::class, 'coin'])->middleware('throttle:60,1,coin')->name('aquarium.coin');
    // dagelijks voer ophalen, voer geven en het ei openen (zonder gokken, zie AquariumController)
    // af en toe drijft er afval door je tank; opruimen geeft Reef Points (de server bepaalt hoe vaak)
    Route::post('/aquarium/litter', [AquariumController::class, 'litter'])->middleware('throttle:6,1,litter')->name('aquarium.litter');
    Route::post('/aquarium/daily-food', [AquariumController::class, 'dailyFood'])->middleware('throttle:10,1,daily-food')->name('aquarium.daily-food');
    Route::post('/aquarium/feed', [AquariumController::class, 'feed'])->middleware('throttle:60,1,feed')->name('aquarium.feed');
    Route::post('/aquarium/demo-food', [AquariumController::class, 'demoFood'])->middleware('throttle:10,1,demo-food')->name('aquarium.demo-food');
    Route::post('/aquarium/hatch', [AquariumController::class, 'hatch'])->middleware('throttle:24,1,hatch')->name('aquarium.hatch');
    Route::post('/aquarium/helpers', [AquariumController::class, 'helperStatus'])->middleware('throttle:12,1,helpers')->name('aquarium.helpers.status');
    Route::post('/aquarium/decorations/{decoration}/buy', [AquariumController::class, 'buyDecoration'])->middleware('throttle:12,1,decorations-buy')->name('aquarium.decorations.buy');
    Route::post('/aquarium/decorations/{decoration}/place', [AquariumController::class, 'placeDecoration'])->middleware('throttle:20,1,decorations-place')->name('aquarium.decorations.place');

    Route::get('/aquarium/workshop', [ProfileController::class, 'workshop'])->name('aquarium.workshop');
    Route::get('/aquarium/{aquariumItem}', [AquariumController::class, 'show'])->name('aquarium.show');
    Route::put('/aquarium/{aquariumItem}', [AquariumController::class, 'update'])->name('aquarium.update');
    Route::post('/aquarium-items/{aquariumItem}/feed', [AquariumController::class, 'recordFeeding'])->middleware('throttle:60,1,feeding-count')->name('aquarium-items.feed');
});

// Overzicht van projecten voor impact
Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
Route::get('/projects/{project?}', [ProjectController::class, 'show'])->name('projects.show');

// Veelgestelde vragen en contact met de helpdesk (#32, #33), ook zonder in te loggen
Route::view('/faq', 'faq')->name('faq');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1,contact');

require __DIR__ . '/auth.php';
