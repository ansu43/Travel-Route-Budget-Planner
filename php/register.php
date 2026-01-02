<?php
session_start();
require 'db.php'; // Database connection

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $passwordPlain = $_POST['password'];

    if (!empty($username) && !empty($passwordPlain)) {
        $passwordHashed = password_hash($passwordPlain, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $passwordHashed);

        if ($stmt->execute()) {
            $message = "<div class='alert alert-success'>Registration successful! <a href='login.php' class='alert-link'>Login here</a>.</div>";
        } else {
            $message = "<div class='alert alert-danger'>Username already exists. Please choose another.</div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>All fields are required.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register - Travel Route Budget Planner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="mb-4 text-center">Create an Account</h3>

                    <?= $message ?>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>

                    <p class="mt-3 text-center">
                        Already have an account? <a href="login.php">Login here</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
