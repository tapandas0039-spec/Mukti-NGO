<?php
// logout.php
require_once 'includes/config.php';        // this already starts session + loads config
require_once 'includes/functions.php';     // NEW: this line was missing → contains logActivity()

if (isset($_SESSION['user_id'])) {
    logActivity("User logged out manually");
}

// Destroy CSRF token too
unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);

session_destroy();
header("Location: index.php");
exit;

?>