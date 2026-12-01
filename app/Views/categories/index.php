<?php

helper('form');
helper('url');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Kategori Buku</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola kategori dan kode rak koleksi perpustakaan.</p>
    </div>
    <a class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
       href="<?= esc(site_url('admin/categories/new'), 'attr') ?>">Tambah Kategori</a>
</div>

<div class="w-full overflow-x-auto rounded-lg border border-slate-200 bg-white">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-100 text-xs font-semibold uppercase tracking-wide text-slate-600">
                <tr>
                    <th class="px-5 py-3" scope="col">Nama Kategori</th>
                    <th class="px-5 py-3" scope="col">Kode Rak</th>
                    <th class="whitespace-nowrap px-5 py-3 text-right" scope="col">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if ($categories === []): ?>
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500" colspan="3">Belum ada kategori buku.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="px-5 py-4 font-medium text-slate-900"><?= esc($category['nama_kategori']) ?></td>
                            <td class="px-5 py-4 text-slate-700"><?= esc($category['kode_rak']) ?></td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <div class="flex justify-end gap-3">
                                    <a class="font-medium text-blue-700 hover:underline"
                                       href="<?= esc(site_url('admin/categories/' . $category['id'] . '/edit'), 'attr') ?>">Ubah</a>
                                    <form action="<?= esc(site_url('admin/categories/' . $category['id']), 'attr') ?>"
                                          method="post" onsubmit="return confirm('Hapus kategori ini?')">
                                        <?= csrf_field() ?>
                                        <input name="_method" type="hidden" value="DELETE">
                                        <button class="font-medium text-red-700 hover:underline" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
</div>

<?= $pager->links('default', 'tailwind_full') ?>
<?= $this->endSection() ?>
