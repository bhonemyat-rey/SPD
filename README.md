# Personal Developer Portfolio — Full-stack Web Developer

A database-driven creative editorial developer portfolio with a private **Admin Dashboard**, built with **Laravel 13**, **Laravel Blade**, **Tailwind CSS v4**, **Vite 8**, **GSAP (ScrollTrigger)**, and **Lenis Smooth Scroll**, ready for **Railway Free Plan** deployment with MySQL and S3-compatible Railway Storage Buckets.

---

## Table of Contents

1. [Database Architecture](#1-database-architecture)
2. [Local Database Setup (SQLite)](#2-local-database-setup-sqlite)
3. [MySQL Setup](#3-mysql-setup)
4. [Migration & Import Commands](#4-migration--import-commands)
5. [Admin Dashboard Access](#5-admin-dashboard-access)
6. [How to Create the First Admin](#6-how-to-create-the-first-admin)
7. [How to Add a Project](#7-how-to-add-a-project)
8. [How to Upload Thumbnails](#8-how-to-upload-thumbnails)
9. [How to Upload Gallery Images](#9-how-to-upload-gallery-images)
10. [How to Publish and Feature Projects](#10-how-to-publish-and-feature-projects)
11. [How to Configure Image Storage](#11-how-to-configure-image-storage)
12. [How to Configure Railway MySQL](#12-how-to-configure-railway-mysql)
13. [How to Configure Railway Object Storage](#13-how-to-configure-railway-object-storage)
14. [Environment Variables Reference](#14-environment-variables-reference)
15. [Railway Deployment Instructions](#15-railway-deployment-instructions)
16. [Backup and Database Export Instructions](#16-backup-and-database-export-instructions)
17. [Troubleshooting Guide](#17-troubleshooting-guide)

---

## 1. Database Architecture

All portfolio content — projects, uploaded media, personal profile, hero & About copy, skills, social profiles, contact settings, and SEO metadata — is stored in relational database tables and managed through the private Admin Dashboard. Zero personal placeholders are hardcoded in public templates.

### Tables

- **`users`**: Standard Laravel authentication table plus `is_admin` (`boolean`, default `false`, indexed). Only authenticated users with `is_admin = true` can access `/admin`.
- **`site_settings`**: Key-value JSON/text store (`group`, `key`, `value`, unique `['group', 'key']`) powering Profile, Hero, About, Public Page copy, Contact, SEO, General navigation/footer settings, and Setup Checklist skips (cached with automatic invalidation on save).
- **`social_links`**: Configurable social profiles (`platform`, `label`, `handle`, `url`, `icon`, `is_active`, `sort_order`). Only active profiles with valid HTTP/HTTPS URLs appear publicly.
- **`skill_categories`** & **`skills`**: Categorized skills (`name`, `slug`, `summary`, `note`, `icon`, `sort_order`, `is_active`) without fake percentage bars.
- **`media`**: Central Media Library (`filename`, `disk`, `path`, `mime_type`, `size`, `width`, `height`, `alt_text`) with usage reference tracking before deletion.
- **`projects`**:
  - `id`, `title`, `slug` (unique), `category` (indexed)
  - `short_description`, `description`, `problem` (nullable), `purpose` (nullable), `contribution` (nullable)
  - `year` (nullable), `role` (nullable)
  - `technologies` (`JSON`), `features` (`JSON`)
  - `thumbnail_path` (nullable), `live_url` (nullable), `github_url` (nullable)
  - `featured` (`boolean`, default `false`), `published` (`boolean`, default `false`), `sort_order` (`integer`, default `0`)
  - Composite indexes for fast public homepage, category archive, and ordered queries.
- **`project_images`**:
  - `id`, `project_id` (foreign key -> `projects.id` with `ON DELETE CASCADE`)
  - `image_path`, `alt_text`, `caption` (nullable), `sort_order` (`integer`, default `0`)
  - Relationship: `Project hasMany ProjectImage`, `ProjectImage belongsTo Project`.

Deleting a project removes its database row, cascades `project_images`, and safely deletes any stored files no longer referenced by any other project or site setting.

---

## 2. Local Database Setup (SQLite)

Local development defaults to SQLite so you can run the portfolio immediately without installing a local database server.

```bash
composer install
cp .env.example .env
php artisan key:generate
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan migrate
php artisan storage:link
npm install
npm run build
```

Run locally:

```bash
php artisan serve
# Optional second terminal while editing CSS/JS:
npm run dev
```

---

## 3. MySQL Setup

To use MySQL locally (or in production), create a MySQL database (e.g. `portfolio`) and update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
```

Then run migrations:

```bash
php artisan migrate
```

---

## 4. Migration & Import Commands

| Command | Purpose |
| --- | --- |
| `php artisan migrate` | Run all pending migrations locally |
| `php artisan migrate --force` | Run migrations non-interactively in production |
| `php artisan migrate:status` | Inspect applied vs. pending migrations |
| `php artisan storage:link` | Create `public/storage -> storage/app/public` symlink for local image uploads |
| `php artisan portfolio:projects:import` | Idempotently import any real published projects from `config/portfolio.php` into the `projects` table (skips example placeholders and duplicates) |
| `php artisan portfolio:projects:import --include-unpublished` | Also import non-example draft entries from `config/portfolio.php` |
| `php artisan test` | Run the full PHPUnit test suite |

---

## 5. Admin Dashboard Access

The private Admin Dashboard controls the entire portfolio:

- **Sign In**: `/admin/login`
- **Dashboard & Setup Checklist**: `/admin`
- **Personal Profile & Resume**: `/admin/settings/profile` (also `/admin/settings`)
- **Hero, About & Page Content**: `/admin/settings/content`
- **Project Management**: `/admin/projects`, `/admin/projects/create`, `/admin/projects/{project}/edit`, `/admin/projects/{project}/preview`
- **Skills & Categories**: `/admin/skills`
- **Social Links**: `/admin/social-links`
- **Media Library**: `/admin/media`
- **Contact & Email Settings (+ SMTP Status & Test Email)**: `/admin/settings/contact`
- **SEO & Open Graph Settings**: `/admin/settings/seo`
- **General Navigation & Footer Settings**: `/admin/settings/general`
- **My Account (Name, Email, Password)**: `/admin/account`

### Security Protections Built In
- Session authentication with `auth` + custom `admin` (`EnsureUserIsAdmin`) middleware.
- Non-admin users receive `403 Forbidden`.
- Public admin registration does **not** exist.
- Login endpoint is rate-limited (`5` attempts per minute per email + IP).
- CSRF protection on all state-changing routes and `bcrypt` password hashing.
- SMTP passwords remain strictly in environment variables (`MAIL_*`) and are never exposed in public pages or admin HTML.
- No default credentials are ever seeded or hardcoded.

---

## 6. How to Create the First Admin

Create your administrator account interactively using the dedicated Artisan command:

```bash
php artisan portfolio:admin:create
```

The command prompts for:
1. Admin name
2. Admin email
3. Password (minimum 10 characters)
4. Password confirmation

On Railway, run this once via the **Railway CLI** or service shell after deploying:

```bash
railway run php artisan portfolio:admin:create
```

---

## 7. How to Add a Project

1. Sign in at `/admin/login`.
2. Click **+ Add Project** (or visit `/admin/projects/create`).
3. Fill in:
   - **Project Title** (the **URL Slug** auto-generates as you type, and can be edited manually).
   - **Category** (uses the editable categories in `config/portfolio.php`).
   - **Short Description** & **Full Description**, plus optional **Problem**, **Purpose**, **My Contribution**, **Year**, and **Role**.
   - **Technologies** (comma-separated, e.g. `Laravel, PHP, MySQL, Tailwind CSS`).
   - **Key Features** (one feature per line).
   - **Live Website URL** (must start with `https://` or `http://`, e.g. `https://your-hosted-site.com`) and optional **GitHub URL**.
   - **Thumbnail** and **Gallery Screenshots** (optional — projects can be saved without screenshots).
   - **Display Order**, **Published**, and **Featured on Homepage**.
4. Click **Save Project**.

---

## 8. How to Upload Thumbnails

- Accepted formats: **JPEG**, **PNG**, **WebP**.
- Maximum size: **5 MB** per image.
- Uploaded files are stored under `projects/<slug>/thumbnail-<uuid>.<ext>` on the active media disk (`public` locally, `s3` on Railway).
- When editing a project, uploading a new thumbnail or checking **Remove current thumbnail** safely deletes the old file only if no other project references it.

---

## 9. How to Upload Gallery Images

- In the **Thumbnail & Screenshot Gallery** section of Create/Edit Project, select one or multiple images (up to 12 per upload, max 5 MB each, JPEG/PNG/WebP).
- When you select files, inputs appear automatically so you can supply descriptive **Alt Text** and an optional **Caption** for each screenshot.
- On the Edit page, you can update existing gallery images' `alt_text`, `caption`, `sort_order`, or check **Delete this screenshot on save**.
- On the public `/projects/{slug}` page, real screenshots automatically support click-to-enlarge Lightbox viewing.

---

## 10. How to Publish and Feature Projects

- **Published (`published = true`)**: Makes the project appear on `/projects`, `/projects/{slug}`, and `/sitemap.xml`. Draft projects (`published = false`) stay hidden publicly and return `404` on `/projects/{slug}`, though admins can preview them via `/admin/projects/{project}/preview`.
- **Featured (`featured = true` AND `published = true`)**: Displays the project in the **Selected Work** asymmetric showcase on the Homepage (`/`).
- You can toggle **Published/Draft**, toggle **Featured/Standard**, or update **Display Order** (`sort_order`, lower numbers appear first) directly from the `/admin/projects` table or inside the Edit form.

---

## 11. How to Configure Image Storage

Image storage is controlled by `PORTFOLIO_MEDIA_DISK` in `.env` (configured in `config/portfolio.php` and `config/filesystems.php`):

### Local Development (`public` disk)
```env
PORTFOLIO_MEDIA_DISK=public
```
Ensure the symlink exists:
```bash
php artisan storage:link
```
Files are written to `storage/app/public/projects/` and served from `/storage/projects/...`.

### Production on Railway (`s3` disk)
```env
PORTFOLIO_MEDIA_DISK=s3
PORTFOLIO_MEDIA_SERVE_MODE=proxy
PORTFOLIO_MEDIA_SIGNED_URL_TTL=60
```

Because **Railway Storage Buckets are private by default**, two secure delivery modes are supported:
- `PORTFOLIO_MEDIA_SERVE_MODE=proxy` *(Recommended default)*: Streams images cleanly through `GET /media/{path}` (`MediaController`) with caching headers (`Cache-Control: public, max-age=86400`), enforcing that draft project images remain inaccessible to guests while authenticated admins can still preview them.
- `PORTFOLIO_MEDIA_SERVE_MODE=signed`: Generates temporary presigned S3 URLs valid for `PORTFOLIO_MEDIA_SIGNED_URL_TTL` minutes.

---

## 12. How to Configure Railway MySQL

1. Inside your Railway project, click **+ New** -> **Database** -> **Add MySQL**.
2. Open your Laravel Web Service -> **Variables** tab and map Railway's MySQL variables:

```env
DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}
```

*(If your Railway MySQL service has a different name than `MySQL`, adjust the service prefix accordingly.)*

---

## 13. How to Configure Railway Object Storage

1. Inside your Railway project, click **+ New** -> **Bucket** (Railway S3-compatible Storage Bucket).
2. Copy or reference the bucket's S3 credentials into your Laravel service's **Variables**:

```env
PORTFOLIO_MEDIA_DISK=s3
PORTFOLIO_MEDIA_SERVE_MODE=proxy
AWS_ACCESS_KEY_ID=<from Railway Bucket>
AWS_SECRET_ACCESS_KEY=<from Railway Bucket>
AWS_DEFAULT_REGION=auto
AWS_BUCKET=<from Railway Bucket>
AWS_ENDPOINT=<from Railway Bucket>
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Uploaded thumbnails and gallery screenshots will now persist cleanly across every Railway redeployment.

---

## 14. Environment Variables Reference

| Variable | Local Default | Production (Railway) Example |
| --- | --- | --- |
| `APP_NAME` | `"Developer Portfolio"` | `"Your Name Portfolio"` |
| `APP_ENV` | `local` | `production` |
| `APP_DEBUG` | `true` | `false` |
| `APP_KEY` | Generated via `key:generate` | Generate locally with `php artisan key:generate --show` and paste in Railway |
| `APP_URL` | `http://localhost:8000` | `https://your-domain.up.railway.app` (or custom domain) |
| `DB_CONNECTION` | `sqlite` | `mysql` |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Commented for SQLite | Mapped from Railway MySQL service |
| `SESSION_DRIVER` | `database` | `database` |
| `CACHE_STORE` | `database` | `database` |
| `PORTFOLIO_MEDIA_DISK` | `public` | `s3` |
| `PORTFOLIO_MEDIA_SERVE_MODE` | `proxy` | `proxy` or `signed` |
| `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_USE_PATH_STYLE_ENDPOINT` | Blank | Supplied from Railway Storage Bucket |
| `RUN_MIGRATIONS` | `true` | `true` (runs `php artisan migrate --force` on deploy) |
| `PORTFOLIO_NAME`, `PORTFOLIO_WORDMARK`, `PORTFOLIO_LOCATION`, `PORTFOLIO_EMAIL` | Placeholders | Your real details |
| `PORTFOLIO_GITHUB_URL`, `PORTFOLIO_LINKEDIN_URL` | Blank | Your real profile URLs |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `PORTFOLIO_CONTACT_EMAIL` | `log` / blank | Your SMTP provider settings |

---

## 15. Railway Deployment Instructions

This repository includes a production-ready multi-stage [Dockerfile](Dockerfile) (Node 22 Vite build + Composer production install + PHP 8.3 Apache web server — **not** `php artisan serve`), [railway.json](railway.json), [.dockerignore](.dockerignore), and [docker/start.sh](docker/start.sh).

### Step-by-Step Deployment

1. **Push your repository to GitHub** (verify `.env` is NOT committed — it is excluded by `.gitignore` and `.dockerignore`).
2. **Create a new Railway Project** and select **Deploy from GitHub repo**.
3. **Add Services**:
   - Add **MySQL** database service.
   - Add **Bucket** (S3-compatible Object Storage) for persistent screenshots.
4. **Configure Web Service Variables**:
   - Generate an `APP_KEY` locally via `php artisan key:generate --show` and add it to Railway Variables.
   - Set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://<your-railway-domain>`.
   - Add the MySQL variables (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
   - Add the S3 Bucket variables (`PORTFOLIO_MEDIA_DISK=s3`, `PORTFOLIO_MEDIA_SERVE_MODE=proxy`, `AWS_*`).
   - Add your personal identity (`PORTFOLIO_*`) and SMTP (`MAIL_*`) variables.
5. **Deploy**:
   - Railway detects [railway.json](railway.json) and builds [Dockerfile](Dockerfile).
   - At container startup, `docker/start.sh` binds Apache to Railway's assigned `$PORT`, runs `php artisan migrate --force`, caches config/routes/views, and starts `apache2-foreground`.
   - Railway verifies health via Laravel's built-in `/up` healthcheck endpoint.
6. **Create Your First Admin User**:
   ```bash
   railway run php artisan portfolio:admin:create
   ```
7. **Sign In & Publish**:
   - Visit `https://<your-domain>/admin/login`, sign in, add your hosted websites, upload screenshots, and toggle **Published** + **Featured**.

---

## 16. Backup and Database Export Instructions

### Export MySQL Database (Railway or Local MySQL)
Using `mysqldump` with Railway's public MySQL connection variables:

```bash
mysqldump -h <MYSQLHOST> -P <MYSQLPORT> -u <MYSQLUSER> -p <MYSQLDATABASE> > portfolio-backup-$(date +%Y%m%d).sql
```

### Restore MySQL Backup
```bash
mysql -h <MYSQLHOST> -P <MYSQLPORT> -u <MYSQLUSER> -p <MYSQLDATABASE> < portfolio-backup-YYYYMMDD.sql
```

### Local SQLite Backup
Copy `database/database.sqlite` to a safe backup directory:
```bash
cp database/database.sqlite backups/database-$(date +%Y%m%d).sqlite
```

### Uploaded Media Backup
- **Local**: Archive `storage/app/public/projects/`.
- **Railway Bucket**: Use an S3-compatible CLI (such as AWS CLI with `--endpoint-url`) to sync your bucket contents locally:
  ```bash
  aws s3 sync s3://<AWS_BUCKET>/projects ./backups/projects --endpoint-url <AWS_ENDPOINT>
  ```

---

## 17. Troubleshooting Guide

- **419 Page Expired on Login or Admin Forms on Railway**:
  - Verify `APP_URL` starts with `https://` and matches your exact Railway domain.
  - Ensure `SESSION_DRIVER=database` has run migrations (`sessions` table exists). Trusted proxies (`$middleware->trustProxies(at: '*')`) are already enabled in `bootstrap/app.php`.
- **Uploaded Images Show Broken or Placeholder Frame Locally**:
  - Run `php artisan storage:link` and verify `PORTFOLIO_MEDIA_DISK=public` and `APP_URL` matches your local server URL (e.g. `http://127.0.0.1:8000`).
- **Uploaded Images Not Loading on Railway**:
  - Confirm `PORTFOLIO_MEDIA_DISK=s3`, `PORTFOLIO_MEDIA_SERVE_MODE=proxy`, and all `AWS_*` bucket variables are set accurately.
  - Check `AWS_USE_PATH_STYLE_ENDPOINT=true` for S3-compatible endpoints.
  - Remember: draft project images intentionally return `404` to unauthenticated visitors; sign in as admin or publish the project to view them publicly.
- **Large Multi-Image Upload Fails**:
  - Individual images are capped at **5 MB** (`JPEG`, `PNG`, `WebP`). Production [docker/php.ini](docker/php.ini) sets `upload_max_filesize=8M` and `post_max_size=64M`. If uploading locally via MAMP/XAMPP, make sure your local `php.ini` allows sufficient `post_max_size`.
- **Changes to `.env` Not Taking Effect in Production**:
  - Run `php artisan config:clear && php artisan config:cache` (or trigger a Railway redeploy so `docker/start.sh` refreshes caches).
- **Contact Form Shows "Mail Delivery Not Configured"**:
  - Configure real SMTP credentials (`MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`) and set `PORTFOLIO_CONTACT_EMAIL` to your real inbox address.
