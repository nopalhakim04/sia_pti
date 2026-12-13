# SIA ITI - Migrasi Laravel

Aplikasi Laravel 12 berada di folder ini. Jalankan Composer dan Artisan dari
direktori ini.

## Status migrasi

- Kerangka Laravel, konfigurasi PostgreSQL, autentikasi, dan pembatasan awal
  peran telah disiapkan.
- Beberapa halaman kompatibilitas PHP dan asetnya berada di `legacy/` dan
  `public/frontend/assets/`; route Laravel menampilkannya setelah login.
  Jangan pindahkan `legacy/` karena aplikasi masih memakainya.
- API storage dan unduhan materi dilayani oleh controller Laravel. Metadata
  tetap memakai tabel `sia_app_storage`; berkas unggahan disimpan privat di
  `storage/app/private/dosen_materi/`.
- Login berbasis email/kata sandi, sesi Laravel, serta middleware peran admin
  telah disiapkan. Akun dibuat melalui perintah Artisan, bukan kredensial demo
  yang disimpan di kode.
- Dashboard mahasiswa dirender melalui route, controller, dan Blade Laravel.
  Tanggal serta jadwal hariannya mengikuti hari saat ini, tetapi jadwal masih
  berupa data contoh; data tagihan tidak ditampilkan sebelum tersedia dari
  sumber database.
- Jadwal kuliah menyediakan tampilan pekan/daftar/pengumuman, navigasi tanggal,
  serta filter kelas mengikuti KRS mahasiswa. KRS dapat diubah, divalidasi,
  disimpan, dan riwayatnya dipisahkan berdasarkan akun mahasiswa.
- Migration `sia_app_storage` mempertahankan tabel yang sudah ada dan tidak
  menghapusnya saat rollback, supaya data dari aplikasi lama tetap aman.
- Halaman masih berjalan melalui lapisan kompatibilitas PHP; belum semuanya
  ditulis ulang menjadi Blade/controller Laravel. UI pengelolaan pengguna dan
  pemisahan untuk seluruh data akademik prototipe belum tersedia. Data jadwal,
  nilai, dan pengumuman masih berupa contoh bersama, sehingga belum aman untuk
  digunakan sebagai data produksi. Data KRS lama yang tersimpan dengan kunci
  global tidak otomatis dipindahkan ke akun tertentu karena pemiliknya tidak
  dapat dipastikan.
- Data PostgreSQL lama dapat dipakai dengan mengatur Laravel ke database yang
  sama. Untuk data yang hanya tersimpan di browser, gunakan halaman ekspor dari
  arsip aplikasi PHP lama jika masih tersedia, unduh JSON, lalu masuk sebagai
  admin ke menu **Impor data lama**. Impor hanya menambah kunci yang belum ada
  dan tidak menimpa data database.
  `localStorage` browser berbeda antar-origin, misalnya `localhost` dan
  `127.0.0.1:8000`, jadi gunakan ekspor/impor bila menjalankan server Laravel
  pada alamat yang berbeda.

## Persiapan lokal

1. Pastikan PHP 8.2+, Composer, dan PostgreSQL tersedia.
2. Aktifkan ekstensi `zip`, `pdo_pgsql`, dan `pgsql` di `C:\xampp\php\php.ini`
   (hapus tanda `;` pada baris ekstensi), lalu mulai ulang Apache bila memakai
   XAMPP.
3. Buka terminal VS Code pada folder `laravel-app`. Jika Composer sudah
   terpasang, pasang dependency dan buat konfigurasi lokal jika belum ada:

   ```powershell
   composer install
   if (!(Test-Path .env)) { Copy-Item .env.example .env }
   & C:\xampp\php\php.exe artisan key:generate
   ```

   Jika perintah `composer` atau `php` tidak ditemukan, pasang Composer untuk
   Windows dan gunakan executable PHP XAMPP lewat `C:\xampp\php\php.exe`.
4. Pastikan konfigurasi `.env` menggunakan PostgreSQL. Contoh nilai penting:

   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=sia_iti
   DB_USERNAME=postgres
   DB_PASSWORD=password_postgres_lokal
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

   Ganti `DB_PASSWORD` dengan password PostgreSQL lokal. Database `sia_iti`
   perlu tersedia sebelum menjalankan migration.
5. Setelah mencadangkan database, jalankan migration, buat akun admin pertama,
   lalu jalankan aplikasi dan pengujian:

   ```powershell
   & C:\xampp\php\php.exe artisan migrate
   & C:\xampp\php\php.exe artisan app:user:create
   & C:\xampp\php\php.exe artisan test
   & C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
   ```

Pilih peran `admin` saat membuat akun pertama dan gunakan kata sandi minimal
12 karakter. Buka `http://127.0.0.1:8000/login`. Jangan commit `.env` atau
kredensial database.
