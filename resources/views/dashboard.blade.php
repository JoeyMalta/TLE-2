<x-app-layout class="min-h-screen bg-cover bg-bottom bg-no-repeat"
              style="background-image: url('{{ asset('images/ocean-background.svg') }}')">
    <x-slot name="title">Profile</x-slot>

    <section class="relative w-full h-[calc(100vh-75px)] overflow-hidden">
        {{-- pointer-events-none: zo kan je door de lege ruimte heen op de diertjes klikken --}}
        <div class="relative flex flex-col items-center gap-6 py-6 z-10 pointer-events-none [&>*]:pointer-events-auto" id="content">
            <div class="relative size-32">
                <div class="flex size-full items-center justify-center overflow-hidden rounded-full bg-white outline outline-1 outline-black">
                    {{-- profielplaatje: je eerste diertje, of een icoontje als je er nog geen hebt --}}
                    @if ($animals->isNotEmpty())
                        <img src="{{ asset($animals->first()->item->image) }}" alt="Profile picture" class="size-20 object-contain">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-24 text-[#003755]" aria-hidden="true">
                            <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </div>

                <a href="{{ route('profile.edit') }}" aria-label="Edit profile"
                   class="absolute -bottom-1 -right-1 text-[#1f2937] transition-colors hover:text-[#00AEC1]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                         stroke="currentColor" class="size-8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                    </svg>
                </a>
            </div>

            <h1 class="text-2xl font-semibold text-white drop-shadow">{{ $user->name }}</h1>

            @if ($animals->isEmpty())
                <p class="mx-6 px-4 py-3 bg-white/90 rounded-md text-center">
                    Your aquarium is still empty.
                    <a href="{{ route('shop') }}" class="font-semibold underline">Adopt your first animal</a>
                </p>
            @endif

            <a href="{{ route('donations.index') }}"
               class="mt-40 h-14 w-72 rounded-sm bg-[#01CBE1] px-6 text-base inline-flex items-center justify-center text-white transition-colors hover:bg-[#00AEC1] focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-[#0f3556]">
                See purchase history
            </a>
        </div>

        <div class="absolute bottom-6 right-6 z-20">
            <button id="visibility-toggle" type="button" aria-pressed="false" aria-label="Verberg of toon inhoud">

                <svg id="icon-eye" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="opacity: 0.5;">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>

                <svg id="icon-eye-off" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="white"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"
                     style="display: none; opacity: 0.5;">
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                    <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                </svg>
            </button>
        </div>

        <x-aquarium :animals="$animals"/>
    </section>
</x-app-layout>
<script>
    const btn = document.getElementById("visibility-toggle");
    const eyeOpen = document.getElementById("icon-eye");
    const eyeClosed = document.getElementById("icon-eye-off");
    const content = document.getElementById('content')

    btn.addEventListener("click", () => {
        const isHidden = eyeClosed.style.display !== "none";
        eyeOpen.style.display = isHidden ? "block" : "none";
        eyeClosed.style.display = isHidden ? "none" : "block";
        content.style.display = isHidden ? "" : "none";
        btn.setAttribute("aria-pressed", String(!isHidden));
    });
</script>
