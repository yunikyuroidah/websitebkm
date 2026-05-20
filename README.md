# Website BKM Construction

## Overview
Company profile and service booking website for BKM Construction. Built with Laravel and Blade, with an admin panel for managing content and operational data.

## Features
- Public pages: Home, Profil, Perizinan (file download), Paket (list and detail), Dokumentasi (list and detail), Testimoni, FAQ, Kontak.
- Admin panel: authentication, dashboard, data company, paket, dokumentasi, testimoni, FAQ, booking with monthly report, activity logs, session usage, analytics.
- Role-based access for Admin and SuperAdmin.

## Tech Stack
- Laravel (PHP) + Blade templates
- MySQL
- Vite + npm for assets

## Local Development

### Requirements
- PHP 8.x and Composer
- Node.js and npm
- MySQL or MariaDB

### Setup
1. Install PHP dependencies: `composer install`
2. Install JS dependencies: `npm install`
3. Create `.env` (not committed) and set at least:
	- `APP_NAME`, `APP_URL`, `APP_KEY`
	- `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
	- Optional: `ADMIN_DOMAIN` for a dedicated admin domain
4. Generate app key: `php artisan key:generate`
5. Run migrations: `php artisan migrate --seed` (optional)
6. Build assets: `npm run dev` (or `npm run build` for production)
7. Start server: `php artisan serve`

## Admin Access
- If `ADMIN_DOMAIN` is set, admin routes use that domain.
- Otherwise use `/login-admin`.

## Notes
- Uploaded files are stored via Laravel storage. Run `php artisan storage:link` if you need public access.
- Do not commit `.env` or any secrets.
