# UAS Praktikum Pemrograman Web - Paket A: Reservasi Ruang Kampus

Aplikasi Laravel 12 untuk pengajuan penggunaan ruang kampus oleh pemohon dan keputusan admin fasilitas.

## Menjalankan secara lokal

Prasyarat: PHP 8.2 atau lebih baru, Composer, MySQL, ekstensi `pdo_mysql` dan `pdo_sqlite`.

```bash
composer install
cp .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE IF NOT EXISTS uas_paket_a CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
# sesuaikan DB_USERNAME dan DB_PASSWORD pada .env dengan akun MySQL lokal
php artisan migrate:fresh --seed
php artisan serve
```

Buka `http://127.0.0.1:8000`. Aplikasi memakai MySQL (`uas_paket_a`), sedangkan `php artisan test` memakai SQLite in-memory dari `phpunit.xml` sehingga data MySQL tidak berubah.

## Akun uji

| Nama | Email | Password | Peran |
| --- | --- | --- | --- |
| admin | admin@kampus.test | password | admin |
| pemohon_1 | pemohon1@kampus.test | password | pemohon |
| pemohon_2 | pemohon2@kampus.test | password | pemohon |

## Data awal

- Ruang: RG01 Lab Komputer, RG02 Ruang Seminar.
- Permintaan: RS01 milik pemohon_1 (RG01, menunggu), RS02 milik pemohon_2 (RG02, menunggu).

## Alur aplikasi

- Pemohon membuat permintaan, melihat daftar miliknya, dan membatalkan permintaan miliknya yang masih menunggu.
- Admin melihat semua permintaan lalu memutuskan permintaan berstatus menunggu menjadi disetujui atau ditolak dengan catatan keputusan.
- `user_id`, `kode`, dan status awal ditetapkan di server. Aturan akses diperiksa melalui `PermintaanPolicy`.
- Pembatalan menghapus permintaan berstatus menunggu milik pemohon yang login.

## Pengujian

```bash
php artisan test
```

Sembilan pengujian fitur mencakup enam skenario wajib, penetapan pemilik dan status awal di server, keluaran catatan aman, serta token CSRF. Pengujian otomatis memakai SQLite in-memory dari `phpunit.xml`, bukan database MySQL aplikasi.

## Struktur utama

- `app/Models`: `User`, `Ruang`, `Permintaan`.
- `app/Http/Controllers`: `AuthController`, `PermintaanController`.
- `app/Policies/PermintaanPolicy.php`.
- `app/Support/KodePermintaan.php`.
- `database/migrations`, `database/seeders/DatabaseSeeder.php`.
- `resources/views`: layout, login, daftar, form buat, detail, dan form keputusan.
- `tests/Feature/PermintaanTest.php`.
- `docs/laporan.pdf`: laporan UAS maksimal dua halaman.
