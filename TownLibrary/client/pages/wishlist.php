<?php
session_start();
require_once __DIR__ . '/../../server/config/db.php';

// 1. Security Check: Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=" . urlencode("Please log in to view your wishlist."));
    exit;
}
$user_id = $_SESSION['user_id'];

// 2. Fetch all wishlist items for the current user
$stmt = $pdo->prepare("
    SELECT
        b.book_id,
        b.title,
        b.book_img,
        CASE
            WHEN EXISTS (
                SELECT 1 FROM borrow bo
                WHERE bo.book_id = b.book_id AND bo.status = 'not returned'
            ) THEN 'Not Available'
            ELSE 'Available'
        END AS availability_status
    FROM wishlist w
    JOIN book b ON w.book_id = b.book_id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
");
$stmt->execute([$user_id]);
$wishlist_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include the header partial
include __DIR__ . '/partials/header.php';
?>

<main class="main-content">
    <div class="container">
        <h2 class="mb-4">My Wishlist</h2>

        <?php if (empty($wishlist_items)): ?>
            <div class="alert alert-info" role="alert">
                Your wishlist is empty. <a href="dashboard.php" class="alert-link">Browse books</a> to add some!
            </div>
        <?php else: ?>
            <div class="list-group">
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="book_details.php?book_id=<?= $item['book_id'] ?>"
                            class="wishlist-item-link d-flex align-items-center text-decoration-none text-dark">
                            <img src="../assets/images/book_images/<?= htmlspecialchars($item['book_img']) ?>"
                                alt="<?= htmlspecialchars($item['title']) ?>" class="wishlist-item-img me-3" style="
    width: 100px;  
    height: 150px;
    object-fit: cover;
    border-radius: 4px;
">
                            <div>
                                <h5 class="mb-1"><?= htmlspecialchars($item['title']) ?></h5>
                                <?php
                                $status_class = $item['availability_status'] === 'Available' ? 'text-success' : 'text-danger';
                                ?>
                                <p class="mb-0 fw-bold <?= $status_class ?>">
                                    <?= htmlspecialchars($item['availability_status']) ?></p>
                            </div>
                        </a>

                        <form action="../../server/controllers/toggle_wishlist.php" method="POST">
                            <input type="hidden" name="book_id" value="<?= $item['book_id'] ?>">
                            <button type="submit" class="btn btn-link text-danger fs-4 p-0" title="Remove from Wishlist">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
include __DIR__ . '/partials/footer.php';
?>