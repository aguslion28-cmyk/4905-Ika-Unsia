# IKA UNSIA — Portal Alumni

Starter project sistem informasi Ikatan Keluarga Alumni Universitas Siber Asia.

## Stack
- PHP 8.4
- Laravel Framework 13.x (target rilis 13.5; composer menggunakan constraint kompatibel `^13.0`)
- MySQL
- Blade, CSS, JavaScript, Vite

> Paket `vendor/` dan `node_modules/` tidak disertakan. Jalankan instalasi dependensi pada komputer pengembangan yang memiliki koneksi internet.

## Instalasi (Windows/XAMPP)
1. Ekstrak folder `ika-unsia-laravel` ke direktori kerja.
2. Pastikan PHP CLI 8.4 dan Composer tersedia. Aktifkan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `xml`.
3. Buat database MySQL bernama `ika_unsia` (collation `utf8mb4_unicode_ci`).
4. Jalankan:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
5. Sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD di `.env`.
6. Jalankan:
   ```bash
   php artisan migrate --seed
   npm install
   npm run build
   php artisan storage:link
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000`.

## Akun awal
- Email: `admin@ikaunsia.ac.id`
- Password awal: `ChangeMe123!`
- Role: `superadmin`

**Segera ganti password akun awal setelah login.** Jangan gunakan kredensial seed pada server produksi.

## Modul yang disediakan
- Dashboard publik berpedoman pada gambar referensi (header, sidebar, hero, ringkasan organisasi, lowongan, agenda, alumni tracking, bisnis, iklan/promosi).
- Registrasi, login, logout berbasis Laravel Auth, session regeneration, hashing password.
- Profil alumni dan pengaturan privasi publik.
- Direktori alumni terverifikasi dengan pencarian nama/NIM.
- Data lowongan, agenda, bisnis, promosi dan informasi organisasi melalui database.
- Panel pengelola dengan ringkasan dan form tambah lowongan, agenda, bisnis, promosi, serta informasi organisasi.
- Middleware role `admin`, `superadmin`, `manager`.

## Catatan ruang lingkup MVP
Ini merupakan fondasi aplikasi awal yang siap dikembangkan, bukan klaim bahwa seluruh fitur lanjutan sudah selesai. Moderasi lengkap, CRUD edit/hapus, unggah media dengan validasi, kartu alumni QR, forum interaktif, notifikasi, peta alumni, filter direktori AJAX, audit log, verifikasi email, reset password via email, dan pengujian penetrasi masih perlu tahap implementasi lanjutan sebelum produksi. Halaman modul yang belum memiliki workflow penuh diberi status/konten awal.

## Keamanan sebelum produksi
- Ubah password superadmin.
- Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` sesuai domain.
- Gunakan HTTPS, SMTP, backup database terjadwal.
- Buat akun admin personal; hindari berbagi akun.
- Terapkan verifikasi email dan MFA bila diaktifkan untuk deployment.
- Review role/permission dan kebijakan privasi sebelum membuka direktori publik.
