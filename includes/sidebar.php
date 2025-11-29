<?php
$role = $_SESSION['role'] ?? 'guest';
?>
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="<?= $base_path ?>assets/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= htmlspecialchars($_SESSION['name']) ?></a>
          <span class="badge badge-info"><?= ucwords(str_replace('_', ' ', $role)) ?></span>
        </div>
      </div>

      

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          <li class="nav-item">
            <a href="<?= $base_path ?>dashboard.php" class="nav-link active">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <?php if (in_array($role, ['super_admin', 'project_coordinator'])): ?>
          <li class="nav-header">ADMINISTRATION</li>
          <li class="nav-item">
            <a href="<?= $base_path ?>pages/users/list.php" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>Manage Users</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="pages/zones/lists.php" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>Zones & Supervisors</p>
            </a>
          </li>
          <?php endif; ?>
          <li class="nav-header">LOGS</li>
          <li class="nav-item">
              <a href="pages/logs/activity_log.php" class="nav-link">
                  <i class="nav-icon fas fa-history"></i>
                  <p>Activity Logs</p>
              </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>