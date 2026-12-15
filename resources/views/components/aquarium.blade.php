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
        x-data="{
            top: Math.floor(Math.random() * 75),
            left: Math.floor(Math.random() * 80),
            duration: 7000,
            paused: false,
            // de plaatjes kijken naar links, zwemt hij naar rechts dan spiegelen we hem
            naarRechts: false,
            // aan het jagen op een brokje voer
            eet: false,
            // heel even groter als hij iets opeet
            smul: false,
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
                this.smul = true;
                setTimeout(() => this.smul = false, 300);
                setTimeout(() => this.swim(), 1500);
            },
            stop() {
                // blijf staan op de plek waar hij nu is
                const tank = $el.parentElement;
                this.top = $el.offsetTop / tank.clientHeight * 100;
                this.left = $el.offsetLeft / tank.clientWidth * 100;
                this.duration = 0;
                this.paused = true;
                this.eet = false;
                setTimeout(() => { this.paused = false; this.swim(); }, 4000);
            }
        }"
        x-init="
            setTimeout(() => swim(), 100);
            setInterval(() => swim(), 8000 + 3000 * Math.random());"
        x-on:jaag.window="jaag($event.detail)"
        x-on:klaar.window="klaar($event.detail)"
        :style="`top: ${top}%; left: ${left}%; transition-duration: ${duration}ms;`"
        :class="eet ? 'ease-linear' : 'ease-in-out'"
        class="absolute z-0 transition-all"
    >
        <button type="button" x-on:click="stop()" class="flex flex-col items-center"
                aria-label="{{ $animal->pet_name ?? $animal->item->name }}">
            <span class="block transition-transform duration-300" :class="smul && 'scale-125'">
                {{-- speciaal diertje uit het ei krijgt een gouden gloed --}}
                <img
                    class="w-24 md:w-32 h-auto transition-transform duration-500 {{ $animal->item->is_limited ? 'drop-shadow-[0_0_12px_rgba(255,215,0,0.9)]' : '' }}"
                    :class="naarRechts && '-scale-x-100'"
                    src="{{ asset($animal->item->image ?? 'images/jellyfish.png') }}" alt="{{ $animal->item->name }}">
            </span>
            <span x-cloak x-show="paused" x-transition
                  class="mt-1 px-2 py-2 rounded-sm bg-white/90 text-[#003755] text-sm whitespace-nowrap flex flex-col items-center">
                <span class="font-semibold">{{ $animal->pet_name ?? $animal->item->name }}</span>
                @if ($animal->pet_name)
                    <span>({{ $animal->item->name }})</span>
                @endif

                <a href="{{ route('aquarium.show', $animal) }}"
                   class="mt-1 underline font-semibold hover:text-[#01CBE1]">View details</a>
            </span>

        </button>
    </div>
@endforeach
