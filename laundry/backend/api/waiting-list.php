<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost');
header('Access-Control-Allow-Credentials: true');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode([]);
    exit;
}

$userEmail = $_SESSION['user']['email'];
$stmt = $pdo->prepare("SELECT * FROM waiting_list WHERE user_email = ?");
$stmt->execute([$userEmail]);
$waitingList = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($waitingList);
?>