<?php
// session_start() must be called on your main page (e.g., dashboard.php) BEFORE including this file.
require_once __DIR__ . '/../../../server/config/db.php';
$firstName = $_SESSION['first_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - TownLibrary</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/TownLibrary/client/assets/css/dashboard.css">
</head>
<body>
    
    <header class="header-section">
        <div class="container">
            <h1 class="brand-title">TownLibrary</h1>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <div class="search-container me-auto">
    <form action="search_results.php" method="GET">
        <input type="text" class="search-input" name="query" placeholder="Search books..." required>
        
        <button class="search-btn" type="submit" aria-label="Search">
            <i class="bi bi-search"></i>
        </button>
        
        <div id="search-results"></div>
    </form>
</div>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php"><i class="bi bi-house-fill"></i><span> Home</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="/TownLibrary/client/pages/borrowing_history.php"><i class="bi bi-journal-bookmark"></i><span> Borrowing History</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="wishlist.php"><i class="bi bi-heart"></i><span> Wishlist</span></a></li>
                    <li class="nav-item"><a class="nav-link" href="/TownLibrary/client/pages/about.php"><i class="bi bi-info-circle"></i><span> About</span></a></li>

                <li class="nav-item"><a class="nav-link" href="/TownLibrary/client/pages/contact.php"><i class="bi bi-envelope"></i><span> Contact</span></a></li>
                    <li class="nav-item dropdown">
                        <button class="profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                            <span><?php echo htmlspecialchars($firstName); ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                    <i class="bi bi-pencil-square"></i> Edit Profile
                                </button>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
