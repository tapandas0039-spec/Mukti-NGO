<?php
// includes/functions.php
//require_once BASE_PATH . 'includes/activity_log.php';  // FIXED: Use BASE_PATH

function clean($data) {
    global $conn;  // FIXED: Ensure global
    if (is_array($data)) {
        return array_map('clean', $data);
    }
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8')));
}

function logActivity($activity) {
    global $conn;
    $user_id = $_SESSION['user_id'] ?? null;  // FIXED: Handle unset session
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $sql = "INSERT INTO activity_logs (user_id, activity, ip_address) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {  // FIXED: Check prepare success
        mysqli_stmt_bind_param($stmt, "iss", $user_id, $activity, $ip);
        mysqli_stmt_execute($stmt);
    }
}

function isBlocked($username, $ip) {
    global $conn;
    $sql = "SELECT attempts, last_attempt FROM login_attempts WHERE (username=? OR ip_address=?) ORDER BY last_attempt DESC LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $username, $ip);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            if ($row['attempts'] >= 3 && (strtotime($row['last_attempt']) + 1800) > time()) {  // 30 mins
                return true;
            }
        }
    }
    return false;
}

function recordAttempt($username, $ip) {
    global $conn;
    $sql = "INSERT INTO login_attempts (username, ip_address, attempts, last_attempt) VALUES (?, ?, 1, NOW()) 
            ON DUPLICATE KEY UPDATE attempts = attempts + 1, last_attempt = NOW()";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $username, $ip);
        mysqli_stmt_execute($stmt);
    }
}

// === CSRF PROTECTION – SUPER SIMPLE & STRONG ===
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    // Auto regenerate every 30 minutes
    if (time() - $_SESSION['csrf_token_time'] > 1800) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || !isset($_SESSION['csrf_token_time'])) {
        return false;
    }
    if (time() - $_SESSION['csrf_token_time'] > 3600) { // 1 hour expiry
        unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}
// ================================================

function canSendOTP($username, $ip) {
    global $conn;
    
    // Rule: Max 5 OTP requests per user/IP in 10 minutes
    $sql = "SELECT request_count, last_request FROM otp_requests 
            WHERE username = ? AND ip_address = ? FOR UPDATE";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $ip);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $minutes = (time() - strtotime($row['last_request'])) / 60;
        if ($minutes < 10) {
            if ($row['request_count'] >= 5) {
                return ['allowed' => false, 'message' => 'Too many OTP requests. Try again after 10 minutes.'];
            }
            // Increment count
            $new_count = $row['request_count'] + 1;
            $update = "UPDATE otp_requests SET request_count = ?, last_request = NOW() 
                       WHERE username = ? AND ip_address = ?";
            $stmt2 = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($stmt2, "iss", $new_count, $username, $ip);
            mysqli_stmt_execute($stmt2);
        } else {
            // Reset after 10 mins
            $update = "UPDATE otp_requests SET request_count = 1, first_request = NOW(), last_request = NOW() 
                       WHERE username = ? AND ip_address = ?";
            $stmt2 = mysqli_prepare($conn, $update);
            mysqli_stmt_bind_param($stmt2, "ss", $username, $ip);
            mysqli_stmt_execute($stmt2);
        }
    } else {
        // First request
        $insert = "INSERT INTO otp_requests (username, ip_address) VALUES (?, ?)";
        $stmt2 = mysqli_prepare($conn, $insert);
        mysqli_stmt_bind_param($stmt2, "ss", $username, $ip);
        mysqli_stmt_execute($stmt2);
    }
    return ['allowed' => true];
}
?>