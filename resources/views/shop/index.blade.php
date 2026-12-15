<x-app-layout>
    <x-slot name="title">Donate</x-slot>

    <header class="flex flex-col items-center px-4 pt-4">
        <h1 class="text-6xl text-black">DONATE</h1>
        <p class="text-black">Adopt a sea animal, support the cause!</p>
        <a href="#tank-decor" class="mt-2 inline-flex min-h-11 items-center rounded-full bg-[#003755] px-4 font-semibold text-white">Tank decorations</a>
    </header>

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
    <section id="tank-decor" class="mx-auto max-w-3xl scroll-mt-6 px-4 pb-20 text-[#003755]">
        <div class="rounded-md border border-[#aadce2] bg-[#e7f7f8] p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-2xl font-bold">Tank decorations</h2>
                @auth
                    <span class="rounded-full bg-white px-3 py-1 text-sm font-bold">{{ number_format(auth()->user()->coins) }} coins</span>
                @endauth
            </div>
            <p class="mt-1 text-sm">Earn coins by feeding your animals and catching their drops. Decorations cost tank coins, never money.</p>
            @if (session('success'))
                <p class="mt-3 rounded-lg bg-white p-3 text-sm font-semibold" role="status">{{ session('success') }}</p>
            @endif
            @if ($errors->any())
                <p class="mt-3 rounded-lg bg-white p-3 text-sm font-semibold text-red-800" role="alert">{{ $errors->first() }}</p>
            @endif
            <ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                @foreach (config('aquarium.decorations', []) as $key => $decoration)
                    <li class="flex flex-col rounded-md bg-white p-4 shadow-sm">
                        <img src="{{ asset($decoration['image']) }}" alt="" class="h-20 w-full object-contain">
                        <div class="mt-2 flex flex-wrap items-baseline justify-between gap-x-2">
                            <h3 class="font-bold">{{ $decoration['name'] }}</h3>
                            <span class="text-xs font-semibold">{{ $decoration['price'] }} coins</span>
                        </div>
                        <p class="mt-1 flex-1 text-sm">{{ $decoration['description'] }}</p>
                        @auth
                            @if (in_array($key, $ownedDecorations, true))
                                <a href="{{ route('aquarium.workshop') }}#aquarium-decorations" class="mt-3 inline-flex min-h-11 items-center font-semibold underline">Owned · place in tank</a>
                            @else
                                <form method="POST" action="{{ route('aquarium.decorations.buy', $key) }}">
                                    @csrf
                                    <button type="submit" class="mt-3 min-h-11 w-full rounded-lg bg-[#003755] px-3 text-sm font-bold text-white"
                                            @disabled(auth()->user()->coins < $decoration['price'])>
                                        {{ auth()->user()->coins < $decoration['price'] ? 'Not enough coins' : 'Buy for '.$decoration['price'].' coins' }}
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="mt-3 inline-flex min-h-11 items-center font-semibold underline">Log in to use coins</a>
                        @endauth
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
</x-app-layout>
