<?php

namespace App\Http\Controllers;

use App\Models\AquariumItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AquariumController extends Controller
{
    private const REWARD_SECONDS = 15;

    // Afval dat door de tank drijft: opruimen geeft Reef Points. De server bepaalt wanneer er iets
    // langskomt (hooguit eens per LITTER_COOLDOWN seconden en LITTER_PER_DAY keer per dag), zodat je
    // het niet kunt farmen door de route vaker aan te roepen.
    public const LITTER_VALUE = 5;

    public const LITTER_PER_DAY = 10;

    private const LITTER_COOLDOWN = 90;

    private const LITTER_SECONDS = 20;

    private const LITTER_TYPES = ['bottle', 'can', 'bag'];

    public function dailyFood(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $user = $this->lockedUser($request);
            if (! $user->voerOpgehaald()) {
                $user->food += User::DAILY_FOOD;
                $user->food_claimed_on = today();
                $user->save();
            }

            return response()->json(['food' => (int) $user->food]);
        }, 3);
    }

    // Dropping food does not pay out. Only a pet that actually eats it can create a reward.
    public function feed(Request $request)
    {
        $user = $request->user();
        $unlimited = $this->demoFoodAvailable() && $request->session()->get('aquarium.demo_food') === true;
        if (! $unlimited && ! User::whereKey($user->id)->where('food', '>', 0)->decrement('food')) {
            return response()->json([
                'message' => 'No food left. Come back tomorrow!',
                'food' => 0,
            ], 422);
        }

        $pellet = (string) Str::uuid();
        Cache::put("aquarium-pellet:{$user->id}:{$pellet}", true, now()->addMinutes(2));

        return response()->json(['food' => (int) $user->fresh()->food, 'pellet' => $pellet]);
    }

    public function demoFood(Request $request)
    {
        abort_unless($this->demoFoodAvailable(), 404);

        $data = $request->validate(['enabled' => ['required', 'boolean']]);
        $enabled = (bool) $data['enabled'];
        $request->session()->put('aquarium.demo_food', $enabled);

        return response()->json(['enabled' => $enabled, 'food' => (int) $request->user()->food]);
    }

    private function demoFoodAvailable(): bool
    {
        return app()->environment('local') && config('app.aquarium_demo_feed') === true;
    }

    public function recordFeeding(Request $request, AquariumItem $aquariumItem)
    {
        abort_unless($aquariumItem->user_id === $request->user()->id && $aquariumItem->in_tank, 404);
        $data = $request->validate(['pellet' => ['required', 'uuid']]);
        $key = "aquarium-pellet:{$request->user()->id}:{$data['pellet']}";

        return Cache::lock("{$key}:lock", 5)->get(function () use ($key, $request, $aquariumItem) {
            abort_unless(Cache::pull($key), 422, 'This food was already eaten or expired.');

            return DB::transaction(function () use ($request, $aquariumItem) {
                $user = $this->lockedUser($request);
                $pet = $user->aquariumItems()->whereKey($aquariumItem->id)
                    ->where('in_tank', true)->lockForUpdate()->firstOrFail();
                $amount = (int) $pet->amount_fed + 1;
                $pet->increment('amount_fed');
                DB::table('aquarium_rewards')->where('user_id', $user->id)
                    ->where('snail_collectable', false)->where('expires_at', '<=', now())->delete();

                $stage = AquariumItem::stageFor($amount);
                $drop = match (true) {
                    $stage === 'elder' && ($amount - AquariumItem::ELDER_AT) % 5 === 0 => ['pearl', 50],
                    $stage === 'adult' && ($amount - AquariumItem::ADULT_AT) % 3 === 0 => ['seaglass', 10],
                    $stage === 'guppy' => ['shell', 1],
                    default => null,
                };

                $reward = null;
                if ($drop !== null) {
                    [$type, $value] = $drop;
                    $id = (string) Str::uuid();
                    DB::table('aquarium_rewards')->insert([
                        'id' => $id,
                        'user_id' => $user->id,
                        'type' => $type,
                        'value' => $value,
                        'snail_collectable' => in_array('snail', $user->aquarium_helpers ?? [], true),
                        'expires_at' => now()->addSeconds(self::REWARD_SECONDS),
                    ]);
                    $reward = ['id' => $id, 'type' => $type, 'value' => $value, 'expires_in' => self::REWARD_SECONDS];
                }

                return response()->json([
                    'amount_fed' => $amount,
                    'stage' => $stage,
                    'reward' => $reward,
                    'coins' => (int) $user->coins,
                ]);
            }, 3);
        }) ?: response()->json(['message' => 'This food is already being counted.'], 409);
    }

    public function litter(Request $request)
    {
        $user = $request->user();
        abort_unless($user->aquariumItems()->where('in_tank', true)->exists(), 404);

        $countKey = "aquarium-litter-count:{$user->id}:".today()->toDateString();
        if ((int) Cache::get($countKey, 0) >= self::LITTER_PER_DAY
            || ! Cache::add("aquarium-litter-cooldown:{$user->id}", true, now()->addSeconds(self::LITTER_COOLDOWN))) {
            return response()->json(['litter' => null]);
        }
        Cache::add($countKey, 0, now()->endOfDay());
        Cache::increment($countKey);

        $id = (string) Str::uuid();
        $type = self::LITTER_TYPES[random_int(0, count(self::LITTER_TYPES) - 1)];
        DB::table('aquarium_rewards')->insert([
            'id' => $id,
            'user_id' => $user->id,
            'type' => $type,
            'value' => self::LITTER_VALUE,
            'snail_collectable' => false,
            'expires_at' => now()->addSeconds(self::LITTER_SECONDS),
        ]);

        return response()->json(['litter' => [
            'id' => $id, 'type' => $type, 'value' => self::LITTER_VALUE, 'expires_in' => self::LITTER_SECONDS,
        ]]);
    }

    public function coin(Request $request)
    {
        $data = $request->validate(['reward_id' => ['required', 'uuid']]);

        return DB::transaction(function () use ($request, $data) {
            $user = $this->lockedUser($request);
            $query = DB::table('aquarium_rewards')->where('user_id', $user->id)->where('id', $data['reward_id']);
            $reward = (clone $query)->where('expires_at', '>', now())->lockForUpdate()->first();
            abort_unless($reward, 404, 'This reward was already collected or expired.');

            $query->delete();
            $user->increment('coins', (int) $reward->value);

            return response()->json(['coins' => (int) $user->coins]);
        }, 3);
    }

    public function hatch(Request $request)
    {
        $data = $request->validate([
            'helper' => ['required', 'string'],
            'invested' => ['required', 'integer', 'in:0,100,200,300,400'],
        ]);

        $result = DB::transaction(function () use ($request, $data) {
            $user = $this->lockedUser($request);
            $helper = $user->nextAquariumHelper();
            $invested = (int) $user->aquarium_egg_coins;

            if ($helper === null || $data['helper'] !== $helper || (int) $data['invested'] !== $invested) {
                throw ValidationException::withMessages(['egg' => 'The egg changed. Reload your tank before buying another piece.']);
            }
            if ($user->coins < User::AQUARIUM_EGG_PIECE) {
                throw ValidationException::withMessages(['egg' => 'You need 100 Reef Points for the next piece.']);
            }

            $user->coins -= User::AQUARIUM_EGG_PIECE;
            $user->aquarium_egg_coins = $invested + User::AQUARIUM_EGG_PIECE;
            $hatched = null;

            if ($user->aquarium_egg_coins >= User::AQUARIUM_HELPER_COST) {
                $user->aquarium_helpers = [...($user->aquarium_helpers ?? []), $helper];
                if ($helper === 'seahorse') {
                    $user->aquarium_seahorse_fed_at = now();
                }
                $user->aquarium_egg_coins = 0;
                $hatched = $helper;
            }
            $user->save();

            return [
                'coins' => (int) $user->coins,
                'invested' => (int) $user->aquarium_egg_coins,
                'next_helper' => $user->nextAquariumHelper(),
                'helpers' => $user->aquarium_helpers ?? [],
                'hatched' => $hatched,
            ];
        }, 3);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()->route('dashboard')->with('helper_hatched', $result['hatched']);
    }

    public function buyDecoration(Request $request, string $decoration)
    {
        $item = config('aquarium.decorations')[$decoration] ?? null;
        abort_unless($item, 404);

        DB::transaction(function () use ($request, $decoration, $item) {
            $user = $this->lockedUser($request);
            if ($user->aquariumDecorations()->where('decoration', $decoration)->exists()) {
                throw ValidationException::withMessages(['decoration' => 'You already own this decoration.']);
            }
            if ($user->coins < $item['price']) {
                throw ValidationException::withMessages(['decoration' => 'Not enough Reef Points.']);
            }

            $user->decrement('coins', $item['price']);
            $user->aquariumDecorations()->create(['decoration' => $decoration]);
        }, 3);

        return back()->with('success', $item['name'].' bought. Place it in your aquarium.');
    }

    public function placeDecoration(Request $request, string $decoration)
    {
        $data = $request->validate(['slot' => ['present', 'nullable', 'integer', 'in:1,2,3']]);
        $slot = $data['slot'] === null ? null : (int) $data['slot'];

        DB::transaction(function () use ($request, $decoration, $slot) {
            $user = $this->lockedUser($request);
            $owned = $user->aquariumDecorations()->where('decoration', $decoration)->firstOrFail();

            if ($slot !== null) {
                $user->aquariumDecorations()->where('slot', $slot)->whereKeyNot($owned->id)->update(['slot' => null]);
            }

            $owned->update(['slot' => $slot]);
        }, 3);

        return redirect()->to(route('aquarium.workshop').'#aquarium-decorations');
    }

    public function helperStatus(Request $request)
    {
        return DB::transaction(function () use ($request) {
            $user = $this->lockedUser($request);
            $helpers = $user->aquarium_helpers ?? [];

            $expired = DB::table('aquarium_rewards')->where('user_id', $user->id)->where('expires_at', '<=', now());
            $coins = 0;
            if (in_array('snail', $helpers, true)) {
                $coins = (int) (clone $expired)->where('snail_collectable', true)->sum('value');
                if ($coins > 0) {
                    $user->increment('coins', $coins);
                }
            }
            $expired->delete();

            // Het zeepaardje brengt hooguit eens per minuut een extra brokje. In de lokale demo met
            // onbeperkt voer telt het brokje niet mee voor je voorraad, maar het zeepaardje komt wel.
            $foodAdded = 0;
            $demoFood = $this->demoFoodAvailable() && $request->session()->get('aquarium.demo_food') === true;
            if (in_array('seahorse', $helpers, true)
                && ($demoFood || $user->food < User::DAILY_FOOD + 3)
                && ($user->aquarium_seahorse_fed_at === null || $user->aquarium_seahorse_fed_at->lte(now()->subMinute()))) {
                if (! $demoFood) {
                    $user->food++;
                }
                $foodAdded = 1;
                $user->aquarium_seahorse_fed_at = now();
                $user->save();
            }

            return response()->json(['coins' => (int) $user->coins, 'food' => (int) $user->food, 'helpers' => $helpers, 'food_added' => $foodAdded, 'collected' => $coins]);
        }, 3);
    }

    public function show(AquariumItem $aquariumItem)
    {
        abort_if($aquariumItem->user_id !== auth()->id(), 403);

        return view('detail', ['aquariumItem' => $aquariumItem]);
    }

    public function update(Request $request, AquariumItem $aquariumItem)
    {
        abort_if($aquariumItem->user_id !== auth()->id(), 403);
        $data = $request->validate(['pet_name' => ['required', 'string', 'max:50']]);
        $aquariumItem->update(['pet_name' => $data['pet_name']]);

        return redirect()->route('aquarium.show', $aquariumItem)->with('success', 'Pet name updated!');
    }

    private function lockedUser(Request $request): User
    {
        return User::whereKey($request->user()->id)->lockForUpdate()->firstOrFail();
    }
}
