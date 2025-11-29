<?php
// ajax/verify_otp.php  ← REAL & SECURE
require_once dirname(__DIR__, 1) . '/includes/config.php';
require_once dirname(__DIR__, 1) . '/includes/functions.php';


header('Content-Type: application/json');

// CSRF CHECK
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Security error. Please try again.']);
    exit;
}

if (!empty($_POST['username']) && !empty($_POST['otp'])) {
    $username = clean($_POST['username']);
    $otp = clean($_POST['otp']);
    $ip = $_SERVER['REMOTE_ADDR'];

    // FIXED: Reset attempts on valid attempt
    $reset_sql = "DELETE FROM login_attempts WHERE username = ? OR ip_address = ?";
    $reset_stmt = mysqli_prepare($conn, $reset_sql);
    if ($reset_stmt) {
        mysqli_stmt_bind_param($reset_stmt, "ss", $username, $ip);
        mysqli_stmt_execute($reset_stmt);
    }

    $now = date("Y-m-d H:i:s");
    $sql = "SELECT u.id, u.name, u.email, u.role, u.zone_id 
            FROM users u JOIN otp_logs o ON u.username = o.username 
            WHERE o.username = ? AND o.otp_code = ? AND o.expires_at > ? AND o.used = 0 
            ORDER BY o.id DESC LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sss", $username, $otp, $now);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Mark used
            $mark_sql = "UPDATE otp_logs SET used = 1 WHERE username = ? AND otp_code = ?";
            $mark_stmt = mysqli_prepare($conn, $mark_sql);
            if ($mark_stmt) {
                mysqli_stmt_bind_param($mark_stmt, "ss", $username, $otp);
                mysqli_stmt_execute($mark_stmt);
            }

            // FIXED: Full session setup
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $row['role'];
            $_SESSION['zone_id'] = $row['zone_id'];
            $_SESSION['logged_in'] = true;

            // Set session (first active)
            $sess_result = mysqli_query($conn, "SELECT id, session_name FROM academic_sessions WHERE is_active = 1 LIMIT 1");
            if ($sess_row = mysqli_fetch_assoc($sess_result)) {
                $_SESSION['session_id'] = $sess_row['id'];
                $_SESSION['session_name'] = $sess_row['session_name'];
            }

            logActivity("Login successful for $username via OTP");
            echo json_encode(['status' => 'success']);
        } else {
            recordAttempt($username, $ip);
            echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Verification error.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Missing data.']);
}
?>