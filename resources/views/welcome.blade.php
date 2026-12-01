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
<main class="">
    <section class="md:h-[300px] h-[300px] w-full mb-4">
        <div class="relative h-full w-full overflow-hidden" id="ba">
            <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS6jedkBXmAJAnS3IQ7apXJ8e25rXDi8DifQd7VNr-1cxvgkVn7KZYKxYVH&s=10"
                alt="after image" class="absolute inset-0 w-full h-[300px] object-cover">

            <img
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSqjrYnWxFmypBAmoCbbUOCFngQr5FsDLO9k8agAVPXP6Q9Q0ZlUAFNLUiG&s=10"
                alt="before image" id="ba-before" class="absolute inset-0 w-full h-[300px] object-cover"
                style="clip-path: inset(0 50% 0 0)">
            <div id="ba-divider"
                 class="absolute top-0 bottom-0 left-1/2 w-0.5 bg-white pointer-events-none"></div>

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

    <section>
        <h1 class="text-4xl text-[#01CBE1] min-w-full m-2 mt-8 font-bold">Sea it for yourself</h1>

        <p class=" text-[#01CBE1] m-3">The planet has given us everything we need. Now it needs our help;
            your
            help.
            Our cause is to return the sea to it’s former glory.
            With your aid, you can help us, and learn more about our little buddies.</p>
        <div class="p-3">
            <button class="bg-[#003755] hover:bg-blue-700 text-white py-2 px-4">Donate</button>
            <button class="bg-[#003755] hover:bg-blue-700 text-white py-2 px-4">Learn More</button>
        </div>
    </section>

    <section>
        <h2 class="text-3xl text-[#01CBE1] m-4">Our progress:</h2>

        <div class="bg-[#01CBE1] min-w-10 max-w-60 md:max-w-[450px] h-12 text-center text-bold text-xl">$4000</div>
    </section>

</main>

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
