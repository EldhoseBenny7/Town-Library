<?php


session_start();
require_once '../../../../server/config/db.php';
// In your login processing script

$_SESSION['role'] = 'admin';
// Ensure the user is a logged-in admin and the request is a POST.
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /TownLibrary/client/pages/login.php?error=unauthorized");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method.");
}

$book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
if (!$book_id) {
    header("Location: ../book_management.php?error=invalidid");
    exit;
}

try {
    $pdo->beginTransaction();

    $stmtImg = $pdo->prepare("SELECT book_img FROM book WHERE book_id = ?");
    $stmtImg->execute([$book_id]);
    $book_img_name = $stmtImg->fetchColumn();

    // Delete from child tables first to avoid foreign key constraint errors.
    // The order is important.
    $pdo->prepare("DELETE FROM comment_likes WHERE comment_id IN (SELECT comment_id FROM comments WHERE book_id = ?)")->execute([$book_id]);
    $pdo->prepare("DELETE FROM comments WHERE book_id = ?")->execute([$book_id]);
    $pdo->prepare("DELETE FROM rating WHERE book_id = ?")->execute([$book_id]);
    $pdo->prepare("DELETE FROM wishlist WHERE book_id = ?")->execute([$book_id]);
    $pdo->prepare("DELETE FROM borrow WHERE book_id = ?")->execute([$book_id]);
    $pdo->prepare("DELETE FROM book_author WHERE book_id = ?")->execute([$book_id]);
    
    // Finally, delete the book itself from the main 'book' table.
    $stmtBook = $pdo->prepare("DELETE FROM book WHERE book_id = ?");
    $stmtBook->execute([$book_id]);

    // --- 3. Delete the Physical Image File ---
    if ($book_img_name) {
        $image_path = $_SERVER['DOCUMENT_ROOT'] . '/TownLibrary/client/assets/images/book_images/' . $book_img_name;
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    // If all deletions were successful, commit the transaction.
    $pdo->commit();

    // --- 4. Redirect with Success Message ---
    header("Location: ../book_management.php?success=deleted");
    exit;

} catch (Exception $e) {
    // If any query failed, roll back the entire transaction.
    $pdo->rollBack();
    
    // Redirect with an error message.
    header("Location: ../book_management.php?error=" . urlencode("Deletion failed: " . $e->getMessage()));
    exit;
}