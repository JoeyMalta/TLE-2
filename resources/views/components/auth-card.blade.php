{{-- Wit kaartje in het midden voor inloggen/registreren, in de stijl van de hi-fi's --}}
@props(['title'])

<div class="px-4 py-10 flex justify-center">
    <div class="w-full max-w-md">
        <div class="flex flex-col items-center mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-16 text-[#003755]" aria-hidden="true">
                <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd"/>
            </svg>
            <h1 class="mt-3 text-3xl font-semibold text-[#003755]">{{ $title }}</h1>
        </div>

        <div class="bg-white rounded-md shadow-sm p-6">
            {{ $slot }}
        </div>
    </div>
</div>
