<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Destroy the session
$_SESSION = [];
session_unset();
session_destroy();
//destroy the PHPSESSID cookie for backend test
setcookie('PHPSESSID', '', time() - 3600, '/');
// Redirect to login page
header("Location: index.php?page=home");
exit();
?>