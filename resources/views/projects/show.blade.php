<x-app-layout>
    <main>
        <div>

            <div class="mb-4 p-4 border rounded w-auto">
                <img src="{{ Vite::asset($selected['image']) }}" alt="{{ $selected['name'] }}" class="h-56 w-96 aspect-3/2 object-cover rounded-sm mb-2">
                <h2 class="text-xl font-bold">{{ $selected['name'] }}</h2>
                <p class="text-sm">{{ $selected['description'] }}</p>
                <a href="
            {{ route('projects') }}
            " class="text-blue-500 text-sm">Back to Overview</a>
            </div>
        </div>
    </main>
</x-app-layout>
