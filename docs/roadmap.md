# Roadmap

Goal: align the project with `AGENTS.md`. Each phase must be proven by tests before the next one starts.

## 1. Local setup (owner)

- [x] Install PHP (production version, see `docs/private/`) and Composer.
- [x] Copy from the server into the repo: `resources/php/config.private.php`, `resources/json/lang/`.
- [x] Run `composer install` in `resources/php/`.

## 2. Test setup

- [x] PHPUnit as Composer dev dependency.
- [x] HTTP smoke tests against the PHP built-in server (routes, status codes); `tests/router.php` emulates `.htaccess` until phase 3.
- [x] Lint all PHP files with `php -l`.
- [x] GitHub Actions running lint and tests on every push.
- [x] Run against current code to record the baseline: all routes pass; PHP warnings are listed in phase 4.
- [x] Update outdated dependencies (e.g. `google/recaptcha`) if required by the PHP version: `google/recaptcha` 1.1.2 → 1.5.2 (deprecations on PHP 8.5).

## 3. Restructure (rule 3)

Target layout:

```
public/      index.php, .htaccess, favicon, CSS/JS/images, front-end libraries, album photos
src/         PHP classes
templates/   page templates
config/      config.php (tracked), config.private.php (gitignored)
lang/        translations
data/        album data, logs (gitignored)
tests/
docs/
```

- [ ] `public/index.php` as single front controller with a fixed route whitelist (`/`, `/de`, `/en`, `/admin/...`, `/api/contact`).
- [ ] Serve album data for the gallery via a route instead of generated JSON files.
- [ ] Track translation files in `lang/`; move personal details (if any) to `config.private.php`.
- [ ] Manage front-end libraries with npm (`package.json`, `package-lock.json`); installed libraries stay untracked. Start with the versions currently on the server (`resources/vendor/`), then update them.
- [ ] GitHub Actions deploy: on push to `master`, if lint and tests pass, install dependencies (`composer install --no-dev`, `npm ci`) and push the result to branch `deploy`.
- [ ] Document the server migration (moving existing album photos, data and logs).
- [ ] On deployment (owner): set the hosting document root to `public/`, let the hosting pull branch `deploy` instead of `master`, verify that a deploy keeps untracked files (`config.private.php`).

## 4. Security and guardrails

- [ ] Sessions with secure cookie flags (`HttpOnly`, `Secure`, `SameSite=Strict`).
- [ ] Admin login: single user, password hash in `config.private.php`, session ID regenerated on login, all admin routes protected.
- [ ] CSRF token on all POST forms, including login and contact form (rule 5).
- [ ] Escape all dynamic output, including `I18n::t()`; markup lives in templates only (rule 2).
- [ ] Sanitize uploaded file names.
- [ ] Remove open redirect in `index.php`.
- [ ] `declare(strict_types=1);` in every PHP file (rule 1).
- [ ] Move personal data and domains out of code into config (rule 4): sender address and domain in `resources/api/contact.php`, reCAPTCHA site key in `pages/public/public-index.php`.
- [ ] Remove `pgp.*` translation keys from `resources/json/lang/`.
- [x] Add a tracked `config.private.example.php` listing all keys with placeholder values.
- [ ] Fix the PHP warnings of the baseline: missing `Accept-Language` header (`I18n`), missing `resources/json/photo/` folder, non-public `PhotoAlbumCatalog::__wakeup()`. Then let the smoke tests fail on any PHP warning or deprecation.

## 5. Language and UI

- [ ] Move hard-coded JS messages into translation files (rule 6).
- [ ] Decide whether the admin area needs German texts (rule 6).
- [ ] Check all pages on phone and desktop widths (rule 7).

## 6. Documentation

- [ ] Update `AGENTS.md` (paths, config files, admin login, how to run tests).
- [ ] Add a short `README.md` (local setup, tests, deployment steps without hosting details).
