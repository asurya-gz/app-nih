# FILEA — Verifikasi rilis demo

**19 Desember 2026 · Versi yang diperiksa `078ff75` · Kode aplikasi `d792338`**

Perubahan dari kandidat pengujian ke versi yang diperiksa hanya menyentuh dokumentasi. Aplikasi tetap berjalan di VPS menggunakan Laravel 12.39.0, PHP-FPM 8.4.25, Nginx dan MySQL 8.0.46. Mode produksi aktif, debug mati, mode pemeliharaan mati, konfigurasi Nginx valid, dan ketujuh migrasi sudah diterapkan.

## Hasil pemeriksaan

| Pemeriksaan | Hasil |
|---|---|
| Cadangan dan pemulihan | Enam berkas lolos pemeriksaan SHA-256. Semua baris ekspor MySQL cocok setelah pemulihan. Struktur tabel cocok setelah normalisasi penulisan charset. |
| Kondisi pada saat pencadangan | 1 akun, 12 izin, 7 catatan aktivitas, 0 arsip dan 0 revisi. Tiga direktori kategori kosong cocok dengan sumber. |
| Migrasi lama | Simulasi terpisah memakai SQLite sebelum migrasi. Satu akun beserta hash sandi dan perannya cocok. Kolom baru is_active bernilai 1. Seeder menyediakan 12 izin. |
| Uji salinan hasil pemulihan | Setelah verifikasi data, akun admin dan pegawai simulasi berhasil login dan membuka dashboard. Pegawai mengunggah LPA, admin mengunggah BAP dan Proposal. Isi hasil unduhan sama dengan PDF yang diunggah. Pegawai ditolak saat mengakses unduhan dua kategori lain, akun dan log. |
| Aplikasi aktif | Login admin dan dashboard berhasil. Halaman LPA, BAP, Proposal, akun, dan log merespons 200. Tamu diarahkan ke login dengan 302. Jumlah akun tetap 1 dan arsip tetap 0. |
| Batas penerimaan | HTTPS dan pengamanan akses demo ditunda oleh pemilik. Belum ada persetujuan penerimaan dari pengguna KJPP. |

## Catatan pemulihan untuk pengelola

Cadangan berada di direktori privat akun pengelola VPS dengan pola `~/filea-release-078ff75-*`. Berkas konfigurasi privat dan dump database mengandung data rahasia. Hindari menyalinnya ke repositori, direktori publik, atau lampiran skripsi.

1. Catat versi aplikasi dan ambil cadangan baru sebelum setiap perubahan. Untuk data yang sedang digunakan, hentikan sementara penulisan agar metadata dan berkas konsisten.
2. Jalankan `sha256sum -c SHA256SUMS` di direktori cadangan. Periksa berkas commit, sumber aplikasi, konfigurasi privat, konfigurasi Nginx, dump MySQL, dan arsip penyimpanan.
3. Pulihkan ke direktori baru dan database kosong terpisah dengan charset utf8mb4 serta kolasi utf8mb4_unicode_ci. Pasang dependensi sesuai composer.lock. Gunakan kunci aplikasi yang sesuai dan arahkan koneksi hanya ke database pemulihan. Hindari menjalankan PHPUnit terhadap database aktif.
4. Cocokkan jumlah baris, metadata, isi dan jalur relatif berkas privat. Periksa hak baca dan tulis PHP-FPM. Lakukan pengujian dua peran pada koneksi privat sebelum peralihan.
5. Bila pemeriksaan gagal, pertahankan layanan pada versi sebelumnya. Jika peralihan sudah terjadi, hentikan penulisan dan pulihkan kode, konfigurasi, database serta berkas dari titik cadangan yang sama. Jangan menimpa MySQL aktif dengan SQLite lama.
6. Cadangan ini masih berada di VPS yang sama. Siapkan salinan terenkripsi di lokasi independen sebelum penggunaan operasional.

## Bahan laporan

**Bab IV** dapat menggunakan [hasil pengujian Fase 6](PengujianFase6.md), perbandingan sebelum dan sesudah pemulihan di atas, dan gambar U01–U12. Pengujian berkas berisi data dilakukan pada simulasi Fase 6. Cadangan aplikasi aktif Fase 7 masih kosong dari dokumen.

**Bab V** dapat menyimpulkan bahwa 12 skenario teknis lulus pada data simulasi. Pengujian belum mengukur perubahan produktivitas pegawai, kinerja pada volume dokumen nyata, atau penerimaan operasional KJPP. Gunakan [panduan pengguna](PanduanPengguna.md) untuk mendampingi uji penerimaan.

## Sebelum penggunaan bersama

Pemilik perlu menentukan domain dan menyetujui perubahan akses demo. Setelah itu, aktifkan HTTPS, verifikasi sertifikat dan pembaruan otomatis, batasi akses HTTP, gunakan cookie sesi aman, ganti sandi demo, dan uji kembali login serta unduhan. Catat hasil penerimaan pengguna secara terpisah.
