# ALPHATEC TecReg — Redesign notes & WordPress setup

The theme (`alphatec-tecreg`) was reskinned to the **"Momentum" dark aesthetic**:
indigo/violet accent on cool near-black, Inter / Inter Tight typography, gradient
headlines, light (white) primary buttons, a purple hero glow + faint grid, and
subtle scroll-reveal animations. **There is no light theme** — the page is dark-only
and the theme toggle was removed. The mandatory EU/EFRE + BSFZ funding logos remain
pinned in the footer.

All page templates share one stylesheet (`assets/css/main.css`), so every page —
homepage and all sub-pages — inherited the new look automatically.

---

## What changed (files)

| File | Change |
|------|--------|
| `assets/css/main.css` | New dark-only Momentum palette + type tokens; gradient `h1`; white primary buttons; hero glow/grid; Momentum card treatment; removed light-theme + theme-toggle CSS. Component names unchanged, so all templates restyle automatically. |
| `assets/js/main.js` | Removed theme-toggle logic; ambient graph now tints to the indigo accent. Reveals, count-up stats, and the demo/session modals are untouched. |
| `header.php` | Removed the theme-toggle button. Logo now shows the light-on-dark wordmark only. |
| `functions.php` | Enqueued Inter + Inter Tight webfonts and added preconnect hints. **All form/lead/backend logic is unchanged and still works.** |

Nothing about the demo form, the "Book a Session" form, the fact-sheet lead capture,
CSV export, or the notification emails was modified.

---

## One decision for you: the logo color

The ALPHATEC wordmark (`assets/img/logo-alphatec-dark.png`) is **crimson red**, which
now sits next to an indigo/violet accent. It still reads fine, but if you want a
perfectly unified look, drop in a **white or indigo** version of the wordmark at the
same path (`assets/img/logo-alphatec-dark.png`) — no code change needed. Tell me if
you'd like me to prepare a monochrome variant.

---

## Setting up the multi-page structure in WordPress

The homepage works automatically (WordPress uses `front-page.php` for the site front
page). The **sub-pages** just need to exist as WP Pages with the **exact slug** and the
**matching page template** assigned. The theme's links point to these slugs, so getting
the slugs right is the only thing that makes the navigation work.

### Step 1 — Activate the theme
`Appearance → Themes → ALPHATEC TecReg → Activate` (already active on the local Docker
site at `localhost:8080`).

### Step 2 — Create the sub-pages
For each row below: `Pages → Add New` → set the **Title** → in the right-hand sidebar
set the **URL slug** exactly as shown → under **Page Attributes → Template** choose the
listed template → **Publish**.

| Page title (yours to edit) | **Slug (must match exactly)** | **Template to assign** |
|---|---|---|
| ALPHA Compliance Hub | `alpha-compliance-hub` | ACH — Compliance Hub |
| ALPHATEC AI Services | `ai-services` | ALPHATEC AI Services |
| Investor Relations | `investor-relations` | Investor Relations |
| Pricing | `pricing` | Pricing |
| Impressum | `impressum` | Impressum |
| Datenschutz / Privacy Policy | `datenschutz` | Datenschutz / Privacy Policy |

> The slug is the important part. The template contains the actual content/design, so
> you can leave the page's body content empty — the template renders everything.

### Step 3 — Confirm the homepage
`Settings → Reading → Your homepage displays`. Either option works because
`front-page.php` always wins for the front page, but for clarity you can:
- Create a Page titled e.g. "Home", assign no special template, and set it as
  **"A static page → Homepage"**, **or**
- Leave it on "Your latest posts" — the front page still renders `front-page.php`.

### Step 4 — Build the navigation menu (optional but recommended)
The header shows a built-in fallback menu (Platform · Compliance AI · AI Services ·
Investors · Pricing) until you assign your own. To customize:

1. `Appearance → Menus → Create a new menu`.
2. Add items — mix **Pages** (the ones from Step 2) and **Custom Links** for the
   on-page anchors on the homepage:
   - `#platform` → "Platform"
   - `#agents` → "Compliance AI"
   - `#services` → "AI Services" (or link the AI Services page)
   - `#investor` → "Investors"
   - Pricing page → "Pricing"
3. Under **Menu Settings**, tick **Primary Navigation** → **Save Menu**.

> Anchor links like `#platform` only jump to a section when you're **on the homepage**.
> If you want them to work from any page, use `/#platform` (home URL + anchor) instead.

### Step 5 — Footer links
The footer links are hard-coded to the slugs in Step 2, so once those pages exist the
footer "Compliance Hub / Company / Legal" columns resolve automatically. No menu needed.

### Step 6 — Notification emails (already wired, just verify recipients)
`Appearance → Customize → Investor Relations` lets you set where each form's leads are
emailed (defaults: `demo.requests@`, `consulting@`, `investor.relations@alpha-tec.gmbh`).
Leads are also stored under **Dashboard → Fact-sheet Leads** (CSV-exportable).

---

## Quick checklist

- [ ] Theme activated
- [ ] 6 sub-pages created with the exact slugs + templates above
- [ ] Homepage renders `front-page.php`
- [ ] (Optional) Primary menu assigned
- [ ] Footer columns resolve (all sub-pages exist)
- [ ] (Optional) Notification emails confirmed in Customizer
- [ ] (Optional) Decide on logo color for the dark theme
