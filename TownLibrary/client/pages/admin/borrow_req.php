<?php
session_start();
require_once(__DIR__ . '/../../../server/config/db.php');
date_default_timezone_set('Asia/Kolkata'); // or your actual timezone

// Auto-decline expired pending or accepted requests
$now = date('Y-m-d H:i:s');
$pdo->exec("UPDATE borrow SET request_status = 'declined', status = 'returned' WHERE request_status = 'pending' AND TIMESTAMPDIFF(SECOND, borrow_date, '$now') > 86400");
$pdo->exec("UPDATE borrow SET request_status = 'declined', status = 'returned' WHERE request_status = 'accepted' AND borrowed_at IS NULL AND TIMESTAMPDIFF(SECOND, accepted_at, '$now') > 86400");

// Fetch borrow requests with status 'pending' or 'accepted'
$stmt = $pdo->prepare("
    SELECT B.borrow_id, BK.title AS book_title, U.first_name, U.last_name, U.email,
           B.status, B.request_status, B.accepted_at, B.borrowed_at, B.returned_at, B.borrow_date
    FROM borrow B
    JOIN book BK ON B.book_id = BK.book_id
    JOIN users U ON B.user_id = U.id
    WHERE B.request_status IN ('pending', 'accepted')
    ORDER BY B.borrow_id DESC
");
$stmt->execute();
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $borrow_id = $_POST['borrow_id'] ?? null;

    if ($action === 'accept') {
        $stmt = $pdo->prepare("UPDATE borrow SET request_status = 'accepted', accepted_at = NOW() WHERE borrow_id = ?");
        $stmt->execute([$borrow_id]);
    } elseif ($action === 'decline') {
        $stmt = $pdo->prepare("UPDATE borrow SET request_status = 'declined', status = 'returned' WHERE borrow_id = ?");
        $stmt->execute([$borrow_id]);
    } elseif ($action === 'borrowed') {
        $stmt = $pdo->prepare("UPDATE borrow SET borrowed_at = NOW(), status = 'not returned' WHERE borrow_id = ?");
        $stmt->execute([$borrow_id]);
    } elseif ($action === 'returned') {
        $stmt = $pdo->prepare("UPDATE borrow SET returned_at = NOW(), status = 'returned' WHERE borrow_id = ?");
        $stmt->execute([$borrow_id]);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}
?>

<?php include '../partials/common.html'; ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<div class="container-fluid">
  <div class="row">
    <?php include 'sidebar.php'; ?>
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h2>Borrow Requests</h2>
      </div>

      <?php if (empty($requests)): ?>
        <p>No matching borrow requests found.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead class="table-dark">
              <tr>
                <th>Book Title</th>
                <th>User First Name</th>
                <th>User Last Name</th>
                <th>User Email</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($requests as $request): ?>
                <tr>
                  <td><?= htmlspecialchars($request['book_title']) ?></td>
                  <td><?= htmlspecialchars($request['first_name']) ?></td>
                  <td><?= htmlspecialchars($request['last_name']) ?></td>
                  <td><?= htmlspecialchars($request['email']) ?></td>
                  <td><?= htmlspecialchars($request['status']) ?></td>
                  <td>
                    <?php
                      $now = time();
                      $borrowId = $request['borrow_id'];

                      if ($request['request_status'] === 'pending') {
                          $borrowDate = strtotime($request['borrow_date']);
                          $remaining = 86400 - ($now - $borrowDate);
                          if ($remaining > 0) {
                    ?>
                      <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="borrow_id" value="<?= $borrowId ?>">
                        <button type="submit" name="action" value="accept" class="btn btn-success btn-sm">Accept</button>
                        <button type="submit" name="action" value="decline" class="btn btn-danger btn-sm">Decline</button>
                      </form>
                      <small class="text-muted countdown" data-deadline="<?= $borrowDate + 86400 ?>">Time left: <span class="time"><?= gmdate("H:i:s", $remaining) ?></span></small>
                    <?php } }

                      elseif ($request['request_status'] === 'accepted' && empty($request['borrowed_at'])) {
                          $acceptedTime = strtotime($request['accepted_at']);
                          $remaining = 86400 - ($now - $acceptedTime);
                          if ($remaining > 0) {
                    ?>
                      <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="borrow_id" value="<?= $borrowId ?>">
                        <button type="submit" name="action" value="borrowed" class="btn btn-primary btn-sm">Borrowed</button>
                      </form>
                      <small class="text-muted countdown" data-deadline="<?= $acceptedTime + 86400 ?>">Borrow time left: <span class="time"><?= gmdate("H:i:s", $remaining) ?></span></small>
                    <?php } }

                      elseif (!empty($request['borrowed_at']) && $request['status'] === 'not returned') {
                          $borrowedAt = strtotime($request['borrowed_at']);
                          $remaining = 2592000 - ($now - $borrowedAt);
                    ?>
                      <form method="POST" class="d-flex gap-1">
                        <input type="hidden" name="borrow_id" value="<?= $borrowId ?>">
                        <button type="submit" name="action" value="returned" class="btn btn-warning btn-sm">Returned</button>
                      </form>
                      <small class="text-muted countdown" data-deadline="<?= $borrowedAt + 2592000 ?>">Return time left: <span class="time"><?= gmdate("d\d H:i:s", $remaining) ?></span></small>
                    <?php } ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<?php
require_once '../../../server/config/db.php';
date_default_timezone_set('Asia/Kolkata');
$now = date('Y-m-d H:i:s');

$pdo->exec("UPDATE borrow 
            SET status = 'returned' 
            WHERE request_status = 'pending' 
              AND status = 'not returned' 
              AND TIMESTAMPDIFF(SECOND, borrow_date, '$now') > 86400");

$pdo->exec("UPDATE borrow 
            SET status = 'returned' 
            WHERE request_status = 'accepted' 
              AND borrowed_at IS NULL 
              AND status = 'not returned' 
              AND TIMESTAMPDIFF(SECOND, accepted_at, '$now') > 86400");
?>
<script src="/TownLibrary/client/assets/js/borrow_req.js"></script>
