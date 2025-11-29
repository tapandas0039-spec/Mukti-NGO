<?php
// config/database.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // change when live
define('DB_PASS', '');               // change when live
define('DB_NAME', 'mukti_child');    // create this database in phpMyAdmin

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");
?>