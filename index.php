<?php
require "config.php";
if(isset($_SESSION['user'])) header("Location: dashboard.php");

$msg = "";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $email = $_POST['email'];
    $pass  = $_POST['password'];
    $q = $conn->query("SELECT * FROM user WHERE email='$email'");
    if($u = $q->fetch_assoc()){
        if(password_verify($pass, $u['password'])){
            $_SESSION['user'] = $u;
            header("Location: dashboard.php"); exit;
        }
    }
    $msg = "Login gagal!";
}
?>
<!doctype html>
<html>
<head>
  <title>Login</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center"><div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h4 class="mb-3">Login</h4>
        <?php if($msg): ?><div class="alert alert-danger"><?=$msg?></div><?php endif;?>
        <form method="post">
          <input name="email" class="form-control mb-2" placeholder="Email">
          <input name="password" type="password" class="form-control mb-2" placeholder="Password">
          <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="mt-2">Belum punya akun? <a href="register.php">Daftar</a></p>
      </div>
    </div>
  </div></div>
</div>
</body>
</html>
