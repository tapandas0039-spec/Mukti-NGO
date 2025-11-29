<?php
// pages/users/list.php
require_once '../../includes/config.php';
require_once '../../includes/session_check.php';

$page_title = "Manage Users";
$breadcrumb = "Users List";
$datatable = true;  // This activates DataTables CSS/JS

ob_start(); // Start capturing content
?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Users</h3>
        <div class="card-tools">
            <a href="add.php" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Add New User
            </a>
        </div>
    </div>
    <div class="card-body">
        <table id="datatable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Zone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT u.*, z.zone_name FROM users u LEFT JOIN zones z ON u.zone_id = z.id ORDER BY u.id DESC";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    $status = $row['status'] == 'active' ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>';
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>" . ucwords(str_replace('_', ' ', $row['role'])) . "</td>
                        <td>" . ($row['zone_name'] ?? '—') . "</td>
                        <td>$status</td>
                        <td>
                            <a href='edit.php?id={$row['id']}' class='btn btn-sm btn-warning'><i class='fas fa-edit'></i></a>
                            <a href='#' onclick='impersonate({$row['id']})' class='btn btn-sm btn-info'><i class='fas fa-user-secret'></i></a>
                            <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Delete user?\")' class='btn btn-sm btn-danger'><i class='fas fa-trash'></i></a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// Impersonate function
function impersonate(user_id) {
    if (confirm("Impersonate this user?")) {
        $.post('../../ajax/impersonate.php', { user_id: user_id, csrf_token: '<?= $csrf_token ?>' }, function(res) {
            if (res.status === 'success') {
                location.reload();
            } else {
                alert(res.message);
            }
        }, 'json');
    }
}
</script>

<?php
$content = ob_get_clean();
include '../../includes/layout.php';  // This includes everything!
?>