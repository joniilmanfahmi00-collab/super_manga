<div align="center">

# ⭕ SuperManga ✦

### ✦ A frosted-glass manga reader for Sensei ✦

<sub>Blue Archive-inspired pastel theme · Laravel 12 · Octane on FrankenPHP</sub>

<br />

<a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12.x-1F88E9?style=for-the-badge&amp;logo=laravel&amp;logoColor=white" alt="Laravel 12"></a>
<a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-8.2%2B-00AEEF?style=for-the-badge&amp;logo=php&amp;logoColor=white" alt="PHP 8.2+"></a>
<a href="https://laravel.com/docs/octane"><img src="https://img.shields.io/badge/Octane-FrankenPHP-00AEEF?style=for-the-badge&amp;logo=laravel&amp;logoColor=white" alt="Octane FrankenPHP"></a>
<a href="https://filamentphp.com"><img src="https://img.shields.io/badge/Filament-3.x-1F88E9?style=for-the-badge" alt="Filament 3"></a>
<a href="https://livewire.laravel.com"><img src="https://img.shields.io/badge/Livewire-Search-A0AEC0?style=for-the-badge&amp;logo=livewire&amp;logoColor=white" alt="Livewire"></a>
<a href="https://tailwindcss.com"><img src="https://img.shields.io/badge/Tailwind_CSS-4.x-00AEEF?style=for-the-badge&amp;logo=tailwindcss&amp;logoColor=white" alt="Tailwind CSS 4"></a>

</div>

---

> 🫧 **Sensei, welcome back to Kivotos!**
> This repository is **SuperManga** — a manga / comic reading site built on **Laravel 12**, with its catalogue synchronized from the **MangaDex API** (titles, covers, authors, tags, chapters and page images). Everything is served through **Laravel Octane on FrankenPHP**, with a **Filament 3** admin panel and a MangaDex scraper tucked inside it.
>
> The interface leans on a pastel **Blue Archive** palette with frosted-glass panels, bento grids and rounded corners. ✦

> [!NOTE]
> Local workspace: `C:\laragon\www\super_manga` (Laragon, Windows) · MySQL database `super_manga` · Queue, cache and sessions all on the `database` driver.

---

## 🧊 The Briefing

SuperManga is a small, self-hosted reading platform: a public reader for Sensei's visitors and a private control room for Sensei. Manga metadata and chapter images are pulled from MangaDex by a queued Artisan command, stored in MySQL with UUID primary keys, proxied through Jetpack for faster image loading, and finally surfaced in a responsive bento-style reader.

| Piece | Where it lives |
|---|---|
| Public reader | `routes/web.php` → `HomeController`, `MangaController` |
| Admin control room | `/admin` → Filament panel (`AdminPanelProvider`) |
| MangaDex synchroniser | `app/Console/Commands/SyncMangaDex.php` |
| Scraper UI | `app/Filament/Pages/MangaDexScraper.php` |
| Sitemap generator | `app/Jobs/GenerateSitemapJob.php` |
| Quick-search dropdown | `app/Livewire/SearchComponent.php` |
| Octane configuration | `config/octane.php` + `OCTANE_SERVER=frankenphp` |

---

## ✦ Feature Panels

### 🕮 Public reader

