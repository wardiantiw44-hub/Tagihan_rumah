<?php
require "config.php"; 
cek_login();
$uid = $_SESSION['user']['user_id'];

// Tambah tagihan
if(isset($_POST['tambah'])){
    $j = $conn->real_escape_string($_POST['jenis']); 
    $n = (int)$_POST['nominal']; 
    $t = $_POST['jatuh'];

    if($j != "" && $n > 0 && $t != ""){
        $conn->query("INSERT INTO tagihan(user_id,jenis_tagihan,nominal,tanggal_jatuh_tempo,status) 
                      VALUES($uid,'$j',$n,'$t','belum')");
    }
    header("Location: tagihan.php");
    exit;
}

// Hapus tagihan
if(isset($_GET['hapus'])){
    $id = (int)$_GET['hapus']; 
    $conn->query("DELETE FROM tagihan WHERE tagihan_id=$id AND user_id=$uid");
    header("Location: tagihan.php");
    exit;
}

// Bayar tagihan
if(isset($_GET['lunas'])){
    $id = (int)$_GET['lunas']; 

    $conn->query("UPDATE tagihan SET status='dibayar', tanggal_pembayaran=CURDATE() 
                  WHERE tagihan_id=$id AND user_id=$uid");

    $conn->query("INSERT INTO riwayat_pembayaran(id_tagihan,tanggal_bayar,jumlah_bayar,metode_pembayaran)
                  SELECT tagihan_id, CURDATE(), nominal,'cash' FROM tagihan WHERE tagihan_id=$id");

    header("Location: tagihan.php");
    exit;
}

// Ambil data tagihan user
$data = $conn->query("SELECT * FROM tagihan WHERE user_id=$uid ORDER BY tanggal_jatuh_tempo DESC");
?>
<!doctype html>
<html>
<head>
    <title>Tagihan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { background: #f0f4f8; font-family: Arial, sans-serif; }
        .table-hover tbody tr:hover { background-color: #e9f5ff; }
        .status-belum { background-color: #0d6efd; color: #fff; padding: 3px 10px; border-radius: 12px; font-size: 0.85rem; }
        .status-dibayar { background-color: #28a745; color: #fff; padding: 3px 10px; border-radius: 12px; font-size: 0.85rem; }
        .btn-bayar { background-color: #0d6efd; color: #fff; border-radius: 8px; }
        .btn-bayar:hover { background-color: #0b5ed7; }
        .btn-hapus { background-color: #dc3545; color: #fff; border-radius: 8px; }
        .btn-hapus:hover { background-color: #bb2d3b; }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Tagihan</h3>
        <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    <!-- Form Tambah Tagihan -->
    <form method="post" class="row g-2 mb-4">
        <div class="col-md-4">
            <input name="jenis" placeholder="Jenis Tagihan" class="form-control" required>
        </div>
        <div class="col-md-3">
            <input name="nominal" type="number" placeholder="Nominal" class="form-control" min="1" required>
        </div>
        <div class="col-md-3">
            <input name="jatuh" type="date" class="form-control" required>
        </div>
        <div class="col-md-2 d-grid">
            <button name="tambah" class="btn btn-primary">Tambah</button>
        </div>
    </form>

    <!-- Tabel Tagihan -->
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Jenis</th>
                <th>Nominal</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if($data->num_rows > 0): ?>
            <?php while($r = $data->fetch_assoc()): ?>
            <tr>
                <td><?=htmlspecialchars($r['jenis_tagihan'])?></td>
                <td>Rp<?=number_format($r['nominal'])?></td>
                <td><?=$r['tanggal_jatuh_tempo']?></td>
                <td>
                    <?php if($r['status']=='belum'): ?>
                        <span class="status-belum">Belum</span>
                    <?php else: ?>
                        <span class="status-dibayar">Dibayar</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($r['status']=='belum'): ?>
                        <a href="?lunas=<?=$r['tagihan_id']?>" class="btn btn-bayar btn-sm">Bayar</a>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>Dibayar</button>
                    <?php endif; ?>
                    <a href="?hapus=<?=$r['tagihan_id']?>" class="btn btn-hapus btn-sm" onclick="return confirm('Apakah yakin ingin menghapus tagihan ini?')">Hapus</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center">Belum ada tagihan.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
