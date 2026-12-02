<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout - {{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="font-sans antialiased">
    @include('partials.navbar')

    <main>
        <div class="min-h-screen bg-slate-100 px-4 py-10 text-[#0b3a53]">
            <div class="mx-auto max-w-md">

                <h1 class="text-3xl font-bold flex justify-center gap-6">Your order</h1>
            </div>

            <div class="mb-3 rounded-lg bg-white p-5">
                <p class="mb-4 text-sm italic text-gray-400">Order number: {{ $order['number'] }}</p>

                @foreach ($order['items'] as $item)
                    <div class="mb-4 flex items-center gap-6">
                        <img src="{{ asset($item['image']) }}" class="h-16 w-16 rounded-full border object-cover" alt="">
                        <div class="flex-1">
                            <p class="font-bold">{{ $item['name'] }} (€{{ $item['price'] }})</p>
                            <p class="italic text-gray-400">{{ $item['seller'] }}</p>
                        </div>
                        <span class="text-gray-400">{{ $item['qty'] }}x</span>
                    </div>
                @endforeach

                <p class="text-right text-sm font-bold">
                    Total: €{{ number_format($order['total'], 2, ',', '.') }}
                </p>
            </div>

            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                <div class="mb-3 rounded-lg bg-white p-5">
                    <p class="mb-4 text-lg font-semibold">Payment method</p>
                    <div class="grid grid-cols-4 divide-x">
                        @foreach ($methods as $method)
                            <label class="cursor-pointer">
                                <input type="radio" name="method" value="{{ $method }}" class="peer hidden" @checked($loop->first)>
                                <div class="flex h-20 items-center justify-center rounded-lg peer-checked:bg-gray-200">
                                    <img src="{{ asset('images/' . $method . '.svg') }}" class="h-10" alt="{{ $method }}">
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full rounded bg-cyan-500 py-4 text-2xl font-bold text-white">
                    ORDER NOW
                </button>
            </form>

            <a href="{{ url('/') }}" class="mt-4 block text-center text-sm font-semibold text-red-400">Cancel payment</a>

        </div>
    </main>

    @include('partials.footer')
</body>
</html>
