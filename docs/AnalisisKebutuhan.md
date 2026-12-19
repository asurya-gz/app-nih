# FILEA — Model domain, layar, dan use case

Dokumen F1.5 ini menjadi acuan rancangan ICONIX. Aturan berkas dan penomoran mengikuti keputusan F1.4 dalam rencana implementasi. Seluruh contoh memakai data simulasi.

## Model domain

```mermaid
classDiagram
    Pengguna "*" -- "*" Izin : memiliki
    Pengguna "1" --> "0..*" Arsip : mengunggah
    Kategori "1" --> "0..*" Arsip : mengelompokkan
    Arsip "1" *-- "1" Berkas : menyimpan
    Pengguna "0..1" --> "0..*" Aktivitas : melakukan
    Aktivitas "0..*" --> "0..1" Arsip : terkait
```

Pengguna memiliki peran Admin atau Pegawai. Izin menggabungkan kategori dan tindakan, misalnya melihat LPA. Kategori mencakup LPA, BAP, dan Proposal. Nomor, tahun, judul, dan tanggal mendeskripsikan arsip. Berkas memiliki lokasi privat, nama asli, ukuran, dan tipe. Aktivitas memuat waktu, tindakan, objek, serta hasil. Login gagal dapat tercatat tanpa identitas pengguna terverifikasi.

## Sketsa layar

```text
MASUK                            DASHBOARD
[Email                 ]         [LPA] [BAP] [Proposal]
[Kata sandi            ]         [Cari arsip ...] [Cari]
[Masuk]  Pesan validasi          Menu sesuai izin | Keluar

DAFTAR ARSIP                     DETAIL ARSIP
[Kategori v] [Tahun v] [Cari]    Nomor | Tahun | Kategori
Nomor | Judul | Tahun | Detail   Judul | Tanggal | Nama berkas
[Sebelumnya] [Berikutnya]        [Unduh] [Ubah] [Hapus]
[Unggah]                         Arsip terhapus | [Pulihkan]

FORMULIR ARSIP                   AKUN (ADMIN)
[Nomor] [Tahun] [Kategori v]     [Nama] [Email] [Peran v] [Aktif]
[Judul] [Tanggal]                Kategori | Lihat | Unggah | Ubah | Unduh
[Pilih berkas] [Simpan]          [Simpan izin] [Nonaktifkan]

LOG AKTIVITAS (ADMIN)
[Rentang waktu] [Pengguna] [Tindakan] [Filter]
Waktu | Pelaku | Tindakan | Objek | Hasil
```

Setiap layar menyembunyikan tindakan tanpa izin. Server memeriksa izin secara terpisah pada setiap permintaan. Dashboard hanya menampilkan kategori dan jumlah arsip yang boleh dilihat pengguna.

## Use case dan keterlacakan

| ID | Aktor dan prasyarat | Alur berhasil | Alur gagal | Uji |
|---|---|---|---|---|
| UC01 Masuk | Admin atau Pegawai memiliki akun aktif | Isi email dan sandi, sistem memulai sesi dan menampilkan dashboard | Kredensial salah atau akun nonaktif ditolak dengan pesan umum | U01 |
| UC02 Keluar | Pengguna memiliki sesi | Pilih keluar, sesi berakhir, halaman login tampil | Akses ulang ke panel tanpa sesi diarahkan ke login | U02 |
| UC03 Kelola akun | Admin masuk | Buka akun, isi data dan hak akses, simpan, lalu periksa izin terbaru | Pegawai ditolak, email ganda atau penonaktifan admin terakhir dibatalkan | U03, U04 |
| UC04 Unggah | Admin atau Pegawai dengan izin unggah | Pilih kategori, isi metadata, pilih berkas, simpan dan buka detail | Nomor ganda, berkas tidak valid, atau penyimpanan gagal tidak meninggalkan data parsial | U05, U06, U12 |
| UC05 Cari | Pengguna memiliki izin lihat | Pilih kategori dan tahun, cari nomor atau judul, buka detail | Hasil kosong ditampilkan tanpa membocorkan data kategori lain | U07, U08 |
| UC06 Unduh | Pengguna memiliki izin lihat dan unduh | Buka detail, pilih unduh, server memeriksa hak lalu mengirim berkas | Izin dicabut atau berkas tidak tersedia, unduhan dibatalkan dan hasil dicatat | U04, U08, U09 |
| UC07 Ubah | Pengguna berwenang atas arsip aktif | Ubah metadata atau ganti berkas, simpan, periksa detail terbaru | Validasi atau penggantian gagal, versi sebelumnya tetap dapat digunakan | U06, U10, U12 |
| UC08 Hapus dan pulihkan | Admin masuk | Konfirmasi hapus, cari di arsip terhapus, pulihkan dan periksa berkas | Pegawai ditolak dan status arsip tidak berubah | U10 |
| UC09 Periksa aktivitas | Admin masuk | Filter log dan cocokkan pelaku, waktu, objek, serta hasil | Pegawai ditolak, filter tanpa kecocokan menampilkan daftar kosong | U11 |

Setiap tindakan penting menghasilkan catatan aktivitas. U12 juga mencakup pemulihan cadangan oleh pengelola infrastruktur di luar antarmuka FILEA.
