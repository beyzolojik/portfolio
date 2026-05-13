# Portfolio

Personal portfolio site: static front page (HTML/CSS/JS), PHP backend for contact messages and an admin area to manage projects. MySQL stores messages and project rows.

## Requirements

- PHP 8+ with `mysqli`
- MySQL or MariaDB
- Apache (uses `includes/.htaccess` to block direct requests to `includes/`); on nginx, mirror that rule if `includes/` is web-accessible

## Quick start

1. **Clone** the repository.

2. **Database** — import the schema and seed data:

   ```bash
   mysql -u root -p < database.sql
   ```

3. **Local config** — copy `includes/config.example.php` → `includes/config.local.php` (e.g. `cp` on macOS/Linux, or `Copy-Item` in PowerShell). This file is gitignored; never commit secrets.

   Edit `includes/config.local.php`: set `DB_*` for your MySQL user and database.

4. **Admin password** — generate a bcrypt hash and paste it as `ADMIN_PASSWORD_HASH` in `config.local.php`:

   ```bash
   php scripts/generate-admin-password-hash.php "your-strong-password"
   ```

5. **Serve** the project from the repo root (document root must see `index.html`, `gonder.php`, `api/`, and `admin/`). Example with PHP’s built-in server:

   ```bash
   php -S localhost:8080
   ```

   Open `http://localhost:8080`. Admin UI: `http://localhost:8080/admin/login.php`.

## Configuration

| Source | Purpose |
|--------|---------|
| Environment variables | Same keys as in `config.example.php` (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`, `ADMIN_USERNAME`, `ADMIN_PASSWORD_HASH`). If set, they override `config.local.php`. |
| `includes/config.local.php` | Local/production secrets and DB settings (not in Git). |

## Project layout

```
api/projects.php    # JSON list of projects (public)
admin/              # Login, dashboard (CRUD projects), logout
gonder.php          # Contact form POST handler
includes/           # config.php, db.php, optional config.local.php
scripts/            # CLI: generate-admin-password-hash.php
database.sql        # Schema + sample projects
index.html          # Main site
```

## Security notes

- Do not commit `includes/config.local.php` (listed in `.gitignore`).
- Use HTTPS in production; keep PHP and MySQL updated.
- If you ever committed real passwords or hashes by mistake, rotate credentials and clean Git history if the repo was public.
