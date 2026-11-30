# Testen

We testen op drie manieren: automatische tests in Laravel, Lighthouse in de browser en de OWASP-checklist ([owasp-checklist.md](owasp-checklist.md)).

## Tests in Laravel

Draaien:

```sh
php artisan test
```

De tests gebruiken een eigen database in het geheugen (SQLite, staat in `phpunit.xml`). Je echte MySQL-database wordt dus niet geleegd.

Er zijn twee soorten tests:

- **Unit tests** (`tests/Unit`): testen één klein stukje logica, zonder database. Voorbeeld: `LoginCodeTest` checkt of een inlogcode verloopt en maar één keer werkt.
- **Feature tests** (`tests/Feature`): testen een hele actie, met database of een pagina. Voorbeeld: `DatabaseTest` checkt of een gast kan doneren zonder account en of een gekocht diertje in de tank komt. De tests in `tests/Feature/Auth` komen van Breeze.

Zelf een test maken:

```sh
php artisan make:test DonatieTest          # feature test
php artisan make:test DonatieTest --unit   # unit test
```

Afspraken:

- Bij een user story schrijf je minstens één test voor de belangrijkste acceptatiecriteria.
- Draai `php artisan test` voordat je je story naar Code Review sleept. Alles moet groen zijn.
- Noem je test naar wat er moet gebeuren, bijvoorbeeld `test_gast_kan_doneren_zonder_account`.

## Lighthouse

Lighthouse zit in Chrome en checkt een pagina op snelheid, toegankelijkheid, best practices en SEO. Voor ons is vooral **Accessibility** belangrijk, omdat we aan WCAG A moeten voldoen.

1. Open de pagina in Chrome, bijvoorbeeld http://tle-2.test of later het IP van de VPS.
2. Open een incognitovenster. Extensies kunnen de score anders verpesten.
3. Rechtermuisknop > Inspecteren (of F12) en ga naar het tabblad **Lighthouse**.
4. Kies **Mobile**, want we bouwen mobile-first. Vink alle categorieën aan.
5. Klik op **Analyze page load**.
6. Kijk bij Accessibility welke punten rood of oranje zijn. Klik erop, dan zie je welk element het probleem is.

Wat we doen:

- Elke pagina die je maakt, check je met Lighthouse voordat hij naar Code Review gaat.
- Doel: Accessibility minimaal 90. Alles wat onder WCAG A valt (alt-teksten, labels bij formuliervelden, contrast, knoppen met een naam) lossen we altijd op.
- Aan het eind van de sprint draaien we Lighthouse op de belangrijkste pagina's van de VPS en zetten we de scores in het sprintverslag. Dan zie je of het beter of slechter wordt.

Let op: Lighthouse vindt niet alles. Test ook zelf met alleen je toetsenbord (Tab en Enter) of je overal bij kan.
