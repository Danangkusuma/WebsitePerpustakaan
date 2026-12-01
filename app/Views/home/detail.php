<?php

helper('form');
helper('url');

$isLoggedIn = (bool) ($isLoggedIn ?? false);
$isMember = (bool) ($isMember ?? false);
$title = (string) ($book['judul'] ?? '');
$coverUrl = (string) ($book['cover_url'] ?? '');
$coverScheme = strtolower((string) parse_url($coverUrl, PHP_URL_SCHEME));
$hasCover = $coverUrl !== '' && in_array($coverScheme, ['http', 'https'], true);
$availableStock = (int) ($book['stok_tersedia'] ?? 0);
?>
<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <a class="text-sm font-medium text-blue-700 hover:text-blue-800" href="<?= esc(site_url('katalog'), 'attr') ?>">Kembali ke katalog</a>
    <article class="mt-5 grid grid-cols-1 gap-6 rounded-lg border border-slate-200 bg-white p-4 sm:p-6 md:grid-cols-3 md:gap-6 lg:gap-8 lg:p-8">
        <div class="flex min-h-64 items-center justify-center rounded-md border border-slate-200 bg-slate-100 p-4 md:col-span-1">
            <?php if ($hasCover): ?>
                <img class="max-h-96 w-full object-contain"
                     src="<?= esc($coverUrl, 'attr') ?>"
                     alt="<?= esc('Sampul ' . $title, 'attr') ?>">
            <?php else: ?>
                <div class="flex h-24 w-24 items-center justify-center rounded-md border border-slate-300 bg-white text-3xl font-semibold text-slate-500"
                     aria-label="<?= esc('Sampul tidak tersedia untuk ' . $title, 'attr') ?>">Buku</div>
            <?php endif; ?>
        </div>
        <div class="min-w-0 md:col-span-2">
            <p class="text-sm font-semibold uppercase tracking-wide text-blue-700"><?= esc($book['nama_kategori'] ?? '') ?></p>
            <h1 class="mt-2 text-2xl font-semibold tracking-tight text-slate-950 sm:text-3xl"><?= esc($title) ?></h1>
            <p class="mt-2 text-base text-slate-600"><?= esc($book['penulis'] ?? '') ?></p>

            <dl class="mt-6 grid gap-x-6 gap-y-4 border-y border-slate-200 py-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Penerbit</dt>
                    <dd class="mt-1 text-sm text-slate-800"><?= esc($book['penerbit'] ?? '') ?></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Tahun terbit</dt>
                    <dd class="mt-1 text-sm text-slate-800"><?= esc((string) ($book['tahun_terbit'] ?? '')) ?></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">ISBN</dt>
                    <dd class="mt-1 break-all text-sm text-slate-800"><?= esc($book['isbn'] ?? '') ?></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Lokasi rak</dt>
                    <dd class="mt-1 break-words text-sm text-slate-800"><?= esc($book['kode_rak'] ?? '') ?></dd>
                </div>
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">Ketersediaan</dt>
                    <dd class="mt-1 text-sm font-medium <?= esc($availableStock > 0 ? 'text-emerald-700' : 'text-slate-600', 'attr') ?>">
                        <?= esc($availableStock > 0 ? 'Tersedia' : 'Stok habis') ?> (<?= esc((string) $availableStock) ?> dari <?= esc((string) ($book['stok_total'] ?? 0)) ?> eksemplar)
                    </dd>
                </div>
            </dl>

            <div class="mt-5">
                <h2 class="text-sm font-semibold text-slate-900">Sinopsis</h2>
                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600"><?= esc(trim((string) ($book['sinopsis'] ?? '')) !== '' ? $book['sinopsis'] : 'Sinopsis belum tersedia.') ?></p>
            </div>

            <div class="mt-6">
                <?php if (! $isLoggedIn): ?>
                    <a class="inline-flex w-full justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
                       href="<?= esc(site_url('login'), 'attr') ?>">Masuk untuk meminjam</a>
                <?php elseif ($isMember && $availableStock > 0): ?>
                    <form action="<?= esc(site_url('books/' . $book['id'] . '/borrow'), 'attr') ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto" type="submit">Pinjam buku</button>
                    </form>
                <?php elseif ($isMember): ?>
                    <p class="text-sm font-medium text-slate-600">Stok buku sedang habis.</p>
                <?php else: ?>
                    <p class="text-sm font-medium text-slate-600">Peminjaman tersedia untuk akun anggota.</p>
                <?php endif; ?>
            </div>
        </div>
    </article>
</section>
<?= $this->endSection() ?>
