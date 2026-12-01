# Server migration to the new layout

One-time move of the server data from the old layout (`resources/`, `pages/`) to the new one (see `roadmap.md`, phase 3). Back up the deployed folder first.

1. Deploy the new code into the repository folder.
2. Move the server data:

   | Old path | New path |
   |---|---|
   | `resources/php/config.private.php` | `config/config.private.php`, new format, see `config/config.private.example.php`. `contact_sender` is the former `From` address in `resources/api/contact.php`, `recaptcha_site_key` the former `data-sitekey` in `pages/public/public-index.php`. |
   | `resources/json/photo/albums.json` | `data/albums.json` |
   | `resources/json/photo/backup/<id>.json` | `data/albums/<id>.json` |
   | `resources/img/albums/` (including `front.png`) | `public/albums/` |
   | `resources/doc/` | `public/doc/` |
   | `resources/logs/general.log` | `data/logs/contact.log` |
   | `resources/vendor/` | `public/vendor/` (until the front-end libraries are installed with npm) |

3. Make `data/logs/` writable for the web server.
4. Delete the rest of the old layout: `index.php`, `pages/`, `resources/` (including the generated `resources/json/photo/galleria/`, now served by `/api/albums/<id>`).
5. Set the document root to `public/`.
6. Check: `/` redirects to `/en` or `/de`, both pages load, the gallery shows the photos, the contact form sends a message.
