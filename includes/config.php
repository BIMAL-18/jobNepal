<?php
// ============================================================
// DATABASE CONFIGURATION
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Change if needed
define('DB_PASS', '');           // Change if needed
define('DB_NAME', 'jobportal');

define('SITE_NAME', 'NepJobs');
define('SITE_URL', 'http://localhost/jobportal');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', SITE_URL . '/assets/uploads/');

// Connect
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('<div style="padding:20px;background:#fee;color:#c00;font-family:sans-serif;">
        <h2>⚠️ Database Connection Failed</h2>
        <p>Please make sure XAMPP is running and you have imported <code>database.sql</code> in phpMyAdmin.</p>
        <p>Error: ' . $conn->connect_error . '</p>
    </div>');
}
$conn->set_charset("utf8mb4");

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isEmployer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'employer';
}

function isJobSeeker() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'jobseeker';
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' min ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 604800) return floor($time/86400) . ' days ago';
    return date('M d, Y', strtotime($datetime));
}

function formatSalary($min, $max, $currency = 'NPR') {
    if (!$min && !$max) return 'Negotiable';
    if ($min && $max) return $currency . ' ' . number_format($min) . ' - ' . number_format($max);
    if ($min) return $currency . ' ' . number_format($min) . '+';
    return $currency . ' Up to ' . number_format($max);
}

function getFlash($key) {
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function setFlash($key, $msg) {
    $_SESSION['flash'][$key] = $msg;
}
?>
