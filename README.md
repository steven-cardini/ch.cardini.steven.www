# Steven Cardini – personal website

PHP website (German and English) with photo gallery and contact form. Rules for contributors and AI agents: `AGENTS.md`. Open tasks: `docs/roadmap.md`.

## Local setup

Needs PHP 8.5, Composer and Node.js.

```sh
composer install
npm ci && npm run vendor
cp config/config.private.example.php config/config.private.php   # fill in the real values
```

Run locally with the test data:

```sh
DATA_DIR=tests/fixtures/data php -S localhost:8000 -t public tests/router.php
```

Then open http://localhost:8000.

## Unlisted sub-site

`public/architecture/` (Architekten-Kompass): static German pages at `/architecture/`, not linked from the main site. Its `.htaccess` sends `X-Robots-Tag: noindex` to keep it out of search engines; it is deliberately not in `robots.txt`, which would reveal the path. Fonts come from `/vendor/fonts/` (npm), not from Google Fonts.

## Tests

```sh
vendor/bin/phpunit
```

GitHub Actions runs the same on every push.

## Deployment

On every push to `master` that passes the tests, GitHub Actions pushes the code with its installed dependencies to branch `deploy`. The hosting pulls this branch, its document root is `public/`. Rollback: re-run the workflow of an older commit.

Not in the repository, kept on the server: `config/config.private.php`, `data/`, `public/albums/`, `public/doc/`. First setup of the server: `docs/migration.md`.
