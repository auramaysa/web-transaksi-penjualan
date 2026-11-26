<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-d');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

$stmt = mysqli_prepare(
    $conn,
    "SELECT t.*, u.nama_lengkap AS kasir
     FROM transaksi t
     LEFT JOIN users u ON t.id_user = u.id
     WHERE DATE(t.tanggal) BETWEEN ? AND ?
     ORDER BY t.tanggal DESC, t.id DESC"
);
mysqli_stmt_bind_param($stmt, "ss", $tgl_awal, $tgl_akhir);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$rows = [];
$total_omzet = 0;
$total_batagor = 0;
$total_cimol = 0;

while ($r = mysqli_fetch_assoc($result)) {
    $rows[] = $r;
    $total_omzet += (int)$r['total_bayar'];
    if ($r['nama_menu'] === 'Batagor') {
        $total_batagor += (int)$r['qty'];
    } elseif ($r['nama_menu'] === 'Cimol') {
        $total_cimol += (int)$r['qty'];
    }
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Batagor & Cimol 5K</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 no-print">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="index.php">Batagor & Cimol 5K</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="index.php">Kasir</a>
            <a class="nav-link" href="produk.php">Produk & Stok</a>
            <a class="nav-link active" href="laporan.php">Laporan</a>
        </div>
        <span class="navbar-text text-white small me-3"><?= htmlspecialchars($_SESSION['nama']); ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="card border-0 shadow-sm mb-4 no-print">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" value="<?= htmlspecialchars($tgl_awal); ?>" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" value="<?= htmlspecialchars($tgl_akhir); ?>" class="form-control">
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-dark">Tampilkan</button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary">Cetak</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            Laporan Penjualan (<?= htmlspecialchars($tgl_awal); ?> s/d <?= htmlspecialchars($tgl_akhir); ?>)
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle small mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No. Nota</th>
                        <th>Tanggal</th>
                        <th>Menu</th>
                        <th>Pedas</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($rows) > 0): ?>
                        <?php foreach ($rows as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['no_nota']); ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                                <td><?= htmlspecialchars($row['nama_menu']); ?></td>
                                <td><?= htmlspecialchars($row['level_pedas']); ?></td>
                                <td><?= (int)$row['qty']; ?></td>
                                <td><?= rupiah($row['harga_satuan']); ?></td>
                                <td class="fw-bold"><?= rupiah($row['total_bayar']); ?></td>
                                <td><?= htmlspecialchars($row['kasir'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="table-warning fw-bold">
                        <td colspan="4" class="text-end">
                            Total Porsi: Batagor <?= $total_batagor; ?> &bull; Cimol <?= $total_cimol; ?>
                        </td>
                        <td><?= $total_batagor + $total_cimol; ?></td>
                        <td class="text-end">Omzet</td>
                        <td colspan="2"><?= rupiah($total_omzet); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</body>
</html>