# nellaihelpline.com

Source for https://nellaihelpline.com, the helpline directory and visitor guide for Tirunelveli (Nellai) and Tenkasi districts, in English and Tamil (`/ta/`).

Small PHP site with no database and no build step. PHP reads the listing files in `data/` and prints plain HTML pages, so Google sees every page in full.

## Changing content (no coding)

All listings are in four files. Edit them on GitHub in the browser (open the file, click the pencil, commit to a new branch, open a pull request).

| File | What it holds |
| --- | --- |
| `data/site.json` | Site phone, the address the site sends mail from (`email`) and the inbox that gets contact form messages (`contact_to`) |
| `data/emergency.json` | Emergency and helpline numbers, in groups |
| `data/directory.json` | Directory categories (hospitals, police stations, government offices, transport, utilities) and their listings |
| `data/places.json` | Tourist places for Tirunelveli and Tenkasi |
| `data/food.json` | Food Zone: famous dishes, areas and food shops |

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
  - `images`: list of photos, e.g. `[{"src": "/assets/img/places/papanasam.jpg", "alt": "Papanasam temple by the river", "alt_ta": "…", "width": 1200, "height": 800, "credit": "Name"}]`. The first photo is shown on the page and used as the WhatsApp/Facebook share picture. Use your own photos or ones you have permission to use; keep them under about 200 KB (WebP or JPEG). Add `"focus": "top"` to a photo if cards cut off the top of a gopuram or a shop sign. For a Creative Commons photo (for example from Wikimedia Commons), also add `"source_url"` (the photo's page), `"license"` (e.g. `"CC BY-SA 4.0"`) and `"license_url"`; the credit line then links to both, as the licence asks. Food shops take `images` the same way, and the photo then replaces the icon on the shop's card.
  - `faq`: list of questions, e.g. `[{"q": "Is bathing allowed?", "q_ta": "…", "a": "…", "a_ta": "…"}]`.
  - `lat`, `lng`: map coordinates (numbers). `opening_hours`: schema.org format, e.g. `"Mo-Su 05:00-12:00,16:00-21:00"`.
- `data/site.json` can also hold `"social": ["https://instagram.com/…", "https://youtube.com/@…"]` for the site's social profiles. While `phone` is still the `+91 00000 00000` placeholder, the site hides it.
- Namma Tea Kadai (the featured store) is the place with `"own": true` in `data/places.json`. It gets the brown featured card on the home page and a small card on Tenkasi place pages. Its `map_url` (exact Google Maps pin), `timings`, `opening_hours`, `lat`/`lng`, `logo` and `images` are set there. Places can also set `theme` (card colour, e.g. `chai`), `icon` and `schema_type`.
- Directory listings can also set `sources`, a list of links where the number was found. It is not shown on the site.
- `added`: the date a listing went on the site, as `"YYYY-MM-DD"` (for example `"added": "2026-12-19"`). Put it on every new directory listing, place and food shop. For 30 days it shows a red **New** badge on the listing and appears in "New on Nellai Help Line" on the home page (newest 4 each for Directory, Visit Nellai and Food Zone). Change the 30 with `"new_days"` in `data/site.json`. Listings without `added` never show as new.
- A listing whose `phone` is the placeholder shows "Number coming soon". Directory listings can also set `map_url` (an exact Google Maps or share link) to use instead of the `map` search. Directory listings can set `schema_type` (for example `TrainStation`, `BusStation`, `Airport`) for Google; otherwise the category decides it.

"Did you know?" facts are in `data/places.json` under `facts`. Interface text (menu, headings, buttons) in both languages is in `inc/strings.php`.

## Contact form

Every "Ask us", "tell us" and "wrong number" link opens the form at `/contact/`. Each message is saved in the database, listed under "Messages" in `/admin/`, and emailed to `contact_to` in `data/site.json`. Pressing Reply in the mailbox answers the visitor when they gave an email address.

- It uses the same database, config file and spam protection as the Food Zone (see below). Limits: 10 messages a day per connection, 200 a day in all. Trip, taxi or stay help needs a phone number; every other topic needs an email.
- Mail is sent by the web server from `email` in `data/site.json`. If messages land in Gmail's Spam folder, mark one "Not spam", and check in DirectAdmin that SPF and DKIM are on for the domain.
- If a message could not be emailed it is still in `/admin/`, marked "Email not sent".

## Suggest a missing place (Visit Nellai)

`/visit/suggest/` (linked from the Visit Nellai page) lets visitors send a tourist place that is missing: name, district, nearest town, type, why visit, best time, timings and a Google Maps link. It uses the same database, config file and spam protection as the Food Zone (see below), so it turns on once that is set up; until then the page points people to the contact page.

Nothing a visitor sends appears on the site by itself. Open `/admin/` (same sign-in): new places are at the top under "Missing places". Check the place, press **Verified**, open **places.json entry** to copy a ready-made starting entry into `data/places.json`, fill in the rest (Tamil text, `season`, `cluster`, `hours`, photos) and press **Added** once it is live. **Reject** and **Block all from sender** remove spam. The limits for shop suggestions (3 a day per connection, 50 a day, 100 waiting) apply separately to place suggestions.

## Food Zone

`/food/` lists famous dishes and food shops, with filters by dish, area and time (open now, early morning, late night, pure veg). Each shop has its own page (`/food/<slug>/`) with ratings and short reviews.

Shops are in `data/food.json`:

- `dishes` and `areas` are the filter chips. Each shop has `area` (one area key) and `dishes` (list of dish keys).
- `opening_hours` uses the same format as places, e.g. `"Mo-Sa 12:00-15:00,17:00-22:00; Su 12:00-15:30"`. It drives "Open now". Leave it out when the hours are not known.
- `veg` is `veg`, `nonveg` or `both`. `type` is the Google type (`Restaurant`, `Bakery`, `CafeOrCoffeeShop`).
- `verified: false` shows a "please confirm before you go" note and greys out the phone. Set it to `true` once you have checked the shop.
- `featured: true` puts the shop in the big card at the top and on the list with a "Featured" badge (Namma Tea Kadai).
- `sources` records where each detail came from. It is not shown on the site.
- Add `images` only for photos you own or have permission to use.

### Food Zone ratings (one-time setup)

Ratings, reviews and "Suggest a kadai" need a MySQL database. Until it is set up, the pages still work and simply say ratings are coming soon.

1. DirectAdmin → **Account Manager → MySQL Management → Create new Database**. Name it e.g. `food`, let DirectAdmin create a user and password, and note all three (they appear as `USERNAME_food`).
2. DirectAdmin → **File Manager**, go to `domains/nellaihelpline.com/` (the folder that contains `public_html`, not inside it).
3. Create a file named `nellai-config.php` there. Copy the contents of `nellai-config.sample.php` from this repo into it and fill in the database name, user, password, a long random `secret` and an `admin_password`.
4. Open https://nellaihelpline.com/food/. The tables are created automatically on the first visit.

Moderation: open https://nellaihelpline.com/admin/, sign in with user `admin` and your `admin_password`. Approve or reject suggested shops (approved ones appear under "Suggested by visitors") and hide bad reviews.

Spam protection (nothing is written to the database until every check passes):

- Hidden trap field, and a form token signed with the time, the shop and the visitor's IP hash. A token cannot be reused for another shop or from another machine, and posts faster than 4 seconds or older than 6 hours are refused.
- One rating per shop per day, checked both by IP hash and by a signed browser cookie.
- Per connection: 5 ratings an hour, 15 a day, 3 suggestions a day.
- Site-wide caps, so even many IP addresses cannot flood the database: 20 ratings per shop an hour, 300 ratings a day, 50,000 ratings in total, 50 suggestions a day and 100 waiting suggestions. When a cap is hit, new posts are refused and a line is written to the PHP error log.
- No links or phone numbers in text; name 40 and review 400 characters at most.
- Written reviews wait for approval in `/admin/` (`moderate_reviews`). The admin page can hide everything from one sender in one click.
- Optional free captcha: add Cloudflare Turnstile keys to the config file to turn it on.

All limits can be changed in `nellai-config.php` (see `nellai-config.sample.php`).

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
