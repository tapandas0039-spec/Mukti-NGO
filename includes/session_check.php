<?php
// includes/session_check.php
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    logActivity("Unauthorized access attempt to " . basename($_SERVER['PHP_SELF']));
    header("Location: " . BASE_URL . "index.php");
    exit();
}
// Auto logout after 30 minutes inactivity
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    logActivity("Auto logout due to inactivity");
    session_destroy();
    header("Location: " . BASE_URL . "index.php?timeout=1");
    exit;
}
$_SESSION['last_activity'] = time();
// Role check example (expand later)
$allowed_roles = ['super_admin', 'project_coordinator', 'field_supervisor', 'session_facilitator'];
if (!in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: " . BASE_URL . "unauthorized.php");
    exit();
}
?>