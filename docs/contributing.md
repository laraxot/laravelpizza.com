# Contributing to LaravelPizza

Grazie per voler contribuire! This guide is in English so that everybody can follow it; issues and pull requests are welcome in Italian or English.

LaravelPizza is a platform for Laravel meetups (events, registrations, speakers, venues), not a pizza shop. Please read the [Code of Conduct](../CODE_OF_CONDUCT.md) first and report vulnerabilities privately, as described in [SECURITY.md](../SECURITY.md).

- [Getting started](#getting-started)
- [Choose something to work on](#choose-something-to-work-on)
- [Where things live](#where-things-live)
- [Code standards](#code-standards)
- [Tests](#tests)
- [Commits and pull requests](#commits-and-pull-requests)
- [Using AI tools](#using-ai-tools)
- [Getting help](#getting-help)

## Getting started

You need PHP 8.4 (with `pdo_sqlite`, `intl`, `gd`, `zip`, `bcmath`, `redis`), Composer 2 and Node 22. No MySQL server is needed to run the site: the example environment uses SQLite.

```bash
# Fork the repository on GitHub, then:
git clone https://github.com/YOUR_USERNAME/laravelpizza.com.git
cd laravelpizza.com/laravel
composer setup                      # .env, SQLite files, dependencies, migrations, theme build
php artisan module:seed Meetup      # sample events, venues, speakers and sponsors
php artisan serve
```

Open <http://127.0.0.1:8000/en> (or `/it`, `/it/events`). To enter the admin panels, register on the site and then run:

```bash
php artisan user:super-admin you@example.com   # panels: /admin and /meetup/admin
```

Keep `APP_URL=http://laravelpizza.local` in `.env`: the domain selects the configuration (`laravel/config/local/laravelpizza`). With `http://localhost` the site pages answer 404.

## Choose something to work on

- [`good first issue`](https://github.com/laraxot/laravelpizza.com/labels/good%20first%20issue) and [`help wanted`](https://github.com/laraxot/laravelpizza.com/labels/help%20wanted) are the best places to start.
- Leave a comment on the issue so nobody works on the same thing twice.
- For something bigger, open an issue or a [discussion](https://github.com/laraxot/laravelpizza.com/discussions) before writing code.

## Where things live

| What | Where |
|---|---|
| Meetup domain: events, registrations, admin panel | `laravel/Modules/Meetup` |
| Public site: Blade, CSS, JavaScript | `laravel/Themes/Meetup` |
| Content of the public pages (JSON) | `laravel/config/local/laravelpizza/database/content/pages` |
| Shared framework (Laraxot) | `laravel/Modules/Xot` and the other modules |
| Documentation | `docs/` of the module or theme you touch; project level in [`docs/`](README.md) |

Shared modules (everything except `Meetup`) are also published as separate repositories. Send your change here: maintainers bring it upstream.

## Code standards

The binding rules are in [`CLAUDE.md`](../CLAUDE.md); they apply to people and AI agents alike. The ones you will meet first:

- Public pages use **Folio + Volt + JSON content**: no controllers and no routes in `web.php`.
- Extend the **XotBase** classes, never the Filament ones directly (`XotBaseResource`, not `Resource`).
- Business logic goes in **Actions** (`Spatie\QueueableAction`), data in **Spatie Laravel Data** objects.
- Every PHP file starts with `declare(strict_types=1);`.
- No hardcoded text in the interface: use translation keys (`pub_theme::...`, `meetup::...`).
- Localized links use `LaravelLocalization::localizeUrl('/path')`.

Before you push PHP changes, from `laravel/`:

```bash
vendor/bin/pint Modules/Meetup          # formatting
vendor/bin/phpstan analyse Modules/Meetup --memory-limit=1G   # level 10, zero errors
```

After CSS or JavaScript changes: `npm --prefix Themes/Meetup run build`.

## Tests

Tests live in the module they cover (`laravel/Modules/<Module>/tests`). They need MySQL 8 with two empty databases, because they run on the same setup as production:

```bash
docker run -d --name laravelpizza-mysql -p 3306:3306 -e MYSQL_ROOT_PASSWORD=password mysql:8.0
docker exec laravelpizza-mysql mysql -uroot -ppassword -e "CREATE DATABASE laravelpizza_test; CREATE DATABASE laravelpizza_user_test"

export DB_CONNECTION=mysql DB_HOST=127.0.0.1 DB_DATABASE=laravelpizza_test DB_DATABASE_USER=laravelpizza_user_test \
  DB_USERNAME=root DB_PASSWORD=password DB_USERNAME_USER=root DB_PASSWORD_USER=password
php artisan migrate --force
vendor/bin/pest --testsuite=Project                  # the suite that must pass in CI
vendor/bin/pest Modules/Meetup/tests/Feature/PagesTest.php   # a single file
```

If you cannot run them, open the pull request anyway: GitHub Actions runs them for you. A bug fix should come with a test that fails without it.

## Commits and pull requests

1. Create a branch from `dev`, the default branch: `fix/...`, `feature/...` or `docs/...`.
2. Write commits like `fix: short description` (`feat`, `fix`, `docs`, `style`, `refactor`, `test`, `chore`) and mention the issue (`Refs #123`).
3. Open the pull request from your fork towards `dev`, fill in the template and link the issue (`Closes #123`).
4. CI checks PHPStan level 10, Pint, the project tests, the theme build and the names of the docs (lowercase-with-hyphens).
5. A maintainer reviews it. Small, focused pull requests get merged sooner.

External contributions always go through a pull request. Maintainers work directly on `dev`.

## Using AI tools

You can use AI assistants. You are the author of the pull request: understand it, test it, and be ready to discuss it in review. If an agent wrote a substantial part of a commit, say so with a `Co-Authored-By:` trailer. We do not merge bulk-generated changes with no visible benefit.

## Getting help

Ask in [Discussions](https://github.com/laraxot/laravelpizza.com/discussions/new?category=q-a), or in the issue you are working on.
