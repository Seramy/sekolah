<?php
include '../../koneksi.php';
include '../../includes/header.php';

$ekskul = mysqli_query($koneksi, "SELECT * FROM ekskul");
$siswa = mysqli_query($koneksi, "SELECT u.* FROM users u JOIN pendaftaran p ON u.id=p.user_id WHERE p.status='diterima' GROUP BY u.id");

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $ekskul_id = $_POST['ekskul_id'];
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    
    $query = "INSERT INTO absensi (user_id, ekskul_id, tanggal, status, keterangan) 
              VALUES ('$user_id', '$ekskul_id', '$tanggal', '$status', '$keterangan')";
    
    if(mysqli_query($koneksi, $query)) {
        echo "<script>alert('Absensi berhasil diinput'); window.location='index.php';</script>";
    }
}
?>

<div class="container">
    <h2>Input Absensi</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Siswa</label>
            <select name="user_id" class="form-control" required>
                <option value="">Pilih Siswa</option>
                <?php while($s = mysqli_fetch_assoc($siswa)): ?>
                <option value="<?php echo $s['id']; ?>"><?php echo $s['nama_lengkap']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Ekskul</label>
            <select name="ekskul_id" class="form-control" required>
                <option value="">Pilih Ekskul</option>
                <?php while($e = mysqli_fetch_assoc($ekskul)): ?>
                <option value="<?php echo $e['id']; ?>"><?php echo $e['nama_ekskul']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="hadir">Hadir</option>
                <option value="izin">Izin</option>
                <option value="sakit">Sakit</option>
                <option value="alpha">Alpha</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>