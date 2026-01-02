<?php
session_start();
require 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Validate trip ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Trip not found";
    exit();
}
$trip_id = intval($_GET['id']);

// Fetch trip details with hotel info
$sql = "SELECT 
            t.id, 
            t.title, 
            t.start_location, 
            t.end_location, 
            t.distance, 
            t.num_stops, 
            t.per_person_cost, 
            t.start_date, 
            t.end_date, 
            t.num_days, 
            t.travelers, 
            t.cost_per_km, 
            t.budget, 
            t.total_cost, 
            t.room, 
            t.created_at,
            h.name AS hotel_name, 
            h.location AS hotel_location, 
            h.price_per_night, 
            h.rating AS hotel_rating
        FROM trips t
        LEFT JOIN hotels h 
            ON t.hotel_id = h.id
        WHERE t.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $trip_id);
$stmt->execute();
$result = $stmt->get_result();
$trip = $result->fetch_assoc();

if (!$trip) {
    echo "Trip not found!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Trip - <?= htmlspecialchars($trip['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #fff9c4);
        }
        .card {
            border-radius: 15px;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(to right, #0288d1, #43a047, #fbc02d);
        }
        .card-header h3 {
            font-weight: bold;
        }
        .trip-info p {
            font-size: 1rem;
            margin-bottom: 8px;
        }
        .highlight {
            background: #e8f5e9;
            padding: 10px;
            border-radius: 10px;
        }
        .btn-custom {
            background: #43a047;
            color: white;
            font-weight: 500;
        }
        .btn-custom:hover {
            background: #2e7d32;
        }
        .hotel-section {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header text-white">
            <h3 class="mb-0"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($trip['title']) ?></h3>
        </div>
        <div class="card-body trip-info">
            <div class="row">
                <div class="col-md-6">
                    <p><i class="bi bi-flag-fill text-primary"></i> <strong>Start Location:</strong> <?= htmlspecialchars($trip['start_location']) ?></p>
                    <p><i class="bi bi-flag text-danger"></i> <strong>End Location:</strong> <?= htmlspecialchars($trip['end_location']) ?></p>
                    <p><i class="bi bi-signpost-2 text-success"></i> <strong>Distance:</strong> <?= $trip['distance'] ?> km</p>
                    <p><i class="bi bi-people-fill text-info"></i> <strong>Travelers:</strong> <?= $trip['travelers'] ?></p>
                </div>
                <div class="col-md-6">
                    <p><i class="bi bi-calendar-event text-warning"></i> <strong>Start Date:</strong> <?= $trip['start_date'] ?></p>
                    <p><i class="bi bi-calendar-check text-success"></i> <strong>End Date:</strong> <?= $trip['end_date'] ?></p>
                    <p><i class="bi bi-clock-fill text-primary"></i> <strong>Days:</strong> <?= $trip['num_days'] ?></p>
                    <p><i class="bi bi-cash-coin text-success"></i> <strong>Budget:</strong> Rs. <?= $trip['budget'] ?></p>
                </div>
            </div>

            <div class="highlight mt-3">
                <p><i class="bi bi-wallet2 text-primary"></i> <strong>Per Person Cost:</strong> Rs. <?= $trip['per_person_cost'] ?></p>
                <p><i class="bi bi-currency-exchange text-warning"></i> <strong>Total Cost:</strong> Rs. <?= $trip['total_cost'] ?></p>
                <p><i class="bi bi-door-open text-success"></i> <strong>Room:</strong> <?= $trip['room'] ?: "Not specified" ?></p>
            </div>

            <?php if ($trip['hotel_name']): ?>
                <div class="hotel-section mt-4">
                    <h5><i class="bi bi-building text-primary"></i> Hotel Details</h5>
                    <p><strong>Name:</strong> <?= htmlspecialchars($trip['hotel_name']) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($trip['hotel_location']) ?></p>
                    <p><strong>Price Per Night:</strong> Rs. <?= $trip['price_per_night'] ?></p>
                    <p><strong>Rating:</strong> <?= $trip['hotel_rating'] ? $trip['hotel_rating']."/5" : "Not Rated" ?></p>
                </div>
            <?php else: ?>
                <p class="text-muted mt-3"><i class="bi bi-exclamation-circle"></i> No hotel booked for this trip.</p>
            <?php endif; ?>
        </div>
        <div class="card-footer text-end">
            <a href="display-trip.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
            
        </div>
    </div>
</div>

</body>
</html>
