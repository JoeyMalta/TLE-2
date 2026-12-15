<?php

namespace App\Http\Controllers;

use App\Models\AquariumItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

// Het spelletje in je aquarium, zonder gokken (feedback iO 08-12):
// 1. elke dag haal je voer op,
// 2. je geeft voer, het diertje eet het op en laat een munt vallen,
// 3. met genoeg munten open je het ei. Je ziet vooraf welk diertje erin zit en het kost geen geld.
// Voer en munten geven json terug, zo hoeft de pagina niet te herladen.
class AquariumController extends Controller
{
    // Je voer van vandaag ophalen. Dat kan één keer per dag.
    public function dailyFood(Request $request)
    {
        $user = $request->user();

        if (! $user->voerOpgehaald()) {
            $user->food += User::DAILY_FOOD;
            $user->food_claimed_on = today();
            $user->save();
        }

        return response()->json(['food' => $user->food]);
    }

    // Je laat een brokje voer in de tank vallen: één voer eraf, en straks mag je één munt opvangen.
    public function feed(Request $request)
    {
        $user = $request->user();

        $unlimited = $this->demoFoodAvailable() && $request->session()->get('aquarium.demo_food') === true;
        if (! $unlimited && ! $user->newQuery()->whereKey($user->id)->where('food', '>', 0)->decrement('food')) {
            return response()->json([
                'message' => 'No food left. Come back tomorrow!',
                'food' => 0,
            ], 422);
        }

        $user->increment('coins_waiting');

        $pellet = (string) Str::uuid();
        Cache::put("aquarium-pellet:{$user->id}:{$pellet}", true, now()->addMinutes(2));

        return response()->json(['food' => $user->fresh()->food, 'pellet' => $pellet]);
    }

    public function demoFood(Request $request)
    {
        abort_unless($this->demoFoodAvailable(), 404);

        $data = $request->validate(['enabled' => ['required', 'boolean']]);
        $enabled = (bool) $data['enabled'];
        $request->session()->put('aquarium.demo_food', $enabled);

        return response()->json(['enabled' => $enabled, 'food' => $request->user()->food]);
    }

    private function demoFoodAvailable(): bool
    {
        return app()->environment('local') && config('app.aquarium_demo_feed') === true;
    }

    // Je klikt op een munt in je aquarium: één munt erbij.
    // Alleen voor voer dat je echt gegeven hebt, zo kan je niet eindeloos munten pakken.
    public function coin(Request $request)
    {
        $user = $request->user();

        if ($user->coins_waiting > 0) {
            $user->decrement('coins_waiting');

            // het ei is vol, dan heb je niet meer munten nodig
            if ($user->coins < User::EGG_COINS) {
                $user->increment('coins');
            }
        }

        return response()->json([
            'coins' => $user->coins,
            'egg' => User::EGG_COINS,
        ]);
    }

    // Het ei openen als het vol is. Gratis, en je wist al welk diertje erin zat.
    public function hatch(Request $request)
    {
        $user = $request->user();
        $dier = $user->dierInHetEi();

        if (! $dier) {
            return redirect()->route('dashboard');
        }

        // Munten eraf, maar alleen als het ei echt vol is.
        // Zo krijg je bij twee keer snel klikken toch maar één diertje.
        $eraf = User::where('id', $user->id)
            ->where('coins', '>=', User::EGG_COINS)
            ->decrement('coins', User::EGG_COINS);

        if (! $eraf) {
            return redirect()->route('dashboard');
        }

        $user->aquariumItems()->create(['item_id' => $dier->id]);

        // laten zien op je profiel
        return redirect()->route('dashboard')->with('hatched_animal', [
            'name' => $dier->name,
            'image' => $dier->image,
        ]);
    }

    public function show(AquariumItem $aquariumItem)
    {
        // Make sure the animal belongs to the logged-in user.
        abort_if($aquariumItem->user_id !== auth()->id(), 403);

        return view('detail', [
            'aquariumItem' => $aquariumItem
        ]);
    }

    public function update(Request $request, AquariumItem $aquariumItem)
    {
        // Make sure the user can only change their own animals their names.
        abort_if($aquariumItem->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'pet_name' => ['required', 'string', 'max:50'],
        ]);

        $aquariumItem->update([
            'pet_name' => $data['pet_name']
        ]);

        return redirect()->route('aquarium.show', $aquariumItem)
            ->with('success', 'Pet name updated!');
    }

    public function recordFeeding(Request $request, AquariumItem $aquariumItem)
    {
        // Zoek het diertje in het aquarium van de ingelogde gebruiker.
        abort_unless($aquariumItem->user_id === $request->user()->id && $aquariumItem->in_tank, 404);

        $data = $request->validate(['pellet' => ['required', 'uuid']]);
        $key = "aquarium-pellet:{$request->user()->id}:{$data['pellet']}";

        return Cache::lock("{$key}:lock", 5)->get(function () use ($key, $aquariumItem) {
            abort_unless(Cache::pull($key), 422, 'This food was already eaten or expired.');
            $aquariumItem->increment('amount_fed');

            return response()->json(['amount_fed' => (int) $aquariumItem->fresh()->amount_fed]);
        }) ?: response()->json(['message' => 'This food is already being counted.'], 409);
    }
}
