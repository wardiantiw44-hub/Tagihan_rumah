<?php
require "config.php";
$msg = "";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $nama = $_POST['nama']; $email = $_POST['email']; $alamat = $_POST['alamat'];
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
    if($conn->query("INSERT INTO user(nama,email,password,alamat) VALUES('$nama','$email','$pass','$alamat')")){
        header("Location: index.php"); exit;
    } else $msg="Gagal daftar!";
}
?>
<!doctype html>
<html>
<head><title>Register</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center"><div class="col-md-5">
    <div class="card"><div class="card-body">
      <h4>Registrasi</h4>
      <?php if($msg): ?><div class="alert alert-danger"><?=$msg?></div><?php endif;?>
      <form method="post">
        <input name="nama" class="form-control mb-2" placeholder="Nama">
        <input name="email" class="form-control mb-2" placeholder="Email">
        <input name="password" type="password" class="form-control mb-2" placeholder="Password">
        <textarea name="alamat" class="form-control mb-2" placeholder="Alamat"></textarea>
        <button class="btn btn-success w-100">Daftar</button>
      </form>
    </div></div>
  </div></div>
</div>
</body>
</html>
