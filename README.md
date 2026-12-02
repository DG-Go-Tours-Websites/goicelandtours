# Go Iceland Tours

Laravel 12 landing-page site replicating goicelandtours.com: quiz-led Google Ads home page, packages, blog, enquiry forms
with consent and reCAPTCHA, a custom admin, tracking and GoHighLevel sync.

## Get it running (XAMPP, Windows)

Start **Apache and MySQL** in the XAMPP Control Panel, create an empty database called `goicelandtours`, then:

```bash
composer install && npm install && copy .env.example .env
php artisan key:generate && php artisan migrate --seed && php artisan storage:link
npm run build && php artisan serve
```

Open http://127.0.0.1:8000. For live editing run `npm run dev` in a second terminal.

Before seeding, set `ADMIN_SEED_EMAIL` and `ADMIN_SEED_PASSWORD` in `.env` (the admin login is created from them).
Admin: http://127.0.0.1:8000/admin

## Content

Text and pictures copied from goicelandtours.com are loaded by `php artisan migrate --seed`. On an existing database run
`php artisan migrate && php artisan db:seed --class=ReferenceSeeder` (this overwrites pages, FAQs, testimonials and package text).

## Docs

Start with [CLAUDE.md](CLAUDE.md) (map of the project), then `docs/reference/`:
[IMPORT_WORDPRESS](docs/reference/IMPORT_WORDPRESS.md) ·
[LOCAL_XAMPP](docs/reference/LOCAL_XAMPP.md) ·
[DEPLOYMENT](docs/reference/DEPLOYMENT.md) ·
[ADMIN_GUIDE](docs/reference/ADMIN_GUIDE.md) ·
[FORMS_AND_TRACKING](docs/reference/FORMS_AND_TRACKING.md) ·
[GHL_INTEGRATION](docs/reference/GHL_INTEGRATION.md) ·
[SEO_CHECKLIST](docs/reference/SEO_CHECKLIST.md) ·
[DESIGN_SYSTEM](docs/reference/DESIGN_SYSTEM.md) ·
[IMAGE_CREDITS](docs/reference/IMAGE_CREDITS.md) ·
[CONTENT_TO_CONFIRM](docs/reference/CONTENT_TO_CONFIRM.md)

Run the tests with `php artisan test`.
