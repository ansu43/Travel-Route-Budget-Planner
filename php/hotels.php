<?php
session_start();
require 'db.php';

// Admin check
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
$stmt = $pdo->prepare("SELECT is_admin FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();
if (!$user || !$user['is_admin']) {
    die("Access denied. Admins only.");
}

// Fetch all hotels
$stmt = $pdo->query("SELECT id, name, location, price_per_night, rating FROM hotels ORDER BY name");
$hotels = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Hotels</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Hotels</h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Back to Dashboard</a>

    <?php if (count($hotels) > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Hotel ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Price per Night ($)</th>
                    <th>Rating</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hotels as $h): ?>
                    <tr>
                        <td><?= $h['id'] ?></td>
                        <td><?= htmlspecialchars($h['name']) ?></td>
                        <td><?= htmlspecialchars($h['location']) ?></td>
                        <td><?= number_format($h['price_per_night'], 2) ?></td>
                        <td><?= $h['rating'] ?? '-' ?></td>
                        <td>
                            <a href="deleteHotel.php?id=<?= $hotel['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this hotel?')">
                               Delete
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hotels found.</p>
    <?php endif; ?>
</div>
</body>
</html>
