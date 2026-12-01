<?php

helper('form');
helper('url');

$isLoggedIn = (bool) ($isLoggedIn ?? false);
$activePage = $activePage ?? '';
$navigation = [
    'home'      => ['label' => 'Home', 'url' => site_url('/')],
    'about'     => ['label' => 'Tentang', 'url' => site_url('about')],
    'katalog'   => ['label' => 'Katalog Buku', 'url' => site_url('katalog')],
    'ketentuan' => ['label' => 'Ketentuan', 'url' => site_url('ketentuan')],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal publik WebsitePerpustakaan: informasi, katalog, dan ketentuan layanan.">
    <title><?= esc($pageTitle ?? 'Perpustakaan') ?> | WebsitePerpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-slate-200 bg-white">
            <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8" aria-label="Navigasi utama">
                <a class="text-lg font-semibold tracking-tight text-slate-900" href="<?= esc(site_url('/'), 'attr') ?>">WebsitePerpustakaan</a>
                <div class="order-3 flex w-full flex-wrap gap-x-5 gap-y-2 sm:order-2 sm:w-auto">
                    <?php foreach ($navigation as $key => $item): ?>
                        <?php $isActive = $activePage === $key; ?>
                        <a class="rounded px-1 py-1 text-sm font-medium <?= esc($isActive ? 'text-blue-700' : 'text-slate-600 hover:text-blue-700', 'attr') ?>"
                           href="<?= esc($item['url'], 'attr') ?>"
                           aria-current="<?= esc($isActive ? 'page' : 'false', 'attr') ?>"><?= esc($item['label']) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="order-2 flex items-center gap-2 sm:order-3">
                    <?php if ($isLoggedIn): ?>
                        <a class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                           href="<?= esc(site_url('dashboard'), 'attr') ?>">Ke Dashboard</a>
                    <?php else: ?>
                        <a class="rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                           href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                        <a class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                           href="<?= esc(site_url('register'), 'attr') ?>">Daftar Anggota</a>
                    <?php endif; ?>
                </div>
            </nav>
        </header>

        <main class="w-full flex-1">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-8 sm:px-6 md:grid-cols-3 lg:px-8">
                <div>
                    <p class="font-semibold text-slate-900">WebsitePerpustakaan</p>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Portal informasi koleksi dan layanan sirkulasi perpustakaan.</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Navigasi</h2>
                    <ul class="mt-2 space-y-1 text-sm text-slate-600">
                        <?php foreach ($navigation as $item): ?>
                            <li><a class="hover:text-blue-700" href="<?= esc($item['url'], 'attr') ?>"><?= esc($item['label']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Layanan perpustakaan</h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Jam layanan: Senin–Jumat, 08.00–16.00 WIB.</p>
                    <p class="mt-2 text-sm leading-6 text-slate-600">Data metadata buku dibantu integrasi Google Books API. Untuk informasi layanan, hubungi petugas perpustakaan.</p>
                </div>
            </div>
            <div class="border-t border-slate-200">
                <p class="mx-auto max-w-6xl px-4 py-4 text-xs text-slate-500 sm:px-6 lg:px-8">Informasi koleksi dan ketersediaan dapat berubah mengikuti transaksi perpustakaan.</p>
            </div>
        </footer>
    </div>
</body>
</html>
