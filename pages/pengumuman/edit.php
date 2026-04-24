<?php
include '../../koneksi.php';
include '../../includes/header.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM pengumuman WHERE id='$id'"));

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    
    $query = "UPDATE pengumuman SET judul='$judul', isi='$isi' WHERE id='$id'";
    mysqli_query($koneksi, $query);
    header("Location: index.php");
}
?>

<div class="container">
    <h2>Edit Pengumuman</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="<?php echo $data['judul']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" class="form-control" rows="5" required><?php echo $data['isi']; ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>