# nellaihelpline.com

Source for https://nellaihelpline.com, the helpline directory and visitor guide for Tirunelveli (Nellai) and Tenkasi districts, in English and Tamil (`/ta/`).

Small PHP site with no database and no build step. PHP reads the listing files in `data/` and prints plain HTML pages, so Google sees every page in full.

## Changing content (no coding)

All listings are in four files. Edit them on GitHub in the browser (open the file, click the pencil, commit to a new branch, open a pull request).

| File | What it holds |
| --- | --- |
| `data/site.json` | Site phone, WhatsApp number and email |
| `data/emergency.json` | Emergency and helpline numbers, in groups |
| `data/directory.json` | Directory categories (hospitals, government offices, transport, utilities) and their listings |
| `data/places.json` | Tourist places for Tirunelveli and Tenkasi |

Rules for a listing:

- Every text field has an English version (`name`) and a Tamil version (`name_ta`). If the Tamil one is empty, English is shown.
- `"verified": true` makes the number tap-to-call. `"verified": false` shows it greyed out with a "to be verified" badge. Use `false` until you have checked the number.
- `district` is `tirunelveli`, `tenkasi` or `thoothukudi`.
- `map` is what to search for in Google Maps.
- A new category or place gets its own page automatically (`/directory/<slug>/`, `/visit/<slug>/`) and is added to the sitemap. The `slug` must be lowercase letters, numbers and dashes.
- Places also have `season` (best months, 1-12, used for "In season now" and the trip planner), `cluster` (area grouping for the planner) and `hours` (typical visit time).
- Place `kind` is one of `temple`, `food`, `river`, `waterfall`, `dam`, `wildlife`, `heritage`.
- Optional place fields for search and visitors (each text field also takes a `_ta` version). Leave any out and the page still works:
  - `seo_title`, `description`: override the Google title and description. By default the title is "Name, District: best time, how to reach" and the description is the summary plus a short line.
  - `timings`, `entry_fee`, `how_to_reach`: shown on the place page.
  - `images`: list of photos, e.g. `[{"src": "/assets/img/places/papanasam.jpg", "alt": "Papanasam temple by the river", "alt_ta": "…", "width": 1200, "height": 800, "credit": "Name"}]`. The first photo is shown on the page and used as the WhatsApp/Facebook share picture. Use your own photos or ones you have permission to use; keep them under about 200 KB (WebP or JPEG).
  - `faq`: list of questions, e.g. `[{"q": "Is bathing allowed?", "q_ta": "…", "a": "…", "a_ta": "…"}]`.
  - `lat`, `lng`: map coordinates (numbers). `opening_hours`: schema.org format, e.g. `"Mo-Su 05:00-12:00,16:00-21:00"`.
- `data/site.json` can also hold `"social": ["https://instagram.com/…", "https://youtube.com/@…"]` for the site's social profiles. While `phone` or `whatsapp` is still the `+91 00000 00000` placeholder, the site hides it and WhatsApp buttons go to the contact page instead.
- Namma Tea Kadai (our own tea shop) is the place with `"own": true` in `data/places.json`. It gets the brown featured card on the home page and a small card on Tenkasi place pages. Add its real `map` (shop name or address for Google Maps), `timings`, `opening_hours`, `lat`/`lng` and `images` there when ready. Places can also set `theme` (card colour, e.g. `chai`), `icon` and `schema_type`.
- A listing whose `phone` is the placeholder shows "Number coming soon". Directory listings can set `schema_type` (for example `TrainStation`, `BusStation`, `Airport`) for Google; otherwise the category decides it.

"Did you know?" facts are in `data/places.json` under `facts`. Interface text (menu, headings, buttons) in both languages is in `inc/strings.php`.

## Folder layout

| Path | What it is |
| --- | --- |
| `index.php` | Router: matches each URL to a page |
| `pages/` | One file per page type |
| `inc/` | Shared code: settings, helpers, header and footer, interface text |
| `data/` | Listing data (blocked from direct download) |
| `assets/` | CSS, JavaScript (planner, filters, dark mode), self-hosted fonts, icons, hero illustration |
| `.htaccess` | Sends page requests to `index.php`, blocks private folders, caching |
| `robots.txt`, `llms.txt`, `site.webmanifest`, `og-image.jpg` | Search, AI and sharing files. The sitemap is built automatically at `/sitemap.xml` |
| `router-dev.php` | Local preview only |

## Preview on your computer

```
php -S localhost:8000 router-dev.php
```

Then open http://localhost:8000.

## How publishing works

Same as sakthivelraja.ai. DirectAdmin's Git tool pulls this repo's `main` branch into `domains/nellaihelpline.com/public_html`.

1. Changes are made on a branch and opened as a pull request.
2. Merge the pull request into `main`.
3. In DirectAdmin, open **Advanced Features → Git**, open this repository, click **Pull**, then **Deploy**.

### First-time setup (once)

1. In DirectAdmin File Manager, download a backup of `domains/nellaihelpline.com/public_html`, then empty the folder (the old site's `login.php`, `images/` and other files should not stay online).
2. **Advanced Features → Git → Create**: repository `https://github.com/jsvraja/nellai-help-line` (private, so add the deploy key DirectAdmin shows under the repo's GitHub **Settings → Deploy keys**), branch `main`, target `domains/nellaihelpline.com/public_html`.
3. Click **Pull**, then **Deploy**.
4. In **SSL Certificates**, make sure the certificate is active and **Force SSL with https redirect** is on.
5. Open https://nellaihelpline.com/, https://nellaihelpline.com/ta/ and https://nellaihelpline.com/sitemap.xml to check.
6. Add the site to Google Search Console and submit `https://nellaihelpline.com/sitemap.xml`.

Needs PHP 8.0 or newer (DirectAdmin: **Domain Setup → PHP version**).
