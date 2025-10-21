<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit;
}

$user_id = $_SESSION['user_id'];
$book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);

if (!$book_id) exit;

// Check if the book is already in the wishlist
$stmtCheck = $pdo->prepare("SELECT wishlist_id FROM wishlist WHERE user_id = ? AND book_id = ?");
$stmtCheck->execute([$user_id, $book_id]);

if ($stmtCheck->fetch()) {
    // It exists, so remove it
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND book_id = ?");
    $stmt->execute([$user_id, $book_id]);
} else {
    // It doesn't exist, so add it
    $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, book_id) VALUES (?, ?)");
    $stmt->execute([$user_id, $book_id]);
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;