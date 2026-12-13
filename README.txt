SIA ITI - Laravel

Aplikasi Laravel berada di folder laravel-app. Buka folder tersebut di VS Code
atau jalankan perintah Artisan dari folder itu.

Persiapan lokal:
1. Pastikan PHP 8.2+, Composer, dan PostgreSQL tersedia.
2. Salin laravel-app/.env.example menjadi laravel-app/.env, lalu isi konfigurasi
   database lokal. Jangan unggah file .env atau kredensial.
3. Dari folder laravel-app, jalankan:
   C:\xampp\php\php.exe artisan migrate
   C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
4. Buka http://127.0.0.1:8000/login.

Panduan lengkap, status migrasi, dan perintah pembuatan akun tersedia di
laravel-app/README.md. Beberapa halaman masih menggunakan lapisan kompatibilitas
PHP di laravel-app/legacy; jangan pindahkan folder tersebut. Data akademik
prototipe belum semuanya siap untuk penggunaan produksi.
