 <div align="center">

<!-- TODO: Replace with your Blue Archive-inspired waifu illustration URL -->
<img src="https://www.citypng.com/public/uploads/preview/hd-klee-genshin-impact-game-character-png-733961695141827ygs4xwbjqs.png" width="220" alt="SuperManga Waifu Character Illustration" />

<br />

# SuperManga

### A Little Library for Your Manga Adventures ✦

**Your personal manga sanctuary, Sensei.**

<sub>Blue Archive-inspired · Pastel Glass UI · Built with Laravel</sub>

<br />

<img src="https://img.shields.io/badge/Laravel-12.x-56B9E9?style=for-the-badge&logo=laravel&logoColor=white" />
<img src="https://img.shields.io/badge/PHP-8.2%2B-7C9DE8?style=for-the-badge&logo=php&logoColor=white" />
<img src="https://img.shields.io/badge/Octane-FrankenPHP-72C9E8?style=for-the-badge&logo=frankenphp&logoColor=white" />
<img src="https://img.shields.io/badge/Filament-3.x-A6A0F5?style=for-the-badge" />
<img src="https://img.shields.io/badge/Livewire-Search-F08DBB?style=for-the-badge&logo=livewire&logoColor=white" />
<img src="https://img.shields.io/badge/Tailwind_CSS-4.x-72C9E8?style=for-the-badge&logo=tailwindcss&logoColor=white" />

<br />
<br />

