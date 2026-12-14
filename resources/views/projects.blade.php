<x-app-layout>
    <main>

        <div class="w-full pt-6 pb-6 text-center">
            <h1 class="text-3xl font-bold mb-4">Projects</h1>
            <p class="mb-6">Discover the projects that have made a significant impact in our community. Each project showcases the dedication and creativity of our members.</p>
        </div>

        <div>
            @foreach ($projects as $project)
                <div class="mb-4 p-4 border rounded w-auto">
                    <img src="{{ Vite::asset($project['image']) }}" alt="{{ $project['name'] }}" class="h-56 w-96 aspect-3/2 object-cover rounded-sm mb-2">
                    <h2 class="text-xl font-bold">{{ $project['name'] }}</h2>
                    <p class="text-sm">{{ $project['description'] }}</p>
                    <a href="{{ route('projects.show', $project['id'])}}" class="text-blue-500 text-sm">Learn More</a>
                </div>
            @endforeach
        </div>
    </main>
</x-app-layout>
