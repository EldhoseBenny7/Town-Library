<?php
session_start();
require_once __DIR__ . '/../../server/config/db.php';

// Get the search query from the URL and sanitize it
$query = trim($_GET['query'] ?? '');

$results = [];
if (!empty($query)) {
    $searchTerm = '%' . $query . '%';

    // Query the database for books, authors, or genres matching the search term
    $stmt = $pdo->prepare("
        SELECT DISTINCT
            b.book_id,
            b.title,
            b.book_img,
            a.author_name,
            CASE
                WHEN EXISTS (
                    SELECT 1 FROM borrow bo
                    WHERE bo.book_id = b.book_id AND bo.status = 'not returned'
                ) THEN 'Not Available'
                ELSE 'Available'
            END AS availability_status
        FROM book b
        LEFT JOIN author a ON b.author_id = a.author_id
        LEFT JOIN genre g ON b.genre_id = g.genre_id
        WHERE
            b.title LIKE ? OR
            a.author_name LIKE ? OR
            g.genre_name LIKE ?
           GROUP BY
        b.book_id,
        b.title,
        b.book_img,
        a.author_name
    ");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Include the standard header for the page
include __DIR__ . '/partials/header.php';
?>

<main class="main-content">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <?php if (empty($query)): ?>
                    <h2 class="mb-4">Please enter a search term.</h2>
                <?php else: ?>
                    <h2 class="mb-4">Search Results for "<?= htmlspecialchars($query) ?>"</h2>
                    <p class="text-muted"><?= count($results) ?> results found.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <?php if (!empty($results)): ?>
                <?php foreach ($results as $book): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="book_details.php?book_id=<?= $book['book_id'] ?>" class="book-card-link" style="text-decoration: none;">
                            <div class="card h-100">
                                <img src="../assets/images/book_images/<?= htmlspecialchars($book['book_img']) ?>" class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>">
                                <div class="card-body">
                                    <h6 class="card-title"><?= htmlspecialchars($book['title']) ?></h6>
                                    <p class="card-text small text-muted"><?= htmlspecialchars($book['author_name']) ?></p>
                                    <p class="mb-1 fw-bold text-<?= $book['availability_status'] === 'Available' ? 'success' : 'danger' ?>">
                                        <?= $book['availability_status'] ?>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php elseif (!empty($query)): ?>
                <div class="col-12">
                    <div class="alert alert-warning" role="alert">
                        No books found matching your search. Please try a different term.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php
// Include the standard footer
include __DIR__ . '/partials/footer.php';
?>