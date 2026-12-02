{{--
    De diertjes die door de tank zwemmen. Klik op een diertje: hij stopt even en je ziet zijn naam.
    Op het dashboard kan je ze voeren: dan krijgt één diertje het event "voer" en zwemt hij naar het brokje.
    $animals = aquarium_items van de gebruiker (met item erbij).
--}}
@props(['animals'])

@foreach ($animals as $animal)
    <div
        x-data="{
            top: Math.floor(Math.random() * 75),
            left: Math.floor(Math.random() * 80),
            duration: 7000,
            paused: false,
            // de plaatjes kijken naar links, zwemt hij naar rechts dan spiegelen we hem
            naarRechts: false,
            // aan het zwemmen naar een brokje voer
            eet: false,
            swim() {
                if (this.paused || this.eet) return;
                this.duration = 7000 + Math.floor(Math.random() * 5000);
                const step = (Math.random() * 2 - 1) * 15;
                this.top = Math.min(75, Math.max(0, this.top + step));
                const nieuweLeft = Math.floor(Math.random() * 80);
                this.naarRechts = nieuweLeft > this.left;
                this.left = nieuweLeft;
            },
            eten(brokje) {
                // alleen het diertje dat gekozen is gaat eten
                if (brokje.vis !== {{ $loop->index }} || this.paused || this.eet) return;

                this.eet = true;
                const nieuweLeft = Math.max(0, brokje.x - 5);
                this.naarRechts = nieuweLeft > this.left;
                this.left = nieuweLeft;
                this.top = 60;
                this.duration = 2500;

                // aangekomen: brokje is op, de tank (dashboard) bepaalt of er een munt komt
                setTimeout(() => {
                    this.eet = false;
                    this.$dispatch('gegeten', { id: brokje.id, x: this.left + 4, y: this.top + 4 });
                }, 2600);
            },
            stop() {
                // blijf staan op de plek waar hij nu is
                const tank = $el.parentElement;
                this.top = $el.offsetTop / tank.clientHeight * 100;
                this.left = $el.offsetLeft / tank.clientWidth * 100;
                this.duration = 0;
                this.paused = true;
                setTimeout(() => { this.paused = false; this.swim(); }, 4000);
            }
        }"
        x-init="
            setTimeout(() => swim(), 100);
            setInterval(() => swim(), 8000 + 3000 * Math.random());"
        x-on:voer.window="eten($event.detail)"
        :style="`top: ${top}%; left: ${left}%; transition-duration: ${duration}ms;`"
        class="absolute z-0 transition-all ease-in-out"
    >
        <button type="button" x-on:click="stop()" class="flex flex-col items-center"
                aria-label="{{ $animal->pet_name ?? $animal->item->name }}">
            <img class="w-24 md:w-32 h-auto transition-transform duration-500" :class="naarRechts && '-scale-x-100'" src="{{ asset($animal->item->image ?? 'images/jellyfish.png') }}"
                 alt="{{ $animal->item->name }}">
            <span x-cloak x-show="paused" x-transition
                  class="mt-1 px-2 py-1 rounded-sm bg-white/90 text-[#003755] text-sm whitespace-nowrap">
                <span class="font-semibold">{{ $animal->pet_name ?? $animal->item->name }}</span>
                @if ($animal->pet_name)
                    ({{ $animal->item->name }})
                @endif
            </span>
        </button>
    </div>
@endforeach
