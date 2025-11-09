<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timeout duration (e.g., 15 minutes = 900 seconds)
$timeoutDuration = 900;

// Check if user is logged in
if (!isset($_SESSION['client'])) {
    header("Location: inscription.php");
    exit;
}

// Check for session timeout
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeoutDuration) {
    session_unset();
    session_destroy();
    header("Location: inscription.php?timeout=1");
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();
?>
