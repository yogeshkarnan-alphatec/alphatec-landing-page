# ALPHATEC TecReg — WordPress theme

Custom marketing theme for **ALPHA Compliance Hub** and **ALPHATEC AI Services**.
Premium, minimalist "TecReg OS" design language (Linear / Palantir inspired), dark + light,
with animated compliance diagrams. Classic PHP theme (no page builder required).

Theme folder: `alphatec-tecreg/`

---

## What's included

| File | Purpose |
|------|---------|
| `front-page.php` | Homepage (hero, dual positioning, platform modules, AI agents, lifecycle, benefits, live stats, integration diagram, AI Services teaser, investor teaser) |
| `template-ach.php` | **ACH — Compliance Hub** page: Product List / Certify / Predictive Management with product-page example diagrams |
| `template-ai-services.php` | **ALPHATEC AI Services** page: data→prediction flow, enterprise-integration diagram, "What We Build" |
| `template-investor-relations.php` | **Investor Relations** page + **password-protected fact-sheet download** + trajectory table |
| `template-pricing.php` | **Pricing** page structure + CTA (prices intentionally left empty) |
| `template-impressum.php` | **Impressum** (business/legal details, transferred from the old site) |
| `template-privacy.php` | **Datenschutz / Privacy Policy** (transferred from the old site; GA/Maps flagged for review) |
| `header.php` / `footer.php` | Shared shell; footer holds legal links + mandatory funding-logo placeholders |
| `assets/css/main.css` | All styles |
| `assets/js/main.js` | Theme toggle, scroll reveals, stat count-up, ambient knowledge-graph canvas |

---

## Install

1. Zip the `alphatec-tecreg` folder (or copy it to `wp-content/themes/alphatec-tecreg`).
2. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → activate **ALPHATEC TecReg**.

## Required page setup (one-time)

The templates link to each other by URL slug, so create these **Pages** and assign the matching
*Template* (Page → Page Attributes → Template), then set the slug (Permalink):

| Page title | Template | Slug |
|-----------|----------|------|
| Home | *(default)* — set as front page below | — |
| ALPHA Compliance Hub | ACH — Compliance Hub | `alpha-compliance-hub` |
| ALPHATEC AI Services | ALPHATEC AI Services | `ai-services` |
| Investor Relations | Investor Relations | `investor-relations` |
| Pricing | Pricing | `pricing` |
| Impressum | Impressum | `impressum` |
| Datenschutz | Datenschutz / Privacy Policy | `datenschutz` |

Then:
- **Settings → Reading → Your homepage displays → A static page → Homepage = Home.**
  (The homepage design comes from `front-page.php` automatically.)
- **Appearance → Menus →** create a "Primary Navigation" menu (Platform, AI Services, Investors, Pricing…) and assign it to the *Primary Navigation* location. Without a menu, a sensible default is shown.

## Investor fact-sheet (request form)

The form on the Investor Relations page captures an email + consent, stores it
under **Dashboard → Fact-sheet Leads** (CSV-exportable) and emails a
notification. **Nothing is delivered automatically** — the IR team vets each
request and sends the PDF by hand. No setup is required for the form to appear.

Notification recipients — **Appearance → Customize → Investor Relations**:
- **Lead notification email** — fact-sheet requests. Defaults to `investor.relations@alpha-tec.gmbh`.
- **Demo request notification email** — "Request a Demo" submissions. Defaults to the site admin email.

Or define in `wp-config.php`:
```php
define( 'ALPHATEC_IR_NOTIFY', 'investor.relations@alpha-tec.gmbh' );
define( 'ALPHATEC_DEMO_NOTIFY', 'sales@alpha-tec.gmbh' );
```

Both forms depend on the site being able to send mail (`wp_mail`). If notifications
don't arrive, configure SMTP — leads are still recorded in the dashboard either way.

---

## Deploying to production (full migration)

