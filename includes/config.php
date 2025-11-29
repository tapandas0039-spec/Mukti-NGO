<?php
// includes/config.php
error_reporting(E_ALL);
ini_set('display_errors', 1);                               // Remove on production
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/error-debug.log');   // creates a file in your project root
error_reporting(E_ALL); ini_set('display_errors', 1);  // NEW: For debugging on XAMPP (remove on live)

session_start();  // FIXED: Always start here

require_once dirname(__DIR__, 1) .'/config/database.php';



// AUTO BASE_URL – works on XAMPP (/child) and live[](https://muktiweb.org/child)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$path = dirname($_SERVER['SCRIPT_NAME']);
define('BASE_URL', $protocol . $host . rtrim($path, '/') . '/');
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);  // FIXED: Consistent path


// AUTO LOAD helpers – add these two lines
require_once dirname(__DIR__) . '/includes/functions.php';      // ← fixes logActivity, clean(), etc.
require_once dirname(__DIR__) . '/includes/mailer.php';

date_default_timezone_set('Asia/Kolkata');

// Optional: Regenerate session ID on first load (extra security)
if (!isset($_SESSION['initiated'])) {
    session_regenerate_id(true);
    $_SESSION['initiated'] = true;
}

// Initialize last activity
if (!isset($_SESSION['last_activity'])) {
    $_SESSION['last_activity'] = time();
}
?>