<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Successful - Donocean</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans antialiased">

{{-- Nav komt hier (Shayenne bouwt de nav en footer). Als de layout klaar is: alles in <main> in de layout zetten. --}}

<main class="max-w-md mx-auto">

    {{-- Bovenkant: betaling gelukt --}}
    <section class="bg-gradient-to-b from-[#1f4a5c] to-[#3d6670] text-white text-center pt-8 pb-12">
        <div class="w-12 h-12 mx-auto rounded-full bg-[#01CBE1] flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="white" stroke-width="3" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="mt-4 text-3xl">Payment Successful</h1>
        <p class="mt-3 text-3xl">€ {{ $amount }}</p>
    </section>

    {{-- Bonnetje --}}
    <section class="px-5 pb-6">

        {{-- Plaatje van het diertje --}}
        <div class="relative z-10 w-28 h-28 mx-auto mt-5 rounded-full border-2 border-gray-700 bg-white overflow-hidden">
            <img src="{{ asset('images/jellyfish.png') }}" alt="{{ $animal }}" class="w-full h-full object-cover">
        </div>

        <div class="-mt-12 border-2 border-gray-300 rounded-xl shadow-md overflow-hidden">

            {{-- Bovenste deel van de bon --}}
            <div class="bg-white px-12 pt-20 pb-20">
                <h2 class="text-2xl font-semibold text-[#003755] text-center">{{ $animal }}</h2>
                <div class="mt-4 flex justify-between text-gray-700">
                    <span>Total Payment</span>
                    <span>€ {{ $amount }}</span>
                </div>
            </div>

            {{-- Stippellijn met de halve rondjes aan de zijkant --}}
            <div class="relative">
                <div class="mx-4 border-t-2 border-dashed border-gray-400"></div>
                <div class="absolute -left-5 -top-5 w-10 h-10 rounded-full bg-white border-2 border-gray-300"></div>
                <div class="absolute -right-5 -top-5 w-10 h-10 rounded-full bg-white border-2 border-gray-300"></div>
            </div>

            {{-- Onderste deel: transactiegegevens --}}
            <div class="bg-[#ececec] px-9 pt-12 pb-8">
                <h3 class="text-2xl font-semibold text-[#003755]">Transaction Details</h3>
                <dl class="mt-4 space-y-2 text-gray-700">
                    <div class="flex justify-between px-2">
                        <dt>Payment Method</dt>
                        <dd>{{ $paymentMethod }}</dd>
                    </div>
                    <div class="flex justify-between px-2">
                        <dt>Status</dt>
                        <dd>{{ $status }}</dd>
                    </div>
                    <div class="flex justify-between px-2">
                        <dt>Date</dt>
                        <dd>{{ $date }}</dd>
                    </div>
                    <div class="flex justify-between px-2">
                        <dt>Time</dt>
                        <dd>{{ $time }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Knoppen --}}
        <div class="mt-5 grid grid-cols-2 gap-4">
            {{-- Download doet nog niks, de bon als PDF komt later --}}
            <a href="#" class="block py-4 text-center text-3xl text-white bg-[#00243a] hover:bg-[#003755] rounded-sm">Download</a>
            <a href="{{ url('/') }}" class="block py-4 text-center text-3xl text-white bg-[#003755] hover:bg-[#00243a] rounded-sm">Done</a>
        </div>
    </section>

</main>

{{-- Footer komt hier (Shayenne) --}}

</body>
</html>
