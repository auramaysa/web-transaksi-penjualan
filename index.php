<?php
// index.php - Kasir: input transaksi + dashboard hari ini
require 'koneksi.php';
wajib_login();

$pedas_list  = ['Tidak Pedas', 'Sedang', 'Pedas', 'Extra Pedas'];
$metode_list = ['Tunai', 'QRIS'];

/* ---------- Simpan transaksi ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'simpan') {
    $nama_menu = $_POST['nama_menu'] ?? '';
    $qty = (int)($_POST['qty'] ?? 0);
    $pedas = in_array($_POST['level_pedas'] ?? '', $pedas_list) ? $_POST['level_pedas'] : 'Sedang';
    $metode = in_array($_POST['metode_bayar'] ?? '', $metode_list) ? $_POST['metode_bayar'] : 'Tunai';
    $uang = (int)($_POST['uang_diterima'] ?? 0);

    if (!in_array($nama_menu, ['Batagor', 'Cimol']) || $qty < 1) {
        flash('danger', 'Pilih menu dan isi jumlah porsi minimal 1.');
        header('Location: index.php'); exit;
    }

    mysqli_begin_transaction($conn);
    try {
        $s = mysqli_prepare($conn, "SELECT harga, stok FROM menu WHERE nama_menu = ? FOR UPDATE");
        mysqli_stmt_bind_param($s, 's', $nama_menu);
        mysqli_stmt_execute($s);
        $m = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
        if (!$m) throw new Exception('Menu belum ada di tabel menu.');
        if ($m['stok'] < $qty) throw new Exception("Stok $nama_menu tidak cukup (sisa {$m['stok']}).");

        $harga = (int)$m['harga'];
        $total = $harga * $qty;
        if ($metode === 'QRIS') { $uang = $total; }   // QRIS selalu dibayar pas
        if ($uang < $total) throw new Exception('Uang diterima kurang dari total bayar.');
        $kembalian = $uang - $total;
        $no_nota = 'NT' . date('ymdHis') . rand(10, 99);
        $uid = (int)$_SESSION['user_id'];

        $i = mysqli_prepare($conn, "INSERT INTO transaksi
            (no_nota, tanggal, nama_menu, harga_satuan, qty, total_bayar, uang_diterima, kembalian, level_pedas, metode_bayar, id_user)
            VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($i, 'ssiiiiissi', $no_nota, $nama_menu, $harga, $qty, $total, $uang, $kembalian, $pedas, $metode, $uid);
        mysqli_stmt_execute($i);
        $id_baru = mysqli_insert_id($conn);

        $u = mysqli_prepare($conn, "UPDATE menu SET stok = stok - ? WHERE nama_menu = ?");
        mysqli_stmt_bind_param($u, 'is', $qty, $nama_menu);
        mysqli_stmt_execute($u);

        mysqli_commit($conn);
        $pesan = "Transaksi $no_nota tersimpan ($metode).";
        if ($metode === 'Tunai') $pesan .= ' Kembalian ' . rupiah($kembalian) . '.';
        flash('success', $pesan);
        $_SESSION['nota_terakhir'] = $id_baru;
    } catch (Exception $ex) {
        mysqli_rollback($conn);
        flash('danger', $ex->getMessage());
    }
    header('Location: index.php'); exit;
}

/* ---------- Hapus transaksi (stok dikembalikan) ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $id = (int)$_POST['id'];
    mysqli_begin_transaction($conn);
    $s = mysqli_prepare($conn, "SELECT nama_menu, qty FROM transaksi WHERE id = ?");
    mysqli_stmt_bind_param($s, 'i', $id);
    mysqli_stmt_execute($s);
    $t = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    if ($t) {
        $u = mysqli_prepare($conn, "UPDATE menu SET stok = stok + ? WHERE nama_menu = ?");
        mysqli_stmt_bind_param($u, 'is', $t['qty'], $t['nama_menu']);
        mysqli_stmt_execute($u);
        $d = mysqli_prepare($conn, "DELETE FROM transaksi WHERE id = ?");
        mysqli_stmt_bind_param($d, 'i', $id);
        mysqli_stmt_execute($d);
        mysqli_commit($conn);
        flash('success', 'Transaksi dihapus dan stok dikembalikan.');
    } else {
        mysqli_rollback($conn);
    }
    header('Location: index.php'); exit;
}

/* ---------- Data tampilan ---------- */
$menu = [];
$r = mysqli_query($conn, "SELECT nama_menu, harga, stok FROM menu");
while ($row = mysqli_fetch_assoc($r)) $menu[$row['nama_menu']] = $row;

