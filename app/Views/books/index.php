<?php

helper('form');
helper('url');

$isAdmin = session()->get('role') === 'admin';
$isMember = session()->get('role') === 'anggota';
$showActions = $isAdmin || $isMember;
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Katalog Buku</h1>
        <p class="mt-1 text-sm text-slate-600">Cari koleksi berdasarkan judul, penulis, atau ISBN.</p>
    </div>
    <?php if ($isAdmin): ?>
        <a class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
           href="<?= esc(site_url('admin/books/new'), 'attr') ?>">Tambah Buku</a>
    <?php endif; ?>
</div>

<form class="mb-5 flex flex-col gap-2 sm:flex-row" action="<?= esc(site_url($isAdmin ? 'admin/books' : 'books'), 'attr') ?>" method="get">
    <label class="sr-only" for="book-search">Cari buku</label>
    <input class="min-w-0 flex-1 rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
           id="book-search" name="q" type="search" value="<?= esc($search, 'attr') ?>"
           placeholder="Judul, penulis, atau ISBN">
    <button class="w-full rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 sm:w-auto"
            type="submit">Cari</button>
    <?php if ($search !== ''): ?>
        <a class="w-full rounded-md px-3 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-100 sm:w-auto"
           href="<?= esc(site_url($isAdmin ? 'admin/books' : 'books'), 'attr') ?>">Hapus pencarian</a>
    <?php endif; ?>
</form>

<div class="w-full overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-100 text-xs font-semibold uppercase tracking-wide text-slate-600">
                <tr>
                    <th class="px-5 py-3" scope="col">Buku</th>
                    <th class="px-5 py-3" scope="col">Kategori</th>
                    <th class="px-5 py-3" scope="col">ISBN</th>
                    <th class="px-5 py-3" scope="col">Stok</th>
                    <?php if ($showActions): ?>
                        <th class="whitespace-nowrap px-5 py-3 text-right" scope="col">Tindakan</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if ($books === []): ?>
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500" colspan="<?= esc($showActions ? '5' : '4', 'attr') ?>">
                            <?= esc($search !== '' ? 'Tidak ada buku yang cocok dengan pencarian.' : 'Belum ada buku dalam katalog.') ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-medium text-slate-900"><?= esc($book['judul']) ?></p>
                                <p class="mt-1 text-slate-600"><?= esc($book['penulis']) ?></p>
                            </td>
                            <td class="px-5 py-4 text-slate-700"><?= esc($book['nama_kategori']) ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-700"><?= esc($book['isbn']) ?></td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-700">
                                <?= esc((string) $book['stok_tersedia']) ?> / <?= esc((string) $book['stok_total']) ?>
                            </td>
                            <?php if ($showActions): ?>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-3">
                                        <?php if ($isAdmin): ?>
                                            <a class="font-medium text-blue-700 hover:underline"
                                               href="<?= esc(site_url('admin/books/' . $book['id'] . '/edit'), 'attr') ?>">Ubah</a>
                                            <form action="<?= esc(site_url('admin/books/' . $book['id']), 'attr') ?>"
                                                  method="post" onsubmit="return confirm('Hapus buku ini?')">
                                                <?= csrf_field() ?>
                                                <input name="_method" type="hidden" value="DELETE">
                                                <button class="font-medium text-red-700 hover:underline" type="submit">Hapus</button>
                                            </form>
                                        <?php elseif ($isMember && (int) $book['stok_tersedia'] > 0): ?>
                                            <form action="<?= esc(site_url('books/' . $book['id'] . '/borrow'), 'attr') ?>"
                                                  method="post" onsubmit="return confirm('Pinjam buku ini?')">
                                                <?= csrf_field() ?>
                                                <button class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                                                        type="submit">Pinjam</button>
                                            </form>
                                        <?php elseif ($isMember): ?>
                                            <span class="text-slate-400">Stok habis</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
</div>

<?= $pager->links('books', 'tailwind_full') ?>
<?= $this->endSection() ?>
