<?php
declare(strict_types=1);

/**
 * Loads settings from environment variables first, then from includes/config.local.php.
 * Never commit config.local.php — copy config.example.php and fill in real values.
 *
 * @return array<string, string>
 */
function app_config_file(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }
    $path = __DIR__ . "/config.local.php";
    if (!is_file($path)) {
        return $cache = [];
    }
    $loaded = require $path;
    $cache = is_array($loaded) ? $loaded : [];
    return $cache;
}

function app_config(string $key, ?string $default = null): string
{
    $env = getenv($key);
    if ($env !== false && $env !== "") {
        return $env;
    }
    $file = app_config_file();
    if (array_key_exists($key, $file)) {
        $v = $file[$key];
        if ($v !== null && $v !== "") {
            return (string) $v;
        }
    }
    return $default ?? "";
}
