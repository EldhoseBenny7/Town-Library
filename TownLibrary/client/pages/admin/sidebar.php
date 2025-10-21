<nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
  <div class="d-flex flex-column vh-100">
    <div class="position-sticky pt-3">
      <h4 class="p-3">Admin Panel</h4>
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='admin_controller.php') echo 'active'; ?>" href="admin_controller.php">
            User Management
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='book_management.php') echo 'active'; ?>" href="book_management.php">
            Book Management
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if(basename($_SERVER['PHP_SELF'])=='borrow_req.php') echo 'active'; ?>" href="borrow_req.php">
            Borrow Requests
          </a>
        </li>
      </ul>
    </div>

    <!-- Spacer to push logout down -->
    <div class="mt-auto p-3">
      <a href="../logout.php" class="btn btn-secondary w-100">Logout</a>
    </div>
  </div>
</nav>
