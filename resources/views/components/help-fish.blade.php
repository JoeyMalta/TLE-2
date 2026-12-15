<details class="fixed bottom-4 right-4 z-40 print:hidden" data-help-fish data-gary-page="{{ request()->route()?->getName() }}" data-gary-auth="{{ auth()->check() ? 'yes' : 'no' }}" data-gary-image="{{ asset('images/jellyfish.png') }}">
    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-full bg-[#003755] px-3 py-1.5 font-semibold text-white shadow-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755] [&::-webkit-details-marker]:hidden">
        <img src="{{ asset('images/jellyfish.png') }}" width="36" height="36" alt="" class="size-9 object-contain">
        Gary
    </summary>

    <section aria-label="Gary help chat"
        class="absolute bottom-full right-0 mb-2 flex max-h-[min(34rem,calc(100dvh_-_5rem))] w-80 max-w-[calc(100vw_-_2rem)] flex-col overflow-y-auto rounded-2xl border border-slate-300 bg-white text-[#003755] shadow-xl">
        <header class="flex items-center gap-3 bg-[#e7f7f8] px-4 py-3">
            <img src="{{ asset('images/jellyfish.png') }}" width="40" height="40" alt="" class="size-10 object-contain">
            <div>
                <h2 class="font-bold">Gary</h2>
                <p class="text-xs">Quick answers about Donocean</p>
            </div>
            <button type="button" class="ml-auto min-h-11 rounded px-2 text-sm underline focus-visible:outline-2"
                data-help-reset hidden>Clear chat</button>
        </header>

        <div class="space-y-2 px-4 py-3">
            <p class="rounded-xl bg-slate-100 px-3 py-2 text-sm">
                Hi, I&rsquo;m Gary! Ask me where to click. Try &ldquo;Where is my receipt?&rdquo; or &ldquo;How do I feed my fish?&rdquo;
            </p>
            <div role="log" aria-label="Conversation" aria-live="polite" aria-relevant="additions text"
                class="max-h-52 space-y-2 overflow-y-auto text-sm" data-help-history>
                <div class="mr-5 rounded-xl bg-slate-100 px-3 py-2" data-help-typing hidden>
                    Gary is typing
                    <span class="ml-1 inline-flex gap-1 align-middle" aria-hidden="true">
                        <span class="size-1.5 rounded-full bg-current motion-safe:animate-bounce"></span>
                        <span class="size-1.5 rounded-full bg-current motion-safe:animate-bounce [animation-delay:120ms]"></span>
                        <span class="size-1.5 rounded-full bg-current motion-safe:animate-bounce [animation-delay:240ms]"></span>
                    </span>
                </div>
            </div>
        </div>

        <form class="border-t border-slate-200 px-4 py-3" data-help-form hidden>
            <label for="help-fish-question" class="sr-only">Your question</label>
            <div class="flex items-stretch gap-2">
                <input id="help-fish-question" name="question" type="text" maxlength="200" required
                    autocomplete="off" placeholder="Type a question…"
                    class="min-w-0 flex-1 rounded-lg border-slate-400 px-2 text-sm text-[#003755]"
                    aria-describedby="help-fish-privacy">
                <button type="submit" data-help-send class="aria-disabled:opacity-60 min-h-11 rounded-lg bg-[#003755] px-3 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]">Send</button>
            </div>
            <p id="help-fish-privacy" class="mt-1 text-xs text-slate-600">This chat stays in this tab. Don’t enter personal details.</p>
        </form>

        <nav aria-label="Quick help links" class="flex flex-wrap gap-x-3 gap-y-1 px-4 pb-3 text-xs">
            <a href="{{ route('faq') }}#account" class="underline">Login help</a>
            <a href="{{ route('faq') }}#receipts" data-help-link="receipt" class="underline">Find a receipt</a>
            <a href="{{ route('faq') }}#donating" class="underline">Donations</a>
            <a href="{{ route('faq') }}#aquarium" class="underline">Aquarium</a>
            <a href="{{ route('contact') }}" data-help-link="contact" class="underline">Contact support</a>
        </nav>
        <div hidden>
            @auth
                <a href="{{ route('dashboard') }}" data-help-link="login" data-help-label="Open my profile"></a>
            @else
                <a href="{{ route('login') }}" data-help-link="login"></a>
            @endauth
            @auth
                <a href="{{ route('dashboard') }}" data-help-link="profile"></a>
            @else
                <a href="{{ route('login') }}" data-help-link="profile" data-help-label="Open Log in"></a>
            @endauth
            <a href="{{ route('dashboard') }}" data-help-link="aquarium"></a>
            <a href="{{ route('donations.index') }}" data-help-link="history"></a>
            <a href="{{ route('shop') }}" data-help-link="donation"></a>
            <a href="{{ route('shop') }}" data-help-link="shop"></a>
            <a href="{{ route('projects') }}" data-help-link="projects"></a>
            <a href="{{ route('register') }}" data-help-link="register"></a>
            <a href="{{ route('profile.edit') }}" data-help-link="profile-settings"></a>
            <a href="{{ route('shop') }}#tank-decor" data-help-link="decor"></a>
        </div>
    </section>
</details>
