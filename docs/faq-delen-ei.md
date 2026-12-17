# FAQ, delen en het ei zonder gokken (sprint 3)

Na het pullen: `php artisan migrate` (drie nieuwe kolommen in `users`). Voor een schone demo: `php artisan migrate:fresh --seed`.

## Wat er nieuw is

**FAQ (#32).** `/faq` (route `faq`) heeft de veelgestelde vragen per onderwerp: doneren, bonnen, account en aquarium. Werkt ook zonder in te loggen. Een vraag maak je met het component `<x-faq-item question="...">`. Dat is een `<details>`, dus het werkt met het toetsenbord en zonder JavaScript. In het menu en de footer staat de link "Help & FAQ".

**Helpdesk (#33).** `/contact` (route `contact`) is een formulier met onderwerp, naam, e-mail en vraag. `ContactController` checkt de invoer en mailt de vraag (`HelpdeskQuestionMail`) naar de helpdesk. De Reply-To is de supporter, dus de medewerker antwoordt gewoon op de mail. Is de supporter ingelogd, dan komt er ook `ActionLog::schrijf($user, 'vraag')` in het log.

- Het adres van de helpdesk staat in `.env`: `HELPDESK_EMAIL` (standaard `support@example.com`).
- Lokaal en op de VPS staat `MAIL_MAILER=log`. De mail komt dan in `storage/logs/laravel.log`.

**Delen op Instagram en X (#68).** Het component `<x-share-buttons>` staat op de bedankpagina na een donatie en klein onder je naam in je aquarium. Er is geen API of sleutel nodig.

- X: een gewone link naar `x.com/intent/tweet` met de tekst en de link naar de site.
- Instagram heeft geen deel-link voor websites. Daarom maakt de knop in de browser een plaatje in story-formaat (1080x1920). Op een telefoon opent het deelmenu en kies je Instagram. Op een laptop wordt het plaatje gedownload en de tekst gekopieerd.
- Op http (zoals nu op de VPS) mag de browser het deelmenu niet openen. Dan wordt het plaatje gedownload en de tekst gekopieerd. Op https of `localhost` werkt het deelmenu wel.
- In de tekst staat geen bedrag (feedback van de opdrachtgever: minder focus op geld).

**Het ei zonder gokken.** Er zit geen kans meer in het ei en je hoeft er niet voor te doneren.

- Elke dag haal je in je aquarium voer op: `User::DAILY_FOOD` (5) brokjes, één keer per dag (`users.food_claimed_on`).
- Voer geven kost 1 brokje (`users.food`). Per brokje kan je 1 munt opvangen (`users.coins_waiting`). Zonder voer krijg je dus geen munten, ook niet als je de route vaker aanroept.
- Bij `User::EGG_COINS` (25) munten is het ei vol. Openen is gratis.
- Op het ei zie je vooraf welk dier erin zit. `User::dierInHetEi()` geeft het eerste speciale dier (`is_limited`, laagste tier) dat je nog niet hebt. Heb je ze allemaal, dan het eerste speciale dier.
- Routes (allemaal POST met throttle): `aquarium.daily-food`, `aquarium.feed`, `aquarium.coin` en `aquarium.hatch`. De logica staat in `AquariumController`.
- Elke throttle heeft een eigen naam, bijvoorbeeld `throttle:10,1,hatch`. Zonder naam delen alle routes één teller per gebruiker. Dan gaf het ei na 5 keer voeren en 5 munten al een 429 (Too Many Requests).

**Contrast.** Geen witte tekst meer op cyaan. Op cyaan gebruiken we `#003755`, cyaan tekst op wit is `#0E7490`. Aangepast: het uitklapmenu en "See my donations" in het aquarium.

## Demo (op mobiel formaat)

1. `php artisan migrate:fresh --seed`, dan `npm run dev` en `php artisan serve` (zie de README).
2. Log in met `test@example.com`. De code staat in `storage/logs/laravel.log`.
3. In je aquarium: "Collect today's food (+5)".
4. Tik 3 keer in het water. De vissen eten het voer en er komen munten. Vang ze. Het ei is vol (25/25).
5. "Open egg": de Golden Fishy komt eruit, dat stond al op het ei.
6. Deel je aquarium met de knoppen onder je naam. Of doneer en deel op de bedankpagina.
7. "Help & FAQ" in het menu, dan "Ask your question". De mail staat in de log.

## Tests

- `tests/Feature/AquariumTest.php`: dagelijks voer, voeren, munten en het ei.
- `tests/Feature/FaqTest.php`: de FAQ, het contactformulier en de mail naar de helpdesk.
- `tests/Feature/ShareTest.php`: de deelknoppen op de bedankpagina en in het aquarium.

## Nog doen

- De oude ei-code opruimen als Luuk klaar is met `DonationController` (dat bestand heb ik niet aangeraakt): `eiIsVol()`, `broedEiUit()`, de `egg`-parameter, het ei-blok in `payment.blade.php`, het `hatched`-blok in `payment-success.blade.php` en de 3 oude tests onderaan `AquariumTest`. Die code wordt niet meer gebruikt, maar met `/payment?egg=1` kan je er nog bij.
- ERD bijwerken: `users.food`, `users.food_claimed_on` en `users.coins_waiting`.
- Een vraag over het jaaroverzicht in de FAQ zetten als dat af is.
- `HELPDESK_EMAIL` in de `.env` op de VPS zetten.
- `/payment` en de routes in `routes/auth.php` hebben nog een throttle zonder naam en delen dus één teller. Geef ze ook een eigen naam, net als hierboven.
- #78 (een openbare link naar je aquarium) is nog niet gedaan. De deelknop in het aquarium linkt naar de homepage.
