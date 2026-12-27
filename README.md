# BIGS — Bigs Car Rental (Antigua)

## 1. What this site is

The website for Bigs Car Rental and Taxi Service (bigscarrental.com), English Harbour, Antigua. It has six
pages in the menu, Rentals (home), Taxi, V.I.P., Antigua, F.A.Q. and Contact, plus About (not in the
menu) and Book Now.

- **Rental bookings are made in the HQ Rentals widget**: the booking box on the home page sends customers to
  `/book-now`, where HQ's booking steps run. HQ Rentals is the company's rental software
  (bigs-car-rental-2.bigscarrental.com); this site never sees a booking.
- **Taxi and VIP escort requests** are forms on `/taxi` and `/vip`. Each request is stored (`transfer_requests`,
  listed in the admin under Requests, where the office marks it confirmed or cancelled) and emailed to the office
  (the addresses in `CONTACT_EMAIL`); the customer gets a confirmation with their details, saying the office will
  confirm (replies go to the office). The forms have a hidden spam field, a rate limit and hCaptcha.
- **Structured data for search engines**: every page (except the 404) carries the business's details as schema.org
  JSON-LD (`app/data/structured_data.php`): name, email, both phone numbers, English Harbour. The home page adds the
  rental fleet (each car, its seats, 4WD, transmission and prices) and `/faq` every question and answer; both come
  from the database, so they follow the admin. Keep the business details in step with the Contact page and the
  footer when those change.
- **Content is edited in the admin portal** at `/admin`: the vehicles and their three fleets (rental, taxi,
  VIP), the home page intro and its feature boxes, the FAQ (starred questions also appear on the home page under
  "Things to Know About Your Rental") and the Antigua page's text and links. Formatted texts are written in a
  Word-like editor.

Built on Tropical core (`core/`, see `core/VERSION`); the rules every site follows are in `core/STANDARD.md`.

Search engines may list the site on production: pages say `index, follow` there (with a canonical link), and
`noindex, nofollow` on staging, locally and on the 404 page (`app/partials/header.php`). Staging also sends an
`X-Robots-Tag` header on every response (core and `public/.htaccess`). `public/sitemap.xml` lists the public
pages; keep it in step when a page is added.

## 2. Where it lives

| | |
|---|---|
| Production | https://bigscarrental.com (branch `main`); bigscarrental.net redirects here |
| Staging | https://staging.bigscarrental.com (branch `staging`) |
| Server | Tropical Studios InMotion VPS, cPanel account in `site.json` |
| Code on the server | `/home/<cpanel user>/sites/bigscarrental.com/production/` and `…/staging/`, outside `public_html`; each domain's document root is that folder's `public/` |
| Database | MySQL; name and user are in the server's `.env` (`DB_NAME`, `DB_USER`) |
| Email | PHP `mail()` from the server (`MAIL_DRIVER=mail`), sent as info@bigscarrental.com; recipients in `.env` |
| Bookings | HQ Rentals (bigs-car-rental-2.bigscarrental.com), not this site |
| Spam check | hCaptcha (keys in `.env`) |
| PHP | 8.1 or newer (version in `site.json`) |

## 3. How to edit content

**Log in at `/admin`.** Saving never reloads the page: forms are sent in the background and the result appears
in place, with the message as a pop-up at the bottom. Every change is recorded in the audit log, with what it
was before and after.

- **Requests** (the first screen after logging in). Every taxi and VIP escort request, newest first, with the
  number still New next to "Requests" in the menu. Filter by status or by taxi/VIP; open one for the customer's
  details and mark it Confirmed or Cancelled. Customers' details are not written to the audit log.
- **Vehicles.** One tab per fleet, and one with every vehicle:
  - *Rental fleet*: the vehicles on the home page under "Our Rental Fleet", with their prices. The filter tabs
    above them (Compact, Mid Size, Jeep, Truck, Van, Luxury) come from each vehicle's category; a tab only
    appears when the fleet has a vehicle in that category. "Order by price, lowest first" puts the fleet in the
    old site's order in one click.
  - *Taxi fleet* and *VIP fleet*: the vehicles on the Taxi and V.I.P. pages (name and photo only).
  - In each fleet, drag ⠿ to reorder (or focus it and use the arrow keys); it saves by itself. "Take off"
    removes a vehicle from that fleet only; "Add to this fleet" adds one at the end.
  - A vehicle can be in several fleets (the Toyota Hiace is in taxi and VIP). On a vehicle's own page: name,
    category, the two prices, seats, 4WD, manual, the fleet checkboxes and the photo. A vehicle in no fleet is
    shown nowhere. Deleting a vehicle cannot be undone; unticking its fleets hides it instead.
  - Prices are only what the home page shows. HQ Rentals does not tell this site its prices, so **when a price
    changes in HQ, change it in the admin too.**
