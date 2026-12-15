<x-app-layout class="bg-cover bg-bottom bg-no-repeat"
              style="background-image: url('{{ asset('images/ocean-background.svg') }}')">
    <x-slot name="title">Profile</x-slot>

    {{-- tank(): het spelletje, zie het script onderaan. Klik in het water om voer te laten vallen. --}}
    <section class="relative w-full h-[calc(100vh-75px)] overflow-hidden select-none"
             x-data="tank({{ (int) $user->coins }}, {{ (int) $user->food }}, @js($user->voerOpgehaald()), @js(app()->environment('local') && config('app.aquarium_demo_feed') === true && session('aquarium.demo_food') === true), @js($helpers), @js($animals->isNotEmpty()), @js($nextHelper), {{ (int) $user->aquarium_egg_coins }})"
             x-on:keydown.escape.window="selectedPet = null"
             @if ($animals->isNotEmpty()) x-on:click="drop($event)" style="cursor: crosshair" @endif>
        {{-- pointer-events-none: zo kan je door de lege ruimte heen op de diertjes klikken --}}
        <div class="relative flex flex-col items-center gap-6 py-6 z-10 pointer-events-none [&>*]:pointer-events-auto"
             id="content">
            <div class="relative size-32">
                <div
                    class="flex size-full items-center justify-center overflow-hidden rounded-full bg-white outline outline-1 outline-black">
                    {{-- profielplaatje: je eerste diertje, of een icoontje als je er nog geen hebt --}}
                    @if ($animals->isNotEmpty())
                        <img src="{{ asset($animals->first()->item->image) }}" alt="Profile picture"
                             class="size-20 object-contain">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                             class="size-24 text-[#003755]" aria-hidden="true">
                            <path fill-rule="evenodd"
                                  d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                  clip-rule="evenodd"/>
                        </svg>
                    @endif
                </div>

                <a href="{{ route('profile.edit') }}" aria-label="Edit profile" data-gary-target="edit-profile"
                   class="absolute -bottom-1 -right-1 text-[#1f2937] transition-colors hover:text-[#00AEC1]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                         stroke="currentColor" class="size-8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                    </svg>
                </a>
            </div>

            <h1 class="text-2xl font-semibold text-white drop-shadow">{{ $user->name }}</h1>

            {{-- net een ei geopend --}}

            {{-- je aquarium delen op Instagram of X (#68) --}}
            @if ($animals->isNotEmpty())
                @php
                    $aantal = $animals->count();
                    $dieren = $aantal . ' ' . \Illuminate\Support\Str::plural('sea animal', $aantal);
                @endphp
                <x-share-buttons compact
                                 :text="'My aquarium on Donocean has ' . $dieren . ', and every one of them helps to clean the ocean! Join me'"
                                 title="Meet my ocean friends"
                                 :image="$animals->first()->item->image ?? 'images/jellyfish.png'"
                                 :subtitle="$dieren . ' and counting'"/>
            @endif

            @if ($animals->isEmpty())
                <p class="mx-6 px-4 py-3 bg-white/90 rounded-md text-center">
                    Your aquarium is still empty.
                    <a href="{{ route('shop') }}" class="font-semibold underline">Adopt your first animal</a>
                </p>
            @endif

            <a data-gary-target="donation-history" href="{{ route('donations.index') }}"
               class="mt-16 sm:mt-40 h-14 w-72 rounded-sm bg-[#01CBE1] px-6 text-base font-semibold inline-flex items-center justify-center text-[#003755] transition-colors hover:bg-[#00AEC1] focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-[#0f3556]">
                See my donations
            </a>
        </div>

        <div class="absolute bottom-6 right-6 z-20">
            <button id="visibility-toggle" type="button" aria-pressed="false" aria-label="Hide or show content">

                <svg id="icon-eye" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                     style="opacity: 0.5;">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>

                <svg id="icon-eye-off" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                     style="display: none; opacity: 0.5;">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
            </button>
        </div>

        <div class="pointer-events-none absolute inset-x-0 bottom-5 z-0 grid grid-cols-3 items-end px-[18%]" aria-hidden="true">
            @foreach ([1, 2, 3] as $slot)
                @php($placed = $decorations->firstWhere('slot', $slot))
                <div class="flex justify-center">
                    @if ($placed && ($decoration = config('aquarium.decorations.'.$placed->decoration)))
                        <img src="{{ asset($decoration['image']) }}" alt="" class="h-14 w-full max-w-24 object-contain sm:h-24">
                    @endif
                </div>
            @endforeach
        </div>
        <img x-show="helpers.includes('seahorse')" x-cloak src="{{ asset('images/aquarium/seahorse.svg') }}" alt="Seahorse helper"
             class="pointer-events-none absolute left-[14%] top-[25%] z-0 size-14 object-contain sm:size-20">
        <img x-show="helpers.includes('snail')" x-cloak src="{{ asset('images/aquarium/snail.svg') }}" alt="Snail helper"
             class="pointer-events-none absolute bottom-3 right-[22%] z-0 w-14 object-contain sm:w-20">

        {{-- voer en munten in de tank --}}
        <template x-for="brokje in voer" :key="brokje.id">
            <div
                class="absolute z-0 size-3 -ml-1.5 -mt-1.5 rounded-full bg-[#8B5A2B] border border-[#5C3A1A] pointer-events-none"
                :style="`left: ${brokje.x}%; top: ${brokje.y}%`"></div>
        </template>
        <template x-for="munt in munten" :key="munt.id">
            <button type="button" x-on:click.stop="pak(munt)" x-bind:disabled="munt.claiming"
                    x-bind:aria-label="'Pick up ' + munt.type + ' (' + munt.value + ' coins)'"
                    class="absolute z-[12] grid size-11 -ml-5 -mt-5 place-items-center transition-[top] duration-[9500ms] ease-linear focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                    :style="{ left: munt.x + '%', top: munt.y + '%' }">
                <img :src="rewardImages[munt.type]" alt=""
                     class="size-10 object-contain motion-safe:animate-[munt_1.2s_ease-in-out_infinite]">
                <span x-text="'+' + munt.value" class="absolute -bottom-1 rounded-full bg-[#003755] px-1 text-[10px] font-bold leading-4 text-white"></span>
            </button>
        </template>

        {{-- het spelletje: dagelijks voer, voeren en het ei. Geen gokken: je ziet wat er in het ei zit. --}}
            <div class="absolute bottom-6 left-6 z-20 w-64 max-w-[calc(100%-6.5rem)] bg-white rounded-md p-3 text-[#003755] cursor-default"
                 x-on:click.stop>
                @if ($animals->isNotEmpty())
                {{-- voer: elke dag nieuw --}}
                <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold">
                        <span class="inline-block size-3 rounded-full bg-[#8B5A2B] border border-[#5C3A1A]" aria-hidden="true"></span>
                        Food: <span x-show="! demoFood" x-text="food">{{ (int) $user->food }}</span><span x-cloak x-show="demoFood">Unlimited</span>
                    </p>
                    <button type="button" x-on:click="voerKnop()" class="text-sm font-semibold underline">Drop food</button>
                </div>
                @if (app()->environment('local') && config('app.aquarium_demo_feed') === true)
                    <button type="button" x-on:click="toggleDemoFood()" x-bind:aria-pressed="demoFood"
                            class="mt-1 min-h-11 w-full rounded border border-[#003755]/30 px-2 text-sm font-semibold">
                        Demo: unlimited food <span x-text="demoFood ? 'On' : 'Off'">Off</span>
                    </button>
                @endif
                <button type="button" x-show="! opgehaald && ! demoFood" x-on:click="voerOphalen()"
                        class="mt-2 w-full px-3 py-2 rounded-sm bg-[#003755] text-white text-sm font-semibold hover:bg-[#002133]">
                    Collect today's food (+{{ \App\Models\User::DAILY_FOOD }})
                </button>
                <p x-cloak x-show="opgehaald" class="text-xs text-gray-600 mt-1">Tap the water to feed your animals</p>
                @endif
                {{-- melding, bijvoorbeeld als je voer op is (wordt ook voorgelezen) --}}
                <p x-text="melding" role="status" class="text-xs font-semibold mt-1"></p>

                <div class="mt-2 flex flex-wrap items-center justify-between gap-x-2 gap-y-1 border-t border-[#003755]/20 pt-2 text-sm">
                    <p class="flex items-center gap-1 font-bold">
                        <img src="{{ asset('images/coin.png') }}" alt="" class="size-5">
                        <span x-text="coins.toLocaleString('en')">{{ number_format($user->coins) }}</span> coins
                    </p>
                    <a href="#tank-upgrades" class="inline-flex min-h-11 items-center font-semibold underline" x-on:click.stop>Decor</a>
                </div>
                <div class="mt-1 flex flex-col items-center gap-1 border-t border-[#003755]/20 pt-2 text-center" data-tank-egg>
                    <form x-show="nextHelper" action="{{ route('aquarium.hatch') }}" method="POST" x-on:submit.prevent="buyEggPiece()" class="shrink-0">
                        @csrf
                        <input type="hidden" name="helper" :value="nextHelper" value="{{ $nextHelper }}">
                        <input type="hidden" name="invested" :value="eggCoins" value="{{ (int) $user->aquarium_egg_coins }}">
                        <button type="submit" class="relative block h-14 w-11 overflow-hidden rounded-[50%_50%_48%_48%/65%_65%_35%_35%] border-2 border-[#003755] bg-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755] disabled:opacity-70"
                                data-gary-target="egg" aria-label="Buy egg piece for 100 coins" :disabled="eggBusy || coins < 100 || !nextHelper">
                            <span class="absolute inset-x-0 bottom-0 bg-[#01CBE1] transition-[height]" :style="{ height: (eggCoins / 5) + '%' }"></span>
                            <img class="absolute inset-0 m-auto size-9 object-contain" aria-hidden="true" alt=""
                                 :src="eggSprites[nextHelper]">
                        </button>
                    </form>
                    <div class="min-w-0 text-xs leading-snug">
                        <p x-text="nextHelper ? eggLabels[nextHelper] + ' egg' : 'Both helpers hatched'" class="text-sm font-bold"></p>
                        <template x-if="nextHelper">
                            <div>
                                <p x-text="eggCoins + ' / 500 coins'"></p>
                                <p x-text="'Next piece: 100 coins → ' + (eggCoins + 100) + ' / 500'"></p>
                                <p x-show="coins < 100" class="text-slate-600">Save 100 coins to click the egg.</p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

        <x-aquarium :animals="$animals"/>
    </section>
    @include('partials.aquarium-upgrades')
</x-app-layout>
<script>
    // Het spelletje in je aquarium: voer laten vallen, het dichtstbijzijnde diertje jaagt erop,
    // na het eten laat een dier soms een beloning vallen; koop helpers of decoratie met de opbrengst.
    // Voer haal je elke dag op. De server houdt bij hoeveel voer en munten je hebt (AquariumController).
    function tank(coins, food, opgehaald, demoFood, helpers, hasAnimals, nextHelper, eggCoins) {
        return {
            coins: coins,

            food: food,
            demoFood: demoFood,
            switchingDemoFood: false,
            opgehaald: opgehaald,
            melding: '',
            voer: [],
            munten: [],
            teller: 0,
            tikken: 0,
            loop: null,
            helpers,
            hasAnimals,
            nextHelper,
            eggCoins,
            eggBusy: false,
            eggLabels: { seahorse: 'Seahorse', snail: 'Snail' },
            eggSprites: {
                seahorse: '{{ asset('images/aquarium/seahorse.svg') }}',
                snail: '{{ asset('images/aquarium/snail.svg') }}',
            },
            syncingHelpers: false,
            rewardImages: {
                coin: '{{ asset('images/coin.png') }}',
                diamond: '{{ asset('images/aquarium/diamond.svg') }}',
                shakti: '{{ asset('images/aquarium/shatki.svg') }}',
            },
            selectedPet: null,

            init() {
                if (this.helpers.length > 0) this.syncHelpers();
                this.helperTimer = setInterval(() => this.syncHelpers(), 10000);
            },

            destroy() {
                clearInterval(this.helperTimer);
                clearInterval(this.loop);
            },

            updateBalance(balance) {
                if (!Number.isInteger(balance)) return;
                this.coins = balance;
                window.dispatchEvent(new CustomEvent('aquarium-balance', { detail: balance }));
            },

            async buyEggPiece() {
                if (this.eggBusy || !this.nextHelper || this.coins < 100) return;
                this.eggBusy = true;
                try {
                    const data = await this.post('{{ route('aquarium.hatch') }}', { helper: this.nextHelper, invested: this.eggCoins });
                    if (!Number.isInteger(data.invested)) {
                        this.melding = data.errors?.egg?.[0] ?? 'Could not buy this piece. Try again.';
                        return;
                    }
                    this.updateBalance(data.coins);
                    this.eggCoins = data.invested;
                    this.helpers = data.helpers;
                    this.nextHelper = data.next_helper;
                    window.dispatchEvent(new CustomEvent('aquarium-helpers', { detail: data }));
                    this.melding = data.hatched
                        ? this.eggLabels[data.hatched] + ' hatched!'
                        : 'Piece added: ' + data.invested + ' / 500 coins.';
                } catch {
                    this.melding = 'Could not buy this piece. Try again.';
                } finally {
                    this.eggBusy = false;
                }
            },

            async syncHelpers() {
                if (document.hidden || this.syncingHelpers || this.helpers.length === 0) return;
                this.syncingHelpers = true;
                try {
                    const state = await this.post('{{ route('aquarium.helpers.status') }}');
                    this.updateBalance(state.coins);
                    if (state.collected > 0) this.melding = 'Snail collected ' + state.collected + ' coins.';
                    if (Number.isInteger(state.food)) this.food = state.food;
                    if (state.food_added > 0 && this.hasAnimals) this.voerKnop();
                } catch {
                    // Helpers will retry on the next heartbeat; the manual controls remain usable.
                } finally {
                    this.syncingHelpers = false;
                }
            },

            // klik in het water: voer op die plek
            drop(event) {
                if (event.target.closest('button, a, #content > *')) return;

                if (this.selectedPet !== null) {
                    this.selectedPet = null;
                    return;
                }

                const tank = this.$root.getBoundingClientRect();
                this.nieuwVoer(
                    (event.clientX - tank.left) / tank.width * 100,
                    (event.clientY - tank.top) / tank.height * 100,
                );
            },

            // knop "Drop food": ergens bovenin
            voerKnop() {
                this.nieuwVoer(10 + Math.random() * 80, 5);
            },

            // je voer van vandaag ophalen
            voerOphalen() {
                this.post('{{ route('aquarium.daily-food') }}').then(data => {
                    if (!Number.isInteger(data.food)) throw new Error('Food not available.');
                    this.food = data.food;
                    this.opgehaald = true;
                    this.melding = '';
                }).catch(() => { this.melding = 'Could not collect food. Try again.'; });
            },

            async toggleDemoFood() {
                if (this.switchingDemoFood) return;
                this.switchingDemoFood = true;
                try {
                    const data = await this.post('{{ route('aquarium.demo-food') }}', { enabled: !this.demoFood });
                    if (typeof data.enabled !== 'boolean') throw new Error('Demo food unavailable.');
                    this.demoFood = data.enabled;
                    this.food = data.food;
                    this.melding = '';
                } catch {
                    this.melding = 'Could not change demo mode.';
                } finally {
                    this.switchingDemoFood = false;
                }
            },

            nieuwVoer(x, y) {
                if (this.voer.length >= 5) return;

                // geen voer meer: eerst je voer van vandaag ophalen, of morgen terugkomen
                if (!this.demoFood && this.food < 1) {
                    this.melding = this.opgehaald ? 'No food left. Come back tomorrow!' : "Collect today's food first.";
                    return;
                }

                // alvast eraf, zo kan je niet vaker klikken dan je voer hebt
                const spentFood = !this.demoFood;
                if (spentFood) this.food--;
                this.melding = '';

                this.post('{{ route('aquarium.feed') }}').then(data => {
                    // de server zegt nee (bijvoorbeeld in een ander tabblad al gevoerd)
                    if (!Number.isInteger(data.food)) throw new Error('Food not available.');
                    if (data.message) {
                        this.food = data.food;
                        this.melding = data.message;
                        return;
                    }

                    this.voer.push({ id: ++this.teller, x: x, y: y, vis: null, opBodem: 0, pellet: data.pellet });

                    // de spel-loop draait alleen als er voer in de tank ligt
                    if (! this.loop) {
                        this.loop = setInterval(() => this.tik(), 100);
                    }
                }).catch(() => {
                    if (spentFood) this.food++;
                    this.melding = 'Could not drop food. Try again.';
                });
            },

            // POST naar de server (met het csrf-token), geeft de json terug
            post(url, data) {
                return fetch(url, {
                    method: 'POST',
                    body: data ? JSON.stringify(data) : null,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                }).then(response => response.json());
            },

            // waar zitten de diertjes nu (in pixels binnen de tank)
            dieren(tank) {
                return [...this.$root.querySelectorAll('[data-vis]')].map(el => {
                    const plaatje = el.querySelector('img').getBoundingClientRect();
                    return {
                        el: el,
                        nr: Number(el.dataset.vis),
                        feedUrl: el.dataset.feedUrl,
                        x: plaatje.left - tank.left + plaatje.width / 2,
                        y: plaatje.top - tank.top + plaatje.height / 2,
                        breedte: plaatje.width,
                        vrij: !Alpine.$data(el).paused,
                    };
                });
            },

            // elke 100ms: voer zakt, diertjes jagen erop
            tik() {
                if (this.voer.length === 0) {
                    clearInterval(this.loop);
                    this.loop = null;
                    return;
                }

                this.tikken++;
                const tank = this.$root.getBoundingClientRect();
                const dieren = this.dieren(tank);

                for (const brokje of [...this.voer]) {
                    // langzaam naar de bodem zakken, en na een tijdje op de bodem is het weg
                    if (brokje.y < 88) {
                        brokje.y += 0.3;
                    } else if (++brokje.opBodem > 80) {
                        this.voer = this.voer.filter(b => b.id !== brokje.id);
                        continue;
                    }

                    const bx = brokje.x / 100 * tank.width;
                    const by = brokje.y / 100 * tank.height;

                    // nog geen jager? dan het dichtstbijzijnde diertje dat nog niks aan het jagen is
                    const bezet = this.voer.map(b => b.vis);
                    if (brokje.vis === null) {
                        const kandidaten = dieren
                            .filter(d => d.vrij && !bezet.includes(d.nr))
                            .sort((a, b) => Math.hypot(a.x - bx, a.y - by) - Math.hypot(b.x - bx, b.y - by));
                        if (kandidaten.length === 0) continue;
                        brokje.vis = kandidaten[0].nr;
                    }

                    const dier = dieren.find(d => d.nr === brokje.vis);
                    if (!dier || !dier.vrij) {
                        brokje.vis = null;
                        continue;
                    }

                    const afstand = Math.hypot(dier.x - bx, dier.y - by);

                    // dichtbij genoeg: hap!
                    if (afstand < dier.breedte * 0.3) {
                        this.opgegeten(brokje, dier, tank);
                        continue;
                    }

                    // elke 300ms een nieuw doel, zo blijft hij het zakkende brokje volgen
                    if (this.tikken % 3 === 0) {
                        const midX = dier.x - dier.el.offsetLeft;
                        const midY = dier.y - dier.el.offsetTop;
                        window.dispatchEvent(new CustomEvent('jaag', {
                            detail: {
                                vis: dier.nr,
                                left: (bx - midX) / tank.width * 100,
                                top: (by - midY) / tank.height * 100,
                                // vaste snelheid: 220 pixels per seconde
                                ms: Math.max(300, afstand / 0.22),
                            },
                        }));
                    }
                }
            },

            async opgegeten(brokje, dier, tank) {
                this.voer = this.voer.filter(b => b.id !== brokje.id);
                window.dispatchEvent(new CustomEvent('klaar', { detail: { vis: dier.nr } }));

                try {
                    const data = await this.post(dier.feedUrl, { pellet: brokje.pellet });
                    if (!Number.isInteger(data.amount_fed)) throw new Error('Feeding not counted.');
                    const pet = Alpine.$data(dier.el);
                    pet.amountFed = Math.max(pet.amountFed, data.amount_fed);
                    this.updateBalance(data.coins);
                    if (!data.reward) return;

                    const reward = data.reward;
                    const x = Math.max(9, Math.min(91, dier.x / tank.width * 100));
                    const y = Math.max(8, Math.min(72, dier.y / tank.height * 100));
                    this.munten.push({ ...reward, x, y, claiming: false });
                    setTimeout(() => {
                        const drop = this.munten.find(m => m.id === reward.id);
                        if (drop) drop.y = Math.min(82, y + 22);
                    }, 50);
                    setTimeout(() => {
                        this.munten = this.munten.filter(m => m.id !== reward.id);
                        if (this.helpers.includes('snail')) this.syncHelpers();
                    }, (reward.expires_in || 15) * 1000);
                } catch {
                    this.melding = 'Feeding count could not be updated.';
                }
            },

            async pak(munt) {
                if (munt.claiming) return;
                munt.claiming = true;
                try {
                    const data = await this.post('{{ route('aquarium.coin') }}', { reward_id: munt.id });
                    if (!Number.isInteger(data.coins)) {
                        this.munten = this.munten.filter(m => m.id !== munt.id);
                        this.melding = 'That drop is no longer available.';
                        return;
                    }
                    this.updateBalance(data.coins);
                    this.munten = this.munten.filter(m => m.id !== munt.id);
                    this.melding = '+' + munt.value + (munt.value === 1 ? ' coin' : ' coins');
                } catch {
                    munt.claiming = false;
                    this.melding = 'Could not collect the drop. Try again.';
                }
            },
        };
    }

    const btn = document.getElementById("visibility-toggle");
    const eyeOpen = document.getElementById("icon-eye");
    const eyeClosed = document.getElementById("icon-eye-off");
    const content = document.getElementById('content')

    btn.addEventListener("click", () => {
        const isHidden = eyeClosed.style.display !== "none";
        eyeOpen.style.display = isHidden ? "block" : "none";
        eyeClosed.style.display = isHidden ? "none" : "block";
        content.style.display = isHidden ? "" : "none";
        btn.setAttribute("aria-pressed", String(!isHidden));
    });
</script>
