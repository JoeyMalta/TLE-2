<div data-aquarium-toolbar class="absolute left-3 top-3 z-30 w-max max-w-[calc(100%-1.5rem)] text-[#003755] sm:left-4 sm:top-4"
     x-data="{ pinned: false, hover: false }"
     x-on:mouseenter="hover = window.matchMedia('(hover: hover)').matches"
     x-on:mouseleave="hover = false"
     x-on:click.outside="pinned = false; hover = false"
     x-on:keydown.escape.window="pinned = false; hover = false">
    <button type="button" data-gary-target="tank-controls" aria-controls="aquarium-controls"
            :aria-expanded="pinned || hover" x-on:click="pinned = ! pinned; if (!pinned) hover = false"
            class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/60 bg-[#003755] px-3 text-sm font-bold text-white shadow-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
        Tank controls
        <span class="flex items-center gap-1 border-l border-white/40 pl-2" aria-label="Aquarium balance">
            <img src="{{ asset('images/coin.png') }}" class="size-4" alt="">
            <span x-text="coins.toLocaleString('en')">{{ number_format($user->coins) }}</span>
        </span>
        <span aria-hidden="true" x-text="pinned || hover ? '−' : '+'">+</span>
    </button>
    <div id="aquarium-controls" x-cloak x-show="pinned || hover" class="mt-1 flex w-max max-w-full flex-wrap items-center gap-2 rounded-lg border border-[#aadce2] bg-white p-2 shadow-lg sm:max-w-[36rem]" aria-label="Aquarium game controls">

        <div class="order-3 flex shrink-0 items-center gap-1.5 sm:order-none">
            <img src="{{ asset($animals->first()?->item?->image ?? 'images/jellyfish.png') }}" alt="" class="hidden size-9 rounded-full bg-[#e7f7f8] p-1 object-contain sm:block">
            <span class="hidden max-w-28 truncate text-sm font-bold md:block">{{ $user->name }}</span>
            <details class="relative">
                <summary data-gary-target="aquarium-account" class="inline-flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-2 text-sm font-semibold hover:bg-[#e7f7f8] [&::-webkit-details-marker]:hidden">
                    Account <span aria-hidden="true">&rsaquo;</span>
                </summary>
                <div class="absolute left-0 top-full z-30 mt-1 min-w-48 rounded-md border border-[#aadce2] bg-white p-2 shadow-lg">
                    <a href="{{ route('profile.edit') }}" aria-label="Edit profile" data-gary-target="edit-profile" class="flex min-h-11 items-center rounded px-2 text-sm font-semibold hover:bg-[#e7f7f8]">Edit profile</a>
                    <a href="{{ route('donations.index') }}" data-gary-target="donation-history" class="flex min-h-11 items-center rounded px-2 text-sm font-semibold hover:bg-[#e7f7f8]">See my donations</a>
                    @if ($animals->isNotEmpty())
                        @php($creatures = $animals->count().' '.\Illuminate\Support\Str::plural('sea animal', $animals->count()))
                        <x-share-buttons compact :text="'My aquarium on Donocean has '.$creatures.', and every one of them helps to clean the ocean! Join me'"
                            title="Meet my ocean friends" :image="$animals->first()->item->image ?? 'images/jellyfish.png'" :subtitle="$creatures.' and counting'" />
                    @endif
                </div>
            </details>
        </div>

        <div class="flex min-w-0 flex-wrap items-center gap-1.5 sm:gap-2">
            @if ($animals->isNotEmpty())
                <p class="flex shrink-0 items-center gap-1 rounded-md bg-[#e7f7f8] px-2 py-2 text-sm font-bold">
                    <span class="size-2.5 rounded-full bg-[#8B5A2B]" aria-hidden="true"></span>
                    Food: <span x-show="! demoFood" x-text="food">{{ (int) $user->food }}</span><span x-cloak x-show="demoFood">&infin;</span>
                </p>
                <button type="button" x-show="! opgehaald && ! demoFood" x-on:click="voerOphalen()"
                        class="min-h-11 rounded-md bg-[#01CBE1] px-2 text-xs font-bold hover:bg-[#bdeff5] sm:px-3 sm:text-sm"
                        aria-label="Collect today's food">
                    Collect +{{ \App\Models\User::DAILY_FOOD }}
                </button>
                <button type="button" x-on:click="voerKnop()" class="min-h-11 rounded-md bg-[#003755] px-2 text-xs font-bold text-white hover:bg-[#002133] sm:px-3 sm:text-sm">Drop food</button>
                @if (app()->environment('local') && config('app.aquarium_demo_feed') === true)
                    <button type="button" x-on:click="toggleDemoFood()" :aria-pressed="demoFood" aria-label="Demo: unlimited food"
                            class="min-h-11 rounded-md border border-[#aadce2] px-2 text-xs font-semibold hover:bg-[#e7f7f8]">
                        Demo <span x-text="demoFood ? 'On' : 'Off'">Off</span>
                    </button>
                @endif
            @endif
            <p class="flex shrink-0 items-center gap-1 rounded-md bg-[#e7f7f8] px-2 py-2 text-sm font-bold">
                <img src="{{ asset('images/coin.png') }}" alt="" class="size-5">
                <span x-text="coins.toLocaleString('en')">{{ number_format($user->coins) }}</span> coins
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2" data-tank-egg>
            <form x-show="nextHelper" action="{{ route('aquarium.hatch') }}" method="POST" x-on:submit.prevent="buyEggPiece()" class="text-center">
                @csrf
                <input type="hidden" name="helper" :value="nextHelper" value="{{ $nextHelper }}">
                <input type="hidden" name="invested" :value="eggCoins" value="{{ (int) $user->aquarium_egg_coins }}">
                <button type="submit" class="group inline-flex min-h-11 items-center gap-1.5 rounded-md border border-[#aadce2] px-2 text-xs font-bold hover:bg-[#e7f7f8] disabled:opacity-70 sm:text-sm"
                        data-gary-target="egg" aria-label="Buy egg piece for 100 coins" :disabled="eggBusy || coins < 100 || !nextHelper">
                    <span class="relative isolate inline-grid h-7 w-5 shrink-0 place-items-center overflow-hidden rounded-[50%_50%_48%_48%/65%_65%_35%_35%] border border-[#003755] bg-white" aria-hidden="true">
                        <span class="absolute inset-x-0 bottom-0 -z-10 bg-[#01CBE1]" :style="{ height: (eggCoins / 5) + '%' }"></span><span>?</span>
                    </span>
                    <span x-text="'Egg ' + eggCoins + '/500'"></span>
                </button>
                <p class="text-[11px] leading-4 text-[#336078]" x-text="'Next: ' + (eggCoins + 100) + '/500 · 100 coins'"></p>
            </form>
            <span x-show="! nextHelper" x-cloak class="px-1 text-xs font-semibold">Both helpers hatched</span>
            <a href="{{ route('aquarium.workshop') }}#aquarium-helpers" class="inline-flex min-h-11 items-center rounded px-2 text-sm font-semibold underline hover:bg-[#e7f7f8]">Helpers</a>
            <a href="{{ route('aquarium.workshop') }}#aquarium-decorations" class="inline-flex min-h-11 items-center rounded px-2 text-sm font-semibold underline hover:bg-[#e7f7f8]">Decor</a>
        </div>
    </div>
</div>
