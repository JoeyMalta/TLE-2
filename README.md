# TLE 2 – Team 10

Supporterplatform voor een goed doel dat oceanen en rivieren schoonmaakt (TLE 2 Agency, opdrachtgever iO).

## Documentatie

- [ERD (technisch ontwerp)](docs/ERD.png) – bron in draw.io: [docs/ERD.drawio](docs/ERD.drawio)
- Product backlog: zie de [issues](https://github.com/JoeyMalta/TLE-2/issues) en het GitHub Projects-bord

## Lokaal opstarten

Het project is gemaakt met Laravel 13 en Breeze (Blade). Je hebt nodig: PHP 8.3 of hoger, Composer, Node.js en MySQL.

1. Clone de repo (bijvoorbeeld met GitHub Desktop) en open de map in je terminal.
2. Installeer de packages:
   ```sh
   composer install
   npm install
   ```
3. Maak je eigen `.env` aan en genereer een app key:
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
   Op Windows (cmd) gebruik je `copy .env.example .env`.
4. Maak in MySQL een lege database aan met de naam `tle2` en vul in `.env` je eigen MySQL-gebruiker en wachtwoord in (`DB_USERNAME` en `DB_PASSWORD`).
5. Maak de tabellen aan:
   ```sh
   php artisan migrate
   ```
6. Start de app (twee terminals):
   ```sh
   npm run dev
   php artisan serve
   ```
   Open daarna http://localhost:8000.

`.env` komt nooit in Git, alleen `.env.example`. Wachtwoorden deel je dus buiten GitHub.

## Werken met branches

- `main`: de stabiele versie, hier push je niet direct op.
- Per user story maak je een branch, bijvoorbeeld `feature/31-donatieformulier` (issuenummer + korte naam).
- Klaar? Open een pull request en laat iemand anders uit het team hem checken en mergen.

## Team

Dave Nagesser, Shayenne Rocha, Nathan Khoun, Luuk Westra, Mariëlle Ruwaard, Joey Malta
