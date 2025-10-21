<!DOCTYPE html>
<html lang="en">
<?php include '../partials/common.html';?>

<body>
<div class="container-fluid">
      <div class="row">
        <?php include 'sidebar.php'; ?>
      <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mt-4">Registered Users</h2>
        <div class="table-responsive">
          <table class="table table-striped table-bordered">
            <thead class="table-dark">
              <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Created Date</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              // Example PHP: replace with real DB query
              require_once '../../../server/config/db.php';
              $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, created_at FROM users WHERE role != 'admin'");
              $stmt->execute();
              while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
                  echo "<tr>";
                  echo "<td>" . htmlspecialchars($user['first_name']) . "</td>";
                  echo "<td>" . htmlspecialchars($user['last_name']) . "</td>";
                  echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                  echo "<td>" . htmlspecialchars($user['created_at']) . "</td>";
                  echo "<td>
                          <form method='POST' action='delete_user.php' style='display:inline;'>
                            <input type='hidden' name='user_id' value='" . $user['id'] . "'>
                            <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
                          </form>
                        </td>";
                  echo "</tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </main>
      </div>
    </div>
</body>
</html>