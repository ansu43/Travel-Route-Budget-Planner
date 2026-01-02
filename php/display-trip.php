<?php
session_start();
require 'db.php'; // mysqli connection in $conn

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'display-trip.php';
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- 1️⃣ Fetch user's trips ---
$userTripsSql = "
    SELECT t.*, h.name AS hotel_name, h.price_per_night 
    FROM trips t 
    LEFT JOIN hotels h ON t.hotel_id = h.id 
    WHERE t.user_id = ? 
    ORDER BY t.created_at DESC
";
$stmt = $conn->prepare($userTripsSql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$userTripsResult = $stmt->get_result();
$userTrips = $userTripsResult->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// --- 2️⃣ Get user's last trip budget ---
$lastTripSql = "SELECT budget FROM trips WHERE user_id = ? ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($lastTripSql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$lastTripResult = $stmt->get_result();
$lastTrip = $lastTripResult->fetch_assoc();
$lastBudget = $lastTrip['budget'] ?? null;
$stmt->close();

// --- 3️⃣ Recommended trips ---
$recommendedTrips = [];
if ($lastBudget) {
    $recSql = "
        SELECT t.*, h.name AS hotel_name, h.price_per_night AS hotel_price 
        FROM trips t
        LEFT JOIN hotels h ON t.hotel_id = h.id
        WHERE t.user_id != ? AND t.budget = ?
        ORDER BY RAND()
        LIMIT 3
    ";
    $stmt = $conn->prepare($recSql);
    $stmt->bind_param("is", $user_id, $lastBudget);
    $stmt->execute();
    $recResult = $stmt->get_result();
    $recommendedTrips = $recResult->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// --- 4️⃣ Trending / Latest Trips ---
$latestTripsSql = "
    SELECT t.*, h.name AS hotel_name, h.price_per_night AS hotel_price
    FROM trips t
    LEFT JOIN hotels h ON t.hotel_id = h.id
    WHERE t.user_id != ?
    ORDER BY t.created_at DESC
    LIMIT 3
";
$stmt = $conn->prepare($latestTripsSql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$latestResult = $stmt->get_result();
$latestTrips = $latestResult->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Trips - Travel Route Budget Planner</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    body { background: #f8f9fa; }
    .section-header {
        background: linear-gradient(90deg, #0d6efd, #20c997);
        color: white;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-weight: bold;
    }
    .trip-card {
        transition: transform 0.2s, box-shadow 0.2s;
        border: none;
    }
    .trip-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .badge-cost {
        background: #ffc107;
        color: #000;
    }
    .badge-budget {
        background: #198754;
        color: #fff;
    }
    .card-title {
        font-weight: 600;
    }
</style>
</head>
<body>

<div class="container mt-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">📌 Your Trips</h2>
        <div>
            <a href="../home.html" class="btn btn-success btn-sm me-2">
                <i class="bi bi-plus-circle"></i> Create Trip
            </a>
            <a href="logout.php" class="btn btn-secondary btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

    <!-- Alerts -->
    <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success shadow-sm"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger shadow-sm"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- User Trips Table -->
    <div class="card shadow-sm rounded-3 mb-5">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>S.N.</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Distance</th>
                            <th>Stops</th>
                            <th>Per Person Cost</th>
                            <th>Hotel</th>
                            <th>Hotel Cost</th>
                            <th>Rooms</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Travelers</th>
                            <th>Budget</th>
                            <th>Total Cost</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sn = 1;
                        foreach ($userTrips as $row):
                            $hotelCost = ($row['price_per_night'] ?? 0) * ($row['room'] ?? 0) * ($row['num_days'] ?? 0);
                            $totalCost = ($row['total_cost'] ?? 0) + $hotelCost;
                        ?>
                        <tr>
                            <td><?= $sn++ ?></td>
                            <td><?= htmlspecialchars($row['start_location']) ?></td>
                            <td><?= htmlspecialchars($row['end_location']) ?></td>
                            <td><?= $row['distance'] ?> km</td>
                            <td><?= $row['num_stops'] ?></td>
                            <td><span class="badge badge-cost">Rs. <?= $row['per_person_cost'] ?></span></td>
                            <td><?= $row['hotel_name'] ?? "No Hotel" ?></td>
                            <td><?= $row['price_per_night'] ? "Rs. ".$row['price_per_night']."/night" : "-" ?></td>
                            <td><?= $row['room'] ?? "-" ?></td>
                            <td><?= $row['start_date'] ?></td>
                            <td><?= $row['end_date'] ?></td>
                            <td><?= $row['num_days'] ?></td>
                            <td><?= $row['travelers'] ?></td>
                            <td><span class="badge badge-budget">Rs. <?= htmlspecialchars($row['budget']) ?></span></td>
                            <td><strong>Rs. <?= $totalCost ?></strong></td>
                            <td>
    <div class="d-flex flex-wrap gap-1">
        <a href="edit-trip.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-pencil"></i> Edit
        </a>
        <a href="delete-trip.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
            <i class="bi bi-trash"></i> Delete
        </a>
        <a href="trip-details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">
            <i class="bi bi-printer"></i> Print
        </a>
    </div>
</td>

                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recommended Trips -->
    <div class="section-header">🎯 Recommended Trips (Same Budget)</div>
    <div class="row">
        <?php foreach($recommendedTrips as $trip): ?>
            <div class="col-md-4">
                <div class="card trip-card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($trip['hotel_name'] ?? "No Hotel") ?></h5>
                        <p>
                            <i class="bi bi-geo-alt-fill text-danger"></i> <?= htmlspecialchars($trip['start_location']) ?> → <?= htmlspecialchars($trip['end_location']) ?><br>
                            <span class="badge badge-cost">Budget: Rs. <?= htmlspecialchars($trip['budget']) ?></span><br>
                            <span class="badge badge-budget">Total Cost: Rs. <?= $trip['per_person_cost'] + $trip['hotel_price'] ?></span>
                        </p>
                        <a href="view-trip.php?id=<?= $trip['id'] ?>" class="btn btn-outline-info btn-sm w-100"><i class="bi bi-eye"></i> View Trip</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>    
    </div>

    <!-- Trending / Latest Trips -->
    <div class="section-header mt-5">🔥 Trending / Latest Trips</div>
    <div class="row">
        <?php foreach($latestTrips as $trip): ?>
            <div class="col-md-4">
                <div class="card trip-card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($trip['hotel_name'] ?? "No Hotel") ?></h5>
                        <p>
                            <i class="bi bi-geo-alt text-primary"></i> <?= htmlspecialchars($trip['start_location']) ?> → <?= htmlspecialchars($trip['end_location']) ?><br>
                            <span class="badge badge-budget">Total Cost: Rs. <?= $trip['per_person_cost'] + $trip['hotel_price'] ?></span>
                        </p>
                        <a href="view-trip.php?id=<?= $trip['id'] ?>" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-eye"></i> View Trip</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>
</body>
</html>
