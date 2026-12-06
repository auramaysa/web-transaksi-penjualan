<?php
require 'koneksi.php';
wajib_login();
$id = (int)($_GET['id'] ?? 0);
$s = mysqli_prepare($conn, "SELECT t.*, u.nama_lengkap FROM transaksi t LEFT JOIN users u ON u.id = t.id_user WHERE t.id = ?");
mysqli_stmt_bind_param($s, 'i', $id);
mysqli_stmt_execute($s);
$t = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$t) { die('Nota tidak ditemukan.'); }
$metode = $t['metode_bayar'] ?? 'Tunai';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Nota <?= e($t['no_nota']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700;800&display=swap" rel="stylesheet">
<style>
body{font-family:'Nunito',sans-serif;background:#fff5f8;color:#4a2a38;display:flex;justify-content:center;padding:20px}
.nota{background:#fff;width:300px;padding:20px;border:2px dashed #f9b4ca;border-radius:12px}
h1{font-size:1.2rem;text-align:center;margin:0;color:#c2557d}
.c{text-align:center;font-size:.8rem;color:#8a6574;margin-bottom:10px}
.r{display:flex;justify-content:space-between;margin:4px 0;font-size:.9rem}
hr{border:0;border-top:1px dashed #f9b4ca;margin:10px 0}
.b{font-weight:800}
button{margin-top:14px;width:100%;padding:8px;border:0;border-radius:8px;background:#f08fb0;color:#fff;font-weight:700;cursor:pointer}
@media print{button{display:none}body{background:#fff}}
</style></head><body>
<div class="nota">
  <h1>Batagor &amp; Cimol 5K</h1>
  <div class="c"><?= e($t['no_nota']) ?><br><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?><br>Kasir: <?= e($t['nama_lengkap'] ?? '-') ?></div>
  <hr>
  <div class="r"><span><?= e($t['nama_menu']) ?> x<?= (int)$t['qty'] ?></span><span><?= rupiah($t['harga_satuan'] * $t['qty']) ?></span></div>
  <div class="r"><span>Level pedas</span><span><?= e($t['level_pedas']) ?></span></div>
  <div class="r"><span>Metode bayar</span><span><?= e($metode) ?></span></div>
  <hr>
  <div class="r b"><span>Total</span><span><?= rupiah($t['total_bayar']) ?></span></div>
  <?php if ($metode === 'Tunai'): ?>
    <div class="r"><span>Tunai</span><span><?= rupiah($t['uang_diterima']) ?></span></div>
    <div class="r"><span>Kembali</span><span><?= rupiah($t['kembalian']) ?></span></div>
  <?php else: ?>
    <div class="r"><span>Dibayar via QRIS</span><span><?= rupiah($t['total_bayar']) ?></span></div>
  <?php endif; ?>
  <hr><div class="c">Terima kasih, selamat menikmati!</div>
  <button onclick="window.print()">Cetak nota</button>
</div></body></html>