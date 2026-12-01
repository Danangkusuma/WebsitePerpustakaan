<?php

helper('form');
helper('url');

$isLoggedIn = (bool) ($isLoggedIn ?? false);
$isMember = (bool) ($isMember ?? false);
?>
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">Koleksi perpustakaan</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-950">Katalog buku</h1>
        <p class="mt-2 text-sm leading-6 text-slate-600">Cari berdasarkan judul, penulis, atau ISBN, lalu filter koleksi menurut kategori.</p>
    </div>

    <form class="mb-6 flex flex-col gap-3 rounded-lg border border-slate-200 bg-white p-4 sm:flex-row sm:items-end" action="<?= esc(site_url('katalog'), 'attr') ?>" method="get">
        <div>
            <label class="sr-only" for="catalog-search">Cari buku</label>
            <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 sm:w-64"
                   id="catalog-search" name="q" type="search" value="<?= esc($search, 'attr') ?>"
                   placeholder="Judul, penulis, atau ISBN">
        </div>
        <div>
            <label class="sr-only" for="catalog-category">Kategori</label>
            <select class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600 sm:w-56"
                    id="catalog-category" name="category_id">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= esc((string) $category['id'], 'attr') ?>"
                        <?= esc((int) $selectedCategory === (int) $category['id'] ? 'selected' : '', 'attr') ?>>
                        <?= esc($category['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto" type="submit">Cari</button>
        <?php if ($search !== '' || $selectedCategory !== null): ?>
            <a class="w-full rounded-md border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:w-auto"
               href="<?= esc(site_url('katalog'), 'attr') ?>">Reset</a>
        <?php endif; ?>
    </form>

    <?php if ($books === []): ?>
        <div class="rounded-lg border border-dashed border-slate-300 bg-white px-5 py-10 text-center">
            <p class="font-medium text-slate-800">Buku tidak ditemukan.</p>
            <p class="mt-1 text-sm text-slate-600">Ubah kata pencarian atau pilih kategori lain.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 md:grid-cols-3 lg:grid-cols-4">
            <?php foreach ($books as $book): ?>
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
                $availableStock = (int) ($book['stok_tersedia'] ?? 0);
                ?>
                <article class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                    <div class="flex h-44 items-center justify-center border-b border-slate-200 bg-slate-100">
                        <?php if ($hasCover): ?>
                            <img class="h-full w-full object-contain p-3"
                                 src="<?= esc($coverUrl, 'attr') ?>"
                                 alt="<?= esc('Sampul ' . $title, 'attr') ?>"
                                 loading="lazy">
                        <?php else: ?>
                            <div class="flex h-20 w-20 items-center justify-center rounded-md border border-slate-300 bg-white text-2xl font-semibold text-slate-500"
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
                        <h2 class="mt-3 min-h-12 font-semibold leading-6 text-slate-900"><?= esc($title) ?></h2>
                        <p class="mt-1 text-sm text-slate-600"><?= esc($book['penulis'] ?? '') ?></p>
                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                            <span class="text-xs font-medium <?= esc($availableStock > 0 ? 'text-emerald-700' : 'text-slate-500', 'attr') ?>">
                                <?= esc($availableStock > 0 ? 'Tersedia' : 'Stok habis') ?>
                            </span>
                            <span class="text-xs text-slate-600"><?= esc((string) $availableStock) ?> eksemplar tersedia</span>
                        </div>
                        <div class="mt-4 flex flex-col gap-2 sm:flex-row">
                            <a class="w-full flex-1 rounded-md border border-slate-300 px-3 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50 sm:w-auto"
                               href="<?= esc(site_url('katalog/' . $book['id']), 'attr') ?>">Detail</a>
                            <?php if (! $isLoggedIn): ?>
                                <a class="w-full flex-1 rounded-md bg-blue-600 px-3 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
                                   href="<?= esc(site_url('login'), 'attr') ?>">Pinjam</a>
                            <?php elseif ($isMember && $availableStock > 0): ?>
                                <form class="w-full flex-1 sm:w-auto" action="<?= esc(site_url('books/' . $book['id'] . '/borrow'), 'attr') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <button class="w-full rounded-md bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="submit">Pinjam</button>
                                </form>
                            <?php else: ?>
                                <span class="flex-1 rounded-md border border-slate-200 px-3 py-2 text-center text-sm font-medium text-slate-400"
                                      aria-disabled="true"><?= esc($isMember ? 'Stok habis' : 'Khusus anggota') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?= $pager->links('publicCatalog', 'tailwind_full') ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
