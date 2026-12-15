{{--
    De diertjes die door de tank zwemmen. Klik op een diertje: hij stopt even en je ziet zijn naam.
    Op het dashboard kan je ze voeren: de tank stuurt dan het event "jaag" naar één diertje (data-vis),
    die zwemt achter het brokje aan. Is het op, dan komt het event "klaar" en zwemt hij weer rustig verder.
    $animals = aquarium_items van de gebruiker (met item erbij).
--}}
@props(['animals'])

@foreach ($animals as $animal)
    <div
        data-vis="{{ $loop->index }}"
        data-feed-url="{{ route('aquarium-items.feed', $animal) }}"
        data-pet-name="{{ $animal->pet_name ?? $animal->item->name }}"
        x-data="{
            top: Math.floor(Math.random() * 75),
            left: Math.floor(Math.random() * 80),
            duration: 7000,
            cardOffset: 0,
            get paused() {
                return this.selectedPet === {{ $loop->index }};
            },
            // de plaatjes kijken naar links, zwemt hij naar rechts dan spiegelen we hem
            naarRechts: false,
            // aan het jagen op een brokje voer
            eet: false,
            amountFed: {{ (int) $animal->amount_fed }},
            get size() {
                return 56 + Math.min(this.amountFed, 12) * 6;
            },
            swim() {
                if (this.paused || this.eet) return;
                this.duration = 7000 + Math.floor(Math.random() * 5000);
                const step = (Math.random() * 2 - 1) * 15;
                this.top = Math.min(75, Math.max(0, this.top + step));
                const nieuweLeft = Math.floor(Math.random() * 80);
                this.naarRechts = nieuweLeft > this.left;
                this.left = nieuweLeft;
            },
            jaag(doel) {
                if (doel.vis !== {{ $loop->index }} || this.paused) return;

                this.eet = true;
                // alleen omdraaien als hij echt een stukje opzij moet
                if (Math.abs(doel.left - this.left) > 1) {
                    this.naarRechts = doel.left > this.left;
                }
                this.left = doel.left;
                this.top = doel.top;
                this.duration = doel.ms;
            },
            klaar(doel) {
                if (doel.vis !== {{ $loop->index }}) return;

                this.eet = false;

                setTimeout(() => this.swim(), 1500);
            },
            stop() {
                if (this.paused) {
                    this.selectedPet = null;
                    return;
                }

                const tank = $el.parentElement;
                const fish = $el.querySelector('button').getBoundingClientRect();
                const bounds = tank.getBoundingClientRect();
                const x = Math.max(0, Math.min(tank.clientWidth - fish.width, fish.left - bounds.left));
                const y = Math.max(0, Math.min(tank.clientHeight - fish.height - 108, fish.top - bounds.top));
                const center = x + fish.width / 2;

                // Leave room under the fish and nudge only the card away from the side edges.
                this.cardOffset = Math.max(74, Math.min(tank.clientWidth - 74, center)) - center;
                this.top = y / tank.clientHeight * 100;
                this.left = x / tank.clientWidth * 100;
                this.duration = 0;
                this.eet = false;
                this.selectedPet = {{ $loop->index }};
            }
        }"
        x-init="
            setTimeout(() => swim(), 100);
            setInterval(() => swim(), 8000 + 3000 * Math.random());"
        x-on:jaag.window="jaag($event.detail)"
        x-on:klaar.window="klaar($event.detail)"
        :style="`top: ${top}%; left: ${left}%; transition-duration: ${duration}ms;`"
        :class="[eet ? 'ease-linear' : 'ease-in-out', paused ? 'z-30' : 'z-0']"
        class="absolute transition-all"
    >
        <button type="button" x-on:click.stop="stop()" :aria-expanded="paused" aria-controls="aquarium-pet-card-{{ $loop->index }}" class="flex flex-col items-center"
                aria-label="{{ $animal->pet_name ?? $animal->item->name }}">
            <span class="block">
                {{-- speciaal diertje uit het ei krijgt een gouden gloed --}}
                <img
                    class="h-auto transition-[width] duration-500 {{ $animal->item->is_limited ? 'drop-shadow-[0_0_12px_rgba(255,215,0,0.9)]' : '' }}"
                    :class="naarRechts && '-scale-x-100'"
                    :style="{ width: size + 'px' }"
                    src="{{ asset($animal->item->image ?? 'images/jellyfish.png') }}" alt="{{ $animal->item->name }}">
            </span>
        </button>
        <aside id="aquarium-pet-card-{{ $loop->index }}" x-cloak x-show="paused" x-on:click.stop
               aria-label="Selected animal" aria-live="polite"
               class="absolute left-1/2 top-full mt-1 w-[132px] -translate-x-1/2 rounded-sm bg-white/95 px-2 py-1 text-center text-sm text-[#003755] shadow-md"
               :style="{ marginLeft: cardOffset + 'px' }">
            <h2 class="break-words font-bold">{{ $animal->pet_name ?? $animal->item->name }}</h2>
            @if ($animal->pet_name && $animal->pet_name !== $animal->item->name)
                <p class="break-words">({{ $animal->item->name }})</p>
            @endif
            <a href="{{ route('aquarium.show', $animal) }}"
               class="inline-flex min-h-8 items-center font-semibold underline hover:text-[#006680] focus-visible:outline focus-visible:outline-2">
                View details
            </a>
        </aside>
    </div>
@endforeach
