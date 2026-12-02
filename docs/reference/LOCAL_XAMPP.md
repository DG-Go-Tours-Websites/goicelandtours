# Running locally on XAMPP (Windows)

Tested on: XAMPP with PHP 8.4.27, MariaDB 10.11, Composer 2.4, Node 26, Windows 11.

## 1. Requirements
- **PHP 8.2 or newer** (Laravel 12). Check: `C:\xampp\php\php.exe -v`.
- In `C:\xampp\php\php.ini` make sure these lines are **not** commented out with `;`:
  `extension=mbstring`, `extension=openssl`, `extension=pdo_mysql`, `extension=fileinfo`, `extension=curl`,
  `extension=gd`, `extension=intl`, `extension=zip`. Restart Apache after editing. Verify: `php -m`.
- Composer and Node.js (with npm) on your PATH.
- Add `C:\xampp\php` to PATH so `php` works in any terminal.

## 2. Database (phpMyAdmin or SQL)
Start **MySQL** in the XAMPP Control Panel, then either open http://localhost/phpmyadmin and run the SQL tab, or
`C:\xampp\mysql\bin\mysql.exe -uroot`:

```sql
CREATE DATABASE goicelandtours CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

`.env.example` already uses the XAMPP defaults: host `127.0.0.1`, port `3306`, user `root`, **empty** password.
(If you prefer a dedicated user: `CREATE USER 'goiceland'@'127.0.0.1' IDENTIFIED BY 'a-password'; GRANT ALL ON goicelandtours.* TO 'goiceland'@'127.0.0.1';` and put it in `.env`.)

## 3. Install and build
```bash
composer install
npm install
copy .env.example .env          # then edit ADMIN_SEED_EMAIL / ADMIN_SEED_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build                   # one-off build. For live editing use: npm run dev
```

## 4. View the site
**(a) Quick:** `php artisan serve`, then open http://127.0.0.1:8000.
If `artisan serve` fails on Windows, use PHP's own server (Laravel 12 has no `server.php` in the project root, use the framework's):
```bash
php -S 127.0.0.1:8000 -t public vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
```

**(b) Apache virtual host (`goicelandtours.test`):**
1. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf` and add:
```apache
<VirtualHost *:80>
    ServerName goicelandtours.test
    DocumentRoot "C:/Users/Tonix/Pictures/Work DG Ventures/DG Website Creation/goicelandtours/public"
    <Directory "C:/Users/Tonix/Pictures/Work DG Ventures/DG Website Creation/goicelandtours/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```
2. Make sure `httpd.conf` has `Include conf/extra/httpd-vhosts.conf` uncommented and `mod_rewrite` enabled.
3. As Administrator, add this line to `C:\Windows\System32\drivers\etc\hosts`: `127.0.0.1  goicelandtours.test`
4. Set `APP_URL=http://goicelandtours.test` in `.env`, run `php artisan config:clear`, restart Apache.

## 5. Mail, reCAPTCHA, queue (local settings)
- **Mail**: `MAIL_MAILER=log`. Enquiry emails are written to `storage/logs/laravel.log` instead of being sent.
  To see them in an inbox instead, install [Mailpit](https://github.com/axllent/mailpit) and use `MAIL_MAILER=smtp`, `MAIL_HOST=127.0.0.1`, `MAIL_PORT=1025`.
  Staff addresses come from Admin → Site settings → Staff notification emails (seeded: info@goicelandtours.com).
- **reCAPTCHA**: `.env.example` ships Google's published **test keys**, which always pass, so forms can be submitted locally.
  Replace them with real keys (Admin → Site settings, or `.env`) before launch.
- **Queue**: `QUEUE_CONNECTION=sync` locally (emails and the GHL sync run immediately). For production see DEPLOYMENT.md.
  To test a real worker locally set `QUEUE_CONNECTION=database` and run `php artisan queue:work`.

## 6. Logins and checks
- Admin: `/admin`, using `ADMIN_SEED_EMAIL` / `ADMIN_SEED_PASSWORD` from `.env` (created by `php artisan migrate --seed`; re-run `php artisan db:seed` after changing them).
- Tests: `php artisan test` (uses an in-memory SQLite database and fakes all external calls).

## Troubleshooting
| Problem | Fix |
|---|---|
| **Port 80 already in use** (Apache won't start) | Skype/IIS/another service holds it. Stop it, or in XAMPP Config change Apache to port 8080 and use `http://goicelandtours.test:8080`. `artisan serve` is unaffected. |
| **`could not find driver` / missing extension** | Enable the extension in `php.ini` (list above) and restart; check you edited the php.ini that `php --ini` reports. |
| **`SQLSTATE[HY000] [2002] connection refused`** | MySQL isn't running. Start it in the XAMPP Control Panel (it does not start by itself). |
| **Images from uploads 404** | Run `php artisan storage:link`. If it fails on Windows, run the terminal as Administrator or enable Developer Mode. |
| **Storage / cache not writable** | Make sure `storage` and `bootstrap/cache` are writable by your user (right-click → Properties → Security). |
| **419 Page Expired** | The session/CSRF token expired or cookies are blocked. Reload the page; check `APP_URL` matches the address you browse; run `php artisan config:clear`. |
| **Styles missing / `Vite manifest not found`** | Run `npm run build` (or keep `npm run dev` running). |
| **Changes to `.env` ignored** | Run `php artisan config:clear` (a cached config overrides `.env`). |
| **Composer deprecation warnings (old Composer)** | Harmless on PHP 8.4. Update Composer with `composer self-update` if you want them gone. |
