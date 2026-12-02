<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// Doneren: diertje adopteren of zelf een bedrag kiezen.
// De betaling is gesimuleerd (briefing iO: geen externe koppelingen), er gaat dus geen echt geld over.
class DonationController extends Controller
{
    const PAYMENT_METHODS = ['iDEAL', 'PayPal', 'Apple Pay', 'Visa / Mastercard'];

    // Adoptiepagina van één diertje. Zonder diertje in de url pakken we de kwal (de flow uit de test).
    public function adopt(?Item $item = null)
    {
        if (! $item) {
            $item = Item::where('type', 'dier')->where('name', 'Jellyfish')->first()
                ?? Item::where('type', 'dier')->firstOrFail();
        }

        abort_if($item->type !== 'dier', 404);

        return view('adopt', ['item' => $item]);
    }

    // Betaalpagina ("Your order"). Met ?item= adopteer je een diertje, zonder kies je zelf een bedrag.
    public function create(Request $request)
    {
        $request->validate([
            'item' => ['nullable', Rule::exists('items', 'id')->where('type', 'dier')],
            'pet_name' => ['nullable', 'string', 'max:50'],
        ]);

        return view('payment', [
            'item' => $request->filled('item') ? Item::find($request->item) : null,
            'petName' => $request->pet_name,
            'paymentMethods' => self::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'item_id' => ['nullable', Rule::exists('items', 'id')->where('type', 'dier')],
            'pet_name' => ['nullable', 'string', 'max:50'],
            'amount' => ['required_without:item_id', 'nullable', 'numeric', 'min:1', 'max:10000'],
            'payment_method' => ['required', Rule::in(self::PAYMENT_METHODS)],
        ];

        // Doneren kan zonder account, maar dan hebben we wel je naam en e-mail nodig voor de bon.
        if (! $request->user()) {
            $rules['name'] = ['required', 'string', 'max:255'];
            $rules['email'] = ['required', 'email', 'max:255'];
        }

        $data = $request->validate($rules);

        $user = $request->user();
        $item = isset($data['item_id']) ? Item::find($data['item_id']) : null;

        $donation = Donation::create([
            'user_id' => $user?->id,
            'item_id' => $item?->id,
            'name' => $user ? $user->name : $data['name'],
            'email' => $user ? $user->email : $data['email'],
            // De prijs van een diertje komt uit de database, niet uit het formulier (anders kan je hem aanpassen).
            'amount' => $item ? $item->price : $data['amount'],
            'payment_method' => $data['payment_method'],
            // Gesimuleerd: de betaling lukt altijd.
            'status' => 'betaald',
        ]);

        // Ingelogd? Dan komt het diertje in je aquarium op je profiel.
        if ($user && $item) {
            $user->aquariumItems()->create([
                'item_id' => $item->id,
                'pet_name' => $data['pet_name'] ?? null,
            ]);
        }

        // In de sessie, zodat alleen jij je eigen bon kan zien (ook als gast).
        session([
            'donation_id' => $donation->id,
            'pet_name' => $data['pet_name'] ?? null,
        ]);

        return redirect()->route('payment.success');
    }

    public function success()
    {
        $donation = Donation::with('item')->find(session('donation_id'));

        if (! $donation) {
            return redirect()->route('home');
        }

        return view('payment-success', [
            'donation' => $donation,
            'petName' => session('pet_name'),
        ]);
    }

    // Aankoopgeschiedenis op je profiel.
    public function index(Request $request)
    {
        $donations = $request->user()->donations()->with('item')->latest('id')->get();

        return view('donations.index', ['donations' => $donations]);
    }
}
