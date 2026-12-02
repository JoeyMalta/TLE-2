{{-- Bon als pdf. Dompdf snapt geen Tailwind, daarom gewone css hierin. --}}
@php
    $titel = $donation->item ? $donation->item->name . ($petName ? " ($petName)" : '') : 'Donation';
    $bedrag = number_format($donation->amount, 2, ',', '.');
    $plaatje = public_path($donation->item->image ?? 'images/coin.png');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Donocean receipt {{ $donation->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #003755; margin: 0; }
        .kop { background: #003755; color: #ffffff; text-align: center; padding: 30px 20px; }
        .kop h1 { margin: 0; font-size: 26px; }
        .kop p { margin: 10px 0 0; font-size: 22px; }
        .bon { width: 420px; margin: 30px auto; border: 2px solid #cccccc; border-radius: 10px; }
        .bovenkant { text-align: center; padding: 25px; }
        .bovenkant img { width: 90px; height: 90px; }
        .bovenkant h2 { margin: 10px 0 0; font-size: 22px; }
        .gegevens { background: #ececec; padding: 20px 30px; border-top: 2px dashed #999999; }
        .gegevens h3 { margin: 0 0 10px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 5px 0; color: #444444; }
        td.rechts { text-align: right; }
        .voet { text-align: center; color: #777777; font-size: 12px; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Thank you for your donation!</h1>
        <p>&euro; {{ $bedrag }}</p>
    </div>

    <div class="bon">
        <div class="bovenkant">
            @if (file_exists($plaatje))
                <img src="{{ $plaatje }}" alt="">
            @endif
            <h2>{{ $titel }}</h2>
        </div>

        <div class="gegevens">
            <h3>Donation details</h3>
            <table>
                <tr><td>Donation number</td><td class="rechts">{{ $donation->id }}</td></tr>
                <tr><td>Name</td><td class="rechts">{{ $donation->name }}</td></tr>
                <tr><td>Your donation</td><td class="rechts">&euro; {{ $bedrag }}</td></tr>
                <tr><td>Payment method</td><td class="rechts">{{ $donation->payment_method }}</td></tr>
                <tr><td>Status</td><td class="rechts">Successful</td></tr>
                <tr><td>Date</td><td class="rechts">{{ $donation->created_at->format('d/m/Y') }}</td></tr>
                <tr><td>Time</td><td class="rechts">{{ $donation->created_at->format('H:i') }}</td></tr>
            </table>
        </div>
    </div>

    <p class="voet">Donocean - every donation helps to clean the ocean.</p>
</body>
</html>