$omzet = 0; $porsi = ['Batagor' => 0, 'Cimol' => 0];
$r = mysqli_query($conn, "SELECT nama_menu, SUM(qty) q, SUM(total_bayar) t FROM transaksi WHERE DATE(tanggal) = CURDATE() GROUP BY nama_menu");
while ($row = mysqli_fetch_assoc($r)) { $porsi[$row['nama_menu']] = (int)$row['q']; $omzet += (int)$row['t']; }
$total_porsi = array_sum($porsi);

$riwayat = mysqli_query($conn, "SELECT * FROM transaksi WHERE DATE(tanggal) = CURDATE() ORDER BY id DESC LIMIT 15");

$judul = 'Kasir - Bacim AA Fahmi uyy</h2';
$harga_js = [];
foreach ($menu as $k => $v) $harga_js[$k] = ['harga' => (int)$v['harga'], 'stok' => (int)$v['stok']];

require 'header.php';
?>
<?php if (!empty($_SESSION['nota_terakhir'])): $nt = (int)$_SESSION['nota_terakhir']; unset($_SESSION['nota_terakhir']); ?>
  <div class="mb-3"><a class="btn btn-sm btn-outline-pink" href="nota.php?id=<?= $nt ?>" target="_blank">Cetak nota terakhir</a></div>
<?php endif; ?>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="card stat stat-utama h-100"><div class="card-body">
    <div class="label">Omzet hari ini</div><div class="angka"><?= rupiah($omzet) ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat h-100"><div class="card-body">
    <div class="label">Porsi terjual hari ini</div><div class="angka"><?= $total_porsi ?> porsi</div>
    <div class="label">Batagor: <?= $porsi['Batagor'] ?> &middot; Cimol: <?= $porsi['Cimol'] ?></div></div></div></div>
  <div class="col-md-4"><div class="card stat h-100"><div class="card-body">
    <div class="label">Sisa stok saat ini</div>
    <div class="fw-bold fs-5">Batagor: <?= $menu['Batagor']['stok'] ?? 0 ?> &middot; Cimol: <?= $menu['Cimol']['stok'] ?? 0 ?></div>
    <div class="label">Patokan harga: Rp 5.000 / porsi</div></div></div></div>
</div>

<div class="row justify-content-center mb-4"><div class="col-lg-7">
<div class="card">
  <div class="card-header">Input Transaksi Penjualan</div>
  <div class="card-body">
    <form method="post" id="formTrx">
      <input type="hidden" name="aksi" value="simpan">
      <div class="mb-3"><label class="form-label fw-semibold" for="nama_menu">Menu</label>
        <select class="form-select" name="nama_menu" id="nama_menu">
          <?php foreach ($menu as $k => $v): ?>
            <option value="<?= e($k) ?>"><?= e($k) ?> (<?= rupiah($v['harga']) ?> - Stok: <?= (int)$v['stok'] ?>)</option>
          <?php endforeach; ?>
        </select></div>
      <div class="mb-3"><label class="form-label fw-semibold" for="qty">Jumlah porsi</label>
        <input type="number" class="form-control" name="qty" id="qty" value="1" min="1" required></div>
      <div class="mb-3"><label class="form-label fw-semibold" for="level_pedas">Level pedas</label>
        <select class="form-select" name="level_pedas" id="level_pedas">
          <?php foreach ($pedas_list as $p): ?><option <?= $p==='Sedang'?'selected':'' ?>><?= $p ?></option><?php endforeach; ?>
        </select></div>

      <div class="mb-3">
        <label class="form-label fw-semibold d-block">Metode pembayaran</label>
        <div class="btn-group w-100" role="group" aria-label="Metode pembayaran">
          <input type="radio" class="btn-check" name="metode_bayar" id="mTunai" value="Tunai" checked>
          <label class="btn btn-outline-pink" for="mTunai">Tunai</label>
          <input type="radio" class="btn-check" name="metode_bayar" id="mQris" value="QRIS">
          <label class="btn btn-outline-pink" for="mQris">QRIS</label>
        </div>
      </div>

      <div class="total-box d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold">Total bayar <span class="text-secondary fw-normal" id="infoHarga"></span></span>
        <span class="nilai" id="totalTampil">Rp 0</span></div>

      <div id="blokTunai">
        <div class="mb-2"><label class="form-label fw-semibold" for="uang">Uang diterima (Rp)</label>
          <input type="number" class="form-control" name="uang_diterima" id="uang" min="0" required></div>
        <div class="d-flex flex-wrap gap-2 mb-3">
          <button type="button" class="btn btn-sm btn-outline-pink" id="uangPas">Uang pas</button>
          <button type="button" class="btn btn-sm btn-outline-pink uang-cepat" data-n="10000">10.000</button>
          <button type="button" class="btn btn-sm btn-outline-pink uang-cepat" data-n="20000">20.000</button>
          <button type="button" class="btn btn-sm btn-outline-pink uang-cepat" data-n="50000">50.000</button>
        </div>
        <div class="d-flex justify-content-between mb-3"><span class="fw-semibold">Kembalian</span>
          <span class="fw-bold" id="kembalianTampil">Rp 0</span></div>
      </div>

      <div id="blokQris" class="d-none text-center mb-3">
        <div class="total-box">
          <div class="fw-semibold mb-2">Scan QRIS untuk membayar</div>
          <img src="assets/qris.png" alt="Kode QRIS" class="img-fluid" style="max-width:220px"
               onerror="this.style.display='none';document.getElementById('qrisInfo').classList.remove('d-none')">
          <div id="qrisInfo" class="d-none text-secondary small">Taruh gambar QRIS toko di <code>assets/qris.png</code></div>
          <div class="fw-bold mt-2" id="qrisTotal"></div>
          <div class="text-secondary small">Setelah pembayaran masuk, klik Simpan transaksi.</div>
        </div>
      </div>

      <button class="btn btn-pink w-100 py-2">Simpan transaksi</button>
    </form>
  </div>
