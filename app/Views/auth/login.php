<?php

helper('form');
helper('url');

$errors = isset($validation) ? $validation->getErrors() : ($errors ?? []);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="mx-auto w-full max-w-md px-4 sm:px-0">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Masuk</h1>
        <p class="mt-2 text-sm text-slate-600">Masuk untuk mengakses layanan perpustakaan.</p>
    </div>

    <div class="rounded-lg border border-slate-200 bg-white p-4 sm:p-6">
        <?php if (! empty($loginError)): ?>
            <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">
                <?= esc($loginError) ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc(site_url('login'), 'attr') ?>" method="post" novalidate>
            <?= csrf_field() ?>

            <div class="mb-4">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="email" name="email" type="email" autocomplete="email" maxlength="100" required
                       value="<?= esc($email ?? '', 'attr') ?>">
                <?php if (isset($errors['email'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-6">
                <label class="mb-1 block text-sm font-medium text-slate-700" for="password">Kata sandi</label>
                <input class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"
                       id="password" name="password" type="password" autocomplete="current-password" required>
                <?php if (isset($errors['password'])): ?>
                    <p class="mt-1 text-sm text-red-700"><?= esc($errors['password']) ?></p>
                <?php endif; ?>
            </div>

            <button class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                    type="submit">Masuk</button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-600">
            Belum memiliki akun?
            <a class="font-medium text-blue-700 hover:underline" href="<?= esc(site_url('register'), 'attr') ?>">Daftar sebagai anggota</a>
        </p>
    </div>
</section>
<?= $this->endSection() ?>
