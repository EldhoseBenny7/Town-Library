<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../client/pages/index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);

if (!$book_id || !$rating || $rating < 1 || $rating > 5) {
     header("Location: ../../client/pages/book_details.php?book_id=$book_id&error=invalidrating");
    exit;
}

// Check if user has already rated this book (UPSERT logic)
$stmtCheck = $pdo->prepare("SELECT rating_id FROM rating WHERE user_id = ? AND book_id = ?");
$stmtCheck->execute([$user_id, $book_id]);

if ($stmtCheck->fetch()) {
    // User has rated before -> UPDATE
    $stmt = $pdo->prepare("UPDATE rating SET rating = ? WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$rating, $user_id, $book_id]);
} else {
    // First time rating -> INSERT
    $stmt = $pdo->prepare("INSERT INTO rating (user_id, book_id, rating) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $book_id, $rating]);
}

header("Location: ../../client/pages/book_details.php?book_id=$book_id&success=ratingupdated");
exit;