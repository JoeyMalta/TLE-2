{{-- Jouw eigen impact: alle betaalde donaties van de ingelogde gebruiker, omgerekend naar flessen.
     Het getal per euro is een voorbeeldcijfer uit config/impact.php, daarom staat "example figure" erbij. --}}
@auth
    @php
        $totaal = (float) auth()->user()->donations()->where('status', 'betaald')->sum('amount');
        $perEuro = config('impact.bottles_per_euro');
        $flessen = (int) round($totaal * $perEuro);
    @endphp
    <div {{ $attributes->class('rounded-md bg-[#003755] text-white p-5 text-center') }}>
        <h2 class="text-sm font-bold uppercase tracking-wide text-[#01CBE1]">Your impact</h2>
        @if ($flessen > 0)
            <p class="mt-1 text-2xl font-bold">You helped clean up ≈ {{ number_format($flessen, 0, ',', '.') }} plastic {{ $flessen === 1 ? 'bottle' : 'bottles' }}</p>
            <p class="mt-1">from oceans and rivers, with €{{ number_format($totaal, 0, ',', '.') }} in donations. Thank you!</p>
        @else
            <p class="mt-1 text-xl font-bold">You haven't cleaned up any plastic yet.</p>
            <p class="mt-1">Every €1 cleans up about {{ $perEuro }} plastic bottle. <a href="{{ route('shop') }}" class="font-semibold underline">Make your first donation</a></p>
        @endif
        <p class="mt-2 text-xs text-[#C9F3F8]">Estimate: €1 ≈ {{ $perEuro }} plastic bottle (example figure)</p>
    </div>
@endauth
