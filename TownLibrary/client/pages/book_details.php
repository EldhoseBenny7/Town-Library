<?php
session_start();
require_once __DIR__ . '/../../server/config/db.php';
include __DIR__ . '/partials/header.php';

// 1. Security & Input Validation
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=" . urlencode("Please log in to view book details."));
    exit;
}
$user_id = $_SESSION['user_id'];

$book_id = filter_input(INPUT_GET, 'book_id', FILTER_VALIDATE_INT);
if (!$book_id) {
    header("Location: dashboard.php?error=" . urlencode("Invalid book ID."));
    exit;
}

// 2. Main Book Query
$stmtBook = $pdo->prepare("
    SELECT
        b.book_id, b.title, b.book_img, b.book_description,
        b.publication_year, b.edition, g.genre_name,
        GROUP_CONCAT(a.author_name SEPARATOR ', ') as authors,
        COALESCE(AVG(r.rating), 0) as avg_rating,
        EXISTS(SELECT 1 FROM wishlist w WHERE w.book_id = b.book_id AND w.user_id = ?) as on_wishlist,
        CASE WHEN EXISTS (SELECT 1 FROM borrow bo WHERE bo.book_id = b.book_id AND bo.status = 'not returned')
             THEN 'Not Available' ELSE 'Available' END AS availability_status
    FROM book b
    LEFT JOIN genre g ON b.genre_id = g.genre_id
    LEFT JOIN book_author ba ON b.book_id = ba.book_id
    LEFT JOIN author a ON ba.author_id = a.author_id
    LEFT JOIN rating r ON b.book_id = r.book_id
    WHERE b.book_id = ?
    GROUP BY b.book_id, g.genre_name
");
$stmtBook->execute([$user_id, $book_id]);
$book = $stmtBook->fetch(PDO::FETCH_ASSOC);


if (!$book) {
    header("Location: dashboard.php?error=" . urlencode("Book not found."));
    exit;
}

// Check if user has an active borrow
$stmtCheckBorrow = $pdo->prepare("SELECT 1 FROM borrow WHERE user_id = ? AND status = 'not returned' LIMIT 1");
$stmtCheckBorrow->execute([$user_id]);
$userHasBorrowed = $stmtCheckBorrow->fetchColumn();

// Fetch and structure all comments for the book
$stmtComments = $pdo->prepare("
     SELECT
    c.comment_id,
    c.comment_text,
    c.user_id,
    c.parent_comment_id,
    u.email,
    
    -- Count only 'like' actions for like_count
    SUM(CASE WHEN cl.action_type = 'like' THEN 1 ELSE 0 END) AS like_count,
    
    -- Count only 'dislike' actions for dislike_count
    SUM(CASE WHEN cl.action_type = 'dislike' THEN 1 ELSE 0 END) AS dislike_count,
    
    -- Get the current user's specific vote type ('like', 'dislike', or NULL if no vote)
    (SELECT cl_user.action_type FROM comment_likes cl_user WHERE cl_user.comment_id = c.comment_id AND cl_user.user_id = ?) AS user_vote_type

FROM
    comments c
JOIN
    users u ON c.user_id = u.id
LEFT JOIN
    comment_likes cl ON c.comment_id = cl.comment_id
WHERE
    c.book_id = ?
GROUP BY
    c.comment_id, u.email -- Group by all non-aggregated columns
ORDER BY
    c.created_at DESC
");
$stmtComments->execute([$user_id, $book_id]);
$all_comments = $stmtComments->fetchAll(PDO::FETCH_ASSOC);

$comments_structured = [];
$comments_by_id = [];
foreach ($all_comments as $comment) {
    $comments_by_id[$comment['comment_id']] = $comment;
}
foreach ($comments_by_id as $comment_id => &$comment) {
    if ($comment['parent_comment_id'] === null) {
        $comments_structured[$comment_id] = &$comment;
        $comments_structured[$comment_id]['replies'] = [];
    } else if (isset($comments_by_id[$comment['parent_comment_id']])) {
        $comments_by_id[$comment['parent_comment_id']]['replies'][] = &$comment;
    }
}
unset($comment);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($book['title']) ?> - TownLibrary</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/book_details.css">
    <style>
        .hidden-comment {
            display: none;
        }
    </style>
</head>

<body>

    <div class="container my-5">
        <div class="book-details-container">
            <div class="row g-5">
                <div class="col-md-4 text-center">
                    <img src="../assets/images/book_images/<?= htmlspecialchars($book['book_img']) ?>"
                        alt="<?= htmlspecialchars($book['title']) ?>" class="book-cover-img">
                </div>
                <div class="col-md-8">
                    <div class="book-info-header d-flex justify-content-between align-items-start">
                        <h1 class="book-title mb-0"><?= htmlspecialchars($book['title']) ?></h1>
                        <form action="../../server/controllers/toggle_wishlist.php" method="POST" class="ms-3">
                            <input type="hidden" name="book_id" value="<?= $book_id ?>">
                            <button type="submit" class="wishlist-btn <?= $book['on_wishlist'] ? 'active' : '' ?>"
                                title="Add to Wishlist">
                                <i class="bi <?= $book['on_wishlist'] ? 'bi-heart-fill' : 'bi-heart' ?>"></i>
                            </button>
                        </form>
                    </div>
                    <p class="book-meta"><strong>Rating:</strong> ⭐ <?= number_format($book['avg_rating'], 1) ?> / 5.0
                    </p>
                    <p class="book-meta"><strong>By:</strong> <?= htmlspecialchars($book['authors'] ?? 'N/A') ?></p>
                    <p class="book-meta"><strong>Published:</strong> <?= htmlspecialchars($book['publication_year']) ?>
                    </p>
                    <p class="book-meta"><strong>Genre:</strong> <?= htmlspecialchars($book['genre_name']) ?></p>
                    <div class="mt-4">
                        <?php if ($book['availability_status'] === 'Available' && !$userHasBorrowed): ?>
                            <p class="mb-2 fw-bold text-success">Status: Available</p>
                            <form class="borrow-form" data-book-id="<?= $book['book_id'] ?>" method="POST">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-book-half"></i> Borrow
                                    Book</button>
                            </form>
                        <?php else: ?>
                            <p class="mb-2 fw-bold text-danger">Status: Not Available</p>
                        <?php endif; ?>
                    </div>
                    <p class="book-description mt-4"><?= nl2br(htmlspecialchars($book['book_description'])) ?></p>
                    <div class="rating-section mt-4 pt-4 border-top">
                        <h5>Rate this book</h5>
                        <form action="../../server/controllers/rate_book.php" method="POST">
                            <input type="hidden" name="book_id" value="<?= $book_id ?>">
                            <div class="rating">
                                <input type="radio" id="5-stars" name="rating" value="5" /><label
                                    for="5-stars">★</label>
                                <input type="radio" id="4-stars" name="rating" value="4" /><label
                                    for="4-stars">★</label>
                                <input type="radio" id="3-stars" name="rating" value="3" /><label
                                    for="3-stars">★</label>
                                <input type="radio" id="2-stars" name="rating" value="2" /><label
                                    for="2-stars">★</label>
                                <input type="radio" id="1-star" name="rating" value="1" /><label for="1-star">★</label>
                            </div>
                            <button type="submit" class="btn btn-warning mt-2">Rate</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="comments-section mt-5">

            <!-- Comment input field -->
            <h3>Leave a Comment</h3>
            <form id="commentForm" method="post" action="add_comment.php">
                <div class="mb-3">
                    <textarea class="form-control" name="comment_text" placeholder="Write your comment..."
                        required></textarea>
                </div>
                <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['book_id']) ?>">
                <button type="submit" class="btn btn-primary">Post Comment</button>
            </form>

            <hr>

            <h2><?= count($all_comments) ?> Comments</h2>
            <hr>

            <?php if (empty($comments_structured)): ?>
                <p>Be the first to comment!</p>
            <?php else: ?>
                <!-- Show More button -->
                <div id="commentsList">
                    <?php
                    $comment_count = 0; // Initialize a counter
                    ?>
                    <?php foreach ($comments_structured as $comment): ?>
                        <?php $comment_count++; // Increment the counter ?>

                        <div
                            class="comment-box mb-3 p-3 border rounded <?php echo ($comment_count > 5) ? 'hidden-comment' : ''; ?>">

                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-person-circle me-2" style="font-size: 1.5rem;"></i>
                                <strong><?= htmlspecialchars($comment['email']) ?></strong>
                            </div>

                            <p><?= nl2br(htmlspecialchars($comment['comment_text'])) ?></p>

                            <div class="d-flex align-items-center gap-3">
                                <button
                                    class="btn btn-sm btn-outline-success like-btn <?php echo ($comment['user_vote_type'] === 'like') ? 'active-like' : ''; ?>"
                                    data-id="<?= $comment['comment_id'] ?>">
                                    <i class="bi bi-hand-thumbs-up"></i>
                                    <span id="like-count-<?= $comment['comment_id'] ?>"><?= $comment['like_count'] ?></span>
                                </button>
                                <button
                                    class="btn btn-sm btn-outline-danger dislike-btn <?php echo ($comment['user_vote_type'] === 'dislike') ? 'active-dislike' : ''; ?>"
                                    data-id="<?= $comment['comment_id'] ?>">
                                    <i class="bi bi-hand-thumbs-down"></i>
                                    <span
                                        id="dislike-count-<?= $comment['comment_id'] ?>"><?= $comment['dislike_count'] ?></span>
                                </button>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin' || (isset($_SESSION['user_id']) && $_SESSION['user_id'] === $comment['user_id'])): ?>
                                    <button class="btn btn-sm btn-outline-secondary delete-btn"
                                        data-id="<?= $comment['comment_id'] ?>">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($comment_count===5): ?>
                    <div class="text-center mt-3">
                        <button id="showMoreBtn" class="btn btn-link">Show More</button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <?php include __DIR__ . '/partials/footer.php'; ?>
         <script src="/TownLibrary/client/assets/js/book_details.js"></script>
</body>

</html>