{{-- 429: te vaak geprobeerd (throttle op inloggen en betalen) --}}
<x-app-layout>
    <x-slot name="title">Too many tries</x-slot>

    <section class="max-w-md mx-auto px-4 py-16 text-center">
        <img src="{{ asset('images/stingray.png') }}" alt="" class="h-24 mx-auto object-contain">
        <p class="mt-4 text-6xl font-bold text-[#01CBE1]">429</p>
        <h1 class="mt-2 text-3xl font-semibold">Too many tries</h1>
        <p class="mt-3 text-gray-700">Slow down a bit! Wait a minute and try again.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block py-3 px-8 bg-[#003755] hover:bg-[#00243a] text-white font-semibold rounded-sm">Back to home</a>
    </section>
</x-app-layout>
