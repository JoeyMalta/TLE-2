<x-app-layout>
    <x-slot name="title">Detail {{ $aquariumItem->pet_name ?? $aquariumItem->item->name }}</x-slot>

    <header class="flex flex-col items-center pt-10 pb-6">
        <div
            class="w-32 h-32 rounded-full border-2 border-black/50 bg-gradient-to-b from-[#A1C5FF] to-white flex items-center justify-center overflow-hidden">
            <img class="w-24 h-24 object-contain"
                 src="{{ asset(\App\Models\AquariumItem::artworkFor($aquariumItem->item->image)[\App\Models\AquariumItem::stageFor((int) $aquariumItem->amount_fed)]) }}"
                 alt="{{ $aquariumItem->pet_name ?? $aquariumItem->item->name }}">
            {{--Instead of the item name we'll need to get the name the clicked pet has been given--}}
        </div>
        <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-[#336078]">Aquarium record</p>
        <h1 class="mt-2 break-all px-4 text-[#003755] text-center text-2xl font-semibold">{{ $aquariumItem->pet_name ?? $aquariumItem->item->name }}</h1>
    </header>

    <div class="max-w-xl mx-auto grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 px-5">
        <section class="bg-[#003755] border-2 border-black/50 rounded-md text-center p-3">
            <h2 class="text-lg font-bold text-[#01CBE1]">Did you know?</h2>
            <p class="text-white mt-1">{{ $aquariumItem->item->description }}</p>
        </section>

        <section class="bg-[#003755] border-2 border-black/50 rounded-md text-center p-3">
            <h2 class="text-lg font-bold text-[#01CBE1]">Description</h2>
            <dl class="text-white mt-1">
                <div>
                    <dt class="inline">Species:</dt>
                    <dd class="inline">{{ $aquariumItem->item->name }}</dd>
                </div>
                <div>
                    <dt class="inline">Tier:</dt>
                    <dd class="inline">{{ $aquariumItem->item->tier }}</dd>
                </div>
                <div>
                    <dt class="inline">Adopted on:</dt>
                    <dd class="inline">{{ $aquariumItem->adoption_date ?? 'Not recorded' }}</dd>
                </div>
                <div>
                    <dt class="inline">Stage:</dt>
                    <dd class="inline">{{ ucfirst(\App\Models\AquariumItem::stageFor((int) $aquariumItem->amount_fed)) }}</dd>
                </div>
                <div>
                    <dt class="inline">Times fed:</dt>
                    <dd class="inline">{{ $aquariumItem->amount_fed }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <div class="max-w-md mx-auto px-5 py-8 sm:px-10">
        <section class="bg-[#01CBE1] border-2 border-black/50 rounded-md text-center p-5">
            <h2 class="text-2xl text-[#003755]">Change name</h2>

            {{-- naar de betaalpagina, het diertje en de naam gaan mee in de url --}}
            <form action="{{ route('aquarium.update', $aquariumItem) }}"
                  method="POST"
                  class="mt-4 flex flex-col gap-6 items-center">

                @csrf
                @method('PUT')

                <div class="flex w-full flex-wrap justify-center gap-2 items-center">
                    <label for="pet-name" class="text-lg text-[#003755]">New pet name:</label>
                    <input
                        class="border-2 border-black/50 rounded-sm text-[#003755] py-1 px-2 w-40" type="text"
                        id="pet-name" name="pet_name" maxlength="50"
                        value="{{ old('pet_name', $aquariumItem->pet_name) }}" required>
                </div>

                <button class="bg-[#003755] text-white py-2 px-10 rounded-sm hover:bg-[#002133]"
                        type="submit">
                    Save changes
                </button>
            </form>
        </section>

        <p class="mt-4 text-center">
            <a href="{{ route('dashboard') }}" class="font-semibold underline">Go back to dashboard</a>
        </p>
    </div>
</x-app-layout>
