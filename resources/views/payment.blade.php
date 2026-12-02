<x-app-layout>
    <x-slot name="title">Your donation</x-slot>

    <section class="max-w-md mx-auto px-4 py-8">
        <div class="flex flex-col items-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-14" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
            </svg>
            <h1 class="mt-2 text-4xl font-semibold">Your donation</h1>
        </div>

        <form method="POST" action="{{ route('payment') }}" class="mt-8 space-y-3"
              x-data="{ amount: {{ (float) ($item ? $item->price : old('amount', request('amount', 10))) }} }">
            @csrf

            @if ($egg)
                {{-- doneren om je ei uit te broeden, elk bedrag is goed --}}
                <input type="hidden" name="egg" value="1">
                <p class="bg-[#01CBE1] text-white rounded-md p-4 font-semibold">
                    Your egg is ready! Donate any amount and it hatches into a rare animal you can't buy in the store.
                </p>
            @endif

            {{-- wie betaalt er --}}
            <div class="bg-white rounded-md p-5">
                @auth
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-14" aria-hidden="true">
                            <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-2xl font-semibold">{{ auth()->user()->name }}</span>
                    </div>
                @else
                    {{-- gast: geen account nodig, wel naam en e-mail voor de bon --}}
                    <div class="space-y-3">
                        <div>
                            <label for="name" class="block font-semibold mb-1">Name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                                   class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                            <x-input-error :messages="$errors->get('name')" class="mt-1"/>
                        </div>
                        <div>
                            <label for="email" class="block font-semibold mb-1">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                   class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                            <x-input-error :messages="$errors->get('email')" class="mt-1"/>
                        </div>
                        <p class="text-sm text-gray-600">
                            Want to keep your animal in your own aquarium?
                            <a href="{{ route('login') }}" class="underline">Log in</a> first.
                        </p>
                    </div>
                @endauth
            </div>

            {{-- de donatie --}}
            <div class="bg-white rounded-md p-5">
                @if ($item)
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                    <input type="hidden" name="pet_name" value="{{ $petName }}">

                    <div class="flex items-center gap-4">
                        <div class="size-16 shrink-0 rounded-full border border-gray-300 bg-[#E1EEF5] flex items-center justify-center overflow-hidden">
                            <img src="{{ asset($item->image ?? 'images/jellyfish.png') }}" alt="" class="size-12 object-contain">
                        </div>
                        <div class="flex-1">
                            <p class="text-lg font-semibold">{{ $item->name }} (€{{ number_format($item->price, 0) }})</p>
                            @if ($petName)
                                <p class="text-gray-500 italic">{{ $petName }}</p>
                            @endif
                        </div>
                        <span class="text-gray-500">1x</span>
                    </div>
                @else
                    {{-- doneren zonder diertje: zelf een bedrag kiezen --}}
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/coin.png') }}" alt="" class="size-14 object-contain">
                        <div class="flex-1">
                            <label for="amount" class="text-lg font-semibold">Donation</label>
                            <p class="text-gray-500 italic">Choose an amount</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <span>€</span>
                            <input id="amount" name="amount" type="number" min="1" max="10000" step="1" required x-model="amount"
                                   class="w-24 rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-2"/>
                @endif

                <p class="mt-4 text-right font-semibold">
                    Total donation: €<span x-text="Number(amount || 0).toFixed(2).replace('.', ',')">{{ number_format($item->price ?? 10, 2, ',', '.') }}</span>
                </p>
            </div>

            @if (session('error'))
                <p class="bg-white rounded-md p-4 font-semibold text-[#C0504D]" role="alert">{{ session('error') }}</p>
            @endif

            @if ($stripe)
                {{-- met Stripe kies je de betaalmethode op de pagina van Stripe --}}
                <div class="bg-white rounded-md p-5">
                    <p class="text-xl font-semibold">Payment method</p>
                    <p class="mt-2">You will pay safely with <strong>Stripe</strong> (card, iDEAL and more).</p>
                    <p class="mt-3 text-sm text-gray-500">Test mode: no real money is charged. Use card number 4242 4242 4242 4242, any future date and any CVC.</p>
                </div>
            @else
            {{-- betaalmethode (nep, er wordt niks echt betaald) --}}
            <fieldset class="bg-white rounded-md p-5">
                <legend class="sr-only">Payment method</legend>
                <p class="text-xl font-semibold mb-3" aria-hidden="true">Payment method</p>

                <div class="grid grid-cols-2 gap-2">
                    @foreach ($paymentMethods as $method)
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $method }}" class="peer sr-only"
                                   @checked(old('payment_method', $paymentMethods[0]) === $method) required>
                            <span class="block py-3 text-center rounded-sm border-2 border-[#E1EEF5] peer-checked:border-[#01CBE1] peer-checked:bg-[#E1EEF5] peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-[#003755] font-semibold">
                                {{ $method }}
                            </span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('payment_method')" class="mt-2"/>

                <p class="mt-3 text-sm text-gray-500">Test mode: no real money is charged.</p>
            </fieldset>
            @endif

            <button type="submit"
                    class="w-full py-4 bg-[#01CBE1] hover:bg-[#00AEC1] text-white text-2xl font-bold uppercase rounded-sm">
                Donate now
            </button>
        </form>

        <p class="mt-4 text-center">
            <a href="{{ route('shop') }}" class="font-semibold text-[#C0504D] hover:underline">Cancel donation</a>
        </p>
    </section>
</x-app-layout>
