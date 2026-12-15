<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

// Doneren: diertje adopteren of zelf een bedrag kiezen.
// De betaling is gesimuleerd (briefing iO: geen externe koppelingen), er gaat dus geen echt geld over.
// Staat er een Stripe test key in de .env, dan ga je naar de betaalpagina van Stripe (test mode, ook geen echt geld).
class DonationController extends Controller
{
    const PAYMENT_METHODS = ['iDEAL', 'PayPal', 'Apple Pay', 'Visa / Mastercard'];

    // Adoptiepagina van één diertje. Zonder diertje in de url pakken we de kwal (de flow uit de test).
    public function adopt(?Item $item = null)
    {
        if (!$item) {
            $item = Item::where('type', 'dier')->where('name', 'Jellyfish')->first()
                ?? Item::where('type', 'dier')->firstOrFail();
        }

        // speciale diertjes (is_limited) kan je niet kopen, die komen alleen uit het ei
        abort_if($item->type !== 'dier' || $item->is_limited, 404);

        return view('adopt', ['item' => $item]);
    }

    // Betaalpagina ("Your order"). Met ?item= adopteer je een diertje, zonder kies je zelf een bedrag.
    public function create(Request $request)
    {
        $request->validate([
            'item' => ['nullable', Rule::exists('items', 'id')->where('type', 'dier')->where('is_limited', false)],
            'pet_name' => ['nullable', 'string', 'max:50'],
            'amount' => ['nullable', 'numeric', 'min:1', 'max:10000'],
        ]);

        return view('payment', [
            'item' => $request->filled('item') ? Item::find($request->item) : null,
            'petName' => $request->pet_name,
            'paymentMethods' => self::PAYMENT_METHODS,
            'stripe' => $this->stripeAan(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'item_id' => ['nullable', Rule::exists('items', 'id')->where('type', 'dier')->where('is_limited', false)],
            'pet_name' => ['nullable', 'string', 'max:50'],
            'amount' => ['required_without:item_id', 'nullable', 'numeric', 'min:1', 'max:10000'],
            'payment_method' => ['required', Rule::in(self::PAYMENT_METHODS)],
        ];

        // Met Stripe kies je de betaalmethode op de pagina van Stripe zelf.
        if ($this->stripeAan()) {
            $rules['payment_method'] = ['nullable'];
        }

        // Doneren kan zonder account, maar dan hebben we wel je naam en e-mail nodig voor de bon.
        if (!$request->user()) {
            $rules['name'] = ['required', 'string', 'max:255'];
            $rules['email'] = ['required', 'email', 'max:255'];
        }

        $data = $request->validate($rules);

        $user = $request->user();
        $item = isset($data['item_id']) ? Item::find($data['item_id']) : null;

        $donation = Donation::create([
            'user_id' => $user?->id,
            'item_id' => $item?->id,
            'pet_name' => $data['pet_name'] ?? null,
            'name' => $user ? $user->name : $data['name'],
            // kleine letters, zodat we de donatie later aan je account kunnen koppelen
            'email' => $user ? $user->email : strtolower($data['email']),
            // De prijs van een diertje komt uit de database, niet uit het formulier (anders kan je hem aanpassen).
            'amount' => $item ? $item->price : $data['amount'],
            'payment_method' => $data['payment_method'] ?? 'Stripe',
            // Gesimuleerd: de betaling lukt altijd. Met Stripe is hij eerst open tot we weten dat er betaald is.
            'status' => $this->stripeAan() ? 'open' : 'betaald',
        ]);

        if ($this->stripeAan()) {
            session([
                'donation_id' => $donation->id,
                'pet_name' => $data['pet_name'] ?? null,
            ]);

            return $this->naarStripe($donation, $item, $data['pet_name'] ?? null);
        }

        // Ingelogd? Dan komt het diertje in je aquarium op je profiel.
        if ($user && $item) {
            $user->aquariumItems()->create([
                'item_id' => $item->id,
                'pet_name' => $data['pet_name'] ?? null,
                'adoption_date' => now()->toDateString(),
                'amount_fed' => 0,
            ]);
        }

        // In de sessie, zodat alleen jij je eigen bon kan zien (ook als gast).
        session([
            'donation_id' => $donation->id,
            'pet_name' => $data['pet_name'] ?? null,
        ]);

        return redirect()->route('payment.success');
    }

    public function success(Request $request)
    {
        // Terug van Stripe: eerst bij Stripe checken of er echt betaald is.
        if ($request->filled('session_id') && $this->stripeAan()) {
            $this->checkStripeBetaling($request->session_id);
        }

        $donation = Donation::with('item')->find(session('donation_id'));

        if (!$donation) {
            return redirect()->route('home');
        }

        // Nog niet betaald (bijvoorbeeld de url zelf ingetypt)? Dan geen bon laten zien.
        if ($donation->status !== 'betaald') {
            return redirect()->route('payment')->with('error', 'Your payment has not been completed.');
        }

        return view('payment-success', [
            'donation' => $donation,
            'petName' => session('pet_name'),
        ]);
    }

    // Download knop op de bedankpagina: de bon als pdf.
    public function pdf()
    {
        $donation = Donation::with('item')->find(session('donation_id'));

        // Alleen je eigen bon, en alleen als er echt betaald is.
        if (!$donation || $donation->status !== 'betaald') {
            return redirect()->route('home');
        }

        $pdf = Pdf::loadView('pdf.bon', [
            'donation' => $donation,
            'petName' => $donation->pet_name,
        ]);

        return $pdf->download('donocean-bon-' . $donation->id . '.pdf');
    }

    // Op "terug" geklikt bij Stripe: de donatie is mislukt, terug naar de betaalpagina.
    public function cancel()
    {
        $donation = Donation::find(session('donation_id'));

        if ($donation && $donation->status === 'open') {
            $donation->update(['status' => 'mislukt']);
        }

        return redirect()->route('payment', ['item' => $donation?->item_id, 'pet_name' => session('pet_name')])
            ->with('error', 'Payment cancelled, nothing was charged.');
    }

    // Aankoopgeschiedenis op je profiel.
    public function index(Request $request)
    {
        $donations = $request->user()->donations()->with('item')->latest('id')->get();
        $yearlyDonations = $request->user()->donations()
            ->where('created_at', '>=', now()->subYear())
            ->selectRaw('COUNT(*) as total_count, SUM(amount) as total_amount')
            ->first();

        return view('donations.index', ['donations' => $donations, 'yearlyDonations' => $yearlyDonations]);
    }

    // Staat Stripe aan? Alleen als er een secret key in de .env staat.
    private function stripeAan(): bool
    {
        return !empty(config('services.stripe.secret'));
    }

    // Maakt een Stripe Checkout sessie aan en stuurt je door naar de betaalpagina van Stripe.
    // Docs: https://docs.stripe.com/api/checkout/sessions/create
    private function naarStripe(Donation $donation, ?Item $item, ?string $petName)
    {
        $naam = $item ? $item->name . ($petName ? " ($petName)" : '') : 'Donation to Donocean';

        $response = Http::withToken(config('services.stripe.secret'))->asForm()
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'customer_email' => $donation->email,
                'line_items' => [[
                    'quantity' => 1,
                    'price_data' => [
                        'currency' => 'eur',
                        // Stripe rekent in centen
                        'unit_amount' => (int)round($donation->amount * 100),
                        'product_data' => ['name' => $naam],
                    ],
                ]],
                'metadata' => ['donation_id' => $donation->id],
                // {CHECKOUT_SESSION_ID} vult Stripe zelf in
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.cancel'),
            ]);

        if ($response->failed()) {
            $donation->update(['status' => 'mislukt']);

            return back()->withInput()->with('error', 'Could not connect to Stripe, please try again.');
        }

        return redirect()->away($response->json('url'));
    }

