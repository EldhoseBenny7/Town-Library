<?php
// We don't need a session for just displaying books, but it's good practice to have it
// if you plan to protect this page for admins only.
// session_start(); 

require_once '../../../server/config/db.php'; // Adjust this path to your database connection file

// Fetch all books with their genre.
// The GROUP BY and MIN(b.book_id) is used to prevent duplicate titles if a book somehow had multiple genres.
$stmt = $pdo->query("
    SELECT 
        b.book_id,
        b.title,
        b.publication_year,
        b.book_img,
        g.genre_name
    FROM book b
    LEFT JOIN genre g ON b.genre_id = g.genre_id
    ORDER BY b.title ASC
");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Management</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            border: none;
            color: white;
            font-size: 16px;
            transition: opacity 0.2s;
        }
        .action-btn:hover {
            opacity: 0.8;
            color: white;
        }
        .action-btn-edit {
            background-color: #ffc107; /* Bootstrap's Warning Yellow */
        }
        .action-btn-delete {
            background-color: #dc3545; /* Bootstrap's Danger Red */
        }
        .action-cell {
            display: flex;
            gap: 8px; /* Space between buttons */
        }
        tbody td {
            vertical-align: middle; /* Aligns content vertically in the middle */
        }
    </style>
</head>
<body>

<?php // include 'sidebar.php'; // Optional: include your sidebar if needed ?>

<div class="container-fluid">
    <div class="row">
      <?php include 'sidebar.php'; ?>
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h2>Book Management</h2>
                <div class="btn-toolbar mb-2 mb-md-0"> 
                    <a href="/TownLibrary/client/pages/admin/book/add_book.php" class="btn btn-success">Add Book</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Genre</th>
                            <th>Published Year</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="bookTableBody">
                        <?php foreach ($books as $book): ?>
                        <tr>
                            <td><img src="/TownLibrary/client/assets/images/book_images/<?= htmlspecialchars($book['book_img']) ?>" alt="Cover" width="60"></td>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= htmlspecialchars($book['genre_name']) ?></td>
                            <td><?= htmlspecialchars($book['publication_year']) ?></td>
                            <td class="action-cell">
                                <a href="/TownLibrary/client/pages/admin/book/edit_book.php?id=<?= $book['book_id'] ?>" class="action-btn action-btn-edit" title="Edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </a>
                                <form method="POST" action="/TownLibrary/client/pages/admin/book/delete_book.php" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                    <input type="hidden" name="book_id" value="<?= $book['book_id'] ?>">
                                    <button type="submit" class="action-btn action-btn-delete" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<script src="/TownLibrary/client/assets/js/book_mangement.js"></script>

</body>
</html>