# WebsitePerpustakaan

Sistem informasi perpustakaan berbasis CodeIgniter 4 untuk katalog buku, inventaris, dan transaksi peminjaman.

## Menjalankan secara lokal

1. Salin `.env.example` menjadi `.env`.
2. Isi konfigurasi database dan `GOOGLE_BOOKS_API_KEY` sesuai kebutuhan.
3. Jalankan `composer install`.
4. Jalankan migrasi dengan `php spark migrate`.
5. Untuk data awal, atur `SEED_ADMIN_PASSWORD` dan `SEED_MEMBER_PASSWORD`, lalu jalankan `php spark db:seed DatabaseSeeder`.
6. Jalankan aplikasi dengan `php spark serve`.

Seed akun hanya mengambil kata sandi dari environment dan menyimpannya menggunakan hash. Akun dengan email yang sudah ada tidak ditimpa.

## Deploy ke Render

1. Hubungkan repository GitHub ke Render sebagai **Web Service** dan pilih runtime **Docker**. Render akan membangun image dari `Dockerfile`.
2. Hubungkan database MySQL/MariaDB yang dapat diakses dari service Render.
3. Atur environment variables service:
   - `CI_ENVIRONMENT=production`
   - `APP_BASE_URL` dengan URL publik service dan garis miring di akhir
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`, dan `DB_PORT`
   - `GOOGLE_BOOKS_API_KEY` untuk fitur metadata ISBN dan pengambilan koleksi
   - `SEED_ADMIN_PASSWORD` dan `SEED_MEMBER_PASSWORD` hanya saat menjalankan seed akun awal
4. Jalankan `php spark migrate` melalui Render Shell setelah konfigurasi database tersedia.
5. Jalankan `php spark db:seed DatabaseSeeder` jika memerlukan data awal. Password seed harus diatur terlebih dahulu.
6. Untuk mengimpor sedikitnya 50 buku unik dari Google Books, jalankan `php spark books:fetch` setelah `GOOGLE_BOOKS_API_KEY` dan kategori tersedia.

Container Apache menggunakan nilai `PORT` yang diberikan Render dan menyajikan aplikasi dari direktori `public/`. Jangan commit `.env` atau memasukkan kredensial ke source code.

## Pengaturan environment

`.env.example` memuat nama variabel yang diperlukan tanpa menyertakan nilai rahasia. Konfigurasi `DB_*` digunakan untuk Render dan konfigurasi `database.default.*` lama tetap didukung untuk setup lokal.
