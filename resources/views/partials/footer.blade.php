{{-- Footer: donkerblauwe balk zoals in de hi-fi's, eerst gemaakt voor mobiel (md: = groter scherm) --}}
<footer class="w-full bg-[#003755] text-white print:hidden">
    <div class="max-w-4xl mx-auto px-6 py-8 flex flex-col gap-8 md:flex-row md:justify-between">

{{--        naam + korte uitleg--}}
        <div class="text-center md:text-left">
            <p class="text-2xl font-bold">Donocean</p>
            <p class="mt-2 text-[#E1EEF5]">Every donation helps to clean the ocean.</p>

            <a href="{{ route('shop') }}"
               class="mt-4 inline-block bg-[#01CBE1] hover:bg-[#00AEC1] text-white font-bold uppercase py-3 px-8 rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                Donate now
            </a>
        </div>

{{--        links, op mobiel onder elkaar en groot genoeg om op te tikken--}}
        <nav aria-label="Footer">
            <ul class="flex flex-col items-center md:items-start text-lg">
                <li><a href="{{ route('home') }}" class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Home</a></li>
                <li><a href="{{ route('adopt') }}" class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Adopt an animal</a></li>
                <li><a href="{{ route('shop') }}" class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Donate</a></li>
                @auth
                    <li><a href="{{ route('dashboard') }}" class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">My aquarium</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Log in</a></li>
                @endauth
            </ul>
        </nav>
    </div>

{{--    onderste regel--}}
    <div class="border-t border-white/20">
        <p class="max-w-4xl mx-auto px-6 py-4 text-sm text-center md:text-left text-[#E1EEF5]">&copy; {{ date('Y') }} Donocean</p>
    </div>
</footer>
