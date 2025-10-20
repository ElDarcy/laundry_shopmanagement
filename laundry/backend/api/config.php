<?php
header("Content-Type: application/json");

$host = "localhost";
$dbname = "thia_nicole_laundry_db";
$username = "root";
$password = "admin123!"; // <-- put your real MySQL root password here

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo json_encode(["success" => true, "message" => "Database connected successfully!"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $e->getMessage()]);
}
?>
