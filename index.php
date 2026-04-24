<?php
include 'koneksi.php';
include 'includes/header.php';
?>

<div class="container mt-4">
    <?php if(isLoggedIn()): ?>
        <div class="alert alert-info">
            Selamat datang kembali, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>!
            <a href="pages/dashboard/" class="alert-link">Klik disini</a> untuk menuju dashboard.
        </div>
    <?php endif; ?>
    
    <div class="jumbotron bg-light p-5 rounded">
        <h1 class="display-4">Sistem Manajemen Ekstrakurikuler</h1>
        <p class="lead">Kelola kegiatan ekstrakurikuler sekolah dengan mudah dan terstruktur.</p>
        <hr class="my-4">
        <p>Silakan login untuk mengakses sistem.</p>
        <?php if(!isLoggedIn()): ?>
            <a class="btn btn-primary btn-lg" href="auth/login.php" role="button">Login</a>
        <?php else: ?>
            <a class="btn btn-primary btn-lg" href="pages/dashboard/" role="button">Go to Dashboard</a>
        <?php endif; ?>
    </div>

    <div class="row mt-5">
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h1>📋</h1>
                    <h5 class="card-title">Pendaftaran Online</h5>
                    <p class="card-text">Daftarkan diri Anda ke ekstrakurikuler yang diminati.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h1>✅</h1>
                    <h5 class="card-title">Manajemen Absensi</h5>
                    <p class="card-text">Catat kehadiran anggota ekstrakurikuler.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h1>📢</h1>
                    <h5 class="card-title">Pengumuman</h5>
                    <p class="card-text">Informasi terbaru seputar ekstrakurikuler.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>