<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil konfigurasi dari environment variables Railway
$host = getenv('MYSQLHOST') ?: 'localhost';
$port = getenv('MYSQLPORT') ?: '3306';
$user = getenv('MYSQLUSER') ?: 'root';
$pass = getenv('MYSQLPASSWORD') ?: '';
$dbname = getenv('MYSQLDATABASE') ?: 'ekstrakurikuler';

// Koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $dbname, (int)$port);

if (!$koneksi) {
    error_log("Connection failed: " . mysqli_connect_error());
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($koneksi, "utf8");

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirect($url) {
    header("Location: $url");
    exit();
}
?>