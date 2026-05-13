<?php
declare(strict_types=1);

require_once __DIR__ . "/auth.php";
require_admin_auth();
require_once __DIR__ . "/../includes/db.php";

$feedback = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $id = (int)($_POST["id"] ?? 0);
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $technologies = trim($_POST["technologies"] ?? "");
    $projectLink = trim($_POST["project_link"] ?? "");

    if ($action === "create" || $action === "update") {
        if ($title === "" || $description === "") {
            $error = "Title and description are required.";
        } else {
            if ($action === "create") {
                $stmt = mysqli_prepare($conn, "INSERT INTO projects (title, description, technologies, project_link) VALUES (?, ?, ?, ?)");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssss", $title, $description, $technologies, $projectLink);
                    $ok = mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $feedback = $ok ? "Project added successfully." : "Could not add project.";
                }
            } elseif ($action === "update" && $id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE projects SET title = ?, description = ?, technologies = ?, project_link = ? WHERE id = ?");
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "ssssi", $title, $description, $technologies, $projectLink, $id);
                    $ok = mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                    $feedback = $ok ? "Project updated successfully." : "Could not update project.";
                }
            }
        }
    }

    if ($action === "delete" && $id > 0) {
        $stmt = mysqli_prepare($conn, "DELETE FROM projects WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $feedback = $ok ? "Project deleted successfully." : "Could not delete project.";
        }
    }
}

$editing = null;
if (isset($_GET["edit"])) {
    $editId = (int)$_GET["edit"];
    $stmt = mysqli_prepare($conn, "SELECT id, title, description, technologies, project_link FROM projects WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $editId);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $editing = $result ? mysqli_fetch_assoc($result) : null;
        mysqli_stmt_close($stmt);
    }
}

$projects = [];
$result = mysqli_query($conn, "SELECT id, title, description, technologies, project_link FROM projects ORDER BY id DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $projects[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="section">
    <div class="container">
        <div class="header-inner" style="padding:0;">
            <h1 class="section-title">Admin Dashboard</h1>
            <a class="btn ghost" href="logout.php">Logout</a>
        </div>
        <p class="section-intro">
            Manage projects shown on your portfolio page.
            <?php if (isset($_COOKIE["last_login"])): ?>
                Last login: <?= htmlspecialchars($_COOKIE["last_login"], ENT_QUOTES, 'UTF-8'); ?>
            <?php endif; ?>
        </p>

        <?php if ($feedback !== ""): ?><p style="color:#22c55e;"><?= htmlspecialchars($feedback, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
        <?php if ($error !== ""): ?><p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>

        <section class="card" style="margin-top:1.5rem;">
            <h2 class="subheading"><?= $editing ? "Edit Project" : "Add New Project"; ?></h2>
            <form method="post">
                <input type="hidden" name="action" value="<?= $editing ? "update" : "create"; ?>">
                <input type="hidden" name="id" value="<?= $editing ? (int)$editing["id"] : 0; ?>">
                <div class="field">
                    <label for="title">Title</label>
                    <input id="title" name="title" required value="<?= htmlspecialchars($editing["title"] ?? "", ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($editing["description"] ?? "", ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>
                <div class="field">
                    <label for="technologies">Technologies (comma-separated)</label>
                    <input id="technologies" name="technologies" value="<?= htmlspecialchars($editing["technologies"] ?? "", ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="field">
                    <label for="project_link">Project Link</label>
                    <input id="project_link" name="project_link" value="<?= htmlspecialchars($editing["project_link"] ?? "", ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <button class="btn primary" type="submit"><?= $editing ? "Update Project" : "Add Project"; ?></button>
                <?php if ($editing): ?><a class="btn ghost" href="dashboard.php">Cancel Edit</a><?php endif; ?>
            </form>
        </section>

        <section style="margin-top:1.5rem;">
            <h2 class="subheading">Current Projects</h2>
            <div style="overflow-x:auto;">
                <table class="projects-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Technologies</th>
                        <th>Link</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($projects as $project): ?>
                        <tr>
                            <td><?= (int)$project["id"]; ?></td>
                            <td><?= htmlspecialchars($project["title"], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars($project["technologies"], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td>
                                <?php if ($project["project_link"] !== ""): ?>
                                    <a href="<?= htmlspecialchars($project["project_link"], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">Open</a>
                                <?php else: ?>-<?php endif; ?>
                            </td>
                            <td>
                                <a class="btn ghost" href="dashboard.php?edit=<?= (int)$project["id"]; ?>">Edit</a>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$project["id"]; ?>">
                                    <button class="btn" style="background:#be123c;color:#fff;" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</main>
</body>
</html>
<?php mysqli_close($conn); ?>

