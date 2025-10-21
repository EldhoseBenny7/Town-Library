<?php
// client/pages/index.php

session_start(); // Must be the very first line

// --- FIX: Check if user is already logged in ---
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/admin_controller.php"); // Or wherever your admin dashboard is
    } else {
        header("Location: dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'partials/common.html';?>
<head>
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>
    <div class="bg-image">
         <div class="container content-wrapper">
            <div class="position-absolute top-0 start-0 pt-4 ps-4">
                <h3 class="brand-title">
                    <span class="text-yellow">Town</span><span class="text-library-blue">Library</span>
                </h3>
            </div>
            
            <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
                <div class="row w-100 justify-content-center">
                    <div class="col-12 col-sm-8 col-md-6 col-lg-4 col-xl-4">
                        <div class="card login-card rounded-3">
                            <div class="card-body p-4">
                                <h2 class="text-yellow text-center mb-4">Login</h2>
                                
                                <form method="POST" action="../../server/controllers/authController.php">
                                    <input type="hidden" name="action" value="login">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" required placeholder="Enter your email..."/>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" required placeholder="Enter your password..."/>
                                    </div>
                                    
                                    <div class="d-grid mb-3">
                                        <button type="submit" class="btn btn-primary">Login</button>
                                    </div>
                                </form>
                                
                                <div class="text-center">
                                    <p>Don't have an account? </p>
                                    <a href="register.php" class="text-blue">Register here -></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
