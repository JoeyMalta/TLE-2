<x-app-layout>
    <x-slot name="title">Your donation</x-slot>

    {{-- opmaak volgens het design van Shayenne (feature/payment-page) --}}
    <section class="bg-slate-100 px-4 py-10 text-[#0b3a53]">
        <div class="mx-auto max-w-md">
            <h1 class="flex items-center justify-center gap-6 text-3xl font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-10" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/>
                </svg>
                Your donation
            </h1>

            <form method="POST" action="{{ route('payment') }}" class="mt-8"
                  x-data="{ amount: {{ (float) ($item ? $item->price : old('amount', request('amount', 10))) }} }">
                @csrf

                @if ($egg)
                    {{-- doneren om je ei uit te broeden, elk bedrag is goed --}}
                    <input type="hidden" name="egg" value="1">
                    <p class="mb-3 rounded-lg bg-[#01CBE1] p-5 font-semibold text-white">
                        Your egg is ready! Donate any amount and it hatches into a rare animal you can't buy in the store.
                    </p>
                @endif

                {{-- wie betaalt er --}}
                <div class="mb-3 rounded-lg bg-white p-5">
                    @auth
                        <div class="flex items-center gap-6">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-16 w-16" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-2xl font-bold">{{ auth()->user()->name }}</span>
                        </div>
                    @else
                        {{-- gast: geen account nodig, wel naam en e-mail voor de bon --}}
                        <div class="space-y-3">
                            <div>
                                <label for="name" class="mb-1 block font-semibold">Name</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                                       class="w-full rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">
                                <x-input-error :messages="$errors->get('name')" class="mt-1"/>
                            </div>
                            <div>
                                <label for="email" class="mb-1 block font-semibold">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                                       class="w-full rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">
                                <x-input-error :messages="$errors->get('email')" class="mt-1"/>
                            </div>
                            <p class="text-sm italic text-gray-500">
                                Want to keep your animal in your own aquarium?
                                <a href="{{ route('login') }}" class="font-semibold not-italic underline">Log in</a> first.
                            </p>
                        </div>
                    @endauth
                </div>

                {{-- de donatie --}}
                <div class="mb-3 rounded-lg bg-white p-5">
                    @if ($item)
                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                        <input type="hidden" name="pet_name" value="{{ $petName }}">

                        <div class="mb-4 flex items-center gap-6">
                            <img src="{{ asset($item->image ?? 'images/jellyfish.png') }}" alt="" class="h-16 w-16 rounded-full border bg-[#E1EEF5] object-contain p-1">
                            <div class="flex-1">
                                <p class="font-bold">{{ $item->name }} (€{{ number_format($item->price, 0) }})</p>
                                @if ($petName)
                                    <p class="italic text-gray-400">{{ $petName }}</p>
                                @endif
                            </div>
                            <span class="text-gray-400">1x</span>
                        </div>
                    @else
                        {{-- doneren zonder diertje: zelf een bedrag kiezen --}}
                        <div class="mb-4 flex items-center gap-6">
                            <img src="{{ asset('images/coin.png') }}" alt="" class="h-16 w-16 rounded-full border object-contain p-1">
                            <div class="flex-1">
                                <label for="amount" class="font-bold">Donation</label>
                                <p class="italic text-gray-400">Choose an amount</p>
                            </div>
                            <div class="flex items-center gap-1">
                                <span class="text-gray-400">€</span>
                                <input id="amount" name="amount" type="number" min="1" max="10000" step="1" required x-model="amount"
                                       class="w-20 rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mb-2"/>
                    @endif

                    <p class="text-right text-sm font-bold">
                        Total donation: €<span x-text="Number(amount || 0).toFixed(2).replace('.', ',')">{{ number_format($item->price ?? 10, 2, ',', '.') }}</span>
                    </p>
                </div>

                @if (session('error'))
                    <p class="mb-3 rounded-lg bg-white p-5 font-semibold text-red-400" role="alert">{{ session('error') }}</p>
                @endif

                {{-- betaalmethode: knoppen naast elkaar zoals in het design --}}
                <fieldset class="mb-3 rounded-lg bg-white p-5">
                    <legend class="sr-only">Payment method</legend>
                    <p class="mb-4 text-lg font-semibold" aria-hidden="true">Payment method</p>

                    @if ($stripe)
                        {{-- met Stripe kies je card, iDEAL enz. op de pagina van Stripe zelf --}}
                        <label class="block cursor-pointer">
                            <input type="radio" name="payment_method" value="Stripe" class="peer sr-only" checked>
                            <span class="flex h-20 items-center justify-center gap-3 rounded-lg border-2 border-gray-200 peer-checked:border-[#635BFF] peer-checked:bg-[#635BFF]/10 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-[#0b3a53]">
                                <span class="text-3xl font-bold tracking-tight text-[#635BFF]">stripe</span>
                                <span class="text-sm text-gray-500">Card, iDEAL and more</span>
                            </span>
                        </label>
                        <p class="mt-3 text-sm italic text-gray-400">Test mode: no real money is charged. Use card 4242 4242 4242 4242, any future date and any CVC.</p>
                    @else
                        {{-- nep betaalmethodes, er wordt niks echt betaald --}}
                        {{-- 2 naast elkaar, zo zijn ze groot genoeg om op je telefoon aan te tikken --}}
                        <div class="grid grid-cols-2 gap-3">
                            @foreach ($paymentMethods as $method)
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="{{ $method }}" class="peer sr-only"
                                           @checked(old('payment_method', $paymentMethods[0]) === $method) required>
                                    <span class="flex h-20 items-center justify-center rounded-lg border-2 border-gray-200 px-2 text-center text-lg font-bold hover:border-cyan-500 peer-checked:border-[#0b3a53] peer-checked:bg-[#0b3a53] peer-checked:text-white peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-[#0b3a53]">
                                        {{ $method }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error :messages="$errors->get('payment_method')" class="mt-2"/>
                        <p class="mt-3 text-sm italic text-gray-400">Test mode: no real money is charged.</p>
                    @endif
                </fieldset>

                <button type="submit" class="w-full rounded bg-cyan-500 py-4 text-2xl font-bold uppercase text-white hover:bg-cyan-600">
                    Donate now
                </button>
            </form>

            <a href="{{ route('shop') }}" class="mt-4 block text-center text-sm font-semibold text-red-400 hover:underline">Cancel donation</a>
        </div>
    </section>
</x-app-layout>
