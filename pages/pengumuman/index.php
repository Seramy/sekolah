<?php
include '../../koneksi.php';
include '../../includes/header.php';

$query = "SELECT p.*, u.nama_lengkap FROM pengumuman p JOIN users u ON p.created_by=u.id ORDER BY p.tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Pengumuman</h2>
        <a href="tambah.php" class="btn btn-success">+ Buat Pengumuman</a>
    </div>
    
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <div class="card mb-3">
        <div class="card-header">
            <strong><?php echo $row['judul']; ?></strong>
            <small class="text-muted float-end"><?php echo $row['tanggal']; ?> | oleh: <?php echo $row['nama_lengkap']; ?></small>
        </div>
        <div class="card-body">
            <p><?php echo nl2br($row['isi']); ?></p>
            <?php if($_SESSION['role'] == 'admin'): ?>
            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>
</div>

<?php include '../../includes/footer.php'; ?>