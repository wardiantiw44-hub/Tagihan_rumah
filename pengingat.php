<?php
require "config.php"; 
if (session_status() === PHP_SESSION_NONE) session_start();
cek_login();

$uid = null;
if (isset($_SESSION['user']['user_id'])) {
    $uid = (int) $_SESSION['user']['user_id'];
} elseif (isset($_SESSION['user']['id'])) {
    $uid = (int) $_SESSION['user']['id'];
}

// Jika tetap tidak ada, paksa login ulang (agar session terset sesuai format baru)
if (!$uid) {
    header("Location: login.php?err=unauthorized");
    exit;
}

/**
 * NOTE: Pastikan nama kolom join sesuai DB kamu.
 * Jika PK tabel tagihan bukan 'tagihan_id' tapi 'id', ubah ON p.id_tagihan = t.id
 */
$sql = "SELECT p.*, t.jenis_tagihan 
        FROM pengingat p 
        JOIN tagihan t ON p.id_tagihan = t.tagihan_id 
        WHERE t.user_id = ? 
        ORDER BY p.tanggal_pengingat";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $uid);
if (!$stmt->execute()) {
    die("Query failed: " . $stmt->error);
}

$data = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
    <title>Pengingat</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Pengingat</h4>
    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Kembali ke Dashboard</a>
  </div>

  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th>Jenis Tagihan</th>
            <th>Tanggal Pengingat</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($data && $data->num_rows > 0): ?>
        <?php while ($r = $data->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($r['jenis_tagihan']) ?></td>
            <td><?= htmlspecialchars($r['tanggal_pengingat']) ?></td>
            <td>
                <?php if (($r['status_kirim'] ?? 'belum') === 'belum'): ?>
                    <span class="badge bg-warning text-dark">Belum</span>
                <?php else: ?>
                    <span class="badge bg-success">Terkirim</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="3" class="text-center">Belum ada pengingat.</td>
        </tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
