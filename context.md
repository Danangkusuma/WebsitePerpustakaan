# Context & Standar Pengembangan — Website Perpustakaan

## 1. Peran & Konteks Proyek

Proyek ini adalah aplikasi web akademik menggunakan **CodeIgniter 4** (PHP 8.1+) dengan arsitektur bersih, mudah dipresentasikan, dan terbebas dari kompleksitas yang tidak perlu.

## 2. ATURAN UTAMA: DILARANG AI SLOP

Setiap kode, tampilan UI, dan teks yang dihasilkan WAJIB mematuhi aturan berikut:

### A. Larangan Slop pada Kode & Arsitektur

- **Tulis kode lengkap dan siap jalan:** Dilarang menulis placeholder seperti `// TODO: tambahkan logika di sini`, `// ... kode lainnya`, atau fungsi kosong.
- **Jangan over-engineering:** Gunakan pola standar CodeIgniter 4 (`Model`, `Controller`, `Filter`, `Library`). Jangan membuat abstraksi berlapis, Repository Pattern rumit, atau Service Container buatan sendiri.
- **Komentar seperlunya:** Jangan menulis komentar yang menjelaskan sintaks yang sudah jelas (contoh buruk: `// Simpan data ke database`). Berikan komentar hanya pada aturan bisnis spesifik (contoh: rumus perhitungan denda atau penanganan timeout API).
- **Gunakan fitur bawaan CI4:** Wajib gunakan `$allowedFields`, CSRF protection (`csrf_field()`), `Services::curlrequest()`, `esc()` pada seluruh output View untuk mencegah XSS, serta `env('GOOGLE_BOOKS_API_KEY')` untuk membaca API Key.

### B. Larangan Slop pada Antarmuka (UI/UX)

- **Desain utilitarian & bersih:** Gunakan palet warna netral (`slate` / `zinc` untuk latar dan batas tabel) dengan satu warna aksen utama (`blue-600` atau `emerald-600`).
- **Dilarang dekorasi murahan:** Jangan gunakan gradien warna-warni mencolok (ungu/pink neon), bayangan berlebihan (`shadow-2xl`), animasi memantul (`animate-bounce`), atau hero section bergaya landing page pemasaran di dalam halaman dashboard.
- **Dilarang emoji di elemen UI:** Jangan menaruh emoji pada tombol, label menu, judul tabel, atau pesan alert sistem. Gunakan teks yang tegas dan ikon SVG minimal bila perlu.
- **Tampilkan error dengan jelas:** Setiap form wajib menampilkan pesan validasi spesifik per field dan pesan gagal saat ISBN tidak ditemukan di Google Books API.

### C. Larangan Slop pada Data & Konten

- **Dilarang teks placeholder klise:** Jangan pernah menggunakan `"Lorem ipsum"`, `"John Doe"`, `"Jane Doe"`, `"Test Book 123"`, atau `"user@example.com"`.
- **Gunakan data realistis Indonesia:** Gunakan judul buku nyata (misalnya buku pemrograman, jaringan komputer, atau basis data dengan nomor ISBN asli), nama anggota yang wajar, dan format tanggal/mata uang Indonesia (`Rp`).

## 3. Konvensi Teknis Wajib

- **Database Transaction:** Setiap mutasi stok buku (peminjaman & pengembalian) wajib dibungkus `$db->transStart()` dan `$db->transComplete()`.
- **HTTP Request Eksternal:** Panggilan ke Google Books API wajib menggunakan timeout (maksimal 5 detik) dan blok `try-catch` agar aplikasi tidak crash saat koneksi internet terputus.
- **Keamanan Password:** Gunakan `password_hash(..., PASSWORD_DEFAULT)` dan `password_verify()`.
