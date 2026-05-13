<?php
declare(strict_types=1);

/**
 * Local secrets and database settings (not committed to Git).
 *
 * 1. Copy this file to: includes/config.local.php
 * 2. Set ADMIN_PASSWORD_HASH using the helper script (see below).
 * 3. Adjust database values for your host.
 *
 * Generate a password hash (run once on your machine):
 *   php scripts/generate-admin-password-hash.php "your-strong-password"
 * Paste the output into ADMIN_PASSWORD_HASH below.
 *
 * On production you can set the same keys as real environment variables instead;
 * env values override this file when both are set.
 */
return [
    "DB_HOST" => "localhost",
    "DB_USER" => "root",
    "DB_PASS" => "",
    "DB_NAME" => "portfolio_db",

    "ADMIN_USERNAME" => "admin",
    "ADMIN_PASSWORD_HASH" => "",
];
