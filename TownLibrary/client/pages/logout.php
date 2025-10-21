<?php
session_start(); // Must be first to access the session

// --- CORRECT: Unset all session variables ---
$_SESSION = [];

// Destroy the session completely
session_destroy();

// Redirect to a public page, like the login page
header("Location: /TownLibrary/client/pages/index.php?status=loggedout");
exit;
?>