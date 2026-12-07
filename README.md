# Inventaris IT

Aplikasi pencatatan inventaris perangkat teknologi informasi untuk satuan kerja. Dibangun dengan Laravel 13, PHP 8.4, dan SQLite (tanpa server basis data terpisah), CSS lokal tanpa build step.

## Fitur

- Daftar perangkat dengan pencarian (kode, nama, merek, nomor seri, lokasi) dan filter kategori/kondisi
- Ringkasan: total unit, kondisi baik, perlu perbaikan, nilai inventaris
- CRUD lengkap: tambah, lihat detail, ubah, hapus
- Validasi server-side dengan pesan bahasa Indonesia; kode inventaris unik
- Paginasi 10 baris per halaman
- Login petugas: proteksi CSRF, hash bcrypt, pembatasan percobaan masuk
- Antarmuka responsif (desktop, tablet, ponsel)
- 9 feature test (PHPUnit) untuk alur utama

## Tangkapan layar

| Daftar perangkat | Detail | Tambah | Mobile |
|---|---|---|---|
| ![Daftar](preview-daftar.png) | ![Detail](preview-detail.png) | ![Tambah](preview-tambah.png) | ![Mobile](preview-mobile.png) |

## Kebutuhan

- PHP 8.3+ dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`
- Composer 2
- Tidak perlu MySQL, tidak perlu Node/npm (CSS statis di `public/css/app.css`)

## Menjalankan

```bash
cd inventaris-it
composer install            # hanya jika folder vendor belum ada
cp .env.example .env        # pastikan DB_CONNECTION=sqlite
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed

php artisan serve
```

Buka http://127.0.0.1:8000 — diarahkan ke halaman login.

Akun petugas dibuat dari variabel `.env` (tidak ada sandi yang di-hardcode di repo):

```env
ADMIN_NAME="Nama Petugas"
ADMIN_EMAIL=petugas@contoh.go.id
ADMIN_PASSWORD=sandi-yang-kuat
```

```bash
php artisan db:seed --class=UserSeeder
```

Untuk mengulang basis data dari nol:

```bash
php artisan migrate:fresh --seed
```

## Struktur penting

| Berkas | Isi |
|---|---|
| `app/Models/Perangkat.php` | Model, konstanta kategori/kondisi, scope pencarian |
| `app/Http/Controllers/PerangkatController.php` | Resource controller |
| `app/Http/Controllers/AuthController.php` | Login, logout, pembatasan percobaan |
| `app/Http/Requests/PerangkatRequest.php` | Aturan validasi |
| `database/migrations/*_create_perangkats_table.php` | Skema tabel |
| `database/seeders/PerangkatSeeder.php` | 12 data contoh |
| `database/seeders/UserSeeder.php` | Akun admin dari `.env` |
| `resources/views/perangkat/` | Halaman index, create, edit, show, partial form |
| `resources/views/auth/login.blade.php` | Halaman masuk |
| `public/css/app.css` | Seluruh gaya antarmuka |
| `lang/id/validation.php` | Pesan validasi bahasa Indonesia |

## Keamanan

- Semua route data dilindungi middleware `auth`
- Form memakai `@csrf`; POST tanpa token ditolak (419)
- Sandi disimpan sebagai hash bcrypt
- Session ID diperbarui saat login, dihapus saat logout
- Pesan gagal login bersifat umum (tidak membocorkan email terdaftar)
- Maksimal 5 percobaan gagal per email + IP, terkunci 60 detik
- Cookie sesi `secure` + `httponly` + `samesite=lax` saat diakses lewat HTTPS

Jangan commit `.env` atau `database/*.sqlite` — keduanya sudah masuk `.gitignore`.

## Pengujian

```bash
php artisan test
```

## Catatan produksi

- Set `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` yang benar di `.env`
- Arahkan document root web server ke folder `public/`
- Di belakang reverse proxy/tunnel HTTPS, aktifkan `trustProxies` dan paksa skema `https` (sudah ditangani di `bootstrap/app.php` dan `AppServiceProvider`)

## Lisensi

MIT
