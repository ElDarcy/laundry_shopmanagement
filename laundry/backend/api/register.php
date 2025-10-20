<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$firstName = $data['firstName'] ?? '';
$lastName = $data['lastName'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$contact = $data['contact'] ?? '';
$address = $data['address'] ?? '';

if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($contact)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/', $email)) {
    echo json_encode(['success' => false, 'message' => 'Invalid Gmail email']);
    exit;
}

if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,15}$/', $password)) {
    echo json_encode(['success' => false, 'message' => 'Password does not meet requirements']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Email already exists']);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$name = $firstName . ' ' . $lastName;

$stmt = $pdo->prepare("INSERT INTO users (name, email, password, contact, address, role) VALUES (?, ?, ?, ?, ?, 'user')");
if ($stmt->execute([$name, $email, $hashedPassword, $contact, $address])) {
    $userId = $pdo->lastInsertId();
    $user = ['id' => $userId, 'name' => $name, 'email' => $email, 'role' => 'user'];
    $_SESSION['user'] = $user;
    echo json_encode(['success' => true, 'user' => $user, 'redirect' => 'home.html']);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed']);
}
?>