<?php
include '../../koneksi.php';
include '../../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_ekskul = $_POST['nama_ekskul'];
    $pembina = $_POST['pembina'];
    $jadwal = $_POST['jadwal'];
    $ruangan = $_POST['ruangan'];
    $kuota = $_POST['kuota'];
    $deskripsi = $_POST['deskripsi'];
    
    $query = "INSERT INTO ekskul (nama_ekskul, pembina, jadwal, ruangan, kuota, deskripsi) 
              VALUES ('$nama_ekskul', '$pembina', '$jadwal', '$ruangan', '$kuota', '$deskripsi')";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data');</script>";
    }
}
?>

<div class="container">
    <h2>Tambah Ekstrakurikuler</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Ekskul</label>
            <input type="text" name="nama_ekskul" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pembina</label>
            <input type="text" name="pembina" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jadwal</label>
            <input type="text" name="jadwal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Ruangan</label>
            <input type="text" name="ruangan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Kuota</label>
            <input type="number" name="kuota" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>