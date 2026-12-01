<?php

helper('url');
?>
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Profil layanan</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Tentang perpustakaan</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-slate-600">
            WebsitePerpustakaan adalah sistem informasi untuk membantu pengelolaan inventaris dan sirkulasi koleksi. Anggota dapat menelusuri buku, melihat ketersediaan, dan memantau riwayat peminjaman melalui satu portal.
        </p>
    </div>
</section>

<section class="mx-auto grid max-w-6xl grid-cols-1 gap-4 px-4 py-8 sm:gap-6 sm:px-6 md:grid-cols-2 lg:grid-cols-3 lg:px-8">
    <article class="rounded-lg border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Tujuan digitalisasi</h2>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            Digitalisasi membantu pencatatan koleksi dan transaksi lebih konsisten, mengurangi ketergantungan pada pencatatan manual, serta memberi informasi stok yang mudah diperiksa oleh petugas dan anggota.
        </p>
        <ul class="mt-4 space-y-2 text-sm leading-6 text-slate-600">
            <li>Inventaris buku dikelompokkan menurut kategori dan kode rak.</li>
            <li>Perubahan stok mengikuti pencatatan peminjaman dan pengembalian.</li>
            <li>Anggota dapat mencari katalog berdasarkan judul, penulis, atau ISBN.</li>
        </ul>
    </article>

    <article class="rounded-lg border border-slate-200 bg-white p-6">
        <h2 class="text-lg font-semibold text-slate-900">Integrasi Google Books API</h2>
        <p class="mt-3 text-sm leading-6 text-slate-600">
            Saat petugas memasukkan ISBN, sistem dapat meminta metadata buku seperti judul, penulis, penerbit, tahun terbit, sinopsis, dan sampul dari Google Books API. Data tersebut membantu mempercepat pengisian; petugas tetap memeriksa kecocokan metadata sebelum menyimpan buku ke katalog.
        </p>
        <p class="mt-4 text-sm leading-6 text-slate-600">
            Integrasi menggunakan ISBN sebagai kata kunci pencarian. Hasil layanan eksternal dapat berbeda kelengkapannya, sehingga informasi penting perlu diverifikasi terhadap buku fisik.
        </p>
    </article>

    <article class="rounded-lg border border-slate-200 bg-white p-5 sm:p-6 md:col-span-2 lg:col-span-3">
        <h2 class="text-lg font-semibold text-slate-900">Kontak dan jam operasional</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Informasi layanan</h3>
                <p class="mt-1 text-sm leading-6 text-slate-600">Untuk bantuan keanggotaan atau informasi koleksi, hubungi petugas perpustakaan secara langsung.</p>
            </div>
            <div>
                <h3 class="text-sm font-semibold text-slate-800">Jam layanan</h3>
                <p class="mt-1 text-sm leading-6 text-slate-600">Senin–Jumat, pukul 08.00–16.00 WIB.</p>
            </div>
        </div>
    </article>
</section>
<?= $this->endSection() ?>
