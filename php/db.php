<?php
$dhost = 'localhost';       
$username = 'root'; 
$password = '';
$dbname = 'travelroute_budgetplanner';
$conn = mysqli_connect($dhost, $username, $password, $dbname);
$charset = 'utf8mb4';
// if($conn){
//     echo 'Database connected successfully';
// }
// else{
//     echo 'Database connection failed.';
// }
$dsn = "mysql:host=$dhost;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}


?>