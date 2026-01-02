<?php
session_start();
require 'db.php';

// Admin check
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Handle delete user (Admin only)
if (isset($_POST['delete_user_id'])) {

    $delete_id = (int) $_POST['delete_user_id'];

    try {
        // Start transaction
        $pdo->beginTransaction();

        // 1. Delete user's trips first
        $stmt = $pdo->prepare("DELETE FROM trips WHERE user_id = ?");
        $stmt->execute([$delete_id]);

        // 2. Then delete user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$delete_id]);

        // Commit changes
        $pdo->commit();

        header("Location: users.php?deleted=1");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error deleting user.");
    }
}


$stmt = $pdo->prepare("SELECT is_admin FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();
if (!$user || !$user['is_admin']) {
    die("Access denied. Admins only.");
}

// Fetch non-admin users
$stmt = $pdo->query("SELECT id, username FROM users WHERE is_admin = FALSE ORDER BY username");
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Users (excluding Admins)</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">
        User deleted successfully.
    </div>
<?php endif; ?>

    <?php if (count($users) > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= htmlspecialchars($u['email'] ?? '-') ?></td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                <input type="hidden" name="delete_user_id" value="<?= $u['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</div>
</body>
</html>
