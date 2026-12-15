<x-app-layout>
    <x-slot name="title">Profile</x-slot>

    {{-- tank(): het spelletje, zie het script onderaan. Klik in het water om voer te laten vallen. --}}
    <section data-aquarium-screen class="relative flex h-[calc(100dvh-4rem)] min-h-0 flex-col overflow-hidden bg-[#1a8bc4]"
             x-data="tank({{ (int) $user->coins }}, {{ (int) $user->food }}, @js($user->voerOpgehaald()), @js(app()->environment('local') && config('app.aquarium_demo_feed') === true && session('aquarium.demo_food') === true), @js($helpers), @js($animals->isNotEmpty()), @js($nextHelper), {{ (int) $user->aquarium_egg_coins }})"
             x-on:keydown.escape.window="selectedPet = null">
        <h1 class="sr-only">{{ $user->name }}'s aquarium</h1>
        @include('partials.aquarium-toolbar')
        <div x-ref="tank" data-aquarium-water class="relative isolate min-h-0 flex-1 select-none overflow-hidden bg-cover bg-center sm:bg-bottom"
             style="background-image: url('{{ asset('images/ocean-background.svg') }}')"
             @if ($animals->isNotEmpty()) x-on:click="drop($event)" @endif>
            @if ($animals->isEmpty())
                <p class="absolute left-1/2 top-1/2 z-10 w-[calc(100%-2rem)] max-w-xs -translate-x-1/2 -translate-y-1/2 rounded-md bg-white p-4 text-center text-[#003755] shadow-md">
                    Your aquarium is empty.
                    <a href="{{ route('shop') }}" class="block py-2 font-semibold underline">Adopt your first animal</a>
                </p>
            @endif
            <p x-cloak x-show="melding" x-text="melding" role="status" aria-live="polite"
               class="pointer-events-none absolute bottom-16 left-1/2 z-20 max-w-[80%] -translate-x-1/2 rounded-md bg-[#003755] px-3 py-2 text-center text-sm font-semibold text-white"></p>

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

            <x-aquarium :animals="$animals"/>
        </div>
    </section>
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
            syncingHelpers: false,
            rewardImages: {
                coin: '{{ asset('images/coin.png') }}',
                diamond: '{{ asset('images/aquarium/diamond.svg') }}',
                shakti: '{{ asset('images/aquarium/shatki.svg') }}',
            },
            selectedPet: null,

            canvas: null,

            init() {
                this.canvas = this.$el.querySelector('[data-aquarium-water]');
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
                if (event.target.closest('button, a')) return;

                if (this.selectedPet !== null) {
                    this.selectedPet = null;
                    return;
                }

                const tank = this.canvas.getBoundingClientRect();
                this.nieuwVoer(
                    (event.clientX - tank.left) / tank.width * 100,
                    (event.clientY - tank.top) / tank.height * 100,
                );
            },

            // Drop within easy reach instead of sending a lone fish across the whole tank.
            voerKnop() {
                const tank = this.canvas.getBoundingClientRect();
                const current = this.voer.map(pellet => pellet.vis);
                const fish = this.dieren(tank).find(candidate => candidate.vrij && !current.includes(candidate.nr));
                const x = fish ? Math.max(12, Math.min(88, fish.x / tank.width * 100)) : 50;
                const y = fish ? Math.max(12, Math.min(73, fish.y / tank.height * 100 - 5)) : 20;
                this.nieuwVoer(x, y);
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
                return [...this.canvas.querySelectorAll('[data-vis]')].map(el => {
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
                const tank = this.canvas.getBoundingClientRect();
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
                    if (pet.recordMeal(data.amount_fed)) {
                        this.melding = dier.el.dataset.petName + ' grew into an ' + pet.stage + '!';
                    }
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
</script>
