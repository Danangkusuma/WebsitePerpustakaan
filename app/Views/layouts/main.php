<?php

helper('form');
helper('url');

$role = session()->get('role');
$isAuthenticated = session()->has('user_id');
$currentPath = trim(uri_string(), '/');
$navLinks = [
    ['label' => 'Beranda', 'url' => site_url('/'), 'path' => ''],
    ['label' => 'Katalog', 'url' => site_url('katalog'), 'path' => 'katalog'],
    ['label' => 'Tentang', 'url' => site_url('about'), 'path' => 'about'],
];

if ($isAuthenticated) {
    $navLinks[] = ['label' => 'Dashboard', 'url' => site_url('dashboard'), 'path' => 'dashboard'];
    $navLinks[] = ['label' => 'Katalog Buku', 'url' => site_url('books'), 'path' => 'books'];
    $navLinks[] = ['label' => 'Peminjaman', 'url' => site_url('borrowings'), 'path' => 'borrowings'];

    if ($role === 'admin') {
        $navLinks[] = ['label' => 'Kelola Kategori', 'url' => site_url('admin/categories'), 'path' => 'admin/categories'];
        $navLinks[] = ['label' => 'Kelola Buku', 'url' => site_url('admin/books'), 'path' => 'admin/books'];
    }
} else {
    $navLinks[] = ['label' => 'Masuk', 'url' => site_url('login'), 'path' => 'login'];
    $navLinks[] = ['label' => 'Daftar Anggota', 'url' => site_url('register'), 'path' => 'register'];
}

$successMessage = session()->getFlashdata('success');
$errorMessage = session()->getFlashdata('error');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle ?? 'Perpustakaan') ?> | Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen overflow-x-hidden bg-slate-50 text-slate-900">
    <div class="flex min-h-screen min-w-0 overflow-x-hidden md:flex">
        <aside class="hidden w-64 shrink-0 border-r border-slate-200 bg-white md:flex md:flex-col">
            <div class="border-b border-slate-200 px-6 py-5">
                <a class="text-lg font-semibold text-slate-900" href="<?= esc(site_url('/'), 'attr') ?>">Perpustakaan</a>
                <p class="mt-1 text-sm text-slate-500">Sistem Informasi Perpustakaan</p>
            </div>
            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Navigasi utama">
                <?php foreach ($navLinks as $link): ?>
                    <?php $isActive = $currentPath === $link['path'] || ($link['path'] !== '' && str_starts_with($currentPath, $link['path'] . '/')); ?>
                    <a class="block rounded-md px-3 py-2 text-sm font-medium <?= esc($isActive ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900', 'attr') ?>"
                       href="<?= esc($link['url'], 'attr') ?>"
                       <?= $isActive ? 'aria-current="page"' : '' ?>><?= esc($link['label']) ?></a>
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
            <header class="border-b border-slate-200 bg-white px-4 py-3 sm:px-6 md:px-8 md:py-4">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <a class="truncate font-semibold text-slate-900 md:hidden" href="<?= esc(site_url('/'), 'attr') ?>">Perpustakaan</a>
                        <?php if ($isAuthenticated): ?>
                            <p class="hidden text-sm text-slate-600 md:block">
                                <?= esc(session()->get('nama') ?? '') ?>
                                <span class="ml-1 rounded bg-slate-100 px-2 py-1 text-xs text-slate-600"><?= esc(ucfirst((string) $role)) ?></span>
                            </p>
                        <?php endif; ?>
                    </div>
                    <button class="rounded-lg p-2.5 text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-600 md:hidden"
                            id="app-menu-toggle" type="button" aria-label="Buka menu" aria-controls="app-mobile-menu" aria-expanded="false">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path class="menu-line-top transition-transform duration-200" d="M4 6h16"></path>
                            <path class="menu-line-middle transition-opacity duration-200" d="M4 12h16"></path>
                            <path class="menu-line-bottom transition-transform duration-200" d="M4 18h16"></path>
                        </svg>
                    </button>
                </div>
                <div class="max-h-0 overflow-hidden opacity-0 transition-all duration-200 md:hidden"
                     id="app-mobile-menu" aria-hidden="true" inert>
                    <nav class="flex flex-col space-y-1 border-t border-slate-200 px-4 pb-4 pt-2" aria-label="Navigasi seluler">
                        <?php foreach ($navLinks as $link): ?>
                            <?php $isActive = $currentPath === $link['path'] || ($link['path'] !== '' && str_starts_with($currentPath, $link['path'] . '/')); ?>
                            <a class="rounded-md px-3 py-2.5 text-sm font-medium <?= esc($isActive ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-700 hover:bg-slate-100', 'attr') ?>"
                               href="<?= esc($link['url'], 'attr') ?>"
                               <?= $isActive ? 'aria-current="page"' : '' ?>><?= esc($link['label']) ?></a>
                        <?php endforeach; ?>
                        <?php if ($isAuthenticated): ?>
                            <div class="border-t border-slate-200 px-3 py-2 text-sm text-slate-600">
                                <?= esc(session()->get('nama') ?? '') ?>
                                <span class="ml-1 text-xs text-slate-500"><?= esc(ucfirst((string) $role)) ?></span>
                            </div>
                            <form action="<?= esc(site_url('logout'), 'attr') ?>" method="post">
                                <?= csrf_field() ?>
                                <button class="w-full rounded-md px-3 py-2.5 text-left text-sm font-medium text-slate-700 hover:bg-slate-100" type="submit">Keluar</button>
                            </form>
                        <?php endif; ?>
                    </nav>
                </div>
            </header>

            <main class="min-w-0 w-full flex-1 px-4 py-6 sm:px-6 md:px-8 md:py-8">
                <div class="mx-auto min-w-0 max-w-5xl">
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

    <script>
        (() => {
            const button = document.getElementById('app-menu-toggle');
            const panel = document.getElementById('app-mobile-menu');
            const topLine = button.querySelector('.menu-line-top');
            const middleLine = button.querySelector('.menu-line-middle');
            const bottomLine = button.querySelector('.menu-line-bottom');

            const setMenuOpen = (isOpen) => {
                button.setAttribute('aria-expanded', String(isOpen));
                button.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
                panel.setAttribute('aria-hidden', String(!isOpen));
                panel.inert = !isOpen;
                panel.classList.toggle('max-h-0', !isOpen);
                panel.style.maxHeight = isOpen ? `${panel.scrollHeight}px` : '0px';
                panel.classList.toggle('opacity-0', !isOpen);
                panel.classList.toggle('opacity-100', isOpen);
                topLine.classList.toggle('translate-y-1.5', isOpen);
                topLine.classList.toggle('rotate-45', isOpen);
                middleLine.classList.toggle('opacity-0', isOpen);
                bottomLine.classList.toggle('-translate-y-1.5', isOpen);
                bottomLine.classList.toggle('-rotate-45', isOpen);
            };

            button.addEventListener('click', () => {
                setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
            });
            document.addEventListener('click', (event) => {
                if (!button.contains(event.target) && !panel.contains(event.target)) {
                    setMenuOpen(false);
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setMenuOpen(false);
                }
            });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    setMenuOpen(false);
                }
            });
        })();
    </script>
</body>
</html>
