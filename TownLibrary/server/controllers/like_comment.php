<?php
session_start();
header('Content-Type: application/json'); // Important: Set header for JSON response
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

// 1. Get all required inputs
$user_id = $_SESSION['user_id'];
$comment_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT); // Your JS sends 'id'
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_STRING); // 'like' or 'dislike'

// Validate inputs
if (!$comment_id || !in_array($action, ['like', 'dislike'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
    exit;
}

try {
    // 2. Check if the user has an existing vote on this comment
    $stmtCheck = $pdo->prepare("SELECT like_id, action_type FROM comment_likes WHERE user_id = ? AND comment_id = ?");
    $stmtCheck->execute([$user_id, $comment_id]);
    $existing_vote = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    // 3. Apply the correct logic
    if ($existing_vote) {
        // A vote already exists
        if ($existing_vote['action_type'] === $action) {
            // User clicked the same button again (e.g., un-liking) -> DELETE
            $stmt = $pdo->prepare("DELETE FROM comment_likes WHERE like_id = ?");
            $stmt->execute([$existing_vote['like_id']]);
        } else {
            // User switched their vote (e.g., from like to dislike) -> UPDATE
            $stmt = $pdo->prepare("UPDATE comment_likes SET action_type = ? WHERE like_id = ?");
            $stmt->execute([$action, $existing_vote['like_id']]);
        }
    } else {
        // No vote exists -> INSERT
        $stmt = $pdo->prepare("INSERT INTO comment_likes (user_id, comment_id, action_type) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $comment_id, $action]);
    }

    // 4. Fetch the new like and dislike counts for the comment
    $stmtCounts = $pdo->prepare("
        SELECT
            COUNT(CASE WHEN action_type = 'like' THEN 1 END) AS like_count,
            COUNT(CASE WHEN action_type = 'dislike' THEN 1 END) AS dislike_count
        FROM comment_likes
        WHERE comment_id = ?
    ");
    $stmtCounts->execute([$comment_id]);
    $counts = $stmtCounts->fetch(PDO::FETCH_ASSOC);

    // 5. Send a success response with the new counts
    echo json_encode([
        'success' => true,
        'like_count' => $counts['like_count'] ?? 0,
        'dislike_count' => $counts['dislike_count'] ?? 0
    ]);

} catch (PDOException $e) {
    // Handle any database errors
    echo json_encode(['success' => false, 'message' => 'Database error.']);
}

exit;