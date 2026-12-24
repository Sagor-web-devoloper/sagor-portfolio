# Md Sagor Hossain — Portfolio Website

Concept G neo-brutalism portfolio. Laravel 13 + Livewire 4 + Alpine.js + MySQL (production) / SQLite (local test).
Domain target: **portfolio.bismillastore.xyz**

## ⚠️ First things after install
1. **Change the admin password immediately.** Seeded admin:
   `admin@portfolio.bismillastore.xyz` / password from `ADMIN_PASSWORD` env, fallback `ChangeMe@12345`.
   Never deploy to production with the fallback password.
2. Demo client `client@example.com / Client@12345` — delete or change before launch.
3. Sample testimonials are seeded inactive (`is_sample`) — replace with real reviews in Admin → Testimonials, then activate.
4. Projects/clients counters are blank in Settings until Boss sets real numbers.
5. Photo `public/images/sagor.jpg` is only 120×150px — upload a bigger photo in Admin → Settings/Media for a sharper hero.
6. Fiverr link points to `https://www.fiverr.com/sagor_writer` (the edit URL Boss shared is not public).

## Local run (SQLite)
```bash
composer install
cp .env.example .env
php artisan key:generate
# in .env set DB_CONNECTION=sqlite and create database/database.sqlite
php artisan migrate --seed
php artisan serve
```
Admin: `/admin/login` · Client portal: `/portal/login`

## Production — cPanel/shared hosting
1. Create MySQL database + user in cPanel; note credentials.
2. Upload ZIP, extract outside/inside `public_html` so that the Laravel `public/` folder is the document root
   (subdomain `portfolio.bismillastore.xyz` → set document root to `.../portfolio-website/public`).
3. `composer install --no-dev --optimize-autoloader` (or upload vendor if no SSH/composer on host).
4. Copy `.env.example` to `.env`: set `APP_ENV=production`, `APP_DEBUG=false`,
   `APP_URL=https://portfolio.bismillastore.xyz`, MySQL `DB_*`, strong `ADMIN_PASSWORD`.
5. `php artisan key:generate && php artisan migrate --seed --force`
6. `php artisan storage:link`, make `storage/` and `bootstrap/cache/` writable.
7. `php artisan config:cache && php artisan route:cache && php artisan view:cache`
8. Enable SSL (AutoSSL/Let's Encrypt), force HTTPS.
9. Cloudflare (optional, recommended): proxy DNS, SSL Full (Strict), Bot Fight Mode on,
   cache rule for `/images/* /css/* /js/*`, hotlink protection on.
10. Cron (optional): `* * * * * php /path/artisan schedule:run`

## Production — VPS
Nginx/Apache document root → `public/`, PHP 8.2+ with pdo_mysql, mbstring, xml, curl, zip, gd.
Same .env + migrate steps as above. Queue worker only needed if mail/queue features are enabled later.

## Admin Panel (one place control)
`/admin` — Dashboard stats; CRUD: Projects/Case Studies, Blog, Services, Pricing, Testimonials,
FAQ, Chatbot Answers, Users, Client Projects; Settings (name, photo, WhatsApp, email, socials,
offer banner, analytics ID, right-click deterrent, SEO meta); Messages inbox; Leads
(quote/audit/newsletter/booking/lead-magnet); Media upload (images ≤5MB, no SVG for security);
Backup JSON export. Editor role cannot access Users/Settings/Backup.

## Features
Home/Work/Case Study/Blog/Contact/Portal/Audit/Search/404/CV pages; animated hero, marquee,
services, work filter+search (Livewire), before/after slider, about, skills, process, timeline,
testimonials, pricing BDT/USD toggle, quote calculator (Livewire, printable), referral, GitHub,
social cards, FAQ, newsletter, lead magnet, WhatsApp widget, rule-based chatbot (DB answers),
book-a-call, client portal (progress/milestones/files/messages), free audit tool (SSRF-protected,
labelled estimate), dark/light, EN/BN toggle, PWA, SEO meta/OG/schema/sitemap/robots.

## Security notes (honest)
CSRF, validation, honeypot + rate limits, login throttling, security headers, upload validation,
role middleware, hashed passwords. 2FA is not built in — use a strong unique admin password;
add TOTP package later if needed. **A public website's design cannot be made 100% copy/mirror-proof**
(anyone who can view it can screenshot it). Mitigations included: server-side rendering (code not exposed),
right-click deterrent toggle (Settings), copyright footer; use Cloudflare bot/hotlink protection and
DMCA takedown if copied. Admin/data protection is the real security boundary.
Concept project visuals are labelled "Concept"; NIIMS visual is a labelled system preview, not a client screenshot claim.
Email notifications are not configured — messages/leads are saved in Admin inbox. Configure SMTP in `.env` + mailables later if wanted.

## Tests
`php artisan test` — feature tests for public pages, forms, admin, portal, chatbot, audit SSRF block, Livewire components.
