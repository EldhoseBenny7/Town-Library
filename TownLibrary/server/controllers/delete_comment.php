<?php
session_start();
header('Content-Type: application/json'); // Set header for a JSON response
require_once __DIR__ . '/../config/db.php';

// Security check: User must be logged in and use POST method
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

$comment_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT); // Changed to 'id' to match JS
if (!$comment_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid comment ID.']);
    exit;
}

try {
    $current_user_id = $_SESSION['user_id'];
    $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

    // Admin can delete any comment
    if ($is_admin) {
        $stmt = $pdo->prepare("DELETE FROM comments WHERE comment_id = ?");
        $stmt->execute([$comment_id]);
    } else {
        // Regular users can only delete their own comments
        $stmt = $pdo->prepare("DELETE FROM comments WHERE comment_id = ? AND user_id = ?");
        $stmt->execute([$comment_id, $current_user_id]);
    }

    // Check if a row was actually deleted
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'You do not have permission or the comment does not exist.']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
}

exit;