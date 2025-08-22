<?php
require 'config.php';   // koneksi + session_start()

$err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $pass  = $_POST['password'];

    // ambil user berdasarkan email
    $stmt = $conn->prepare("SELECT user_id, nama, email, password FROM user WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        // cek password
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user'] = [
                'user_id'    => $row['user_id'],
                'nama'  => $row['nama'],
                'email' => $row['email']
            ];
            header("Location: dashboard.php");
            exit;
        } else {
            $err = "Email atau password salah.";
        }
    } else {
        $err = "Email atau password salah.";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login - Tagihan Rumah Tangga</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4 shadow-sm">
        <h4 class="mb-3 text-center">Login</h4>
        <?php if ($err): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label>Email</label>
            <input required name="email" type="email" class="form-control" placeholder="Email">
          </div>
          <div class="mb-3">
            <label>Password</label>
            <input required name="password" type="password" class="form-control" placeholder="Password">
          </div>
          <button class="btn btn-primary w-100">Login</button>
        </form>
        <p class="mt-3 text-center">
          Belum punya akun? <a href="register.php">Daftar</a>
        </p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
