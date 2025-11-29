<?php
require_once dirname(__DIR__, 1) . '/includes/config.php';
require_once dirname(__DIR__, 1) . '/includes/functions.php';
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = "SELECT session_name FROM academic_sessions WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['session_id'] = $id;
        $_SESSION['session_name'] = $row['session_name'];
        logActivity("Changed session to {$row['session_name']}");
    }
}
header("Location: ../dashboard.php");
?>