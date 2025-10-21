<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Expires: 0");
header("Pragma: no-cache");

session_start();
require_once __DIR__ . '/../../server/config/db.php';
include __DIR__ . '/partials/header.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=" . urlencode("You must be logged in to access the dashboard."));
    exit;
}

$firstName = $_SESSION['first_name'] ?? 'User';

$message = '';
if (isset($_GET['msg']) && $_GET['msg'] === 'registered') {
    $message = "Registration successful! Welcome to TownLibrary, " . htmlspecialchars($firstName) . ".";
} else {
    $message = "Welcome back, " . htmlspecialchars($firstName) . "!";
}

//  Check if current user has borrowed any book (status = not returned)
$userHasBorrowed = false;
$borrowedBookId = null;

$stmtCheck = $pdo->prepare("
    SELECT book_id 
    FROM borrow 
    WHERE user_id = ? AND status = 'not returned'
    LIMIT 1
");
$stmtCheck->execute([$_SESSION['user_id']]);
if ($borrowedBook = $stmtCheck->fetch(PDO::FETCH_ASSOC)) {
    $userHasBorrowed = true;
    $borrowedBookId = $borrowedBook['book_id'];
}

//Fetch all books
$stmt = $pdo->query("
-- Step 0: Pre-aggregate author names for each book
WITH BookAuthors AS (
    SELECT
        ba.book_id,
        GROUP_CONCAT(a.author_name SEPARATOR ', ') AS authors
    FROM book_author ba
    JOIN author a ON ba.author_id = a.author_id
    GROUP BY ba.book_id
),
BaseBooks AS (
    -- Step 1: Join basic book data with genre and pre-aggregated authors
    SELECT DISTINCT
        b.book_id,
        b.title,
        b.book_img,
        g.genre_name,
        ba.authors
    FROM book b
    LEFT JOIN genre g ON b.genre_id = g.genre_id
    INNER JOIN (
        SELECT genre_name FROM genre ORDER BY genre_name LIMIT 6
    ) AS top_genres ON g.genre_name = top_genres.genre_name
    LEFT JOIN BookAuthors ba ON b.book_id = ba.book_id
),
RatedBooks AS (
    -- Step 2: Add average rating to books
    SELECT
        bb.book_id,
        bb.title,
        bb.book_img,
        bb.genre_name,
        bb.authors,
        COALESCE(AVG(r.rating), 0) AS avg_rating
    FROM BaseBooks bb
    LEFT JOIN rating r ON bb.book_id = r.book_id
    GROUP BY
        bb.book_id, bb.title, bb.book_img, bb.genre_name, bb.authors
),
AvailabilityCheck AS (
    -- Step 3: Determine availability
    SELECT
        rb.*, -- Select all columns from RatedBooks
        CASE
            WHEN EXISTS (
                SELECT 1 FROM borrow bo
                WHERE bo.book_id = rb.book_id AND bo.status = 'not returned'
            ) THEN 'Not Available'
            ELSE 'Available'
        END AS availability_status,
    
        (
            SELECT DATE_FORMAT(DATE_ADD(bo.borrowed_at, INTERVAL 30 DAY), '%Y-%m-%d')
            FROM borrow bo
            WHERE bo.book_id = rb.book_id AND bo.status = 'not returned'
            LIMIT 1
        ) AS expected_return_date

    FROM RatedBooks rb
),
RankedBooks AS (
    -- Step 4: Assign row numbers
    SELECT
        ac.*,
        ROW_NUMBER() OVER(PARTITION BY ac.genre_name ORDER BY ac.title) as rn
    FROM AvailabilityCheck ac
)
-- Final SELECT: Filter and order the results
SELECT
    book_id,
    title,
    book_img,
    genre_name,
    authors,
    avg_rating,
    availability_status,
    expected_return_date
FROM RankedBooks
WHERE rn <= 10
ORDER BY genre_name, title;
");
$booksByGenre = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $genre = $row['genre_name'];
    if (!isset($booksByGenre[$genre])) {
        $booksByGenre[$genre] = [];
    }

    //  Force Not Available for all books if user has borrowed one (except the borrowed book itself)
    if ($userHasBorrowed && $row['book_id'] != $borrowedBookId) {
        $row['availability_status'] = 'Not Available';
    }

    $booksByGenre[$genre][] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - TownLibrary</title>

    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate" />
    <meta http-equiv="Pragma" content="no-cache" />
    <meta http-equiv="Expires" content="0" />

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        // This forces the browser to check the user's login status when using the back button.
        window.addEventListener('pageshow', function(event) {
            // The persisted property is true if the page is from the back-forward cache.
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</head>

<body>
    <main class="main-content">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="welcome-section">
                        <h2 class="welcome-title"><?php echo htmlspecialchars($message); ?></h2>
                        <div class="row h-100 align-items-center">
                            <div class="col-md-8">
                                <blockquote class="quote-text">
                                    <em>"To learn to read is to light a fire. Every syllable that is spelled out is a
                                        spark."</em>
                                    <footer class="quote-author">— Victor Hugo</footer>
                                </blockquote>
                            </div>
                            <div class="col-md-4 text-center">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e6/Victor_Hugo_by_%C3%89tienne_Carjat_1876_-_full.jpg/256px-Victor_Hugo_by_%C3%89tienne_Carjat_1876_-_full.jpg"
                                    alt="Victor Hugo" class="author-photo">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <?php foreach ($booksByGenre as $genre => $books): ?>
                <h3 class="mt-5"><?= htmlspecialchars($genre) ?></h3>
                <div class="d-flex overflow-auto gap-3 pb-3 border-bottom">
                    <?php foreach ($books as $book): ?>
                        <a href="book_details.php?book_id=<?= $book['book_id'] ?>" class="book-card-link"
                            style="text-decoration: none;">
                            <div class="card" style="min-width: 160px;">
                                <img src="../assets/images/book_images/<?= htmlspecialchars($book['book_img']) ?>"
                                    class="card-img-top" alt="<?= htmlspecialchars($book['title']) ?>" height="200">
                                <div class="card-body">
                                    <h6 class="card-title"><?= htmlspecialchars($book['title']) ?></h6>
                                    <p class="mb-1">⭐ <?= number_format($book['avg_rating'], 1) ?>/5</p>

                                    <p
                                        class="mb-1 fw-bold text-<?= $book['availability_status'] === 'Available' ? 'success' : 'danger' ?>">
                                        <?= $book['availability_status'] === 'Available' ? 'Available!!!' : 'Not Available!!!' ?>
                                    </p>

                                    <?php if ($book['availability_status'] === 'Not Available' && !empty($book['expected_return_date'])): ?>
                                        <p class="text-muted small">
                                            Expected return date: <?= htmlspecialchars($book['expected_return_date']) ?>
                                        </p>
                                    <?php endif; ?>

                                    <?php if ($book['availability_status'] === 'Available'): ?>
                                        <form class="borrow-form" data-book-id="<?= $book['book_id'] ?>" style="margin-top: 10px;">
                                            <button type="submit" class="btn btn-primary btn-sm w-100">Borrow</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script src="/TownLibrary/client/assets/js/dashboard.js"></script>

</body>

</html>
<?php
include __DIR__ . '/partials/footer.php';
?>