<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Profielpagina met je aquarium.
     */
    public function show(Request $request): View
    {
        return view('dashboard', [
            'user' => $request->user(),
            'animals' => $this->animals($request),
            'decorations' => $request->user()->aquariumDecorations()->get(),
            'helpers' => $request->user()->aquarium_helpers ?? [],
            'nextHelper' => $request->user()->nextAquariumHelper(),
        ]);
    }

    /**
     * Display the user's profile form.
     */
    public function workshop(Request $request): View
    {
        $user = $request->user();

        return view('aquarium-workshop', [
            'species' => Item::query()->where('type', 'dier')->orderBy('name')->get()->unique('image'),
            'user' => $user,
            'decorations' => $user->aquariumDecorations()->get(),
            'helpers' => $user->aquarium_helpers ?? [],
            'nextHelper' => $user->nextAquariumHelper(),
        ]);
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'animals' => $this->animals($request),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     * Er is geen wachtwoord meer, dus de bevestiging gaat met een pop-up in de browser.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    // De diertjes die in je tank zwemmen.
    private function animals(Request $request)
    {
        return $request->user()->aquariumItems()->with('item')->where('in_tank', true)->get();
    }
}
