<!-- client/pages/admin/book/add_book.php -->
<!DOCTYPE html>
<html lang="en">
<?php include '../../partials/common.html'; ?>
<head>
  <meta charset="UTF-8" />
  <title>Add Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5 mb-5">
  <h2 class="mb-4 text-center">Add Book</h2>

  <form method="POST" action="/TownLibrary/server/controllers/admin/add_book_process.php" enctype="multipart/form-data" id="bookForm" novalidate>

    <!-- Book Info -->
    <div class="mb-3">
      <label class="form-label">Book Title</label>
      <input type="text" class="form-control" name="title" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Publication Year</label>
      <input type="number" class="form-control" name="publication_year" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Edition</label>
      <input type="text" class="form-control" name="edition" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea class="form-control" name="description" rows="3" required></textarea>
    </div>

    <!-- Book Types -->
<?php
include '../../../../server/config/db.php';
$types = $pdo->query("SELECT * FROM book_type")->fetchAll();
?>
<div class="mb-3">
  <label class="form-label">Book Types</label><br>
  <?php foreach ($types as $type): ?>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="book_types[]" value="<?= $type['book_type_id'] ?>" id="type_<?= $type['book_type_id'] ?>">
      <label class="form-check-label" for="type_<?= $type['book_type_id'] ?>"><?= htmlspecialchars($type['type_name']) ?></label>
    </div>
  <?php endforeach; ?>

  <!-- Other option for book type -->
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="checkbox" name="book_types[]" value="other" id="book_type_other">
    <label class="form-check-label" for="book_type_other">Other</label>
  </div>
  <div id="bookTypeOtherInput" class="mt-2 d-none">
    <input type="text" name="book_type_other_text" class="form-control" placeholder="Enter new book type">
  </div>
    </div>


    <!-- Author Count -->
    <div class="mb-3">
      <label class="form-label">Number of Authors</label>
      <select class="form-select" id="authorCount" required>
        <option value="">Select</option>
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <!-- Author Names -->
    <div class="mb-3" id="authorFields"></div>

    <!-- Genres -->
   <?php
$genres = $pdo->query("SELECT * FROM genre")->fetchAll();
?>
<div class="mb-3">
  <label class="form-label">Genres</label><br>
  <?php foreach ($genres as $genre): ?>
    <div class="form-check form-check-inline">
      <input class="form-check-input" type="checkbox" name="genres[]" value="<?= $genre['genre_id'] ?>" id="genre_<?= $genre['genre_id'] ?>">
      <label class="form-check-label" for="genre_<?= $genre['genre_id'] ?>"><?= htmlspecialchars($genre['genre_name']) ?></label>
    </div>
  <?php endforeach; ?>

  <!-- Other option for genre -->
  <div class="form-check form-check-inline">
    <input class="form-check-input" type="checkbox" name="genres[]" value="other" id="genre_other">
    <label class="form-check-label" for="genre_other">Other</label>
  </div>
  <div id="genreOtherInput" class="mt-2 d-none">
    <input type="text" name="genre_other_text" class="form-control" placeholder="Enter new genre">
  </div>
</div>

    <!-- Cover -->
    <div class="mb-3">
      <label class="form-label">Book Cover Image</label>
      <input type="file" name="book_img" accept="image/*" class="form-control" required>
    </div>
     <button type="reset" class="btn btn-secondary">Clear</button>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>


<script src="../../../assets/js/book_validation.js"></script>
</body>
</html>