[ ✦ Explore the Repository ](#-getting-started) · [ Technical Overview ](#-tech-stack) · [ Installation ](#-installation)

<br />

<sub>✦ Welcome back, Sensei. Your next chapter awaits. ✦</sub>

</div>

---

<div align="center">

### SYSTEM NOTIFICATION

**Welcome to SuperManga, Sensei!**

</div>

SuperManga is a self-hosted manga and comic reading platform built with **Laravel 12**. Its catalogue is synchronized with the **MangaDex API**, including manga titles, covers, authors, tags, chapters, and page images.

Powered by **Laravel Octane on FrankenPHP**, accompanied by a **Filament 3** administration panel and an integrated MangaDex scraper.

The interface takes inspiration from the soft pastel atmosphere of **Blue Archive**, featuring frosted-glass aesthetics, rounded surfaces, subtle colors, and responsive bento layouts.

> 🫧 A comfortable little corner for your manga collection.

<details>
<summary><strong>📌 Development Environment</strong></summary>

- Workspace: `C:\laragon\www\super_manga`
- Environment: Laragon on Windows
- Database: MySQL (`super_manga`)
- Queue: `database`
- Cache: `database`
- Sessions: `database`

</details>

---

## 🧊 Project Overview

SuperManga consists of two primary environments:

| Environment | Description |
|---|---|
| 🌸 Public Reader | Manga discovery, catalogue, bookmarks, and chapter reading |
| 🛰 Administration | Manga management, MangaDex synchronization, and scraper monitoring |

Manga metadata and chapter images are retrieved through queued Artisan commands, stored in MySQL using UUID primary keys, proxied through Jetpack for image loading, and presented through a responsive bento-style interface.

### System Architecture

| Component | Location |
|---|---|
| Public reader | `routes/web.php` → `HomeController`, `MangaController` |
| Admin control room | `/admin` → Filament panel |
| MangaDex synchronizer | `app/Console/Commands/SyncMangaDex.php` |
| Scraper interface | `app/Filament/Pages/MangaDexScraper.php` |
| Sitemap generator | `app/Jobs/GenerateSitemapJob.php` |
| Live search | `app/Livewire/SearchComponent.php` |
| Octane configuration | `config/octane.php` |

---

## ✦ Feature Collection

### 🌸 01. Public Manga Reader

| Route | Name | Description |
|---|---|---|
| `GET /` | `home` | Latest manga, 15 per page |
| `GET /manga/{manga:slug}` | `manga.show` | Manga details, chapters, tags, recommendations |
| `GET /manga/{manga:slug}/{chapter:slug}` | `manga.read` | Chapter reader with previous/next navigation |
| `GET /collection` | `collection` | Complete manga catalogue, 18 per page |
| `GET /bookmark` | `bookmark` | Browser-based bookmarks using LocalStorage / cookies |
| `GET /search?q=…` | `search` | Manga title and description search |
| `GET /admin` | Filament | Administration panel |

**Reader highlights**

- 🔎 Live search dropdown appears after two characters and displays up to five results.
- 🖼 Jetpack image proxy for manga covers and chapter images.
- 🏷 Manga tags and metadata synchronization.
- 📚 Chapter navigation and recommendations.
- 🔖 Browser-based bookmark functionality.
- 🌐 Dynamic SEO metadata, canonical URLs, Open Graph, and Twitter cards.
- 📢 Adsterra advertising placements.
- 📱 Responsive desktop and mobile navigation.
- 🧩 Custom 404 page and paginated bento grid.

### 🛰 02. Sensei's Administration Room

The administration panel is powered by Filament 3 and available at `/admin`.

**Manga Scraper**

Located under *System Tools → Manga Scraper*.

Features:

- Select synchronization language (`id` or `en`).
- Configure the manga synchronization limit.
- Queue synchronization through Artisan.
- Monitor `storage/logs/scraper.log` directly from the interface.
- Clear scraper logs through the administration panel.

Command execution:

```powershell
php artisan mangadex:sync --lang=id --limit=20
```

### 🗺 03. MangaDex Synchronization

The synchronization process retrieves manga data from MangaDex and stores it locally.

**Workflow**

1. Request manga metadata from `GET https://api.mangadex.org/manga`.
2. Retrieve manga covers and author information.
3. Upsert manga records using MangaDex IDs as UUID primary keys.
4. Synchronize tags into `tags` and the `manga_tag` pivot table.
5. Retrieve up to 40 chapters for each manga.
6. Resolve chapter page images through MangaDex At-Home servers.
7. Store image information as JSON in `images_data`.
8. Dispatch `GenerateSitemapJob` for every newly saved chapter.

> [!TIP]
> MangaDex limits each request to 100 records. The synchronization command handles pagination through `offset` and introduces delays between requests to avoid unnecessary API pressure.

### 🧭 04. Automatic Sitemap Generation

`GenerateSitemapJob` generates an XML sitemap asynchronously.

It collects:

- Manga slugs.
- The 10,000 most recent chapters.

The generated XML is rendered through:

`resources/views/sitemap.blade.php`

Output:

`public/sitemap.xml`

---

## 🧩 Technology Stack

| Layer | Technology |
|---|---|
| Backend | PHP `^8.2`, Laravel `^12.0` |
| Application Server | Laravel Octane `^2.19` |
| Runtime Server | FrankenPHP |
| Administration | Filament `^3.3` |
| Reactive Components | Livewire |
| Frontend Build | Vite `^6` |
| CSS Framework | Tailwind CSS `^4` |
| Database | MySQL / MariaDB |
| Primary Keys | UUID |
| Queue | Database Driver |
| Cache | Database Driver |
| Sessions | Database Driver |
| Manga Data | MangaDex API |
| Chapter Images | MangaDex At-Home |
| Image Proxy | Jetpack (`i2.wp.com`) |
| Advertising | Adsterra |
| Development Tools | Faker, Pail, Pint, Sail |
| Testing | PHPUnit 11 |

### 🎨 Visual Identity

The interface uses a soft pastel palette inspired by Blue Archive's visual atmosphere.

| Color | Hex | Usage |
|---|---|---|
| 🩵 BA Cyan | `#00AEEF` | Primary accents |
| 💙 BA Blue | `#1F88E9` | Interactive elements |
| 🤍 BA White | `#FFFFFF` | Glass surfaces |
| 🌫 BA Cream | `#F4F7FC` | Background |
| 🖤 BA Text | `#2D3748` | Primary typography |
| 🩶 BA Muted | `#A0AEC0` | Secondary typography |
| 💜 Soft Lavender | `#A6A0F5` | Decorative accents |
| 🌸 Pastel Pink | `#F08DBB` | Secondary accents |

**Typography**

- Borex — Headings
- Space Grotesk — Body text and numerals

**Design direction**

- Frosted glass surfaces
- Soft translucent panels
- Subtle borders and shadows
- Rounded corners
- Pastel gradients
- Bento-inspired layouts
- Clean and spacious typography

---

## 🗂 Repository Structure

```text
app/
  Console/Commands/
    SyncMangaDex.php

  Filament/Pages/
    MangaDexScraper.php

  Http/Controllers/
    HomeController.php
    MangaController.php

  Jobs/
    GenerateSitemapJob.php

  Livewire/
    SearchComponent.php

  Models/
    Manga.php
    Chapter.php
    Tag.php

  Providers/Filament/
    AdminPanelProvider.php

config/
  octane.php

routes/
  web.php

database/
  migrations/

resources/
  views/
    home.blade.php

    manga/
      show.blade.php
      read.blade.php
      collection.blade.php
      bookmark.blade.php
      search.blade.php

    components/
      layouts/app.blade.php
      manga-card.blade.php
      bento-box.blade.php
      footer.blade.php
      nav/
      ads/adsterra.blade.php

    livewire/
      search-component.blade.php

    filament/pages/
      manga-dex-scraper.blade.php

    sitemap.blade.php
```

### Database Relationships

```text
mangas (1) ────── (N) chapters
                     |
                     └── chapters.manga_id
                         cascadeOnDelete

mangas (N) ────── (N) tags
                     |
                     └── manga_tag pivot
```

---

## 🚀 Getting Started

### Prerequisites

Make sure the following dependencies are available:

- PHP 8.2+ with required Laravel extensions.
- Composer 2.
- Node.js LTS and npm.
- MySQL or MariaDB.
- FrankenPHP binary for Octane.

### Installation

```powershell
cd C:\laragon\www\super_manga

# 1. Install dependencies
composer install
npm install

# 2. Configure environment
copy .env.example .env
php artisan key:generate

# 3. Configure your .env file
# APP_NAME=SuperManga
# APP_URL=http://super_manga.test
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

# 4. Create the database in MySQL
php artisan migrate

# 5. Create an administrator account
php artisan make:filament-user

# 6. Start frontend development
npm run dev

# Production frontend build
# npm run build

# 7. Start Laravel
php artisan serve

# Alternatively, use FrankenPHP
php artisan octane:start --server=frankenphp --host=127.0.0.1 --port=8000 --watch
```

You can also use the bundled development command:

```powershell
composer run dev
```

It launches the development server, queue listener, Pail, and Vite through `concurrently`.

---

## ⚡ High-Performance Runtime

### Laravel Octane + FrankenPHP

SuperManga uses Laravel Octane with FrankenPHP to serve application requests through long-lived workers.

**Active configuration**

| Setting | Value |
|---|---|
| `OCTANE_SERVER` | `frankenphp` |
| Garbage collection threshold | 50 MB |
| Maximum execution time | 30 seconds |
| Worker model | Long-lived workers |

### Installation

```powershell
php artisan octane:install --server=frankenphp
```

### Start the Server

```powershell
php artisan octane:start --server=frankenphp --host=127.0.0.1 --port=8000
```

Development with automatic reload:

```powershell
php artisan octane:start --server=frankenphp --watch
```

Worker tuning:

```powershell
php artisan octane:start --server=frankenphp --workers=4 --max-requests=500
```

Runtime management:

```powershell
php artisan octane:reload
php artisan octane:stop
php artisan octane:status
```

> [!IMPORTANT]
> Octane workers are long-lived. Avoid keeping request-specific state in singletons or static properties. Reload workers after changing configuration or environment variables.

---

## 📮 Queue & Scraper Management

The MangaDex scraper uses Laravel's database queue.

A queue worker must remain active for background jobs to execute.

```powershell
php artisan queue:listen --tries=1
```

Alternatively:

```powershell
php artisan queue:work
```

### Manual Synchronization

```powershell
# Indonesian manga
php artisan mangadex:sync --lang=id --limit=20

# English manga
php artisan mangadex:sync --lang=en --limit=50
```

### Through the Administration Panel

1. Visit `/admin`.
2. Log in using your administrator account.
3. Navigate to *System Tools → Manga Scraper*.
4. Select the synchronization language and limit.
5. Press **Mulai Sekrepan MangaDex**.
6. Monitor the scraper log directly from the interface.

---

## 🌍 Environment Configuration

| Variable | Example | Description |
|---|---|---|
| `APP_NAME` | `SuperManga` | Application name |
| `APP_URL` | `http://localhost:8000` | Canonical and Open Graph URL |
| `DB_CONNECTION` | `mysql` | Database connection |
| `DB_DATABASE` | `super_manga` | Database name |
| `QUEUE_CONNECTION` | `database` | Background job driver |
| `CACHE_STORE` | `database` | Cache driver |
| `SESSION_DRIVER` | `database` | Session driver |
| `OCTANE_SERVER` | `frankenphp` | Octane runtime server |

---

## 🧪 Testing & Code Quality

Run the application test suite:

```powershell
php artisan test
```

Or use PHPUnit directly:

```powershell
vendor\bin\phpunit
```

Format the codebase with Laravel Pint:

```powershell
vendor\bin\pint
```

---

## 📦 Deployment

A simplified production deployment workflow:

```bash
# Install production dependencies
composer install --no-dev --optimize-autoloader

# Build frontend assets
npm ci && npm run build

# Apply database migrations
php artisan migrate --force

# Cache application configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start FrankenPHP through Octane
php artisan octane:start \
  --server=frankenphp \
  --host=0.0.0.0 \
  --port=8000 \
  --workers=4 \
  --max-requests=500
```

**Production considerations**

- Keep Octane workers alive through Supervisor or systemd.
- Run queue workers persistently.
- Configure the correct production `APP_URL`.
- Ensure the queue worker has permission to write to `public/sitemap.xml`.
- Configure database credentials and environment variables securely.

---

## 📜 License & Credits

The Laravel skeleton is open-sourced under the [MIT License](https://opensource.org/licenses/MIT).

The SuperManga application code follows the project's own license unless otherwise stated.

Manga metadata, covers, and chapter images originate from MangaDex and remain subject to their respective terms and conditions.

---

<div align="center">

<!-- TODO: Add a proper character illustration or project banner here -->
<img src="https://www.pngmart.com/files/Anime-Group-PNG-Free-Download.png" width="160" alt="SuperManga Character" />

### 🫧 Thank You for Visiting, Sensei!

*Every chapter has a story. Every reader has an adventure.*

<br />

**Made with 💙, Laravel, and a little Kivotos spirit.**

<sub>SuperManga ✦ Your Manga Sanctuary</sub>

</div>
