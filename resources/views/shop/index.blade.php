{{--Layout template is still pending--}}
    <!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>Document</title>
</head>

<body>


<h1>STORE</h1>

<article>
    By donating to us, you can help us clean up the ocean and return the ocean to its habitable state.
    Whether you choose to buy an animal or donate directly, anything helps!
</article>

<div class="grid grid-cols-2 gap-4">
    @foreach ($products as $product)
        <div x-data="{ open: false }">
            <x-shop-card>
                <button x-on:click="open = true" class="flex flex-col gap-y-3">
                    <h2> {{$product['name']}}</h2>
                    <p> ${{$product['price']}}</p>
                </button>
            </x-shop-card>

            <div
                x-cloak
                x-show="open"
                x-transition.opacity
                x-on:click.self="open = false"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
                role="dialog"
                aria-modal="true"
            >

                <div class="w-full max-w-md bg-white p-6 text-gray-800 shadow-2xl">

                    <h2 class="mb-4 text-xl font-semibold">{{ $product['name'] }}</h2>
                    <p class="mb-6 text-gray-600">${{ $product['price'] }}</p>

                    <button>
                        <a href="{{ route('shop.purchase', ['product' => $product['name']]) }}" class="rounded-sm  px-8 py-2 font-medium text-black">
                            Purchase
                        </a>
                    </button>

                    <button
                        type="button"
                        x-on:click="open = false"
                        class="rounded-sm bg-gray-800 px-8 py-2 font-medium text-white hover:bg-gray-700"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    @endforeach

</div>


</body>
</html>


