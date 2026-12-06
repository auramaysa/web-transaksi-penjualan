<?php
// produk.php - kelola stok (harga dipatok Rp 5.000)
require 'koneksi.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_menu'] ?? '';
    $aksi = $_POST['aksi'] ?? '';
    $jumlah = (int)($_POST['jumlah'] ?? 0);
    if (in_array($nama, ['Batagor', 'Cimol']) && $jumlah >= 0) {
        if ($aksi === 'tambah') {
            $q = mysqli_prepare($conn, "UPDATE menu SET stok = stok + ? WHERE nama_menu = ?");
            flash('success', "Stok $nama bertambah $jumlah porsi.");
        } else {
            $q = mysqli_prepare($conn, "UPDATE menu SET stok = ? WHERE nama_menu = ?");
            flash('success', "Stok $nama diatur menjadi $jumlah porsi.");
        }
        mysqli_stmt_bind_param($q, 'is', $jumlah, $nama);
        mysqli_stmt_execute($q);
    } else {
        flash('danger', 'Data tidak valid.');
    }
    header('Location: produk.php'); exit;
}

$menu = mysqli_query($conn, "SELECT m.*, COALESCE((SELECT SUM(qty) FROM transaksi t WHERE t.nama_menu = m.nama_menu),0) AS terjual FROM menu m ORDER BY m.id");
$judul = 'Produk & Stok';
require 'header.php';
?>
<h4 class="fw-bold mb-3">Produk &amp; Stok</h4>
<div class="row g-3">
<?php while ($m = mysqli_fetch_assoc($menu)): ?>
  <div class="col-md-6"><div class="card h-100"><div class="card-body">
    <div class="d-flex justify-content-between align-items-start">
      <div><h5 class="fw-bold mb-0"><?= e($m['nama_menu']) ?></h5><div class="text-secondary"><?= rupiah($m['harga']) ?> / porsi</div></div>
      <span class="badge <?= $m['stok'] <= 10 ? 'bg-danger' : 'badge-pink' ?> fs-6"><?= (int)$m['stok'] ?> porsi</span>
    </div>
    <?php if ($m['stok'] <= 10): ?><div class="text-danger small mt-2">Stok hampir habis, tambah stok.</div><?php endif; ?>
    <div class="text-secondary small mt-2">Total terjual sepanjang waktu: <?= (int)$m['terjual'] ?> porsi</div>
    <hr>
    <form method="post" class="row g-2 align-items-end">
      <input type="hidden" name="nama_menu" value="<?= e($m['nama_menu']) ?>">
      <div class="col-12 col-sm-5"><label class="form-label small fw-semibold">Jumlah porsi</label>
        <input type="number" name="jumlah" min="0" class="form-control" required></div>
      <div class="col-6 col-sm-3"><button name="aksi" value="tambah" class="btn btn-pink w-100">Tambah</button></div>
      <div class="col-6 col-sm-4"><button name="aksi" value="atur" class="btn btn-outline-pink w-100">Atur ulang</button></div>
    </form>
  </div></div></div>
<?php endwhile; ?>
</div>
<?php require 'footer.php'; ?>