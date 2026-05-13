<?php
declare(strict_types=1);

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../includes/db.php";

$sql = "SELECT id, title, description, technologies, project_link FROM projects ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$projects = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
}

echo json_encode([
    "success" => true,
    "projects" => $projects
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

mysqli_close($conn);

