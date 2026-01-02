<?php
session_start();
require 'db.php';

// Protect page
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

// Delete the trip only if it belongs to the logged-in user
$stmt = $conn->prepare("DELETE FROM trips WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $trip_id, $user_id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: display-trip.php");
    exit();
} else {
    echo "Error deleting trip: " . $stmt->error;
}
?>
