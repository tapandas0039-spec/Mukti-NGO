<?php
// includes/layout.php
// This file replaces header + sidebar + footer + all scripts on EVERY page

require_once 'config.php';
require_once 'session_check.php';

// Generate CSRF for forms
$csrf_token = generate_csrf_token();
// ──────────────────────────────────────────────────────────────
// CORRECT RELATIVE PATH CALCULATION (works on Windows + Linux)
// ──────────────────────────────────────────────────────────────
$current_dir  = dirname($_SERVER['SCRIPT_NAME']);           // e.g. /mukti-child/pages/users
$root_dir     = '/mukti-child';                             // change only if your folder name changes
$levels_up    = substr_count(trim($current_dir, '/'), '/'); // count how many folders deep we are
$base_path    = ($levels_up > 0) ? str_repeat('../', $levels_up) : './';
if (strpos($current_dir, $root_dir) === false) {
    $base_path = './'; // fallback if outside project
}
// ──────────────────────────────────────────────────────────────
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $page_title ?? 'Mukti NGO' ?> | Child Attendance System</title>

    <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6/css/all.min.css">
  <!-- Ionicons -->
  <!-- <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css"> -->
  <!-- Tempusdominus Bootstrap 4 -->
  <!-- <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css"> -->
  <!-- iCheck -->
  <link rel="stylesheet" href="<?= $base_path ?>assets/css/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <!-- <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css"> -->
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= $base_path ?>assets/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?= $base_path ?>assets/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <!-- <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css"> -->
  <!-- summernote -->
  <!-- <link rel="stylesheet" href="plugins/summernote/summernote-bs4.min.css"> -->
    <!-- DataTables (only if needed) -->
    <?php if (isset($datatable)) : ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables@1.10.25/media/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables-responsive@2.2.9/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/datatables-buttons@2.2.2/css/buttons.bootstrap4.min.css">
    <?php endif; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Preloader -->
    <div class="preloader flex-column justify-content-center align-items-center">
        <img src="<?= $base_path ?>assets/img/AdminLTELogo.png" height="60" width="60">
    </div>

    <!-- Navbar & Sidebar -->
    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?= $page_title ?? 'Dashboard' ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active"><?= $breadcrumb ?? $page_title ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <!-- YOUR PAGE CONTENT STARTS HERE -->
                <?= $content ?? '' ?>
                <!-- YOUR PAGE CONTENT ENDS HERE -->
            </div>
        </section>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>
</div>
</body>
</html>