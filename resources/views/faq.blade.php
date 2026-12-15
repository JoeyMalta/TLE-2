{{--
    Veelgestelde vragen (#32) met onderaan de helpdesk (#33).
    Nieuwe vraag erbij? Kopieer een <x-faq-item> en pas de vraag en het antwoord aan.
--}}
<x-app-layout>
    <x-slot name="title">Help &amp; FAQ</x-slot>

    @php
        // links in de antwoorden
        $link = 'font-semibold text-[#003755] underline hover:text-[#0E7490]';
    @endphp

    <section class="px-4 py-10">
        <div class="mx-auto max-w-2xl">
            <h1 class="text-3xl font-bold">Help &amp; FAQ</h1>
            <p class="mt-2 text-lg">Quick answers to the questions we get the most. Can't find yours? Our helpdesk is happy to help.</p>

            {{-- snel naar een onderwerp --}}
            <nav aria-label="FAQ topics" class="mt-6 flex flex-wrap gap-2">
                @foreach (['donating' => 'Donating', 'receipts' => 'Receipts', 'account' => 'Account & login', 'aquarium' => 'Aquarium & egg', 'helpdesk' => 'Helpdesk'] as $id => $onderwerp)
                    <a href="#{{ $id }}"
                       class="rounded-full border-2 border-[#003755] bg-white px-4 py-2 font-semibold hover:bg-[#E1EEF5] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]">
                        {{ $onderwerp }}
                    </a>
                @endforeach
            </nav>

            <h2 id="donating" class="mt-10 scroll-mt-6 text-2xl font-semibold">Donating</h2>
            <div class="mt-4 space-y-3">
                <x-faq-item question="How does donating work?">
                    Pick a sea animal in the <a href="{{ route('shop') }}" class="{{ $link }}">store</a> and adopt it, or choose your own amount.
                    Your donation goes to cleaning up oceans and rivers. The animal is our thank-you: it swims in your own aquarium.
                </x-faq-item>
                <x-faq-item question="Do I need an account to donate?">
                    No. You can donate as a guest with just your name and email, we need those for your receipt.
                    Do you make an account later with the same email? Then your donation and your animal move to your account after you log in.
                </x-faq-item>
                <x-faq-item question="Can I donate without adopting an animal?">
                    Yes. In the <a href="{{ route('shop') }}" class="{{ $link }}">store</a>, choose Donate and pick your own amount.
                </x-faq-item>
                <x-faq-item question="How can I pay?">
                    With iDEAL, PayPal, Apple Pay or a credit card. Right now Donocean runs in test mode, so no real money is charged.
                </x-faq-item>
                <x-faq-item question="Where does my money go?">
                    To a non-profit that cleans up plastic from oceans and rivers: cleanups, research and the technology that catches plastic before it reaches the sea. On the <a href="{{ route('home') }}" class="{{ $link }}">homepage</a> you can see how much we've cleaned up together.
                </x-faq-item>
            </div>

            <h2 id="receipts" class="mt-10 scroll-mt-6 text-2xl font-semibold">Receipts</h2>
            <div class="mt-4 space-y-3">
                <x-faq-item question="Where can I find my receipt?">
                    Right after your donation you can download your receipt as a PDF on the thank-you page.
                    Have an account? Then you can find all your donations on your profile under
                    <a href="{{ route('donations.index') }}" class="{{ $link }}">See my donations</a>.
                </x-faq-item>
            </div>

            <h2 id="account" class="mt-10 scroll-mt-6 text-2xl font-semibold">Account &amp; login</h2>
            <div class="mt-4 space-y-3">
                <x-faq-item question="How do I create an account?">
                    On <a href="{{ route('register') }}" class="{{ $link }}">Create account</a>, fill in your name and email and choose Create account.
                    On Check your email, use the six-digit code within 10 minutes and select Log in. No password is needed.
                </x-faq-item>
                <x-faq-item question="How do I log in?">
                    No password needed. Fill in your email on the <a href="{{ route('login') }}" class="{{ $link }}">login page</a> and we send you a code of 6 digits.
                    The code works for 10 minutes and only once.
                </x-faq-item>
                <x-faq-item question="I didn't get a code. What now?">
                    Check your spam folder and make sure your email is spelled right. On the code screen you can tap "No code? Send a new one".
                </x-faq-item>
                <x-faq-item question="How do I change my name or email?">
                    Go to your <a href="{{ route('dashboard') }}" class="{{ $link }}">profile</a> and choose Edit profile (the pencil) in the aquarium menu at the bottom left.
                </x-faq-item>
                <x-faq-item question="How do I delete my account?">
                    Go to <a href="{{ route('profile.edit') }}" class="{{ $link }}">Edit profile</a> and tap Delete account at the bottom.
                    Your account and your aquarium are deleted right away.
                </x-faq-item>
            </div>

            <h2 id="aquarium" class="mt-10 scroll-mt-6 text-2xl font-semibold">Aquarium &amp; egg</h2>
            <div class="mt-4 space-y-3">
                <x-faq-item question="What happens to my animal?">
                    It swims in the aquarium on your profile. Tap it to see its name, species and details.
                    Your animal is digital: your money goes to the cleanup, not to a real animal.
                </x-faq-item>
                <x-faq-item question="How do I feed my animals?">
                    Visit your aquarium every day to collect {{ \App\Models\User::DAILY_FOOD }} pieces of food for free.
                    Tap the water to drop some, and the closest animal swims over to eat it. Tap any shell, sea glass or pearl before it sinks. They are worth 1, 10 and 50 Reef Points, saved to your account. Now and then litter drifts by, like a plastic bottle. Tap it to clean it up for 5 Reef Points.
                </x-faq-item>
                <x-faq-item question="What can I do with Reef Points?">
                    Spend Reef Points on <a href="{{ route('shop') }}#tank-decor" class="{{ $link }}">decorations in the store</a>, or save them for the next helper egg. Choose each decoration's spot in your aquarium.
                </x-faq-item>
                <x-faq-item question="How does the egg work? Is it a game of luck?">
                    Click the egg in your aquarium to buy five pieces for 100 Reef Points each. The next price is shown under the egg. Your helper stays a mystery until it hatches. No donation is needed.
                </x-faq-item>
            </div>

            {{-- helpdesk: staat de vraag er niet tussen, dan mail je ons --}}
            <section id="helpdesk" aria-labelledby="helpdesk-title" class="mt-12 scroll-mt-6 rounded-lg bg-[#003755] p-6 text-white">
                <h2 id="helpdesk-title" class="text-2xl font-semibold">Still need help?</h2>
                <p class="mt-2">
                    Ask our helpdesk. We answer by email, usually within 2 working days.
                </p>
                <a href="{{ route('contact') }}"
                   class="mt-4 inline-block rounded-sm bg-[#01CBE1] px-6 py-3 font-bold uppercase text-[#003755] hover:bg-[#00AEC1] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    Ask your question
                </a>
                <p class="mt-4 text-[#E1EEF5]">
                    Prefer your own email app? Mail us at
                    <a href="mailto:{{ config('mail.helpdesk') }}" class="font-semibold text-white underline">{{ config('mail.helpdesk') }}</a>.
                </p>
            </section>
        </div>
    </section>
</x-app-layout>
