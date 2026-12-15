<x-app-layout class="bg-white">
    <x-slot name="title">Thank you!</x-slot>

    @php
        // Naam op de bon, bijv. "Jellyfish (Gary)" of gewoon "Donation"
        $receiptTitle = $donation->item ? $donation->item->name . ($petName ? " ($petName)" : '') : 'Donation';
        $amount = number_format($donation->amount, 2, ',', '.');
    @endphp

    {{-- header --}}
    <section class="bg-gradient-to-b from-[#1f4a5c] to-[#3d6670] text-white text-center pt-8 pb-12">
        <div class="w-12 h-12 mx-auto rounded-full bg-[#01CBE1] flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="white" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="mt-4 px-4 text-3xl">Thank you for your donation!</h1>
        <p class="mt-3 text-3xl">€ {{ $amount }}</p>
        @if($donation->status === 'betaald')
            {{-- voorbeeldcijfer uit config/impact.php, er is geen echte bron voor --}}
            @php $flessen = (int) round($donation->amount * config('impact.bottles_per_euro')); @endphp
            <p class="mt-3 px-4 text-lg">Your €{{ $amount }} cleans up about {{ number_format($flessen, 0, ',', '.') }} plastic {{ $flessen === 1 ? 'bottle' : 'bottles' }} from oceans and rivers.</p>
            <p class="mt-1 px-4 text-sm">Estimate: €1 ≈ {{ config('impact.bottles_per_euro') }} plastic bottle (example figure)</p>
        @endif
        <x-my-impact class="mt-6 mx-4 sm:mx-auto sm:max-w-md" />

    </section>

    {{-- bon --}}
    <section class="max-w-md mx-auto px-4 pb-6">

        {{-- diertje --}}
        <div class="relative z-10 w-28 h-28 mx-auto mt-5 rounded-full border-2 border-gray-700 bg-[#E1EEF5] flex items-center justify-center overflow-hidden">
            <img src="{{ asset($donation->item->image ?? 'images/coin.png') }}" alt="{{ $receiptTitle }}" class="w-20 h-20 object-contain">
        </div>

        <div class="-mt-12 border-2 border-gray-300 rounded-xl shadow-md overflow-hidden">

            <div class="bg-white px-6 pt-20 pb-20">
                <h2 class="text-2xl font-semibold text-[#003755] text-center">{{ $receiptTitle }}</h2>
                <div class="mt-4 flex justify-between px-6 text-gray-700">
                    <span>Your donation</span>
                    <span>€ {{ $amount }}</span>
                </div>
            </div>

            {{-- stippellijn met halve rondjes --}}
            <div class="relative">
                <div class="mx-4 border-t-2 border-dashed border-gray-400"></div>
                <div class="absolute -left-5 -top-5 w-10 h-10 rounded-full bg-white border-2 border-gray-300"></div>
                <div class="absolute -right-5 -top-5 w-10 h-10 rounded-full bg-white border-2 border-gray-300"></div>
            </div>

            {{-- transactie gegevens --}}
            <div class="bg-[#ececec] px-9 pt-12 pb-8">
                <h3 class="text-2xl font-semibold text-[#003755]">Donation details</h3>
                <div class="mt-4 space-y-2 text-gray-700">
                    <div class="flex justify-between px-2">
                        <span>Donation number</span>
                        <span>{{ $donation->id }}</span>
                    </div>
                    <div class="flex justify-between px-2">
                        <span>Payment Method</span>
                        <span>{{ $donation->payment_method }}</span>
                    </div>
                    <div class="flex justify-between px-2">
                        <span>Status</span>
                        <span>{{ $donation->status === 'betaald' ? 'Successful' : 'Failed' }}</span>
                    </div>
                    <div class="flex justify-between px-2">
                        <span>Date</span>
                        <span>{{ $donation->created_at->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between px-2">
                        <span>Time</span>
                        <span>{{ $donation->created_at->format('H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- knoppen (niet op de print) --}}
        <div class="mt-5 grid grid-cols-2 gap-4 print:hidden">
            {{-- download = je bon als pdf bestand --}}
            <a data-gary-target="download" href="{{ route('payment.pdf') }}" class="block py-4 text-center text-3xl text-white bg-[#00243a] hover:bg-[#003755] rounded-sm">Download</a>
            {{-- ingelogd: naar je profiel met je diertjes, gast: terug naar home --}}
            <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="block py-4 text-center text-3xl text-white bg-[#003755] hover:bg-[#00243a] rounded-sm">Done</a>
        </div>

        {{-- delen op Instagram of X (#68), zonder bedrag: het gaat om wat je doet, niet om het geld --}}
        @php
            if ($donation->item) {
                $shareText = 'I just adopted a ' . $donation->item->name . ($petName ? ' named ' . $petName : '') . ' on Donocean to help clean the ocean! Join me';
                $shareSubtitle = $petName ? $petName . ' the ' . $donation->item->name : $donation->item->name;
            } else {
                $shareText = 'I just donated on Donocean to help clean the ocean! Join me';
                $shareSubtitle = null;
            }
        @endphp
        <div class="mt-8 text-center print:hidden">
            <h2 class="text-2xl font-semibold text-[#003755]">Spread the word</h2>
            <p class="mt-1 text-gray-700">Share it and get your friends to help clean the ocean too.</p>
            <x-share-buttons class="mt-4" :text="$shareText" title="I'm helping to clean the ocean"
                             :image="$donation->item->image ?? 'images/coin.png'" :subtitle="$shareSubtitle"/>
        </div>

        @guest
            <p class="mt-4 text-center text-gray-600 print:hidden">
                Want your own aquarium with sea animals?
                {{-- je e-mail staat dan al ingevuld, zo komt deze donatie straks in je aquarium --}}
                <a href="{{ route('register', ['email' => $donation->email]) }}" class="font-semibold underline">Create an account</a>
            </p>
        @endguest
    </section>
</x-app-layout>
