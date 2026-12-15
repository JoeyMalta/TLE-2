<x-app-layout>
    <x-slot name="title">Create account</x-slot>

    <x-auth-card title="Create account">
        <p class="text-gray-600 mb-5">
            With an account you can collect your sea animals in your own aquarium.
        </p>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block font-semibold mb-1">Name</label>
                <input id="name" name="name" data-gary-target="register-name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name"
                       class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                <x-input-error :messages="$errors->get('name')" class="mt-2"/>
            </div>

            <div>
                <label for="email" class="block font-semibold mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', request('email')) }}" required autocomplete="email"
                       class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                <x-input-error :messages="$errors->get('email')" class="mt-2"/>
            </div>

            <button type="submit"
                    class="w-full py-3 bg-[#01CBE1] hover:bg-[#00AEC1] text-white text-lg font-bold uppercase rounded-sm">
                Create account
            </button>
        </form>
    </x-auth-card>

    <p class="text-center pb-10">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold underline hover:text-[#01CBE1]">Log in</a>
    </p>
</x-app-layout>