</div></div></div>

<div class="card">
  <div class="card-header">Transaksi hari ini</div>
  <div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>No. nota</th><th>Jam</th><th>Menu</th><th>Pedas</th><th>Metode</th><th class="text-end">Qty</th><th class="text-end">Total</th><th class="text-end">Kembali</th><th class="no-print"></th></tr></thead>
    <tbody>
    <?php if (mysqli_num_rows($riwayat) === 0): ?>
      <tr><td colspan="9" class="text-center text-secondary py-4">Belum ada transaksi hari ini. Isi form di atas untuk mencatat penjualan pertama.</td></tr>
    <?php endif; while ($t = mysqli_fetch_assoc($riwayat)): ?>
      <tr>
        <td><?= e($t['no_nota']) ?></td>
        <td><?= date('H:i', strtotime($t['tanggal'])) ?></td>
        <td><span class="badge <?= $t['nama_menu']==='Batagor'?'badge-butter':'badge-pink' ?>"><?= e($t['nama_menu']) ?></span></td>
        <td><?= e($t['level_pedas']) ?></td>
        <td><span class="badge <?= ($t['metode_bayar'] ?? 'Tunai')==='QRIS' ? 'badge-butter' : 'badge-pink' ?>"><?= e($t['metode_bayar'] ?? 'Tunai') ?></span></td>
        <td class="text-end"><?= (int)$t['qty'] ?></td>
        <td class="text-end"><?= rupiah($t['total_bayar']) ?></td>
        <td class="text-end"><?= rupiah($t['kembalian']) ?></td>
        <td class="text-end text-nowrap no-print">
          <a class="btn btn-sm btn-outline-pink" href="nota.php?id=<?= (int)$t['id'] ?>" target="_blank">Nota</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
            <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody></table></div>
</div>

<script>
const DATA = <?= json_encode($harga_js) ?>;
const $ = id => document.getElementById(id);
const rp = n => 'Rp ' + (n||0).toLocaleString('id-ID');
let total = 0;
const metode = () => document.querySelector('input[name="metode_bayar"]:checked').value;

function hitung(){
  const m = DATA[$('nama_menu').value] || {harga:5000, stok:0};
  const qty = Math.max(parseInt($('qty').value)||0, 0);
  total = m.harga * qty;
  $('qty').max = m.stok;
  $('infoHarga').textContent = '(@ ' + rp(m.harga) + ')';
  $('totalTampil').textContent = rp(total);
  $('qrisTotal').textContent = rp(total);

  const qris = metode() === 'QRIS';
  $('blokTunai').classList.toggle('d-none', qris);
  $('blokQris').classList.toggle('d-none', !qris);
  $('uang').required = !qris;

  const uang = parseInt($('uang').value)||0;
  $('kembalianTampil').textContent = uang >= total ? rp(uang-total) : 'Uang kurang';
}
['nama_menu','qty','uang'].forEach(i => $(i).addEventListener('input', hitung));
document.querySelectorAll('input[name="metode_bayar"]').forEach(r => r.addEventListener('change', hitung));
$('uangPas').onclick = () => { $('uang').value = total; hitung(); };
document.querySelectorAll('.uang-cepat').forEach(b => b.onclick = () => { $('uang').value = b.dataset.n; hitung(); });
hitung();
</script>
<?php require 'footer.php'; ?>