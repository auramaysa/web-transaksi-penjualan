<?php
require 'koneksi.php';
if (!empty($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang = $_POST['password2'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username)) {
        $error = 'Username 3-50 karakter: huruf, angka, titik, atau garis bawah.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $ulang) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($cek, 's', $username);
        mysqli_stmt_execute($cek);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
            $error = 'Username sudah dipakai.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = mysqli_prepare($conn, "INSERT INTO users (nama_lengkap, username, password) VALUES (?,?,?)");
            mysqli_stmt_bind_param($ins, 'sss', $nama, $username, $hash);
            mysqli_stmt_execute($ins);
            header('Location: login.php?daftar=1'); exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - Batagor & Cimol 5K</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrap">
  <div class="card auth-card p-4">
    <div class="text-center mb-3">
      <div class="auth-brand">Buat akun kasir</div>
      <div class="text-secondary">Batagor &amp; Cimol 5K</div>
    </div>
    <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <div class="mb-3"><label class="form-label fw-semibold" for="nama_lengkap">Nama lengkap</label>
        <input class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?= e($_POST['nama_lengkap'] ?? '') ?>" required autofocus></div>
      <div class="mb-3"><label class="form-label fw-semibold" for="username">Username</label>
        <input class="form-control" id="username" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></div>
      <div class="mb-3"><label class="form-label fw-semibold" for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" required></div>
      <div class="mb-3"><label class="form-label fw-semibold" for="password2">Ulangi password</label>
        <input type="password" class="form-control" id="password2" name="password2" required></div>
      <button class="btn btn-pink w-100 py-2">Daftar</button>
    </form>
    <p class="text-center mt-3 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>
</div>
</body>
</html>