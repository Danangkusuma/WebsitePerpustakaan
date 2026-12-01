<?php

helper('form');
helper('url');

$role = session()->get('role');
$isAuthenticated = session()->has('user_id');
$navLinks = [];

if ($isAuthenticated) {
    $navLinks = [
        ['label' => 'Dashboard', 'url' => site_url('dashboard')],
        ['label' => 'Katalog Buku', 'url' => site_url('books')],
        ['label' => 'Peminjaman', 'url' => site_url('borrowings')],
    ];

    if ($role === 'admin') {
        $navLinks[] = ['label' => 'Kelola Kategori', 'url' => site_url('admin/categories')];
        $navLinks[] = ['label' => 'Kelola Buku', 'url' => site_url('admin/books')];
    }
} else {
    $navLinks = [
        ['label' => 'Masuk', 'url' => site_url('login')],
        ['label' => 'Daftar Anggota', 'url' => site_url('register')],
    ];
}

$successMessage = session()->getFlashdata('success');
$errorMessage = session()->getFlashdata('error');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Perpustakaan') ?> | Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="min-h-screen md:flex">
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white md:flex md:flex-col">
            <div class="border-b border-slate-200 px-6 py-5">
                <a class="text-lg font-semibold text-slate-900" href="<?= esc(site_url('/'), 'attr') ?>">Perpustakaan</a>
                <p class="mt-1 text-sm text-slate-500">Sistem Informasi Perpustakaan</p>
            </div>
            <nav class="flex-1 space-y-1 px-3 py-5" aria-label="Navigasi utama">
                <?php foreach ($navLinks as $link): ?>
                    <a class="block rounded-md px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 hover:text-slate-900"
                       href="<?= esc($link['url'], 'attr') ?>"><?= esc($link['label']) ?></a>
                <?php endforeach; ?>
            </nav>
            <?php if ($isAuthenticated): ?>
                <div class="border-t border-slate-200 p-4">
                    <p class="mb-3 truncate text-sm font-medium text-slate-800"><?= esc(session()->get('nama') ?? '') ?></p>
                    <form action="<?= esc(site_url('logout'), 'attr') ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="w-full rounded-md border border-slate-300 px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-50"
                                type="submit">Keluar</button>
                    </form>
                </div>
            <?php endif; ?>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-slate-200 bg-white px-4 py-4 md:px-8">
                <div class="flex items-center justify-between gap-4">
                    <a class="font-semibold text-slate-900 md:hidden" href="<?= esc(site_url('/'), 'attr') ?>">Perpustakaan</a>
                    <?php if ($isAuthenticated): ?>
                        <p class="hidden text-sm text-slate-600 md:block">
                            <?= esc(session()->get('nama') ?? '') ?>
                            <span class="ml-1 rounded bg-slate-100 px-2 py-1 text-xs text-slate-600"><?= esc(ucfirst((string) $role)) ?></span>
                        </p>
                        <form class="md:hidden" action="<?= esc(site_url('logout'), 'attr') ?>" method="post">
                            <?= csrf_field() ?>
                            <button class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700"
                                    type="submit">Keluar</button>
                        </form>
                    <?php endif; ?>
                </div>
                <nav class="mt-4 flex gap-2 overflow-x-auto md:hidden" aria-label="Navigasi seluler">
                    <?php foreach ($navLinks as $link): ?>
                        <a class="whitespace-nowrap rounded-md bg-slate-100 px-3 py-2 text-sm font-medium text-slate-700"
                           href="<?= esc($link['url'], 'attr') ?>"><?= esc($link['label']) ?></a>
                    <?php endforeach; ?>
                </nav>
            </header>

            <main class="w-full flex-1 px-4 py-6 md:px-8 md:py-8">
                <div class="mx-auto max-w-5xl">
                    <?php if ($successMessage): ?>
                        <div class="mb-5 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                            <?= esc($successMessage) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($errorMessage): ?>
                        <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            <?= esc($errorMessage) ?>
                        </div>
                    <?php endif; ?>
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
