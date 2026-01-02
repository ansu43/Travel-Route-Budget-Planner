<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: display-trip.php");
    exit();
}

$trip_id = intval($_GET['id']);

// Fetch trip
$stmt = $conn->prepare("SELECT * FROM trips WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $trip_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$trip = $result->fetch_assoc();

if (!$trip) {
    echo "Trip not found!";
    exit();
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $start_location = $_POST['start_location'];
    $end_location = $_POST['end_location'];
    $distance = floatval($_POST['distance']);
    $travelers = intval($_POST['travelers']);
    $cost_per_km = floatval($_POST['cost_per_km']);
    $budget = $_POST['budget'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $startDateObj = new DateTime($start_date);
    $endDateObj = new DateTime($end_date);
    $num_days = $startDateObj->diff($endDateObj)->days + 1;

    $num_stops = floor($distance / 100);
    $per_person_cost = $num_stops * 500;

    $update = $conn->prepare("UPDATE trips SET title=?, start_location=?, end_location=?, distance=?, num_stops=?, per_person_cost=?, start_date=?, end_date=?, num_days=?, travelers=?, cost_per_km=?, budget=? WHERE id=? AND user_id=?");
    $update->bind_param(
        "sssdidssiidssi",
        $title, $start_location, $end_location, $distance, $num_stops, $per_person_cost, $start_date, $end_date, $num_days, $travelers, $cost_per_km, $budget, $trip_id, $user_id
    );

    if ($update->execute()) {
        header("Location: display-trip.php");
        exit();
    } else {
        $error = "Error updating trip: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Trip</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        background-color: #f4f7fa;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .card-header {
        background: linear-gradient(to right, #4caf50, #81c784);
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }
    .btn-save {
        background-color: #4caf50;
        color: white;
    }
    .btn-save:hover {
        background-color: #388e3c;
        color: white;
    }
    .form-label i {
        color: #4caf50;
        margin-right: 5px;
    }
    #map {
    height: 300px;
    width: 100px;
    display: none;
}
</style>
</head>
<body class="py-5">

<div class="container">
    <div class="row">
        <div class="contaier">
            <div class="col-md">
                <div><strong>Total Distance:</strong> <span id="distance">0 km</span></div>
            </div>
            <div id="map"></div>
        </div>
        </div>
    </div>
    <div class="card mx-auto" style="max-width: 700px;">
        <div class="card-header">
            <i class="bi bi-pencil-square"></i> Edit Trip
        </div>
        <div class="card-body">
            <?php if(!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

            <form method="post">
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-card-text"></i> Title</label>
                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($trip['title']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-geo-alt"></i> Start Location</label>
                    <input type="text" name="start_location" class="form-control" value="<?= htmlspecialchars($trip['start_location']) ?>" required id="startLocationInput">
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-geo-alt-fill"></i> End Location</label>
                    <input type="text" name="end_location" class="form-control" value="<?= htmlspecialchars($trip['end_location']) ?>" required id="endLocationInput">
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-arrows-expand"></i> Distance (km)</label>
                    <input type="number" name="distance" class="form-control" value="<?= $trip['distance'] ?>" required id="distanceInput" readonly>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-people-fill"></i> Travelers</label>
                    <input type="number" name="travelers" class="form-control" value="<?= $trip['travelers'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-cash-stack"></i> Cost per KM</label>
                    <input type="number" name="cost_per_km" class="form-control" value="<?= $trip['cost_per_km'] ?>" step="0.01" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-wallet2"></i> Budget</label>
                    <select name="budget" class="form-select" required>
                        <option value="low" <?= $trip['budget']=='low'?'selected':'' ?>>Low</option>
                        <option value="medium" <?= $trip['budget']=='medium'?'selected':'' ?>>Medium</option>
                        <option value="high" <?= $trip['budget']=='high'?'selected':'' ?>>High</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-calendar-check"></i> Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $trip['start_date'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="bi bi-calendar-event"></i> End Date</label>
                    <input type="date" name="end_date" class="form-control" value="<?= $trip['end_date'] ?>" required>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="trip-list.php" class="btn btn-secondary me-2"><i class="bi bi-x-circle"></i> Cancel</a>
                    <button type="submit" class="btn btn-save"><i class="bi bi-check-circle"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.min.js"></script>
<script src="../js/map.js"></script>

</body>
</html>
