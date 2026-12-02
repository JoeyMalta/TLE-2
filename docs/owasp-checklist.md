# OWASP top 10 checklist

Volgens de opdracht moet ons product beveiligd zijn volgens de OWASP top 10. Hieronder staat per punt wat het betekent en wat we in Laravel doen. Bij Code Review loop je de punten na die bij jouw story horen.

We gebruiken de lijst van 2025 (https://owasp.org/Top10/).

## A01 Broken Access Control
Iemand komt bij gegevens of pagina's waar hij niet bij mag.
- [ ] Pagina's met eigen gegevens (profiel, donaties, tank) zitten achter de `auth` middleware.
- [ ] Je kan alleen je eigen donaties en bonnen zien. Check in de controller of het van de ingelogde gebruiker is (of gebruik een Policy).
- [ ] Beheerderspagina's checken of `role` beheerder is.
- [ ] Een geblokkeerde gebruiker (`is_blocked`) kan niet inloggen.

## A02 Security Misconfiguration
Verkeerde instellingen op de server of in Laravel.
- [ ] Op de VPS staat `APP_ENV=production` en `APP_DEBUG=false`, zodat foutmeldingen geen code laten zien.
- [ ] `.env` staat niet in Git.
- [ ] De MySQL-gebruiker van de app is niet root en heeft een sterk wachtwoord.

## A03 Software Supply Chain Failures
Lekken in packages die we gebruiken.
- [ ] Alleen packages die we echt nodig hebben.
- [ ] `composer audit` en `npm audit` geven geen problemen.
- [ ] `composer.lock` en `package-lock.json` staan in Git, zodat iedereen dezelfde versies heeft.

## A04 Cryptographic Failures
Gevoelige gegevens niet goed beschermd.
- [ ] Inlogcodes zijn willekeurig (bijv. `random_int`) en verlopen snel.
- [ ] Op de VPS gebruiken we HTTPS als dat kan.
- [ ] Geen wachtwoorden of codes in logs of in de code.

## A05 Injection
Kwaadaardige invoer die als code of query wordt uitgevoerd.
- [ ] Altijd Eloquent of de query builder gebruiken, geen losse SQL met variabelen erin.
- [ ] In Blade `{{ }}` gebruiken en geen `{!! !!}` voor invoer van gebruikers (dus ook bij berichten en het forum).
- [ ] Alle formulieren hebben validatie (`$request->validate()` of een Form Request).

## A06 Insecure Design
Fouten in hoe iets bedacht is.
- [ ] Inloggen met code heeft een limiet op pogingen (rate limiting), zodat je codes niet kan raden.
- [ ] Een inlogcode werkt maar één keer (`used_at`).
- [ ] Bij doneren als gast vragen we niet meer gegevens dan nodig.

## A07 Authentication Failures
Inloggen is niet goed beveiligd.
- [ ] De code is maar kort geldig (`expires_at`).
- [ ] Na inloggen wordt de sessie vernieuwd (Breeze doet dit al met `session()->regenerate()`).
- [ ] Uitloggen werkt echt en de sessie is daarna weg.

## A08 Software or Data Integrity Failures
Er wordt met data geknoeid zonder dat we het merken.
- [ ] Alle formulieren hebben `@csrf`.
- [ ] Bedragen en prijzen komen uit de database en niet uit een verborgen veld in het formulier.
- [ ] `$fillable` staat goed in de models, zodat je niet zelf `role` kan aanpassen via een formulier.

## A09 Security Logging and Alerting Failures
We merken niet dat er iets misgaat.
- [ ] Mislukte inlogpogingen en blokkeren van gebruikers worden gelogd (`Log::warning`).
- [ ] We weten waar de logs op de VPS staan (`storage/logs`).

## A10 Mishandling of Exceptional Conditions
Fouten worden niet goed afgevangen.
- [ ] Een fout laat een nette foutpagina zien en geen technische details.
- [ ] Als een betaling of mail mislukt, krijgt de gebruiker een duidelijke melding en klopt de status in de database (bijv. `mislukt`).
