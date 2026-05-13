<?php
declare(strict_types=1);

/**
 * CLI helper: prints a bcrypt hash for ADMIN_PASSWORD_HASH in config.local.php
 *
 * Usage: php scripts/generate-admin-password-hash.php "your-strong-password"
 */
if (PHP_SAPI_NAME() !== "cli") {
    http_response_code(403);
    header("Content-Type: text/plain; charset=utf-8");
    echo "This script is for command-line use only.\n";
    exit(1);
}

$password = $argv[1] ?? "";
if ($password === "") {
    fwrite(STDERR, "Usage: php scripts/generate-admin-password-hash.php \"your-password\"\n");
    exit(1);
}

echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;
