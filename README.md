<p align="center">
  <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1200&auto=format&fit=crop&q=80" alt="SunMarket Banner" width="100%"/>
</p>

<h1 align="center">☀️ SunMarket</h1>
<p align="center">
  <strong>Premium Footwear E-Commerce — Built for Speed, Style & Scale</strong><br/>
  <em>Nền tảng thương mại điện tử giày cao cấp — Nhanh · Đẹp · Chuyên nghiệp</em>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
  <img src="https://img.shields.io/badge/PostgreSQL-16-4169E1?style=for-the-badge&logo=postgresql&logoColor=white"/>
  <img src="https://img.shields.io/badge/Docker-Compose-2496ED?style=for-the-badge&logo=docker&logoColor=white"/>
  <img src="https://img.shields.io/badge/TailwindCSS-3.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white"/>
  <img src="https://img.shields.io/badge/Alpine.js-3.14-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white"/>
</p>

---

## 🇬🇧 English

### What is SunMarket?

SunMarket is a **full-stack premium footwear e-commerce platform** inspired by the design language of Nike, Adidas, and JD Sports. Built with Laravel 12 and PostgreSQL 16, it delivers a production-quality shopping experience — fast search, smooth UX, and a design that feels like a real brand.

### ✨ Key Features

| Feature | Details |
|---|---|
| 🔍 **Full Text Search** | PostgreSQL `tsvector` + GIN index — blazing fast product search |
| 🎨 **Premium UI** | Nike/Adidas-inspired design with Tailwind CSS & Alpine.js |
| 🛒 **Shopping Cart** | Session-based cart with live quantity controls |
| 📦 **Order Management** | Full checkout flow with order history & status tracking |
| 🔐 **Authentication** | Secure session-based login & registration |
| 📱 **Fully Responsive** | Mobile-first layout with animated mobile menu |
| 🐳 **Docker Ready** | One-command setup with Docker Compose |
| 🔒 **HTTPS** | Self-signed SSL with HTTP → HTTPS auto-redirect |

### 🛠️ Tech Stack

```
Backend  │ Laravel 12 · PHP 8.2-FPM · PostgreSQL 16-alpine
Frontend │ Tailwind CSS (Play CDN) · Alpine.js 3.14 · Inter Font
Infra    │ Docker Compose · Nginx 1.25-alpine · Self-signed SSL
Search   │ PostgreSQL Full Text Search (tsvector GENERATED STORED + GIN)
Auth     │ Laravel Session Guard (web)
```

### 🚀 Quick Start

**Prerequisites:** Docker Desktop, Git

```bash
# 1. Clone the repository
git clone https://github.com/your-username/sunmarket.git
cd sunmarket

# 2. Copy environment file
cp .env.example .env

# 3. Start Docker containers (first build ~3-5 min)
docker compose up -d --build

# 4. Run migrations & seed sample data
docker exec sunmarket_app php artisan migrate --seed

# 5. Open in browser
# https://sunmarket-local.test
```

> **Note:** Add `127.0.0.1 sunmarket-local.test` to your hosts file.
> Windows: `C:\Windows\System32\drivers\etc\hosts`
> macOS/Linux: `/etc/hosts`

### 🔑 Demo Account

```
Email:    demo@sunmarket.vn
Password: set via DEMO_USER_PASSWORD in .env
```

> ⚠️ **Change the default password** before deploying. Set `DEMO_USER_PASSWORD` in your `.env` file.

### 📂 Project Structure

```
sunmarket/
├── app/
│   ├── Http/Controllers/     # Auth, Product, Cart, Order controllers
│   └── Models/               # Eloquent models with FTS scope
├── database/
│   ├── migrations/           # DB schema (tsvector FTS column)
│   └── seeders/              # 16 real products with Unsplash images
├── resources/views/          # Blade templates (premium UI)
├── routes/web.php            # All application routes
├── docker/
│   ├── php/Dockerfile        # PHP 8.2-FPM image
│   └── nginx/default.conf    # Nginx + SSL config
└── docker-compose.yml        # Service orchestration
```

### 🎨 Design System

- **Primary color:** `#2563EB` (blue-600) — CTAs, links, badges
- **Sale accents:** `#FF6B00` — sale badges, star ratings
- **Background:** `#F5F9FF` — light blue-tinted page
- **Cards:** pure white `#FFFFFF` with hover lift animations
- **Typography:** Inter — `font-black` headings, clean body text

### ⚡ PostgreSQL Full Text Search

```sql
-- Auto-maintained tsvector column
ALTER TABLE products ADD COLUMN search_vector tsvector
GENERATED ALWAYS AS (
    setweight(to_tsvector('simple', coalesce(name, '')), 'A') ||
    setweight(to_tsvector('simple', coalesce(brand, '')), 'B') ||
    setweight(to_tsvector('simple', coalesce(description, '')), 'C')
) STORED;

CREATE INDEX products_search_vector_idx ON products USING GIN(search_vector);
```

Uses `simple` dictionary for Vietnamese-compatible case-insensitive search with prefix matching (`:*`).

### 📸 Pages Overview

| Page | Description |
|---|---|
| 🏠 Homepage | Full-viewport hero, brand marquee, category grid, featured products |
| 🏪 Product List | Sidebar filters (category / brand / price), responsive 4-col grid |
| 👟 Product Detail | Image gallery, size/color selectors, add-to-cart, related items |
| 🛒 Cart | Quantity controls, product thumbnails, sticky checkout button |
| 📋 Checkout | Shipping form, payment method selection |
| 📦 Orders | Order history with status badges, detailed order view |

