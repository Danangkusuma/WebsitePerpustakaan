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
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Tambah Buku</h1>
        <p class="mt-1 text-sm text-slate-600">Isi metadata dan jumlah eksemplar yang tersedia di perpustakaan.</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 sm:p-6">
        <?php if (isset($errors['form'])): ?>
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
                <?= esc($errors['form']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc(site_url('admin/books'), 'attr') ?>" method="post" novalidate>
            <?= csrf_field() ?>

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
                <div class="flex flex-col gap-2 sm:flex-row">
                    <input class="min-w-0 flex-1 rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                           id="isbn" name="isbn" type="text" maxlength="20" required
                           value="<?= esc($formData['isbn'] ?? '', 'attr') ?>">
                    <button class="w-full rounded-md border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                            id="lookup-isbn" type="button">Ambil Data ISBN</button>
                </div>
                <p class="mt-1 min-h-5 text-sm" id="isbn-status" role="status" aria-live="polite"></p>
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
                <div class="mt-3 hidden" id="cover-preview">
                    <p class="mb-2 text-sm font-medium text-slate-700">Pratinjau sampul</p>
                    <img class="max-h-64 max-w-full rounded border border-slate-200 object-contain" id="cover-image" alt="Pratinjau sampul buku">
                </div>
            </div>

            <div class="mb-6">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="stok_total">Stok total</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="stok_total" name="stok_total" type="number" min="1" required
                       value="<?= esc($formData['stok_total'] ?? '1', 'attr') ?>">
                <?php if (isset($errors['stok_total'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['stok_total']) ?></p>
                <?php endif; ?>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto"
                        type="submit">Simpan Buku</button>
                <a class="w-full rounded-md border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50 sm:w-auto"
                   href="<?= esc(site_url('admin/books'), 'attr') ?>">Batal</a>
            </div>
        </form>
    </div>
</section>

<script>
(() => {
    const isbnInput = document.getElementById('isbn');
    const lookupButton = document.getElementById('lookup-isbn');
    const status = document.getElementById('isbn-status');
    const coverInput = document.getElementById('cover_url');
    const coverPreview = document.getElementById('cover-preview');
    const coverImage = document.getElementById('cover-image');
    const lookupBase = <?= json_encode(
        site_url('books/lookup-isbn'),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ) ?>;

    const updateCoverPreview = () => {
        const value = coverInput.value.trim();

        try {
            const url = new URL(value, window.location.origin);
            if (!value || !['http:', 'https:'].includes(url.protocol)) {
                throw new Error('URL sampul tidak valid.');
            }

            coverImage.src = url.href;
            coverPreview.classList.remove('hidden');
        } catch {
            coverImage.removeAttribute('src');
            coverPreview.classList.add('hidden');
        }
    };

    coverInput.addEventListener('input', updateCoverPreview);
    updateCoverPreview();

    lookupButton.addEventListener('click', async () => {
        const isbn = isbnInput.value.trim();

        if (!isbn) {
            status.className = 'mt-1 min-h-5 text-sm text-red-700';
            status.textContent = 'Masukkan ISBN terlebih dahulu.';
            isbnInput.focus();
            return;
        }

        lookupButton.disabled = true;
        status.className = 'mt-1 min-h-5 text-sm text-slate-600';
        status.textContent = 'Sedang mencari data buku...';

        try {
            const response = await fetch(`${lookupBase}/${encodeURIComponent(isbn)}`, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin'
            });
            const result = await response.json();

            if (!response.ok || !result.status) {
                throw new Error(result.message || 'Data buku tidak ditemukan.');
            }

            const fields = ['judul', 'penulis', 'penerbit', 'tahun_terbit', 'sinopsis', 'cover_url'];
            fields.forEach((field) => {
                const input = document.getElementById(field);
                if (Object.prototype.hasOwnProperty.call(result.data, field)) {
                    input.value = result.data[field] ?? '';
                }
            });

            updateCoverPreview();
            status.className = 'mt-1 min-h-5 text-sm text-emerald-700';
            status.textContent = result.message;
        } catch (error) {
            status.className = 'mt-1 min-h-5 text-sm text-red-700';
            status.textContent = error instanceof Error ? error.message : 'Pencarian ISBN gagal.';
        } finally {
            lookupButton.disabled = false;
        }
    });
})();
</script>
<?= $this->endSection() ?>
