# Roadmap

Goal: align the project with `AGENTS.md`. Each phase must be proven by tests before the next one starts.

## 1. Local setup (owner)

- [x] Install PHP (production version, see `docs/private/`) and Composer.
- [x] Copy from the server into the repo: `resources/php/config.private.php`, `resources/json/lang/`.
- [x] Run `composer install` in `resources/php/`.

## 2. Test setup

- [x] PHPUnit as Composer dev dependency.
- [x] HTTP smoke tests against the PHP built-in server (routes, status codes); `tests/router.php` emulates `public/.htaccess`.
- [x] Lint all PHP files with `php -l`.
- [x] GitHub Actions running lint and tests on every push.
- [x] Run against current code to record the baseline: all routes pass; PHP warnings are listed in phase 4.
- [x] Update outdated dependencies (e.g. `google/recaptcha`) if required by the PHP version: `google/recaptcha` 1.1.2 → 1.5.2 (deprecations on PHP 8.5).

## 3. Restructure (rule 3)

Layout:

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

- [x] Remove the admin area; albums are maintained by hand (`docs/migration.md`).
- [x] `public/index.php` as single front controller with a fixed route whitelist (`/`, `/de`, `/en`, `/api/contact`, `/api/albums/<id>`).
- [x] Serve album data for the gallery via a route instead of generated JSON files.
- [x] Track translation files in `lang/`; remove the city from the impressum.
- [x] Manage front-end libraries with npm (`package.json`, `package-lock.json`); installed libraries stay untracked. Same versions as on the server (Galleria 1.4.5 instead of 1.4.2, not on npm).
- [x] Replace reCAPTCHA (Google no longer accepted the classic key) with a honeypot field and a minimum fill time of 3 s, stored in the session.
- [x] After deploying (owner): remove `recaptcha_site_key` and `recaptcha_secret` from `config/config.private.php` on the server; delete the key in the reCAPTCHA admin console.
- [x] Send contact mails with PHPMailer via SMTP of a mailbox (same as family-wishlist) instead of `mail()`.
- [x] Before deploying (owner): in `config/config.private.php` on the server, replace `contact_sender` with `smtp` (see `config/config.private.example.php`).
- [x] Show the deployed commit (short hash, date-time) at the end of the impressum. The deploy job writes `version.json`.
- [x] Remove the footer copyright; the impressum shows 2016 to the year of the deployed commit.
- [x] Update the front-end libraries (`npm audit`: XSS advisories for Bootstrap 3.3.6 and jQuery 1.12.4): Bootstrap 5.3.9, jQuery 3.8.0 (Galleria and jqBootstrapValidation use APIs removed in jQuery 4), Galleria 1.6.0 (1.6.1 declares build tools as dependencies), Font Awesome 4.7.0; jQuery Easing replaced by native smooth scrolling. Screenshot of the site before: `docs/screenshots/`.
- [x] Drop LESS, keep plain CSS: theme colours as custom properties in `:root` of `public/css/style.css`; removed the placeholder rules that never matched.
- [x] GitHub Actions deploy: on push to `master`, if lint and tests pass, install dependencies (`composer install --no-dev`, `npm ci`) and push the result to branch `deploy`. Rollback: re-run the workflow of an older commit.
- [x] Document the server migration: `docs/migration.md`.
- [x] On deployment (owner): migrate the server (`docs/migration.md`), set the hosting document root to `public/`, let the hosting pull branch `deploy` instead of `master`, verify that a deploy keeps untracked files (`config/config.private.php`, `data/`, `public/albums/`, `public/doc/`).
- [ ] Delete the old `resources/` folder on the server after some problem-free days (owner).

## 4. Security and guardrails

- [x] Sessions with secure cookie flags (`HttpOnly`, `Secure`, `SameSite=Strict`).
- [x] CSRF token on the contact form (rule 5).
- [x] Escape all dynamic output, including `I18n::t()`; markup lives in templates only (rule 2).
- [x] Remove open redirect in `index.php`.
- [x] `declare(strict_types=1);` in every PHP file (rule 1), checked by `tests/LintTest.php`.
- [x] Move personal data and domains out of code into config (rule 4): sender address, reCAPTCHA site key.
- [x] Remove `pgp.*` translation keys.
- [x] Add a tracked `config.private.example.php` listing all keys with placeholder values.
- [x] Fix the PHP warnings of the baseline; the smoke tests fail on any PHP error, warning or notice.

## 5. Language and UI

- [x] Move hard-coded JS messages into translation files (rule 6): the template passes them to JS as `data-` attributes.
- [x] German texts (contact form, impressum) use the formal "Sie"; change to informal "du" (rule 6).
- [x] Check all pages on phone and desktop widths (rule 7): fixed the cut-off impressum heading and the wrapping send button on 320 px phones, the hard-to-read site name over the header photo, the space in "Willkommen !".
- [ ] Remove unused rules from `public/css/style.css` (`.photo-hover` is unused; likely also `.team-member`, `aside.clients`, `.photo-modal`).
- [ ] Fix `webkit-tap-highlight-color` in `public/css/style.css` (missing leading `-`, so browsers ignore it; fixing it changes the tap highlight on phones).
- [ ] Use `min-width: 768px` instead of `767px` for `#photo` in `public/css/style.css`, like all other breakpoints.
- [ ] Remove the overridden `text-transform: uppercase` in `footer ul.quicklinks`.

## 6. Documentation

- [ ] Update `AGENTS.md` (paths, config files).
- [ ] Add a short `README.md` (local setup, tests, deployment steps without hosting details).

## 7. SEO

Goal: make the website better found through search engines.

- [ ] Unique `<title>` and meta description per page and language.
- [ ] `<link rel="canonical">` and `hreflang` links between `/de` and `/en`; set `<html lang>` per language.
- [ ] `robots.txt` and `sitemap.xml` (language variants included).
- [ ] Open Graph and Twitter card meta tags.
- [ ] Structured data (schema.org `Person`) with the public profile links.
- [ ] Semantic headings (one `h1` per page), `alt` texts on images.
- [ ] Page speed: compress and size images, cache headers, minified CSS/JS (check with Lighthouse).
- [ ] Register the site in Google Search Console and Bing Webmaster Tools (owner).
