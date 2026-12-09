<x-app-layout>
    <x-slot name="title">Adopt {{ $item->name }}</x-slot>

    <header class="flex flex-col items-center pt-10 pb-6">
        <div
            class="w-32 h-32 rounded-full border-2 border-black/50 bg-gradient-to-b from-[#A1C5FF] to-white flex items-center justify-center overflow-hidden">
            <img class="w-24 h-24 object-contain" src="{{ asset($item->image ?? 'images/jellyfish.png') }}"
                 alt="{{ $item->name }}">
        </div>
        <h1 class="mt-2 text-[#003755] text-center text-2xl font-semibold">{{ $item->name }}</h1>
    </header>

    <div class="max-w-xl mx-auto grid grid-cols-2 gap-5 px-5">
        <section class="bg-[#003755] border-2 border-black/50 rounded-md text-center p-3">
            <h2 class="text-lg font-bold text-[#01CBE1]">Did you know?</h2>
            <p class="text-white mt-1">{{ $item->description }}</p>
        </section>

        <section class="bg-[#003755] border-2 border-black/50 rounded-md text-center p-3">
            <h2 class="text-lg font-bold text-[#01CBE1]">Description</h2>
            <dl class="text-white mt-1">
                <div>
                    <dt class="inline">Species:</dt>
                    <dd class="inline">{{ $item->name }}</dd>
                </div>
                <div>
                    <dt class="inline">Tier:</dt>
                    <dd class="inline">{{ $item->tier }}</dd>
                </div>
                <div>
                    <dt class="inline">Donation:</dt>
                    <dd class="inline">€ {{ number_format($item->price, 2, ',', '.') }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <div class="max-w-md mx-auto px-10 py-8">
        <section class="bg-[#01CBE1] border-2 border-black/50 rounded-md text-center p-5">
            <h2 class="text-2xl text-[#003755]">Adoption Form</h2>

            {{-- naar de betaalpagina, het diertje en de naam gaan mee in de url --}}
            <form action="{{ route('payment') }}" method="GET" class="mt-4 flex flex-col gap-6 items-center">
                <input type="hidden" name="item" value="{{ $item->id }}">

                <div class="flex flex-row gap-2 items-center">
                    <label for="pet-name" class="text-lg text-[#003755]">Pet name:</label>
                    <input class="border-2 border-black/50 rounded-sm text-[#003755] py-1 px-2 w-40" type="text"
                           id="pet-name" name="pet_name" maxlength="50" placeholder="Gary..." required>
                </div>

                <button class="bg-[#003755] text-white py-2 px-10 rounded-sm hover:bg-[#002133]" type="submit">
                    Adopt ♡
                </button>
            </form>
        </section>

        <p class="mt-4 text-center">
            Want another animal? <a href="{{ route('shop') }}" class="font-semibold underline">See all animals</a>
        </p>
    </div>
</x-app-layout>
