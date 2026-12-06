<?php
require 'koneksi.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = mysqli_prepare($conn, "SELECT id, nama_lengkap, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['nama_lengkap'] = $u['nama_lengkap'];
        header('Location: index.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - Batagor & Cimol 5K</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
  <div class="card auth-card p-4">
    <div class="text-center mb-3">
      <div class="auth-brand">Batagor &amp; Cimol 5K</div>
      <div class="text-secondary">Masuk untuk mencatat penjualan</div>
    </div>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <?php if (isset($_GET['daftar'])): ?><div class="alert alert-success py-2">Akun dibuat. Silakan masuk.</div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label fw-semibold" for="username">Username</label>
        <input class="form-control" id="username" name="username" required autofocus></div>
      <div class="mb-3"><label class="form-label fw-semibold" for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required></div>
      <button class="btn btn-pink w-100 py-2">Masuk</button>
    </form>
    <p class="text-center mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar</a></p>
  </div>
</div>
</body>
</html>