<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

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
    $stopDistance = 100; // km
    $costPerStop = 500; // Rs per person
    $numStops = floor($distance / $stopDistance);
    $perPersonFoodCost = $numStops * $costPerStop;
    $travel_cost = $distance * $cost_per_km + $perPersonFoodCost;
    $startDateObj = new DateTime($start_date);
    $endDateObj = new DateTime($end_date);
    $interval = $startDateObj->diff($endDateObj);
    $numDays = $interval->days + 1;

    $total_cost = $travel_cost * $travelers;
} else {
    echo "No data received.";
    exit;
}

// Hotel filter logic
$minRating = 0;
$maxRating = 5;
switch ($budget) {
    case 'low': $minRating = 1; $maxRating = 2; break;
    case 'medium': $minRating = 2; $maxRating = 3.5; break;
    case 'high': $minRating = 3.5; $maxRating = 5; break;
}

// Fetch hotels
$hotelStmt = $pdo->prepare("
    SELECT id, name, rating, location, price_per_night
    FROM hotels 
    WHERE (location = ? OR location = ?) 
      AND rating BETWEEN ? AND ? 
    LIMIT 3
");
$hotelStmt->execute([$end_location, 'XYZ', $minRating, $maxRating]);
$hotels = $hotelStmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Trip Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background: #f8f9fa; }
.card-trip { border: none; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; }
.card-trip:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
.section-header { 
    background: linear-gradient(90deg, #0d6efd, #20c997); 
    color: #fff; padding: 10px 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;
}
.badge-budget { background: #198754; color: #fff; }
.badge-cost { background: #ffc107; color: #000; }
.hotel-card { border-radius: 10px; }
</style>
</head>
<body>

<div class="container mt-4">

    <!-- Trip Summary Header -->
    <div class="section-header">🚗 Trip Summary</div>
    <div class="card card-trip shadow-sm mb-4 p-3">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Start Location:</strong> <?= htmlspecialchars($start_location) ?></p>
                <p><strong>End Location:</strong> <?= htmlspecialchars($end_location) ?></p>
                <p><strong>Distance:</strong> <?= htmlspecialchars($distance) ?> km</p>
                <p><strong>Total Stops:</strong> <?= htmlspecialchars($numStops) ?></p>
                <p><strong>Number of Days:</strong> <?= htmlspecialchars($numDays) ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Start Date:</strong> <?= htmlspecialchars($start_date) ?></p>
                <p><strong>End Date:</strong> <?= htmlspecialchars($end_date) ?></p>
                <p><strong>Travelers:</strong> <?= htmlspecialchars($travelers) ?></p>
                <p><strong>Travel Cost per Person:</strong> <span class="badge badge-cost">Rs. <?= htmlspecialchars($travel_cost) ?></span></p>
                <p><strong>Total Cost:</strong> <span class="badge badge-budget">Rs. <?= htmlspecialchars($total_cost) ?></span></p>
                <p><strong>Budget:</strong> <?= htmlspecialchars(ucfirst($budget)) ?></p>
            </div>
        </div>
    </div>

    <!-- Hotels Selection -->
    <div class="section-header">🏨 Hotel Options in <?= htmlspecialchars($end_location) ?></div>
    <form action="save-trip.php" method="POST">
        <div class="row">
            <?php if (!empty($hotels)): ?>
                <?php foreach ($hotels as $i => $hotel): ?>
                    <div class="col-md-4">
                        <div class="card hotel-card card-trip mb-3 shadow-sm p-2">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($hotel['name']) ?></h5>
                                <p><strong>Rating:</strong> <?= htmlspecialchars($hotel['rating']) ?>/5<br>
                                   <strong>Price/Night:</strong> Rs. <?= htmlspecialchars($hotel['price_per_night']) ?></p>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="hotel_id" id="hotel<?= $i ?>" value="<?= $hotel['id'] ?>" required>
                                    <label class="form-check-label" for="hotel<?= $i ?>">Select this hotel</label>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning">No hotels found. You can still save the trip without a hotel.</div>
                    <input type="hidden" name="hotel_id" value="">
                </div>
            <?php endif; ?>
        </div>

        <!-- Rooms -->
        <div class="mt-3">
            <label class="form-label">Number of Rooms (1 room = 2 people)</label>
            <input type="number" name="rooms" id="rooms" class="form-control" placeholder="Enter number of rooms" min="1" required>
        </div>

        <!-- Hidden trip data -->
        <input type="hidden" name="start_location" value="<?= htmlspecialchars($start_location) ?>">
        <input type="hidden" name="end_location" value="<?= htmlspecialchars($end_location) ?>">
        <input type="hidden" name="distance" value="<?= htmlspecialchars($distance) ?>">
        <input type="hidden" name="start_date" value="<?= htmlspecialchars($start_date) ?>">
        <input type="hidden" name="end_date" value="<?= htmlspecialchars($end_date) ?>">
        <input type="hidden" name="travelers" value="<?= htmlspecialchars($travelers) ?>">
        <input type="hidden" name="cost_per_km" value="<?= htmlspecialchars($cost_per_km) ?>">
        <input type="hidden" name="budget" value="<?= htmlspecialchars($budget) ?>">
        <input type="hidden" name="per_person_cost" value="<?= htmlspecialchars($travel_cost) ?>">
        <input type="hidden" name="num_stops" value="<?= htmlspecialchars($numStops) ?>">
        <input type="hidden" name="per_person_food_cost" value="<?= htmlspecialchars($perPersonFoodCost) ?>">
        <input type="hidden" name="num_days" value="<?= htmlspecialchars($numDays) ?>">
        <input type="hidden" name="total_cost" value="<?= htmlspecialchars($total_cost) ?>">

        <div class="text-end mt-3">
            <button class="btn btn-success btn-lg"><i class="bi bi-check-circle"></i> Save Trip</button>
        </div>
    </form>
</div>

<!-- Validation -->
<script>
document.querySelector("form").addEventListener("submit", function(e) {
    let travelers = parseInt(document.getElementsByName("travelers")[0].value);
    let rooms = parseInt(document.getElementById("rooms").value);
    let maxCapacity = rooms * 2;
    if (travelers > maxCapacity) {
        alert("Error: One room can only accommodate 2 people. Please increase rooms.");
        e.preventDefault();
    }
});
</script>

</body>
</html>
