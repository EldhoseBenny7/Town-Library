<?php
session_start();
require_once __DIR__ . '/../../config/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method.");
}

// --- 2. Get All Form Data ---
$book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
$title = trim($_POST['title'] ?? '');
$publication_year = filter_input(INPUT_POST, 'publication_year', FILTER_VALIDATE_INT);
$edition = trim($_POST['edition'] ?? '');
$description = trim($_POST['description'] ?? '');
$author_names = $_POST['author_name'] ?? [];

// Get genre and book type data
$genres = $_POST['genres'] ?? [];
$book_types = $_POST['book_types'] ?? [];
$genre_other_text = trim($_POST['genre_other_text'] ?? '');
$book_type_other_text = trim($_POST['book_type_other_text'] ?? '');

$existing_book_img = $_POST['existing_book_img'] ?? '';
$book_img_name = $existing_book_img;

// --- 3. Basic Validation ---
if (!$book_id || empty($title) || empty($publication_year) || empty($author_names)) {
    // Redirect back with an error if essential data is missing
    header("Location: /TownLibrary/client/pages/admin/book/edit_book.php?id=$book_id&error=missingfields");
    exit;
}

// --- 4. Database Operations within a Transaction ---
try {
    $pdo->beginTransaction();

    // --- 5. Handle "Other" Genre and Book Type ---
    $genre_id = $genres[0] ?? null; // Get the first (and only) selected genre
    if ($genre_id === 'other' && !empty($genre_other_text)) {
        // Insert the new genre and get its ID
        $stmt = $pdo->prepare("INSERT INTO genre (genre_name) VALUES (?)");
        $stmt->execute([$genre_other_text]);
        $genre_id = $pdo->lastInsertId();
    }

    $book_type_id = $book_types[0] ?? null; // Get the first (and only) selected book type
    if ($book_type_id === 'other' && !empty($book_type_other_text)) {
        // Insert the new book type and get its ID
        $stmt = $pdo->prepare("INSERT INTO book_type (type_name) VALUES (?)");
        $stmt->execute([$book_type_other_text]);
        $book_type_id = $pdo->lastInsertId();
    }

    // --- 6. Handle Image Upload ---
    if (isset($_FILES['book_img']) && $_FILES['book_img']['error'] === UPLOAD_ERR_OK) {
        $img = $_FILES['book_img'];
        // IMPORTANT: Use absolute server path for move_uploaded_file
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/TownLibrary/client/assets/images/book_images/';
        $target_file = $upload_dir . basename($img['name']);
        
        if (move_uploaded_file($img['tmp_name'], $target_file)) {
            $book_img_name = basename($img['name']);
        }
    }

    // --- 7. Update the main 'book' table ---
    $stmt = $pdo->prepare("
        UPDATE book 
        SET title = ?, publication_year = ?, edition = ?, book_description = ?, book_img = ?, genre_id = ?, book_type_id = ?
        WHERE book_id = ?
    ");
    $stmt->execute([$title, $publication_year, $edition, $description, $book_img_name, $genre_id, $book_type_id, $book_id]);

    // --- 8. Update Authors (Delete old, insert new) ---
    // First, delete all existing author associations for this book
    $stmtDeleteAuthors = $pdo->prepare("DELETE FROM book_author WHERE book_id = ?");
    $stmtDeleteAuthors->execute([$book_id]);

    // Then, insert the new set of authors and create new associations
    $stmtAuthor = $pdo->prepare("INSERT INTO author (author_name) VALUES (?) ON DUPLICATE KEY UPDATE author_id=LAST_INSERT_ID(author_id)");
    $stmtBookAuthor = $pdo->prepare("INSERT INTO book_author (book_id, author_id) VALUES (?, ?)");

    foreach ($author_names as $name) {
        $trimmed_name = trim($name);
        if (!empty($trimmed_name)) {
            // This will insert the author if they don't exist, or get the ID if they do
            $stmtAuthor->execute([$trimmed_name]);
            $author_id = $pdo->lastInsertId();
            // Create the link in the book_author table
            $stmtBookAuthor->execute([$book_id, $author_id]);
        }
    }

    // If everything was successful, commit the changes to the database
    $pdo->commit();
    header("Location: /TownLibrary/client/pages/admin/book_management.php?success=updated");
    exit;

} catch (Exception $e) {
    // If any step failed, roll back all database changes
    $pdo->rollBack();
    // Redirect back to the edit form with a detailed error
    header("Location: /TownLibrary/client/pages/admin/book/edit_book.php?id=$book_id&error=" . urlencode($e->getMessage()));
    exit;
}