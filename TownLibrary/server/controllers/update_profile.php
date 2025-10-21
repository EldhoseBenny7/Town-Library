<?php
session_start();
require_once __DIR__ . '/../config/db.php';

// Set header to return JSON
header('Content-Type: application/json');

// Security: Check if user is logged in and request is POST
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);
$email = trim($_POST['email']);

// Server-side Validation
if (empty($first_name) || empty($last_name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data provided. Please check all fields.']);
    exit;
}
if (!preg_match("/^[a-zA-Z\s]+$/", $first_name) || !preg_match("/^[a-zA-Z\s]+$/", $last_name)) {
    echo json_encode(['success' => false, 'message' => 'First and last names must contain only letters and spaces.']);
    exit;
}

// Check if the new email is already used by ANOTHER user
$stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
$stmtCheck->execute([$email, $user_id]);
if ($stmtCheck->fetch()) {
    echo json_encode(['success' => false, 'message' => 'This email is already registered to another account.']);
    exit;
}

// Prepare and execute the database update
$stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
if ($stmt->execute([$first_name, $last_name, $email, $user_id])) {
    // Update the session variable
    $_SESSION['first_name'] = $first_name;
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully!', 'newFirstName' => $first_name]);
} else {
    echo json_encode(['success' => false, 'message' => 'An error occurred. Could not update profile.']);
}
exit;