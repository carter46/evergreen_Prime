# Evergreen Prime Database

## Files

- **evergreen_prime.sql** – Clean install (full schema + minimal seed). Use for new databases.
- **migration.sql** – Incremental updates for older databases only. Not required after importing `evergreen_prime.sql`.
- **archive/u502532383_bloombit.sql** – Legacy Bloombit dump (do not use for new installs).

## Setup (New Install)

1. Create an empty MySQL/MariaDB database (e.g. `evergreen_prime`).
2. Configure credentials in `config.php` (copy from `config.example.php`):
   - `db.host` / `DB_HOST` (default: localhost)
   - `db.port` / `DB_PORT` (default: 3306)
   - `db.name` / `DB_NAME` (default: evergreen_prime)
   - `db.user` / `DB_USER`
   - `db.pass` / `DB_PASS`
3. Import **evergreen_prime.sql** (phpMyAdmin → Import, or CLI):

```bash
mysql -u USER -p evergreen_prime < schema/evergreen_prime.sql
```

4. Demo admin (change on production):
   - **Email:** `admin@evergreen.local`
   - **Password:** `AdminDemo123!`

   Or visit `/scripts/create-admin.php` once to reset that account.

5. In Admin → Settings, set site name, logo, favicon, and mail. Enable payment method wallet addresses under Addresses.

## Hostinger deploy notes

1. Push code (Composer no longer requires PHPMailer from Packagist — bundled under `/PHPMailer`).
2. Create the database in hPanel; import `schema/evergreen_prime.sql`.
3. Upload `config.php` on the server with production DB credentials (never commit it).
4. Redeploy from GitHub; Composer install should succeed.
5. On an existing database, run `schema/migration.sql` so `site_media` and `plan_media` exist. Admin uploads are stored there and restored if a deploy removes files from `uploads/site` or `uploads/plans`.
6. Log in as demo admin (or run create-admin), then configure branding and SMTP in Settings.
7. Do not re-import `schema/evergreen_prime.sql` on a live database. That install file overwrites saved settings.

## Local preview (this machine)

MariaDB can run from the installed binaries on port **3308** with a user data dir (3307 is reserved for other local apps such as ClikEssence):

```powershell
# Start DB (if not already running)
$base = "$env:LOCALAPPDATA\evergreen_prime_mariadb"
Start-Process "C:\Program Files\MariaDB 13.0\bin\mariadbd.exe" -ArgumentList "--defaults-file=`"$base\my.ini`"" -WindowStyle Hidden

# Start site
cd "path\to\evergreen_Prime"
php -S localhost:8080 router.php
```

Open http://localhost:8080/login — use the demo admin credentials above.

Local `config.php` uses `127.0.0.1:3308`, database `evergreen_prime`, user `root`, empty password.
