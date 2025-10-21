<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

$userModel = new User($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;

    if ($action === 'register') {
        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $namePattern = "/^[A-Za-z\s]+$/";
        $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

        // Empty fields check
        if (!$first || !$last || !$email || !$password) {
            header("Location: ../../client/pages/register.php?error=" . urlencode("All fields are required."));
            exit;
        }

        // Name format check
        if (!preg_match($namePattern, $first) || !preg_match($namePattern, $last)) {
            header("Location: ../../client/pages/register.php?error=" . urlencode("First and last names must contain only letters."));
            exit;
        }

        // Email format check
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: ../../client/pages/register.php?error=" . urlencode("Invalid email format."));
            exit;
        }

        // Password strength check
        if (!preg_match($passwordPattern, $password)) {
            header("Location: ../../client/pages/register.php?error=" . urlencode("Password must be at least 8 characters, with uppercase, lowercase, number, and special symbol."));
            exit;
        }

        // Try to register
        if ($userModel->register($first, $last, $email, $password)) {
            header("Location: ../../client/pages/dashboard.php?msg=" . urlencode("registered"));

            $newUser = $userModel->register($first, $last, $email, $password); // Assume register() returns the new user data
            if ($newUser) {
                // --- FIX: Log the user in by setting session variables ---
                $_SESSION['user_id'] = $newUser['id'];
                $_SESSION['role'] = $newUser['role'];
                $_SESSION['first_name'] = $newUser['first_name'];
                exit;
            } else {
                header("Location: ../../client/pages/register.php?error=" . urlencode("Registration failed. Email may already exist."));
                exit;
            }

        } else {
            header("Location: ../../client/pages/register.php?error=" . urlencode("Registration failed. Email may already exist."));
            exit;
        }


    } elseif ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            header("Location: ../../client/pages/index.php?error=" . urlencode("Email and password required."));
            exit;
        }

        $user = $userModel->login($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];

            if ($user['role'] === 'admin') {
                header("Location: ../../client/pages/admin/admin_controller.php");
            } else {
                header("Location: ../../client/pages/dashboard.php");
            }
            exit;
        } else {
            header("Location: ../../client/pages/index.php?error=" . urlencode("Invalid credentials."));
            exit;
        }
    }
}
