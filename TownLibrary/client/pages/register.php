<!DOCTYPE html>
<html lang="en">
<?php include 'partials/common.html'; ?>
<head>
  <link rel="stylesheet" href="../assets/css/register.css">
  <title>Register</title>
</head>
<body class="bg-image">
  <div id="form-error" class="alert alert-danger text-center" style="display:none;"></div>


  <div class="container content-wrapper d-flex justify-content-center align-items-center min-vh-100">
    <div class="register-card col-md-6 col-lg-5 p-4">
      <h2 class="text-yellow text-center mb-4">Register</h2>

      <form method="POST" action="../../server/controllers/authController.php">
        <input type="hidden" name="action" value="register">

        <div class="mb-3">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control" placeholder="Enter your first name..." required />
        </div>

        <div class="mb-3">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control" placeholder="Enter your last name..." required />
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter your email..." required />
          <div id="email-error" class="mt-1" style="display: none;"></div>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password..." required />
          <div id="password-error" class="mt-1" style="display: none;"></div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-3">Register</button>
      </form>

      <div class="text-center mt-3">
        <a href="index.php" class="text-blue"><-Back to login</a>
      </div>
    </div>
  </div>

  <script src="../assets/js/register.js"></script>
</body>
</html>
