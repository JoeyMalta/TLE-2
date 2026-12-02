<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

// Het spelletje in je aquarium: munten opvangen die je diertjes laten vallen na het eten.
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
}
