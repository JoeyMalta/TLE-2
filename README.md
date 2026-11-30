# Donocean – TLE 2 Team 10

Donocean (Donation + Ocean) is a supporter platform for a charity that cleans up oceans and rivers. Supporters donate by buying sea creatures and decorations in a shop, and their creatures swim in an aquarium on their profile page. Built for TLE 2 – Agency, client iO.

## Documentation

- [ERD (technical design)](docs/ERD.png) – draw.io source: [docs/ERD.drawio](docs/ERD.drawio)
- Product backlog: the [issues](https://github.com/JoeyMalta/TLE-2/issues) and the GitHub Projects board

## Tech stack

Laravel 13 with Breeze (Blade), MySQL, Vite and Tailwind CSS.

## Local setup

You need PHP 8.3 or higher, Composer, Node.js and MySQL.

1. Clone the repo (for example with GitHub Desktop) and open the folder in your terminal.
2. Install the packages:
   ```sh
   composer install
   npm install
   ```
3. Create your own `.env` and generate an app key:
   ```sh
   cp .env.example .env
   php artisan key:generate
   ```
   On Windows (cmd) use `copy .env.example .env`.
4. Create an empty MySQL database called `tle2` and fill in your own MySQL user and password in `.env` (`DB_USERNAME` and `DB_PASSWORD`).
5. Create the tables and fill them with test data:
   ```sh
   php artisan migrate --seed
   ```
6. Start the app (two terminals):
   ```sh
   npm run dev
   php artisan serve
   ```
   Then open http://localhost:8000.

`.env` never goes into Git, only `.env.example`. Share passwords outside of GitHub.

## Database and test data

Everyone works with their own database on their own laptop, not with the database on the server. That way nobody breaks someone else's data and branches don't clash. Migrations and seeders in Git make sure everyone still has the same tables and test data.

**After every pull of `develop`:**
```sh
php artisan migrate:fresh --seed
```
This empties your local tables, creates them again and fills them with the same test data as the rest of the team. Never run this on the server.

**Building a story that needs a new table?** Add these in the same feature branch:
1. the migration (`php artisan make:migration create_items_table`)
2. a factory if you need fake data (`php artisan make:factory ItemFactory`)
3. a seeder (`php artisan make:seeder ItemSeeder`), and add it to `$this->call([...])` in `database/seeders/DatabaseSeeder.php`

Use the ERD in `docs/` for the tables and columns. Test user after seeding: `test@example.com`.

## Git workflow

We follow the "samenwerken in Git" steps from our teachers.

- `main`: the version that goes live. Never work on it directly. At the end of each sprint the team tests `develop` and merges `develop` into `main`.
- `develop`: all finished user stories come together here.
- `feature/story-[ID]`: one branch per user story, created from `develop`, with the story ID from the board. For example `feature/story-31`.

For each user story:

1. Move the story on the board to **In progress** and assign yourself.
2. Pull `develop` and create `feature/story-[ID]` from it.
3. Build the story. Commit and push often, don't wait until everything is done.
4. All acceptance criteria done, Definition of Done checked and tested yourself? Move the story to **Code Review**.
5. A teammate reviews your code. Feedback goes into the story and it moves back to **Todo**. Approved? Then it moves to **Testing**.
6. A teammate tests the story in the browser against the acceptance criteria and DoD. Feedback: back to **Todo**. Approved: move to **Approved**.
7. Pull `develop`, merge `develop` into your feature branch and fix conflicts there. Does everything still work? Merge your feature branch into `develop` and delete the feature branch (locally and on GitHub). Move the story to **Done**.

## Deployment

The live version runs on the HR DataLab VPS (Ubuntu, Nginx, PHP 8.5, MySQL) at http://145.24.237.249. The server always runs `main`, so only code that the team has tested on `develop` goes live.

### First setup (already done)

1. Put the school deployment files (`configure_webserver.sh`, `deploy.sh`, `.env.example`, `nginx.conf`) in the home folder on the server.
2. Set the database lines in `~/.env.example` on the server to MySQL (`DB_CONNECTION=mysql`, host `127.0.0.1`, port `3306`, database, user and password of the app's own MySQL user, not root).
3. Run `bash ~/configure_webserver.sh` with the repo link, machine name `donocean` and name `Donocean`.

This clones the repo to `~/www/donocean`, installs Composer and npm packages, runs the migrations, builds the frontend, copies everything to `/var/www/production` and configures Nginx.

### Updating the live version

After `develop` is merged into `main`, log in on the server and run:
```sh
bash ~/deploy.sh
```
Enter `donocean` as the machine name. The script pulls `main`, installs the packages, builds the frontend, copies the code to `/var/www/production` and runs the migrations on the live MySQL database. The `.env` and `storage/` on the server are not overwritten.

## Team

Dave Nagesser, Shayenne Rocha, Nathan Khoun, Luuk Westra, Mariëlle Ruwaard, Joey Malta
