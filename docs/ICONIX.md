# Analisis dan desain FILEA dengan ICONIX

Dokumentasi ini memetakan [kebutuhan FILEA](AnalisisKebutuhan.md) ke aplikasi yang diuji pada commit `d792338`. Diagram disusun setelah implementasi untuk memeriksa kesesuaian kode dan kebutuhan. Diagram tidak membuktikan urutan pengerjaan penelitian.

## Matriks keterlacakan

| ID | Use case | Robustness | Sequence | Pengujian |
|---|---|---|---|---|
| UC01 | Masuk | [R01](#r01) | [S01](#s01) | U01 |
| UC02 | Keluar | [R02](#r02) | [S02](#s02) | U02 |
| UC03 | Kelola akun dan izin | [R03](#r03) | [S03](#s03) | U03, U04 |
| UC04 | Unggah arsip | [R04](#r04) | [S04](#s04) | U05, U06, U12 |
| UC05 | Cari dan lihat arsip | [R05](#r05) | [S05](#s05) | U07, U08 |
| UC06 | Unduh PDF | [R06](#r06) | [S06](#s06) | U04, U08, U09 |
| UC07 | Ubah arsip | [R07](#r07) | [S07](#s07) | U06, U10, U12 |
| UC08 | Hapus lunak dan pulihkan | [R08](#r08) | [S08](#s08) | U10 |
| UC09 | Periksa aktivitas | [R09](#r09) | [S09](#s09) | U11 |

Semua sembilan use case terhubung ke [hasil U01–U12](PengujianFase6.md). U12 juga memeriksa pemulihan cadangan oleh pengelola infrastruktur. Langkah operasional itu dibahas dalam [catatan rilis](RilisFase7.md). Struktur kelas, relasi MySQL, dan pemetaan SQLite tersedia di [desain data](DesainData.md).

## Cara membaca diagram

Pada diagram robustness, aktor berinteraksi melalui antarmuka (boundary). Pengendali (control) mengolah permintaan dan mengakses entitas (entity). Panah menunjukkan kolaborasi. Urutan waktu dan cabang kegagalan dijelaskan pada diagram sequence. Label Pengguna mencakup Admin dan Pegawai. Label Admin menunjukkan aktor yang diizinkan menjalankan skenario utama.

## UC01 — Masuk

Akun nonaktif dan kata sandi salah menghasilkan pesan yang sama.

### R01

```mermaid
flowchart LR
    A(["Pengguna"]) --> B["Boundary · Formulir masuk"]
    B --> K(("Control<br/>Validasi kredensial"))
    K --> C(("Control<br/>Autentikasi akun aktif"))
    K --> E[("Entity · Akun")]
    C --> F[("Entity · Sesi")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Dashboard"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S01

Implementasi `AuthController.auth_login` · Pengujian U01

```mermaid
sequenceDiagram
    autonumber
    actor A as Pengguna
    participant B as Antarmuka
    participant C as AuthController
    participant D as MySQL
    A->>B: Kirim email dan kata sandi
    B->>C: POST /login
    C->>D: Periksa email, sandi dan status aktif
    alt Akun aktif dan kredensial cocok
        C->>D: Perbarui sesi dan catat login berhasil
        C-->>B: Arahkan ke dashboard
        B-->>A: Tampilkan menu sesuai izin
    else Akun nonaktif atau sandi salah
        C->>D: Catat percobaan gagal
        C-->>B: Kembali dengan pesan umum
        B-->>A: Tampilkan formulir masuk
    end
```

## UC02 — Keluar

Setelah keluar, permintaan baru ke panel memerlukan autentikasi ulang.

### R02

```mermaid
flowchart LR
    A(["Pengguna"]) --> B["Boundary · Menu profil"]
    B --> K(("Control<br/>Periksa sesi panel"))
    K --> C(("Control<br/>Akhiri sesi"))
    K --> E[("Entity · Sesi")]
    C --> F[("Entity · Token CSRF")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Halaman masuk"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S02

Implementasi `AuthController.logout` · Pengujian U02

```mermaid
sequenceDiagram
    autonumber
    actor A as Pengguna
    participant B as Antarmuka
    participant C as AuthController
    participant D as MySQL
    A->>B: Pilih keluar
    B->>C: GET /logout
    C->>D: Catat keluar sebelum menghapus identitas
    C->>D: Batalkan sesi dan buat ulang token CSRF
    C-->>B: Arahkan ke halaman awal
    B-->>A: Tampilkan halaman masuk
    A->>B: Buka kembali dashboard
    B->>C: GET /panel/dashboard
    C->>D: Periksa sesi
    C-->>B: 302 ke login
```

## UC03 — Kelola akun dan izin

Admin aktif terakhir dilindungi dengan penguncian baris. Menonaktifkan akun juga mencabut sesi database.

### R03

```mermaid
flowchart LR
    A(["Admin"]) --> B["Boundary · Formulir akun"]
    B --> K(("Control<br/>Validasi peran admin"))
    K --> C(("Control<br/>Simpan akun dan izin"))
    K --> E[("Entity · Akun dan peran")]
    C --> F[("Entity · Izin per kategori")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Daftar akun"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S03

Implementasi `UserController.saveAccount` · Pengujian U03, U04

```mermaid
sequenceDiagram
    autonumber
    actor A as Admin
    participant B as Antarmuka
    participant C as UserController
    participant D as MySQL
    A->>B: Kirim peran, status dan izin
    B->>C: Tambah atau ubah akun
    C->>D: Periksa sesi dan peran
    alt Pemohon bukan admin
        C->>D: Catat akses ditolak
        C-->>B: 403
    else Pemohon admin
        C->>D: Periksa email dan kunci admin aktif saat edit
        alt Email ganda atau admin terakhir akan hilang
            C-->>B: Tolak perubahan dan tampilkan kesalahan
        else Data valid
            C->>D: Simpan akun dan sinkronkan izin
            C->>D: Catat perubahan dan cabut sesi bila perlu
            C-->>B: Kembali ke daftar akun
        end
    end
```

## UC04 — Unggah arsip

Nomor unik per kategori dan tahun termasuk arsip terhapus. Pegawai dengan izin unggah saja kembali ke formulir.

### R04

```mermaid
flowchart LR
    A(["Pengguna berizin"]) --> B["Boundary · Formulir unggah"]
    B --> K(("Control<br/>Periksa izin dan PDF"))
    K --> C(("Control<br/>Simpan dokumen"))
    K --> E[("Entity · Metadata arsip")]
    C --> F[("Entity · PDF privat")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Detail atau formulir"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S04

Implementasi `ArchiveController.save` · Pengujian U05, U06, U12

```mermaid
sequenceDiagram
    autonumber
    actor A as Pengguna berizin
    participant B as Antarmuka
    participant C as ArchiveController
    participant D as MySQL
    participant F as Disk privat
    A->>B: Pilih kategori dan satu PDF
    B->>C: POST metadata dan berkas
    C->>D: Periksa izin unggah dan keunikan nomor
    alt Izin ditolak
        C-->>B: 403
    else Nomor ganda atau PDF tidak valid
        C->>D: Catat kegagalan
        C-->>B: Tampilkan kesalahan validasi
    else Valid
        C->>F: Tulis PDF dengan nama acak
        alt Gagal menulis
            C->>D: Catat kegagalan
            C-->>B: Minta pengguna mencoba kembali
        else Berkas tersimpan
            C->>D: Simpan metadata dan log dalam transaksi
            alt Transaksi gagal
                C->>F: Bersihkan berkas baru
                C->>D: Catat kegagalan
            else Transaksi berhasil
                C-->>B: Detail jika boleh melihat, atau formulir
            end
        end
    end
```

## UC05 — Cari dan lihat arsip

Dashboard memakai kumpulan kategori yang sama untuk menghitung arsip aktif dan menampilkan lima arsip terbaru.

### R05

```mermaid
flowchart LR
    A(["Pengguna berizin"]) --> B["Boundary · Daftar dan filter"]
    B --> K(("Control<br/>Batasi kategori"))
    K --> C(("Control<br/>Cari dan buka detail"))
    K --> E[("Entity · Izin lihat")]
    C --> F[("Entity · Dokumen aktif")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Hasil dan detail"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S05

Implementasi `ArchiveController.index / show` · Pengujian U07, U08

```mermaid
sequenceDiagram
    autonumber
    actor A as Pengguna berizin
    participant B as Antarmuka
    participant C as ArchiveController
    participant D as MySQL
    A->>B: Pilih kategori, kata kunci dan tahun
    B->>C: Minta daftar
    C->>D: Periksa izin lihat
    alt Tanpa izin
        C-->>B: 403
    else Diizinkan
        C->>D: Filter kategori, nomor atau judul, dan tahun
        D-->>C: Maksimal 10 baris per halaman
        alt Kosong
            C-->>B: Tampilkan keadaan kosong
        else Ada hasil
            C-->>B: Tampilkan hasil dan navigasi
            A->>B: Pilih detail
            B->>C: Minta ID pada kategori yang sama
            C->>D: Periksa kembali akses dan catat tampilan
            C-->>B: Detail atau 404 jika tidak ditemukan
        end
    end
```

## UC06 — Unduh PDF

Log sukses menandai saat server menyiapkan respons unduhan. Penerimaan seluruh byte oleh klien diverifikasi terpisah dalam pengujian.

### R06

```mermaid
flowchart LR
    A(["Pengguna berizin"]) --> B["Boundary · Tombol unduh"]
    B --> K(("Control<br/>Periksa izin terbaru"))
    K --> C(("Control<br/>Kirim berkas"))
    K --> E[("Entity · Dokumen aktif")]
    C --> F[("Entity · PDF privat")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Unduhan atau pesan"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S06

Implementasi `ArchiveController.download` · Pengujian U04, U08, U09

```mermaid
sequenceDiagram
    autonumber
    actor A as Pengguna berizin
    participant B as Antarmuka
    participant C as ArchiveController
    participant D as MySQL
    participant F as Disk privat
    A->>B: Pilih unduh
    B->>C: Minta PDF berdasarkan kategori dan ID
    C->>D: Cari dokumen aktif dalam kategori
    alt ID salah kategori atau sudah terhapus
        C-->>B: 404
    else Dokumen ditemukan
        C->>D: Periksa izin lihat dan unduh
        alt Izin dicabut
            C->>D: Catat penolakan
            C-->>B: 403
        else Diizinkan
            C->>F: Periksa keberadaan berkas
            alt PDF hilang
                C->>D: Catat kegagalan
                C-->>B: 404
            else PDF tersedia
                C->>D: Catat unduhan
                F-->>C: Aliran PDF
                C-->>B: Kirim dengan nama asli
            end
        end
    end
```

## UC07 — Ubah arsip

Pegawai harus memiliki izin lihat dan ubah serta menjadi pengunggah. Jika hanya metadata berubah, sistem tidak membuat revisi berkas.

### R07

```mermaid
flowchart LR
    A(["Pengguna berizin"]) --> B["Boundary · Formulir perubahan"]
    B --> K(("Control<br/>Validasi kepemilikan"))
    K --> C(("Control<br/>Perbarui arsip"))
    K --> E[("Entity · Dokumen dan revisi")]
    C --> F[("Entity · PDF privat")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Detail terbaru"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S07

Implementasi `ArchiveController.save / edit` · Pengujian U06, U10, U12

```mermaid
sequenceDiagram
    autonumber
    actor A as Pengguna berizin
    participant B as Antarmuka
    participant C as ArchiveController
    participant D as MySQL
    participant F as Disk privat
    A->>B: Ubah metadata atau pilih PDF pengganti
    B->>C: PUT perubahan
    C->>D: Periksa izin, pemilik dan nomor
    alt Pegawai bukan pemilik atau izin kurang
        C-->>B: 403
    else Validasi gagal
        C-->>B: Minta koreksi tanpa mengubah arsip
    else Valid
        opt Ada pengganti
            C->>F: Simpan PDF di lokasi baru
        end
        alt Penyimpanan gagal
            C->>D: Catat kegagalan, pertahankan data lama
            C-->>B: Tampilkan pesan gagal
        else Penyimpanan siap
            C->>D: Kunci baris, simpan referensi lama bila diganti
            C->>D: Perbarui metadata dan log dalam transaksi
            alt Transaksi gagal
                C->>F: Hapus unggahan baru jika ada
            else Berhasil
                C-->>B: Tampilkan detail terbaru
            end
        end
    end
```

## UC08 — Hapus lunak dan pulihkan

Penghapusan lunak mempertahankan PDF dan nomor arsip. Tidak ada operasi hapus permanen dalam rute aplikasi.

### R08

```mermaid
flowchart LR
    A(["Admin"]) --> B["Boundary · Detail dan arsip terhapus"]
    B --> K(("Control<br/>Periksa peran dan status"))
    K --> C(("Control<br/>Ubah status arsip"))
    K --> E[("Entity · Dokumen")]
    C --> F[("Entity · Penanda deleted_at")]
    C --> L[("Entity · Log aktivitas")]
    C --> G["Boundary · Daftar arsip aktif"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F,L entity
```

### S08

Implementasi `ArchiveController.destroy / restore` · Pengujian U10

```mermaid
sequenceDiagram
    autonumber
    actor A as Admin
    participant B as Antarmuka
    participant C as ArchiveController
    participant D as MySQL
    A->>B: Konfirmasi penghapusan
    B->>C: DELETE dokumen aktif
    C->>D: Periksa dokumen dan peran
    alt Bukan admin
        C-->>B: 403, status tetap
    else Admin
        C->>D: Isi deleted_at dan catat penghapusan
        C-->>B: Kembali ke daftar aktif
        A->>B: Buka arsip terhapus dan pilih pulihkan
        B->>C: POST pemulihan
        C->>D: Cari hanya data terhapus dan periksa peran
        C->>D: Kosongkan deleted_at dan catat pemulihan
        C-->>B: Kembali ke daftar aktif
    end
```

## UC09 — Periksa aktivitas

Rentang tanggal WIB diubah menjadi batas awal inklusif dan awal hari berikutnya eksklusif dalam UTC. Halaman ini hanya menyediakan akses baca.

### R09

```mermaid
flowchart LR
    A(["Admin"]) --> B["Boundary · Filter aktivitas"]
    B --> K(("Control<br/>Periksa akses admin"))
    K --> C(("Control<br/>Susun riwayat"))
    K --> E[("Entity · Log aktivitas")]
    C --> F[("Entity · Identitas pelaku")]
    C --> G["Boundary · Riwayat dalam WIB"]
    K -.-> H["Boundary · Pesan atau pengalihan"]
    classDef boundary fill:#e9f3ff,stroke:#336b99,color:#153955
    classDef control fill:#fff4d9,stroke:#b77e24,color:#543609
    classDef entity fill:#e1f6ed,stroke:#248365,color:#103e31
    class B,G,H boundary
    class K,C control
    class E,F entity
```

### S09

Implementasi `ActivityController.__invoke` · Pengujian U11

```mermaid
sequenceDiagram
    autonumber
    actor A as Admin
    participant B as Antarmuka
    participant C as ActivityController
    participant D as MySQL
    A->>B: Pilih periode, pelaku, tindakan, kategori dan hasil
    B->>C: GET /panel/activity
    C->>D: Periksa sesi dan peran
    alt Pengguna bukan admin
        C->>D: Catat penolakan
        C-->>B: 403
    else Admin
        C->>C: Validasi filter dan ubah WIB ke UTC
        C->>D: Gabungkan log dengan akun jika tersedia
        D-->>C: Maksimal 20 baris terbaru per halaman
        alt Tidak ada kecocokan
            C-->>B: Tampilkan keadaan kosong
        else Ada hasil
            C-->>B: Waktu WIB, pelaku, tindakan, objek dan hasil
        end
    end
```
