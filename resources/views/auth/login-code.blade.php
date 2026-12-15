<x-app-layout>
    <x-slot name="title">Fill in your code</x-slot>

    <x-auth-card title="Check your email">
        <p class="text-gray-600 mb-5">
            We sent a code to <span class="font-semibold text-[#003755]">{{ $email }}</span>.
            The code works for 10 minutes.
        </p>

        {{-- Alleen zolang we geen echte mail versturen (MAIL_MAILER=log) --}}
        @if (session('demo_code'))
            <div class="mb-5 p-3 rounded-sm bg-[#E1EEF5] text-sm">
                <span class="font-semibold">Demo:</span> we don't send real emails yet.
                Your code is <span class="font-mono text-base font-bold tracking-widest">{{ session('demo_code') }}</span>
            </div>
        @endif

        <x-auth-session-status :status="session('status')" class="mb-4"/>

        <form method="POST" action="{{ route('login.code') }}" class="space-y-4">
            @csrf

            <div>
                <label for="code" class="block font-semibold mb-1">Code</label>
                <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6"
                       autocomplete="one-time-code" required autofocus placeholder="000000"
                       class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1] font-mono text-2xl text-center tracking-[0.5em]">
                <x-input-error :messages="$errors->get('code')" class="mt-2"/>
            </div>

            {{-- Gary wijst de knop aan en staat eronder, zodat hij de code en het invulveld niet bedekt. --}}
            <button type="submit" data-gary-target="code"
                    class="w-full py-3 bg-[#01CBE1] hover:bg-[#00AEC1] text-white text-lg font-bold uppercase rounded-sm">
                Log in
            </button>
        </form>

        <form method="POST" action="{{ route('login.code.resend') }}" class="mt-4 text-center">
            @csrf
            <button type="submit" data-gary-target="resend" class="text-sm underline hover:text-[#01CBE1]">No code? Send a new one</button>
        </form>
    </x-auth-card>

    <p class="text-center pb-10">
        <a href="{{ route('login') }}" class="underline hover:text-[#01CBE1]">Use another email</a>
    </p>
</x-app-layout>
