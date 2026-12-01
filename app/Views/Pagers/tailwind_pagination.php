<?php

$pager->setSurroundCount(2);
$buttonClass = 'px-3.5 py-2 rounded-md bg-white text-slate-700 border border-slate-300 hover:bg-slate-100';
?>
<nav aria-label="Navigasi Halaman" class="mt-8 flex items-center justify-center">
    <ul class="flex flex-wrap items-center justify-center gap-1.5 px-4 text-sm">
        <?php if ($pager->hasPreviousPage()): ?>
            <li>
                <a href="<?= esc($pager->getFirst(), 'attr') ?>" class="<?= esc($buttonClass, 'attr') ?>" aria-label="Halaman pertama">Awal</a>
            </li>
            <li>
                <a href="<?= esc($pager->getPreviousPage(), 'attr') ?>" class="<?= esc($buttonClass, 'attr') ?>" aria-label="Halaman sebelumnya">Sebelumnya</a>
            </li>
        <?php endif; ?>

        <?php foreach ($pager->links() as $link): ?>
            <li>
                <a href="<?= esc($link['uri'], 'attr') ?>"
                   class="<?= esc($link['active'] ? 'px-3.5 py-2 rounded-md bg-blue-600 text-white font-medium border border-blue-600' : $buttonClass, 'attr') ?>"
                   <?= $link['active'] ? 'aria-current="page"' : '' ?>>
                    <?= esc($link['title']) ?>
                </a>
            </li>
        <?php endforeach; ?>

        <?php if ($pager->hasNextPage()): ?>
            <li>
                <a href="<?= esc($pager->getNextPage(), 'attr') ?>" class="<?= esc($buttonClass, 'attr') ?>" aria-label="Halaman berikutnya">Berikutnya</a>
            </li>
            <li>
                <a href="<?= esc($pager->getLast(), 'attr') ?>" class="<?= esc($buttonClass, 'attr') ?>" aria-label="Halaman terakhir">Akhir</a>
            </li>
        <?php endif; ?>
    </ul>
</nav>
