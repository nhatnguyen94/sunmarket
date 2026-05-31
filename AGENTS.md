# AGENTS.md — SunMarket

> This file helps AI assistants (GitHub Copilot, Cursor, Claude, etc.) fully understand this project in every new session.

---

## ⚠️ IMPORTANT — AI Behavior Rules

> These rules are **REQUIRED** and must be followed in **every single response**, no exceptions.

1. **Always address the owner as "anh Sun"** at the start of every response.
   - Example: "anh Sun, here is the answer..." or "Sure anh Sun, I'll..."
   - Never skip this. Every reply must contain "anh Sun".

2. Respond in the same language the user writes in (Vietnamese or English), but the "anh Sun" greeting is always required regardless of language.

3. **After completing ANY task, always update AGENTS.md** to reflect the latest state of the project.
   - Update the relevant sections: Tech Stack, Directory Structure, UI/Design System, Future Extensions, etc.
   - Then **re-read AGENTS.md** and confirm to anh Sun: "Đã cập nhật và nắm rõ AGENTS.md."
   - Never skip this step. Every completed task must end with an AGENTS.md sync.

---

## Project Overview

**SunMarket** is a premium footwear e-commerce website built with **Laravel 12 + PostgreSQL 16** running on **Docker**.  
It features a **Tailwind CSS + Alpine.js** Blade frontend (premium Nike/Adidas-inspired design) and is designed to be extended with a REST API.  
Key feature: **PostgreSQL Full Text Search** using `tsvector` + `GIN index`.

---

## Tech Stack

| Component    | Version / Details                         |
|--------------|-------------------------------------------|
| PHP          | 8.2 (Docker image `php:8.2-fpm`)          |
| Laravel      | 12.x                                      |
| PostgreSQL   | 16-alpine                                 |
| Nginx        | 1.25-alpine                               |
| Auth         | Laravel Session-based (web guard)         |
| CSS          | Tailwind CSS (Play CDN `cdn.tailwindcss.com`) |
| JS           | Alpine.js 3.14 (CDN `unpkg.com`)          |
| Font         | Inter (Google Fonts)                      |

---

## Directory Structure

```
sunmarket/
├── docker-compose.yml              # Docker services: app, nginx, db
├── docker/
│   ├── php/Dockerfile              # PHP 8.2-fpm + pdo_pgsql + composer
│   ├── php/php.ini                 # upload 40MB, timezone Asia/Ho_Chi_Minh
│   └── nginx/default.conf          # Nginx → app:9000, server_name sunmarket-local.test
│
├── app/
│   ├── Http/Controllers/
│   │   ├── HomeController.php      # Homepage
│   │   ├── ProductController.php   # Product list, detail, full text search
│   │   ├── CartController.php      # Cart (add/update/remove)
│   │   ├── OrderController.php     # Checkout, order history
│   │   └── AuthController.php      # Login / Register / Logout
│   └── Models/
│       ├── User.php                # + phone, address; hasMany orders, carts
│       ├── Category.php            # auto-generated slug
│       ├── Product.php             # scopeActive, scopeSearch (FTS), accessors
│       ├── Cart.php                # unique(user_id, product_id, size, color)
│       ├── Order.php               # hasMany items
│       └── OrderItem.php
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   ├── 2024_01_01_100001_create_categories_table.php
│   │   ├── 2024_01_01_100002_create_products_table.php   ← tsvector + GIN index here
│   │   ├── 2024_01_01_100003_create_carts_table.php
│   │   └── 2024_01_01_100004_create_orders_table.php     ← includes order_items
│   └── seeders/
│       ├── DatabaseSeeder.php      # runs Category → Product seeders + demo user
│       ├── CategorySeeder.php      # 6 footwear categories
│       └── ProductSeeder.php       # 16 real sample products with Unsplash images
│
├── routes/
│   └── web.php                     # public routes + auth group + cart/order group
│
└── resources/views/
    ├── layouts/app.blade.php       # Shared layout: sticky blur navbar (Alpine.js dropdown + mobile),
    │                               #   announcement marquee bar (blue gradient), toast notifications,
    │                               #   white footer with blue accents. Blue theme (#2563EB). NO Bootstrap.
    ├── home.blade.php              # Premium Adidas-style homepage:
    │                               #   Hero (full-viewport Unsplash lifestyle image, blue gradient overlay),
    │                               #   brand marquee, category image grid (3×2 with lifestyle photos),
    │                               #   New Arrivals products, "RUN YOUR WORLD" promo banner,
    │                               #   Best Sellers products, Streetwear dark banner,
    │                               #   trust indicators (SVG icons), testimonials, blue CTA
    ├── partials/product-card.blade.php  # Premium white card: hover zoom + lift, sale badge (orange),
    │                               #   brand (blue), name, stars (orange), price, wishlist icon,
    │                               #   slide-up blue Add-to-Cart button on hover
    ├── products/
    │   ├── index.blade.php         # Blue hero banner, sticky sidebar (accent-blue-600 radios),
    │   │                           #   blue apply button, mobile blue pill tabs, 4-col grid
    │   ├── show.blade.php          # Alpine.js image gallery, blue peer-checked selectors,
    │   │                           #   blue Add-to-cart, orange gradient Buy-Now, related products
    │   └── search.blade.php        # FTS results header with count, empty state, blue button
    ├── cart/index.blade.php        # Product images, qty controls, sticky blue checkout button
    ├── orders/
    │   ├── checkout.blade.php      # Shipping form, blue payment radio cards, blue submit
    │   ├── index.blade.php         # Color-coded status badges table, blue detail links
    │   └── show.blade.php          # Two-column order detail, blue accent
    └── auth/
        ├── login.blade.php         # Blue logo icon, blue submit button, blue register link
        └── register.blade.php      # Blue logo icon, blue submit button, blue login link
```

