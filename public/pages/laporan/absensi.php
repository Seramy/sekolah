<?php
include '../../koneksi.php';
include '../../includes/header.php';

$query = "SELECT e.nama_ekskul, 
          SUM(CASE WHEN a.status='hadir' THEN 1 ELSE 0 END) as hadir,
          SUM(CASE WHEN a.status='izin' THEN 1 ELSE 0 END) as izin,
          SUM(CASE WHEN a.status='sakit' THEN 1 ELSE 0 END) as sakit,
          SUM(CASE WHEN a.status='alpha' THEN 1 ELSE 0 END) as alpha
          FROM ekskul e 
          LEFT JOIN absensi a ON e.id=a.ekskul_id 
          GROUP BY e.id";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <h2>Laporan Absensi per Ekskul</h2>
    
    <table class="table table-bordered">
        <thead>
            <tr><th>Ekskul</th><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alpha</th><th>Total</th></tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): 
                $total = $row['hadir'] + $row['izin'] + $row['sakit'] + $row['alpha'];
            ?>
            <tr>
                <td><?php echo $row['nama_ekskul']; ?></td>
                <td><?php echo $row['hadir']; ?></td>
                <td><?php echo $row['izin']; ?></td>
                <td><?php echo $row['sakit']; ?></td>
                <td><?php echo $row['alpha']; ?></td>
                <td><?php echo $total; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>