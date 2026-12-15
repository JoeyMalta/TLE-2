<x-app-layout>
    <x-slot name="title">Log in</x-slot>

    <x-auth-card title="Log in">
        <p class="text-gray-600 mb-5">
            Fill in your email. We send you a code of 6 numbers, no password needed.
        </p>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block font-semibold mb-1">Email</label>
                <input id="email" name="email" data-gary-target="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                       class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                <x-input-error :messages="$errors->get('email')" class="mt-2"/>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-[#01CBE1] hover:bg-[#00AEC1] text-white text-lg font-bold uppercase rounded-sm">
                Send me a code
            </button>
        </form>
    </x-auth-card>

    <p class="text-center pb-10">
        No account yet?
        <a href="{{ route('register') }}" data-gary-target="register" class="font-semibold underline hover:text-[#01CBE1]">Create one</a>
    </p>
</x-app-layout>
