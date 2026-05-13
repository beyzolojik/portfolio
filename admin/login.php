<?php
declare(strict_types=1);

require_once __DIR__ . "/auth.php";

if (is_admin_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$prefillUser = $_COOKIE["remember_admin_user"] ?? "";
$adminNotConfigured = admin_password_hash() === "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    $hash = admin_password_hash();
    if ($hash === "") {
        $error = "Admin login is not configured. Copy includes/config.example.php to includes/config.local.php, set ADMIN_PASSWORD_HASH (see file comments), then try again.";
    } elseif ($username === admin_username() && password_verify($password, $hash)) {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $username;
        $_SESSION["login_time"] = time();

        setcookie("last_login", date("Y-m-d H:i:s"), time() + (86400 * 30), "/");
        if ($remember) {
            setcookie("remember_admin_user", $username, time() + (86400 * 30), "/");
        } else {
            setcookie("remember_admin_user", "", time() - 3600, "/");
        }

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="section">
    <div class="container" style="max-width:560px;">
        <h1 class="section-title">Admin Login</h1>
        <p class="section-intro">Sign in to manage portfolio projects.</p>
        <?php if ($adminNotConfigured): ?>
            <p class="error" role="alert">
                Admin login is not configured. Copy <code>includes/config.example.php</code> to <code>includes/config.local.php</code>,
                generate a hash with <code>php scripts/generate-admin-password-hash.php "your-password"</code>,
                paste it as <code>ADMIN_PASSWORD_HASH</code>, then reload this page.
            </p>
        <?php endif; ?>
        <form class="card contact-form" method="post" action="login.php">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required value="<?= htmlspecialchars($prefillUser, ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="field">
                <label>
                    <input type="checkbox" name="remember"> Remember username
                </label>
            </div>
            <?php if ($error !== ""): ?>
                <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <button type="submit" class="btn primary full-width">Login</button>
        </form>
    </div>
</main>
</body>
</html>

