# ALPHATEC — website

The ALPHATEC marketing site as plain HTML, CSS and JavaScript. No WordPress, no PHP,
no build step, no dependencies. Converted from the previous `alphatec-tecreg` WordPress
theme; `assets/css/main.css` and every image are byte-for-byte identical to the originals,
so the design is unchanged.

## Structure

```
index.html                      Homepage
alpha-compliance-hub/index.html Platform page  → /alpha-compliance-hub/
ai-services/index.html          AI Services    → /ai-services/
investor-relations/index.html   Investor Relations
pricing/index.html              Pricing
impressum/index.html            Impressum
datenschutz/index.html          Datenschutz / Privacy Policy
404.html                        Not-found page
assets/css/main.css             All styles
assets/js/main.js               All behaviour + form handling
assets/img/                     Logos and funding artwork
CNAME                           Custom domain for GitHub Pages
.nojekyll                       Tells GitHub Pages to serve files as-is
```

The WordPress theme this was converted from has been deleted. It remains in git history —
`git show 4c6f0b2:alphatec-tecreg/functions.php`, or `git log --all -- alphatec-tecreg/`
to browse it.

Each page is standalone: the nav, the demo modal and the footer are duplicated in every
file. Changing any of them means editing all 7 pages (and `404.html` for nav/footer).

Paths are **relative** (`../assets/css/main.css`), so the site renders correctly whether
it is served from a domain root (`alpha-tec.gmbh`) or a subfolder
(`username.github.io/alphatec-landing-page/`). Do not change these to absolute `/assets/...`
paths — that breaks the GitHub Pages project URL.

`404.html` is the one exception: it deliberately uses absolute paths, because it is served
from arbitrary URLs where relative paths would resolve to the wrong place. It therefore only
styles correctly on a root domain.

## Local preview

`file://` will not work — the pages link to directories (`../pricing/`), which need a server.
Any static server does the job:

```
npx serve .
```

In VS Code, the **Live Server** extension does the same with a right-click, no terminal.

## Deploying to GitHub Pages

The site lives at the repo root, so Pages can serve it directly:

**Settings → Pages → Source: Deploy from a branch → Branch: `main` / `/ (root)`**

`.nojekyll` stops GitHub from running Jekyll over the files. `404.html` is picked up
automatically for unknown paths.

### Custom domain

`CNAME` is set to `www.alpha-tec.gmbh`. **This file alone changes nothing** — it only takes
effect once DNS is pointed at GitHub:

```
www.alpha-tec.gmbh   CNAME   <username>.github.io
```

> ⚠️ `www.alpha-tec.gmbh` is the live company website. Repointing that DNS record replaces
> the current site with this one. Verify on the `username.github.io/alphatec-landing-page/`
> URL first, and only change DNS when you intend to go live.

Then tick **Enforce HTTPS** in Settings → Pages once the certificate is issued.

Any other static host (Netlify, Cloudflare Pages, S3, nginx) works too — there is nothing
to build, just upload the files.

## Forms

Both forms — "Request a Demo" (in the modal on every page) and "Investor Fact Sheet"
(on the Investor Relations page) — submit to [Web3Forms](https://web3forms.com), which
emails each submission to the address tied to the access key.

The access key is set **once**, at the top of `assets/js/main.js`:

```js
var WEB3FORMS_KEY = '...';
```

Both forms read from it, so there is only one place to change it. The key is a public,
client-side value by design — it is not a secret, but anyone can read it off the site and
post to it, so expect some spam if the site gets traffic.

### What differs from the WordPress version

* **No database.** WordPress stored every submission as a private "lead" post with a CSV
  export in wp-admin. That is gone — the notification email is now the only record of a
  submission. If an email is lost or filtered as spam, the lead is lost with it.
* **The fact sheet is not auto-delivered.** WordPress redirected the visitor straight to
  the PDF after they submitted. Now the request is emailed to Investor Relations and the
  team sends the PDF manually, so nobody receives the confidential fact sheet without
  ALPHATEC knowing who they are. There is no PDF URL to configure.
* **JavaScript is required to submit.** The forms POST via `fetch`. Validation, the
  honeypot check and the success screen all run client-side.

## Before launch

* Send one test submission through each form and confirm it arrives (and is not filtered
  as spam). Email is now the only record — there is no database fallback.
* Have the Datenschutz page reviewed — it needs a Web3Forms section (they process form
  data on ALPHATEC's behalf), and the Google Analytics / Google Maps sections should be
  removed unless those services are actually used. See the flagged notes on the page.
* Verify the Impressum details (management, phone, tax IDs, register entries).
* Confirm whether the forward-looking financial projections on the Investor Relations
  page should be public.
* Replace or remove the pricing placeholder note.
