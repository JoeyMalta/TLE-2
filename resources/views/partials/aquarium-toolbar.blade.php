{{-- Profielkaart linksonder in het aquarium. Het aquarium is ook je profielpagina, dus bovenaan staan
     je profielfoto, je naam en Edit profile. Daaronder het spelletje: voer, Reef Points en het ei.
     Met het pijltje klap je de kaart in (de browser onthoudt dat). --}}
<div data-aquarium-toolbar class="absolute bottom-3 left-3 z-30 text-[#003755] sm:bottom-4 sm:left-4"
     x-data="{ menuOpen: localStorage.getItem('donocean:tank-menu') === 'open' || (localStorage.getItem('donocean:tank-menu') === null && window.innerHeight >= 640) }"
     x-init="$watch('menuOpen', open => localStorage.setItem('donocean:tank-menu', open ? 'open' : 'closed'))"
     x-on:click.stop>

    {{-- ingeklapt: alleen je profielfoto, naam en Reef Points --}}
    <button type="button" x-show="! menuOpen" x-cloak x-on:click="menuOpen = true"
            data-gary-target="tank-controls" aria-controls="aquarium-controls" :aria-expanded="menuOpen"
            class="flex min-h-11 items-center gap-2 rounded-full bg-white p-1 px-4 text-sm font-semibold shadow-lg hover:bg-[#E1EEF5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
        <img src="{{ asset($animals->first()?->item?->image ?? 'images/jellyfish.png') }}" alt="" class="size-10 rounded-full bg-[#E1EEF5] object-contain p-1">
        <span class="max-w-24 truncate">{{ $user->name }}</span>
        <img src="{{ asset('images/aquarium/reef-points.svg') }}" alt="" class="size-5">
        <span x-text="coins.toLocaleString('en')">{{ number_format($user->coins) }}</span>
        <span class="sr-only">Open profile card</span>
    </button>

    <section id="aquarium-controls" x-show="menuOpen" aria-label="Profile and aquarium"
             class="w-72 cursor-default overflow-hidden rounded-md bg-white shadow-lg">

        {{-- profiel --}}
        <div class="bg-[#003755] px-3 py-3 text-white">
            <div class="flex items-center gap-3">
                <img src="{{ asset($animals->first()?->item?->image ?? 'images/jellyfish.png') }}" alt=""
                     class="size-12 shrink-0 rounded-full bg-white object-contain p-1">
                <p class="min-w-0 flex-1 truncate text-lg font-semibold" title="{{ $user->name }}">{{ $user->name }}</p>
                <button type="button" x-on:click="menuOpen = false" aria-label="Hide profile card" title="Hide"
                        class="flex size-11 shrink-0 items-center justify-center rounded-full hover:bg-white/15 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
            </div>
            <div class="mt-2 grid grid-cols-2 gap-2 text-sm font-semibold">
                <a href="{{ route('profile.edit') }}" data-gary-target="edit-profile"
                   class="flex min-h-11 items-center justify-center gap-1 whitespace-nowrap rounded-sm bg-white text-[#003755] hover:bg-[#E1EEF5]">
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z"/>
                    </svg>Edit profile</a>
                <a href="{{ route('donations.index') }}" data-gary-target="donation-history"
                   class="flex min-h-11 items-center justify-center whitespace-nowrap rounded-sm bg-white text-[#003755] hover:bg-[#E1EEF5]">See my donations</a>
            </div>
        </div>

        <div class="px-3 pb-3">
            @if ($animals->isNotEmpty())
                {{-- voer: elke dag nieuw --}}
                <div class="flex items-center justify-between gap-2 pt-1">
                    <p class="font-semibold">
                        <span class="inline-block size-3 rounded-full border border-[#5C3A1A] bg-[#8B5A2B]" aria-hidden="true"></span>
                        Food: <span x-show="! demoFood" x-text="food">{{ (int) $user->food }}</span><span x-cloak x-show="demoFood">Unlimited</span>
                    </p>
                    <button type="button" x-on:click="voerKnop()" class="min-h-11 text-sm font-semibold underline">Drop food</button>
                </div>
                <button type="button" x-show="! opgehaald && ! demoFood" x-on:click="voerOphalen()"
                        class="mb-1 min-h-11 w-full rounded-sm bg-[#003755] px-3 text-sm font-semibold text-white hover:bg-[#002133]">
                    Collect today's food (+{{ \App\Models\User::DAILY_FOOD }})
                </button>
                @if (app()->environment('local') && config('app.aquarium_demo_feed') === true)
                    <button type="button" x-on:click="toggleDemoFood()" x-bind:aria-pressed="demoFood"
                            class="text-xs text-gray-600 underline">
                        Demo: unlimited food <span x-text="demoFood ? 'on' : 'off'">off</span>
                    </button>
                @endif
            @endif

            {{-- Reef Points en waar je ze aan uitgeeft --}}
            <div class="flex items-center justify-between gap-2 border-t border-gray-200 text-sm">
                <p class="flex items-center gap-1 font-semibold" aria-label="Aquarium balance">
                    <img src="{{ asset('images/aquarium/reef-points.svg') }}" alt="" class="size-5">
                    <span x-text="coins.toLocaleString('en')">{{ number_format($user->coins) }}</span> Reef Points
                </p>
                <p class="flex gap-3">
                    <a href="{{ route('aquarium.workshop') }}#aquarium-decorations" class="inline-flex min-h-11 items-center font-semibold underline">Decor</a>
                    <a href="{{ route('aquarium.workshop') }}#aquarium-helpers" class="inline-flex min-h-11 items-center font-semibold underline">Helpers</a>
                </p>
            </div>

            {{-- het ei: een verrassing tot het uitkomt. Elke klik is een stukje van 100 Reef Points, bij 500 komt de helper uit --}}
            <div class="flex items-center gap-3 border-t border-gray-200 pt-3" data-tank-egg>
                <form x-show="nextHelper" action="{{ route('aquarium.hatch') }}" method="POST" x-on:submit.prevent="buyEggPiece()" class="shrink-0">
                    @csrf
                    <input type="hidden" name="helper" :value="nextHelper" value="{{ $nextHelper }}">
                    <input type="hidden" name="invested" :value="eggCoins" value="{{ (int) $user->aquarium_egg_coins }}">
                    <button type="submit" class="relative block h-16 w-12 overflow-hidden rounded-[50%_50%_48%_48%/65%_65%_35%_35%] border-2 border-[#003755] bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]"
                            :class="(eggBusy || coins < 100 || !nextHelper) && 'opacity-75'"
                            data-gary-target="egg" aria-label="Buy egg piece for 100 Reef Points" :disabled="eggBusy || coins < 100 || !nextHelper">
                        <span class="absolute inset-x-0 bottom-0 bg-[#01CBE1] transition-all" :style="{ height: (eggCoins / 5) + '%' }"></span>
                        <span class="absolute inset-0 grid place-items-center text-2xl font-bold" aria-hidden="true">?</span>
                    </button>
                </form>
                <div class="min-w-0 text-sm">
                    <p x-text="nextHelper ? 'Mystery egg' : 'Both helpers hatched'" class="font-semibold"></p>
                    <template x-if="nextHelper">
                        <div>
                            <p x-text="eggCoins + ' / 500 Reef Points'"></p>
                            <p class="text-xs text-gray-600" x-text="coins < 100 ? 'Save 100 Reef Points to click the egg' : 'Click the egg: 100 Reef Points a piece'"></p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </section>
</div>
