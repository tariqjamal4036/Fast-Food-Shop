<?php
// ============================================================
// FastBite - Configuration
// ============================================================
// Define global currency symbol
define('CURR', 'RS. ');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'fastfood_db');
define('SITE_NAME', 'FastBite');

// BASE_PATH: absolute filesystem path to project root
// config.php lives at ROOT/includes/config.php  → dirname twice = ROOT
define('BASE_PATH', dirname(dirname(__FILE__)));

// BASE_URL: derive from BASE_PATH vs document root
// Works on any XAMPP installation regardless of folder name or OS
$docRoot  = rtrim(str_replace('\\','/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$projPath = rtrim(str_replace('\\','/', BASE_PATH), '/');
$subDir   = str_replace($docRoot, '', $projPath); // e.g. /fastfood

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';

define('BASE_URL', rtrim($protocol . '://' . $host . $subDir, '/'));

// ---- Database ----
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die('
    <div style="font-family:sans-serif;padding:40px;max-width:500px;margin:60px auto;
                background:#fff3f3;border:2px solid #e63946;border-radius:12px">
        <h2 style="color:#e63946;margin-top:0">⚠️ Database Error</h2>
        <p>Could not connect to MySQL. Please check:</p>
        <ol>
            <li>MySQL is <strong>running</strong> in XAMPP Control Panel</li>
            <li>Database <strong>fastfood_db</strong> is imported via phpMyAdmin</li>
            <li>Username is <strong>root</strong> with <strong>no password</strong></li>
        </ol>
        <p style="color:#888;font-size:13px">Error: '.mysqli_connect_error().'</p>
    </div>');
}
mysqli_set_charset($conn, 'utf8mb4');

// ---- Session ----
if (session_status() === PHP_SESSION_NONE) session_start();

// ---- Helpers ----
function clean($v) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($v))));
}
function redirect($url) { header('Location: '.$url); exit; }
function isAdmin() { return isset($_SESSION['admin_id']); }
function isUser()  { return isset($_SESSION['user_id']);  }

// url('menu.php') → http://localhost/fastfood/menu.php
function url($path = '') {
    return BASE_URL.'/'.ltrim($path, '/');
}
// asset('css/style.css') → http://localhost/fastfood/assets/css/style.css
function asset($path) {
    return BASE_URL.'/assets/'.ltrim($path, '/');
}
