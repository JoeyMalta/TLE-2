<!doctype html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Donocean</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
@include('partials.navbar')
<main class="flex-1">
    @php
        // Hoeveel procent van de oceaan al schoon is, op basis van het opgehaalde geld.
        // De vieze oceaan staat links, de lijn begint dus op (100 - schoon).
        $schoon = min(100, $raised / $goal * 100);
        $lijn = round(100 - $schoon, 2);
        // voorbeeldcijfer uit config/impact.php, er is geen echte bron voor
        $flessenPerEuro = config('impact.bottles_per_euro');
    @endphp
    {{-- Our progress staat bovenaan, samen met Dave's voor/na slider in één blok --}}
    <section class="w-full pt-6 pb-6">
        @if($bedankt)
            <div class="p-4 rounded-md text-center">
                <p class="text-2xl font-semibold text-[#003755]">
                    Thank you for your donation {{ auth()->user()->name }}!
                </p>
            </div>
        @endif
        <div class="max-w-4xl mx-auto px-4 flex flex-col items-center text-center">

            <div class="relative mt-5 h-[220px] sm:h-[300px] w-full overflow-hidden rounded-md shadow-md" id="ba">
                <img
                    src="{{asset('images/after.png')}}"
                    alt="Clean ocean" class="absolute inset-0 w-full h-full object-cover">

                <img
                    src="{{asset('images/before.png')}}"
                    alt="Ocean full of plastic" id="ba-before" class="absolute inset-0 w-full h-full object-cover"
                    style="clip-path: inset(0 {{ 100 - $lijn }}% 0 0)">
                <div id="ba-divider"
                     style="left: {{ $lijn }}%"
                     class="absolute top-0 bottom-0 w-1.5 -ml-[3px] bg-white pointer-events-none">
                    <div
                        class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center">
                        <span aria-hidden="true">&lt;&gt;</span>
                    </div>
                </div>

                <input
                    type="range"
                    min="0"
                    max="100"
                    step="0.01"
                    value="{{ $lijn }}"
                    data-start="{{ $lijn }}"
                    data-goal="{{ $goal }}"
                    id="ba-slider"
                    aria-label="Slide to clean the ocean"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-ew-resize"
                >
            </div>

            {{-- progress bar, hoort bij de slider: donkerblauw is al opgehaald,
                 lichtblauw is het stuk dat je met de slider extra schoon schuift --}}
            <div class="w-full mt-3">
                <div class="relative h-4 bg-white border-2 border-[#003755] overflow-hidden"
                     role="progressbar" aria-label="Donation goal" aria-valuemin="0" aria-valuemax="100"
                     aria-valuenow="{{ round($schoon) }}">
                    <div class="absolute inset-y-0 left-0 bg-[#003755]" style="width: {{ $schoon }}%"></div>
                    <div id="progress-extra" class="absolute inset-y-0 bg-[#01CBE1]"
                         style="left: {{ $schoon }}%; width: 0"></div>
                </div>
                <p id="progress-text" class="mt-1 font-semibold text-[#003755]">
                    {{ number_format($schoon, 0, ',', '.') }}% of the ocean is clean
                </p>
            </div>

            {{-- hier zie je wat het kost om het stuk dat je wegschuift schoon te maken --}}
            <div class="mt-1 text-[#003755]" aria-live="polite">
                <p id="ba-info">Drag the line to the left to see what it costs to clean more.</p>
                <a id="ba-donate" href="{{ route('shop') }}"
                   class="hidden mt-3 inline-flex min-h-11 items-center rounded-md bg-[#ff9603] hover:bg-[#e37d00] text-white font-semibold px-5">Donate this
                    amount</a>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-4 mt-8 flex flex-col items-center text-center">
            <h2 class="text-3xl md:text-4xl font-bold text-[#003755] mb-3">Our progress</h2>
            <div class="flex w-full max-w-xl flex-col sm:flex-row overflow-hidden rounded-md text-lg sm:text-xl font-bold text-white">
                <div class="bg-[#003755] flex flex-1 items-center justify-center px-3 py-3">
                    {{-- echt opgehaald bedrag uit de donations tabel, omgerekend naar flessen --}}
                    ≈ {{ number_format($raised * $flessenPerEuro, 0, ',', '.') }} plastic bottles cleaned up
                </div>
                <div class="bg-[#01CBE1] text-[#002133] flex items-center justify-center px-3 py-3">
                    goal {{ number_format($goal * $flessenPerEuro, 0, ',', '.') }}
                </div>
            </div>
            <p class="mt-2 text-sm text-[#003755]">Estimate: €1 ≈ {{ $flessenPerEuro }} plastic {{ $flessenPerEuro == 1 ? 'bottle' : 'bottles' }} (example figure)</p>
            <x-my-impact class="mt-6 w-full max-w-xl" />
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 pt-6 flex flex-col-reverse items-center gap-6 md:flex-row md:justify-between md:gap-10">
        <section class="flex-1 text-center md:text-left">
            <h1 class="text-4xl text-[#003755] font-bold">Sea it for yourself</h1>

            <p class="text-[#003755] mt-3">The planet has given us everything we need. Now it needs our help;
                your
                help.
                Our cause is to return the sea to its former glory.
                With your aid, you can help us, and learn more about our little buddies.</p>
            {{-- Donate is de hoofdknop (donker), Learn More is lichter zodat Donate opvalt --}}
            {{-- zelfde oranje als de Donate-knop overal op de site (#ff9603, hover #e37d00, witte tekst) --}}
            <div class="mt-5 flex flex-col sm:flex-row justify-center md:justify-start gap-3">
                <a href="{{ route('shop') }}"
                   class="inline-block text-center min-w-[170px] bg-[#ff9603] hover:bg-[#e37d00] text-white text-lg font-bold py-3 px-8 rounded-md shadow-md transition-colors">
                    Donate
                </a>
                <a href="#how-it-works"
                   class="inline-block text-center min-w-[170px] bg-[#E6FAFC] hover:bg-[#C9F3F8] text-[#003755] border-2 border-[#01CBE1] text-lg font-bold py-3 px-8 rounded-md transition-colors">
                    Learn More
                </a>
            </div>
        </section>


        <img src="{{asset('images/stingray.png')}}" alt="Stingray"
             class="w-[140px] md:w-[180px] h-auto shrink-0">
    </div>

    {{-- Wie we helpen: komt uit de iO-briefing (non-profit die oceanen en rivieren schoonmaakt
         met schoonmaakacties, onderzoek en technologie). Geen namen of cijfers verzinnen. --}}
    <section id="who-you-help" aria-labelledby="who-you-help-title" class="max-w-4xl mx-auto px-4 pt-12 scroll-mt-4">
        <h2 id="who-you-help-title" class="text-3xl font-bold text-[#003755] text-center">Who you help</h2>
        <p class="mt-3 text-center text-[#003755] max-w-2xl mx-auto">
            Donocean supports a non-profit that cleans up the world's oceans and rivers.
            Your donation pays for cleanups, research and the technology that catches plastic before it reaches the sea.
        </p>
        <ul class="mt-6 grid gap-4 md:grid-cols-3">
            <li class="bg-[#E6FAFC] rounded-md p-4 text-center">
                <h3 class="text-lg font-semibold text-[#003755]">Cleanups</h3>
                <p class="mt-1 text-gray-700">Plastic is taken out of oceans and rivers.</p>
            </li>
            <li class="bg-[#E6FAFC] rounded-md p-4 text-center">
                <h3 class="text-lg font-semibold text-[#003755]">Research</h3>
                <p class="mt-1 text-gray-700">Finding out where the plastic comes from and how to stop it.</p>
            </li>
            <li class="bg-[#E6FAFC] rounded-md p-4 text-center">
                <h3 class="text-lg font-semibold text-[#003755]">Technology</h3>
                <p class="mt-1 text-gray-700">Tools that catch plastic before it reaches the sea.</p>
            </li>
        </ul>
        <p class="mt-4 text-center">
            <a href="{{ route('projects') }}" class="font-semibold text-[#003755] underline">See our projects</a>
        </p>
    </section>
    {{-- Learn More springt hierheen: in 3 stappen uitgelegd hoe het werkt --}}
    <section id="how-it-works" class="max-w-4xl mx-auto px-4 py-12 scroll-mt-4">
        <h2 class="text-3xl font-bold text-[#003755] text-center">How it works</h2>

        <ol class="mt-8 grid gap-6 md:grid-cols-3">
            <li class="bg-[#f2f5f6] rounded-md p-5 text-center">
                <img src="{{ asset('images/fishy.png') }}" alt="" class="h-16 mx-auto object-contain">
                <h3 class="mt-3 text-xl font-semibold text-[#003755]">1. Pick an animal</h3>
                <p class="mt-1 text-gray-700">Choose a sea animal to adopt and give it a name.</p>
            </li>
            <li class="bg-[#f2f5f6] rounded-md p-5 text-center">
                <img src="{{ asset('images/coin.png') }}" alt="" class="h-16 mx-auto object-contain">
                <h3 class="mt-3 text-xl font-semibold text-[#003755]">2. Donate</h3>
                <p class="mt-1 text-gray-700">Your donation goes to cleaning up the ocean. No account needed.</p>
            </li>
            <li class="bg-[#f2f5f6] rounded-md p-5 text-center">
                <img src="{{ asset('images/jellyfish.png') }}" alt="" class="h-16 mx-auto object-contain">
                <h3 class="mt-3 text-xl font-semibold text-[#003755]">3. Watch it swim</h3>
                <p class="mt-1 text-gray-700">With an account your animals swim in your own aquarium.</p>
            </li>
        </ol>

        <div class="mt-8 text-center">
            <a href="{{ route('shop') }}"
               class="inline-block bg-[#ff9603] hover:bg-[#e37d00] text-white font-bold uppercase py-3 px-8 rounded-md shadow-md transition-colors">
                Adopt an animal
            </a>
        </div>
    </section>
</main>

@include('partials.footer')
<x-help-fish />

<script>
    const slider = document.getElementById('ba-slider');
    const before = document.getElementById('ba-before');
    const divider = document.getElementById('ba-divider');

    const info = document.getElementById('ba-info');
    const donate = document.getElementById('ba-donate');

    // de progress bar onder "Our progress" schuift mee met de slider
    const progressExtra = document.getElementById('progress-extra');
    const progressText = document.getElementById('progress-text');

    // waar de lijn nu staat door alle donaties, en het doel in euro's
    const start = Number(slider.dataset.start);
    const goal = Number(slider.dataset.goal);

    slider.addEventListener('input', (e) => {
        // naar rechts kan niet, wat al schoon is blijft schoon
        if (Number(e.target.value) > start) {
            e.target.value = start;
        }

        const pos = e.target.value;

        before.style.clipPath = `inset(0 ${100 - pos}% 0 0)`;
        divider.style.left = `${pos}%`;

        // het stuk dat je extra schoon schuift, omgerekend naar euro's
        const kosten = Math.ceil((start - pos) / 100 * goal);

        // wat je extra wegschuift komt er in de progress bar lichtblauw bij
        const schoon = 100 - start;
        progressExtra.style.width = `${start - pos}%`;
        progressText.textContent = kosten < 1
            ? `${Math.round(schoon)}% of the ocean is clean`
            : `${Math.round(schoon)}% clean, ${Math.round(100 - pos)}% with your donation`;

        if (kosten < 1) {
            info.textContent = 'Drag the line to the left to see what it costs to clean more.';
            donate.classList.add('hidden');
            return;
        }

        info.textContent = `Cleaning this part of the ocean costs €${kosten.toLocaleString('nl-NL')}.`;

        // je kan maximaal €10.000 per keer doneren
        const bedrag = Math.min(kosten, 10000);
        donate.href = `{{ route('shop') }}?amount=${bedrag}`;
        donate.textContent = kosten > 10000 ? 'Donate €10.000 (max per donation)' : `Donate €${bedrag.toLocaleString('nl-NL')}`;
        donate.classList.remove('hidden');
    });</script>
</body>
</html>
