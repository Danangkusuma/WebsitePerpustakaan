# Arsitektur Sistem — Website Perpustakaan (CI4 + Google Books API)

## 1. Ringkasan Sistem

Aplikasi manajemen peminjaman buku perpustakaan berbasis **CodeIgniter 4** dengan integrasi **Google Books API** untuk pengisian otomatis metadata buku (judul, penulis, penerbit, tahun terbit, sinopsis, dan URL sampul) berdasarkan nomor ISBN.

## 2. Tech Stack

- **Backend:** PHP 8.1+, CodeIgniter 4 (MVC)
- **Database:** MySQL / MariaDB
- **External API:** Google Books API v1 (`https://www.googleapis.com/books/v1/volumes`) via `CodeIgniter\HTTP\CURLRequest`
- **Frontend:** Tailwind CSS, Vanilla JavaScript (`fetch` API untuk AJAX ISBN lookup)

## 3. Struktur Direktori Utama

    WebsitePerpustakaan/
    ├── app/
    │   ├── Config/
    │   │   ├── Filters.php              # Registrasi alias 'auth' dan 'role'
    │   │   └── Routes.php               # Definisi rute publik, anggota, dan admin
    │   ├── Commands/
    │   │   └── FetchBooksApi.php         # Pengisian koleksi dari Google Books API
    │   ├── Controllers/
    │   │   ├── Home.php                  # Portal publik, katalog, dan detail buku
    │   │   ├── AuthController.php       # Login, register, logout
    │   │   ├── DashboardController.php  # Ringkasan statistik perpustakaan
    │   │   ├── CategoryController.php   # CRUD kategori & rak buku (Admin)
    │   │   ├── BookController.php       # CRUD buku + endpoint AJAX cek ISBN
    │   │   └── BorrowingController.php  # Transaksi pinjam, kembali, hitung denda
    │   ├── Database/
    │   │   ├── Migrations/              # Skema tabel users, categories, books, borrowings
    │   │   └── Seeds/                   # Data awal akun admin, kategori, dan sampel buku
    │   ├── Filters/
    │   │   ├── AuthFilter.php           # Proteksi halaman wajib login
    │   │   └── RoleFilter.php           # Pembatasan hak akses admin vs anggota
    │   ├── Libraries/
    │   │   └── GoogleBooks.php          # Wrapper HTTP client ke Google Books API
    │   ├── Models/
    │   │   ├── UserModel.php
    │   │   ├── CategoryModel.php
    │   │   ├── BookModel.php
    │   │   └── BorrowingModel.php
    │   └── Views/
    │       ├── layouts/                 # Layout publik dan template aplikasi
    │       ├── home/                    # Home, tentang, katalog, detail, dan ketentuan
    │       ├── auth/                    # Halaman login & registrasi
    │       ├── dashboard/               # Statistik ringkas
    │       ├── categories/              # CRUD kategori
    │       ├── books/                   # Katalog buku & form tambah/edit dengan auto-fill ISBN
    │       └── borrowings/              # Riwayat pinjam & konfirmasi pengembalian
    ├── architecture.md
    ├── context.md
    └── .env                             # Menyimpan kredensial DB & GOOGLE_BOOKS_API_KEY

## 4. Skema Database (ERD)

### `users`

- `id` INT PK AUTO_INCREMENT
- `nama` VARCHAR(100)
- `email` VARCHAR(100) UNIQUE
- `password` VARCHAR(255)
- `no_hp` VARCHAR(20)
- `role` ENUM('admin', 'anggota') DEFAULT 'anggota'
- `created_at`, `updated_at` DATETIME

### `categories`

- `id` INT PK AUTO_INCREMENT
- `nama_kategori` VARCHAR(100)
- `kode_rak` VARCHAR(20)
- `created_at`, `updated_at` DATETIME

### `books`

- `id` INT PK AUTO_INCREMENT
- `category_id` INT FK -> `categories.id`
- `isbn` VARCHAR(20) UNIQUE
- `judul` VARCHAR(255)
- `penulis` VARCHAR(150)
- `penerbit` VARCHAR(100)
- `tahun_terbit` YEAR
- `sinopsis` TEXT NULL
- `cover_url` VARCHAR(255) NULL
- `stok_total` INT DEFAULT 1
- `stok_tersedia` INT DEFAULT 1
- `created_at`, `updated_at` DATETIME

### `borrowings`

- `id` INT PK AUTO_INCREMENT
- `user_id` INT FK -> `users.id`
- `book_id` INT FK -> `books.id`
- `kode_transaksi` VARCHAR(30) UNIQUE
- `tgl_pinjam` DATE
- `tgl_jatuh_tempo` DATE
- `tgl_kembali` DATE NULL
- `denda` INT DEFAULT 0
- `status` ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam'
- `created_at`, `updated_at` DATETIME

## 5. Alur Data Kritis

1. **Auto-Fill ISBN (AJAX):**
   `Form Input ISBN` -> `GET /books/lookup-isbn/{isbn}` -> `BookController::lookupIsbn()` -> `GoogleBooks::fetchByIsbn()` -> JSON response -> Mengisi field form otomatis.
2. **Transaksi Peminjaman:**
   Validasi `stok_tersedia > 0` -> Mulai DB Transaction (`transStart()`) -> Insert ke `borrowings` -> Kurangi `books.stok_tersedia` sebesar 1 -> `transComplete()`.
3. **Pengembalian & Denda:**
   Hitung selisih hari `tgl_kembali - tgl_jatuh_tempo`. Jika positif, `denda = selisih_hari * 1000` (Rp1.000/hari). Update status ke `dikembalikan` dan tambah `books.stok_tersedia` sebesar 1 dalam satu DB Transaction.

## 6. Portal Publik dan Pengisian Koleksi

- Portal publik tersedia di `/`, `/about`, `/katalog`, `/katalog/{id}`, dan `/ketentuan`. Katalog mendukung pencarian, filter kategori, dan paginasi; rute dashboard serta transaksi tetap dilindungi autentikasi.
- Jalankan `php spark books:fetch` untuk mengambil minimal 50 buku unik ber-ISBN valid dari Google Books API. Perintah memerlukan `GOOGLE_BOOKS_API_KEY` dan kategori Informatika yang sudah tersedia di database.
