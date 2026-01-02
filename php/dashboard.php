<?php
session_start();
require 'db.php';

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get current user
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$_SESSION['username']]);
$user = $stmt->fetch();

$is_admin = $user && $user['is_admin'];

// Get all trips for logged-in user
$result = $conn->query("SELECT * FROM trips WHERE user_id=$user_id ORDER BY created_at DESC");
$totalTrips = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Travel Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🚗 Travel Route Budget Planner</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">

    <!-- GREETING -->
    <div class="mb-4">
        <h2 class="mb-1">
            Hello <?= htmlspecialchars($user['username']) ?>
            <?php if ($is_admin): ?>
                <span class="badge bg-success ms-2">Manish</span>
            <?php endif; ?>
        </h2>
        <p class="text-muted">Welcome to your travel dashboard</p>
    </div>

    

    <!-- STATS -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Trips</h6>
                    <h2 class="text-primary"><?= $totalTrips ?></h2>
                </div>
            </div>
        </div>
    </div>


    <!-- ADMIN PANEL -->
<?php if ($is_admin): ?>
<div class="container mt-5">
    <div class="card border-danger shadow-sm">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Admin Panel</h5>
        </div>
        <div class="card-body">
            <a href="addHotel.php" class="btn btn-warning me-2">Manage Hotels</a>
            <a href="hotels.php" class="btn btn-secondary me-2">View Hotels</a>
            <a href="users.php" class="btn btn-info">View Users</a>
        </div>
    </div>
</div>
<?php endif; ?>

<br><br>
    
    <!-- TRIPS LIST -->
    <div class="row">
        <?php if ($totalTrips > 0): ?>
            <?php while ($trip = $result->fetch_assoc()): ?>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><?= htmlspecialchars($trip['title']) ?></h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-1">
                                <strong>User:</strong> <?= htmlspecialchars($user['username']) ?>
                            </p>
                            <p class="mb-1">
                                <strong>From:</strong> <?= htmlspecialchars($trip['start_location']) ?>
                            </p>
                            <p class="mb-1">
                                <strong>To:</strong> <?= htmlspecialchars($trip['end_location']) ?>
                            </p>
                            <p class="mb-1">
                                <strong>Duration:</strong> <?= $trip['num_days'] ?> days
                            </p>
                            <p class="mb-0">
                                <strong>Date:</strong> <?= $trip['start_date'] ?> → <?= $trip['end_date'] ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-info">
                    No trips created yet.
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>



</body>
</html>
