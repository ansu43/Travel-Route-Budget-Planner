<?php
session_start();
require 'db.php'; // mysqli connection in $conn

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "No trip selected.";
    exit();
}

$trip_id = (int)$_GET['id'];

// Fetch trip details
$sql = "
    SELECT t.*, h.name AS hotel_name, h.price_per_night
    FROM trips t
    LEFT JOIN hotels h ON t.hotel_id = h.id
    WHERE t.id = ? AND t.user_id = ?
    LIMIT 1
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $trip_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$trip = $result->fetch_assoc();
$stmt->close();

if (!$trip) {
    echo "Trip not found.";
    exit();
}

// Calculate hotel cost and total cost
$hotelCost = ($trip['price_per_night'] ?? 0) * ($trip['room'] ?? 0) * ($trip['num_days'] ?? 0);
$totalCost = ($trip['total_cost'] ?? 0) + $hotelCost;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trip Details - <?= htmlspecialchars($trip['title']) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body { background: #f8f9fa; font-size: 1.1rem; }
    .trip-card { border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .trip-card h3 { font-weight: 700; }
    .trip-info { font-size: 1.1rem; }
    @media print {
        .no-print { display: none; }
    }
</style>
</head>
<body>

<div class="container my-4">

    <div class="card trip-card p-4">
        <h3 class="mb-3 text-primary"><?= htmlspecialchars($trip['title']) ?></h3>

        <div class="trip-info">
            <p><strong>Start Location:</strong> <?= htmlspecialchars($trip['start_location']) ?></p>
            <p><strong>End Location:</strong> <?= htmlspecialchars($trip['end_location']) ?></p>
            <p><strong>Distance:</strong> <?= $trip['distance'] ?> km</p>
            <p><strong>Number of Stops:</strong> <?= $trip['num_stops'] ?></p>
            <p><strong>Per Person Cost:</strong> Rs. <?= $trip['per_person_cost'] ?></p>
            <p><strong>Travelers:</strong> <?= $trip['travelers'] ?></p>
            <p><strong>Start Date:</strong> <?= $trip['start_date'] ?></p>
            <p><strong>End Date:</strong> <?= $trip['end_date'] ?></p>
            <p><strong>Number of Days:</strong> <?= $trip['num_days'] ?></p>
            <p><strong>Budget:</strong> Rs. <?= htmlspecialchars($trip['budget']) ?></p>
            <p><strong>Hotel Name:</strong> <?= $trip['hotel_name'] ?? "No Hotel" ?></p>
            <p><strong>Hotel Cost:</strong> Rs. <?= $trip['price_per_night'] ? ($trip['price_per_night']."/night") : "-" ?></p>
            <p><strong>Total Cost:</strong> Rs. <?= $totalCost ?></p>
        </div>

        <div class="mt-4 no-print">
            <button onclick="window.print()" class="btn btn-success"><i class="bi bi-printer"></i> Print Trip</button>
            <a href="display-trip.php" class="btn btn-secondary">Back to Trips</a>
        </div>
    </div>

</div>

</body>
</html>
