<nav x-data="{ open: false }" class="relative w-full bg-[#01CBE1] print:hidden">

    <div class="h-[75px] px-4 flex items-center justify-between">
{{--        hamburger knop--}}
        <button x-on:click="open = !open" class="text-3xl text-white" aria-label="Open menu" :aria-expanded="open">
            <span x-text="open ? '✕' : '☰'">☰</span>
        </button>

{{--        profile icon (plaatje komt later, nu een simpel icoontje)--}}
        <a href="{{ route('dashboard') }}" class="text-white" aria-label="Profile">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-10">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            </svg>
        </a>
    </div>

{{--    uitklapbare menu--}}
    <div x-cloak x-show="open" x-on:click.outside="open = false"
         class="absolute left-0 top-[75px] z-50 w-full bg-[#003755] flex flex-col text-white text-lg">

        <a href="{{ route('home') }}" class="px-6 py-3 hover:bg-[#002133]">Homepage</a>
        <a href="{{ route('adopt') }}" class="px-6 py-3 hover:bg-[#002133]">Adopt</a>
        <a href="{{ route('shop') }}" class="px-6 py-3 hover:bg-[#002133]">Donate</a>
        <a href="{{ route('dashboard') }}" class="px-6 py-3 hover:bg-[#002133]">Profile</a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-6 py-3 hover:bg-[#002133]">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="px-6 py-3 hover:bg-[#002133]">Log in</a>
        @endauth
    </div>

</nav>
