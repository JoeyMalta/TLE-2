<section id="tank-workshop" class="mx-auto max-w-5xl scroll-mt-6 space-y-4 px-4 pb-24 pt-3 text-[#003755]"
         x-data="{ balance: {{ (int) $user->coins }}, helpers: @js($helpers), nextHelper: @js($nextHelper) }" x-on:aquarium-helpers.window="helpers = $event.detail.helpers; nextHelper = $event.detail.next_helper" x-on:aquarium-balance.window="balance = $event.detail">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-sm font-bold uppercase tracking-wide text-[#336078]">Play with your tank</p>
            <h2 class="text-3xl font-bold">Aquarium workshop</h2>
        </div>
        <span class="rounded-full bg-[#003755] px-4 py-2 font-bold text-white"><span x-text="balance.toLocaleString('en')">{{ number_format($user->coins) }}</span> coins</span>
    </div>

    <ol class="grid gap-2 text-sm sm:grid-cols-3">
        <li class="rounded-xl bg-[#e7f7f8] p-3"><strong>1. Feed your fish.</strong> Collect your daily food and tap the water.</li>
        <li class="rounded-xl bg-[#e7f7f8] p-3"><strong>2. Catch the drops.</strong> Tap each drop before it sinks. Your Reef Points are saved to your account.</li>
        <li class="rounded-xl bg-[#e7f7f8] p-3"><strong>3. Choose an upgrade.</strong> Keep saving for a helper or spend Reef Points on decor.</li>
    </ol>

    <details class="rounded-xl border border-[#aadce2] bg-white p-3">
        <summary class="cursor-pointer font-semibold">How fish grow and what they drop</summary>
        <div class="mt-2 grid gap-2 text-sm sm:grid-cols-3">
            <p><strong>Guppy</strong> · Drops a shell (1 Reef Point) after each meal.</p>
            <p><strong>Adult</strong> · From 5 meals. Drops sea glass (10 Reef Points), less often.</p>
            <p><strong>Elder</strong> · From 15 meals. Drops a pearl (50 Reef Points), least often.</p>
        </div>
        @if ($species->isNotEmpty())
            <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach ($species as $item)
                    @php($images = \App\Models\AquariumItem::artworkFor($item->image))
                    <li class="rounded-md border border-[#aadce2] bg-[#e7f7f8] p-3">
                        <h3 class="text-sm font-bold">{{ $item->name }}</h3>
                        <div class="mt-2 grid grid-cols-3 gap-1 text-center text-xs">
                            @foreach ($images as $phase => $image)
                                <figure class="rounded bg-white px-1 py-2">
                                    <img src="{{ asset($image) }}" alt="" class="mx-auto h-12 w-full object-contain" loading="lazy">
                                    <figcaption class="mt-1 font-semibold">{{ ucfirst($phase) }}</figcaption>
                                </figure>
                            @endforeach
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </details>

    @if (session('helper_hatched') && ($hatched = config('aquarium.helpers.'.session('helper_hatched'))))
        <p class="rounded-xl bg-[#e7f7f8] p-3 font-semibold" role="status">{{ $hatched['name'] }} hatched and joined your tank.</p>
    @endif
    @if ($errors->any())
        <p class="rounded-xl border border-red-300 bg-white p-3 text-red-800" role="alert">{{ $errors->first() }}</p>
    @endif

    <div class="grid items-start gap-4 md:grid-cols-2">
        <article id="aquarium-helpers" class="scroll-mt-6 rounded-md border border-[#aadce2] bg-white p-4">
            <h3 class="text-xl font-bold">Helper egg</h3>
            <p class="mt-1 text-sm">Click the egg in your tank to buy five pieces for 100 Reef Points each. The helper stays hidden until it hatches. The price and progress are always visible; no money or random draw is involved.</p>
            <ul class="mt-3 space-y-2">
                @foreach (config('aquarium.helpers') as $key => $helper)
                    <li class="flex items-center gap-3 rounded-md bg-[#e7f7f8] p-2">
                        @if (in_array($key, $helpers, true))
                            <img src="{{ asset($helper['image']) }}" alt="" class="size-12 shrink-0 object-contain">
                            <div>
                                <p class="font-bold">{{ $helper['name'] }} <span class="text-xs">· In your tank</span></p>
                                <p class="text-sm">{{ $helper['description'] }}</p>
                            </div>
                        @else
                            <span class="grid size-12 shrink-0 place-items-center rounded-full bg-white text-xl font-bold" aria-hidden="true">?</span>
                            <div>
                                <p class="font-bold">Mystery helper {{ $loop->iteration }}</p>
                                <p class="text-sm">{{ $nextHelper === $key ? 'Hatch the current egg in your aquarium to find out.' : 'Unlock the previous helper first.' }}</p>
                            </div>
                        @endif
                    </li>
                @endforeach
            </ul>
        </article>

        <article id="aquarium-decorations" class="scroll-mt-6 rounded-md border border-[#aadce2] bg-white p-4">
            <h3 class="text-xl font-bold">My decorations</h3>
            <p class="mt-1 text-sm">Pick left, middle or right. If a spot is occupied, the old item goes back into storage.</p>
            @forelse ($decorations as $owned)
                @if ($decor = config('aquarium.decorations.'.$owned->decoration))
                    <form method="POST" action="{{ route('aquarium.decorations.place', $owned->decoration) }}"
                          class="mt-3 flex flex-wrap items-end gap-2 rounded-xl bg-[#e7f7f8] p-2">
                        @csrf
                        <div class="flex w-full items-center gap-2 sm:w-auto">
                            <img src="{{ asset($decor['image']) }}" alt="" class="size-10 object-contain">
                            <span class="font-semibold">{{ $decor['name'] }}</span>
                        </div>
                        <label class="sr-only" for="aquarium-slot-{{ $owned->id }}">Spot for {{ $decor['name'] }}</label>
                        <select id="aquarium-slot-{{ $owned->id }}" name="slot" class="min-h-11 flex-1 rounded-md border-slate-400 text-sm">
                            <option value="" @selected($owned->slot === null)>Stored</option>
                            <option value="1" @selected($owned->slot === 1)>Left</option>
                            <option value="2" @selected($owned->slot === 2)>Middle</option>
                            <option value="3" @selected($owned->slot === 3)>Right</option>
                        </select>
                        <button type="submit" class="min-h-11 rounded-lg bg-[#003755] px-3 text-sm font-bold text-white">Save spot</button>
                    </form>
                @endif
            @empty
                <p class="mt-3 text-sm">No decorations yet.</p>
            @endforelse
            <a class="mt-3 inline-flex min-h-11 items-center font-semibold underline" href="{{ route('shop') }}#tank-decor">Browse decorations in the Store</a>
        </article>
    </div>
</section>
