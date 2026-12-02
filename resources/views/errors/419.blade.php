{{-- 419: sessie verlopen, bijvoorbeeld als je lang op de code-pagina blijft staan --}}
<x-app-layout>
    <x-slot name="title">Page expired</x-slot>

    <section class="max-w-md mx-auto px-4 py-16 text-center">
        <img src="{{ asset('images/jellyfish.png') }}" alt="" class="h-24 mx-auto object-contain">
        <p class="mt-4 text-6xl font-bold text-[#01CBE1]">419</p>
        <h1 class="mt-2 text-3xl font-semibold">Page expired</h1>
        <p class="mt-3 text-gray-700">You waited a bit too long, so this page expired. Go back and try again.</p>
        <a href="{{ route('home') }}" class="mt-8 inline-block py-3 px-8 bg-[#003755] hover:bg-[#00243a] text-white font-semibold rounded-sm">Back to home</a>
    </section>
</x-app-layout>
