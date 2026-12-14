# FriesNBuns

A dynamic showcase website for **FriesNBuns** — smashed burgers, loaded fries and thick shakes, with multiple UK locations. There is **no ordering system** by design: the site shows off the menu, locations, offers and brand, and drives people to visit a restaurant in person.

Built on Laravel 12 (based on the `laravel-starter` kit), with a full admin panel for managing everything on the site.

## Pages

- **Home** — hero promo, featured menu items, categories, locations preview, latest offer, testimonials ("Hot Takes"), FNB Club signup
- **Menu** (`/menu`) — filter by category or search; each item has its own page (`/menu/{slug}`) with description, allergens and related items
- **Locations** (`/locations`) — one card per location with address, phone, Halal badge and a "Find Us" Google Maps link; each location has its own page (`/locations/{slug}`) with opening hours and an embedded map
- **About** (`/about`) — story, stats and values
- **Offers** (`/offers`) — current offers and testimonials
- **Franchising** (`/franchising`) — franchise perks + enquiry form
- **Contact** (`/contact`) — contact form + location contact cards
- **Privacy Policy / Terms** — editable in Admin → Company Details

## Admin panel

Log in at `/login` (see credentials below). From the admin sidebar you can manage:

- **Categories** — menu categories
- **Menu Items** — name, category, price, badge, allergens, image (upload or URL), featured flag
- **Locations** — address, contact details, opening hours, map URL, image, Halal flag
- **Offers** — title, description, valid note, image
- **Testimonials** — customer quotes and star ratings
- **Subscribers** — FNB Club (newsletter) signups from the website forms
- **Contact Messages** — messages from the Contact / Franchising forms (click View to read)
- **Company Details** — site name, logo, contact info, socials, privacy/terms text, SEO/analytics
- **Page SEO** — per-page meta titles/descriptions

## Setup

Requirements: PHP 8.2+, Composer, MySQL (a `friesnbuns` database), Node not required (assets are pre-built in `public/`).

```bash
cd C:\Users\sakib\Desktop\friesnbuns
composer install            # if vendor/ is missing
php artisan migrate:fresh --seed
php artisan serve --port=8010
```

Then open http://127.0.0.1:8010

> The `.env` file is already configured for local development (database `friesnbuns`, app URL `http://127.0.0.1:8010`). If port 8010 is busy on your machine, just use another port when serving, e.g. `php artisan serve --port=8020`.

## Admin login

| Role  | Email              | Password   |
|-------|--------------------|------------|
| Admin | admin@gmail.com    | 123456     |

**Please change the admin password after your first login** (Admin → Profile).

## Placeholder content — please replace

The seeder (`database/seeders/FriesnbunsSeeder.php`) fills the site with sample data so it looks complete out of the box:

- 4 sample locations (London Shepherd's Bush, Manchester, Birmingham, Leeds)
- 14 sample menu items with stock photos
- 3 sample offers and 4 sample testimonials

Replace them either in the admin panel (Locations / Menu Items / Offers / Testimonials) or by editing the seeder and re-running `php artisan migrate:fresh --seed`. Menu/location photos in the seed data are external image URLs — in the admin you can upload your own images (they are stored as WebP under `public/uploads/...`).

## Forms

- **FNB Club newsletter** (footer + home + offers pages) → saves to `newsletter_subscribers`, manageable under Admin → Subscribers.
- **Contact / Franchising forms** → saves to `contact_messages`, manageable under Admin → Contact Messages. No emails are sent automatically.

## Tech notes

- Laravel 12 + `laravel/ui` auth, Yajra DataTables, Intervention Image, `artesaos/seotools`
- SPA navigation on the frontend via `saakiiib/laravel-spa` (`@spa` links) — forms submit over AJAX and show toast messages
- Frontend styling: Bootstrap 5 + custom CSS in `public/resources/frontend/css/style.css` (Anton + Archivo fonts, black/cream/yellow/red theme)