- **Home page.** The intro section under the booking box ("Need a Rental Car in Antigua?"): heading,
  subheading, the text under the boxes, and the feature boxes (add, edit, delete, drag to reorder; each has an
  icon from the site's set, a title and a short text).
- **FAQ.** Every question on the FAQ page, in order (drag to reorder). The star puts a question on the home page
  too, under "Things to Know About Your Rental", in the same order as the FAQ page.
- **Antigua.** The page's text, and the list of links under it (edit, add, delete, drag to reorder).
- **Admin users, Audit log, Password:** manage the admin accounts.

**The editor** (`public/admin/assets/editor.js`) offers bold, italics, underline, bulleted and numbered lists,
links and, on the Antigua text, two sizes of subheading. Text pasted from Word or a web page keeps that
formatting and loses everything else (fonts, colours, sizes). The server cleans every text again before saving
and before showing it (`app/data/rich_text.php`), so nothing but that short list of formatting can reach the
pages.

**Everything else** is plain HTML in `app/pages/` (the mastheads, the taxi and VIP page texts, the contact
details, About, Book Now), the menu and footer in `app/partials/`, and the request email in
`app/partials/emails/transfer.php`. Edit the words between the tags; leave anything inside `<?= ... ?>` or
`<?php ... ?>` alone. Then: commit → push to `staging` → check the staging site → open a pull request from
`staging` into `main` on GitHub → merge.

Styles are in `public/assets/css/site.css`; behaviour (header, menu, fleet filter, request forms) in
`public/assets/js/site.js`. The font (Plus Jakarta Sans, SIL Open Font License) is in `public/assets/fonts/`.

**The HQ booking widget** (`app/pages/home.php` and `app/pages/book-now.php`) loads HQ's script, which loads more
from HQ's own hosts. The browser only allows the hosts listed under `csp` in `config/config.php`. If the booking
box or Book Now page ever comes up empty, open the browser console: a "violates the following Content Security
Policy directive" message names the host to add there.

## 4. Running it locally

Needs PHP 8.1+ (with `mysqli`, `curl` and `gd`) and a local MySQL or MariaDB (MAMP is fine).

```sh
cp .env.example .env              # set APP_ENV=local, APP_URL=http://127.0.0.1:8080, your DB_* values, MAIL_DRIVER=log
php core/bin/migrate.php          # creates all tables (and the page content) in an empty database
mysql -u USER -p DB_NAME < database/seeds/0001_sample_vehicles.sql   # the vehicles (local only)
php app/bin/import-vehicle-photos.php                                # vehicle photos into public/uploads/vehicles/
php core/bin/create-admin.php you@example.com "Your Name"            # asks for a password
php -S 127.0.0.1:8080 -t public public/index.php
```

Then open http://127.0.0.1:8080 and http://127.0.0.1:8080/admin. Vehicle photos are not in git; the import
script fetches the original set (photos changed later in the admin are only on the server). With
`MAIL_DRIVER=log`, emails are written to `storage/logs/mail.log` instead of being sent. For the forms, use
hCaptcha's test keys (in `.env.example`): the box always passes.

Before pushing, run `php core/bin/check-layout.php` (it checks the repo still matches the standard layout).

## 5. Deploying

Push to `staging` → staging.bigscarrental.com within a minute or two. Merge a pull request from `staging` into
`main` → production. Nobody pushes to `main` directly.

How it works: on every push GitHub runs the `ci` workflow. Its `checks` job checks PHP syntax and the layout.
When that passes on `staging` (or on `main`, for a merged pull request from `staging`), the `deploy` job rings
the site's deploy doorbell (`https://<domain>/_deploy`) and waits. The server then runs `core/bin/deploy.sh`,
which verifies the commit with GitHub again, backs up the database to `storage/backups/`, runs the new
migrations and switches the site to the new commit. If anything is wrong (uncommitted changes on the server,
failed checks, a failed migration) the site stays as it was and the `deploy` job fails on GitHub with the reason.
A direct push to `main` is never deployed. Log: `storage/logs/deploy.log`. Deploys never touch `public/uploads/`,
`storage/` or `.env`.

**Setting up a checkout on the server** (once per branch; production uses `main` and `production/`):

1. cPanel → Git Version Control → Create: clone `https://github.com/<owner>/<repo>.git` into
   `/home/<cpanel user>/sites/bigscarrental.com/staging`, branch `staging`.
2. Database: staging gets its own copy of the live database (export, import into a new one); production keeps
   the existing database. Give the user SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, REFERENCES on it.
3. Create `.env` from `.env.example` and `chmod 600 .env`:
   - `APP_ENV=staging`, `APP_URL=https://staging.bigscarrental.com` (production: `APP_ENV=production`,
     `APP_URL=https://bigscarrental.com`) and the `DB_*` values.
   - `MAIL_DRIVER=mail`, `MAIL_FROM=info@bigscarrental.com`, `MAIL_FROM_NAME=Bigs Car Rental`.
   - `CONTACT_EMAIL`: the addresses that get the taxi and VIP requests (the old site sent them to
     info@bigscarrental.com and jrainey@tropicalstudios.com). Several are allowed, comma-separated.
   - `HCAPTCHA_SITE_KEY` and `HCAPTCHA_SECRET_KEY`: staging may use the test keys; production needs real ones
     from the hCaptcha dashboard.
   - On staging, set `MAIL_REDIRECT_TO` to your own address: every email then goes only to you. Leave it empty
     to send nothing and only log.
4. Point the domain's document root at `…/staging/public` (untick "Share document root") and set its PHP
   version in MultiPHP Manager. If cPanel changes `public/.htaccess`, undo that change
   (`git checkout -- public/.htaccess`) so the checkout stays clean.
5. In Terminal, from the checkout:
   - `php app/bin/check-schema.php`: compares the database with `database/migrations/0001_baseline.sql` (read-only).
     It must say "The database matches the baseline"; if it lists a PROBLEM, stop and sort that out first.
   - `php core/bin/migrate.php --mark-applied=site/0001_baseline.sql` (the table already exists and the file
     would fail on it), then `php core/bin/migrate.php`: core's admin tables, `0002` (the fleets and photo
     names, filled so every page shows what it showed before), `0003` (the page content, filled with the old
     site's text) and `0004` (the forms' rate limit).
   - `php app/bin/import-vehicle-photos.php ~/public_html/_domains/bigscarrental.com` copies the vehicle photos
     from the old site's folder into `public/uploads/vehicles/` (`700/` for the site, `original/`) and checks
     every vehicle has one. Without a folder it downloads them from GitHub, from the old site's last commit (the
     old repo kept them in Git LFS; no git-lfs is needed). `--dry-run` shows what it would do.
   - `php core/bin/create-admin.php <email> "<name>"`.
