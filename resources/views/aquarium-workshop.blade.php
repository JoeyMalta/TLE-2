<x-app-layout>
    <x-slot name="title">Aquarium workshop</x-slot>
    <div class="mx-auto max-w-5xl px-4 pt-5">
        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center gap-2 font-semibold text-[#003755] underline">
            <span aria-hidden="true">&larr;</span> Back to aquarium
        </a>
    </div>
    @include('partials.aquarium-upgrades')
</x-app-layout>
