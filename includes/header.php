<?php
// Deteksi base URL untuk mengatasi masalah path
$base_path = '';
if (strpos($_SERVER['SCRIPT_NAME'], '/pages/') !== false) {
    $base_path = '../../';
} elseif (strpos($_SERVER['SCRIPT_NAME'], '/auth/') !== false) {
    $base_path = '../';
} elseif (strpos($_SERVER['SCRIPT_NAME'], '/includes/') !== false) {
    $base_path = '../';
} else {
    $base_path = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Ekstrakurikuler</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
    <link rel="manifest" href="<?php echo $base_path; ?>manifest.json">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo $base_path; ?>index.php">
            <img src="<?php echo $base_path; ?>assets/img/logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-top" onerror="this.style.display='none'">
            Ekskul Manager
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>pages/dashboard/">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>pages/ekskul/">Ekskul</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>pages/pendaftaran/">Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>pages/absensi/">Absensi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>pages/pengumuman/">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>pages/laporan/anggota.php">Laporan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>auth/logout.php">Logout (<?php echo $_SESSION['nama_lengkap']; ?>)</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_path; ?>auth/login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="py-4">