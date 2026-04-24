<?php
include '../../koneksi.php';
include '../../includes/header.php';

$query = "SELECT a.*, u.nama_lengkap, e.nama_ekskul 
          FROM absensi a 
          JOIN users u ON a.user_id = u.id 
          JOIN ekskul e ON a.ekskul_id = e.id 
          ORDER BY a.tanggal DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <h2>Data Absensi</h2>
    <a href="input.php" class="btn btn-primary mb-3">+ Input Absensi</a>
    
    <table class="table table-bordered">
        <thead>
            <tr><th>Nama</th><th>Ekskul</th><th>Tanggal</th><th>Status</th><th>Keterangan</th></tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo $row['nama_lengkap']; ?></td>
                <td><?php echo $row['nama_ekskul']; ?></td>
                <td><?php echo $row['tanggal']; ?></td>
                <td><?php echo $row['status']; ?></td>
                <td><?php echo $row['keterangan']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>