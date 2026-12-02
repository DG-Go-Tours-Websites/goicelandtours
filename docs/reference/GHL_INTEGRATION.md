# GoHighLevel (GHL) integration

After an enquiry is saved, a queued job (`SyncEnquiryToGhl`) creates or updates a GHL contact **matched by email** using the
LeadConnector API v2 (`services.leadconnectorhq.com`). **Status: built and tested against mocked responses only; it has not yet talked to a real GHL account.**
Your first `ghl:test` / `ghl:setup` will confirm the live API details. If GHL rejects something, fix it in `app/Services/Ghl/`.

## Switch on
1. In GHL: **Settings → Private Integrations → Create new integration** (inside the sub-account that will receive the leads).
2. Give it these **scopes** (enable view and edit):
   - **Contacts** (`contacts.readonly`, `contacts.write`)
   - **Custom Fields** (`locations/customFields.readonly`, `locations/customFields.write`)
3. Copy the token (shown once). Find the sub-account **Location ID** (Settings → Business Profile, or in the URL after `/location/`).
4. Enter both in **Admin → Site settings → Integrations** (the token is stored encrypted and never shown again).
   Or put them in `.env` (never in code or git); a value saved in the admin wins:
```
GHL_API_TOKEN=pit-xxxxxxxx
GHL_LOCATION_ID=xxxxxxxxxxxx
```
5. `php artisan config:clear` (and `config:cache` on the server), then:
```bash
php artisan ghl:test     # checks token + location, creates a "TEST Delete Me" contact, then deletes it again
php artisan ghl:setup    # creates every custom field below that does not exist yet; safe to re-run
```
The integration is **OFF** while either value is empty: enquiries are still saved (status `off`), nothing is sent.

## What is sent
- **Contact**: first name, last name, email, phone (E.164), source (`<brand> website`).
- **Tags**: brand name, `Source: <utm_source or direct>`, `Package: <name>` (if any), and the form name (Hero Quiz, Header Modal, Package Quote, Ask Us a Question, Contact Page).
- **Custom fields** (names must match exactly):

| Field name | Type |
|---|---|
| Preferred Travel Date | Text |
| Second Quote Preference | Text |
| Special Request | Large text |
| Package | Text |
| Quiz Answers (Full) | Large text |
| Form Name | Text |
| Consent Given | Text |
| Consent Timestamp | Text |
| Consent Text Version | Text |
| Quiz: Season | Text |
| Quiz: Style | Text |
| Quiz: Group Size | Text |
| Quiz: Nights | Text |
| Quiz: Flights Booked | Text |
| Quiz: Budget | Text |
| Quiz: Likelihood | Text |
| Quiz: Time Of Year | Text |
| UTM Source (First) | Text |
| UTM Medium (First) | Text |
| UTM Campaign (First) | Text |
| UTM Term (First) | Text |
| UTM Content (First) | Text |
| GCLID (First) | Text |
| GBRAID (First) | Text |
| WBRAID (First) | Text |
| Referrer (First) | Large text |
| Landing Page URL (First) | Large text |
| UTM Source (Last) | Text |
| UTM Medium (Last) | Text |
| UTM Campaign (Last) | Text |
| UTM Term (Last) | Text |
| UTM Content (Last) | Text |
| GCLID (Last) | Text |
| GBRAID (Last) | Text |
| WBRAID (Last) | Text |
| Referrer (Last) | Large text |
| Landing Page URL (Last) | Large text |

Notes: "Quiz: ..." has one field per quiz step key (new steps added in the admin get a field named `Quiz: <Step Key>`; run `ghl:setup` again). `Quiz Answers (Full)` holds every question and answer.
Consent fields record "Yes", the ISO timestamp and the terms version.

## First touch and last touch
Every sync sends the **Last** fields (this submission's tracking). The **First** fields are written **only if the contact has none yet**, so a returning contact keeps its original source and gets updated latest-touch values.
UTM, ad ids, referrer, landing page and the form name are sent from **every** form.

## Behaviour
- Runs after the enquiry is saved and **never blocks or fails** it. Retries with backoff (30 s, 2 min, 10 min, 30 min; 5 tries) on a real queue; with `QUEUE_CONNECTION=sync` it runs once.
- Result stored on the enquiry: `ghl_status` (`off`, `pending`, `synced`, `failed`), `ghl_contact_id`, `ghl_error`. Admin → Enquiries → (enquiry) shows it with a **Retry sync** button.
- Errors are logged without the token (it is replaced by `[token]`).
- Field ids are cached for one hour.
- If a field is missing in GHL the sync still succeeds and logs which field to create (run `ghl:setup`).

## Fields, folders and renaming
All names are defined once in `app/Services/Ghl/GhlFields.php`. Staff **may move fields into folders** in GHL (the API cannot create folders) but **must not rename them**. To rename one deliberately, change it in GHL **and** in `GhlFields.php` together.

## Tests
`phpunit.xml` forces `GHL_API_TOKEN` and `GHL_LOCATION_ID` blank, and `tests/Feature/GhlTest.php` prevents stray HTTP requests. The suite includes a test that the UTM and tracking fields are in the payload from each form type.
