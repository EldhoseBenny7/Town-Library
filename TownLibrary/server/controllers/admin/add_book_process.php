<?php
include_once '../../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Start a transaction to ensure all queries succeed or none do
    $pdo->beginTransaction(); 

    try {
        // === Get Form Data (excluding authors for now) ===
        $title = $_POST['title'];
        $year = $_POST['publication_year'];
        $description = $_POST['description'] ?? ''; // Use your column name, e.g., book_description
        $edition = $_POST['edition'];
        
        // Assuming a single genre and type from your form for simplicity
        $genreId = $_POST['genres'][0] ?? null; 
        $typeId = $_POST['book_types'][0] ?? null;
        
        $authorNames = $_POST['author_name'] ?? [];

        if (empty($title) || empty($authorNames) || empty($genreId) || empty($typeId)) {
            throw new Exception("Title, author, genre, and type selections are required.");
        }

        // === Upload Image ===
        $uploadDir = '../../../client/assets/images/book_images/';
        $imgName = basename($_FILES['book_img']['name']);
        $targetPath = $uploadDir . $imgName;
        if (!move_uploaded_file($_FILES['book_img']['tmp_name'], $targetPath)) {
            throw new Exception("Failed to upload image.");
        }

        // === Step 1: Insert the book ONLY ONCE ===
        $insertBook = $pdo->prepare(
            "INSERT INTO book (book_img, title, publication_year, book_description, edition, genre_id, book_type_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $insertBook->execute([$imgName, $title, $year, $description, $edition, $genreId, $typeId]);
        
        // === Step 2: Get the ID of the book we just created ===
        $newBookId = $pdo->lastInsertId();
        if (!$newBookId) {
            throw new Exception("Failed to create the new book record.");
        }

        // === Step 3: Loop through all authors and link them ===
        foreach ($authorNames as $authorName) {
            $authorName = trim($authorName);
            if (empty($authorName)) continue;

            // Find the author's ID, or create a new author if they don't exist
            $stmt = $pdo->prepare("SELECT author_id FROM author WHERE author_name = ?");
            $stmt->execute([$authorName]);
            $authorId = $stmt->fetchColumn();

            if (!$authorId) {
                $insertAuthor = $pdo->prepare("INSERT INTO author (author_name) VALUES (?)");
                $insertAuthor->execute([$authorName]);
                $authorId = $pdo->lastInsertId();
            }

            // Now, link this author to the new book in our linking table
            $linkAuthor = $pdo->prepare("INSERT INTO book_author (book_id, author_id) VALUES (?, ?)");
            $linkAuthor->execute([$newBookId, $authorId]);
        }

        // If everything was successful, commit the changes
        $pdo->commit(); 
        
         echo <<<HTML
            <script>
                alert("Book added successfully!");
                window.location.href = '/TownLibrary/client/pages/admin/book_management.php';
            </script>
        HTML;
        exit;

    } catch (Exception $e) {
        // If any step failed, roll back all changes
        $pdo->rollBack(); 
        echo "Error: " . $e->getMessage();
        echo <<<HTML
            <script>
                alert("Error: {$errorMessage}");
                window.history.back(); // Go back to the form page
            </script>
        HTML;
    }
}