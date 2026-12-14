<x-app-layout class="bg-cover bg-bottom bg-no-repeat"
              style="background-image: url('{{ asset('images/ocean-background.svg') }}')">
    <x-slot name="title">Profile</x-slot>

    {{-- tank(): het spelletje, zie het script onderaan. Klik in het water om voer te laten vallen. --}}
    <section class="relative w-full h-[calc(100vh-75px)] overflow-hidden select-none"
             x-data="tank({{ (int) $user->coins }}, {{ \App\Models\User::EGG_COINS }}, {{ (int) $user->food }}, @js($user->voerOpgehaald()))"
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

                <a href="{{ route('profile.edit') }}" aria-label="Edit profile"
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
            @if (session('hatched_animal'))
                <p role="status" class="mx-6 flex items-center gap-3 px-4 py-3 bg-white/90 rounded-md font-semibold">
                    <img src="{{ asset(session('hatched_animal')['image'] ?? 'images/golden-fishy.png') }}" alt=""
                         class="h-12 w-auto drop-shadow-[0_0_12px_rgba(255,215,0,0.9)]">
                    Your egg hatched! {{ session('hatched_animal')['name'] }} is swimming in your aquarium now.
                </p>
            @endif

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

            <a href="{{ route('donations.index') }}"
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

        {{-- voer en munten in de tank --}}
        <template x-for="brokje in voer" :key="brokje.id">
            <div class="absolute z-0 size-3 -ml-1.5 -mt-1.5 rounded-full bg-[#8B5A2B] border border-[#5C3A1A] pointer-events-none"
                :style="`left: ${brokje.x}%; top: ${brokje.y}%`"></div>
        </template>
        <template x-for="munt in munten" :key="munt.id">
            <button type="button" x-on:click.stop="pak(munt)" aria-label="Pick up coin"
                    class="absolute z-[5] -ml-5 -mt-5 transition-all"
                    :class="munt.naarEi ? 'duration-700 ease-in scale-50' : 'duration-[8000ms] ease-linear'"
                    :style="`left: ${munt.x}%; top: ${munt.y}%`">
                <img src="{{ asset('images/coin.png') }}" alt="coin"
                     class="w-10 h-10 object-contain animate-[munt_1.2s_ease-in-out_infinite]">
            </button>
        </template>

        {{-- het spelletje: dagelijks voer, voeren en het ei. Geen gokken: je ziet wat er in het ei zit. --}}
        @if ($animals->isNotEmpty())
            <div class="absolute bottom-6 left-6 z-20 w-64 max-w-[calc(100%-6.5rem)] bg-white/90 rounded-md p-3 text-[#003755] cursor-default"
                 x-on:click.stop>
                {{-- voer: elke dag nieuw --}}
                <div class="flex items-center justify-between gap-2">
                    <p class="font-semibold">
                        <span class="inline-block size-3 rounded-full bg-[#8B5A2B] border border-[#5C3A1A]" aria-hidden="true"></span>
                        Food: <span x-text="food">{{ (int) $user->food }}</span>
                    </p>
                    <button type="button" x-on:click="voerKnop()" class="text-sm font-semibold underline">Drop food</button>
                </div>
                <button type="button" x-show="! opgehaald" x-on:click="voerOphalen()"
                        class="mt-2 w-full px-3 py-2 rounded-sm bg-[#003755] text-white text-sm font-semibold hover:bg-[#002133]">
                    Collect today's food (+{{ \App\Models\User::DAILY_FOOD }})
                </button>
                <p x-cloak x-show="opgehaald" class="text-xs text-gray-600 mt-1">Tap the water to feed your animals</p>
                {{-- melding, bijvoorbeeld als je voer op is (wordt ook voorgelezen) --}}
                <p x-text="melding" role="status" class="text-xs font-semibold mt-1"></p>

                {{-- het ei: je ziet van tevoren welk diertje erin zit, en openen is gratis --}}
                @if ($eiDier)
                    <div class="mt-3 pt-3 border-t border-[#003755]/20 flex items-center gap-4">
                        {{-- het ei loopt langzaam vol met munten --}}
                        <div class="relative shrink-0">
                            <span x-cloak x-show="wiebel" x-transition.opacity.duration.300ms
                                  class="absolute -top-6 left-1/2 -translate-x-1/2 font-bold text-yellow-500 drop-shadow">+1</span>
                            <div x-ref="ei"
                                 class="relative w-14 h-[4.5rem] rounded-[50%_50%_50%_50%/60%_60%_40%_40%] border-[3px] border-[#003755] bg-white overflow-hidden"
                                 :class="{ 'animate-[wiebel_0.5s_ease-in-out]': wiebel, 'animate-[wiebel_1s_ease-in-out_infinite] ring-4 ring-yellow-300': coins >= egg }"
                                 aria-hidden="true">
                                <div class="absolute bottom-0 inset-x-0 bg-[#01CBE1] transition-all duration-1000 ease-out"
                                     :style="`height: ${Math.min(100, coins / egg * 100)}%`"></div>
                                {{-- doorzichtig ei: het diertje zit erin --}}
                                <img src="{{ asset($eiDier->image ?? 'images/golden-fishy.png') }}" alt=""
                                     class="absolute inset-0 m-auto w-10 h-auto">
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold">{{ $eiDier->name }} egg</p>
                            <p class="text-sm" x-show="coins < egg"><span x-text="coins">{{ $user->coins }}</span>/<span x-text="egg">{{ \App\Models\User::EGG_COINS }}</span> coins</p>
                            <form x-cloak x-show="coins >= egg" method="POST" action="{{ route('aquarium.hatch') }}">
                                @csrf
                                <button type="submit" class="mt-1 px-3 py-1 rounded-sm bg-[#003755] text-white text-sm font-semibold hover:bg-[#002133]">
                                    Open egg
                                </button>
                            </form>
                            <p class="text-xs text-gray-600 mt-1">Free, no luck involved</p>
                        </div>
                    </div>
                @endif
            <div
                class="absolute bottom-6 left-6 z-20 flex items-center gap-4 bg-white/90 rounded-md p-3 text-[#003755] cursor-default"
                x-on:click.stop>
                {{-- het ei loopt langzaam vol met munten --}}
                <div class="relative">
                <span x-cloak x-show="wiebel" x-transition.opacity.duration.300ms
                      class="absolute -top-6 left-1/2 -translate-x-1/2 font-bold text-yellow-500 drop-shadow">+1</span>
                    <div x-ref="ei"
                         class="relative w-14 h-[4.5rem] rounded-[50%_50%_50%_50%/60%_60%_40%_40%] border-[3px] border-[#003755] bg-white overflow-hidden"
                         :class="{ 'animate-[wiebel_0.5s_ease-in-out]': wiebel, 'animate-[wiebel_1s_ease-in-out_infinite] ring-4 ring-yellow-300': coins >= egg }"
                         aria-hidden="true">
                        <div class="absolute bottom-0 inset-x-0 bg-[#01CBE1] transition-all duration-1000 ease-out"
                             :style="`height: ${Math.min(100, coins / egg * 100)}%`"></div>
                        {{-- stippen op het ei --}}
                        <span class="absolute top-3 left-3 size-2 rounded-full bg-[#003755]/30"></span>
                        <span class="absolute top-7 right-3 size-3 rounded-full bg-[#003755]/30"></span>
                    </div>
                </div>
                <div>
                    <p class="font-semibold">Special egg</p>
                    <p class="text-sm" x-show="coins < egg"><span x-text="coins">{{ $user->coins }}</span>/<span
                            x-text="egg">{{ \App\Models\User::EGG_COINS }}</span> coins</p>
                    <a x-cloak x-show="coins >= egg" href="{{ route('payment', ['egg' => 1]) }}"
                       class="inline-block mt-1 px-3 py-1 rounded-sm bg-[#003755] text-white text-sm font-semibold hover:bg-[#002133]">
                        Hatch it with a donation
                    </a>
                    <p class="text-xs text-gray-600 mt-1">Tap the water to feed your animals</p>
                    <button type="button" x-on:click="voerKnop()" class="text-xs underline">Drop food</button>
                </div>
            </div>
        @endif

        <x-aquarium :animals="$animals"/>
    </section>
