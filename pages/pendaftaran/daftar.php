<?php
include '../../koneksi.php';
include '../../includes/header.php';

$ekskul = mysqli_query($koneksi, "SELECT * FROM ekskul");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $ekskul_id = $_POST['ekskul_id'];
    $tanggal = date('Y-m-d');
    
    $query = "INSERT INTO pendaftaran (user_id, ekskul_id, tanggal_daftar) VALUES ('$user_id', '$ekskul_id', '$tanggal')";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pendaftaran berhasil!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar');</script>";
    }
}
?>

<div class="container">
    <h2>Form Pendaftaran Ekstrakurikuler</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Pilih Ekstrakurikuler</label>
            <select name="ekskul_id" class="form-control" required>
                <option value="">Pilih Ekskul</option>
                <?php while($e = mysqli_fetch_assoc($ekskul)): ?>
                <option value="<?php echo $e['id']; ?>"><?php echo $e['nama_ekskul']; ?> (Kuota: <?php echo $e['kuota']; ?>)</option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Daftar</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>