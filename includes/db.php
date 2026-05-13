<?php
declare(strict_types=1);

require_once __DIR__ . "/config.php";

$host = app_config("DB_HOST", "localhost");
$user = app_config("DB_USER", "root");
$pass = app_config("DB_PASS", "");
$db = app_config("DB_NAME", "portfolio_db");

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");
