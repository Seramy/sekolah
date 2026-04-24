<?php
include '../../koneksi.php';
include '../../includes/header.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM ekskul WHERE id='$id'"));

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_ekskul = $_POST['nama_ekskul'];
    $pembina = $_POST['pembina'];
    $jadwal = $_POST['jadwal'];
    $ruangan = $_POST['ruangan'];
    $kuota = $_POST['kuota'];
    $deskripsi = $_POST['deskripsi'];
    
    $query = "UPDATE ekskul SET nama_ekskul='$nama_ekskul', pembina='$pembina', 
              jadwal='$jadwal', ruangan='$ruangan', kuota='$kuota', deskripsi='$deskripsi' 
              WHERE id='$id'";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil diupdate'); window.location='index.php';</script>";
    }
}
?>

<div class="container">
    <h2>Edit Ekstrakurikuler</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Ekskul</label>
            <input type="text" name="nama_ekskul" class="form-control" value="<?php echo $data['nama_ekskul']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Pembina</label>
            <input type="text" name="pembina" class="form-control" value="<?php echo $data['pembina']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Jadwal</label>
            <input type="text" name="jadwal" class="form-control" value="<?php echo $data['jadwal']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Ruangan</label>
            <input type="text" name="ruangan" class="form-control" value="<?php echo $data['ruangan']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Kuota</label>
            <input type="number" name="kuota" class="form-control" value="<?php echo $data['kuota']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"><?php echo $data['deskripsi']; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>