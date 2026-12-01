<?php

helper('form');
helper('url');
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900">Riwayat Peminjaman</h1>
    <p class="mt-1 text-sm text-slate-600">
        <?= esc($isAdmin ? 'Pantau transaksi peminjaman seluruh anggota.' : 'Lihat status peminjaman buku Anda.') ?>
    </p>
</div>

<div class="overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-100 text-xs font-semibold uppercase tracking-wide text-slate-600">
                <tr>
                    <th class="px-5 py-3" scope="col">Kode Transaksi</th>
                    <th class="px-5 py-3" scope="col">Peminjam</th>
                    <th class="px-5 py-3" scope="col">Judul Buku</th>
                    <th class="px-5 py-3" scope="col">Tanggal Pinjam</th>
                    <th class="px-5 py-3" scope="col">Jatuh Tempo</th>
                    <th class="px-5 py-3" scope="col">Status</th>
                    <th class="px-5 py-3 text-right" scope="col">Denda</th>
                    <?php if ($isAdmin): ?>
                        <th class="px-5 py-3 text-right" scope="col">Tindakan</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                <?php if ($borrowings === []): ?>
                    <tr>
                        <td class="px-5 py-8 text-center text-slate-500" colspan="<?= esc($isAdmin ? '8' : '7', 'attr') ?>">
                            Belum ada transaksi peminjaman.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($borrowings as $borrowing): ?>
                        <?php $isActive = $borrowing['status'] === 'dipinjam'; ?>
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-900"><?= esc($borrowing['kode_transaksi']) ?></td>
                            <td class="px-5 py-4 text-slate-700"><?= esc($borrowing['nama_anggota']) ?></td>
                            <td class="px-5 py-4 text-slate-700"><?= esc($borrowing['judul_buku']) ?></td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                <?= esc(date('d/m/Y', strtotime($borrowing['tgl_pinjam']))) ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-700">
                                <?= esc(date('d/m/Y', strtotime($borrowing['tgl_jatuh_tempo']))) ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <?php if ($isActive): ?>
                                    <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-medium text-amber-800">Dipinjam</span>
                                <?php else: ?>
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-medium text-emerald-800">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right text-slate-700">
                                Rp <?= esc(number_format((int) $borrowing['denda'], 0, ',', '.')) ?>
                            </td>
                            <?php if ($isAdmin): ?>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <?php if ($isActive): ?>
                                        <form action="<?= esc(site_url('admin/borrowings/' . $borrowing['id'] . '/return'), 'attr') ?>"
                                              method="post" onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                                            <?= csrf_field() ?>
                                            <button class="rounded-md bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700"
                                                    type="submit">Konfirmasi Kembali</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-slate-400">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
