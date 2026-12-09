{{--
    Eén vraag uit de FAQ. Klik op de vraag en het antwoord klapt open.
    <details> doet dit zelf, zonder JavaScript, en werkt ook met het toetsenbord (Tab en Enter).
    Gebruik: <x-faq-item question="How do I log in?">Het antwoord, mag ook een link in.</x-faq-item>
--}}
@props(['question'])

<details class="group rounded-lg bg-white shadow-sm">
    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-lg p-4 font-semibold [&::-webkit-details-marker]:hidden focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]">
        {{ $question }}
        {{-- plusje dat een kruisje wordt als de vraag open staat --}}
        <span aria-hidden="true" class="text-2xl leading-none transition-transform group-open:rotate-45">+</span>
    </summary>
    <div class="px-4 pb-4 text-gray-700">
        {{ $slot }}
    </div>
</details>
