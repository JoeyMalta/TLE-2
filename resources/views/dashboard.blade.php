<x-app-layout class="bg-cover bg-bottom bg-no-repeat"
              style="background-image: url('{{ asset('images/ocean-background.svg') }}')">
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <section
        x-data="{ count: Math.floor(Math.random() * 8) + 1 }"
        class="relative w-full h-screen overflow-hidden"
    >
        <div class="relative flex flex-col gap-72 py-6 z-10">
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

        <template x-for="i in count" :key="i">
            <div
                x-data="{
                    top: Math.floor(Math.random() * 85),
                    left: Math.floor(Math.random() * 85),
                    swim() {
                    this.top = Math.floor(Math.random() * 85);
                    this.left = Math.floor(Math.random() * 85);
                    }
                }"
                x-init="
                setTimeout(() => swim(), 100);
                setInterval(() => swim(), 4000 + 3000 * Math.random());"
                :style="`top: ${top}%; left: ${left}%; transition-duration: 5000ms; z-index: 0;`"
                class="absolute pointer-events-none"
            >
                <img class="w-20 h-20 -z-10"  src="{{ asset('images/jellyfish.png') }}" alt="jellyfish">
            </div>
        </template>
    </section>
</x-app-layout>
