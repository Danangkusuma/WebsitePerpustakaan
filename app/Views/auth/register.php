<?php

helper('form');
helper('url');

$errors = isset($validation) ? $validation->getErrors() : ($errors ?? []);
$formData = $formData ?? [];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="mx-auto w-full max-w-md px-4 sm:px-0">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Daftar Anggota</h1>
        <p class="mt-2 text-sm text-slate-600">Lengkapi data berikut untuk membuat akun anggota perpustakaan.</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 sm:p-6">
        <?php if (isset($errors['form'])): ?>
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
                <?= esc($errors['form']) ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc(site_url('register'), 'attr') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="nama">Nama lengkap</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="nama" name="nama" type="text" autocomplete="name" maxlength="100" required
                       value="<?= esc($formData['nama'] ?? '', 'attr') ?>">
                <?php if (isset($errors['nama'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['nama']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="email" name="email" type="email" autocomplete="email" maxlength="100" required
                       value="<?= esc($formData['email'] ?? '', 'attr') ?>">
                <?php if (isset($errors['email'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="no_hp">Nomor HP</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="no_hp" name="no_hp" type="tel" autocomplete="tel" maxlength="20" required
                       value="<?= esc($formData['no_hp'] ?? '', 'attr') ?>">
                <?php if (isset($errors['no_hp'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['no_hp']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Kata sandi</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="255" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password_confirm">Konfirmasi kata sandi</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" required>
                <?php if (isset($errors['password_confirm'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['password_confirm']) ?></p>
                <?php endif; ?>
            </div>

            <button class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    type="submit">Buat akun</button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Sudah memiliki akun?
            <a class="font-medium text-blue-700 hover:underline" href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
        </p>
    </div>
</section>
<?= $this->endSection() ?>
