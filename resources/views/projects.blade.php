<x-app-layout>
    <x-slot name="title">Projects</x-slot>

    <header class="max-w-3xl mx-auto px-4 pt-8 text-center">
        <h1 class="text-4xl font-bold text-[#003755]">Projects</h1>
        <p class="mt-3 text-[#003755]">
            Your donation goes to cleaning up plastic from oceans and rivers, like in these projects.
        </p>
    </header>

    {{-- in 3 stappen: je koopt iets in de Store en dat geld gaat naar het schoonmaken --}}
    <ol class="max-w-4xl mx-auto px-4 mt-6 grid gap-3 sm:grid-cols-3 text-center text-[#003755]">
        <li class="rounded-md bg-[#E6FAFC] p-3"><span class="font-bold">1.</span> Adopt an animal in the Store</li>
        <li class="rounded-md bg-[#E6FAFC] p-3"><span class="font-bold">2.</span> Your money goes to the cleanup</li>
        <li class="rounded-md bg-[#E6FAFC] p-3"><span class="font-bold">3.</span> Less plastic in the sea</li>
    </ol>

    {{-- kaartjes in dezelfde stijl als de Store: wit, afgerond, schaduw, in een grid --}}
    <div class="max-w-5xl mx-auto grid gap-6 sm:grid-cols-2 p-4 pt-8 pb-12">
        @foreach ($projects as $project)
            <article class="flex flex-col bg-white rounded-md shadow-sm hover:shadow-md transition overflow-hidden">
                <img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }}"
                     class="w-full aspect-[3/2] object-cover">
                <div class="flex flex-1 flex-col p-5">
                    <h2 class="text-2xl font-bold text-[#003755]">{{ $project['name'] }}</h2>

                    <h3 class="mt-3 text-sm font-bold uppercase tracking-wide text-[#00707E]">The cause</h3>
                    <p class="mt-1 text-gray-700">{{ $project['description'] }}</p>

                    <h3 class="mt-3 text-sm font-bold uppercase tracking-wide text-[#00707E]">How you help</h3>
                    <p class="mt-1 text-gray-700">Adopt an animal in the Store. Your money pays for cleanups, research and the technology that catches plastic.</p>
                    <ul class="mt-3 grid grid-cols-3 gap-2 text-center text-sm">
                        @foreach ([5, 10, 25] as $euro)
                            <li class="rounded-md bg-[#E6FAFC] p-2 text-[#003755]"><span class="block font-bold">€{{ $euro }}</span>≈ {{ $euro * config('impact.bottles_per_euro') }} bottles</li>
                        @endforeach
                    </ul>
                    <p class="mt-1 text-xs text-gray-500">Estimate: €1 ≈ {{ config('impact.bottles_per_euro') }} plastic bottle (example figure)</p>

                    <div class="mt-auto pt-5 flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('shop') }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-md bg-[#FF6B35] hover:bg-[#ff8053] px-5 font-bold text-[#002133] shadow-md transition-colors">
                            Help this cause
                        </a>
                        <a href="{{ route('projects.show', $project['id']) }}"
                           class="inline-flex min-h-11 items-center justify-center rounded-md border-2 border-[#01CBE1] bg-[#E6FAFC] px-5 font-bold text-[#003755] hover:bg-[#C9F3F8] transition-colors">
                            Learn more <span class="sr-only">&nbsp;about {{ $project['name'] }}</span>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</x-app-layout>
