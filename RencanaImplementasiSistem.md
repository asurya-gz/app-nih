# Rencana Implementasi Sistem FILEA

**Status** Draf untuk pengembangan dan pengujian

**Tanggal** 19 Desember 2026

**Studi kasus** Kantor Jasa Penilai Publik (KJPP) Region Bekasi

## Progres dan panduan melanjutkan sesi

**Pembaruan terakhir** 20 Desember 2026

**Posisi saat ini** Fase 8 selesai. 42 dari 44 tugas selesai. HTTPS pada F7.2 dan pengamanan F1.2 ditunda atas keputusan pemilik.

**Mulai dari sini** Fase 9 yang diusulkan adalah penyusunan Bab IV dan V. Gunakan [bukti tampilan terbaru](docs/TampilanFase8.md), [PDF ICONIX](docs/FILEA-ICONIX.pdf) dan [20 diagram SVG](docs/FILEA-Diagram.zip) untuk penyusunan laporan. Dokumen Word belum diubah. Untuk penggunaan bersama, lanjutkan F1.2 dan F7.2 hanya setelah keputusan baru dari pemilik.

### Catatan serah terima

- Proyek lokal menggunakan branch `main` dengan remote [asurya-gz/app-nih](https://github.com/asurya-gz/app-nih). Perubahan aplikasi F1.3 tersedia pada commit `42653e3`.
- VPS menggunakan Nginx, PHP-FPM 8.4, dan MySQL 8.0.46. SQLite hanya cadangan. Periksa ulang kondisi aktual pada sesi baru.
- Dashboard pernah menghasilkan HTTP 500 karena tabel izin belum ada. Migrasi `2026_12_19_000000_create_permission_tables.php` sudah dijalankan di VPS. Login admin dan dashboard berhasil diuji melalui koneksi lokal VPS dengan hasil HTTP 200.
- Migrasi izin identik di lokal dan VPS dan sudah masuk commit `42653e3`. Status migrasi di VPS adalah `Ran`.
- Gunakan data simulasi saja. Jangan tulis kredensial di dokumen ini. F1.2 tetap menjadi prasyarat sebelum penggunaan bersama.

### Cara memakai checklist

1. Pada awal sesi, baca catatan terakhir, jalankan `git status --short` dan `git log -1 --oneline`, lalu cocokkan dengan kondisi file. Jangan membatalkan perubahan pengguna.
2. Mulai dari tugas pertama yang belum dicentang dan tidak terblokir. ID tugas tetap sama agar mudah dirujuk lintas sesi.
3. Ubah `[ ]` menjadi `[x]` setelah hasilnya diverifikasi. Jika baru selesai di lokal, catat status lokal dan VPS secara terpisah. Tandai hambatan di jurnal tanpa mencentang tugas.
4. Sebelum mengakhiri sesi, perbarui posisi, langkah berikutnya, dan jurnal. Catat hasil tes, file penting, serta commit jika ada. Simpan dokumen ini bersama perubahan proyek agar progres dapat diikuti dari perangkat lain.

### Fase 0 — Pemeriksaan awal

- [x] F0.1 Baca laporan skripsi dan identifikasi tiga jenis arsip serta dua peran pengguna.
- [x] F0.2 Periksa rute, middleware, model, dan migrasi yang tersedia.
- [x] F0.3 Jalankan aplikasi di VPS dan verifikasi login admin serta dashboard setelah perbaikan tabel izin.
- [x] F0.4 Susun draf rencana, prioritas, dan skenario pengujian.

### Fase 1 — Pengamanan awal dan kebutuhan (minggu 1–2)

- [x] F1.1 Bandingkan migrasi izin dan sinkronkan kode serta dokumen proyek.
- [ ] F1.2 Batasi akses demo ke lingkungan privat dan ganti sandi demo. Ditunda atas keputusan pemilik.
- [x] F1.3 Lindungi rute akun dengan autentikasi dan pemeriksaan peran admin. Uji akses tamu, pegawai, dan admin melalui URL langsung.
- [x] F1.4 Catat aturan prototipe yang disetujui di bagian 8. Rincian khusus KJPP tetap perlu divalidasi sebelum penggunaan operasional.
- [x] F1.5 Susun model domain, sketsa layar, dan use case beserta alur gagal untuk kedua peran.

### Fase 2 — Analisis dan desain ICONIX (minggu 3–4)

- [x] F2.1 Buat robustness diagram untuk use case pada bagian 5.
- [x] F2.2 Buat sequence diagram untuk alur berhasil, akses ditolak, nomor ganda, dan kegagalan unggah.
- [x] F2.3 Susun class diagram, relasi tabel, kamus data, dan pemetaan data lama ke MySQL.
- [x] F2.4 Hubungkan tiap use case dengan diagram dan ID pengujian pada bagian 6. Periksa apakah semua kebutuhan sudah tercakup.

### Fase 3 — Database, pengguna, dan izin (minggu 5–6)

- [x] F3.1 Siapkan MySQL khusus pengujian. Verifikasi migrasi dari database kosong dan kueri izin dalam mode ketat.
- [x] F3.2 Buat migrasi arsip, log aktivitas, dan status akun. Uji seeder izin dua kali tanpa duplikasi.
- [x] F3.3 Terapkan kebijakan akses per kategori dan tindakan. Ganti pemeriksaan ID tetap di sidebar dan periksa izin di server.
- [x] F3.4 Lengkapi pengelolaan akun dan pencabutan sesi. Lindungi admin aktif terakhir.
- [x] F3.5 Catat aktivitas autentikasi, perubahan akun, dan perubahan izin. Jalankan U01–U04 dan periksa log terkait.

Log autentikasi, akun, dan izin sudah diterapkan. U04 lulus melalui permintaan HTTP dalam tes Laravel. Unduhan LPA ditolak setelah izin dicabut. Penamaan rute daftar kategori mengikuti pola `archives.{kategori}.index`. Terapkan pemeriksaan pemilik dokumen pada setiap aksi ubah.

### Fase 4 — Arsip LPA (minggu 7–8)

- [x] F4.1 Ganti referensi Buku Tanah dan aktifkan rute LPA dengan otorisasi.
- [x] F4.2 Implementasikan unggah privat, validasi nomor dan berkas, serta pembersihan unggahan gagal.
- [x] F4.3 Buat daftar, detail, pencarian, filter, paginasi, dan unduhan terotorisasi.
- [x] F4.4 Implementasikan ubah, hapus lunak, pemulihan, dan log tindakan. Jalankan U05–U10 untuk LPA dengan akun berbeda.

Berkas aktif dan versi lama berada pada disk privat `archives` di `storage/app/archives`. Sertakan direktori ini dan tabel `document_revisions` dalam cadangan. Versi lama disimpan saat berkas diganti, tanpa antarmuka riwayat. Batas khusus situs FILEA di VPS adalah 12 MB untuk badan permintaan Nginx dan POST PHP, serta 10 MB untuk berkas PDF.

### Fase 5 — BAP, Proposal, dashboard, dan audit (minggu 9–10)

- [x] F5.1 Terapkan alur arsip pada BAP dan uji setiap tindakan sesuai izin.
- [x] F5.2 Terapkan alur arsip pada Proposal dan uji setiap tindakan sesuai izin.
- [x] F5.3 Sesuaikan menu dan statistik dashboard. Verifikasi hasil pencarian dan jumlah arsip tidak membocorkan kategori lain.
- [x] F5.4 Buat halaman log khusus admin dan verifikasi isi log dengan U11.

### Fase 6 — Pengujian dan perbaikan (minggu 11)

- [x] F6.1 Siapkan data simulasi dan akun uji pada MySQL terpisah.
- [x] F6.2 Jalankan U01–U12 sesuai bagian 6 dan isi tabel bukti di bawah.
- [x] F6.3 Jalankan tes otomatis Laravel, perbaiki kegagalan, dan catat hasil uji ulang.
- [x] F6.4 Verifikasi seluruh kasus wajib lulus pada versi kandidat rilis.

### Fase 7 — Rilis dan dokumentasi (minggu 12)

- [x] F7.1 Simulasikan pencadangan, migrasi SQLite ke MySQL, dan pemulihan pada lingkungan terpisah sesuai bagian 7.
- [ ] F7.2 Verifikasi HTTPS, konfigurasi produksi, dan kesiapan pemulihan sebelum peralihan. Konfigurasi dan pemulihan sudah diperiksa. HTTPS masih ditunda.
- [x] F7.3 Terapkan rilis di VPS, cocokkan data dan berkas, lalu uji login kedua peran, dashboard, unggah, unduh, dan penolakan akses.
- [x] F7.4 Catat hasil penerimaan teknis, versi rilis, panduan pengguna, serta bukti untuk Bab IV dan V. Persetujuan KJPP belum diperoleh.

### Fase 8 — Antarmuka dan demonstrasi

- [x] F8.1 Formulir masuk dengan kontrol visibilitas sandi.
- [x] F8.2 Navigasi samping dan profil menurut peran.
- [x] F8.3 Grafik arsip aktif berdasarkan bulan unggah dalam WIB selama enam bulan.
- [x] F8.4 Tabel, jumlah hasil, pencarian dan filter.
- [x] F8.5 Pratinjau PDF privat memakai izin unduh.
- [x] F8.6 Unggah tarik-lepas dengan validasi.
- [x] F8.7 Notifikasi dan dialog konfirmasi.
- [x] F8.8 Uji tampilan desktop serta ponsel.
- [x] F8.9 Seeder 48 PDF khusus lingkungan demo.
- [x] F8.10 Logo dan ilustrasi FILEA.

### Jurnal sesi

| Tanggal | Tugas dan hasil | Bukti atau hambatan | Langkah berikutnya |
|---|---|---|---|
| 19 Des 2026 | F0.1–F0.4 selesai | Dashboard HTTP 200 di VPS. Migrasi dan dokumen belum terverifikasi di GitHub. | F1.1 Bandingkan kondisi lokal dan VPS. |
| 19 Des 2026 | F1.1 dan F1.3 selesai | Commit `42653e3`. PHPUnit 3 tes, 27 pemeriksaan lulus pada PHP 8.4 dan SQLite dalam memori. VPS mengembalikan 302 untuk tamu dan 200 untuk admin pada daftar akun. | Jalankan ulang tes pada MySQL di Fase 3. |
| 19 Des 2026 | F1.4 dan F1.5 selesai untuk prototipe | Keputusan bagian 8 dan UC01–UC09. Pemilik menunda F1.2. | F2.1 Diagram robustness. |
| 19 Des 2026 | F3.1–F3.4 selesai, F3.5 sebagian | Migrasi MySQL VPS dan verifikasi akun lama berhasil. Commit 7858c9a. PHPUnit MySQL terpisah lulus 5 tes dan 63 pemeriksaan. Seeder dua kali menghasilkan 12 izin. Dashboard, daftar, tambah dan edit akun HTTP 200. Log login dan logout terverifikasi. | F4.1 LPA. Tunda Fase 2 dan pertahankan akses demo sesuai arahan pemilik. |
| 19 Des 2026 | F3.5 dan F4.1–F4.4 selesai | Commit cabaf2d, 8 tes MySQL dan 117 pemeriksaan lulus. VPS mengembalikan 200 pada daftar dan formulir LPA. Uji multipart 10 MB tanpa metadata mengembalikan 422 hanya untuk metadata. Tidak ada arsip uji di database aktif. | F5.1 BAP, lanjutkan U05 dan U08 lintas kategori. |
| 19 Des 2026 | F5.1–F5.4 selesai | Commit 88704f0, MySQL terpisah, 11 tes dan 207 pemeriksaan lulus. VPS memberi HTTP 200 pada dashboard, ketiga daftar, formulir BAP dan Proposal serta log admin. Tamu pada log diarahkan ke login. | F6.1 Data simulasi untuk pengujian penerimaan. |
| 19 Des 2026 | F6.1–F6.4 selesai | Kandidat d792338 lulus U01–U12, 11 tes PHPUnit dan 207 pemeriksaan. Pemulihan simulasi berhasil. [Bukti](docs/PengujianFase6.md) | F7.1 Verifikasi cadangan rilis. |
| 19 Des 2026 | F7.1, F7.3, F7.4 selesai untuk rilis demo | Versi 078ff75. Cadangan MySQL dan penyimpanan dipulihkan terpisah. Dua peran diuji di salinan rilis. Admin dan tamu diuji di VPS aktif. [Bukti](docs/RilisFase7.md) | F7.2 dan F1.2 menunggu keputusan pemilik. Fase 2 untuk laporan. |
| 19 Des 2026 | F2.1–F2.4 selesai | [Sembilan use case dan 18 diagram interaksi](docs/ICONIX.md), [diagram kelas, ERD dan kamus data](docs/DesainData.md). Seluruh diagram dirender dan 20 SVG lolos pemeriksaan XML. | Sisipkan diagram yang relevan ketika menyusun laporan. F1.2 dan F7.2 tetap ditunda. |
| 20 Des 2026 | F8.1–F8.10 selesai | Kode 5d3c66d. PHPUnit 11 tes, 215 pemeriksaan lulus. Chromium menguji enam layar pada dua ukuran dan interaksi unggahan. [Bukti](docs/TampilanFase8.md) | Fase 9 diusulkan untuk Bab IV dan V. F1.2 dan F7.2 tetap ditunda. |

**Contoh perintah untuk sesi baru**

> Baca RencanaImplementasiSistem.md, cek kondisi Git dan jurnal terakhir, lalu lanjutkan tugas pertama yang belum selesai. Uji hasilnya dan perbarui checklist, posisi, serta jurnal sebelum mengakhiri sesi.

## 1. Tujuan dan batasan

FILEA membantu pegawai menyimpan, menemukan, dan mengunduh arsip penilaian dari satu tempat. Admin mengatur pengguna dan hak akses. Sistem mencatat aktivitas agar admin dapat menelusuri siapa yang melakukan tindakan terhadap suatu dokumen dan kapan tindakan itu terjadi.

Acuan kebutuhan adalah abstrak, ruang lingkup Bab I, dan metodologi Bab III dalam *Laporan Skripsi.docx*. Penelitian menggunakan data simulasi selama tiga bulan. Integrasi dengan aplikasi KJPP lain berada di luar cakupan. Bab IV dan V masih berupa pengantar. Hasil pengujian perlu dibuktikan saat implementasi.

| Kode | Jenis arsip | Contoh nomor simulasi |
|---|---|---|
| LPA | Laporan Penilaian Aset | LPA/001/2026 |
| BAP | Berita Acara Pemeriksaan | BAP/001/2026 |
| PRO | Proposal penilaian | PRO/001/2026 |

Kode, format nomor, aturan izin rinci, dan rancangan tabel di bawah merupakan usulan teknis yang perlu divalidasi dengan contoh dokumen dan alur kerja KJPP.

## 2. Kondisi awal dan prioritas sebelum Fase 1

| Area | Temuan pada proyek | Tindakan |
|---|---|---|
| Autentikasi | Login, logout, dan dashboard tersedia. Dashboard pernah gagal karena tabel izin belum dibuat. | Uji instalasi dari database kosong dan login kedua peran. Sertakan migrasi izin dalam rilis. |
| Pengguna | Rute pengelolaan akun memakai `AdminUserMiddleware`. Middleware ini dan `CheckPermission` masih langsung meneruskan permintaan. Sidebar memeriksa ID pengguna dan ID izin. | **P0** Lindungi rute di server sebelum membuka fitur lain. Ganti pemeriksaan ID dengan peran dan kode izin. |
| LPA | Rute masih dikomentari. `LPAController` merujuk ke Buku Tanah, wilayah, dan hak. Migrasi LPA hanya memuat nomor, tahun, dan kolom sistem. | **P1** Bangun alur arsip yang sesuai kebutuhan KJPP dan uji LPA terlebih dahulu. |
| BAP dan Proposal | Tautan tersedia di sidebar, alur pengelolaan belum aktif. | **P1** Gunakan alur arsip yang sama dengan pembatasan per kategori. |
| Pelacakan | Belum ada audit aktivitas yang lengkap. | **P1** Catat aktivitas sejak fitur pertama dibangun. Sediakan tampilan log untuk admin. |
| Infrastruktur | VPS menjalankan Laravel 12, PHP 8.4, Nginx, dan SQLite melalui HTTP. Bab III menetapkan MySQL. | **P0** Batasi akses demo, ganti kata sandi lemah, siapkan HTTPS dan uji perpindahan ke MySQL. |

P0 dikerjakan sebelum aplikasi dibuka untuk penggunaan bersama. P1 harus selesai sebelum uji penerimaan. Selama akses masih melalui HTTP, batasi penggunaan ke lingkungan uji privat dengan data simulasi.

## 3. Alur dan hak akses

Pegawai masuk, memilih kategori yang diizinkan, mencari arsip berdasarkan nomor atau judul, lalu membuka detail dan mengunduh berkas jika memiliki izin. Saat mengunggah, pegawai mengisi metadata dan memilih berkas. Sistem memeriksa izin, validitas data, serta duplikasi sebelum menyimpan dan mencatat hasilnya.

| Tindakan | Admin | Pegawai |
|---|---|---|
| Masuk, keluar, dan melihat dashboard | Ya | Ya |
| Mengelola akun, peran, dan izin | Ya | Tidak |
| Melihat daftar, mencari, dan membuka detail | Semua kategori | Sesuai izin lihat per kategori |
| Mengunggah dan mengunduh | Semua kategori | Izin terpisah untuk setiap tindakan dan kategori |
| Mengubah | Semua kategori | Hanya unggahan sendiri dengan izin ubah di kategori tersebut |
| Menghapus secara lunak dan memulihkan | Ya | Tidak |
| Membaca log aktivitas | Ya | Tidak |

- Gunakan nilai peran yang sudah ada, yaitu `admin` dan `karyawan`. Tampilkan label **Pegawai** untuk `karyawan`.
- Terapkan middleware `auth` pada seluruh panel dan kebijakan Laravel untuk setiap tindakan. Contoh kode izin adalah `lpa.view` dan `lpa.download`. Tolak akses jika izin tidak tersedia.
- Terapkan batas kategori pada kueri daftar, hasil pencarian, statistik dashboard, detail, dan unduhan. Periksa ulang izin ketika URL dibuka langsung.
- Cegah penonaktifan admin aktif terakhir. Cabut sesi pengguna yang dinonaktifkan.

## 4. Rancangan data dan berkas

Gunakan satu tabel arsip untuk ketiga kategori karena alur dan metadata dasarnya sama. Tambahkan tabel detail per kategori hanya jika ada kebutuhan khusus yang sudah dikonfirmasi.

| Entitas | Rencana perubahan |
|---|---|
| `users` | Pertahankan nama, email unik, kata sandi terhash, dan peran. Tambahkan status aktif. |
| `permission`, `permission_user` | Gunakan slug unik dan relasi pengguna dengan izin. Siapkan seeder yang aman dijalankan ulang. |
| `documents` | Simpan kategori, nomor berupa teks, tahun, judul, tanggal dokumen, lokasi privat, nama asli, tipe MIME, ukuran, pengunggah, waktu perubahan, dan penanda hapus lunak. |
| `activity_logs` | Simpan waktu, pelaku, tindakan, kategori, ID objek, dan hasil. Hindari isi berkas, kata sandi, token, serta data sesi. |

**Aturan arsip prototipe**

1. Gunakan kombinasi kategori, tahun, dan nomor sebagai kunci unik. Pertahankan keunikan saat arsip dihapus lunak agar dapat dipulihkan tanpa konflik.
2. Untuk prototipe, terima satu PDF per arsip dengan batas awal 10 MB. Validasi tipe isi, ekstensi, dan ukuran di server. Selaraskan batas PHP dan Nginx dengan aplikasi.
3. Simpan berkas di penyimpanan privat dengan nama acak. Layani unduhan melalui pengendali yang memeriksa izin. Jangan membuat tautan publik langsung ke berkas.
4. Jika penyimpanan metadata gagal, bersihkan unggahan baru. Saat mengganti berkas, pertahankan berkas lama sampai perubahan berhasil. Hapus lunak harus tetap memungkinkan pemulihan.
5. Catat login, logout, perubahan akun dan izin, unggah, ubah, unduh, hapus, pemulihan, serta penolakan akses. Batasi tampilan log untuk admin dan jangan sediakan aksi edit atau hapus log di panel.

## 5. Tahapan pelaksanaan dengan ICONIX

Jadwal 12 minggu berikut merupakan usulan pembagian waktu selama tiga bulan penelitian.

| Minggu | Tahap | Pekerjaan dan keluaran | Kriteria selesai |
|---|---|---|---|
| 1–2 | Kebutuhan | Batasi akses demo. Validasi format arsip, matriks izin, dan alur kerja. Susun model domain, daftar use case, dan sketsa layar. | Setiap tindakan memiliki aktor, prasyarat, alur berhasil, dan alur gagal. |
| 3 | Analisis | Buat robustness diagram untuk login, kelola akun, unggah, cari, unduh, dan audit. | Setiap alur menghubungkan antarmuka, pengendali, dan entitas yang terlibat. |
| 4 | Desain | Susun sequence diagram, class diagram, relasi tabel, dan rancangan migrasi MySQL. | Diagram mencakup akses ditolak, nomor ganda, dan kegagalan penyimpanan. |
| 5–6 | Implementasi fondasi | Siapkan MySQL uji, migrasi, seeder, autentikasi, otorisasi, manajemen akun, dan log dasar. | Instalasi bersih berhasil. Pegawai tidak dapat mengelola akun lewat URL langsung. |
| 7–8 | Implementasi LPA | Ganti referensi Buku Tanah. Bangun daftar, detail, unggah, edit, pencarian, unduh, hapus lunak, dan pemulihan. | Satu arsip LPA dapat diproses dari unggah sampai pemulihan dengan jejak aktivitas lengkap. |
| 9–10 | Implementasi BAP dan Proposal | Terapkan alur yang sama pada dua kategori lain. Lengkapi filter, paginasi, dashboard, dan tampilan audit. | Ketiga kategori dapat digunakan. Pengguna hanya melihat arsip dan jumlah yang diizinkan. |
| 11 | Pengujian | Jalankan pengujian black-box dan tes otomatis Laravel pada MySQL. Perbaiki lalu uji ulang kegagalan. | Semua kasus wajib memiliki hasil aktual, status, dan bukti. |
| 12 | Rilis dan dokumentasi | Lakukan simulasi migrasi, pemulihan cadangan, dan uji penerimaan. Susun panduan serta bahan Bab IV dan V. | Rilis dapat dipasang dan dipulihkan. Kesimpulan didukung bukti pengujian. |

## 6. Skenario pengujian black-box

Siapkan satu admin, satu pegawai khusus LPA, satu pegawai tanpa izin, dan arsip simulasi untuk setiap kategori. Jalankan pengujian terhadap data uji yang dapat diulang.

| ID | Skenario | Hasil yang diharapkan |
|---|---|---|
| U01 | Masuk dengan sandi benar, salah, lalu coba akun nonaktif | Hanya akun aktif dengan sandi benar yang masuk. |
| U02 | Keluar lalu buka kembali URL panel | Pengguna diarahkan ke login. |
| U03 | Pegawai membuka URL admin dan mengirim perubahan akun langsung | Akses ditolak dan data akun tetap sama. |
| U04 | Admin memberi lalu mencabut izin unduh LPA | Permintaan berikutnya mengikuti izin terbaru. |
| U05 | Unggah PDF valid untuk masing-masing kategori | Metadata dan berkas tersimpan, arsip muncul di kategori yang benar. |
| U06 | Unggah nomor ganda, berkas palsu, atau berkas melebihi batas | Pesan validasi muncul tanpa data atau berkas tersisa. |
| U07 | Cari nomor atau judul dan filter berdasarkan tahun serta kategori | Hasil sesuai filter. Pencarian tanpa hasil menampilkan keadaan kosong. |
| U08 | Pegawai khusus LPA mencari BAP dan membuka URL unduh BAP | Daftar dan statistik tidak membocorkan BAP. Berkas tidak terkirim. |
| U09 | Unduh arsip dengan izin yang sesuai | Nama dan isi berkas sesuai dengan unggahan. |
| U10 | Ubah metadata, hapus lunak, lalu pulihkan arsip | Daftar mengikuti status arsip dan berkas dapat diunduh kembali setelah pemulihan. |
| U11 | Admin memeriksa aktivitas setelah U03–U10 | Pelaku, waktu, objek, tindakan, dan hasil tercatat tanpa rahasia. |
| U12 | Simulasikan kegagalan penyimpanan dan pemulihan cadangan | Tidak ada arsip rusak. Jumlah data dan berkas hasil pemulihan cocok dengan cadangan. |

Catat hasil aktual, status lulus atau gagal, tanggal, versi aplikasi, dan bukti tangkapan layar untuk setiap ID. Status pengujian tercatat di tabel bukti.

### Bukti pengujian

[Laporan Fase 6 dan lokasi bukti](docs/PengujianFase6.md)

Centang hanya setelah seluruh skenario pada ID tersebut lulus. Jika gagal, catat hasil aktual dan referensi perbaikan sebelum uji ulang.

| Lulus | ID | Tanggal dan versi | Hasil aktual dan lokasi bukti |
|---|---|---|---|
| [x] | U01 | 19 Des 2026 · d792338 | Login admin berhasil. Sandi salah dan akun nonaktif diarahkan kembali ke login saat membuka dashboard. U01.png |
| [x] | U02 | 19 Des 2026 · d792338 | Setelah logout, dashboard mengarahkan pengguna ke login (302). U02.png |
| [x] | U03 | 19 Des 2026 · d792338 | Daftar dan perubahan akun ditolak (403). Nama admin tetap sama. U03.png |
| [x] | U04 | 19 Des 2026 · d792338 | Dalam sesi yang sama, unduhan LPA berhasil sebelum pencabutan izin dan ditolak (403) sesudahnya. U04.png |
| [x] | U05 | 19 Des 2026 · d792338 | LPA, BAP, dan Proposal menerima nomor QA-001 pada tahun 2026. Masing-masing tampil di kategori yang benar. U05.png |
| [x] | U06 | 19 Des 2026 · d792338 | Nomor ganda, PDF palsu, dan unggahan lebih dari 10 MB menghasilkan 422. Tetap ada tiga arsip dan tiga PDF sebelum penggantian. U06.png |
| [x] | U07 | 19 Des 2026 · d792338 | Nomor dan judul ditemukan pada 2026. Filter 2025 menghasilkan daftar kosong. U07.png |
| [x] | U08 | 19 Des 2026 · d792338 | Pegawai LPA tidak melihat BAP pada pencarian dan dashboard. Unduhan BAP ditolak (403). U08.png |
| [x] | U09 | 19 Des 2026 · d792338 | Nama dummy.pdf dan isi hasil unduhan cocok dengan unggahan. U09.png |
| [x] | U10 | 19 Des 2026 · d792338 | Judul dan PDF LPA diperbarui. Unduhan setelah hapus lunak menghasilkan 404. Pemulihan mengembalikan PDF terbaru. U10.png |
| [x] | U11 | 19 Des 2026 · d792338 | Admin melihat pelaku, objek, waktu dan hasil penolakan unduh. Pegawai menerima 403 pada log. Sandi uji tidak muncul. U11.png |
| [x] | U12 | 19 Des 2026 · d792338 | Kegagalan tulis saat unggah dan penggantian menghasilkan 422. Pemulihan MySQL dan empat PDF cocok dengan sumber. U12.png |

## 7. Migrasi dan rilis VPS

**Pembaruan** Peralihan SQLite ke MySQL sudah dilakukan pada Fase 3. Jangan mengimpor ulang SQLite ke database aktif. Untuk rilis berikutnya, gunakan cadangan MySQL terkini dan uji pemulihan pada lingkungan terpisah. Langkah peralihan awal berikut disimpan sebagai referensi.

1. Catat versi kode dan perubahan lokal di VPS. Pastikan migrasi `2026_12_19_000000_create_permission_tables.php` tersedia di repositori sebelum rilis agar instalasi baru dapat memuat dashboard.
2. Cadangkan SQLite secara konsisten, konfigurasi, dan berkas privat. Uji pemulihan pada lingkungan terpisah. Jangan menyimpan cadangan atau kredensial di Git.
3. Siapkan MySQL uji dan jalankan migrasi dari awal. Periksa kompatibilitas kueri pengelompokan izin di `Permission::getRecord()` dengan mode ketat MySQL.
4. Pindahkan akun beserta hash kata sandi, izin, dan data arsip yang ada. Periksa isi tabel `lpas` sebelum pemetaan ke `documents`. Catat metadata yang kurang untuk dilengkapi tanpa mengarang nilai.
5. Cocokkan jumlah baris, relasi izin, serta keterbacaan berkas. Uji login, dashboard, unggah, unduh, dan pembatasan akses di lingkungan uji.
6. Jadwalkan mode pemeliharaan, ambil cadangan terakhir, ulangi pemindahan, dan alihkan konfigurasi ke MySQL. Pastikan HTTPS aktif, debug mati, dan kata sandi demo telah diganti sebelum membuka akses bersama.
7. Jika verifikasi gagal, pertahankan mode pemeliharaan, kembalikan versi kode, konfigurasi, database, dan berkas dari titik cadangan yang sama. Uji kembali sebelum menerima perubahan data baru.

## 8. Keputusan prototipe

Pemilik menyetujui aturan berikut pada 19 Desember 2026. Implementasinya dijadwalkan pada Fase 3–5.

- Satu PDF per arsip, maksimal 10 MB.
- Nomor unik dalam kombinasi kategori dan tahun. Format nomor pada bagian 1 hanya contoh.
- Pegawai hanya dapat mengubah unggahan sendiri jika memiliki izin ubah pada kategori tersebut. Tambahkan pengujian pada U10 dengan dua pegawai dalam kategori yang sama.
- Tidak ada penghapusan permanen selama penelitian.

Sebelum penggunaan operasional, validasi format nomor resmi, metadata tambahan tiap kategori, kebutuhan riwayat revisi, serta retensi arsip dan log setelah penelitian.