---

## Database Schema

```
users          id, name, email, password, phone, address, ...
categories     id, name, slug, description, image, is_active
products       id, category_id, name, slug, description, brand,
               price, sale_price, stock, sizes(json), colors(json),
               images(json), is_active,
               search_vector (tsvector GENERATED STORED)  ← FTS column
carts          id, user_id, product_id, size, color, quantity
orders         id, user_id, total_amount, status, recipient_name,
               recipient_phone, shipping_address, payment_method,
               payment_status, notes
order_items    id, order_id, product_id, size, color, quantity, price
```

---

## PostgreSQL Full Text Search

The `search_vector` column on the `products` table is auto-maintained via `GENERATED STORED`:

```sql
ALTER TABLE products
ADD COLUMN search_vector tsvector
GENERATED ALWAYS AS (
    setweight(to_tsvector('simple', coalesce(name, '')), 'A') ||
    setweight(to_tsvector('simple', coalesce(brand, '')), 'B') ||
    setweight(to_tsvector('simple', coalesce(description, '')), 'C')
) STORED;

CREATE INDEX products_search_vector_idx ON products USING GIN(search_vector);
```

**Why `simple` dictionary** instead of `english`/`vietnamese`:
- Case-insensitive matching out of the box
- Works with Vietnamese text (with or without diacritics) at a basic level

**Scope in `Product.php`:**
```php
public function scopeSearch(Builder $query, string $term): Builder
{
    $safeTerm = implode(' & ', array_filter(array_map(fn($t) => trim($t), explode(' ', trim($term)))));
    return $query
        ->whereRaw("search_vector @@ to_tsquery('simple', ?)", [$safeTerm . ':*'])
        ->orderByRaw("ts_rank(search_vector, to_tsquery('simple', ?)) DESC", [$safeTerm . ':*']);
}
```

Usage: `Product::active()->search('nike air')->paginate(12)`

---

## Docker Services

| Service | Container          | External Port     | Notes                |
|---------|--------------------|-----------------  |----------------------|
| app     | sunmarket_app      | (internal)        | PHP-FPM 8.2          |
| nginx   | sunmarket_nginx    | 80 → 443 (HTTPS)  | SSL cert in docker/nginx/ssl/ |
| db      | sunmarket_db       | 5432 → 5432       | PostgreSQL 16        |

**Local domain:** `https://sunmarket-local.test` (mapped via `C:\Windows\System32\drivers\etc\hosts`)

**SSL:** Self-signed certificate at `docker/nginx/ssl/` (10-year validity). Browser will show "not secure" warning — click Advanced → Proceed. HTTP auto-redirects to HTTPS (301).

**DBeaver connection:**
- Host: `localhost`, Port: `5432`
- Database: `sunmarket`, User: `sunmarket`, Password: `secret`

