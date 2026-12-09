# Basis helpdesk-casus (sprint 3)

Deze branch zet alleen de basis klaar. Er zijn nog geen nieuwe schermen. Daarop bouwt iedereen zijn eigen story.

Na het pullen: `php artisan migrate:fresh --seed`

## Testaccounts (inloggen met code)

| E-mail | Rol | Waarvoor |
|---|---|---|
| sanne@example.com | supporter | Vaste donatie €10 per maand sinds januari 2025, nog geen adres. Demo: jaarbon 2025 en pauzeren |
| support@example.com | support | Support-medewerker: supporters opzoeken en helpen |
| beheerder@example.com | beheerder | Schakelaars en overzicht |
| test@example.com | supporter | Bestaand testaccount met aquarium |

## Wat er nieuw is

**Rollen.** `users.role` is nu `supporter`, `support` of `beheerder`. In het model: `isSupport()`, `isBeheerder()`, `isMedewerker()` (support of beheerder).

**Routes afschermen.** Gebruik de middleware `rol`:

```php
Route::middleware(['auth', 'rol:support,beheerder'])->group(...); // support-pagina's
Route::middleware(['auth', 'rol:beheerder'])->group(...);         // beheer-pagina's
```

Een andere rol krijgt een 403.

**Adres.** `users.street`, `postal_code`, `city` (leeg tot het nodig is). `$user->heeftAdres()` checkt of alles is ingevuld. Gebruik dit bij de jaarbon: geen adres, dan eerst het adres vragen.

**Vaste donatie.** `recurring_donations` heeft nu ook `payment_method`, `pay_day` (1-28), `paused_until` (datum) en `created_at`.

**Opzeggen.** Tabel `cancellations`: `user_id`, `recurring_donation_id`, `reason`, `satisfaction` (1-5, mag leeg). Model `Cancellation`.

**Schakelaars.** Tabel `settings`. Lezen met `Setting::aan('opzeggen')`, zetten met `Setting::zet('opzeggen', false)`. Standaard: `opzeggen` aan, `aquarium_spel` uit. Nieuwe schakelaar nodig? Zet hem in `Setting::STANDAARD`.

**Wie deed wat.** Tabel `action_logs`. Schrijf na elke actie `ActionLog::schrijf($supporter, 'pauze');`. Het systeem ziet zelf of de supporter het deed of een support-medewerker namens hem (`$log->namens()`). De beheerder kan zo tellen hoeveel er zelf geregeld wordt.

## Tests

`tests/Feature/HelpdeskBasisTest.php` test de rollen, schakelaars, het log en de seeder.

## Nog doen

- ERD bijwerken met de nieuwe tabellen en kolommen.
