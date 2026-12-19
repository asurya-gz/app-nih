# Desain kelas dan data FILEA

Acuan desain adalah kode aplikasi pada `d792338`, tujuh migrasi dalam [database/migrations](../database/migrations), dan pemeriksaan struktur MySQL VPS. Lihat [diagram interaksi](ICONIX.md) untuk urutan tindakan.

## Diagram kelas

Diagram memuat kelas yang terlibat langsung dalam sembilan use case. Operasi middleware dan layanan Laravel diringkas agar jalur utama mudah dibaca.

```mermaid
classDiagram
    class User {
        +nama
        +email
        +role
        +is_active
        +permissions()
        +hasArchiveAccess(category, action)
    }
    class Permission {
        +slug
        +nama
        +groupby
        +getRecord()
    }
    class Document {
        +CATEGORIES
        +TITLES
        +ACTIONS
        +number
        +category
        +uploaded_by
    }
    class DocumentPolicy {
        +viewAny(user, category)
        +create(user, category)
        +view(user, document)
        +update(user, document)
        +download(user, document)
        +delete(user, document)
        +restore(user, document)
    }
    class Activity {
        +record(action, object, result, category)$
    }
    class ArchiveController {
        +index()
        +create()
        +save()
        +show()
        +edit()
        +download()
        +destroy()
        +restore()
    }
    class UserController {
        +insert()
        +update()
        +delete()
    }
    class AuthController {
        +auth_login()
        +logout()
    }
    class DashboardController {
        +dashboard()
    }
    class ActivityController {
        +__invoke()
    }
    User "*" -- "*" Permission : permission_user
    User "1" -- "0..*" Document : mengunggah
    DocumentPolicy ..> User : memeriksa izin
    DocumentPolicy ..> Document : memeriksa pemilik
    ArchiveController ..> DocumentPolicy : otorisasi
    ArchiveController ..> Document : mengelola
    DashboardController ..> Document : menghitung
    DashboardController ..> DocumentPolicy : membatasi
    UserController ..> User : mengelola
    UserController ..> Permission : menyusun pilihan
    AuthController ..> User : autentikasi
    ActivityController ..> User : filter pelaku
    AuthController ..> Activity
    ArchiveController ..> Activity
    UserController ..> Activity
```

`Activity` menulis log melalui query builder. `ActivityController` membaca tabel log secara langsung. Revisi juga ditulis melalui query builder. Metode `UserController.delete` menonaktifkan akun. Metode `ArchiveController.destroy` memakai penghapusan lunak.

## Diagram relasi MySQL

```mermaid
erDiagram
    users ||--o{ permission_user : mendapat
    permission ||--o{ permission_user : diberikan
    users ||--o{ documents : mengunggah
    users ||--o{ document_revisions : mengganti
    documents ||--o{ document_revisions : memiliki
    users |o--o{ activity_logs : melakukan
    users {
        bigint id PK
        varchar nama
        varchar email UK
        enum role
        boolean is_active
    }
    permission {
        bigint id PK
        varchar nama
        varchar slug UK
        varchar groupby
    }
    permission_user {
        bigint id PK
        bigint user_id FK
        bigint permission_id FK
    }
    documents {
        bigint id PK
        varchar category
        smallint year
        varchar number
        varchar path UK
        bigint uploaded_by FK
        timestamp deleted_at
    }
    document_revisions {
        bigint id PK
        bigint document_id FK
        bigint replaced_by FK
        varchar path UK
        timestamp replaced_at
    }
    activity_logs {
        bigint id PK
        bigint user_id FK
        varchar action
        varchar category
        bigint object_id
        varchar result
        timestamp created_at
    }
```

Enam garis mewakili enam kunci asing fisik. Akun dapat memiliki banyak izin dan satu izin dapat digunakan banyak akun. Pasangan `user_id` dan `permission_id` unik. Setiap arsip memiliki satu pengunggah dan dapat memiliki beberapa revisi berkas.

## Kamus data

Kolom bertanda `?` boleh bernilai NULL. ID utama keenam tabel bertipe BIGINT UNSIGNED AUTO_INCREMENT. Kolom referensi ID bertipe BIGINT UNSIGNED. Singkatan V255 berarti VARCHAR(255) dan TS berarti TIMESTAMP.