</x-app-layout>
<script>
    // Het spelletje in je aquarium: voer laten vallen, het dichtstbijzijnde diertje jaagt erop,
    // na het eten laat hij een munt vallen en met munten vul je het ei.
    // Voer haal je elke dag op. De server houdt bij hoeveel voer en munten je hebt (AquariumController).
    function tank(coins, egg, food, opgehaald) {
        return {
            coins: coins,
            egg: egg,
            food: food,
            opgehaald: opgehaald,
            melding: '',
            voer: [],
            munten: [],
            teller: 0,
            tikken: 0,
            loop: null,
            wiebel: false,

            // klik in het water: voer op die plek
            drop(event) {
                if (event.target.closest('button, a, #content > *')) return;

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
                    this.food = data.food;
                    this.opgehaald = true;
                    this.melding = '';
                });
            },

            nieuwVoer(x, y) {
                if (this.voer.length >= 5) return;

                // geen voer meer: eerst je voer van vandaag ophalen, of morgen terugkomen
                if (this.food < 1) {
                    this.melding = this.opgehaald ? 'No food left. Come back tomorrow!' : "Collect today's food first.";
                    return;
                }

                // alvast eraf, zo kan je niet vaker klikken dan je voer hebt
                this.food--;
                this.melding = '';

                this.post('{{ route('aquarium.feed') }}').then(data => {
                    // de server zegt nee (bijvoorbeeld in een ander tabblad al gevoerd)
                    if (data.message) {
                        this.food = data.food;
                        this.melding = data.message;
                        return;
                    }

                    this.voer.push({ id: ++this.teller, x: x, y: y, vis: null, opBodem: 0 });
                this.voer.push({id: ++this.teller, x: x, y: y, vis: null, opBodem: 0});

                    // de spel-loop draait alleen als er voer in de tank ligt
                    if (! this.loop) {
                        this.loop = setInterval(() => this.tik(), 100);
                    }
                });
            },

            // POST naar de server (met het csrf-token), geeft de json terug
            post(url) {
                return fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                }).then(response => response.json());
                // de spel-loop draait alleen als er voer in de tank ligt
                if (!this.loop) {
                    this.loop = setInterval(() => this.tik(), 100);
                }
            },

            // waar zitten de diertjes nu (in pixels binnen de tank)
            dieren(tank) {
                return [...this.$root.querySelectorAll('[data-vis]')].map(el => {
                    const plaatje = el.querySelector('img').getBoundingClientRect();
                    return {
                        el: el,
                        nr: Number(el.dataset.vis),
                        aquariumItemId: Number(el.dataset.aquariumItemId),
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

            opgegeten(brokje, dier, tank) {
                this.voer = this.voer.filter(b => b.id !== brokje.id);
                window.dispatchEvent(new CustomEvent('klaar', {detail: {vis: dier.nr}}));

                // Verhoog het aantal keer dat dit diertje gevoerd is
                const url = `/aquarium-items/${dier.aquariumItemId}/feed`;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': @json(csrf_token()),
                        'Accept': 'application/json',
                    },
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Feeding counter could not be updated.');
                        }

                        return response.json();
                    })
                    .then(data => {
                        console.log('Amount fed:', data.amount_fed);
                    })
                    .catch(error => {
                        console.error(error);
                    });

                // even later laat hij een munt vallen
                const x = dier.x / tank.width * 100;
                const y = dier.y / tank.height * 100;
                setTimeout(() => {
                    const id = ++this.teller;
                    this.munten.push({id: id, x: x, y: y, naarEi: false});

                    // munt zakt langzaam naar de bodem en verdwijnt na een tijdje
                    setTimeout(() => {
                        const munt = this.munten.find(m => m.id === id);
                        if (munt) munt.y = 85;
                    }, 50);
                    setTimeout(() => {
                        this.munten = this.munten.filter(m => m.id !== id || m.naarEi);
                    }, 15000);
                }, 600);
            },

            // op een munt geklikt: hij vliegt naar het ei en wordt opgeslagen
            pak(munt) {
                if (munt.naarEi) return;

                munt.naarEi = true;

                // naar het ei vliegen (is er geen ei, dan verdwijnt hij gewoon)
                if (this.$refs.ei) {
                    const tank = this.$root.getBoundingClientRect();
                    const ei = this.$refs.ei.getBoundingClientRect();
                    munt.x = (ei.left - tank.left + ei.width / 2) / tank.width * 100;
                    munt.y = (ei.top - tank.top + ei.height / 2) / tank.height * 100;
                }

                setTimeout(() => {
                    this.munten = this.munten.filter(m => m.id !== munt.id);
                    this.coins = Math.min(this.egg, this.coins + 1);
                    this.wiebel = true;
                    setTimeout(() => this.wiebel = false, 500);
                }, 700);

                // na het vliegen de echte stand uit de database laten zien
                this.post('{{ route('aquarium.coin') }}').then(data => setTimeout(() => this.coins = data.coins, 800));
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
