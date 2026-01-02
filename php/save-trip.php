<?php
session_start();
require 'db.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rooms = (int)($_POST['rooms'] ?? 0);


    $hotel_id = isset($_POST['hotel_id']) ? intval($_POST['hotel_id']) : null;
    // Grab all other trip details from $_POST
    $start_location = $_POST['start_location'] ?? '';
    $end_location = $_POST['end_location'] ?? '';
    $distance = floatval($_POST['distance'] ?? 0);
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $travelers = intval($_POST['travelers'] ?? 0);
    $cost_per_km = floatval($_POST['cost_per_km'] ?? 0);
    $budget = $_POST['budget'] ?? '';
    $total_cost = floatval($_POST['total_cost'] ?? 0);
    $num_stops = intval($_POST['num_stops'] ?? 0);
    $per_person_cost = floatval($_POST['per_person_cost'] ?? 0);
    $num_days = intval($_POST['num_days'] ?? 0);

    // Get user ID from session username
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$_SESSION['username']]);
    $user = $stmt->fetch();
    if (!$user) {
        die("User not found.");
    }
    $user_id = $user['id'];

    // Optional: verify hotel exists
    if ($hotel_id) {
        $stmt = $pdo->prepare("SELECT id FROM hotels WHERE id = ?");
        $stmt->execute([$hotel_id]);
        if (!$stmt->fetch()) {
            die("Selected hotel does not exist.");
        }
    }

    // Insert trip
    $stmt = $pdo->prepare("INSERT INTO trips (user_id, start_location, end_location, distance, start_date, end_date, travelers, cost_per_km, budget, total_cost, num_stops, per_person_cost, num_days, hotel_id, room) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $user_id, $start_location, $end_location, $distance, $start_date, $end_date, $travelers, $cost_per_km, $budget, $total_cost, $num_stops, $per_person_cost, $num_days, $hotel_id, $rooms
    ]);

    header('Location: display-trip.php');
    exit;
} else {
    echo "Invalid request method.";
    exit;
}
?>
