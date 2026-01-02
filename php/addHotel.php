<?php
require 'db.php';
session_start();

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

// Check if admin
if (!$user || !$user['is_admin']) {
    die("Access denied. Admins only.");
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $price_per_night = $_POST['price_per_night'];
    $rating = $_POST['rating'];

    if ($name && $location && is_numeric($price_per_night)) {
        $stmt = $pdo->prepare("INSERT INTO hotels (name, location, price_per_night, rating) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $location, $price_per_night, $rating]);
        $message = "Hotel added successfully!";
    } else {
        $message = "Please fill in all required fields correctly.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Add a New Hotel</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Hotel Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Price per Night ($)</label>
            <input type="number" name="price_per_night" class="form-control" step="0.01" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Rating (1-5)</label>
            <input type="number" name="rating" class="form-control" step="0.1" min="1" max="5">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Add Hotel</button>
        </div>
    </form>
</div>
</body>
</html>
