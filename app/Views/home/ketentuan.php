<?php

helper('url');
?>
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Panduan anggota</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Ketentuan dan alur peminjaman</h1>
        <p class="mt-4 max-w-3xl text-base leading-7 text-slate-600">
            Ikuti alur berikut untuk meminjam koleksi dan mengembalikannya sesuai tenggat waktu.
        </p>
    </div>
</section>

<section class="mx-auto max-w-4xl space-y-4 px-4 py-10 sm:px-6 lg:px-8">
    <article class="rounded-lg border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-900">1. Pendaftaran anggota</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Pengunjung dapat mendaftar melalui halaman Daftar Anggota dengan nama, email, nomor HP, dan kata sandi. Setelah pendaftaran berhasil, masuk menggunakan email dan kata sandi tersebut. Akun hasil pendaftaran memiliki peran anggota.
        </p>
        <a class="mt-4 inline-flex text-sm font-semibold text-blue-700 hover:text-blue-800"
           href="<?= esc(site_url('register'), 'attr') ?>">Daftar sebagai anggota</a>
    </article>

    <article class="rounded-lg border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-900">2. Memilih dan meminjam buku</h2>
        <ol class="mt-2 list-inside list-decimal space-y-2 text-sm leading-6 text-slate-600">
            <li>Masuk ke akun anggota, lalu cari buku dari katalog berdasarkan judul, penulis, ISBN, atau kategori.</li>
            <li>Pastikan jumlah stok tersedia lebih dari nol sebelum mengirim permintaan pinjam.</li>
            <li>Setelah transaksi berhasil, sistem mencatat tanggal pinjam dan tanggal jatuh tempo.</li>
        </ol>
    </article>

    <article class="rounded-lg border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-900">3. Masa pinjam dan pengembalian</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Masa peminjaman adalah 7 hari sejak tanggal pinjam. Periksa tanggal jatuh tempo pada riwayat peminjaman dan kembalikan buku tepat waktu. Status pengembalian diperbarui setelah petugas perpustakaan mengonfirmasi buku diterima.
        </p>
    </article>

    <article class="rounded-lg border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-900">4. Larangan peminjaman ganda</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Anggota tidak dapat meminjam salinan lain dari judul yang sama selama masih memiliki transaksi aktif untuk buku tersebut. Setelah buku dikembalikan, anggota dapat mengajukan peminjaman lagi jika stok tersedia.
        </p>
    </article>

    <article class="rounded-lg border border-slate-200 bg-white p-5 sm:p-6">
        <h2 class="font-semibold text-slate-900">5. Denda keterlambatan</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">
            Buku yang dikembalikan setelah tanggal jatuh tempo dikenakan denda Rp1.000 per hari keterlambatan. Denda dihitung berdasarkan selisih hari sampai tanggal pengembalian dicatat.
        </p>
    </article>
</section>
<?= $this->endSection() ?>
