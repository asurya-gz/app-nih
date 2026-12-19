# FILEA — Antarmuka dan pengujian Fase 8

Versi aplikasi `5d3c66d` diuji pada 20 Desember 2026 dengan Chromium di VPS. Semua gambar memakai data simulasi dari salinan aplikasi terpisah.

| Halaman | Desktop 1440 px | Ponsel 390 px |
|---|---|---|
| Masuk | [Desktop](tampilan/login1440.png) | [Ponsel](tampilan/login390.png) |
| Dashboard | [Desktop](tampilan/dashboard1440.png) | [Ponsel](tampilan/dashboard390.png) |
| Daftar LPA | [Desktop](tampilan/lpa1440.png) | [Ponsel](tampilan/lpa390.png) |
| Formulir unggah | [Desktop](tampilan/lpa-add1440.png) | [Ponsel](tampilan/lpa-add390.png) |
| Akun | [Desktop](tampilan/user1440.png) | [Ponsel](tampilan/user390.png) |
| Log aktivitas | [Desktop](tampilan/activity1440.png) | [Ponsel](tampilan/activity390.png) |

## Hasil

- PHPUnit pada MySQL terpisah lulus 11 tes dan 215 pemeriksaan. Uji tambahan mencakup pembatasan grafik, respons PDF inline, pencatatan pratinjau dan penolakan setelah izin dicabut.
- Pada kedua ukuran, keenam halaman tidak memiliki luapan horizontal di tingkat halaman. Tabel lebar dapat digeser di dalam panel. Menu ponsel berhasil membuka daftar LPA.
- Chromium menguji tampilkan sandi, masuk, tarik-lepas PDF, simpan, tutup notifikasi, batal dan konfirmasi hapus. Respons pratinjau memiliki disposisi inline dan isi identik dengan unggahan. Cara menampilkan PDF bergantung pada pengaturan peramban.
- Grafik memakai waktu unggah WIB dan hanya menghitung dokumen aktif yang kategorinya dapat dilihat. Data uji menghasilkan 4, 8, 6, 10, 7 dan 13 dokumen dalam enam bulan. Pratinjau memerlukan izin lihat dan unduh serta dicatat sebagai `archive.preview`.

## Menyiapkan ulang data simulasi

Gunakan salinan proyek dengan direktori penyimpanan terpisah, database MySQL kosong berawalan `filea_demo_`, akun MySQL khusus, `APP_ENV=demo` dan `DB_CONNECTION=mysql`. Pastikan konfigurasi yang terbaca mengarah ke database uji sebelum migrasi. Siapkan kunci aplikasi khusus salinan ini. Atur variabel lingkungan proses `FILEA_DEMO_PASSWORD` dengan sandi acak minimal 12 karakter tanpa menyimpannya di Git.

```sh
php artisan migrate
php artisan db:seed --class=DemoArchiveSeeder
```

Seeder membuat dua akun simulasi (admin@example.test dan staff@example.test) dan 16 PDF per kategori. Akun pegawai hanya memperoleh izin LPA. Jalankan pada salinan baru untuk mengulang kondisi awal. Data simulasi tidak dimasukkan ke aplikasi aktif.

Untuk laporan, gunakan tangkapan layar di atas untuk antarmuka terbaru dan [pengujian Fase 6](PengujianFase6.md) untuk skenario fungsional versi sebelumnya. Diagram ICONIX mendokumentasikan versi sebelum penambahan pratinjau dan grafik.
