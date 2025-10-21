<?php
session_start();
require_once(__DIR__ . '/../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_id'], $_SESSION['user_id'])) {
    $book_id = $_POST['book_id'];
    $user_id = $_SESSION['user_id'];

    // Check if book is already borrowed
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM borrow WHERE book_id = ? AND status = 'not returned'");
    $stmt->execute([$book_id]);
    $isBorrowed = $stmt->fetchColumn();

    if ($isBorrowed == 0) {
        // Insert with status pending
        $stmt = $pdo->prepare("INSERT INTO borrow (book_id, user_id, borrow_date, request_status, status)
                       VALUES (?, ?, NOW(), 'pending', 'not returned')");
$stmt->execute([$book_id, $user_id]);
        header("Location: ../../../client/pages/borrowing_history.php");
        exit;
    } else {
        echo "This book is already borrowed.";
    }
} else {
    echo "Invalid request.";
}
