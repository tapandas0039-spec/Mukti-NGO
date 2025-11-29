<?php
// ajax/send_otp.php  ← REAL & SECURE
require_once dirname(__DIR__, 1) . '/includes/config.php';
require_once dirname(__DIR__, 1) . '/includes/functions.php';
require_once dirname(__DIR__, 1) . '/includes/mailer.php';

header('Content-Type: application/json');  // FIXED: Always JSON
// CSRF CHECK
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token. Refresh page.']);
    exit;
}

    if (!isset($_POST['username']) || trim($_POST['username']) === '') {
        echo json_encode(['status' => 'error', 'message' => 'Username required']);
        exit;
    }

    $username = clean($_POST['username']);
    $ip = $_SERVER['REMOTE_ADDR'];

    // Brute force check
    if (isBlocked($username, $ip)) {
        echo json_encode(['status' => 'error', 'message' => 'Too many attempts. Try after 30 mins.']);
        exit;
    }

    // Invalidate old unused OTPs (especially for Resend)
    $del = "DELETE FROM otp_logs WHERE username = ? AND used = 0";
    $stmt_del = mysqli_prepare($conn, $del);
    mysqli_stmt_bind_param($stmt_del, "s", $username);
    mysqli_stmt_execute($stmt_del);


    $sql = "SELECT id, name, email FROM users WHERE username = ? AND status = 'active'";
    $stmt = mysqli_prepare($conn, $sql);
    
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);  // FIXED: Always 6 digits
            $expires = date("Y-m-d H:i:s", time() + 300);

            $insert = "INSERT INTO otp_logs (username, otp_code, expires_at) VALUES (?, ?, ?)";
            $stmt2 = mysqli_prepare($conn, $insert);
            if ($stmt2) {
                mysqli_stmt_bind_param($stmt2, "sss", $username, $otp, $expires);  // FIXED: sss not sis
                mysqli_stmt_execute($stmt2);
            }

            $resend_note = isset($_POST['resend']) ? " (Resend)" : "";
            logActivity("OTP sent to $username" . $resend_note);

            if (sendOTP($row['email'], $otp)) {
                logActivity("OTP sent to $username");
                echo json_encode(['status' => 'success', 'message' => 'New OTP sent to your email!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to send OTP. Try again.']);
            }
        } else {
            recordAttempt($username, $ip);
            echo json_encode(['status' => 'error', 'message' => 'Invalid username.']);
        }
 
?>