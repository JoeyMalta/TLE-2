<x-app-layout class="min-h-screen bg-cover bg-bottom bg-no-repeat"
              style="background-image: url('{{ asset('images/ocean-background.svg') }}')">
    <x-slot name="title">Edit profile</x-slot>

    <section class="relative w-full min-h-[calc(100vh-75px)] overflow-hidden">
        <div class="relative z-10 max-w-md mx-auto px-6 py-6 pointer-events-none [&>*]:pointer-events-auto">

            {{-- profielplaatje --}}
            <div class="mx-auto flex size-32 items-center justify-center overflow-hidden rounded-full bg-white outline outline-1 outline-black">
                @if ($animals->isNotEmpty())
                    <img src="{{ asset($animals->first()->item->image) }}" alt="Profile picture" class="size-20 object-contain">
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-24 text-[#003755]" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" clip-rule="evenodd"/>
                    </svg>
                @endif
            </div>

            <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('patch')

                <div>
                    <label for="name" class="block font-semibold mb-1">Name:</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name"
                           class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                    <x-input-error :messages="$errors->get('name')" class="mt-2"/>
                </div>

                <div>
                    <label for="email" class="block font-semibold mb-1">Email:</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                           class="w-full rounded-sm border-[#E1EEF5] border-2 focus:border-[#01CBE1] focus:ring-[#01CBE1]">
                    <x-input-error :messages="$errors->get('email')" class="mt-2"/>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="py-3 px-12 bg-[#003755] hover:bg-[#00243a] text-white font-semibold rounded-sm">
                        Save
                    </button>

                    @if (session('status') === 'profile-updated')
                        <p class="px-2 py-1 bg-white/90 rounded-sm text-sm">Saved!</p>
                    @endif
                </div>
            </form>

            <a href="{{ route('donations.index') }}"
               class="mt-8 block py-3 text-center bg-[#01CBE1] hover:bg-[#00AEC1] text-white font-semibold rounded-sm">
                See purchase history
            </a>

            {{-- account verwijderen, met een pop-up van de browser als bevestiging --}}
            <form method="post" action="{{ route('profile.destroy') }}" class="mt-8 text-center"
                  onsubmit="return confirm('Are you sure? Your account and your aquarium will be deleted.');">
                @csrf
                @method('delete')
                <button type="submit" class="px-2 py-1 bg-white/80 rounded-sm text-sm text-red-700 underline">Delete account</button>
            </form>
        </div>

        <x-aquarium :animals="$animals"/>
    </section>
</x-app-layout>
