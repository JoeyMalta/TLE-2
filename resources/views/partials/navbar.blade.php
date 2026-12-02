{{-- Navbar: op mobiel staan de links altijd in beeld (geen hamburger menu meer) --}}
<nav class="w-full bg-[#01CBE1] print:hidden" aria-label="Main">

    <div class="min-h-[75px] px-4 py-2 flex items-center justify-between gap-4">
{{--        logo, op mobiel alleen de rog zodat de links er nog naast passen--}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 text-white shrink-0" aria-label="Donocean home">
            <x-logo class="size-10"/>
            <span class="hidden md:inline text-2xl font-bold">Donocean</span>
        </a>

{{--        links, op een klein scherm lopen ze door naar een nieuwe regel--}}
        <ul class="flex flex-wrap items-center gap-x-5 gap-y-1 text-white text-lg font-semibold">
            <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
            <li><a href="{{ route('shop') }}" class="hover:underline">Donate</a></li>
            @auth
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hover:underline">Log out</button>
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}" class="hover:underline">Log in</a></li>
            @endauth
        </ul>

{{--        profile icon--}}
        <a href="{{ route('dashboard') }}" class="text-white shrink-0" aria-label="Profile">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-10">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
            </svg>
        </a>
    </div>

</nav>
