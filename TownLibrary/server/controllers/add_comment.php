<?php
session_start();
// This line is crucial - it tells the browser to expect a JSON response.
header('Content-Type: application/json');

require_once __DIR__ . '/../config/db.php';

// Check if the user is logged in and the request method is POST.
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    // If not, send a JSON error and stop.
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

// Sanitize and validate inputs.
$user_id = $_SESSION['user_id'];
$book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
$comment_text = trim(filter_input(INPUT_POST, 'comment_text', FILTER_SANITIZE_SPECIAL_CHARS));
$parent_comment_id = filter_input(INPUT_POST, 'parent_comment_id', FILTER_VALIDATE_INT) ?: null;

// Check for missing data.
if (!$book_id || empty($comment_text)) {
    // If data is missing, send a JSON error and stop.
    echo json_encode(['success' => false, 'message' => 'Book ID or comment text is missing.']);
    exit;
}

// Use a try-catch block for robust error handling with the database.
try {
    $stmt = $pdo->prepare("INSERT INTO comments (book_id, user_id, comment_text, parent_comment_id) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$book_id, $user_id, $comment_text, $parent_comment_id]);

    if ($success) {
        // On successful insertion, send a JSON success response.
        echo json_encode(['success' => true]);
    } else {
        // If execute() fails for some reason.
        echo json_encode(['success' => false, 'message' => 'Failed to execute database query.']);
    }
} catch (PDOException $e) {
    // If the database connection or query throws an error.
    // In a real application, you might log the detailed error ($e->getMessage()) instead of showing it.
    echo json_encode(['success' => false, 'message' => 'A database error occurred.']);
}
exit;