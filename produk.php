<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$notif = "";

// Pastikan menu Batagor dan Cimol ada dengan harga patokan Rp 5.000
foreach (['Batagor', 'Cimol'] as $m) {
    $cek = mysqli_prepare($conn, "SELECT id FROM menu WHERE nama_menu = ?");
    mysqli_stmt_bind_param($cek, "s", $m);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);
    if (mysqli_stmt_num_rows($cek) === 0) {
        $ins = mysqli_prepare($conn, "INSERT INTO menu (nama_menu, harga, stok) VALUES (?, ?, 0)");
        $harga_tetap = HARGA_PATOKAN;
        mysqli_stmt_bind_param($ins, "si", $m,$harga_tetap);
        mysqli_stmt_execute($ins);
        mysqli_stmt_close($ins);
    } else {
        $upd = mysqli_prepare($conn, "UPDATE menu SET harga = ? WHERE nama_menu = ?");
        $harga_tetap = HARGA_PATOKAN;
        mysqli_stmt_bind_param($upd, "is", $harga_tetap,$m);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);
    }
    mysqli_stmt_close($cek);
}

// Update stok menu Batagor / Cimol
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stok'])) {$id_menu = (int)($_POST['id_menu'] ?? 0);$stok    = max(0, (int)($_POST['stok'] ?? 0));$harga   = HARGA_PATOKAN;

    $stmt = mysqli_prepare($conn, "UPDATE menu SET stok = ?, harga = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "iii", $stok, $harga,$id_menu);
    if (mysqli_stmt_execute($stmt)) {
        $notif = "Stok berhasil diperbarui (Harga patokan tetap Rp 5.000).";
    }
    mysqli_stmt_close($stmt);
}

$menus = mysqli_query($conn, "SELECT * FROM menu WHERE nama_menu IN ('Batagor', 'Cimol') ORDER BY nama_menu ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk / Stok - Batagor & Cimol 5K</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="index.php">Batagor & Cimol 5K</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="index.php">Kasir</a>
            <a class="nav-link active" href="produk.php">Produk & Stok</a>
            <a class="nav-link" href="laporan.php">Laporan</a>
        </div>
        <span class="navbar-text text-white small me-3"><?= htmlspecialchars($_SESSION['nama']); ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container">
    <?php if ($notif !== ""): ?>
        <div class="alert alert-success py-2 small"><?= htmlspecialchars($notif); ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Daftar Menu (Patokan Harga Semua Rp 5.000)</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Menu</th>
                        <th>Harga Patokan</th>
                        <th width="220">Atur Stok Porsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($menus)): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($row['nama_menu']); ?></td>
                            <td><?= rupiah(HARGA_PATOKAN); ?></td>
                            <td>
                                <form method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="id_menu" value="<?= (int)$row['id']; ?>">
                                    <input type="number" name="stok" value="<?= (int)$row['stok']; ?>" min="0" class="form-control form-control-sm" required>
                                    <button type="submit" name="update_stok" class="btn btn-warning btn-sm fw-bold">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>