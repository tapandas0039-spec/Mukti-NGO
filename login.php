<?php
// login.php – Clean, secure login with timeout handling
require_once 'includes/config.php';

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: dashboard.php");
    exit;
}

$timeout_message = '';
$error = '';

if (isset($_GET['timeout'])) {
    $timeout_message = '<div class="alert alert-warning alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle"></i> <strong>Session Expired</strong><br>
        You were automatically logged out after 30 minutes of inactivity for security reasons.
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>';
}

if ($_POST) {
    $username = clean($_POST['username']);
    $ip = $_SERVER['REMOTE_ADDR'];

    if (isBlocked($username, $ip)) {
        $error = 'Too many attempts. Try after 30 minutes.';
    } else {
        $sql = "SELECT id, name, email, role, zone_id FROM users WHERE username = ? AND status = 'active'";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            // Generate & send OTP
            $otp = rand(100000, 999999);
            $expires = date("Y-m-d H:i:s", time() + 300); // 5 mins

            $insert = "INSERT INTO otp_logs (username, otp_code, expires_at) VALUES (?, ?, ?)";
            $stmt2 = mysqli_prepare($conn, $insert);
            mysqli_stmt_bind_param($stmt2, "sss", $username, $otp, $expires);
            mysqli_stmt_execute($stmt2);

            if (sendOTP($row['email'], $otp)) {
                logActivity("OTP sent to $username");
                header("Location: verify_otp.php?u=" . urlencode($username));
                exit;
            } else {
                $error = 'Failed to send OTP. Try again.';
            }
        } else {
            recordAttempt($username, $ip);
            $error = 'Invalid username.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Mukti NGO Child Attendance</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="#"><b>Mukti</b> NGO</a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Enter username to receive OTP</p>

            <?= $timeout_message ?>

            <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form id="loginForm">
                <div class="input-group mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Send OTP</button>
            </form>
        </div>
    </div>
</div>

<script src="<?= BASE_URL ?>assets/plugins/jquery/jquery.min.js"></script>
<script>
$('#loginForm').submit(function(e) {
    e.preventDefault();
    $.post('ajax/send_otp.php', $(this).serialize(), function(res) {
        if (res.status === 'success') {
            window.location.href = 'verify_otp.php?u=' + encodeURIComponent($('input[name="username"]').val());
        } else {
            alert(res.message);
        }
    }, 'json');
});
</script>
</body>
</html>