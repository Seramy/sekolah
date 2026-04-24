<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Gunakan database eksternal (contoh: PlanetScale, Aiven, atau ClearDB)
$host = getenv('DB_HOST') ?: 'your-db-host.com';
$user = getenv('DB_USER') ?: 'your-username';
$pass = getenv('DB_PASS') ?: 'your-password';
$dbname = getenv('DB_NAME') ?: 'your-database';
$port = getenv('DB_PORT') ?: 3306;

$koneksi = mysqli_connect($host, $user, $pass, $dbname, (int)$port);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8");

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}
?>