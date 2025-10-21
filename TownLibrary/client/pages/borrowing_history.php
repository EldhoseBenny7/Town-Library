<?php
session_start();
require_once("../../server/config/db.php");
include __DIR__ . '/partials/header.php';

// Handle AJAX requests before output
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = $data['action'] ?? null;
    $borrow_id = $data['borrow_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;

    if ($action === 'cancel' && $borrow_id && $user_id) {
        $stmt = $pdo->prepare("
            UPDATE borrow 
            SET request_status = 'cancelled', status = 'returned', cancelled_at = NOW()
            WHERE borrow_id = :borrow_id AND user_id = :user_id
        ");
        $stmt->execute(['borrow_id' => $borrow_id, 'user_id' => $user_id]);
        echo json_encode(['success' => true, 'cancelled_at' => date('Y-m-d H:i:s')]);
        exit;
    }

    if ($action === 'expire' && $borrow_id && $user_id) {
        $stmt = $pdo->prepare("
            UPDATE borrow 
            SET request_status = 'expired', status = 'returned', returned_at = NOW()
            WHERE borrow_id = :borrow_id AND user_id = :user_id
        ");
        $stmt->execute(['borrow_id' => $borrow_id, 'user_id' => $user_id]);
        echo json_encode(['success' => true]);
        exit;
    }

    if ($action === 'mark_returned' && $borrow_id && $user_id) {
        $stmt = $pdo->prepare("
            UPDATE borrow 
            SET status = 'returned', returned_at = NOW()
            WHERE borrow_id = :borrow_id AND user_id = :user_id
        ");
        $stmt->execute(['borrow_id' => $borrow_id, 'user_id' => $user_id]);
        echo json_encode(['success' => true]);
        exit;
    }

    echo json_encode(['success' => false, 'error' => 'Invalid request']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch requests
$stmt = $pdo->prepare("
    SELECT 
        B.borrow_id, 
        BK.title, 
        B.status, 
        B.request_status,
        B.borrow_date, 
        B.accepted_at, 
        B.borrowed_at, 
        B.returned_at,
        B.cancelled_at 
    FROM borrow B
    JOIN book BK ON B.book_id = BK.book_id
    WHERE B.user_id = :user_id
    ORDER BY B.borrow_id DESC 
");
$stmt->execute(['user_id' => $user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-4">
    <h2 class="mb-4">Your Borrow Requests/History</h2>
     <div id="requests" class="row g-3">
        <?php if (!empty($requests)): ?>
            <?php foreach ($requests as $r): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm req"
                         id="req-<?= $r['borrow_id'] ?>"
                         data-id="<?= $r['borrow_id'] ?>"
                         data-request-status="<?= $r['request_status'] ?>"
                         data-status="<?= $r['status'] ?>"
                         data-borrow-date="<?= $r['borrow_date'] ?>"
                         data-accepted-at="<?= $r['accepted_at'] ?>"
                         data-borrowed-at="<?= $r['borrowed_at'] ?>"
                         data-returned-at="<?= $r['returned_at'] ?>">

                        <div class="card-body">
                            <h5 class="card-title">
                                <?= htmlspecialchars($r['title']) ?>
                            </h5>

                            <div class="dates small text-muted">
                                <?php if (!empty($r['borrow_date'])): ?>
                                    Requested: <?= htmlspecialchars($r['borrow_date']) ?><br>
                                <?php endif; ?>

                                <?php if (!empty($r['borrowed_at'])): ?>
                                    Borrowed: <?= htmlspecialchars($r['borrowed_at']) ?><br>
                                <?php endif; ?>

                                <?php if (!empty($r['cancelled_at'])): ?>
                                    <p style="color:red; margin:0;">You cancelled this request</p>
                                    Cancelled: <?= htmlspecialchars($r['cancelled_at']) ?><br>
                                <?php endif; ?>

                                <?php if (!empty($r['returned_at'])): ?>
                                    Returned: <?= htmlspecialchars($r['returned_at']) ?><br>
                                <?php endif; ?>
                            </div>

                            <div class="message my-2"></div>
                            <div class="timer fw-bold"></div>
                            <div class="actions my-2"></div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; font-size:18px; color:#555; padding: 20px;">
                No borrowing history found.
            </p>
        <?php endif; ?>
    </div>
   
</div>

<script src="/TownLibrary/client/assets/js/borrowing_history.js"></script>

<?php
include __DIR__ . '/partials/footer.php';
?>