<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Item;
use App\Models\AquariumItem;
use Illuminate\Http\Request;

// Het spelletje in je aquarium: munten opvangen die je diertjes laten vallen na het eten.
// Als je klikt op een dier: ga naar de detail pagina van het specifieke dier. Hier kan je ook de naam aanpassen.
class AquariumController extends Controller
{
    // Je klikt op een munt in je aquarium: één munt erbij.
    // Geeft json terug, zo hoeft de pagina niet te herladen.
    public function coin(Request $request)
    {
        $user = $request->user();

        // het ei is vol, dan heb je niet meer munten nodig
        if ($user->coins < User::EGG_COINS) {
            $user->increment('coins');
        }

        return response()->json([
            'coins' => $user->coins,
            'egg' => User::EGG_COINS,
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

        return redirect()->route('profile.edit')
            ->with('success', 'Pet name updated!');
    }

    public function feed($id)
    {
        // Zoek het diertje in het aquarium van de ingelogde gebruiker.
        $aquariumItem = auth()->user()->aquariumItems()->findOrFail($id);

        // Verhoog het aantal keer dat het diertje gevoerd is.
        $aquariumItem->increment('amount_fed');

        return response()->json([
            'amount_fed' => $aquariumItem->amount_fed
        ]);
    }
}
