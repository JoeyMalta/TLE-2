<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@isset($title){{ $title }} - @endisset{{ 'Donocean' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-[#003755] {{ request()->routeIs('dashboard') ? 'h-dvh overflow-hidden' : 'min-h-screen' }} flex flex-col">
    {{-- achtergrond Whitesmoke uit de stijlgids, een pagina kan dit overschrijven met class --}}
    {{-- flex-1 vult het scherm, zo staat de footer ook op een korte pagina onderaan in beeld --}}
    <div {{ $attributes->merge(['class' => 'flex-1 bg-[#f2f5f6]']) }}>
        @include('partials.navbar')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @unless (request()->routeIs('dashboard'))
            @include('partials.footer')
        @endunless
        <x-help-fish />
    </body>
</html>
