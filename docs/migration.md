# Server migration to the new layout

One-time switch from the old layout (`resources/`, `pages/`) to the new one (see `roadmap.md`, phase 3). The new version goes into a new folder next to the old site; the old site stays untouched until the new one works. Rollback: point the document root back to the old site folder.

1. Back up the old site folder.
2. Set up the hosting's Git deployment: this repository (public, no credentials), branch `deploy`, automatic deployment into a new folder outside the old site folder. Add the hosting's webhook URL in GitHub (repository settings → Webhooks, push events).
3. Upload `config/config.private.php`, see `config/config.private.example.php`. `contact_sender` is the former `From` address in `resources/api/contact.php`, `recaptcha_site_key` the former `data-sitekey` in `pages/public/public-index.php`.
4. Copy (not move) the data from the old site folder into the new folder:

   | Old site folder | New folder |
   |---|---|
   | `resources/json/photo/albums.json` | `data/albums.json` |
   | `resources/json/photo/backup/<id>.json` | `data/albums/<id>.json` |
   | `resources/img/albums/` (including `front.png`) | `public/albums/` |
   | `resources/doc/` | `public/doc/` |
   | `resources/logs/general.log` | `data/logs/contact.log` |

5. Make `data/logs/` writable for PHP.
6. Set the document root to `public/` of the new folder.
7. Check: `/` redirects to `/en` or `/de`, both pages load, the gallery shows the photos, the thesis PDFs open, the contact form sends a message. If something fails, switch the document root back.
8. Check that a deploy keeps untracked files: push a commit to `master`; after the deploy, `config/config.private.php`, `data/`, `public/albums/` and `public/doc/` still exist and the site still works.
9. Delete the old site folder once the new site has run without problems for a while.
