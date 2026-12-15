<x-app-layout>
    <x-slot name="title">Donate</x-slot>

    <header class="flex flex-col items-center px-4 pt-4">
        <h1 class="text-6xl text-black">DONATE</h1>
        <p class="text-black">Adopt a sea animal, support the cause!</p>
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
        <x-shop-card :href="route('payment', request()->only('amount'))" :image="asset('images/coin.png')" name="Donate" price="Choose an amount"/>

        @foreach ($items as $item)
            <x-shop-card :href="route('adopt', $item)"
                         :image="asset($item->image ?? 'images/jellyfish.png')"
                         :name="$item->name"
                         :price="'€' . number_format($item->price, 0)"/>
        @endforeach
    </div>

    @if ($items->isEmpty())
        <p class="text-center pb-10">No animals found.</p>
    @endif
</x-app-layout>
