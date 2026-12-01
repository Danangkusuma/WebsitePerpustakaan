<?php

helper('url');

$statistics = [
    ['label' => 'Total Judul Buku', 'value' => number_format((int) $totalTitles, 0, ',', '.'), 'detail' => 'judul dalam katalog'],
    ['label' => 'Stok Tersedia', 'value' => number_format((int) $availableStock, 0, ',', '.'), 'detail' => 'eksemplar siap dipinjam'],
    ['label' => 'Sedang Dipinjam', 'value' => number_format((int) $activeBorrowings, 0, ',', '.'), 'detail' => 'transaksi aktif'],
    ['label' => 'Total Denda', 'value' => 'Rp ' . number_format((int) $totalFines, 0, ',', '.'), 'detail' => 'akumulasi denda tercatat'],
];
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Dashboard</h1>
    <p class="mt-1 text-sm text-slate-600">Ringkasan koleksi dan aktivitas peminjaman perpustakaan.</p>
</div>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik perpustakaan">
    <?php foreach ($statistics as $statistic): ?>
        <article class="rounded-lg border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-medium text-slate-600"><?= esc($statistic['label']) ?></h2>
            <p class="mt-3 text-2xl font-semibold tracking-tight text-slate-900"><?= esc($statistic['value']) ?></p>
            <p class="mt-1 text-xs text-slate-500"><?= esc($statistic['detail']) ?></p>
        </article>
    <?php endforeach; ?>
</section>

<section class="mt-8">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Peminjaman Terbaru</h2>
            <p class="mt-1 text-sm text-slate-600">Lima transaksi terakhir.</p>
        </div>
        <a class="text-sm font-medium text-blue-700 hover:underline" href="<?= esc(site_url('borrowings'), 'attr') ?>">
            Lihat riwayat
        </a>
    </div>

    <div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-100 text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr>
                        <th class="px-5 py-3" scope="col">Kode Transaksi</th>
                        <?php if ($isAdmin): ?>
                            <th class="px-5 py-3" scope="col">Peminjam</th>
                        <?php endif; ?>
                        <th class="px-5 py-3" scope="col">Judul Buku</th>
                        <th class="px-5 py-3" scope="col">Tanggal Pinjam</th>
                        <th class="px-5 py-3" scope="col">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php if ($recentBorrowings === []): ?>
                        <tr>
                            <td class="px-5 py-8 text-center text-slate-500" colspan="<?= esc($isAdmin ? '5' : '4', 'attr') ?>">
                                Belum ada transaksi peminjaman.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentBorrowings as $borrowing): ?>
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900"><?= esc($borrowing['kode_transaksi']) ?></td>
                                <?php if ($isAdmin): ?>
                                    <td class="px-5 py-4 text-slate-700"><?= esc($borrowing['nama_anggota']) ?></td>
                                <?php endif; ?>
                                <td class="px-5 py-4 text-slate-700"><?= esc($borrowing['judul_buku']) ?></td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                    <?= esc(date('d/m/Y', strtotime($borrowing['tgl_pinjam']))) ?>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <?php if ($borrowing['status'] === 'dipinjam'): ?>
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-800">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
