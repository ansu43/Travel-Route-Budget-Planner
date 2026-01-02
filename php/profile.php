<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Get current user data
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($currentUsername, $currentPasswordHash);
$stmt->fetch();
$stmt->close();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newUsername = trim($_POST['username']);
    $currentPassword = $_POST['current_password'];
    $newPassword = $_POST['new_password'];

    // Verify current password
    if (password_verify($currentPassword, $currentPasswordHash)) {
        
        // If new password is not empty, hash it; otherwise keep old one
        if (!empty($newPassword)) {
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        } else {
            $newPasswordHash = $currentPasswordHash;
        }

        // Update username & password
        $updateStmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
        $updateStmt->bind_param("ssi", $newUsername, $newPasswordHash, $user_id);

        if ($updateStmt->execute()) {
            $_SESSION['username'] = $newUsername; // update session
            $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error updating profile. Username may already exist.</div>";
        }
        $updateStmt->close();
    } else {
        $message = "<div class='alert alert-danger'>Current password is incorrect!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - Travel Route Budget Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="mb-4 text-center">Update Profile</h3>

                    <?= $message ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($currentUsername) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">New Password (leave blank to keep same)</label>
                            <input type="password" name="new_password" class="form-control" placeholder="Enter new password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Update Profile</button>
                    </form>

                    <p class="mt-3 text-center">
                        <a href="index.php">Back to Dashboard</a> | 
                        <a href="logout.php" class="text-danger">Logout</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
