<?php
declare(strict_types=1);

require_once __DIR__ . "/../includes/config.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function admin_username(): string
{
    return app_config("ADMIN_USERNAME", "admin");
}

function admin_password_hash(): string
{
    return app_config("ADMIN_PASSWORD_HASH", "");
}

function is_admin_logged_in(): bool
{
    return isset($_SESSION["admin_logged_in"]) && $_SESSION["admin_logged_in"] === true;
}

function require_admin_auth(): void
{
    if (!is_admin_logged_in()) {
        header("Location: login.php");
        exit;
    }
}
