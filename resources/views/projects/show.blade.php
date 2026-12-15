<x-app-layout>
    <x-slot name="title">{{ $selected['name'] }}</x-slot>

    <div class="max-w-3xl mx-auto px-4 pt-6 pb-12">
        <a href="{{ route('projects') }}" class="inline-flex min-h-11 items-center font-semibold text-[#003755] underline">
            <span aria-hidden="true">&larr;</span>&nbsp;Back to projects
        </a>

        <article class="mt-2 bg-white rounded-md shadow-sm overflow-hidden">
            <img src="{{ asset($selected['image']) }}" alt="{{ $selected['name'] }}"
                 class="w-full aspect-[3/2] object-cover">
            <div class="p-6">
                <h1 class="text-3xl font-bold text-[#003755]">{{ $selected['name'] }}</h1>
                <h2 class="mt-4 text-sm font-bold uppercase tracking-wide text-[#00707E]">The cause</h2>
                <p class="mt-1 text-gray-700">{{ $selected['description'] }}</p>
                <h2 class="mt-4 text-sm font-bold uppercase tracking-wide text-[#00707E]">How you help</h2>
                <p class="mt-1 text-gray-700">Adopt an animal in the Store. Your money pays for cleanups, research and the technology that catches plastic.</p>
                    <ul class="mt-3 grid grid-cols-3 gap-2 text-center text-sm">
                        @foreach ([5, 10, 25] as $euro)
                            <li class="rounded-md bg-[#E6FAFC] p-2 text-[#003755]"><span class="block font-bold">€{{ $euro }}</span>≈ {{ $euro * config('impact.bottles_per_euro') }} bottles</li>
                        @endforeach
                    </ul>
                    <p class="mt-1 text-xs text-gray-500">Estimate: €1 ≈ {{ config('impact.bottles_per_euro') }} plastic bottle (example figure)</p>
                <a href="{{ route('shop') }}"
                   class="mt-6 inline-flex min-h-11 items-center justify-center rounded-md bg-[#FF6B35] hover:bg-[#ff8053] px-8 text-lg font-bold text-[#002133] shadow-md transition-colors">
                    Help this cause
                </a>
            </div>
        </article>
    </div>
</x-app-layout>
