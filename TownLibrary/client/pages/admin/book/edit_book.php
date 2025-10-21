<?php
session_start();
// Replace with your actual database connection
include '../../../../server/config/db.php';

// 1. Get Book ID and check for validity
$book_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$book_id) {
    die("Invalid book ID.");
}

// 2. Fetch main book details
$stmt = $pdo->prepare("SELECT * FROM book WHERE book_id = ?");
$stmt->execute([$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$book) {
    die("Book not found.");
}

// 3. Fetch current authors for this book

$stmtAuthors = $pdo->prepare("
    SELECT author_name 
    FROM author
    WHERE author_id IN (
        SELECT author_id 
        FROM book_author 
        WHERE book_id = ?
    )
");
 

$stmtAuthors->execute([$book_id]);
$current_authors = $stmtAuthors->fetchAll(PDO::FETCH_COLUMN);

// 4. Fetch current genre and book type for this book
$current_genre_id = $book['genre_id'];
$current_type_id = $book['book_type_id']; // Assuming you have a 'book_type_id' column in your 'book' table

// 5. Fetch all possible genres and book types for the form
$genres = $pdo->query("SELECT * FROM genre")->fetchAll(PDO::FETCH_ASSOC);
$types = $pdo->query("SELECT * FROM book_type")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<?php include '../../partials/common.html'; ?>
<head>
    <meta charset="UTF-8" />
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 mb-5">
    <h2 class="mb-4 text-center">Edit "<?= htmlspecialchars($book['title']) ?>"</h2>

    <form method="POST" action="/TownLibrary/server/controllers/admin/edit_book_process.php" enctype="multipart/form-data" id="bookForm" novalidate>

        <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">

        <div class="mb-3">
            <label class="form-label">Book Title</label>
            <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Publication Year</label>
            <input type="number" class="form-control" name="publication_year" value="<?= htmlspecialchars($book['publication_year']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Edition</label>
            <input type="text" class="form-control" name="edition" value="<?= htmlspecialchars($book['edition']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="3" required><?= htmlspecialchars($book['book_description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Book Type</label><br>
            <?php foreach ($types as $type): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="book_types[]" value="<?= $type['book_type_id'] ?>" id="type_<?= $type['book_type_id'] ?>"
                        <?php if ($type['book_type_id'] == $current_type_id) echo 'checked'; ?>>
                    <label class="form-check-label" for="type_<?= $type['book_type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></label>
                </div>
            <?php endforeach; ?>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="book_types[]" value="other" id="book_type_other">
                <label class="form-check-label" for="book_type_other">Other</label>
            </div>
            <div id="bookTypeOtherInput" class="mt-2 d-none">
                <input type="text" name="book_type_other_text" class="form-control" placeholder="Enter new book type">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label><br>
            <?php foreach ($genres as $genre): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="genres[]" value="<?= $genre['genre_id'] ?>" id="genre_<?= $genre['genre_id'] ?>"
                        <?php if ($genre['genre_id'] == $current_genre_id) echo 'checked'; ?>>
                    <label class="form-check-label" for="genre_<?= $genre['genre_id'] ?>"><?= htmlspecialchars($genre['genre_name']) ?></label>
                </div>
            <?php endforeach; ?>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" name="genres[]" value="other" id="genre_other">
                <label class="form-check-label" for="genre_other">Other</label>
            </div>
            <div id="genreOtherInput" class="mt-2 d-none">
                <input type="text" name="genre_other_text" class="form-control" placeholder="Enter new genre">
            </div>
        </div>

        <div class="mb-3">
    <label class="form-label">Authors</label>
    <div id="authorFields">
        
        <?php foreach ($current_authors as $index => $author_name): ?>
            <div class="input-group mb-2">
                <input type="text" class="form-control author-name" name="author_name[]" value="<?= htmlspecialchars($author_name) ?>" required>
                <button class="btn btn-outline-danger remove-author-btn" type="button">Remove</button>
            </div>
        <?php endforeach; ?>

    </div>
    <button type="button" id="addAuthorBtn" class="btn btn-success mt-2">Add Another Author</button>
</div>

        <div class="mb-3">
            <label class="form-label">Current Book Cover</label><br>
            <img src="/TownLibrary/client/assets/images/book_images/<?= htmlspecialchars($book['book_img']) ?>" alt="Current Cover" width="100">
            <input type="hidden" name="existing_book_img" value="<?= htmlspecialchars($book['book_img']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Upload New Cover (Optional)</label>
            <input type="file" name="book_img" accept="image/*" class="form-control">
        </div>

        <a href="../book_management.php" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<script src="/TownLibrary/client/assets/js/edit_book.js"></script>
</body>
</html>