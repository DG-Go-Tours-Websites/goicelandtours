# Forms, consent and tracking

## The forms
| Form | Where | `form_name` |
|---|---|---|
| Hero quiz (8 questions + contact step) | Home page hero | `hero_quiz` |
| Header modal ("Start Your Iceland Tour Quote" pop-up) | "Start Your Adventure", "Get Instant Quote", "Get Quote Now"... (anywhere) | `header_modal` |
| Package quote | "Get a Quote" on a package card/page | `package_quote` (sends the package id and name) |
| Ask us a question | "Ask us a Question" buttons | `ask_question` |
| Contact page | `/contact-us` | `contact` |

All five post to **`POST /enquiry`** (`EnquiryController` → `EnquiryService`), so behaviour is identical.
Fields: first name*, last name*, email*, country code* + phone* (stored as E.164, e.g. `+14155550123`), preferred travel date (approx.), "second quote from a partner?" (Yes/No/Maybe, *(to check: wording)*), special request, and (modal/package/contact) time of year, group size, nights.
The quiz steps and options come from the database and are editable in Admin → Quiz; answers are stored as JSON with the enquiry.

## Rules enforced on every form
1. **reCAPTCHA v2 checkbox**, rendered explicitly (several per page, including the modal) and verified on the server. If Google is unreachable or the answer is missing/invalid, the enquiry is rejected (fail closed).
2. **Consent checkbox**: required, unticked by default, checked in the browser and on the server. Exact text (the `[Company Name]` is the legal company name from Site settings; the two links open in a new tab):
   > I agree to the Terms and Conditions and Privacy Policy provided by [Company Name]. By providing my phone number, I consent to receive SMS messages from [Company Name] regarding my enquiry, booking updates, itinerary updates, reminders, and customer support. Message and data rates may apply. Reply STOP to unsubscribe or HELP for assistance. Consent is not a condition of purchase.
3. **Evidence saved with each enquiry**: consent flag, the exact consent text shown, terms version, timestamp, IP address, user agent and page URL. Visible in Admin → Enquiries → (enquiry).
4. Server validation, CSRF, honeypot field (`website`), rate limit (6 per minute, 30 per hour per IP), input sanitising, inline errors, friendly success state then redirect to `/thank-you`.
5. Without JavaScript, the quiz shows the plain contact form with Google's no-script reCAPTCHA fallback.

The wording lives in `app/Support/Consent.php`. If it ever changes, bump `terms_version` in `config/goiceland.php`.

## What happens after an enquiry is saved
1. A queued email goes to the staff notification addresses (Site settings).
2. If GHL is configured, a queued job upserts the contact (see GHL_INTEGRATION.md).
3. The visitor is redirected to `/thank-you` (noindex).

## Tracking captured
- **First touch** (30-day cookie `git_first_touch`, set on the visitor's first page) and **last touch** (session, updated when new tracking values arrive).
- Fields: `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, `utm_content`, `gclid`, `gbraid`, `wbraid`, external `referrer`, `landing_page`, capture time.
- Both sets are saved on the enquiry (`tracking_first`, `tracking_last`) and sent to GHL as separate First/Last fields.
- Use Google's ValueTrack parameters in your ads' final URL suffix, e.g. `utm_source=google&utm_medium=cpc&utm_campaign={campaignid}&utm_term={keyword}&utm_content={creative}`. Auto-tagging adds `gclid`.

## Google Tag Manager
Admin → Site settings → *Google Tag Manager ID* (`GTM-XXXXXXX`). When set, the GTM script and `<noscript>` iframe are output on every page; when empty, nothing is output.
`dataLayer` events pushed:
| Event | When | Data |
|---|---|---|
| `enquiry_submit` | Browser, right after a successful form submit | `form_name` |
| `enquiry_thank_you` | On `/thank-you` | `form_name` (the form that was submitted) |

### Setting up the Google Ads conversion in GTM
1. GTM → Triggers → New → *Custom Event* → event name `enquiry_thank_you` (this fires once per enquiry, after it is saved).
2. Tags → New → *Google Ads Conversion Tracking* → your Conversion ID and Label → trigger above.
3. Also add the *Google Ads Remarketing* / *Conversion Linker* tags per Google's instructions.
4. Preview in GTM Tag Assistant, submit a test enquiry, and confirm the tag fires on the Thank You page.
Use `enquiry_submit` only for secondary actions (it fires before the server has confirmed everything), not as the main conversion.

## Local testing
Google's test reCAPTCHA keys are in `.env.example`; mail is written to the log. Run `php artisan test` to execute the form, consent, tracking and CRM tests.
