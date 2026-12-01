<?php

helper('form');
helper('url');

$errors = isset($validation) ? $validation->getErrors() : ($errors ?? []);
$category = $category ?? ['nama_kategori' => '', 'kode_rak' => ''];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="mx-auto max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Tambah Kategori</h1>
        <p class="mt-1 text-sm text-slate-600">Masukkan nama kategori dan kode rak penyimpanan.</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 sm:p-6">
        <?php if (isset($errors['form'])): ?>
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
                <?= esc($errors['form']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc(site_url('admin/categories'), 'attr') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="nama_kategori">Nama kategori</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="nama_kategori" name="nama_kategori" type="text" maxlength="100" required
                       value="<?= esc($category['nama_kategori'] ?? '', 'attr') ?>">
                <?php if (isset($errors['nama_kategori'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['nama_kategori']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="kode_rak">Kode rak</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm uppercase focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="kode_rak" name="kode_rak" type="text" maxlength="20" required
                       value="<?= esc($category['kode_rak'] ?? '', 'attr') ?>">
                <?php if (isset($errors['kode_rak'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['kode_rak']) ?></p>
                <?php endif; ?>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
                        type="submit">Simpan Kategori</button>
                <a class="w-full rounded-md border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50 sm:w-auto"
                   href="<?= esc(site_url('admin/categories'), 'attr') ?>">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
