{{-- Donocean footer (from the mockup). Included on the checkout page with @include('footer'). --}}
<footer x-data="{ open: false }" class="bg-[#0b3a53] text-white">
    {{-- Arrow: down when folded, up when unfolded --}}
    <button type="button" @click="open = ! open" class="flex w-full justify-center py-5" :aria-expanded="open" aria-label="Footer">
        <svg class="h-8 w-8 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0l-6-6m6 6l6-6"/>
        </svg>
    </button>

    {{-- Unfolded content (dummy links for the demo) --}}
    <div x-show="open" x-cloak x-transition class="flex items-center justify-between px-9 pb-10 pt-4">
        <ul class="space-y-3 font-medium">
            <li><a href="#" class="hover:underline">Privacy</a></li>
            <li><a href="#" class="hover:underline">Terms &amp; conditions</a></li>
            <li><a href="#" class="hover:underline">Contact us!</a></li>
        </ul>

        <div class="flex flex-col gap-4">
            {{-- Facebook --}}
            <a href="#" aria-label="Facebook">
                <svg class="h-11 w-11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="2" y="2" width="20" height="20" rx="3"/>
                    <path stroke-linecap="round" d="M16 7h-2a2 2 0 0 0-2 2v13M9 13h6"/>
                </svg>
            </a>
            {{-- Instagram --}}
            <a href="#" aria-label="Instagram">
                <svg class="h-11 w-11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="2" y="2" width="20" height="20" rx="5"/>
                    <circle cx="12" cy="12" r="4.5"/>
                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>
                </svg>
            </a>
        </div>
    </div>
</footer>
