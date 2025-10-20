<?php
header("Content-Type: application/json");
require_once "config.php";

try {
    $stmt = $pdo->query("SELECT 1");
    echo json_encode([
        "success" => true,
        "message" => "Database connected successfully!"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $e->getMessage()
    ]);
}
?>
