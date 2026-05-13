<?php
declare(strict_types=1);

require_once __DIR__ . "/includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please fill all fields with valid information.'); window.location.href='index.php';</script>";
        mysqli_close($conn);
        exit;
    }

    $sql = "INSERT INTO messages (full_name, email, message) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            echo "<script>alert('Your message has been sent!'); window.location.href='index.php';</script>";
        } else {
            echo "Error while saving your message.";
        }
    } else {
        echo "Error preparing request.";
    }
}

mysqli_close($conn);
?>