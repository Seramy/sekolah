<?php
include '../../koneksi.php';
include '../../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $created_by = $_SESSION['user_id'];
    $tanggal = date('Y-m-d');
    
    $query = "INSERT INTO pengumuman (judul, isi, created_by, tanggal) VALUES ('$judul', '$isi', '$created_by', '$tanggal')";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pengumuman berhasil ditambahkan'); window.location='index.php';</script>";
    }
}
?>

<div class="container">
    <h2>Tambah Pengumuman</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Isi Pengumuman</label>
            <textarea name="isi" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Publikasikan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>