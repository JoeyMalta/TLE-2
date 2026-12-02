{{-- Footer: donkerblauwe balk zoals in de hi-fi's --}}
<footer class="w-full bg-[#003755] text-white print:hidden">
    <div class="max-w-4xl mx-auto px-4 py-6 flex flex-col md:flex-row items-center justify-between gap-4">
        <p class="font-semibold">Donocean</p>

        <nav aria-label="Footer" class="flex gap-6">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <a href="{{ route('shop') }}" class="hover:underline">Donate</a>
            @auth
                <a href="{{ route('dashboard') }}" class="hover:underline">My aquarium</a>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Log in</a>
            @endauth
        </nav>

        <p class="text-sm">&copy; {{ date('Y') }} Donocean</p>
    </div>
</footer>
