# Panduan pengguna FILEA

## Mulai menggunakan FILEA

Gunakan akun yang diberikan admin. Masukkan email dan kata sandi pada halaman login, lalu pilih tombol masuk. Pastikan nama yang muncul di dashboard adalah nama Anda. Setelah selesai, pilih **Keluar** di bagian bawah menu samping. Di ponsel, buka menu melalui tombol di kiri atas.

Selama pengujian melalui HTTP, gunakan data simulasi dan kata sandi khusus demo. Jangan mengunggah dokumen klien atau memasukkan kredensial akun lain.

## Menemukan dan mengunduh arsip

1. Pilih **LPA** untuk Laporan Penilaian Aset, **BAP** untuk Berita Acara Pemeriksaan, atau **Proposal** untuk proposal penilaian. Dashboard hanya menghitung arsip aktif dalam kategori yang dapat Anda lihat. Grafik enam bulan mengikuti waktu unggah WIB, bukan tanggal dokumen.
2. Isi sebagian nomor atau judul. Tambahkan tahun untuk mempersempit hasil, lalu klik **Cari**. Pilih **Reset** untuk menghapus filter.
3. Pilih **Detail** dan cocokkan nomor, tahun, judul, serta tanggal. Gunakan **Pratinjau PDF** untuk membuka dokumen di tab baru jika peramban mendukung PDF. Pratinjau membutuhkan izin unduh. Klik **Unduh PDF** untuk menyimpan salinan jika diizinkan.

Jika tidak ada hasil, periksa kategori dan tahun. Bila menu atau tombol tidak muncul, minta admin memeriksa izin akun. Pegawai yang hanya diberi izin unggah dapat membuka formulir tanpa melihat daftar arsip.

## Mengunggah dan mengubah

1. Pilih **Unggah** pada kategori yang sesuai. Periksa kembali nama kategori pada judul formulir.
2. Masukkan nomor, tahun, tanggal dokumen, dan judul. Contoh data simulasi adalah `LPA/001/2026`, tahun `2026`, tanggal 1 Desember 2026, dan judul *Simulasi gedung Bekasi*.
3. Tarik satu PDF ke area unggah atau pilih berkas dari perangkat. Ukuran maksimal 10 MB. Lalu klik **Simpan**. Tunggu pesan berhasil. Jika formulir menampilkan kesalahan, perbaiki isian dan pilih ulang PDF.
4. Untuk memperbaiki data, buka **Detail → Ubah**. Kosongkan kolom berkas jika hanya memperbaiki metadata. Memilih PDF baru akan mengganti berkas aktif. Versi sebelumnya disimpan secara privat dan belum dapat dipilih dari halaman pengguna.

Nomor harus unik dalam satu kategori dan tahun, termasuk nomor dalam arsip terhapus. Jika nomor sudah dipakai, cari dokumen lama atau minta admin memulihkannya. Pegawai dengan izin ubah hanya dapat mengedit unggahan sendiri.

## Tugas admin

### Mengelola akun

Buka **Akun → Tambah Akun**. Isi nama, email unik, kata sandi minimal delapan karakter, peran, dan status. Peran Admin memiliki akses penuh. Untuk Pegawai, pilih izin minimum sesuai tugas pada setiap baris kategori.

| Kebutuhan pegawai | Izin |
|---|---|
| Mencari dan membaca detail | Lihat |
| Mengirim PDF baru | Unggah |
| Mengunduh PDF | Lihat dan Unduh |
| Memperbaiki unggahan sendiri | Lihat dan Ubah |

Pilih **Edit** untuk memperbarui izin atau mengaktifkan kembali akun. Kosongkan kata sandi jika tidak diubah. Pilih **Nonaktifkan** untuk menghentikan akses. Sistem menolak penonaktifan atau penurunan peran admin aktif terakhir.

### Memulihkan arsip

Buka detail arsip, pilih **Hapus**, dan konfirmasi. Arsip hilang dari daftar aktif dan tidak bisa diunduh. Untuk membatalkannya, buka kategori yang sama, pilih **Arsip terhapus → Pulihkan**, lalu periksa kembali PDF di daftar aktif.

### Memeriksa aktivitas

Buka **Log Aktivitas**. Pilih rentang tanggal WIB, pengguna, tindakan, kategori, atau hasil. Klik **Terapkan filter**. Cocokkan waktu, pelaku, ID objek, dan status. Contohnya, pilih kategori LPA, tindakan Unduh, dan hasil Ditolak untuk memeriksa penolakan unduhan.

## Jika terjadi masalah

- **403** berarti akses ditolak. Periksa izin kategori dan kepemilikan dokumen bersama admin.
- **404** dapat muncul ketika arsip terhapus, berkas tidak tersedia, atau tautan salah. Buka kembali melalui daftar kategori.
- **419** dapat terjadi saat sesi berakhir. Muat ulang halaman dan masuk kembali.
- **Unggah gagal** berarti Anda perlu memeriksa ukuran dan isi PDF. Jika gangguan berulang, catat waktu WIB, kategori, nomor simulasi, dan pesan yang muncul. Jangan mengirim kata sandi kepada petugas pendukung.
