# FILEA — Hasil pengujian Fase 6

**19 Desember 2026 WIB · Kandidat `d792338` · 12 dari 12 skenario lulus**

Pengujian dilakukan pada salinan kode di VPS dengan MySQL 8.0.46 terpisah dan PHP 8.4.25. Server HTTP uji hanya mendengarkan koneksi lokal. Empat akun simulasi mewakili admin, pegawai LPA, pegawai tanpa izin, dan akun nonaktif. Ketiga kategori menggunakan nomor dan tahun yang sama untuk memeriksa pemisahan data.

## Hasil aktual

| ID | Pengamatan | Bukti pendukung |
|---|---|---|
| U01 | Login admin berhasil. Sandi salah dan akun nonaktif diarahkan kembali ke login saat membuka dashboard. | U01.png |
| U02 | Setelah logout, dashboard mengarahkan pengguna ke login (302). | U02.png |
| U03 | Daftar dan perubahan akun ditolak (403). Nama admin tetap sama. | U03.png |
| U04 | Dalam sesi yang sama, unduhan LPA berhasil sebelum pencabutan izin dan ditolak (403) sesudahnya. | U04.png |
| U05 | LPA, BAP, dan Proposal menerima nomor QA-001 pada tahun 2026. Masing-masing tampil di kategori yang benar. | U05.png |
| U06 | Nomor ganda, PDF palsu, dan unggahan lebih dari 10 MB menghasilkan 422. Tetap ada tiga arsip dan tiga PDF sebelum penggantian. | U06.png |
| U07 | Nomor dan judul ditemukan pada 2026. Filter 2025 menghasilkan daftar kosong. | U07.png |
| U08 | Pegawai LPA tidak melihat BAP pada pencarian dan dashboard. Unduhan BAP ditolak (403). | U08.png |
| U09 | Nama dummy.pdf dan isi hasil unduhan cocok dengan unggahan. | U09.png |
| U10 | Judul dan PDF LPA diperbarui. Unduhan setelah hapus lunak menghasilkan 404. Pemulihan mengembalikan PDF terbaru. | U10.png |
| U11 | Admin melihat pelaku, objek, waktu dan hasil penolakan unduh. Pegawai menerima 403 pada log. Sandi uji tidak muncul. | U11.png |
| U12 | Kegagalan tulis saat unggah dan penggantian menghasilkan 422. Pemulihan MySQL dan empat PDF cocok dengan sumber. | U12.png |

## Pemulihan dan integritas data

1. Direktori LPA pada salinan uji dibuat sementara hanya dapat dibaca dan ditelusuri. Unggah baru dan penggantian PDF ditolak. Hak akses semula dikembalikan. Isi folder dan PDF aktif tetap identik.
2. Setelah server uji dihentikan, database dicadangkan dengan `mysqldump --single-transaction` dan direktori privat `storage/app/archives` dikemas terpisah. Keduanya dipulihkan ke database dan direktori baru.
3. Sebelum aplikasi hasil pemulihan diakses, seluruh baris dibandingkan melalui ekspor data dengan urutan kunci primer. Daftar jalur relatif beserta SHA-256 setiap PDF dibandingkan secara terpisah.

| Objek | Sumber | Pemulihan |
|---|---:|---:|
| Akun | 4 | 4 |
| Arsip aktif | 3 | 3 |
| Revisi | 1 | 1 |
| Aktivitas | 39 | 39 |
| Berkas privat | 4 | 4 |

Nilai SHA-256 berikut identik pada kedua salinan sebelum login ulang.

- Ekspor baris MySQL terurut tanpa struktur dan komentar — `7fd49d7c67ec4a9ab652e3a0983f3ad04a5a2010f37d2b8634c9c356a51072ac`
- Daftar checksum empat berkas — `5ca52e00e1924e7986a6172789c219a21f4cdf90999d7197cb4e9deaa231d002`

Setelah login pada hasil pemulihan, isi tiga PDF aktif sesuai dengan data uji. Ukuran LPA revisi 147.925 byte, BAP dan Proposal masing-masing 147.924 byte.

## Bukti dan cakupan

- PHPUnit 11.5.44 menjalankan 11 tes dengan 207 pemeriksaan yang seluruhnya lulus. Skenario HTTP terpisah melengkapi pengujian otomatis.
- Folder privat VPS `~/filea-qa-d792338/` menyimpan `phase6.log`, `first.log`, `second.log`, `screens.log`, `manifest`, `SHA256SUMS`, dan 12 PNG. Gambar diambil di Chromium dari salinan hasil pemulihan. Setiap gambar memperlihatkan satu kondisi pendukung. Untuk U12, gambar memperlihatkan log kegagalan. Tabel dan checksum di atas mencatat hasil pemulihan.
- Untuk mengulang pengujian, gunakan salinan aplikasi serta database MySQL kosong khusus tes. Periksa tujuan koneksi sebelum menjalankan `vendor/bin/phpunit --testdox` karena tes memakai `RefreshDatabase`. Jalankan kembali skenario pada bagian 6 rencana implementasi setelah menyiapkan akun dan PDF simulasi.
- Bukti ini mencakup pengujian teknis pada lingkungan terpisah. Persetujuan pengguna KJPP, HTTPS, penggantian sandi demo, dan verifikasi cadangan rilis masih perlu ditangani sebelum penggunaan operasional.
