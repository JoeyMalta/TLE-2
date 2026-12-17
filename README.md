# Donocean

Donocean is a supporter platform for a charity that cleans up oceans and rivers. Supporters can donate, download their receipts, see what their money does and ask the helpdesk for help, all from one account. On top of that every donation adopts a sea animal that lives in a small aquarium on the supporter's profile. That aquarium gives people a reason to come back.

The project was built by Team 10 for TLE 2 Agency (CMGT, Hogeschool Rotterdam), with Digital Agency iO as the client. This README is the handover for the next developer: what you need, how to run it, how to put it online and what to watch out for.

- Live version: http://145.24.237.249
- Backlog: [GitHub issues](https://github.com/JoeyMalta/TLE-2/issues) and the "TLE-2 Product backlog" board in GitHub Projects

## Contents

1. [What it does](#what-it-does)
2. [Tech stack and external libraries](#tech-stack-and-external-libraries)
3. [Requirements](#requirements)
4. [Running it locally](#running-it-locally)
5. [Test accounts and logging in](#test-accounts-and-logging-in)
6. [Configuration (.env)](#configuration-env)
7. [Deployment](#deployment)
8. [Database (ERD)](#database-erd)
9. [Edge cases and known issues](#edge-cases-and-known-issues)
10. [Tests](#tests)
11. [Project structure](#project-structure)
12. [Git workflow](#git-workflow)
13. [More documentation](#more-documentation)
14. [Team](#team)

## What it does

| Part | Route | Notes |
|---|---|---|
| Home | `/` | Before/after slider and progress towards the donation goal |
| Store and donating | `/shop`, `/adopt/{item}`, `/payment` | Works without an account. Payment is simulated, or Stripe in test mode (see [Payments](#payments)) |
| Receipt | `/payment-success`, `/payment-success/pdf` | Receipt on screen and as a PDF |
| Logging in | `/login`, `/register` | No passwords: you get a 6-digit code by email |
| Profile and aquarium | `/dashboard`, `/aquarium/...` | Your animals, feeding, Reef Points, egg and decorations |
| Donation history | `/purchase-history` | Your own donations, with a total for the last 12 months |
| Projects and impact | `/projects` | Where the money goes, impact shown in bottles of plastic |
| FAQ and contact | `/faq`, `/contact` | Contact form sends a mail to the helpdesk address |
| Help fish "Gary" | every page | Small help assistant in Dutch and English. It runs fully in the browser from a fixed list of answers, there is no AI service or API behind it |

User roles are `supporter`, `support` (helpdesk employee) and `beheerder` (admin). The roles, the `rol` middleware and the tables for the helpdesk case are in place (see [docs/basis-helpdesk.md](docs/basis-helpdesk.md)). Separate screens for support employees and admins are not built yet, see [Known issues](#known-issues).

## Tech stack and external libraries

Back end (installed with Composer, see `composer.json`):

| Package | Why |
|---|---|
| `laravel/framework` 13 | The framework |
| `barryvdh/laravel-dompdf` | Turns the receipt view (`resources/views/pdf/bon.blade.php`) into a PDF |
| `laravel/breeze` (dev) | Starting point for the auth views. The password pages were removed, login works with a code |
| `phpunit/phpunit`, `mockery/mockery`, `fakerphp/faker` (dev) | Tests and test data |
| `laravel/pint` (dev) | Code style |

Front end (installed with npm, see `package.json`):

| Package | Why |
|---|---|
| `vite` 8 + `laravel-vite-plugin` | Builds the CSS and JavaScript into `public/build` |
| `tailwindcss` 3 + `@tailwindcss/forms` | Styling |
| `alpinejs` | Small interactions, such as the hamburger menu |

Other:

- **MySQL 8** as the database. The automated tests use SQLite in memory instead.
- **Stripe** is optional. There is no Stripe package: the app calls the Stripe Checkout API directly with Laravel's HTTP client, and only when a key is set.
- No other external services are needed. Mail can stay on the `log` driver for local work.

## Requirements

- PHP 8.3 or higher with these extensions: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `mbstring`, `openssl`, `pdo_mysql`, `session`, `tokenizer`, `xml` (and `pdo_sqlite` to run the tests)
- Composer 2
- Node.js 20.19+ or 22.12+ (Vite 8 does not run on older versions) and npm
- MySQL 8 (MariaDB should work too, but we did not test it)
- Git

You do not need Laravel Herd. Herd, Laragon, XAMPP or a plain PHP install all work, as long as the versions above are met. With Herd the site runs on `http://tle-2.test` after `herd link tle-2`. Without Herd you use `php artisan serve`.

## Running it locally

1. Clone the repository and go into the folder:
   ```sh
   git clone https://github.com/JoeyMalta/TLE-2.git
   cd TLE-2
   ```
2. Install the packages:
   ```sh
   composer install
   npm install
   ```
3. Create your `.env` and an app key:
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
   On Windows (cmd) use `copy .env.example .env`.
4. Create an empty MySQL database called `tle2` and fill in `DB_USERNAME` and `DB_PASSWORD` in `.env`.
5. Create the tables and the test data:
   ```sh
   php artisan migrate --seed
   ```
6. Start Vite and the app, each in its own terminal:
   ```sh
   npm run dev
   php artisan serve
   ```
   Open http://localhost:8000 (or `http://tle-2.test` with Herd, then you can skip `php artisan serve`).

After pulling new code, run `php artisan migrate:fresh --seed` to rebuild your local database with the same test data as everyone else. **Never run this on the server**, it deletes all data.

## Test accounts and logging in

There are no passwords. You fill in your email address, get a 6-digit code and type it in. As long as `MAIL_MAILER=log`, no real mail is sent: the code is shown on the screen (marked "Demo") and also written to `storage/logs/laravel.log`.

The seeders create these accounts:

| Email | Role | Use it for |
|---|---|---|
| `test@example.com` | supporter | Account with an aquarium, almost enough to open the egg |
| `sanne@example.com` | supporter | Monthly donation of €10 since January 2025, no address yet. Good for the year receipt and pausing |
| `support@example.com` | support | Helpdesk employee |
| `beheerder@example.com` | beheerder (admin) | Admin account |

These are fake accounts with fake data. Do not use real personal data in the seeders.

## Configuration (.env)

Most values are standard Laravel. These are the ones that matter for this project:

| Key | Default | What it does |
|---|---|---|
| `DB_*` | `mysql`, `tle2`, `root` | Database connection |
| `MAIL_MAILER` | `log` | `log` writes mails to the log and shows the login code on screen. Set a real mailer (for example `smtp`) before real users log in |
| `HELPDESK_EMAIL` | `support@example.com` | Where the contact form is sent |
| `STRIPE_KEY`, `STRIPE_SECRET` | empty | Empty means simulated payment. Fill in Stripe **test** keys to use Stripe Checkout |
| `AQUARIUM_DEMO_FEED` | `false` | Unlimited fish food for demos. Only works when `APP_ENV=local`. Keep it off in production |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | `database` | Stored in MySQL, so no Redis is needed. The tables come with the migrations |

Never commit `.env`. Share passwords and keys outside of GitHub.

## Deployment

### On any Linux server

This is the general route for a fresh Ubuntu server with Nginx, PHP-FPM and MySQL.

1. Install PHP 8.3+ (with the extensions listed under [Requirements](#requirements)), Composer, Node.js 22, MySQL 8 and Nginx.
2. Create a database and a separate MySQL user for the app (not root).
3. Get the code onto the server and install it:
   ```sh
   git clone https://github.com/JoeyMalta/TLE-2.git /var/www/donocean
   cd /var/www/donocean
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   cp .env.example .env
   php artisan key:generate
   ```
4. Edit `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` set to the real address, the database values, and a real mailer (see [the login warning](#edge-cases)).
5. Create the tables. Only add `--seed` if you want the test accounts and demo data:
   ```sh
   php artisan migrate --force
   ```
6. Give the web server write access and cache the config:
   ```sh
   sudo chown -R www-data:www-data storage bootstrap/cache
   sudo chmod -R 775 storage bootstrap/cache
   php artisan optimize
   ```
7. Point Nginx at the `public` folder. A minimal server block:
   ```nginx
   server {
       listen 80;
       server_name your-domain.example;
       root /var/www/donocean/public;
       index index.php;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           include snippets/fastcgi-php.conf;
           fastcgi_pass unix:/run/php/php8.3-fpm.sock;
       }
   }
   ```
   Change the PHP version in the socket path to the one you installed. Add HTTPS with Let's Encrypt (`certbot --nginx`) once there is a domain name.

To update later: `git pull`, `composer install --no-dev --optimize-autoloader`, `npm ci && npm run build`, `php artisan migrate --force`, `php artisan optimize`.

### Our setup (HR DataLab VPS)

The live version runs on the school VPS (Ubuntu, Nginx, PHP 8.5, MySQL 8.4) at http://145.24.237.249. The server runs the `main` branch. It was set up with the school scripts `configure_webserver.sh` and `deploy.sh`, which live in the home folder on the server and not in this repository.

- The scripts clone the repository to `~/www/donocean` and copy it to `/var/www/production`, which is what Nginx serves.
- To update: merge `develop` into `main`, log in on the server and run `bash ~/deploy.sh` with machine name `donocean`. It asks for the sudo password.
- After that, run the migrations and clear the cache:
  ```sh
  cd /var/www/production
  sudo -u www-data php artisan migrate --force
  sudo -u www-data php artisan optimize:clear
  ```
- If `deploy.sh` says "No Git changes" while the site still shows the old version, the copy to `/var/www/production` was skipped. Copy it yourself:
  ```sh
  sudo rsync -a --delete --exclude 'storage/' --exclude 'bootstrap/cache' --exclude '.env' --exclude 'public/storage/' ~/www/donocean/ /var/www/production/
  sudo rm -rf /var/www/production/.git
  sudo chown -R www-data:www-data /var/www/production
  sudo chmod -R 775 /var/www/production/storage /var/www/production/bootstrap/cache
  ```
  Then run the two commands above again.

The admin login and server passwords are in the client documentation, not in this repository.

## Database (ERD)

The core tables and how they connect:

```mermaid
erDiagram
    users ||--o{ donations : makes
    users ||--o{ recurring_donations : has
    users ||--o{ aquarium_items : owns
    projects ||--o{ donations : receives
    items ||--o{ donations : "bought with"
    items ||--o{ aquarium_items : "is a"
    recurring_donations ||--o{ donations : creates

    users {
        int id PK
        string name
        string email
        enum role
        int coins
    }
    projects {
        int id PK
        string name
        decimal goal_amount
    }
    donations {
        int id PK
        int user_id FK
        int project_id FK
        int item_id FK
        int recurring_donation_id FK
        decimal amount
        string status
    }
    recurring_donations {
        int id PK
        int user_id FK
        decimal amount
        string frequency
        string status
    }
    items {
        int id PK
        string name
        decimal price
    }
    aquarium_items {
        int id PK
        int user_id FK
        int item_id FK
        string pet_name
    }
```

Other tables:

| Table | What it holds |
|---|---|
| `login_codes` | Login codes with their expiry time and whether they were used |
| `cancellations` | Reason and satisfaction score when someone stops a monthly donation |
| `settings` | On/off switches for the admin, for example whether supporters can cancel themselves |
| `action_logs` | Who did what, and whether a support employee did it for the supporter |
| `aquarium_decorations`, `aquarium_rewards` | Decorations and drops in the aquarium game |
| `articles`, `messages`, `wishlist_items` | Tables for planned features, not used in screens yet |
| `sessions`, `cache`, `jobs` and related | Laravel's own tables |

`donations.user_id` can be empty: guests can donate without an account.

## Edge cases and known issues

### Edge cases

- **Login codes.** A code is valid for 10 minutes and works once. After 5 wrong codes the account has to wait 10 minutes. Requesting codes is limited to 5 per minute.
- **Login code on screen.** With `MAIL_MAILER=log` the code is shown on the screen. That is handy for a demo, but it means anyone can log in to any account, including the admin. Switch to a real mailer before real users use the site.
- **Guest donations.** A guest donation is saved with the email address. When someone later logs in with that address, those donations are linked to their account.
- **Receipts.** The receipt page and the PDF only show the donation that is stored in your own session, and only when it is paid. Typing another URL does not show someone else's receipt.
- **Payments.** Without `STRIPE_SECRET` every payment succeeds straight away (simulated, as the brief asked: no real payments). With a Stripe test key the donation stays `open` until the app has checked with Stripe that it was paid. Clicking back on the Stripe page sends you back to the payment page. Stripe test card: `4242 4242 4242 4242`, any future date, any CVC.
- **Aquarium.** The server decides the rewards, not the browser. Litter appears at most once every 90 seconds and 10 times a day per account. All aquarium routes are rate limited. The rules are in [docs/aquarium-economy.md](docs/aquarium-economy.md).
- **Images through Vite.** Images in `resources/images` only work after `npm run build` because `resources/js/app.js` imports them with `import.meta.glob('../images/**', { eager: true })`. Do not remove that line.

### Known issues

- There are no separate screens yet for support employees (look up a supporter, act on their behalf) or for the admin (switches, overview). The data and roles for this are ready.
- Managing a monthly donation (change amount, pause, cancel with exit survey) is prepared in the database but not built in the interface. The donation history shows a total for the last 12 months, but there is no receipt per calendar year yet.
- The live server runs on plain HTTP. Add HTTPS once there is a domain name.
- The donation goal of €1,000,000 on the home page is hard coded in `routes/web.php`.
- `docs/ERD.png` and `docs/ERD.drawio` are an older version. The diagram in this README is the current one.

## Tests

```sh
php artisan test                 # PHP unit and feature tests (SQLite in memory, your MySQL data is safe)
node --test tests/js/*.test.js   # tests for the help fish (Node 20+)
```

What is covered: logging in with a code, donating as a guest and with an account, receipts, the aquarium and its economy, the helpdesk basics (roles, switches, action log), FAQ, sharing, project pages and the help fish. How we test with Lighthouse and the OWASP top 10 is described in [docs/testen.md](docs/testen.md) and [docs/owasp-checklist.md](docs/owasp-checklist.md).

## Project structure

```
app/Http/Controllers/        Controllers (Auth/LoginCodeController for logging in)
app/Http/Middleware/Rol.php  Role check, use as ->middleware('rol:beheerder')
app/Models/                  Eloquent models
database/migrations/         Tables
database/seeders/            Test data and test accounts
resources/views/             Blade views (pdf/bon.blade.php is the receipt)
resources/js/                Alpine, the aquarium and the help fish
routes/web.php, auth.php     All routes
tests/                       PHP tests (Feature, Unit) and JavaScript tests (js)
docs/                        Extra documentation, partly in Dutch
```

## Git workflow

- `main` is the live version. Nobody works on it directly.
- `develop` collects all finished user stories. At the end of a sprint it is tested and merged into `main`.
- Each user story gets its own branch from `develop`, for example `feature/story-31`.

Per story: move it to In progress on the board, build it on the feature branch, let a teammate review the code and test it against the acceptance criteria and the Definition of Done (issue #1), merge `develop` into your branch to fix conflicts, then merge into `develop` and move the story to Done.

## More documentation

Some of these files are in Dutch.

- [docs/basis-helpdesk.md](docs/basis-helpdesk.md): roles, switches and the action log for the helpdesk case
- [docs/aquarium-economy.md](docs/aquarium-economy.md): the rules of the aquarium game
- [docs/faq-delen-ei.md](docs/faq-delen-ei.md): FAQ, share buttons and the egg
- [docs/testen.md](docs/testen.md): how we test
- [docs/owasp-checklist.md](docs/owasp-checklist.md): OWASP top 10 checklist

## Team

Dave Nagesser, Joey Malta, Luuk Westra, Mariëlle Ruwaard, Nathan Khoun and Shayenne Rocha.
