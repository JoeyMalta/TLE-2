{{-- Contact met de helpdesk (#33). De vraag gaat per mail naar de helpdesk, die antwoordt per mail. --}}
<x-app-layout>
    <x-slot name="title">Ask our helpdesk</x-slot>

    <section class="px-4 py-10">
        <div class="mx-auto max-w-xl">
            <h1 class="text-3xl font-bold">Ask our helpdesk</h1>
            <p class="mt-2 text-lg">
                Maybe your answer is already in the
                <a href="{{ route('faq') }}" class="font-semibold underline hover:text-[#0E7490]">FAQ</a>.
                Not there? Send us your question and we'll answer by email, usually within 2 working days.
            </p>

            @if (session('sent'))
                <div role="status" class="mt-6 rounded-lg border-2 border-[#003755] bg-white p-5">
                    <p class="text-xl font-semibold">Thanks, your question is on its way!</p>
                    <p class="mt-1">We'll reply to <span class="font-semibold">{{ session('sent') }}</span>.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('contact') }}" class="mt-6 space-y-4 rounded-lg bg-white p-5">
                @csrf

                <div>
                    <label for="topic" class="mb-1 block font-semibold">What is your question about?</label>
                    <select id="topic" name="topic" required
                            class="w-full rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">
                        @foreach ($topics as $topic)
                            <option value="{{ $topic }}" @selected(old('topic') === $topic)>{{ $topic }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('topic')" class="mt-1"/>
                </div>

                {{-- ingelogd: naam en e-mail staan er al in --}}
                <div>
                    <label for="name" class="mb-1 block font-semibold">Name</label>
                    <input id="name" name="name" type="text" required maxlength="255" autocomplete="name"
                           value="{{ old('name', auth()->user()?->name) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">
                    <x-input-error :messages="$errors->get('name')" class="mt-1"/>
                </div>

                <div>
                    <label for="email" class="mb-1 block font-semibold">Email</label>
                    <input id="email" name="email" type="email" required maxlength="255" autocomplete="email"
                           value="{{ old('email', auth()->user()?->email) }}"
                           class="w-full rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">
                    <x-input-error :messages="$errors->get('email')" class="mt-1"/>
                </div>

                <div>
                    <label for="question" class="mb-1 block font-semibold">Your question</label>
                    <textarea id="question" name="question" rows="5" required maxlength="2000"
                              class="w-full rounded-lg border-gray-300 focus:border-cyan-500 focus:ring-cyan-500">{{ old('question') }}</textarea>
                    <x-input-error :messages="$errors->get('question')" class="mt-1"/>
                </div>

                <button type="submit"
                        class="w-full rounded-sm bg-[#003755] py-3 text-lg font-bold uppercase text-white hover:bg-[#00243a] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]">
                    Send question
                </button>
            </form>

            <p class="mt-6 text-center">
                Prefer your own email app? Mail us at
                <a href="mailto:{{ config('mail.helpdesk') }}" class="font-semibold underline hover:text-[#0E7490]">{{ config('mail.helpdesk') }}</a>.
            </p>
        </div>
    </section>
</x-app-layout>
