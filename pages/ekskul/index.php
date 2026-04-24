<?php
include '../../koneksi.php';
include '../../includes/header.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit();
}

$query = "SELECT * FROM ekskul ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Data Ekstrakurikuler</h2>
        <a href="tambah.php" class="btn btn-success">+ Tambah Ekskul</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Ekskul</th>
                    <th>Pembina</th>
                    <th>Jadwal</th>
                    <th>Ruangan</th>
                    <th>Kuota</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['nama_ekskul']; ?></td>
                    <td><?php echo $row['pembina']; ?></td>
                    <td><?php echo $row['jadwal']; ?></td>
                    <td><?php echo $row['ruangan']; ?></td>
                    <td><?php echo $row['kuota']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>