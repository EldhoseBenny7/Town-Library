<?php
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

$query = trim($_GET['query'] ?? '');

if (strlen($query) < 2) {
    echo json_encode([]); // Return empty array if query is too short
    exit;
}

$searchTerm = '%' . $query . '%';

// This query searches book titles, author names, and genre names
$stmt = $pdo->prepare("
    SELECT DISTINCT
        b.book_id,
        b.title,
        a.author_name
    FROM book b
    LEFT JOIN author a ON b.author_id = a.author_id
    LEFT JOIN genre g ON b.genre_id = g.genre_id
    WHERE
        b.title LIKE ? OR
        a.author_name LIKE ? OR
        g.genre_name LIKE ?
    LIMIT 10
");

$stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);