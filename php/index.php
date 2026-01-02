<?php
// trip-details.php
session_start(); // MUST be at the very top
require 'db.php'; // include DB connection

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$is_admin = $user && $user['is_admin'];

// Process POST data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $start_location = $_POST['start_location'] ?? '';
    $end_location = $_POST['end_location'] ?? '';
    $distance = (float)($_POST['distance'] ?? 0);
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $travelers = (int)($_POST['travelers'] ?? 0);
    $cost_per_km = (float)($_POST['cost_per_km'] ?? 0);
    $budget = $_POST['budget'] ?? '';
    
    // Calculations
    $travel_cost = $distance * $cost_per_km;
    $stopDistance = 100; // km
    $costPerStop = 500; // Rs per person
    $numStops = floor($distance / $stopDistance);
    $perPersonCost = $numStops * $costPerStop;
    
    $startDateObj = new DateTime($start_date);
    $endDateObj = new DateTime($end_date);
    $interval = $startDateObj->diff($endDateObj);
    $numDays = $interval->days + 1; // Include start date
} else {
    // If accessed directly without POST
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trip Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">

<div class="container">
    <h2 class="mb-4">Trip Details</h2>
    <div class="card shadow border-0 p-3">
        <p><strong>Start Location:</strong> <?= htmlspecialchars($start_location) ?></p>
        <p><strong>End Location:</strong> <?= htmlspecialchars($end_location) ?></p>
        <p><strong>Distance:</strong> <?= htmlspecialchars($distance) ?> km</p>
        <p><strong>Start Date:</strong> <?= htmlspecialchars($start_date) ?></p>
        <p><strong>End Date:</strong> <?= htmlspecialchars($end_date) ?></p>
        <p><strong>Travelers:</strong> <?= htmlspecialchars($travelers) ?></p>
        <p><strong>Total Stops:</strong> <?= htmlspecialchars($numStops) ?></p>
        <p><strong>Travel Food Cost:</strong> Rs. <?= htmlspecialchars($perPersonCost) ?></p>
        <p><strong>Cost per KM:</strong> Rs. <?= htmlspecialchars($cost_per_km) ?></p>
        <p><strong>Travel Cost:</strong> Rs. <?= htmlspecialchars($travel_cost) ?></p>
        <p><strong>Number of Days:</strong> <?= htmlspecialchars($numDays) ?></p>
        <p><strong>Budget:</strong> <?= htmlspecialchars($budget) ?></p>
    </div>

    <a href="index.php" class="btn btn-primary mt-3"><i class="bi bi-arrow-left"></i> Back to Trips</a>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