> **The theme alone does _not_ reproduce the site.** The pages, navigation menu,
> the "static front page" setting and other content live in the **database**, not
> in the theme files. A working deployment therefore needs **both** the theme
> **and** a database migration — uploading only the theme gives you an empty shell.

### 1. Theme
Upload & activate the `alphatec-tecreg/` theme (*Appearance → Themes → Add New → Upload*),
or copy the folder to `wp-content/themes/`.

### 2. Database — export (serialized-safe URL rewrite)
From a local WP-CLI / Docker setup, rewrite the URLs to the production domain and
export **without modifying the local DB**:

```bash
wp search-replace 'http://localhost:8080' 'https://www.alpha-tec.gmbh' \
  --all-tables --export=alphatec-db-live.sql
```

> Never hand-edit the `.sql` to change URLs — WordPress stores serialized data with
> byte-length prefixes, so a naive find/replace corrupts it. Always use
> `wp search-replace` (or a serialized-safe tool like *Better Search Replace*).

### 3. Database — import on the live host
1. **Back up the live database first** (phpMyAdmin → *Export*).
2. **Import** `alphatec-db-live.sql` (phpMyAdmin → *Import*, or `wp db import alphatec-db-live.sql`).
   The dump drops & recreates the `wp_` tables, cleanly replacing existing content.
3. Log in at `/wp-admin` with the **admin credentials from the source site** —
   the import replaces the `wp_users` table.
4. **Settings → Permalinks → Save Changes** to flush rewrite rules. **Skipping this
   is the usual reason `/pricing/`, `/impressum/`, etc. return 404 after a migration.**

### Caveats
- **Table prefix** must be `wp_` (the dump's prefix). If `wp-config.php` uses a
  different `$table_prefix`, set it to `wp_` (or re-export with the live prefix).
- **Media / the fact-sheet PDF** are not in the database — upload them separately
  to `wp-content/uploads` (Media library).
- **Email** (demo & fact-sheet notifications) needs working SMTP on the host; lead
  records are saved to the DB regardless (*Dashboard → Fact-sheet Leads*, CSV-exportable).

### Alternative: one-step plugin migration
Install **All-in-One WP Migration** (or **Duplicator**) on both sites, **Export**
from local → import on live. It carries theme + pages + menu + settings + database
and rewrites URLs automatically — no manual DB steps.

---

## ⚠️ Before launch — action items

1. **Funding logos — done.** Both official assets are wired into `footer.php`:
   `assets/img/efre-esf-eu-sachsen.png` (EU *Kofinanziert* + *Freistaat Sachsen*) and
   `assets/img/bsfz-siegel-2026.svg` (BSFZ FuE-Siegel 2026). Update the BSFZ seal each year when the
   new-year version is issued.
2. **Legal review.** Impressum + Datenschutz were transferred from the old site. Verify the CEO,
   phone, tax IDs and register entries, and have the privacy policy reviewed. The **Google Analytics**
   and **Google Maps** sections are marked — keep only if those services are actually used, and add a
   consent banner if so.
3. **Investor projections.** The trajectory table on the IR page contains confidential forward-looking
   figures from the fact sheet — confirm whether they may appear publicly or should stay in the gated PDF only.
4. **Pricing** is intentionally empty — fill tiers when content is ready.
5. **Fonts.** Uses a refined system-font stack (SF Pro / Segoe). If you want a specific brand webfont
   (e.g. the one on the current site), send the files and I'll self-host them.
6. **Images / AI graphics.** The brief asks for AI-generated graphics; the current diagrams are
   hand-built animated SVG (crisp, lightweight, no stock photos). Swap/extend as desired.

## Notes
- No external requests — all CSS/JS is local; no CDN, no tracking by default.
- Respects `prefers-reduced-motion` and `prefers-color-scheme`; theme toggle persists per browser.
- Designed against the standalone HTML proof in the Claude artifact (homepage visual reference).
