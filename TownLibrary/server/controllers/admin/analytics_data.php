<?php
// /server/controllers/admin/analytics_data.php
header('Content-Type: application/json');
session_start();
require_once __DIR__ . '/../../config/db.php';

// Security: Ensure only admins can access this data
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$analytics = [];

// --- 1. Key Performance Indicators (KPIs) ---
$analytics['kpis'] = $pdo->query("
    SELECT
        (SELECT COUNT(*) FROM book) AS total_books,
        (SELECT COUNT(*) FROM users) AS total_users,
        (SELECT COUNT(*) FROM borrow) AS total_borrows,
        (SELECT COUNT(*) FROM borrow WHERE status = 'not returned') AS currently_borrowed
")->fetch(PDO::FETCH_ASSOC);

// --- 2. Book Performance Lists (Top 5) ---
$analytics['most_borrowed'] = $pdo->query("
    SELECT b.title, COUNT(bo.book_id) AS borrow_count FROM borrow bo
    JOIN book b ON bo.book_id = b.book_id GROUP BY b.book_id
    ORDER BY borrow_count DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$analytics['highest_rated'] = $pdo->query("
    SELECT b.title, AVG(r.rating) AS avg_rating FROM rating r
    JOIN book b ON r.book_id = b.book_id GROUP BY b.book_id
    ORDER BY avg_rating DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$analytics['most_wishlisted'] = $pdo->query("
    SELECT b.title, COUNT(w.book_id) AS wishlist_count FROM wishlist w
    JOIN book b ON w.book_id = b.book_id GROUP BY b.book_id
    ORDER BY wishlist_count DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// --- 3. User Activity Lists ---
$analytics['most_active_members'] = $pdo->query("
    SELECT u.user_name, COUNT(bo.borrow_id) AS borrow_count FROM borrow bo
    JOIN users u ON bo.user_id = u.id GROUP BY u.id
    ORDER BY borrow_count DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

$analytics['overdue_books'] = $pdo->query("
    SELECT b.title, u.user_name, bo.due_date FROM borrow bo
    JOIN book b ON bo.book_id = b.book_id
    JOIN users u ON bo.user_id = u.id
    WHERE bo.status = 'not returned' AND bo.due_date < CURDATE()
    ORDER BY bo.due_date ASC
")->fetchAll(PDO::FETCH_ASSOC);

// --- 4. Data for Charts ---
// Borrowing trends for the last 12 months
$borrows_per_month = $pdo->query("
    SELECT DATE_FORMAT(borrow_date, '%Y-%m') AS month, COUNT(*) as count
    FROM borrow WHERE borrow_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY month ORDER BY month ASC
")->fetchAll(PDO::FETCH_ASSOC);
$analytics['borrow_trends'] = [
    'labels' => array_column($borrows_per_month, 'month'),
    'data' => array_column($borrows_per_month, 'count')
];

// Most popular genres
$top_genres = $pdo->query("
    SELECT g.genre_name, COUNT(bo.borrow_id) AS count FROM borrow bo
    JOIN book b ON bo.book_id = b.book_id
    JOIN genre g ON b.genre_id = g.genre_id
    GROUP BY g.genre_id ORDER BY count DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
$analytics['top_genres'] = [
    'labels' => array_column($top_genres, 'genre_name'),
    'data' => array_column($top_genres, 'count')
];

// Output the final JSON object
echo json_encode($analytics);
?>