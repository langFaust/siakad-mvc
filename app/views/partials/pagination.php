<?php


use App\Core\Paginator;


if (!isset($paginator) || $paginator->totalPages() <= 1) {
    return;
}

$pages = $paginator->pageRange(2);
$basePath = current_path();
?>
<div class="mt-6 flex flex-col items-center gap-4 sm:flex-row sm:justify-between">
    <p class="text-xs text-gray-500">
        Menampilkan <strong class="font-semibold text-primary-900"><?= $paginator->from() ?></strong>
        &ndash; <strong class="font-semibold text-primary-900"><?= $paginator->to() ?></strong>
        dari <strong class="font-semibold text-primary-900"><?= $paginator->total ?></strong> data
    </p>

    <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
        <?php if ($paginator->hasPrevious()): ?>
            <a href="<?= e(paginate_url($paginator->previousPage())) ?>"
               class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-xs text-gray-500 transition-colors   "
               aria-label="Halaman sebelumnya">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
            </a>
        <?php else: ?>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-100 bg-gray-50 text-xs text-gray-300" aria-hidden="true">
                <i class="fa-solid fa-chevron-left text-[10px]"></i>
            </span>
        <?php endif; ?>

        <?php foreach ($pages as $page): ?>
            <?php if ($page === null): ?>
                <span class="inline-flex h-8 w-6 items-center justify-center text-xs text-gray-400">&hellip;</span>
            <?php elseif ($page === $paginator->currentPage): ?>
                <span class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-primary px-2 text-xs font-semibold text-white" aria-current="page"><?= $page ?></span>
            <?php else: ?>
                <a href="<?= e(paginate_url($page)) ?>"
                   class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg border border-gray-200 bg-white px-2 text-xs font-medium text-gray-600 transition-colors   ">
                    <?= $page ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($paginator->hasNext()): ?>
            <a href="<?= e(paginate_url($paginator->nextPage())) ?>"
               class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 bg-white text-xs text-gray-500 transition-colors   "
               aria-label="Halaman berikutnya">
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </a>
        <?php else: ?>
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-gray-100 bg-gray-50 text-xs text-gray-300" aria-hidden="true">
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </span>
        <?php endif; ?>
    </nav>
</div>
