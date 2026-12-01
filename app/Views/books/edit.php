<?php

helper('form');
helper('url');

$errors = isset($validation) ? $validation->getErrors() : ($errors ?? []);
$formData = $formData ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="mx-auto w-full max-w-3xl">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Ubah Buku</h1>
        <p class="mt-1 text-sm text-slate-600">Stok tersedia akan disesuaikan dengan jumlah buku yang sedang dipinjam.</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 sm:p-6">
        <?php if (isset($errors['form'])): ?>
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
                <?= esc($errors['form']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc(site_url('admin/books/' . $book['id']), 'attr') ?>" method="post" novalidate>
            <?= csrf_field() ?>
            <input name="_method" type="hidden" value="PUT">

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="category_id">Kategori</label>
                <select class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                        id="category_id" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= esc((string) $category['id'], 'attr') ?>"
                            <?= esc((string) ($formData['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '', 'attr') ?>>
                            <?= esc($category['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['category_id'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['category_id']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="isbn">ISBN</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="isbn" name="isbn" type="text" maxlength="20" required
                       value="<?= esc($formData['isbn'] ?? '', 'attr') ?>">
                <?php if (isset($errors['isbn'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['isbn']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="judul">Judul</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="judul" name="judul" type="text" maxlength="255" required
                       value="<?= esc($formData['judul'] ?? '', 'attr') ?>">
                <?php if (isset($errors['judul'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['judul']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="penulis">Penulis</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="penulis" name="penulis" type="text" maxlength="150" required
                       value="<?= esc($formData['penulis'] ?? '', 'attr') ?>">
                <?php if (isset($errors['penulis'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['penulis']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="penerbit">Penerbit</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="penerbit" name="penerbit" type="text" maxlength="100" required
                       value="<?= esc($formData['penerbit'] ?? '', 'attr') ?>">
                <?php if (isset($errors['penerbit'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['penerbit']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="tahun_terbit">Tahun terbit</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="tahun_terbit" name="tahun_terbit" type="number" min="1901" max="2155" required
                       value="<?= esc($formData['tahun_terbit'] ?? '', 'attr') ?>">
                <?php if (isset($errors['tahun_terbit'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['tahun_terbit']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="sinopsis">Sinopsis</label>
                <textarea class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                          id="sinopsis" name="sinopsis" rows="5"><?= esc($formData['sinopsis'] ?? '') ?></textarea>
                <?php if (isset($errors['sinopsis'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['sinopsis']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="cover_url">URL sampul</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="cover_url" name="cover_url" type="url" maxlength="255"
                       value="<?= esc($formData['cover_url'] ?? '', 'attr') ?>">
                <?php if (isset($errors['cover_url'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['cover_url']) ?></p>
                <?php endif; ?>
                <?php if (! empty($formData['cover_url'])): ?>
                    <img class="mt-3 max-h-64 max-w-full rounded border border-slate-200 object-contain"
                         src="<?= esc($formData['cover_url'], 'attr') ?>" alt="Sampul buku">
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="stok_total">Stok total</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="stok_total" name="stok_total" type="number" min="1" required
                       value="<?= esc($formData['stok_total'] ?? '', 'attr') ?>">
                <?php if (isset($errors['stok_total'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['stok_total']) ?></p>
                <?php endif; ?>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
                        type="submit">Simpan Perubahan</button>
                <a class="w-full rounded-md border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50 sm:w-auto"
                   href="<?= esc(site_url('admin/books'), 'attr') ?>">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
