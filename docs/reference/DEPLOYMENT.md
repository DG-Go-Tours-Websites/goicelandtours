# Deployment (Hostinger)

These are generic steps for a Laravel app on Hostinger shared/Business hosting. **Details differ by plan: items marked "check" must be confirmed in your hPanel.** Nothing here has been tried on your hosting account yet.

## Before you start (on your PC)
1. `composer install --no-dev --optimize-autoloader` is done on the server (step 3), but build the front-end **locally**: `npm run build`.
   `public/build/` is committed with the code.
2. Make sure `php artisan test` passes.

## Hostinger with Git (staging or live)
1. The built front-end (`public/build/`) **is committed**: run `npm run build` before committing any change to views, CSS or JS.
2. hPanel > Advanced > Git: add the repository (private repo: add the key hPanel shows as a read-only *Deploy key* in GitHub), branch `main`, directory empty (`public_html`).
3. The root `.htaccess` serves everything from `public/`, so `.env` and the code cannot be downloaded. Check that `https://your-domain/.env` gives "not found".
4. Create `.env` in `public_html`, install libraries (`composer install --no-dev --optimize-autoloader`) and load the database (`php artisan migrate --seed --force`, or import a dump in phpMyAdmin).

## 1. Create the database
hPanel → Databases → MySQL Databases: create a database, user and password. Note the **host** (usually `localhost`).

## 2. Upload the code
Use Git (hPanel → Advanced → Git) or File Manager / FTP. Upload everything **except** `.env`, `node_modules/`, `vendor/` (installed on the server) and local files.
The domain's **document root must point to the `public` folder**. Check: hPanel → Websites → Manage → Advanced → *Document root* / *PHP configuration*; if your plan can't change it, put the Laravel folder above `public_html` and copy the contents of `public/` into `public_html/`, editing the two `require` paths in `index.php` to point at the Laravel folder.

## 3. Install on the server (SSH, check the plan includes it)
```bash
cd ~/path/to/goicelandtours
composer install --no-dev --optimize-autoloader
cp .env.example .env     # then edit it, see below
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force      # creates the admin account from ADMIN_SEED_*; also loads the content
php artisan storage:link         # if symlinks are blocked, check Hostinger's support for an alternative
php artisan config:cache && php artisan route:cache && php artisan view:cache
```
Select **PHP 8.2 or newer** in hPanel and enable the extensions in step "Requirements" of LOCAL_XAMPP.md.
After the first login, **remove `ADMIN_SEED_PASSWORD` from `.env`** and change the password in Admin → Admin users.

## 4. Production `.env`
```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com
DB_HOST=localhost
DB_DATABASE=...      DB_USERNAME=...      DB_PASSWORD=...
QUEUE_CONNECTION=database
SESSION_DRIVER=database
CACHE_STORE=database
MAIL_MAILER=smtp     (use your Hostinger mailbox: MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS)
RECAPTCHA_SITE_KEY=...   RECAPTCHA_SECRET_KEY=...        # real v2 "checkbox" keys for your domain
GHL_API_TOKEN=...        GHL_LOCATION_ID=...             # optional, see GHL_INTEGRATION.md
```
Never commit `.env`. Changes need `php artisan config:cache` again.

## 5. Queue worker and scheduler (cron)
Shared hosting has no permanent process, so use cron (hPanel → Advanced → Cron Jobs), every minute:
```
* * * * * cd /home/USER/path/to/goicelandtours && php artisan schedule:run >> /dev/null 2>&1
* * * * * cd /home/USER/path/to/goicelandtours && php artisan queue:work --stop-when-empty --max-time=55 >> /dev/null 2>&1
```
This sends enquiry emails and syncs GoHighLevel. (On a VPS you would use Supervisor to keep `php artisan queue:work` running.)
Without a worker and `QUEUE_CONNECTION=database`, queued emails and CRM syncs would wait forever: use `sync` if you cannot run cron.

## 6. After the site is live
- **Sitemap**: automatic at `/sitemap.xml` (no regeneration needed). Submit it in Google Search Console.
- **robots.txt**: automatic at `/robots.txt` (blocks `/admin`, `/thank-you`, `/enquiry`).
- Enable HTTPS (hPanel → SSL) and force it. `public/.htaccess` already sets compression and long cache headers for static files (Apache/LiteSpeed).
- Run `php artisan ghl:test` and `php artisan ghl:setup` once GHL values are in `.env`.
- Work through `SEO_CHECKLIST.md` and `CONTENT_TO_CONFIRM.md`.

## Updating later
1. `npm run build` locally; commit and push (Git deploy) or upload the code.
2. On the server: `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force`, `php artisan config:cache route:cache view:cache`, and `php artisan queue:restart`.

## Backups
Back up the database (hPanel → Backups, or `mysqldump`) and `storage/app/public` (uploaded images). Enquiries, consent evidence and settings live in the database.

## Staging copies
Set `SITE_NOINDEX=true` in the staging `.env`: every response gets `noindex` and `robots.txt` disallows everything. Remove it on the live site.
