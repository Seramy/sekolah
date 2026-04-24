<?php
include '../../koneksi.php';
include '../../includes/header.php';

$query = "SELECT e.nama_ekskul, COUNT(p.id) as jumlah 
          FROM ekskul e 
          LEFT JOIN pendaftaran p ON e.id=p.ekskul_id AND p.status='diterima' 
          GROUP BY e.id";
$result = mysqli_query($koneksi, $query);
?>

<div class="container">
    <h2>Laporan Anggota per Ekskul</h2>
    
    <div class="card">
        <div class="card-body">
            <canvas id="chartEkskul" width="400" height="200"></canvas>
        </div>
    </div>
    
    <table class="table table-bordered mt-4">
        <thead>
            <tr><th>Ekskul</th><th>Jumlah Anggota</th></tr>
        </thead>
        <tbody>
            <?php 
            $labels = [];
            $data = [];
            while($row = mysqli_fetch_assoc($result)): 
                $labels[] = $row['nama_ekskul'];
                $data[] = $row['jumlah'];
            ?>
            <tr>
                <td><?php echo $row['nama_ekskul']; ?></td>
                <td><?php echo $row['jumlah']; ?> orang</td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartEkskul').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: { labels: <?php echo json_encode($labels); ?>, datasets: [{ label: 'Jumlah Anggota', data: <?php echo json_encode($data); ?>, backgroundColor: 'rgba(54, 162, 235, 0.5)' }] }
});
</script>

<?php include '../../includes/footer.php'; ?>