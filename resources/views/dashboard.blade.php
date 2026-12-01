<x-app-layout class="bg-cover bg-bottom bg-no-repeat"
              style="background-image: url('{{ asset('images/ocean-background.svg') }}')">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <section
        x-data="{ count: 1 }"
        class="relative w-full h-screen overflow-hidden"
    >
        <div class="relative flex flex-col gap-72 py-6 z-10" id="content">
            <div class="flex items-center justify-center">
                <div class="relative size-32">
                    <div
                        class="flex size-full items-center justify-center overflow-hidden rounded-full bg-white outline outline-1 outline-black">
                        <img src="" alt="Profile picture" class="size-16 object-contain">
                    </div>

                    <a href="{{ route('profile.edit') }}" aria-label="Edit profile picture"
                       class="absolute -bottom-1 -right-1 text-[#1f2937] transition-colors hover:text-[#00AEC1]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                             stroke="currentColor" class="size-8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                        </svg>
                    </a>
                </div>

            </div>
            <div class="flex items-center justify-center">
                <a href=""
                   class="h-14 w-72 rounded bg-[#01CBE1] px-6 text-base inline-flex items-center justify-center text-white transition-colors hover:bg-[#00AEC1] focus-visible:outline-3 focus-visible:outline-offset-2 focus-visible:outline-[#0f3556]">See
                    purchase history</a>
            </div>
        </div>
        <div class="absolute bottom-6 right-6">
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

        <template x-for="i in count" :key="i">
            <div
                x-data="{
                    top: Math.floor(Math.random() * 85),
                    left: Math.floor(Math.random() * 85),
                    duration: 7000,
                    maxStep: 15,
                    swim() {
                    this.duration = 7000 + Math.floor(Math.random() * 5000);
                    const step = (Math.random() * 2 - 1) * this.maxStep;
                    this.top = Math.min(85, Math.max(0, this.top + step));
                    this.left = Math.floor(Math.random() * 85);
                    }
                }"
                x-init="
                setTimeout(() => swim(), 100);
                setInterval(() => swim(), 8000 + 3000 * Math.random());"
                :style="`top: ${top}%; left: ${left}%; transition-duration: ${duration}ms; z-index: 0;`"
                class="absolute pointer-events-none"
            >
                <img class="w-20 h-20 -z-10" src="{{ asset('images/jellyfish.png') }}" alt="jellyfish">
            </div>
        </template>
    </section>
</x-app-layout>
<script>
    const btn = document.getElementById("visibility-toggle");
    const eyeOpen = document.getElementById("icon-eye");
    const eyeClosed = document.getElementById("icon-eye-off");
    const content = document.getElementById('content')

    btn.addEventListener("click", () => {
        const isHidden = eyeClosed.style.display !== "none";
        eyeOpen.style.display = isHidden ? "inline" : "none";
        eyeClosed.style.display = isHidden ? "none" : "inline";
        content.style.display = isHidden ? "" : "none";
        btn.setAttribute("aria-pressed", String(!isHidden));
    });
</script>
