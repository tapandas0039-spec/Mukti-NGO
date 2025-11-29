<?php // includes/header.php - ONLY NAVBAR, NO <html> or <body> ?>
<?php if (!isset($_SESSION['logged_in'])) { header("Location: " . BASE_URL . "index.php"); exit; } ?>

  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="<?= BASE_URL ?>assets/img/AdminLTELogo.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>
      <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
            <i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($_SESSION['session_name'] ?? 'Session') ?>
        </a>
        <div class="dropdown-menu dropdown-menu-right">
            <?php
            $sessions = mysqli_query($conn, "SELECT id, session_name FROM academic_sessions ORDER BY start_date DESC");
            while ($s = mysqli_fetch_assoc($sessions)) {
                $active = ($s['id'] == $_SESSION['session_id']) ? ' <strong>(Active)</strong>' : '';
                echo "<a class='dropdown-item' href='ajax/change_session.php?id={$s['id']}'>{$s['session_name']}$active</a>";
            }
            ?>
        </div>
      </li>
      
      
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <!-- Impersonation Banner -->
            <?php if (isset($_SESSION['impersonating'])): ?>
            <li class="nav-item">
                <a class="nav-link bg-danger text-white font-weight-bold" href="ajax/stop_impersonate.php">
                    <i class="fas fa-user-secret"></i> Viewing as <?= htmlspecialchars($_SESSION['impersonating']) ?>
                </a>
            </li>
            <?php endif; ?>
      <!-- Logout -->
        <li class="nav-item">
            <a class="nav-link" href="logout.php" onclick="return confirm('Logout?')">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </li>
    </ul>
  </nav>
  <!-- /.navbar -->

