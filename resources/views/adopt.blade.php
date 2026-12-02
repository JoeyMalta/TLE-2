<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Adopt</title>
</head>

<body>
{{--placeholder nav--}}
<div class="w-full h-[75px] bg-[#01CBE1] flex items-center justify-center">
    <span class="text-gray-600">NAVBAR</span>
</div>

<header class="flex flex-col items-center py-10 bg-white">
    <img class="w-32 h-32 object-cover rounded-full border-2 border-black/50 bg-gradient-to-b from-[#A1C5FF] to-white"
         src="{{ asset('images/jellyfish.png') }}"
         alt="Pet Image">
    <h1 class="text-[#003755] text-center w-36 text-xl">Scientific name of animal</h1>
</header>

<div class="container-sections flex flex-row gap-5 justify-center px-5">
    <section class="bg-[#003755] border-2 border-black/50 rounded-md text-center flex-1">
        <h2 class="text-lg font-bold text-[#01CBE1] p-1">Did you know?</h2>
        <p class="text-white p-1">Small fact about animal...</p>
    </section>

    <section class="bg-[#003755] border-2 border-black/50 rounded-md text-center flex-1">
        <h2 class="text-lg font-bold text-[#01CBE1] p-1">Description</h2>
        <p class="text-white p-1">Species, pattern, personality, age, price...</p>
    </section>
</div>

<div class="py-4"></div>

<div class="px-10">
    <section class="bg-[#01CBE1] border-2 border-black/50 rounded-md text-center flex-1">
        <h2 class="text-lg font-bold text-white pt-1">Adoption Form</h2>

        <form action="{{ route('payment.success') }}" method="GET" class="py-2 flex flex-col gap-2 justify-center items-center">
            <div class="flex flex-row gap-2 items-center py-4">
                <label for="pet-name">Pet name:</label>
                <input class="text-base border-2 border-black/50 rounded-sm text-[#003755] h-3 w-40 m-0" type="text"
                       id="pet-name"
                       name="pet-name" placeholder="Pet name" required>
            </div>

            <button
                class="bg-[#003755] text-white py-2 px-4 rounded-sm hover:bg-[#002133] w-20"
                type="submit">Adopt ♡
            </button>
        </form>
    </section>
</div>

{{--Placeholder footer--}}
<div class="absolute bottom-0 w-full h-[65px] bg-[#01CBE1] flex items-center justify-center text-white">
    FOOTER
</div>

</body>
</html>
