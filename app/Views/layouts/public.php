<?php

helper('form');
helper('url');

$isLoggedIn = (bool) ($isLoggedIn ?? false);
$activePage = $activePage ?? '';
$navigation = [
    'home'      => ['label' => 'Beranda', 'url' => site_url('/')],
    'about'     => ['label' => 'Tentang', 'url' => site_url('about')],
    'katalog'   => ['label' => 'Katalog Buku', 'url' => site_url('katalog')],
    'ketentuan' => ['label' => 'Ketentuan', 'url' => site_url('ketentuan')],
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal publik WebsitePerpustakaan: informasi, katalog, dan ketentuan layanan.">
    <title><?= esc($pageTitle ?? 'Perpustakaan') ?> | WebsitePerpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen overflow-x-hidden bg-slate-50 text-slate-900">
    <div class="flex min-h-screen min-w-0 flex-col overflow-x-hidden">
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <nav class="flex min-h-16 items-center justify-between gap-3 py-3" aria-label="Navigasi utama">
                    <a class="shrink-0 text-base font-semibold tracking-tight text-slate-900 sm:text-lg"
                       href="<?= esc(site_url('/'), 'attr') ?>">WebsitePerpustakaan</a>

                    <div class="hidden items-center gap-1 md:flex">
                        <?php foreach ($navigation as $key => $item): ?>
                            <?php $isActive = $activePage === $key; ?>
                            <a class="rounded-md px-3 py-2 text-sm font-medium <?= esc($isActive ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900', 'attr') ?>"
                               href="<?= esc($item['url'], 'attr') ?>"
                               <?= $isActive ? 'aria-current="page"' : '' ?>><?= esc($item['label']) ?></a>
                        <?php endforeach; ?>
                        <?php if ($isLoggedIn): ?>
                            <a class="ml-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                               href="<?= esc(site_url('dashboard'), 'attr') ?>">Ke Dashboard</a>
                        <?php else: ?>
                            <a class="ml-2 rounded-md px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                               href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                            <a class="rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                               href="<?= esc(site_url('register'), 'attr') ?>">Daftar Anggota</a>
                        <?php endif; ?>
                    </div>

                    <button class="rounded-lg p-2.5 text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-600 md:hidden"
                            id="public-menu-toggle" type="button" aria-label="Buka menu" aria-controls="public-mobile-menu" aria-expanded="false">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path class="menu-line-top transition-transform duration-200" d="M4 6h16"></path>
                            <path class="menu-line-middle transition-opacity duration-200" d="M4 12h16"></path>
                            <path class="menu-line-bottom transition-transform duration-200" d="M4 18h16"></path>
                        </svg>
                    </button>
                </nav>

                <div class="max-h-0 overflow-hidden opacity-0 transition-all duration-200 md:hidden"
                     id="public-mobile-menu" aria-hidden="true" inert>
                    <nav class="flex flex-col space-y-1 border-t border-slate-200 px-4 pb-4 pt-2" aria-label="Navigasi seluler">
                        <?php foreach ($navigation as $key => $item): ?>
                            <?php $isActive = $activePage === $key; ?>
                            <a class="rounded-md px-3 py-2.5 text-sm font-medium <?= esc($isActive ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-700 hover:bg-slate-100', 'attr') ?>"
                               href="<?= esc($item['url'], 'attr') ?>"
                               <?= $isActive ? 'aria-current="page"' : '' ?>><?= esc($item['label']) ?></a>
                        <?php endforeach; ?>
                        <?php if ($isLoggedIn): ?>
                            <a class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100"
                               href="<?= esc(site_url('dashboard'), 'attr') ?>">Ke Dashboard</a>
                            <form action="<?= esc(site_url('logout'), 'attr') ?>" method="post">
                                <?= csrf_field() ?>
                                <button class="w-full rounded-md px-3 py-2.5 text-left text-sm font-medium text-slate-700 hover:bg-slate-100" type="submit">Keluar</button>
                            </form>
                        <?php else: ?>
                            <a class="rounded-md px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-100"
                               href="<?= esc(site_url('login'), 'attr') ?>">Masuk</a>
                            <a class="rounded-md bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-blue-700"
                               href="<?= esc(site_url('register'), 'attr') ?>">Daftar Anggota</a>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>
        </header>

        <main class="min-w-0 w-full flex-1">
            <?= $this->renderSection('content') ?>
        </main>

        <footer class="border-t border-slate-200 bg-white">
            <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 sm:grid-cols-2 sm:px-6 md:grid-cols-3 md:gap-8 lg:px-8">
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
                <p class="mx-auto max-w-6xl px-4 py-4 text-xs leading-5 text-slate-500 sm:px-6 lg:px-8">Informasi koleksi dan ketersediaan dapat berubah mengikuti transaksi perpustakaan.</p>
            </div>
        </footer>
    </div>

    <script>
        (() => {
            const button = document.getElementById('public-menu-toggle');
            const panel = document.getElementById('public-mobile-menu');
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
