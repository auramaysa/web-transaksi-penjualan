# Sistem Pencatatan Transaksi Penjualan Batagor & Cimol

Website pencatatan transaksi penjualan untuk usaha **Batagor Cimol Bandung**, dibuat dengan PHP dan MySQL (MariaDB) sebagai tugas kelompok.

## Identitas Kelompok

| No | Nama | NIM |
|----|------|-----|
| 1 | Erlinda Defanty Nabihah | 264140807111023 |
| 2 | Kanza Labibah Hasna | 264140807111028 |
| 3 | Aura Maysa Islami | 264140807111030 |

## Profil Mitra

| Keterangan | Detail |
|------------|--------|
| Nama Pemilik | Fahmi |
| Nama Usaha | Batagor Cimol Bandung |
| Lokasi | Jl. Cipayung 6-3, Penanggungan, Kec. Klojen, Kota Malang, Jawa Timur 65113 |
| Peta | [Lihat di Google Maps](https://maps.app.goo.gl/8RYkxKW4QDUaFXJY7) |
| Jenis Usaha | Kuliner (Batagor dan Cimol) |
| Lama Usaha | 10 tahun |

## Permasalahan

Selama ini pencatatan penjualan di Batagor Cimol Bandung masih dilakukan secara manual. Hal ini menimbulkan beberapa masalah:

1. **Transaksi penjualan**
   Pencatatan transaksi manual rentan salah hitung, terutama untuk total bayar dan uang kembalian. Catatan juga mudah hilang atau tercecer, dan tidak ada bukti nota yang rapi untuk pembeli.

2. **Produk dan stok**
   Sisa stok batagor dan cimol tidak terpantau secara langsung. Pemilik baru mengetahui stok habis setelah pembeli datang, sehingga penjualan bisa terlewat dan persiapan bahan kurang tepat.

3. **Laporan penjualan**
   Omzet harian atau bulanan harus dihitung ulang dari catatan satu per satu. Pemilik sulit mengetahui menu mana yang paling laku dan level pedas apa yang paling banyak dipesan.

## Solusi

Kami membuat aplikasi web kasir sederhana yang menjawab ketiga permasalahan di atas.

| Permasalahan | Solusi dalam aplikasi |
|--------------|-----------------------|
| Transaksi penjualan | Halaman **Kasir** untuk input transaksi (menu, jumlah porsi, level pedas, uang diterima). Total bayar dan kembalian dihitung otomatis, dan nota bisa dicetak. Harga ditetapkan Rp 5.000 per porsi. |
| Produk dan stok | Halaman **Produk & Stok**. Stok berkurang otomatis setiap ada transaksi, bisa ditambah atau diatur ulang, dan muncul peringatan saat stok hampir habis. |
| Laporan penjualan | Halaman **Laporan** menampilkan omzet, jumlah porsi, rekap per menu, per hari, dan level pedas favorit, dengan filter tanggal dan fitur cetak. |

## Fitur

- Login dan register akun kasir (password disimpan terenkripsi dengan `password_hash`)
- Dashboard ringkasan hari ini: omzet, porsi terjual, dan sisa stok
- Input transaksi dengan perhitungan total dan kembalian otomatis
- Pilihan level pedas: Tidak Pedas, Sedang, Pedas, Extra Pedas
- Validasi stok dan uang diterima
- Hapus transaksi dengan pengembalian stok otomatis
- Cetak nota
- Laporan penjualan per periode
- Tampilan tema pink pastel dan responsif
- Pilihan metode pembayaran: Tunai dan QRIS

## Teknologi

- PHP (MySQLi)
- MySQL / MariaDB
- Bootstrap 5
- XAMPP sebagai server lokal

## Struktur File

- `koneksi.php`: koneksi database dan fungsi bantu
- `login.php`, `register.php`, `logout.php`: autentikasi
- `index.php`: halaman kasir dan dashboard, termasuk pilihan metode pembayaran (Tunai dan QRIS)
- `produk.php`: kelola stok
- `laporan.php`: laporan penjualan, termasuk rekap per metode pembayaran
- `nota.php`: cetak nota
- `header.php`, `footer.php`: kerangka halaman
- `assets/style.css`: tema tampilan
- `assets/qris.png`: gambar QRIS untuk pembayaran non-tunai
- `database.sql`: struktur database
- `kontribusi-*.ts`: catatan kontribusi tiap anggota kelompok

## Cara Menjalankan

1. Install XAMPP, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder proyek ke `C:\xampp\htdocs\`.
3. Buat database dan tabel di MariaDB:

```sql
CREATE DATABASE IF NOT EXISTS db_batagor_cimol;
USE db_batagor_cimol;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_menu ENUM('Batagor','Cimol') NOT NULL UNIQUE,
  harga INT NOT NULL DEFAULT 5000,
  stok INT NOT NULL DEFAULT 50
);

INSERT INTO menu (nama_menu, harga, stok)
VALUES ('Batagor', 5000, 50), ('Cimol', 5000, 50);

CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_nota VARCHAR(25) NOT NULL UNIQUE,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  nama_menu ENUM('Batagor','Cimol') NOT NULL,
  harga_satuan INT NOT NULL DEFAULT 5000,
  qty INT NOT NULL,
  total_bayar INT NOT NULL,
  uang_diterima INT NOT NULL,
  kembalian INT NOT NULL,
  level_pedas VARCHAR(30) DEFAULT 'Sedang',
  metode_bayar ENUM('Tunai','QRIS') NOT NULL DEFAULT 'Tunai',
  id_user INT,
  FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE SET NULL
);
```

4. Buka `http://localhost/nama-folder-proyek/login.php` di browser.
5. Klik **Daftar** untuk membuat akun, lalu login.