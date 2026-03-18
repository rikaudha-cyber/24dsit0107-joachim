<?php
// Session Start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site Configuration
define('SITE_NAME', "Joachim's Boutique");
define('BASE_URL', 'http://localhost/AQ'); // Update this based on the actual environment

// Database Constants
define('DB_HOST', 'localhost');
define('DB_NAME', 'joachims_boutique');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paths
define('ABS_PATH', dirname(__DIR__));
define('UPLOADS_URL', BASE_URL . '/uploads');
define('ASSETS_URL', BASE_URL . '/assets');

// Error Reporting (Environment dependent)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
