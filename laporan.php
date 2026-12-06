<?php
// laporan.php - laporan penjualan per periode
require 'koneksi.php';
wajib_login();

$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari))   $dari = date('Y-m-01');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) $sampai = date('Y-m-d');

function ambil($conn, $sql, $dari, $sampai) {
    $s = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($s, 'ss', $dari, $sampai);
    mysqli_stmt_execute($s);
    return mysqli_stmt_get_result($s);
}
$where = "WHERE DATE(tanggal) BETWEEN ? AND ?";

$sum = mysqli_fetch_assoc(ambil($conn, "SELECT COUNT(*) trx, COALESCE(SUM(qty),0) porsi, COALESCE(SUM(total_bayar),0) omzet FROM transaksi $where", $dari, $sampai));
$per_menu = ambil($conn, "SELECT nama_menu, SUM(qty) porsi, SUM(total_bayar) omzet FROM transaksi $where GROUP BY nama_menu", $dari, $sampai);
$per_pedas = ambil($conn, "SELECT level_pedas, SUM(qty) porsi FROM transaksi $where GROUP BY level_pedas ORDER BY porsi DESC", $dari, $sampai);
$per_metode = ambil($conn, "SELECT metode_bayar, COUNT(*) trx, SUM(total_bayar) omzet FROM transaksi $where GROUP BY metode_bayar", $dari, $sampai);
$per_hari = ambil($conn, "SELECT DATE(tanggal) hari, SUM(qty) porsi, SUM(total_bayar) omzet FROM transaksi $where GROUP BY DATE(tanggal) ORDER BY hari DESC", $dari, $sampai);
$detail = ambil($conn, "SELECT t.*, u.nama_lengkap FROM transaksi t LEFT JOIN users u ON u.id = t.id_user $where ORDER BY t.tanggal DESC", $dari, $sampai);

$judul = 'Laporan Penjualan';
require 'header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h4 class="fw-bold mb-0">Laporan Penjualan</h4>
  <form class="d-flex flex-wrap gap-2 align-items-end no-print" method="get">
    <div><label class="form-label small mb-0" for="dari">Dari</label><input type="date" id="dari" name="dari" class="form-control" value="<?= e($dari) ?>"></div>
    <div><label class="form-label small mb-0" for="sampai">Sampai</label><input type="date" id="sampai" name="sampai" class="form-control" value="<?= e($sampai) ?>"></div>
    <button class="btn btn-pink">Tampilkan</button>
    <button type="button" class="btn btn-outline-pink" onclick="window.print()">Cetak</button>
  </form>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card stat stat-utama h-100"><div class="card-body"><div class="label">Total omzet</div><div class="angka"><?= rupiah($sum['omzet']) ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat h-100"><div class="card-body"><div class="label">Porsi terjual</div><div class="angka"><?= (int)$sum['porsi'] ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat h-100"><div class="card-body"><div class="label">Jumlah transaksi</div><div class="angka"><?= (int)$sum['trx'] ?></div></div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-header">Per menu</div>
    <table class="table mb-0"><thead><tr><th>Menu</th><th class="text-end">Porsi</th><th class="text-end">Omzet</th></tr></thead><tbody>
    <?php while ($r = mysqli_fetch_assoc($per_menu)): ?>
      <tr><td><?= e($r['nama_menu']) ?></td><td class="text-end"><?= (int)$r['porsi'] ?></td><td class="text-end"><?= rupiah($r['omzet']) ?></td></tr>
    <?php endwhile; ?></tbody></table></div></div>
  <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-header">Per metode bayar</div>
    <table class="table mb-0"><thead><tr><th>Metode</th><th class="text-end">Trx</th><th class="text-end">Omzet</th></tr></thead><tbody>
    <?php while ($r = mysqli_fetch_assoc($per_metode)): ?>
      <tr><td><?= e($r['metode_bayar']) ?></td><td class="text-end"><?= (int)$r['trx'] ?></td><td class="text-end"><?= rupiah($r['omzet']) ?></td></tr>
    <?php endwhile; ?></tbody></table></div></div>
  <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-header">Level pedas favorit</div>
    <table class="table mb-0"><thead><tr><th>Level</th><th class="text-end">Porsi</th></tr></thead><tbody>
    <?php while ($r = mysqli_fetch_assoc($per_pedas)): ?>
      <tr><td><?= e($r['level_pedas']) ?></td><td class="text-end"><?= (int)$r['porsi'] ?></td></tr>
    <?php endwhile; ?></tbody></table></div></div>
  <div class="col-md-6 col-xl-3"><div class="card h-100"><div class="card-header">Per hari</div>
    <table class="table mb-0"><thead><tr><th>Tanggal</th><th class="text-end">Porsi</th><th class="text-end">Omzet</th></tr></thead><tbody>
    <?php while ($r = mysqli_fetch_assoc($per_hari)): ?>
      <tr><td><?= date('d/m/Y', strtotime($r['hari'])) ?></td><td class="text-end"><?= (int)$r['porsi'] ?></td><td class="text-end"><?= rupiah($r['omzet']) ?></td></tr>
    <?php endwhile; ?></tbody></table></div></div>
</div>

<div class="card"><div class="card-header">Rincian transaksi</div>
  <div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>No. nota</th><th>Waktu</th><th>Menu</th><th>Pedas</th><th>Metode</th><th class="text-end">Qty</th><th class="text-end">Total</th><th>Kasir</th></tr></thead><tbody>
    <?php if (mysqli_num_rows($detail) === 0): ?><tr><td colspan="8" class="text-center text-secondary py-4">Tidak ada transaksi pada periode ini.</td></tr><?php endif;
    while ($t = mysqli_fetch_assoc($detail)): ?>
      <tr><td><?= e($t['no_nota']) ?></td><td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td><td><?= e($t['nama_menu']) ?></td>
      <td><?= e($t['level_pedas']) ?></td><td><?= e($t['metode_bayar'] ?? 'Tunai') ?></td><td class="text-end"><?= (int)$t['qty'] ?></td><td class="text-end"><?= rupiah($t['total_bayar']) ?></td><td><?= e($t['nama_lengkap'] ?? '-') ?></td></tr>
    <?php endwhile; ?></tbody></table></div></div>
<?php require 'footer.php'; ?>