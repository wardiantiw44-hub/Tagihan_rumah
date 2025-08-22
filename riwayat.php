<?php
require "config.php"; 
cek_login();

// pastikan session ada
if (!isset($_SESSION['user']['user_id'])) {
    die("User belum login. Silakan <a href='login.php'>login</a> dulu.");
}

$uid = intval($_SESSION['user']['user_id']); 

// query riwayat pembayaran berdasarkan user_id di tabel tagihan
$sql = "
    SELECT r.id_riwayat, r.tanggal_bayar, r.jumlah_bayar, r.metode_pembayaran, 
           t.jenis_tagihan
    FROM riwayat_pembayaran r
    JOIN tagihan t ON r.id_tagihan = t.tagihan_id
    WHERE t.user_id = $uid
    ORDER BY r.tanggal_bayar DESC
";

$data = $conn->query($sql);

if(!$data){
    die("Query Error: " . $conn->error);
}
?>
<!doctype html>
<html>
<head>
    <title>Riwayat Pembayaran</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h4>Riwayat Pembayaran</h4>

    <!-- Tombol Kembali ke Dashboard -->
    <a href="dashboard.php" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>

    <table class="table table-striped">
        <tr>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Jumlah</th>
            <th>Metode</th>
        </tr>
        <?php if($data->num_rows > 0): ?>
            <?php while($r = $data->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($r['jenis_tagihan'])?></td>
                <td><?=$r['tanggal_bayar']?></td>
                <td>Rp<?=number_format($r['jumlah_bayar'])?></td>
                <td><?=$r['metode_pembayaran']?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center">Belum ada riwayat pembayaran.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
