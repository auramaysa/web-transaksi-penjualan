<?php
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$notif = "";
$alert = "success";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_transaksi'])) {
    $nama_menu     =$_POST['nama_menu'] ?? 'Batagor';
    $qty           = (int)($_POST['qty'] ?? 0);
    $level_pedas   =$_POST['level_pedas'] ?? 'Sedang';
    $uang_diterima = (int)($_POST['uang_diterima'] ?? 0);
    $id_user       = (int)$_SESSION['user_id'];

    if (!in_array($nama_menu, ['Batagor', 'Cimol'], true)) {$nama_menu = 'Batagor';
    }

    $harga_satuan = HARGA_PATOKAN;
    $total_bayar  = $qty * $harga_satuan;

    // Cek stok menu
    $cek_stok = mysqli_prepare($conn, "SELECT stok FROM menu WHERE nama_menu = ?");
    mysqli_stmt_bind_param($cek_stok, "s", $nama_menu);
    mysqli_stmt_execute($cek_stok);
    $res_stok = mysqli_stmt_get_result($cek_stok);
    $data_menu = mysqli_fetch_assoc($res_stok);
    mysqli_stmt_close($cek_stok);

    $stok_tersedia = $data_menu ? (int)$data_menu['stok'] : 0;

    if ($qty < 1) {$alert = "danger";
        $notif = "Jumlah porsi minimal 1.";
    } elseif ($qty > $stok_tersedia) {$alert = "danger";
        $notif = "Stok {$nama_menu} tidak mencukupi (tersedia: {$stok_tersedia} porsi).";
    } elseif ($uang_diterima < $total_bayar) {$alert = "danger";
        $notif = "Uang diterima kurang dari total " . rupiah($total_bayar) . ".";
    } else {
        $kembalian = $uang_diterima -$total_bayar;
        $no_nota   = "BC5K-" . date("YmdHis") . "-" . rand(10, 99);

        $ins = mysqli_prepare($conn,
            "INSERT INTO transaksi (no_nota, nama_menu, harga_satuan, qty, total_bayar, uang_diterima, kembalian, level_pedas, id_user)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param(
            $ins,
            "ssiiiiisi",
            $no_nota,
            $nama_menu,$harga_satuan,
            $qty,$total_bayar,
            $uang_diterima,$kembalian,
            $level_pedas,$id_user
        );

        if (mysqli_stmt_execute($ins)) {
            $upd_stok = mysqli_prepare($conn, "UPDATE menu SET stok = stok - ? WHERE nama_menu = ?");
            mysqli_stmt_bind_param($upd_stok, "is", $qty,$nama_menu);
            mysqli_stmt_execute($upd_stok);
            mysqli_stmt_close($upd_stok);

            $notif = "Transaksi {$no_nota} tersimpan: {$qty}x {$nama_menu} (" . rupiah($total_bayar) . ") \vert{} Kembalian: " . rupiah($kembalian);
        } else {
            $alert = "danger";
            $notif = "Gagal menyimpan transaksi.";
        }
        mysqli_stmt_close($ins);
    }
}

$today = date('Y-m-d');
$stmt_hari = mysqli_prepare($conn,
    "SELECT
        COALESCE(SUM(total_bayar), 0) AS omzet,
        COALESCE(SUM(qty), 0) AS porsi,
        COALESCE(SUM(CASE WHEN nama_menu = 'Batagor' THEN qty ELSE 0 END), 0) AS batagor,
        COALESCE(SUM(CASE WHEN nama_menu = 'Cimol' THEN qty ELSE 0 END), 0) AS cimol
     FROM transaksi WHERE DATE(tanggal) = ?"
);
mysqli_stmt_bind_param($stmt_hari, "s", $today);
mysqli_stmt_execute($stmt_hari);
$hari_ini = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_hari));
mysqli_stmt_close($stmt_hari);