---

## 🇻🇳 Tiếng Việt

### SunMarket là gì?

SunMarket là **nền tảng thương mại điện tử giày cao cấp** được xây dựng với thiết kế lấy cảm hứng từ Nike, Adidas và JD Sports. Dự án sử dụng Laravel 12 và PostgreSQL 16, mang lại trải nghiệm mua sắm chất lượng cao — tìm kiếm nhanh, UX mượt mà và giao diện chuyên nghiệp như một thương hiệu thật.

### ✨ Tính Năng Nổi Bật

| Tính năng | Mô tả |
|---|---|
| 🔍 **Full Text Search** | PostgreSQL `tsvector` + GIN index — tìm kiếm sản phẩm cực nhanh |
| 🎨 **Giao diện Premium** | Thiết kế phong cách Nike/Adidas bằng Tailwind CSS & Alpine.js |
| 🛒 **Giỏ hàng** | Giỏ hàng với điều chỉnh số lượng trực tiếp |
| 📦 **Quản lý đơn hàng** | Quy trình checkout đầy đủ, lịch sử & theo dõi trạng thái đơn |
| 🔐 **Xác thực người dùng** | Đăng nhập & đăng ký bảo mật bằng session Laravel |
| 📱 **Responsive hoàn toàn** | Giao diện mobile-first với menu mobile có animation |
| 🐳 **Docker sẵn sàng** | Chạy một lệnh duy nhất với Docker Compose |
| 🔒 **HTTPS** | SSL tự ký với tự động chuyển hướng HTTP → HTTPS |

### 🛠️ Công Nghệ Sử Dụng

```
Backend  │ Laravel 12 · PHP 8.2-FPM · PostgreSQL 16-alpine
Frontend │ Tailwind CSS (Play CDN) · Alpine.js 3.14 · Font Inter
Hạ tầng  │ Docker Compose · Nginx 1.25-alpine · SSL tự ký
Tìm kiếm │ PostgreSQL Full Text Search (tsvector GENERATED STORED + GIN)
Xác thực │ Laravel Session Guard (web)
```

### 🚀 Cài Đặt Nhanh

**Yêu cầu:** Docker Desktop, Git

```bash
# 1. Clone repository
git clone https://github.com/your-username/sunmarket.git
cd sunmarket

# 2. Copy file môi trường
cp .env.example .env

# 3. Khởi động Docker (lần đầu mất ~3-5 phút)
docker compose up -d --build

# 4. Migrate & seed dữ liệu mẫu
docker exec sunmarket_app php artisan migrate --seed

# 5. Mở trình duyệt
# https://sunmarket-local.test
```

> **Lưu ý:** Thêm `127.0.0.1 sunmarket-local.test` vào file hosts.
> Windows: `C:\Windows\System32\drivers\etc\hosts`

### 🔑 Tài Khoản Demo

```
Email:    demo@sunmarket.vn
Mật khẩu: đặt trong DEMO_USER_PASSWORD ở file .env
```

> ⚠️ **Đổi mật khẩu mặc định** trước khi deploy. Đặt `DEMO_USER_PASSWORD` trong file `.env` của bạn.

### 🗃️ Dữ Liệu Mẫu

- **6 danh mục:** Giày Thể Thao · Giày Chạy Bộ · Sneaker · Giày Cao Gót · Dép & Sandal · Giày Công Sở
- **16 sản phẩm thật** từ Nike, Adidas, Puma, Vans, Converse, Birkenstock, Clarks, ECCO và hơn nữa
- Ảnh thật từ Unsplash — không dùng placeholder

### 🛣️ Lộ Trình Phát Triển

- [x] Giao diện Premium (Tailwind + Alpine.js)
- [x] Full Text Search với PostgreSQL
- [x] Xác thực người dùng (login / register)
- [x] Giỏ hàng & Đặt hàng
- [x] HTTPS + Docker
- [ ] REST API với Laravel Sanctum
- [ ] Tích hợp thanh toán VNPay / Momo
- [ ] Trang Admin quản lý sản phẩm & đơn hàng
- [ ] Tìm kiếm tiếng Việt nâng cao với PostgreSQL `unaccent`
- [ ] Cache Redis cho trang chủ & danh mục
- [ ] Đánh giá & bình luận sản phẩm

---

## 🐳 Docker Services

| Service | Container | Port | Mô tả |
|---|---|---|---|
| `app` | `sunmarket_app` | internal | PHP-FPM 8.2 |
| `nginx` | `sunmarket_nginx` | 80, 443 | Web server + SSL |
| `db` | `sunmarket_db` | 5432 | PostgreSQL 16 |

**Lệnh hữu ích:**
```bash
docker exec sunmarket_app php artisan migrate:fresh --seed   # Reset DB
docker exec sunmarket_app php artisan tinker                  # REPL
docker compose logs -f app                                    # PHP logs
docker compose down                                           # Dừng
```

---

## 📄 License

MIT License — free to use, modify and distribute.

---

<p align="center">
  Built with ❤️ by <strong>Sun</strong> · Powered by Laravel + PostgreSQL + Docker
</p>