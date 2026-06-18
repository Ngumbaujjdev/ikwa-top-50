# Miss Malaika Kenya — Public Site (miss-malaika)

## Project Role
Pure PHP public-facing site — voting UI, nominee profiles, galleries, events listing.
**Not a framework.** No Composer, no routing layer — each page is a standalone `.php` file.

## Related Projects
| Project | Role |
|---|---|
| `bella-platform/` | Laravel admin backend — source of truth for all data |
| `digitalyfit/` | Reference for public voting UI patterns (copy search, card, filter patterns from here) |

## Architecture
- `config/config.php` — constants: `API_BASE`, `SITE_URL`, `BRAND_PRIMARY`, `BRAND_ACCENT`, etc.
- `libs/App.php` — `tuqio_api()` helper for all backend API calls
- `assets/css/` — page-specific CSS files (e.g. `nominees.css`, `nominee.css`)
- `assets/js/` — page-specific JS
- `includes/` — shared header/footer partials
- `cache/` — JSON cache files written by API responses

## Brand Colors
- `BRAND_PRIMARY` = `#6B0A14` (dark crimson red)
- `BRAND_ACCENT`  = `#FDD25B` (bright gold)

## Key Pages
- `nominees.php` — event switcher pills, category tabs, nominee cards, search + filter
- `nominee.php` — individual nominee profile, vote button, poster download
- `checkout.php` — Paystack voting checkout flow
- `vote-bundle.php` — vote bundle selection

## Nominees Page Specifics
- Cards use Bootstrap `col-md-4 col-6` — 3 columns desktop, 2 on mobile
- Search pre-fetches all nominees into `window._nomSearchCache` (per_page: 500) for full-result search
- Event switcher caches fetched HTML in `_nomEventHtmlCache` for instant back-navigation
- Vote button uses `.nom-vote-btn` class (defined in `assets/css/nominees.css`) — black, no gold hover
- JS `buildCardsHtml()` mirrors the PHP card markup for AJAX-paginated pages — keep both in sync
- No winner badge on cards (voting is open — badge would hide voting context)

## API
- Backend: `bella-platform` Laravel app, proxied via `API_BASE` constant
- All calls go through `tuqio_api()` in `libs/App.php`
- Key endpoint: `/api/public/events/{slug}/nominees` — returns categories + nominees

## Git Workflow
- Branch from `main` before every change (`feature/`, `bugfix/`, `hotfix/`)
- Never commit directly to `main`
- Keep `.env` out of commits
- **Always merge back to `main` when the work is done** — every session ends with a merge + push to main

```bash
git checkout main && git pull origin main
git checkout -b feature/your-feature-name

# ... do the work, commit ...

git checkout main
git merge feature/your-feature-name
git push origin main
```

## USSD / Voting
- Paystack split code: `SPL_XRYROYDz23`
- SMS gateway: OraCom — `https://vas.oramobile.co.ke/api/v2/send/message`
