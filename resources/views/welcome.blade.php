<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Donocean</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
<div class="w-full h-[75px] bg-[#01CBE1] flex items-center justify-center">
    <span class="text-gray-600">NAVBAR</span>
</div>
<main>
    <section class="md:h-[300px] h-[300px] w-full mb-4">
        <div class="relative h-full w-full overflow-hidden" id="ba">
            <img
                src="{{Vite::asset('resources/images/after.png')}}"
                alt="after image" class="absolute inset-0 w-full h-[300px] object-cover">

            <img
                src="{{Vite::asset('resources/images/before.png')}}"
                alt="before image" id="ba-before" class="absolute inset-0 w-full h-[300px] object-cover"
                style="clip-path: inset(0 50% 0 0)">
            <div id="ba-divider"
                 class="absolute top-0 bottom-0 left-1/2 w-1.5 bg-white pointer-events-none">
                <div
                    class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white shadow-lg flex items-center justify-center">
                    <span><></span>
                </div>

            </div>

            <input
                type="range"
                min="0"
                max="100"
                value="50"
                id="ba-slider"
                class="absolute inset-0 w-full h-[300px] opacity-0 cursor-ew-resize"
            >
        </div>
        <div class="text-[#01CBE1] text-center">Slide to clean the ocean</div>
    </section>

    <div class="flex flex-col md:flex-row md:items-center md:justify-between md:gap-8">

        <section class="md:w-1/2">
            <h1 class="text-4xl text-[#01CBE1] min-w-full m-2 mt-8 font-bold">Sea it for yourself</h1>

            <p class="text-[#01CBE1] m-3">The planet has given us everything we need. Now it needs our help;
                your
                help.
                Our cause is to return the sea to it’s former glory.
                With your aid, you can help us, and learn more about our little buddies.</p>
            <div class="p-3">
                <a href="{{ route('adopt') }}" class="bg-[#003755] hover:bg-[#002133] text-white py-2 px-4">Donate</a>
                <button class="bg-[#003755] hover:bg-[#002133] text-white py-2 px-4">Learn More</button>
            </div>
        </section>

        <section class="flex md:w-1/2 md:justify-end md:items-center mt-4">
            <img src="{{Vite::asset('resources/images/stingray.png')}}" alt="Stingray"
                 class="md:w-[200px] md:h-[200px]">
            <div class="relative z-10 pt-0">
                <h2 class="text-3xl md:text-4xl text-[#01CBE1] mb-1 whitespace-nowrap">
                    Our progress:
                </h2>
                <div class="flex w-[290px] md:w-[450px] h-[54px] text-xl md:text-2xl font-bold text-white">
                    <div class="bg-[#003755] flex items-center justify-center px-2 whitespace-nowrap">
                        €400.001/
                    </div>
                    <div class="bg-[#01CBE1] flex items-center justify-center px-2 whitespace-nowrap">
                        €1.000.000
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<div class="w-full h-[65px] bg-[#01CBE1] flex items-center justify-center text-white">
    FOOTER
</div>

<script>
    const slider = document.getElementById('ba-slider');
    const before = document.getElementById('ba-before');
    const divider = document.getElementById('ba-divider');

    slider.addEventListener('input', (e) => {
        const pos = e.target.value;

        before.style.clipPath = `inset(0 ${100 - pos}% 0 0)`;
        divider.style.left = `${pos}%`;
    });</script>
</body>
</html>
