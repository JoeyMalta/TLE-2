<x-app-layout>
    <x-slot name="title">Donate</x-slot>

    <header class="flex flex-col items-center px-4 pt-4">
        <h1 class="text-6xl text-black">DONATE</h1>
        <p class="text-black">Adopt a sea animal, support the cause!</p>
    </header>

    {{-- twee tabbladen: diertjes adopteren (met echt geld) of decoratie kopen (met Reef Points uit het spel).
         Met #tank-decor in de link, of na het kopen van decoratie, opent meteen het tweede tabblad. --}}
    <div x-data="{ tab: location.hash === '#tank-decor' || @js(session()->has('success') || $errors->any()) ? 'decor' : 'animals' }"
         x-on:hashchange.window="if (location.hash === '#tank-decor') tab = 'decor'">
    <nav class="mx-4 mt-4 flex flex-wrap justify-center gap-2" aria-label="Store sections">
        <a href="{{ route('shop') }}" x-on:click.prevent="tab = 'animals'; history.replaceState(null, '', location.pathname + location.search)"
           :aria-current="tab === 'animals' ? 'page' : null"
           :class="tab === 'animals' ? 'bg-[#003755] text-white' : 'bg-white text-[#003755] hover:bg-[#E1EEF5]'"
           class="inline-flex min-h-11 items-center rounded-sm px-4 font-semibold shadow-sm">Adopt an animal</a>
        <a href="#tank-decor" x-on:click.prevent="tab = 'decor'; history.replaceState(null, '', '#tank-decor')"
           :aria-current="tab === 'decor' ? 'page' : null"
           :class="tab === 'decor' ? 'bg-[#003755] text-white' : 'bg-white text-[#003755] hover:bg-[#E1EEF5]'"
           class="inline-flex min-h-11 items-center gap-1 rounded-sm px-4 font-semibold shadow-sm">
            <img src="{{ asset('images/aquarium/reef-points.svg') }}" alt="" class="size-5">Tank decorations</a>
    </nav>

    <div x-show="tab === 'animals'">

    {{-- zoeken en sorteren, gaat via de url (?search=...&sort=...) --}}
    <form method="GET" action="{{ route('shop') }}"
          class="max-w-3xl mx-4 md:mx-auto mt-4 flex bg-white rounded-md overflow-hidden">
        <label for="search" class="sr-only">Search by name</label>
        <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Search by name..."
               class="flex-1 min-w-0 border-0 focus:ring-[#01CBE1]">

        <label for="sort" class="sr-only">Sort by</label>
        <select id="sort" name="sort" onchange="this.form.submit()"
                class="border-0 border-l border-gray-300 focus:ring-[#01CBE1] text-sm">
            <option value="price_asc" @selected(request('sort') !== 'price_desc' && request('sort') !== 'name')>Amount ↑</option>
            <option value="price_desc" @selected(request('sort') === 'price_desc')>Amount ↓</option>
            <option value="name" @selected(request('sort') === 'name')>Name</option>
        </select>

        <button type="submit" class="px-4 bg-[#003755] hover:bg-[#002133] text-white">Search</button>
    </form>

    <div class="max-w-3xl mx-auto grid grid-cols-2 md:grid-cols-3 gap-4 p-4 pb-10">
        {{-- doneren zonder diertje --}}
        <x-shop-card data-gary-target="custom-donation" :href="route('payment', request()->only('amount'))" :image="asset('images/coin.png')" name="Donate" price="Choose an amount"/>

        @foreach ($items as $item)
            <x-shop-card data-gary-target="adoption" :href="route('adopt', $item)"
                         :image="asset($item->image ?? 'images/jellyfish.png')"
                         :name="$item->name"
                         :price="'€' . number_format($item->price, 0)"/>
        @endforeach
    </div>

    @if ($items->isEmpty())
        <p class="text-center pb-10">No animals found.</p>
    @endif
    </div>
    {{-- decoratie voor je aquarium: zelfde kaartjes als de diertjes hierboven, maar je betaalt met Reef Points uit het spel --}}
    <section id="tank-decor" x-show="tab === 'decor'" x-cloak class="mx-auto max-w-3xl scroll-mt-6 px-4 pt-4 pb-20">
        <div class="flex flex-col items-center text-center">
            <h2 class="text-4xl text-black">TANK DECORATIONS</h2>
            <p class="text-black">Earn Reef Points by feeding your animals. Decorations cost Reef Points, never money.</p>
            @auth
                <p class="mt-2 inline-flex items-center gap-1 rounded-full bg-white px-4 py-1 font-semibold text-[#003755] shadow-sm">
                    <img src="{{ asset('images/aquarium/reef-points.svg') }}" alt="" class="size-5">
                    {{ number_format(auth()->user()->coins) }} Reef Points
                </p>
            @endauth
        </div>
        @if (session('success'))
            <p class="mt-4 rounded-md bg-white p-3 text-center text-sm font-semibold text-[#003755]" role="status">{{ session('success') }}</p>
        @endif
        @if ($errors->any())
            <p class="mt-4 rounded-md bg-white p-3 text-center text-sm font-semibold text-red-800" role="alert">{{ $errors->first() }}</p>
        @endif
        <ul class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
            @foreach (config('aquarium.decorations', []) as $key => $decoration)
                <li class="flex flex-col rounded-md bg-white p-4 shadow-sm">
                    <div class="flex h-28 items-center justify-center">
                        <img src="{{ asset($decoration['image']) }}" alt="" class="max-h-24 max-w-full object-contain">
                    </div>
                    <h3 class="mt-3 text-xl font-bold text-black">{{ $decoration['name'] }}</h3>
                    <p class="flex items-center gap-1 text-black">
                        <img src="{{ asset('images/aquarium/reef-points.svg') }}" alt="" class="size-5">
                        {{ $decoration['price'] }} Reef Points
                    </p>
                    <p class="mt-1 flex-1 text-sm text-gray-600">{{ $decoration['description'] }}</p>
                    @auth
                        @if (in_array($key, $ownedDecorations, true))
                            <a href="{{ route('aquarium.workshop') }}#aquarium-decorations" class="mt-3 inline-flex min-h-11 items-center font-semibold text-[#003755] underline">Owned · place in tank</a>
                        @elseif (auth()->user()->coins < $decoration['price'])
                            <p class="mt-3 flex min-h-11 items-center justify-center rounded-sm bg-gray-200 px-3 text-sm font-semibold text-gray-600">Not enough Reef Points</p>
                        @else
                            <form method="POST" action="{{ route('aquarium.decorations.buy', $key) }}">
                                @csrf
                                <button type="submit" class="mt-3 min-h-11 w-full rounded-sm bg-[#003755] px-3 text-sm font-semibold text-white hover:bg-[#002133]">
                                    Buy for {{ $decoration['price'] }} Reef Points
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="mt-3 inline-flex min-h-11 items-center font-semibold text-[#003755] underline">Log in to use Reef Points</a>
                    @endauth
                </li>
            @endforeach
        </ul>
    </section>
    </div>
</x-app-layout>
