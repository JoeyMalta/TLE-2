{{-- Een kaartje op de doneerpagina: plaatje, naam en bedrag. Het hele kaartje is een link. --}}
@props(['href', 'image', 'name', 'price'])

<a href="{{ $href }}"
   {{ $attributes->class('flex flex-col bg-white rounded-md p-4 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition') }}>
    <div class="h-28 flex items-center justify-center">
        <img src="{{ $image }}" alt="" class="max-h-24 max-w-full object-contain">
    </div>
    <h2 class="mt-3 text-xl font-bold text-black">{{ $name }}</h2>
    <p class="text-black">{{ $price }}</p>
</a>
