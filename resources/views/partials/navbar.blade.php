{{-- Navbar van Shayenne (uit de mockup): hamburger links, logo in het midden, profiel rechts. Menu klapt open als dropdown. --}}
<nav x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false" class="relative z-20 w-full bg-white text-[#0b3a53] shadow-md print:hidden" aria-label="Main">
    <div class="relative mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:gap-8">
        {{-- Hamburger / X --}}
        <button type="button" @click="open = ! open" class="flex size-11 items-center justify-center lg:hidden" :aria-expanded="open" data-gary-target="menu" aria-controls="nav-menu" aria-label="Menu">
            {{-- hamburger --}}
            <svg x-show="! open" class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            {{-- X --}}
            <svg x-show="open" x-cloak class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="3.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" d="M5 5l14 14M19 5L5 19"/>
            </svg>
        </button>

        {{-- Logo, altijd precies in het midden van de balk --}}
        <a href="{{ route('home') }}" class="absolute left-1/2 top-1/2 flex -translate-x-1/2 -translate-y-1/2 items-center gap-2 lg:static lg:translate-x-0 lg:translate-y-0" aria-label="Donocean home">
            <x-logo class="size-10"/>
            <span class="hidden text-2xl font-bold sm:inline">Donocean</span>
        </a>

        <ul class="hidden flex-1 items-center justify-center gap-6 font-semibold lg:flex" data-desktop-nav>
            @foreach (['home' => 'Home', 'projects' => 'Projects', 'shop' => 'Store', 'faq' => 'Help & FAQ'] as $name => $label)
                <li>
                    <a href="{{ route($name) }}"
                       @if (request()->routeIs($name, $name . '.*')) aria-current="page" @endif
                       class="rounded-sm px-1 py-2 hover:underline focus-visible:outline focus-visible:outline-2 aria-[current=page]:underline">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
        <div class="hidden items-center gap-4 font-semibold lg:flex">
            <a href="{{ route('shop') }}" data-gary-target="store" class="rounded-md bg-[#FF6B35] px-4 py-2 text-[#002133] hover:bg-[#ff8053]">Donate</a>
            @auth
                <a href="{{ route('dashboard') }}" data-gary-target="profile" class="py-2 hover:underline">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" data-gary-target="logout" class="py-2 hover:underline">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}" data-gary-target="login" class="py-2 hover:underline">Log in</a>
            @endauth
        </div>

        {{-- Profile icon on mobile --}}
        <a href="{{ route('dashboard') }}" class="flex size-11 items-center justify-center lg:hidden" aria-label="Profile" data-gary-target="profile">
            <svg class="h-11 w-11" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="12" r="12"/>
                <circle cx="12" cy="9" r="4" fill="white"/>
                <path d="M4.5 19.5c1.6-2.7 4.3-4.3 7.5-4.3s5.9 1.6 7.5 4.3A10.4 10.4 0 0 1 12 22.5a10.4 10.4 0 0 1-7.5-3z" fill="white"/>
            </svg>
        </a>
    </div>

    {{-- Uitgeklapt menu --}}
    <div id="nav-menu" x-show="open" x-cloak x-transition
         class="absolute inset-x-0 top-full divide-y divide-[#003755]/20 bg-cyan-500 text-center text-2xl font-semibold text-[#003755] shadow-md sm:text-3xl lg:!hidden">
        <a href="{{ route('home') }}" class="block py-3 hover:bg-cyan-600">Home</a>
        <a href="{{ route('dashboard') }}" class="block py-3 hover:bg-cyan-600">Profile</a>
        <a href="{{ route('projects') }}" class="block py-3 hover:bg-cyan-600">Projects</a>
        <a href="{{ route('shop') }}" data-gary-target="store" class="block py-3 hover:bg-cyan-600">Store</a>
        <a href="{{ route('faq') }}" class="block py-3 hover:bg-cyan-600">Help &amp; FAQ</a>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" data-gary-target="logout" class="block w-full py-3 hover:bg-cyan-600">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" data-gary-target="login" class="block py-3 hover:bg-cyan-600">Log in</a>
        @endauth
    </div>
</nav>
