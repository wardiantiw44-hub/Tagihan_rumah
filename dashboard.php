<?php
require "config.php"; cek_login();
$u = $_SESSION['user'];
?>
<!doctype html>
<html>
<head><title>Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head>
<body>
<nav class="navbar navbar-dark bg-primary p-2">
  <span class="navbar-brand">Tagihan Rumah Tangga</span>
  <span class="text-white"><?=$u['nama']?> | <a href="logout.php" class="text-white">Logout</a></span>
</nav>
<div class="container mt-4">
  <h4>Selamat datang, <?=$u['nama']?></h4>
  <a href="tagihan.php" class="btn btn-outline-primary m-1">Kelola Tagihan</a>
  <a href="riwayat.php" class="btn btn-outline-success m-1">Riwayat Pembayaran</a>
  <a href="pengingat.php" class="btn btn-outline-warning m-1">Pengingat</a>
</div>
</body></html>
