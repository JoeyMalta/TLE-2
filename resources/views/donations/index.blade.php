<x-app-layout>
    <x-slot name="title">Donation history</x-slot>

    <section class="max-w-md mx-auto px-4 py-8">
        <h1 class="text-3xl font-semibold text-center">Donation history</h1>
        <p class="mt-2 text-center text-gray-600">
            {{ $yearlyDonations->total_count }} {{ Str::plural('donation', $yearlyDonations->total_count) }} in the last year. This was a total of €{{ $yearlyDonations->total_amount }}
        </p>

        <x-my-impact class="mt-6" />

        @forelse ($donations as $donation)
            <div class="mt-4 bg-white rounded-md p-4 flex items-center gap-4">
                <div class="size-14 shrink-0 rounded-full border border-gray-300 bg-[#E1EEF5] flex items-center justify-center overflow-hidden">
                    <img src="{{ asset($donation->item->image ?? 'images/coin.png') }}" alt="" class="size-10 object-contain">
                </div>
                <div class="flex-1">
                    <p class="font-semibold">{{ $donation->item->name ?? 'Donation' }}</p>
                    <p class="text-sm text-gray-500">{{ $donation->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <p class="font-semibold">€ {{ number_format($donation->amount, 2, ',', '.') }}</p>
            </div>
        @empty
            <p class="mt-6 text-center text-gray-600">
                You have not donated yet.
                <a href="{{ route('shop') }}" class="font-semibold underline">Adopt an animal</a>
            </p>
        @endforelse

        <a href="{{ route('dashboard') }}"
           class="mt-8 block py-3 text-center bg-[#003755] hover:bg-[#00243a] text-white font-semibold rounded-sm">
            Back to my aquarium
        </a>
    </section>
</x-app-layout>
