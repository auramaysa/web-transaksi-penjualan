// kontribusi-kanzasn.ts
// Catatan kontribusi anggota pada proyek:
// Sistem Pencatatan Transaksi Penjualan Batagor & Cimol

interface Kontribusi {
  username: string;
  nama: string;
  peran: string;
  tanggal: string;
  tugas: string[];
  dokumen: string[];
}

const kontribusi: Kontribusi = {
  username: "kanzasn",
  nama: "Kanza Labibah Hasna",
  peran: "Perancang Flowchart",
  tanggal: new Date().toLocaleDateString("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric",
  }),
  tugas: [
    "Membuat flowchart alur sistem pencatatan penjualan Batagor & Cimol",
    "Menggambar alur register dan login pengguna",
    "Menggambar alur input transaksi (pilih menu, jumlah, hitung total Rp 5.000/porsi)",
    "Menggambar alur ringkasan penjualan dan riwayat transaksi",
  ],
  dokumen: ["flowchart-sistem.png"], // ganti dengan nama file flowchart kamu
};

function tampilkan(k: Kontribusi): void {
  const garis = "=".repeat(60);
  console.log(garis);
  console.log("  KONTRIBUSI ANGGOTA");
  console.log(garis);
  console.log(`Username : ${k.username}`);
  console.log(`Nama     : ${k.nama}`);
  console.log(`Peran    : ${k.peran}`);
  console.log(`Tanggal  : ${k.tanggal}`);
  console.log("\nYang dikerjakan:");
  k.tugas.forEach((t, i) => console.log(`  ${i + 1}. ${t}`));
  console.log("\nDokumen hasil:");
  k.dokumen.forEach((d) => console.log(`  - ${d}`));
  console.log(garis);
  console.log(`Flowchart dibuat oleh ${k.username}.`);
  console.log(garis);
}

tampilkan(kontribusi);
