{{-- Donocean navbar (from the mockup). Included on the checkout page with @include('navbar'). --}}
<nav x-data="{ open: false }" class="relative z-20 bg-white text-[#0b3a53] shadow-md">
    <div class="flex h-16 items-center justify-between px-6">
        {{-- Hamburger / X --}}
        <button type="button" @click="open = ! open" class="p-1" :aria-expanded="open" aria-label="Menu">
            {{-- hamburger --}}
            <svg x-show="! open" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            {{-- X --}}
            <svg x-show="open" x-cloak class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M5 5l14 14M19 5L5 19"/>
            </svg>
        </button>

        {{-- Profile icon --}}
        <a href="#" aria-label="Profile">
            <svg class="h-11 w-11" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="12" r="12"/>
                <circle cx="12" cy="9" r="4" fill="white"/>
                <path d="M4.5 19.5c1.6-2.7 4.3-4.3 7.5-4.3s5.9 1.6 7.5 4.3A10.4 10.4 0 0 1 12 22.5a10.4 10.4 0 0 1-7.5-3z" fill="white"/>
            </svg>
        </a>
    </div>

    {{-- Unfolded menu (dummy links for the demo) --}}
    <div x-show="open" x-cloak x-transition class="divide-y divide-white/40 bg-cyan-500 text-center text-3xl font-semibold text-white">
        <a href="{{ url('/') }}" class="block py-3 hover:bg-cyan-600">Homepage</a>
        <a href="#" class="block py-3 hover:bg-cyan-600">Profile</a>
        <a href="#" class="block py-3 hover:bg-cyan-600">Store</a>
    </div>
</nav>