6. Doorbell: generate a secret (`openssl rand -hex 32`), put it in the checkout's `.env` as `DEPLOY_SECRET=…` and
   in the GitHub repo as the Actions secret `DEPLOY_SECRET` (same value for staging and production).
7. Optional: cPanel → Cron Jobs → every 15 minutes, a safety net that retries a deploy if a ring was lost
   (without it, re-run the failed `deploy` job on GitHub):
   `/bin/bash /home/<cpanel user>/sites/bigscarrental.com/staging/core/bin/deploy.sh`

Old addresses keep working: `/taxi.php`, `/faq.php`, `/about-bigs.php`, `/index.php?page=faq`, the old booking
pages (`/reservation-form.php`, `/rental-form.php` → `/book-now`), `/images/…` and the like redirect to the new
ones (`app/redirects.php` and `app/routes.php`).

## 6. Server-only data and backups

None of these are in git; they exist only on the server and must be backed up there:

- `.env` — settings, database password, hCaptcha keys, email addresses
- `public/uploads/` — vehicle photos (`vehicles/700/` for the site, `vehicles/original/` as uploaded)
- `storage/` — logs, sessions, cache, and the database backup taken before each deploy (`storage/backups/`, newest 10)
- the MySQL database (vehicles, page content, admin accounts and the audit log)

## 7. Database

Schema changes are plain SQL files in `database/migrations/`, applied in file-name order by
`php core/bin/migrate.php` (core's own tables come from `core/migrations/`). Applied files are recorded in the
`schema_migrations` table and never run twice. `--dry-run` lists what would run.

To change the schema, add the next numbered file (e.g. `0005_add_vehicle_colour.sql`) with one change in it.
Never edit a migration that has already run anywhere.

**Additive only:** during a deploy, the old code may briefly run against the new schema. Add tables and nullable
columns; do not rename or drop anything in the same release as the code that stops using it.

`0001_baseline.sql` describes the one table the old site had. On a database that already has it, check it with
`php app/bin/check-schema.php`, then record the file without running it:
`php core/bin/migrate.php --mark-applied=site/0001_baseline.sql`.

Tables:

- `vehicles`: name, category (`type`), prices, seats, 4WD, manual, photo, and its place in each fleet
  (`rental_position`, `taxi_position`, `vip_position`; NULL = not in that fleet). `showing` and `price_week` are
  left from the old site and not used.
- `faqs`, `page_texts`, `feature_boxes`, `antigua_links`: the page content (see `app/data/content.php`).
- `form_attempts`: the request forms' rate limit (one row per submission, cleared after a day).
- `admin_users`, `admin_audit_log`, `admin_login_attempts`, `schema_migrations`: core's.

`database/seeds/` holds sample data for local development only. Never load it on staging or production.