$stok_list = [];
$q_stok = mysqli_query($conn, "SELECT nama_menu, stok FROM menu WHERE nama_menu IN ('Batagor', 'Cimol')");
while ($s = mysqli_fetch_assoc($q_stok)) {$stok_list[$s['nama_menu']] = (int)$s['stok'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - Batagor & Cimol 5K</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="index.php">Batagor & Cimol 5K</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link active" href="index.php">Kasir</a>
            <a class="nav-link" href="produk.php">Produk & Stok</a>
            <a class="nav-link" href="laporan.php">Laporan</a>
        </div>
        <span class="navbar-text text-white small me-3"><?= htmlspecialchars($_SESSION['nama']); ?></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container pb-5">
    <?php if ($notif !== ""): ?>
        <div class="alert alert-<?= $alert; ?> py-2 small"><?= htmlspecialchars($notif); ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning">
                <div class="card-body">
                    <div class="small fw-semibold">Omzet Hari Ini</div>
                    <h3 class="fw-bold mb-0"><?= rupiah($hari_ini['omzet']); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Porsi Terjual Hari Ini</div>
                    <h3 class="fw-bold mb-0"><?= (int)$hari_ini['porsi']; ?> Porsi</h3>
                    <div class="small text-muted">Batagor: <?= (int)$hari_ini['batagor']; ?> &bull; Cimol: <?= (int)$hari_ini['cimol']; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Sisa Stok Saat Ini</div>
                    <div class="fw-bold mt-1">
                        Batagor: <?= $stok_list['Batagor'] ?? 0; ?> &bull; Cimol: <?=$stok_list['Cimol'] ?? 0; ?>
                    </div>
                    <div class="small text-muted">Patokan harga: Rp 5.000 / porsi</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Input Transaksi Penjualan</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Menu</label>
                            <select name="nama_menu" class="form-select" required>
                                <option value="Batagor">Batagor (Rp 5.000 - Stok: <?= $stok_list['Batagor'] ?? 0; ?>)</option>
                                <option value="Cimol">Cimol (Rp 5.000 - Stok: <?= $stok_list['Cimol'] ?? 0; ?>)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jumlah Porsi</label>
                            <input type="number" name="qty" id="qty" class="form-control" min="1" value="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Level Pedas</label>
                            <select name="level_pedas" class="form-select">
                                <option value="Tidak Pedas">Tidak Pedas</option>
                                <option value="Sedang" selected>Sedang</option>
                                <option value="Pedas">Pedas</option>
                                <option value="Ekstra Pedas">Ekstra Pedas</option>
                            </select>
                        </div>

                        <div class="p-3 bg-light rounded border mb-3 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">Total Bayar (@ Rp 5.000)</span>
                            <span class="fw-bold fs-5" id="totalText">Rp 5.000</span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Uang Diterima (Rp)</label>
                            <input type="number" name="uang_diterima" id="bayar" class="form-control" min="5000" step="500" value="5000" required>
                            <div class="form-text" id="kembaliText">Kembalian: Rp 0</div>
                        </div>

                        <button type="submit" name="simpan_transaksi" class="btn btn-success w-100 fw-bold">
                            Simpan Transaksi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const HARGA = 5000;
const qtyEl = document.getElementById('qty');
const bayarEl = document.getElementById('bayar');
const totalEl = document.getElementById('totalText');
const kembaliEl = document.getElementById('kembaliText');

function hitung() {
    const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
    const total = qty * HARGA;
    const bayar = parseInt(bayarEl.value, 10) || 0;
    const selisih = bayar - total;

    totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
    if (bayar < total) {
        kembaliEl.textContent = 'Uang kurang Rp ' + (total - bayar).toLocaleString('id-ID');
        kembaliEl.className = 'form-text text-danger fw-semibold';
    } else {
        kembaliEl.textContent = 'Kembalian: Rp ' + selisih.toLocaleString('id-ID');
        kembaliEl.className = 'form-text text-success fw-semibold';
    }
}

qtyEl.addEventListener('input', hitung);
bayarEl.addEventListener('input', hitung);
hitung();
</script>
</body>
</html>