| Tabel | Kolom dan tipe | Makna dan aturan |
|---|---|---|
| users | nama V255, email V255, password V255 | Nama tampilan, email unik, hash kata sandi |
| users | role ENUM, is_active TINYINT(1) | admin atau karyawan. Nilai awal aktif adalah 1 |
| users | email_verified_at TS?, remember_token VARCHAR(100)? | Waktu verifikasi dan token autentikasi persisten |
| permission | nama V255, slug V255, groupby V255 | Label tindakan, kode unik seperti lpa.download, dan kelompok kategori |
| permission_user | user_id, permission_id | Relasi akun dan izin. Kedua FK memakai penghapusan berantai |
| documents | category VARCHAR(20), year SMALLINT UNSIGNED, number VARCHAR(150) | Kombinasi unik, termasuk dokumen terhapus. Tahun dan tanggal dimasukkan terpisah |
| documents | title V255, document_date DATE | Judul dan tanggal dokumen |
| documents | path V255, original_name V255, mime_type V255, size BIGINT UNSIGNED | Lokasi privat unik, nama unduhan, tipe PDF, dan ukuran dalam byte |
| documents | uploaded_by, deleted_at TS? | Pemilik awal dan waktu hapus lunak |
| document_revisions | document_id, replaced_by, replaced_at TS | Arsip induk, pengguna yang mengganti berkas, dan waktu penggantian |
| document_revisions | path V255, original_name V255 | Lokasi unik dan nama berkas lama. Metadata lengkap versi lama tidak disalin |
| activity_logs | user_id?, action V255, result V255 | Pelaku opsional, kode tindakan, hasil success, denied, atau failed |
| activity_logs | category V255?, object_id BIGINT UNSIGNED?, created_at TS | Kategori jika relevan, nomor objek dan waktu kejadian. Object ID dapat merujuk ke akun atau dokumen tanpa FK |
| users, permission, permission_user, documents | created_at TS?, updated_at TS? | Waktu pencatatan dan perubahan |

Penghapusan fisik pelaku membuat `activity_logs.user_id` bernilai NULL. Tampilan log mengambil nama akun saat ini. Data waktu ditampilkan dalam WIB melalui konversi dari UTC. PDF disimpan pada disk privat `archives`. Tabel hanya menyimpan lokasi dan metadata.

### Tabel lain

| Tabel | Fungsi |
|---|---|
| lpas | Struktur lama dengan id, nomor INT unik, tahun INT dan penanda waktu termasuk deleted_at. Modul aktif membaca documents |
| sessions | ID sesi, referensi pengguna opsional, alamat IP, user agent, payload, dan waktu aktivitas terakhir |
| password_reset_tokens | Email, token dan waktu pembuatan |
| cache, cache_locks | Nilai cache serta pemilik dan masa berlaku kunci |
| jobs, job_batches, failed_jobs | Antrean, status kelompok pekerjaan, dan rincian kegagalan |
| migrations | Riwayat nama migrasi dan nomor batch |

## Pemetaan SQLite ke MySQL

| Sumber | Tujuan | Perlakuan |
|---|---|---|
| users | users | Pertahankan ID, identitas, hash, peran dan waktu. Tambahkan is_active dengan nilai awal 1. Jangan menyalin sandi mentah |
| permission dan permission_user | Tabel bernama sama | Pertahankan relasi berdasarkan ID. Pada snapshot lama tabel kosong. Seeder mengisi 12 kode izin dari tiga kategori dan empat tindakan |
| lpas | lpas | Migrasi awal mempertahankan struktur lama. Snapshot memuat nol baris. Tidak ada konversi otomatis ke documents |
| lpas jika ditemukan data lain | documents | Rencana bersyarat. Salin nomor sebagai teks, tahun, kategori lpa dan waktu hapus. Verifikasi judul, tanggal, pengunggah dan PDF asli dahulu. Tandai data yang belum lengkap |
| password_reset_tokens, jobs, job_batches, failed_jobs | Tabel bernama sama | Tabel kosong pada snapshot. Periksa kebutuhan dan masa berlaku sebelum pemindahan berikutnya |
| sessions, cache, cache_locks | Tabel baru kosong | Sesi berakhir dan pengguna masuk ulang |
| migrations | Riwayat migrasi MySQL | Laravel membentuk skema tujuan melalui migrasi |
| Tanpa padanan lama | documents, document_revisions, activity_logs | Tabel baru diisi oleh alur arsip dan pencatatan aktivitas |

Simulasi pada database terpisah memverifikasi satu akun, hash dan peran yang cocok, tujuh migrasi serta 12 izin. Untuk pemulihan rilis berikutnya gunakan cadangan MySQL beserta disk privat yang sesuai. Rujuk [hasil verifikasi rilis](RilisFase7.md).
