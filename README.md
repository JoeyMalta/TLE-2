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
6. Vul de database met testdata:
   ```sh
   php artisan db:seed
   ```
7. Start de app (twee terminals):
   ```sh
   npm run dev
   php artisan serve
   ```
   Open daarna http://localhost:8000.

`.env` komt nooit in Git, alleen `.env.example`. Wachtwoorden deel je dus buiten GitHub.

## Database en testdata

Iedereen werkt met een eigen database op zijn eigen laptop, niet met de database van de server. Zo maak je elkaars data niet kapot en botsen branches niet. Dat iedereen toch dezelfde data heeft, regelen we met migraties en seeders in Git.

**Na elke pull van `develop`:**
```sh
php artisan migrate:fresh --seed
```
Dit gooit je lokale tabellen leeg, maakt ze opnieuw aan en vult ze met dezelfde testdata als de rest van het team. Draai dit nooit op de server.

**Bouw je een story met een nieuwe tabel?** Maak dan in dezelfde feature branch:
1. de migratie (`php artisan make:migration create_items_table`)
2. een factory als je nep-data nodig hebt (`php artisan make:factory ItemFactory`)
3. een seeder (`php artisan make:seeder ItemSeeder`) en zet die in `database/seeders/DatabaseSeeder.php` bij `$this->call([...])`

Gebruik voor de tabellen en kolommen de ERD in `docs/`. Testgebruiker na het seeden: `test@example.com`.

## Werken met branches

We volgen het stappenplan "samenwerken in Git" van de docenten.

- `main`: de versie die live mag. Hier werk je nooit direct op. Aan het eind van de sprint testen we `develop` met het hele team en mergen we `develop` in `main`.
- `develop`: hier komen alle afgeronde user stories samen.
- `feature/story-[ID]`: per user story een eigen branch vanaf `develop`, met het ID van de story op het bord. Bijvoorbeeld `feature/story-31`.

Per user story:

1. Sleep de story op het bord naar **In progress** en zet hem op je naam.
2. Pull `develop` en maak daaruit `feature/story-[ID]`.
3. Bouw de story. Commit en push tussendoor, wacht niet tot alles af is.
4. Alle acceptatiecriteria gedaan, Definition of Done gecheckt en zelf getest? Sleep de story naar **Code Review**.
5. Een teamlid checkt je code. Verbeterpunten gaan in de story en die gaat terug naar **Todo**. Akkoord? Dan naar **Testing**.
6. Een teamlid test de story in de browser tegen de acceptatiecriteria en DoD. Verbeterpunten: terug naar **Todo**. Akkoord: naar **Approved**.
7. Pull `develop`, merge `develop` in je feature branch en los conflicten daar op. Werkt alles nog? Merge dan je feature branch in `develop` en verwijder de feature branch (lokaal en op GitHub). Sleep de story naar **Done**.

## Team

Dave Nagesser, Shayenne Rocha, Nathan Khoun, Luuk Westra, Mariëlle Ruwaard, Joey Malta
