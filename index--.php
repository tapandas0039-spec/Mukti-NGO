<?php require_once 'includes/config.php';
// Generate CSRF token RIGHT HERE (before any HTML)
$csrf_token = generate_csrf_token();   // ← THIS LINE IS CRITICAL

if (!defined('BASE_URL')) {
    // If someone opens this file directly → redirect to login
    header('Location: ' . dirname($_SERVER['SCRIPT_NAME']) . '/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>
  	<?php 
    // Dynamic title — default is "Mukti NGO", pages can override
    echo isset($page_title) ? $page_title . ' | Mukti NGO' : 'Mukti NGO'; 
    ?>
  </title>

  <!-- AdminLTE + FontAwesome CDN -->
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6/css/all.min.css"> -->
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/adminlte.min.css">
</head>
<body class="hold-transition login-page" style="background:#f4f6f9">
<?php echo BASE_URL ?>
<br>
<?php echo BASE_PATH ?>
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="h1"><b>Mukti</b> NGO</a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in by requesting an OTP</p>

      <form id="loginForm">
        <div class="input-group mb-3">
        	<input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
          <input type="text" name="username" id="username" class="form-control" placeholder="Enter username" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
          <i class="fas fa-paper-plane"></i> Send OTP
        </button>
      </form>

      <div id="message" class="mt-3"></div>
      
    </div>
  </div>
</div>

<!-- jQuery -->
<script src="<?= BASE_URL ?>assets/js/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= BASE_URL ?>assets/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?= BASE_URL ?>assets/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
	console.log("jQuery loaded & DOM ready");

    $('#loginForm').submit(function(e) {
        e.preventDefault();

        const username = $('#username').val().trim();
        if (username === '') {
            $('#message').html('<div class="alert alert-danger">Please enter username</div>');
            return;
        }
        $('#message').html('<div class="alert alert-info">Sending OTP...</div>');

        $.ajax({
            url: 'ajax/send_otp.php',
            type: 'POST',
            data: {
                csrf_token: '<?= $csrf_token ?>',
                username: username
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#message').html('<div class="alert alert-success">' + res.message + '</div>');
                    setTimeout(() => {
                        window.location.href = 'verify_otp.php?u=' + encodeURIComponent(username);
                    }, 1200);
                } else {
                    $('#message').html('<div class="alert alert-danger">' + res.message + '</div>');
                }
            },
            error: function() {
            	console.log(xhr.responseText);
                $('#message').html('<div class="alert alert-danger">Connection error. Check internet or server.</div>');
            }
        });
    });
});
</script>
</body>
</html>