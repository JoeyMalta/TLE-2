# Donocean, TLE 2 Team 10

Donocean (Donation + Ocean) is a website for a charity that cleans up oceans and rivers. You donate by buying sea animals and decorations in the shop, and your animals swim around in an aquarium on your profile page. We made this for TLE 2 Agency, our client is iO.

## Documentation

- ERD: [docs/ERD.png](docs/ERD.png), the draw.io file is [docs/ERD.drawio](docs/ERD.drawio)
- Testing (unit/feature tests and Lighthouse, in Dutch): [docs/testen.md](docs/testen.md)
- OWASP top 10 checklist (in Dutch): [docs/owasp-checklist.md](docs/owasp-checklist.md)
- FAQ, helpdesk, share buttons and the egg without luck (in Dutch): [docs/faq-delen-ei.md](docs/faq-delen-ei.md)
- Backlog: the [issues](https://github.com/JoeyMalta/TLE-2/issues) and our GitHub Projects board

## Tech stack

Laravel 13 with Breeze (Blade), MySQL, Vite and Tailwind CSS.

## Running it on your laptop

You need PHP 8.3 or higher, Composer, Node.js and MySQL.

1. Clone the repo (GitHub Desktop works fine) and open the folder in a terminal.
2. Install the packages:
   ```sh
   composer install
   npm install
   ```
3. Make your own `.env` and an app key:
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
   On Windows (cmd) you use `copy .env.example .env`.
4. Make an empty MySQL database called `tle2` and put your own MySQL username and password in `.env` (`DB_USERNAME` and `DB_PASSWORD`).
5. Make the tables and fill them with test data:
   ```sh
   php artisan migrate --seed
   ```
6. Start the app in two terminals:
   ```sh
   npm run dev
   php artisan serve
   ```
   Then go to http://localhost:8000.

Never put `.env` in Git, only `.env.example`. Send passwords to each other outside of GitHub.

## Database and test data

Everyone uses their own database on their own laptop, not the one on the server. This way nobody messes up someone else's data. Because the migrations and seeders are in Git, we all still have the same tables and test data.

After you pull `develop`, run:
```sh
php artisan migrate:fresh --seed
```
This deletes your local tables, makes them again and fills them with the same test data as everyone else. Don't run this on the server.

If your story needs a new table, add these in your feature branch:
1. the migration (`php artisan make:migration create_items_table`)
2. a factory if you need fake data (`php artisan make:factory ItemFactory`)
3. a seeder (`php artisan make:seeder ItemSeeder`), and add it to `$this->call([...])` in `database/seeders/DatabaseSeeder.php`

Check the ERD in `docs/` for the tables and columns. After seeding you can log in with the test user `test@example.com` or the admin `beheerder@example.com` (password: `password`).

## Git workflow

We use the "samenwerken in Git" steps from our teachers.

- `main` is the live version. Don't work on it directly. At the end of each sprint we test `develop` and merge it into `main`.
- `develop` is where all finished user stories come together.
- `feature/story-[ID]` is one branch per user story, made from `develop`, with the ID from the board. For example `feature/story-31`.

Steps for each user story:

1. Move the story to In progress on the board and assign yourself.
2. Pull `develop` and make `feature/story-[ID]` from it.
3. Build the story. Commit and push often.
4. When all acceptance criteria are done and you checked the Definition of Done and tested it yourself, move it to Code Review.
5. Someone else reviews your code. If there's feedback it goes in the story and back to Todo. If it's good it goes to Testing.
6. Someone else tests it in the browser with the acceptance criteria and DoD. Feedback means back to Todo, if it's good it goes to Approved.
7. Pull `develop`, merge `develop` into your feature branch and fix any conflicts there. If everything still works, merge your feature branch into `develop` and delete the feature branch (local and on GitHub). Move the story to Done.

## Deployment

The live version runs on the HR DataLab VPS (Ubuntu, Nginx, PHP 8.5, MySQL) at http://145.24.237.249. The server always runs `main`, so only stuff we tested on `develop` goes live.

### First setup (already done)

1. Put the school deployment files (`configure_webserver.sh`, `deploy.sh`, `.env.example`, `nginx.conf`) in the home folder on the server.
2. In `~/.env.example` on the server, change the database lines to MySQL (`DB_CONNECTION=mysql`, host `127.0.0.1`, port `3306`, and the database, user and password of the app's own MySQL user, not root).
3. Run `bash ~/configure_webserver.sh` with the repo link, machine name `donocean` and name `Donocean`.

The script clones the repo to `~/www/donocean`, installs the Composer and npm packages, runs the migrations, builds the frontend, copies everything to `/var/www/production` and sets up Nginx.

### Updating the live version

When `develop` is merged into `main`, log in on the server and run:
```sh
bash ~/deploy.sh
```
Fill in `donocean` as the machine name. The script pulls `main`, installs the packages, builds the frontend, copies the code to `/var/www/production` and runs the migrations on the live database. It doesn't overwrite the `.env` and `storage/` on the server.

## Team

Dave Nagesser, Shayenne Rocha, Nathan Khoun, Luuk Westra, Mariëlle Ruwaard, Joey Malta
