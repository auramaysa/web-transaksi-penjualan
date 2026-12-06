// kontribusi-erlindadefanty-afk.ts
// Kontribusi anggota Kelompok 6 - Proyek UAS Dasar Pemrograman

interface Kontribusi {
  nama: string;
  bagian: string;
  deskripsi: string[];
  tanggal: string;
}

const kontribusi: Kontribusi = {
  nama: "Erlinda Defanty Nabihah",
  bagian: "Pseudocode",
  deskripsi: [
    "Menerjemahkan flowchart aplikasi web Batagor & Cimol 5K ke dalam pseudocode",
    "Menyusun alur menu Kasir (input produk, jumlah porsi, level pedas, hitung total, kembalian)",
    "Menyusun alur menu Produk & Stok (tambah stok dan atur ulang stok)",
    "Menyusun alur menu Laporan (pilih periode, ringkasan, tabel, cetak laporan)",
  ],
  tanggal: "2026-12-06",
};

function tampilkanKontribusi(data: Kontribusi): void {
  console.log("=== Catatan Kontribusi ===");
  console.log(`Nama   : ${data.nama}`);
  console.log(`Bagian : ${data.bagian}`);
  console.log("Rincian:");
  data.deskripsi.forEach((item, index) => {
    console.log(`  ${index + 1}. ${item}`);
  });
  console.log(`Tanggal: ${data.tanggal}`);
}

tampilkanKontribusi(kontribusi);