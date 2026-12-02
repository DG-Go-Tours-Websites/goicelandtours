# Admin guide (plain English)

Log in at **your-site/admin** with the email and password you were given. Use **Log out** (bottom of the left menu) when you finish.
Everything below is in the left-hand menu.

## Dashboard
Shows enquiries this week, new enquiries, enquiries still untouched after 24 hours (shown in red if there are any), and the latest enquiries.

## Enquiries (your inbox)
- **Search** by name, email, phone or package. **Filter** by status, source (the `utm_source` of the ad), and date range.
- Click a name to open it. You will see the contact details, the quiz answers, the consent record, and where the visitor came from.
- Set the **status**: New → Contacted → Quoted → Won or Lost, and add **internal notes** (visitors never see these). Press **Save**.
- **Export CSV (current filter)** downloads what you are looking at for Excel/Sheets.
- **Delete enquiry** removes it permanently (ask yourself first: consent records may need to be kept).
- **GoHighLevel sync** shows whether the enquiry reached your CRM. If it says *failed*, read the message, fix the cause, and press **Retry sync**.

## Packages
- **Add a package**, or click a title to edit. Fill in the title, tour type, nights, "from" price (and an optional higher "was" price shown struck through), short summary, description, highlights, itinerary, inclusions/exclusions and FAQs.
- Text boxes with several items take **one item per line**. Itinerary lines are `Day title | What happens`. FAQ lines are `Question | Answer`.
- The description accepts basic formatting (paragraphs, bold, lists, headings, links). Anything else is removed when you save.
- Tick **Published** to show it on the website, **Featured** to feature it, **noindex** to hide it from Google.
- On the list: the **Position** number controls the order (lowest first); press **Save order**. **Duplicate** makes a draft copy. **Delete** removes it.
- **Gallery images** (after the first save): choose a JPG/PNG/WebP up to 6 MB and write the **alt text** (a short description for people who can't see the picture; it is required). Images are resized and converted for speed automatically.
- Package cards also show review count, "booked this month" and "hours left" if filled in. **Leave these empty unless they are true.**

## Tour types, Destinations
Lists that packages use. A tour type's URL slug (`self-drive`, `private-escorted`, `coach-tours`) forms the website address: change with care. You cannot delete a tour type that still has packages.

## Quiz
The questions in the hero box. Each step is either **Tiles** (click to continue) or **Dropdown** (with a Next button).
Open a step to rename it, change its position, switch it off, and add, rename, reorder, hide or delete options. **Icon** can be one of the built-in names
(`flower`, `sun`, `leaf`, `snowflake`, `bus`, `car`, `guide`, `help`, `check`, `group`, ...) or a single emoji. The contact form is always the final step.
Answers are saved with each enquiry.

## Pages
Edit About, Contact, Terms, Privacy, Testimonial page text, FAQs page and each blog article (their addresses start with `blog/`). Set the SEO title (max 70 characters), meta description (max 170) and **noindex** if a page should not appear in Google.
The **Home** page lists the editable text blocks (hero heading, intro, call-to-action); leave one empty to use the built-in wording.
The **Terms** and **Privacy** pages are **starter templates, not legal advice**: have a lawyer review them. Saving a change creates a new "terms version", which is recorded with every later enquiry.

## Testimonials and FAQs
Add, edit, order and switch off. Tick *placeholder* only for text that is not a real, verified review. FAQ group `home` appears on the home page; every FAQ appears on the FAQs page.

## Site settings
- **Brand and legal company name**: the legal name appears inside the consent text on every form. Set it correctly.
- Phone (display and the digits-only version used for tap-to-call), email, address, social links, footer text.
- **Staff notification emails**: comma-separated addresses that receive each new enquiry.
- **Google Tag Manager ID** (like `GTM-XXXXXXX`): leave empty to switch tracking off.
- **reCAPTCHA keys**: override the ones in the server's `.env`.
- Logo and default social-sharing image uploads.
- GoHighLevel shows only whether it is configured. The token is never entered here (see GHL_INTEGRATION.md).

## Admin users
Add people, change a password (leave the box empty to keep the current one), remove people. You cannot remove yourself or the last admin. Passwords need at least 10 characters with letters and numbers.

## Good habits
- Check **Enquiries** daily; follow up anything marked *New* for over a day.
- After editing prices or text, view the page on a phone.
- Never put a statistic, review or award on the site unless it is true and provable.

## Site settings tabs
**General**: brand, contact details, social links, tracking, SEO and logo. **Integrations**: reCAPTCHA keys and GoHighLevel token and location ID. Secret boxes are write-only: leave empty to keep the stored value, or tick "Remove the saved value".