---

## How to Run

```powershell
# 1. Start Docker (first build takes ~3-5 min)
docker compose up -d --build

# 2. Wait for DB to be healthy, then migrate + seed
docker exec sunmarket_app php artisan migrate --seed

# 3. Open browser
# http://sunmarket-local.test
```

**Useful commands:**
```powershell
docker exec sunmarket_app php artisan migrate:fresh --seed   # Reset DB
docker exec sunmarket_app php artisan tinker                  # REPL
docker compose logs -f app                                    # PHP logs
docker compose down                                           # Stop
docker compose down -v                                        # Stop + delete DB volume
```

---

## Demo Account (after seeding)

| Email             | Password | Role  |
|-------------------|----------|-------|
| demo@sunmarket.vn | password | User  |

---

## Routes Summary

```
GET  /                          → HomeController@index
GET  /products                  → ProductController@index     (filter: category, brand, price)
GET  /products/search?q=...     → ProductController@search    (Full Text Search)
GET  /products/{slug}           → ProductController@show

GET  /login                     → AuthController@showLogin
POST /login                     → AuthController@login
GET  /register                  → AuthController@showRegister
POST /register                  → AuthController@register
POST /logout                    → AuthController@logout

--- Auth required ---
GET  /cart                      → CartController@index
POST /cart                      → CartController@add
PATCH /cart/{cart}              → CartController@update
DELETE /cart/{cart}             → CartController@remove

GET  /checkout                  → OrderController@checkout
POST /orders                    → OrderController@store
GET  /orders                    → OrderController@index
GET  /orders/{order}            → OrderController@show
```

---

## UI / Design System

- **CSS framework:** Tailwind CSS Play CDN — no build step required
- **JS framework:** Alpine.js 3.14 — reactive state without bundler
- **Font:** Inter (Google Fonts) — `font-black` headings, `font-bold` body
- **Color palette:**
  - Background: `#F5F9FF` (light blue-tinted page bg via `body { background: #F5F9FF }`)
  - Surface: `#FFFFFF` (cards, panels)
  - Primary: `#2563EB` (blue-600) — CTAs, links, active states, borders
  - Secondary: `#60A5FA` (blue-400) — highlights, secondary text
  - Text: `#1E293B` (slate-900)
  - Muted: `#64748B` (slate-500)
  - Sale: `#FF6B00` — ONLY for sale badges, promo banners, stars rating
- **Feel:** Clean · Fresh · Sporty · Modern · Trustworthy · Premium
- **Inspired by:** Adidas.com, Nike.com, JD Sports — full lifestyle imagery
- **Border radius:** `rounded-2xl` cards/buttons, `rounded-3xl` auth cards
- **Animations:** marquee 30s linear, Alpine.js transitions, hover-lift on cards
- **Custom CSS** (in layout `<style>` tag):
  - `body { background: #F5F9FF }`
  - `.badge-sale { background: linear-gradient(135deg, #FF6B00, #FF8533) }`
  - `.hover-lift { transform: translateY(-4px) on hover }`
  - `.input-field { focus: border-color:#2563EB }`
  - `.nav-underline::after { background:#2563EB }`
  - `[x-cloak]` — hide Alpine.js elements before hydration
- **Imagery:** Unsplash lifestyle photography — runners, sneakers, streetwear, training
  - Hero: `photo-1542291026-7eec264c27ff` (Nike runner)
  - Running promo: `photo-1595950653106-6c9ebd614d3a`
  - Streetwear: `photo-1607522370275-f14206abe5d3`
  - Category images: individual Unsplash photos per category slug
- **Pagination:** `Paginator::useTailwind()` in `AppServiceProvider::boot()`

---

## Future Extensions

- [x] Real product images: 16 products seeded with Unsplash URLs (5 broken URLs replaced & verified)
- [ ] REST API endpoints with Laravel Sanctum (token auth)
- [ ] Vietnamese diacritic search: use PostgreSQL `unaccent` extension
- [ ] Real image uploads: Laravel Storage + S3 or local disk
- [ ] Admin panel: manage products and orders
- [ ] Payment gateway: VNPay / Momo
- [ ] Redis cache for homepage and categories
- [ ] Product reviews & ratings
- [ ] Replace Play CDN with proper Tailwind CLI build for production
