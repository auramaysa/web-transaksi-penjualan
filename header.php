<?php
// header.php - navbar & pembuka halaman (dipakai setelah login)
$halaman = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Batagor & Cimol 5K') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-md navbar-pink">
  <div class="container">
    <a class="navbar-brand" href="index.php">Batagor &amp; Cimol 5K</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= $halaman=='index.php'?'active':'' ?>" href="index.php">Kasir</a></li>
        <li class="nav-item"><a class="nav-link <?= $halaman=='produk.php'?'active':'' ?>" href="produk.php">Produk &amp; Stok</a></li>
        <li class="nav-item"><a class="nav-link <?= $halaman=='laporan.php'?'active':'' ?>" href="laporan.php">Laporan</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <span class="nama-user"><?= e($_SESSION['nama_lengkap'] ?? '') ?></span>
        <a href="logout.php" class="btn btn-sm btn-outline-pink">Logout</a>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if (!empty($_SESSION['flash'])): [$t,$p] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert alert-<?= $t ?> alert-dismissible fade show" role="alert">
    <?= e($p) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
<?php endif; ?>