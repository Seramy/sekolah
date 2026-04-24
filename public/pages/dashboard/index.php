<?php
include '../../koneksi.php';
include '../../includes/header.php';

if(!isLoggedIn()) {
    redirect('../../auth/login.php');
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Statistik
$query_total_ekskul = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM ekskul");
$total_ekskul = mysqli_fetch_assoc($query_total_ekskul)['total'];

$query_total_pendaftar = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pendaftaran");
$total_pendaftar = mysqli_fetch_assoc($query_total_pendaftar)['total'];

$query_total_pengumuman = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pengumuman");
$total_pengumuman = mysqli_fetch_assoc($query_total_pengumuman)['total'];

// Statistik berdasarkan role
if($role == 'siswa') {
    $query_saya = mysqli_query($koneksi, "SELECT e.nama_ekskul, p.status FROM pendaftaran p JOIN ekskul e ON p.ekskul_id=e.id WHERE p.user_id='$user_id'");
    $pendaftaran_saya = mysqli_fetch_assoc($query_saya);
}
?>

<div class="container">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>!</p>
    <p>Role: <span class="badge bg-info"><?php echo $_SESSION['role']; ?></span></p>
    
    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Ekskul</h5>
                    <p class="card-text display-4"><?php echo $total_ekskul; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Total Pendaftar</h5>
                    <p class="card-text display-4"><?php echo $total_pendaftar; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title">Pengumuman</h5>
                    <p class="card-text display-4"><?php echo $total_pengumuman; ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php if($role == 'siswa' && isset($pendaftaran_saya)): ?>
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5>Status Pendaftaran Anda</h5>
                </div>
                <div class="card-body">
                    <p>Ekskul: <strong><?php echo $pendaftaran_saya['nama_ekskul']; ?></strong></p>
                    <p>Status: 
                        <span class="badge bg-<?php echo $pendaftaran_saya['status']=='diterima'?'success':($pendaftaran_saya['status']=='ditolak'?'danger':'warning'); ?>">
                            <?php echo strtoupper($pendaftaran_saya['status']); ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>