    // Vraagt aan Stripe of de betaling gelukt is en zet de donatie dan op betaald.
    private function checkStripeBetaling(string $sessionId): void
    {
        $response = Http::withToken(config('services.stripe.secret'))
            ->get('https://api.stripe.com/v1/checkout/sessions/' . urlencode($sessionId), [
                'expand' => ['payment_intent.payment_method'],
            ]);

        // Hoort deze Stripe sessie wel bij jouw donatie?
        if ($response->failed() || $response->json('metadata.donation_id') != session('donation_id')) {
            return;
        }

        $donation = Donation::find(session('donation_id'));

        // Al eerder op betaald gezet (pagina ververst)? Dan niks meer doen.
        if (!$donation || $donation->status !== 'open' || $response->json('payment_status') !== 'paid') {
            return;
        }

        // Welke methode je bij Stripe gekozen hebt, bijvoorbeeld "card" of "ideal"
        $methode = $response->json('payment_intent.payment_method.type');

        $donation->update([
            'status' => 'betaald',
            'payment_method' => $methode === 'ideal' ? 'iDEAL' : ($methode === 'card' ? 'Card' : 'Stripe'),
        ]);

        // Ingelogd? Dan komt het diertje nu pas in je aquarium.
        if ($donation->user && $donation->item_id) {
            $donation->user->aquariumItems()->create([
                'item_id' => $donation->item_id,
                'pet_name' => session('pet_name'),
            ]);
        }

    }
}
