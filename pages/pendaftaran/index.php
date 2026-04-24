<?php
include '../../koneksi.php';
include '../../includes/header.php';

$query = "SELECT p.*, u.nama_lengkap, e.nama_ekskul 
          FROM pendaftaran p 
          JOIN users u ON p.user_id = u.id 
          JOIN ekskul e ON p.ekskul_id = e.id 
          ORDER BY p.tanggal_daftar DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <h2>Data Pendaftaran</h2>
    <a href="daftar.php" class="btn btn-primary mb-3">+ Pendaftaran Baru</a>
    
    <table class="table table-bordered">
        <thead>
            <tr><th>Nama Siswa</th><th>Ekskul</th><th>Tanggal Daftar</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['nama_lengkap']; ?></td>
                <td><?php echo $row['nama_ekskul']; ?></td>
                <td><?php echo $row['tanggal_daftar']; ?></td>
                <td>
                    <span class="badge bg-<?php echo $row['status']=='diterima'?'success':($row['status']=='ditolak'?'danger':'warning'); ?>">
                        <?php echo $row['status']; ?>
                    </span>
                </td>
                <td>
                    <a href="?update=<?php echo $row['id']; ?>&status=diterima" class="btn btn-success btn-sm">Terima</a>
                    <a href="?update=<?php echo $row['id']; ?>&status=ditolak" class="btn btn-danger btn-sm">Tolak</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php 
if(isset($_GET['update'])) {
    $id = $_GET['update'];
    $status = $_GET['status'];
    mysqli_query($koneksi, "UPDATE pendaftaran SET status='$status' WHERE id='$id'");
    echo "<script>window.location='index.php';</script>";
}
include '../../includes/footer.php'; 
?>