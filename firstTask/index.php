<?php
require 'db.php';

// ADD Task
if (isset($_POST['add'])) {
    $title = trim($_POST['title']);
    if (!empty($title)) {
        $stmt = $conn->prepare("INSERT INTO tasks (title) VALUES (?)");
        $stmt->bind_param("s", $title);
        $stmt->execute();
    }
    header("Location: index.php");
    exit();
}

// DELETE Task
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}

// TOGGLE Completion
if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $stmt = $conn->prepare("UPDATE tasks SET completed = NOT completed WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: index.php");
    exit();
}

// UPDATE Task Title
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    if (!empty($title)) {
        $stmt = $conn->prepare("UPDATE tasks SET title = ? WHERE id = ?");
        $stmt->bind_param("si", $title, $id);
        $stmt->execute();
    }
    header("Location: index.php");
    exit();
}

// FETCH Tasks
$result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complete To-Do List App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="text-center mb-4">📝 Complete To-Do List App</h2>

    <!-- Add Task -->
    <form method="POST" class="input-group mb-4">
        <input type="text" name="title" class="form-control" placeholder="Enter a new task" required>
        <button name="add" class="btn btn-primary">Add Task</button>
    </form>

    <!-- Task List -->
    <ul class="list-group">
        <?php while ($task = $result->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <a href="?toggle=<?= $task['id'] ?>" style="text-decoration: none;">
                        <input type="checkbox" <?= $task['completed'] ? 'checked' : '' ?>>
                    </a>
                    <span class="<?= $task['completed'] ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= htmlspecialchars($task['title']) ?>
                    </span>
                </div>

                <div class="btn-group">
                    <!-- Edit button (uses modal) -->
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $task['id'] ?>">Edit</button>

                    <!-- Delete -->
                    <a href="?delete=<?= $task['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this task?')">Delete</a>
                </div>
            </li>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?= $task['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <form method="POST" class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id" value="<?= $task['id'] ?>">
                            <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button name="update" class="btn btn-primary">Save Changes</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </ul>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
