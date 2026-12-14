{{-- Footer: donkerblauwe balk zoals in de hi-fi's, eerst gemaakt voor mobiel (md: = groter scherm) --}}
{{-- Op mobiel is hij standaard ingeklapt, met de knop klap je hem uit. Op een groot scherm staat alles altijd open. --}}
<footer x-data="{ open: false }" class="w-full bg-[#003755] text-white print:hidden">
    <div class="max-w-4xl mx-auto px-6 py-4 md:py-8">

        {{--        knop om de footer uit te klappen, alleen op mobiel--}}
        <button type="button" x-on:click="open = !open" :aria-expanded="open" aria-controls="footer-inhoud"
                class="w-full flex items-center justify-between py-2 text-2xl font-bold md:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
            Donocean
            <span aria-hidden="true" x-text="open ? '−' : '+'">+</span>
            <span class="sr-only">Show or hide more links</span>
        </button>

        <div id="footer-inhoud" class="hidden mt-6 md:mt-0 flex-col gap-8 md:flex md:flex-row md:justify-between"
             :class="{ 'hidden': !open, 'flex': open }">

            {{--            naam + korte uitleg--}}
            <div class="text-center md:text-left">
                <p class="hidden md:block text-2xl font-bold">Donocean</p>
                <p class="md:mt-2 text-[#E1EEF5]">Every donation helps to clean the ocean.</p>

                <a href="{{ route('shop') }}"
                   class="mt-4 inline-block bg-[#ff9603] hover:bg-[#e37d00] text-black hover:text-white font-bold uppercase py-3 px-8 rounded-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    Donate now
                </a>
            </div>

            {{--            links, op mobiel onder elkaar en groot genoeg om op te tikken--}}
            <nav aria-label="Footer">
                <ul class="flex flex-col items-center md:items-start text-lg">
                    <li><a href="{{ route('home') }}"
                           class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Home</a>
                    </li>
                    <li><a href="{{ route('shop') }}"
                           class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Donate</a>
                    </li>
                    <li><a href="{{ route('faq') }}"
                           class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Help &amp; FAQ</a>
                    </li>
                    @auth
                        <li><a href="{{ route('dashboard') }}"
                               class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">My
                                aquarium</a></li>
                    @else
                        <li><a href="{{ route('login') }}"
                               class="block py-2 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Log
                                in</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </div>

    {{--    onderste regel--}}
    <div class="border-t border-white/20">
        <p class="max-w-4xl mx-auto px-6 py-3 text-sm text-center md:text-left text-[#E1EEF5]">&copy; {{ date('Y') }}
            Donocean</p>
    </div>
</footer>
