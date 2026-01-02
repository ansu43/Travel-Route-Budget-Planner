<?php

session_start();
require 'db.php';

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
// When fetching hotels, also get 'id'
$hotelStmt = $pdo->prepare("SELECT id, name, rating, location FROM hotels WHERE location = ? AND rating BETWEEN ? AND ? LIMIT 3");
$hotelStmt->execute([$end_location, $minRating, $maxRating]);
$hotels = $hotelStmt->fetchAll();
?>

<?php if (!empty($hotels)) : ?>
        <form action="storeTrip.php" method="POST">
            <div class="card mt-4 shadow border-0 p-3">
                <h4>Select a Hotel in</h4>

                <div class="row">
                    <?php foreach ($hotels as $index => $hotel): ?>
                        <div class="col-md-4">
                            <div class="card mb-3 hotel-card">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($hotel['name']) ?></h5>
                                    <p class="card-text">
                                        <strong>Rating:</strong> <?= htmlspecialchars($hotel['rating']) ?><br>
                                        <strong>Location:</strong> <?= htmlspecialchars($hotel['location']) ?>
                                    </p>
                                    <div class="form-check">
                                        <!-- Use hotel id if available, else index as fallback -->
                                        <input class="form-check-input hotel-radio" type="radio" name="hotel_id" id="hotel<?= $index ?>" value="<?= htmlspecialchars($hotel['id'] ?? $index) ?>" >
                                        <label class="form-check-label" for="hotel<?= $index ?>">
                                            Select this hotel
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

             <div class="text-end mt-3">
                <button class="btn btn-primary">Save Trip</button>
            </div>
        </form>
    <?php else: ?>
        <div class="alert alert-warning mt-4">
            No hotels found in <?= htmlspecialchars($end_location) ?> for the selected budget.
        </div>
    <?php endif; ?>