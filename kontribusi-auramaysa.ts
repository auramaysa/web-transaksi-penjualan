/**
 * Kontribusi : Fitur Metode Pembayaran (Tunai dan QRIS)
 * Proyek     : Sistem Pencatatan Transaksi Penjualan Batagor & Cimol
 * Mitra      : Batagor Cimol Bandung (Pemilik: Fahmi)
 * Nama       : Aura Maysa Islami
 * NIM        : 264140807111030
 * Kelompok   : 6
 */

type MetodeBayar = "Tunai" | "QRIS";

interface Kontribusi {
  nama: string;
  nim: string;
  fitur: string;
  deskripsi: string;
  fileDiubah: string[];
  perubahanDatabase: string;
  rincian: string[];
}

const kontribusi: Kontribusi = {
  nama: "Aura Maysa Islami",
  nim: "264140807111030",
  fitur: "Metode pembayaran Tunai dan QRIS",
  deskripsi:
    "Menambahkan pilihan metode pembayaran pada halaman kasir agar pembeli " +
    "dapat membayar secara tunai atau menggunakan QRIS, serta mencatat " +
    "metode tersebut pada transaksi, nota, dan laporan penjualan.",
  fileDiubah: [
    "index.php",
    "nota.php",
    "laporan.php",
    "assets/qris.png",
  ],
  perubahanDatabase:
    "Menambah kolom metode_bayar ENUM('Tunai','QRIS') DEFAULT 'Tunai' pada tabel transaksi",
  rincian: [
    "Menambah pilihan metode pembayaran Tunai dan QRIS pada form kasir",
    "Metode Tunai: kasir mengisi uang diterima, kembalian dihitung otomatis",
    "Metode QRIS: menampilkan kode QRIS toko dan total bayar, uang diterima otomatis sama dengan total",
    "Menyimpan metode pembayaran ke database pada setiap transaksi",
    "Menampilkan kolom metode pembayaran pada tabel transaksi hari ini",
    "Menampilkan metode pembayaran pada nota yang dicetak",
    "Menambah rekap omzet per metode pembayaran pada halaman laporan",
  ],
};

function hitungKembalian(metode: MetodeBayar, total: number, uangDiterima: number): number {
  // QRIS dibayar pas, sehingga tidak ada kembalian
  if (metode === "QRIS") return 0;
  return Math.max(uangDiterima - total, 0);
}

// Contoh penggunaan
console.log(kontribusi);
console.log(hitungKembalian("Tunai", 5000, 10000)); // 5000
console.log(hitungKembalian("QRIS", 5000, 5000));   // 0