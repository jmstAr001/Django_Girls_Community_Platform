<?php
// Turn on error reporting so we can see problems
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database configuration for AwardSpace
define('DB_HOST', 'fdb1028.awardspace.net');
define('DB_NAME', '4805652_django');
define('DB_USER', '4805652_django');
define('DB_PASS', 'JmstAr232.');

// Application settings
define('APP_NAME', 'Django Girls Sierra Leone Community');
define('SESSION_IDLE_TIMEOUT', 1800);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_SECONDS', 60);

// Group project information
define('GROUP_NAME', 'Group 2');
define('PROGRAMME', 'BSEM2103');
define('SEMESTER', 'Semester 5');

// Site & Admin Paths - Section 1 & 16
define('SITE_URL', 'http://djangogirls.mypressonline.com');
define('ADMIN_LOGIN', '/admin-login.php');
define('ADMIN_DASHBOARD', '/admin.php');

// Django Girls Sierra Leone Branding - Section 13
define('COLOR_PRIMARY_ROSE', '#BD174C');
define('COLOR_DARK_NAVY', '#202238');
define('COLOR_SOFT_ROSE', '#FFF0F4');
define('COLOR_PAGE_WASH', '#FFFAFD');
define('COLOR_WHITE', '#FFFFFF');

// Timezone for Sierra Leone
date_default_timezone_set('Africa/Freetown');

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch(PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Database connection failed. Please try again later.');
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>