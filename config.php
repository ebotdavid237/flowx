<?php
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Database Configuration
defined('DB_HOST') || define('DB_HOST', 'localhost');
defined('DB_USER') || define('DB_USER', 'root');
defined('DB_PASS') || define('DB_PASS', '');
defined('DB_NAME') || define('DB_NAME', 'flowx_db');

// API Settings
defined('SITE_URL') || define('SITE_URL', 'http://localhost/My Project/');
defined('API_KEY') || define('API_KEY', 'your_api_key_here');

// Session Configuration
defined('SESSION_TIMEOUT') || define('SESSION_TIMEOUT', 3600); // 1 hour

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Database Connection Failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8
    $conn->set_charset("utf8");
    
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    $remember_cookie = isset($_COOKIE['flowx_remember']) || !empty($_POST['remember_me']);
    session_set_cookie_params([
        'lifetime' => $remember_cookie ? 2592000 : 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Check session timeout
if (empty($_SESSION['remember_me']) && isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    header("Location: " . SITE_URL . "login.php");
    exit();
}
$_SESSION['last_activity'] = time();
?>
