{{--
    Deelknoppen voor Instagram en X (#68). Er is geen koppeling met Instagram of X nodig:
    - X: een gewone link naar x.com/intent/tweet, met de tekst er al in. Je past hem aan en post hem zelf.
    - Instagram heeft zo'n link niet. Daarom tekenen we in de browser een plaatje voor je story (canvas).
      Op je telefoon opent het deelmenu van je telefoon (Web Share API) en kies je Instagram.
      Op een computer (of als de site geen https heeft) download je het plaatje en kopiëren we de tekst.
    We delen geen bedrag, alleen wat je hebt gedaan: het gaat om de boodschap (feedback opdrachtgever).

    Gebruik:
    <x-share-buttons text="I just adopted a Jellyfish..." title="I'm helping to clean the ocean"
                     image="images/jellyfish.png" subtitle="Gary the Jellyfish"/>
    Met compact (op je profiel) zie je alleen de icoontjes, de namen staan er voor schermlezers wel bij.
--}}
@props(['text', 'title', 'image' => 'images/coin.png', 'subtitle' => null, 'compact' => false])

@php
    // we delen de homepage van Donocean
    $link = route('home');
    $xLink = 'https://x.com/intent/tweet?text=' . rawurlencode($text) . '&url=' . rawurlencode($link);
    $focus = 'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#003755]';
    $knop = $compact
        ? 'inline-flex size-11 items-center justify-center rounded-full text-[#003755] hover:bg-[#E1EEF5] ' . $focus
        : 'inline-flex items-center gap-2 rounded-sm border-2 border-[#003755] bg-white px-4 py-2 font-semibold text-[#003755] hover:bg-[#E1EEF5] ' . $focus;
    $naam = $compact ? 'sr-only' : '';
@endphp

<div x-data="deelKnoppen(@js(['text' => $text, 'link' => $link, 'title' => $title, 'subtitle' => $subtitle, 'image' => asset($image)]))"
    {{ $attributes->merge(['class' => 'print:hidden flex flex-col items-center']) }}>
    <div class="{{ $compact ? 'flex items-center gap-1 rounded-full bg-white/90 py-1 pl-4 pr-1 text-[#003755]' : 'flex flex-wrap justify-center gap-3' }}">
        @if ($compact)
            <span class="mr-1 font-semibold">Share</span>
        @endif

        <button type="button" x-on:click="instagram()" class="{{ $knop }}" title="Share on Instagram">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="3" width="18" height="18" rx="5"/>
                <circle cx="12" cy="12" r="4"/>
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
            </svg>
            <span class="{{ $naam }}">Instagram</span>
        </button>

        <a href="{{ $xLink }}" target="_blank" rel="noopener" class="{{ $knop }}" title="Post on X">
            <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
            <span class="{{ $naam }}">Post on X</span>
            <span class="sr-only">(opens in a new tab)</span>
        </a>

        <button type="button" x-on:click="kopieer(link, 'Link copied!')" class="{{ $knop }}" title="Copy link">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/>
            </svg>
            <span class="{{ $naam }}">Copy link</span>
        </button>
    </div>

    {{-- melding na het delen, wordt ook voorgelezen (staat er altijd, zodat schermlezers hem oppikken) --}}
    <p x-text="melding" role="status" class="mt-2 max-w-sm rounded-md text-center text-sm font-semibold text-[#003755]"
       :class="melding && 'bg-white/90 px-3 py-1'"></p>

    {{-- na het downloaden: zo ziet je plaatje eruit --}}
    <div x-cloak x-show="voorbeeld" class="mt-2 flex items-center gap-3 rounded-md bg-white/90 p-2">
        <img :src="voorbeeld" alt="Your image for Instagram" class="{{ $compact ? 'w-12' : 'w-20' }} rounded shadow">
        <a href="https://www.instagram.com/" target="_blank" rel="noopener"
           class="font-semibold text-[#003755] underline hover:text-[#0E7490]">
            Open Instagram <span class="sr-only">(opens in a new tab)</span>
        </a>
    </div>
</div>

@once
    <script>
        // Deelknoppen, zie de uitleg bovenaan resources/views/components/share-buttons.blade.php
        function deelKnoppen(info) {
            return {
                text: info.text,
                link: info.link,
                title: info.title,
                subtitle: info.subtitle,
                image: info.image,
                plaatje: null,
                melding: '',
                voorbeeld: null,

                // het plaatje alvast maken, dan kan het deelmenu meteen open als je klikt
                init() {
                    this.maakPlaatje().then(blob => this.plaatje = blob).catch(() => {});
                },

                async instagram() {
                    const blob = this.plaatje ?? await this.maakPlaatje();
                    const bestand = new File([blob], 'donocean.png', { type: 'image/png' });
                    const telefoon = window.matchMedia('(pointer: coarse)').matches;

                    // telefoon: het deelmenu van je telefoon, daar staat Instagram tussen
                    if (telefoon && navigator.canShare && navigator.canShare({ files: [bestand] })) {
                        try {
                            await navigator.share({ files: [bestand], text: this.text + ' ' + this.link });
                            this.melding = 'Thanks for sharing!';
                            return;
                        } catch (fout) {
                            // op annuleren gedrukt: niks aan de hand
                            if (fout.name === 'AbortError') return;
                        }
                    }

                    // computer: plaatje downloaden en de tekst kopiëren
                    this.download(blob);
                    this.voorbeeld = URL.createObjectURL(blob);
                    await this.kopieer(this.text + ' ' + this.link, 'Image saved and text copied. Put the image in your Instagram story or post and paste the text.');
                },

                download(blob) {
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = 'donocean.png';
                    link.click();
                },

                // Tekst kopiëren. navigator.clipboard werkt alleen met https (of localhost), anders de oude manier.
                async kopieer(tekst, melding) {
                    try {
                        await navigator.clipboard.writeText(tekst);
                    } catch {
                        const veld = document.createElement('textarea');
                        veld.value = tekst;
                        document.body.appendChild(veld);
                        veld.select();
                        document.execCommand('copy');
                        veld.remove();
                    }
                    this.melding = melding;
                },

                // Het plaatje voor je story: 1080 x 1920 pixels, zoals een Instagram story.
                async maakPlaatje() {
                    const canvas = document.createElement('canvas');
                    canvas.width = 1080;
                    canvas.height = 1920;
                    const ctx = canvas.getContext('2d');

                    // zee: van blauwgroen naar donkerblauw, witte tekst blijft overal goed leesbaar
                    const zee = ctx.createLinearGradient(0, 0, 0, 1920);
                    zee.addColorStop(0, '#0E7490');
                    zee.addColorStop(1, '#003755');
                    ctx.fillStyle = zee;
                    ctx.fillRect(0, 0, 1080, 1920);

                    // wachten op het lettertype van de site, anders tekent hij een standaard letter
                    await document.fonts.ready;
                    ctx.textAlign = 'center';

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 64px Figtree, sans-serif';
                    ctx.fillText('Donocean', 540, 200);

                    // de titel, over meerdere regels als hij te lang is
                    ctx.font = 'bold 88px Figtree, sans-serif';
                    this.regels(ctx, this.title, 920).forEach((regel, i) => ctx.fillText(regel, 540, 400 + i * 104));

                    // het diertje in een licht rondje
                    ctx.fillStyle = '#E1EEF5';
                    ctx.beginPath();
                    ctx.arc(540, 1000, 300, 0, Math.PI * 2);
                    ctx.fill();

                    const dier = await this.laadPlaatje(this.image);
                    const schaal = Math.min(420 / dier.width, 420 / dier.height);
                    const breedte = dier.width * schaal;
                    const hoogte = dier.height * schaal;
                    ctx.drawImage(dier, 540 - breedte / 2, 1000 - hoogte / 2, breedte, hoogte);

                    if (this.subtitle) {
                        ctx.fillStyle = '#ffffff';
                        ctx.font = '600 64px Figtree, sans-serif';
                        this.regels(ctx, this.subtitle, 920).forEach((regel, i) => ctx.fillText(regel, 540, 1420 + i * 76));
                    }

                    // onderaan: oproep en het adres van de site
                    ctx.fillStyle = '#01CBE1';
                    ctx.font = 'bold 56px Figtree, sans-serif';
                    ctx.fillText('Join me and help clean the ocean', 540, 1660);
                    ctx.fillStyle = '#ffffff';
                    ctx.font = '48px Figtree, sans-serif';
                    ctx.fillText(this.link.replace(/^https?:\/\//, '').replace(/\/$/, ''), 540, 1740);

                    return new Promise(klaar => canvas.toBlob(klaar, 'image/png'));
                },

                laadPlaatje(src) {
                    return new Promise((klaar, mislukt) => {
                        const img = new Image();
                        img.onload = () => klaar(img);
                        img.onerror = mislukt;
                        img.src = src;
                    });
                },

                // tekst opknippen in regels die binnen de breedte passen
                regels(ctx, tekst, breedte) {
                    const regels = [];
                    let regel = '';
                    for (const woord of tekst.split(' ')) {
                        const langer = regel ? regel + ' ' + woord : woord;
                        if (regel && ctx.measureText(langer).width > breedte) {
                            regels.push(regel);
                            regel = woord;
                        } else {
                            regel = langer;
                        }
                    }
                    regels.push(regel);
                    return regels;
                },
            };
        }
    </script>
@endonce
