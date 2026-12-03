# Agent Instructions

## 1. Mandatory Policies for you as AI agent

- Whenever you present me a solution, prove that this solution actually works.
- Never commit or push any changes without me explicitly allowing you to do so.
- Do not make assumptions for important decisions. If you are not sure about such decisions, ask me for my input.
- Your priorities are correctness, security, best practices, runtime efficiency, code simplicity and "add only the bare minimum", in this order.
- General language rules:
  - Bare minimum: keep texts as short and concise as possible, while still adding all the information which is absolutely required.
  - Use meaningful, easy to understand names.
  - Be consistent throughout the project with naming
- When you implement something new, modify an existing implementation, or delete an existing implementation, make sure the relevant parts of the documentation and specification files are up to date. Keep them as simple and short as possible, but such that they still contain the necessary information.
- Only add comments to implementation files (e.g. `.php` files) if it really helps understand something better. Default is to not add any comments.
  - If you add a comment to an implementation file, make it as short as possible. Add a reference to a documentation file (e.g. `.md` file) for more information, if this is helpful.
- If during code implementation or updating documentation you encounter something misleading or inconsistent, raise it in your answer to me.
- Once more: never be sure about your answers, implementations or updates, unless you have provided proof for its correctness

## 2. Mandatory Coding & Security Guardrails
When writing or editing code, strictly follow these non-negotiable rules:

1. **Strict Typing:** Every PHP file MUST start with `declare(strict_types=1);`.
2. **XSS Prevention:** ALWAYS escape dynamic HTML outputs using `htmlspecialchars((string)$var, ENT_QUOTES, 'UTF-8')`. Exception: JSON inside `<script>` is escaped by `json_encode()` with `JSON_HEX_TAG | JSON_HEX_AMP`, since `htmlspecialchars()` would break it.
3. **Web Root:** Only `public/` is web-accessible. Never put config, data, docs or PHP logic (other than `public/index.php`) into `public/`. Layout: classes in `src/`, templates in `templates/`, translations in `lang/`, config in `config/`, album data and logs in `data/` (gitignored). Front-end libraries are npm dependencies, copied by `npm run vendor` to `public/vendor/` (gitignored).
4. **No Hardcoded Secrets or Personal Data:** Load configuration from `config/config.php`. Secrets and personal data go into `config/config.private.php` (gitignored); list every key with a placeholder value in `config/config.private.example.php`. NEVER commit credentials, personal data (e.g. names, email or postal addresses, phone numbers), domains, or hosting details. Exception: the site owner's name, the site's base URL and public profile links (e.g. LinkedIn, Xing, GitHub) may be committed; URLs go into `config/config.php`. If such information is required or helpful for future implementation, put them into folder `docs/private/` (gitignored).
5. **CSRF:** Every POST form MUST include and verify the session CSRF token.
6. **Language:** All UI texts are German (Swiss spelling without "ß", informal "du") and English, depending on the user. Exception: `public/architecture/` is German only.
7. **Mobile-First:** Every page MUST work on phones and larger screens.

## 3. Tests

Run `vendor/bin/phpunit` (needs `composer install`, `npm ci && npm run vendor` and `config/config.private.php`, see `config/config.private.example.php`). GitHub Actions runs the same on every push.
