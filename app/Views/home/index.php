<?php

helper('url');
?>
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-10 sm:gap-10 sm:px-6 sm:py-14 md:grid-cols-[1.3fr_0.7fr] md:items-center md:py-20 lg:px-8">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Layanan perpustakaan digital</p>
            <h1 class="mt-3 max-w-2xl text-2xl font-semibold tracking-tight text-slate-950 sm:text-4xl lg:text-5xl">
                Kelola koleksi dan peminjaman dalam satu sistem.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600">
                WebsitePerpustakaan membantu pengelola menjaga inventaris tetap teratur dan memudahkan anggota menemukan buku serta memantau peminjaman.
            </p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <a class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
                   href="<?= esc(site_url('katalog'), 'attr') ?>">Jelajahi Katalog</a>
                <a class="w-full rounded-md border border-slate-300 bg-white px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:w-auto"
                   href="<?= esc(site_url('about'), 'attr') ?>">Tentang Sistem</a>
            </div>
        </div>
        <div class="rounded-lg border border-slate-200 bg-slate-50 p-5 sm:p-6">
            <h2 class="text-sm font-semibold text-slate-900">Fungsi sistem</h2>
            <ul class="mt-4 space-y-3 text-sm leading-6 text-slate-600">
                <li><span class="font-medium text-slate-800">Inventaris:</span> pengelolaan buku, kategori, dan kode rak.</li>
                <li><span class="font-medium text-slate-800">Ketersediaan:</span> pemantauan jumlah stok yang dapat dipinjam.</li>
                <li><span class="font-medium text-slate-800">Metadata ISBN:</span> bantuan pengisian data melalui Google Books API.</li>
                <li><span class="font-medium text-slate-800">Sirkulasi:</span> pencatatan peminjaman dan riwayat anggota.</li>
            </ul>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8" aria-labelledby="statistics-title">
    <div class="mb-4">
        <h2 id="statistics-title" class="text-lg font-semibold text-slate-900">Ringkasan perpustakaan</h2>
        <p class="mt-1 text-sm text-slate-600">Statistik koleksi dan keanggotaan terkini.</p>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
        <article class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-600">Total judul</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-950"><?= esc(number_format((int) $statistics['total_books'], 0, ',', '.')) ?></p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-600">Eksemplar tersedia</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-950"><?= esc(number_format((int) $statistics['available_stock'], 0, ',', '.')) ?></p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-600">Kategori rak</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-950"><?= esc(number_format((int) $statistics['total_categories'], 0, ',', '.')) ?></p>
        </article>
        <article class="rounded-lg border border-slate-200 bg-white p-5">
            <p class="text-sm font-medium text-slate-600">Anggota terdaftar</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-950"><?= esc(number_format((int) $statistics['registered_members'], 0, ',', '.')) ?></p>
        </article>
    </div>
</section>

<section class="border-y border-slate-200 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-12 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold tracking-tight text-slate-900">Enam buku terbaru</h2>
                <p class="mt-1 text-sm text-slate-600">Pratinjau koleksi dari katalog perpustakaan.</p>
            </div>
            <a class="text-sm font-semibold text-blue-700 hover:text-blue-800" href="<?= esc(site_url('katalog'), 'attr') ?>">Lihat seluruh katalog</a>
        </div>

        <?php if ($latestBooks === []): ?>
            <div class="rounded-lg border border-dashed border-slate-300 bg-slate-50 px-5 py-10 text-center">
                <p class="font-medium text-slate-800">Belum ada koleksi untuk ditampilkan.</p>
                <p class="mt-1 text-sm text-slate-600">Buku akan tampil di sini setelah katalog diperbarui.</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
                <?php foreach ($latestBooks as $book): ?>
                    <?php
                    $title = (string) ($book['judul'] ?? '');
                    $coverUrl = (string) ($book['cover_url'] ?? '');
                    $coverScheme = strtolower((string) parse_url($coverUrl, PHP_URL_SCHEME));
                    $hasCover = $coverUrl !== '' && in_array($coverScheme, ['http', 'https'], true);
                    $words = preg_split('/\s+/u', trim($title), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                    $initials = '';
                    foreach (array_slice($words, 0, 2) as $word) {
                        if (preg_match('/^\X/u', $word, $match) === 1) {
                            $initials .= strtoupper($match[0]);
                        }
                    }
                    ?>
                    <article class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                        <div class="flex h-40 items-center justify-center border-b border-slate-200 bg-slate-100">
                            <?php if ($hasCover): ?>
                                <img class="h-full w-full object-contain p-3"
                                     src="<?= esc($coverUrl, 'attr') ?>"
                                     alt="<?= esc('Sampul ' . $title, 'attr') ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="flex h-16 w-16 items-center justify-center rounded-md border border-slate-300 bg-white text-xl font-semibold text-slate-500"
                                     aria-label="<?= esc('Inisial buku ' . $title, 'attr') ?>">
                                    <?= esc($initials !== '' ? $initials : 'BK') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="p-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-blue-700"><?= esc($book['nama_kategori'] ?? '') ?></p>
                                <p class="text-xs text-slate-500">Rak <?= esc($book['kode_rak'] ?? '') ?></p>
                            </div>
                            <h3 class="mt-3 min-h-12 font-semibold leading-6 text-slate-900"><?= esc($title) ?></h3>
                            <p class="mt-1 text-sm text-slate-600"><?= esc($book['penulis'] ?? '') ?></p>
                            <p class="mt-4 border-t border-slate-100 pt-3 text-xs font-medium <?= esc((int) $book['stok_tersedia'] > 0 ? 'text-emerald-700' : 'text-slate-500', 'attr') ?>">
                                <?= esc((int) $book['stok_tersedia'] > 0 ? 'Tersedia' : 'Stok habis') ?> · <?= esc((string) $book['stok_tersedia']) ?> eksemplar
                            </p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="grid gap-4 md:grid-cols-3">
        <a class="rounded-lg border border-slate-200 bg-white p-5 hover:border-blue-300" href="<?= esc(site_url('about'), 'attr') ?>">
            <h2 class="font-semibold text-slate-900">Tentang perpustakaan</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Kenali layanan dan cara sistem mengelola metadata koleksi.</p>
        </a>
        <a class="rounded-lg border border-slate-200 bg-white p-5 hover:border-blue-300" href="<?= esc(site_url('katalog'), 'attr') ?>">
            <h2 class="font-semibold text-slate-900">Cari koleksi</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Telusuri buku menurut judul, penulis, ISBN, atau kategori.</p>
        </a>
        <a class="rounded-lg border border-slate-200 bg-white p-5 hover:border-blue-300" href="<?= esc(site_url('ketentuan'), 'attr') ?>">
            <h2 class="font-semibold text-slate-900">Ketentuan peminjaman</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Pelajari alur pinjam, masa pinjam, dan ketentuan denda.</p>
        </a>
    </div>
</section>
<?= $this->endSection() ?>