| Route | Name | What it does |
|---|---|---|
| `GET /` | `home` | Latest manga, 15 per page |
| `GET /manga/{manga:slug}` | `manga.show` | Manga details, chapters (newest first), tags, 5 random recommendations |
| `GET /manga/{manga:slug}/{chapter:slug}` | `manga.read` | Chapter reader with previous/next navigation and 5 recommendations |
| `GET /collection` | `collection` | Full catalogue, 18 per page |
| `GET /bookmark` | `bookmark` | Bookmark page (kept in the browser's LocalStorage / cookies) |
| `GET /search?q=…` | `search` | Searches title and description, 12 per page |
| `GET /admin` | Filament | Sensei's admin panel |

- **Live search dropdown** (`SearchComponent`): appears after two characters, shows at most five results.
- **Jetpack image proxy**: `Manga::jetpack_cover` and `Chapter::jetpack_images` rewrite `https://…` into `https://i2.wp.com/…` to dodge hotlink blocking and speed up covers.
- **SEO ready**: dynamic titles, descriptions, keywords, canonical URLs, Open Graph and Twitter cards in `components/layouts/app.blade.php`.
- **Adsterra slots**: `x-ads.adsterra` in the header, below the content and as a floating unit.
- **Extras**: custom 404 page, separate desktop and mobile navigation, paginated bento grid.

### 🛠 Sensei's control room

- Filament panel at `/admin`, amber primary colour, with login enabled.
- Dedicated **Manga Scraper** page (group *System Tools*):
  - Pick a language (`id` or `en`) and a manga limit.
  - Pressing **Mulai Sekrepan MangaDex** runs `Artisan::queue('mangadex:sync', …)`.
  - Reads `storage/logs/scraper.log` live and can clear it from the UI.

### 🛰 MangaDex synchronisation

```powershell
php artisan mangadex:sync --lang=id --limit=20
```

1. Calls `GET https://api.mangadex.org/manga` (ordered by `updatedAt`, includes `cover_art` and `author`, filtered by `availableTranslatedLanguage`).
2. Upserts into `mangas`, reusing the MangaDex ID as the UUID primary key.
3. Synchronises tags into `tags` and the `manga_tag` pivot.
4. For each manga, fetches up to 40 chapters and, for every new one, resolves the page images via the At-Home server (`baseUrl/data/hash/filename`), storing them as JSON in `images_data`.
5. Dispatches `GenerateSitemapJob` for each freshly saved chapter.

> [!TIP]
> MangaDex caps `limit` at 100 per request, so the command pages through `offset` until the requested total is reached, sleeping politely between calls to stay clear of rate limits.

### 🗺 Automatic sitemap

`GenerateSitemapJob` (queued) collects every manga slug plus the 10 000 most recent chapters, renders `resources/views/sitemap.blade.php` into XML, and writes `public/sitemap.xml`.

---

## 🧩 Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP `^8.2`, Laravel `^12.0` |
| High-performance server | Laravel Octane `^2.19` with FrankenPHP |
| Admin panel | Filament `^3.3` |
| Reactivity | Livewire |
| Frontend build | Vite `^6`, `laravel-vite-plugin`, Tailwind CSS `^4` |
| Database (local) | MySQL (`super_manga`), UUID migrations |
| Queue · Cache · Sessions | `database` driver |
| Data source | MangaDex API + At-Home image servers |
| Image proxy | Jetpack (`i2.wp.com`) |
| Ads | Adsterra |
| Dev tooling | Faker, Pail, Pint, Sail, Collision, PHPUnit 11 |

> 🎨 **Glass palette** (from `resources/css/app.css`): `ba-cyan #00AEEF` · `ba-blue #1F88E9` · `ba-white #FFFFFF` · `ba-cream #F4F7FC` · `ba-text #2D3748` · `ba-muted #A0AEC0`.
> **Typography**: *Borex* (headings) with *Space Grotesk* (body and numerals).

---

## 🗂 Repository Map

```text
app/
  Console/Commands/SyncMangaDex.php   # MangaDex -> database
  Filament/Pages/MangaDexScraper.php  # scraper UI at /admin
  Http/Controllers/
    HomeController.php               # GET /
    MangaController.php              # show, read, collection, bookmark, search
  Jobs/GenerateSitemapJob.php         # writes public/sitemap.xml
  Livewire/SearchComponent.php       # live search dropdown
  Models/
    Manga.php                        # HasUuids · chapters() · tags() · jetpack_cover
    Chapter.php                      # images_data cast to array · jetpack_images
    Tag.php                          # UUID · mangas()
  Providers/Filament/AdminPanelProvider.php

config/octane.php                    # FrankenPHP default, watch list, garbage 50 MB
routes/web.php                       # the six public routes above
database/migrations/                 # mangas · chapters · tags · manga_tag (+ Laravel defaults)
resources/views/
  home.blade.php
  manga/{show,read,collection,bookmark,search}.blade.php
  components/layouts/app.blade.php
  components/{manga-card,bento-box,footer,nav/*,ads/adsterra}.blade.php
  livewire/search-component.blade.php
  filament/pages/manga-dex-scraper.blade.php
  sitemap.blade.php
```

**Relationships**

- `mangas (1) ── (N) chapters` through `chapters.manga_id` (`cascadeOnDelete`).
- `mangas (N) ── (N) tags` through the `manga_tag` pivot.

---

## 🚀 Getting Started — Sensei's Checklist

### Prerequisites

- PHP 8.2+ with the usual Laravel extensions (and what FrankenPHP needs)
- Composer 2
- Node.js LTS + npm
- MySQL / MariaDB running (Laragon is fine)
- The FrankenPHP binary for Octane

### Installation

```powershell
cd C:\laragon\www\super_manga

# 1. PHP and JS dependencies
composer install
npm install

# 2. Environment
copy .env.example .env
php artisan key:generate

# 3. Configure .env, for example:
# APP_NAME=SuperManga
# APP_URL=http://super_manga.test      (or http://localhost:8000)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=super_manga
# DB_USERNAME=root
# DB_PASSWORD=
# QUEUE_CONNECTION=database
# CACHE_STORE=database
# SESSION_DRIVER=database
# OCTANE_SERVER=frankenphp

# 4. Create the empty super_manga database in MySQL, then:
php artisan migrate

# 5. Create the Filament admin user:
php artisan make:filament-user

# 6. Frontend
npm run dev          # development (watching)
# npm run build      # production

# 7. Serve the app (either option):
php artisan serve
# or through Octane:
php artisan octane:start --server=frankenphp --host=127.0.0.1 --port=8000 --watch
```

`composer run dev` (bundled with the project) launches `serve` + `queue:listen` + `pail` + `vite` together through `concurrently`.

---

## ⚡ Octane on FrankenPHP

Active configuration:

- `.env`: `OCTANE_SERVER=frankenphp`
- `config/octane.php`: `server => env('OCTANE_SERVER', 'roadrunner')`, watching `app`, `bootstrap`, `config/**/*.php`, `database/**/*.php`, `public/**/*.php`, `resources/**/*.php`, `routes`, `composer.lock` and `.env`; garbage collection at 50 MB; 30-second maximum execution time.

```powershell
# Once, if Octane was never installed:
php artisan octane:install --server=frankenphp

# Start:
php artisan octane:start --server=frankenphp --host=127.0.0.1 --port=8000

# Development with auto-reload:
php artisan octane:start --server=frankenphp --watch

# Tuning:
php artisan octane:start --server=frankenphp --workers=4 --max-requests=500

# Reload / stop / status:
php artisan octane:reload
php artisan octane:stop
php artisan octane:status
```

> 🫧 **Long-lived worker etiquette**: keep no request state in singletons or statics, and run `octane:reload` after changing configuration or `.env` (or rely on `--watch` whilst developing).

---

## 📮 Queue & the Scraper

The scraper runs on the database queue, so a worker must be alive:

```powershell
php artisan queue:listen --tries=1
# or:
php artisan queue:work
```

Manual runs:

```powershell
php artisan mangadex:sync --lang=id --limit=20
php artisan mangadex:sync --lang=en --limit=50
```

Through the panel:

1. Visit `/admin` and log in.
2. Open *System Tools → Manga Scraper*.
3. Choose a language and limit, then press **Mulai Sekrepan MangaDex**.
4. Watch `storage/logs/scraper.log` from the same page.

---

## 🌍 Environment Variables Worth Knowing

| Key | Local example | Purpose |
|---|---|---|
| `APP_NAME` | `SuperManga` | App name and tab title |
| `APP_URL` | `http://localhost:8000` | Used for canonical and Open Graph URLs |
| `DB_CONNECTION` | `mysql` | `.env.example` ships with `sqlite`; this machine uses MySQL |
| `DB_DATABASE` | `super_manga` | Create it before migrating |
| `QUEUE_CONNECTION` | `database` | Required for the scraper and sitemap jobs |
| `OCTANE_SERVER` | `frankenphp` | Which Octane server to boot |

---

## 🧪 Testing & Code Quality

```powershell
php artisan test
# or:
vendor\bin\phpunit

# Format with Laravel Pint:
vendor\bin\pint
```

---

## 📦 A Short Deployment Note

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan octane:start --server=frankenphp --host=0.0.0.0 --port=8000 --workers=4 --max-requests=500
# Keep Octane and queue:work alive with supervisor or systemd
```

Set the production `APP_URL` correctly (it feeds canonical, Open Graph and the sitemap), and make sure the queue worker may write to `public/sitemap.xml`.

---

## 📜 Licence

The Laravel skeleton is open-sourced under the [MIT licence](https://opensource.org/licenses/MIT). The SuperManga application code in this repository follows the project's own licence unless stated otherwise. Manga metadata, covers and chapter images originate from MangaDex and remain subject to MangaDex's terms. ⭕

<div align="center">

<sub>Made with 🫧 frosted glass and a little Kivotos spirit · SuperManga ✦</sub>

</div>
