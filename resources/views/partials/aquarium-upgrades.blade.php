<section id="tank-upgrades" class="mx-auto max-w-5xl scroll-mt-6 space-y-4 px-4 py-8 pb-24 text-[#003755]"
         x-data="{ balance: {{ (int) $user->coins }} }" x-on:aquarium-balance.window="balance = $event.detail">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-[#336078]">Play with your tank</p>
            <h2 class="text-3xl font-bold">Tank upgrades</h2>
        </div>
        <span class="rounded-full bg-[#003755] px-4 py-2 font-bold text-white"><span x-text="balance.toLocaleString('en')">{{ number_format($user->coins) }}</span> coins</span>
    </div>

    <ol class="grid gap-2 text-sm sm:grid-cols-3">
        <li class="rounded-xl bg-[#e7f7f8] p-3"><strong>1. Feed your fish.</strong> Collect your daily food and tap the water.</li>
        <li class="rounded-xl bg-[#e7f7f8] p-3"><strong>2. Catch the drops.</strong> Tap each drop before it sinks. Coins are saved to your account.</li>
        <li class="rounded-xl bg-[#e7f7f8] p-3"><strong>3. Choose an upgrade.</strong> Keep saving for a helper or spend coins on decor.</li>
    </ol>

    <details class="rounded-xl border border-[#aadce2] bg-white p-3">
        <summary class="cursor-pointer font-semibold">How fish grow and what they drop</summary>
        <div class="mt-2 grid gap-2 text-sm sm:grid-cols-3">
            <p><strong>Guppy</strong> · 1 coin after each meal.</p>
            <p><strong>Adult</strong> · From 5 meals. Diamonds are worth 10 coins and drop less often.</p>
            <p><strong>Elder</strong> · From 15 meals. Shatkis are worth 50 coins and drop least often.</p>
        </div>
    </details>

    @if (session('helper_hatched') && ($hatched = config('aquarium.helpers.'.session('helper_hatched'))))
        <p class="rounded-xl bg-[#e7f7f8] p-3 font-semibold" role="status">{{ $hatched['name'] }} hatched and joined your tank.</p>
    @endif
    @if ($errors->any())
        <p class="rounded-xl border border-red-300 bg-white p-3 text-red-800" role="alert">{{ $errors->first() }}</p>
    @endif

    <div class="grid items-start gap-4 md:grid-cols-2">
        <article class="rounded-2xl border border-[#aadce2] bg-white p-4">
            <h3 class="text-xl font-bold">Helper egg</h3>
            <p class="mt-1 text-sm">Each helper costs 500 tank coins. You always see which helper is next. No payments or random prizes.</p>
            <ul class="mt-3 space-y-2">
                @foreach (config('aquarium.helpers') as $key => $helper)
                    <li class="flex items-center gap-3 rounded-xl bg-[#e7f7f8] p-2">
                        <img src="{{ asset($helper['image']) }}" alt="" class="size-12 shrink-0 object-contain">
                        <div>
                            <p class="font-bold">{{ $helper['name'] }}
                                @if (in_array($key, $helpers, true))
                                    <span class="text-xs font-semibold">· In your tank</span>
                                @elseif ($nextHelper === $key)
                                    <span class="text-xs font-semibold">· Next</span>
                                @endif
                            </p>
                            <p class="text-sm">{{ $helper['description'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
            @if ($nextHelper)
                <div class="mt-4">
                    <div class="h-2 overflow-hidden rounded-full bg-[#e7f7f8]" role="progressbar"
                         aria-label="Coins saved toward the next helper" aria-valuemin="0" aria-valuemax="500"
                         :aria-valuenow="Math.min(balance, 500)">
                        <div class="h-full bg-[#008b9d]" :style="{ width: Math.min(100, balance / 5) + '%' }"></div>
                    </div>
                    <p class="mt-1 text-xs" x-text="Math.min(balance, 500) + ' / 500 coins'"></p>
                </div>
                <form method="POST" action="{{ route('aquarium.hatch') }}" class="mt-3">
                    @csrf
                    <input type="hidden" name="helper" value="{{ $nextHelper }}">
                    <button class="min-h-11 rounded-lg bg-[#003755] px-4 text-sm font-bold text-white disabled:opacity-60"
                            type="submit" :disabled="balance < 500" @disabled($user->coins < 500)>
                        Hatch {{ config('aquarium.helpers.'.$nextHelper.'.name') }} · 500 coins
                    </button>
                </form>
            @else
                <p class="mt-3 text-sm font-semibold">Both helpers are in your tank. You can spend the rest on decorations.</p>
            @endif
        </article>

        <article id="aquarium-decorations" class="scroll-mt-6 rounded-2xl border border-[#aadce2] bg-white p-4">
            <h3 class="text-xl font-bold">My decorations</h3>
            <p class="mt-1 text-sm">Pick left, middle or right. If a spot is occupied, the old item goes back into storage.</p>
            @forelse ($decorations as $owned)
                @if ($decor = config('aquarium.decorations.'.$owned->decoration))
                    <form method="POST" action="{{ route('aquarium.decorations.place', $owned->decoration) }}"
                          class="mt-3 flex flex-wrap items-end gap-2 rounded-xl bg-[#e7f7f8] p-2">
                        @csrf
                        <div class="flex w-full items-center gap-2 sm:w-auto">
                            <img src="{{ asset($decor['image']) }}" alt="" class="size-10 object-contain">
                            <span class="font-semibold">{{ $decor['name'] }}</span>
                        </div>
                        <label class="sr-only" for="aquarium-slot-{{ $owned->id }}">Spot for {{ $decor['name'] }}</label>
                        <select id="aquarium-slot-{{ $owned->id }}" name="slot" class="min-h-11 flex-1 rounded-md border-slate-400 text-sm">
                            <option value="" @selected($owned->slot === null)>Stored</option>
                            <option value="1" @selected($owned->slot === 1)>Left</option>
                            <option value="2" @selected($owned->slot === 2)>Middle</option>
                            <option value="3" @selected($owned->slot === 3)>Right</option>
                        </select>
                        <button type="submit" class="min-h-11 rounded-lg bg-[#003755] px-3 text-sm font-bold text-white">Save spot</button>
                    </form>
                @endif
            @empty
                <p class="mt-3 text-sm">No decorations yet.</p>
            @endforelse
            <a class="mt-3 inline-flex min-h-11 items-center font-semibold underline" href="{{ route('shop') }}#tank-decor">Browse decorations in the Store</a>
        </article>
    </div>
</section>
