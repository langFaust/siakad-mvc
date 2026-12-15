<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Master Data</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Data Tahun Ajaran</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola periode tahun ajaran sekolah.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <form class="relative" method="get" action="<?= e(url('tahun-ajaran')) ?>">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="text" name="q" value="<?= e($q) ?>" aria-label="Cari tahun ajaran" class="h-10 w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3 text-sm text-primary-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:w-64" placeholder="Cari kode / tahun ajaran...">
            <button class="sr-only" type="submit">Cari</button>
        </form>
        <a href="<?= e(url('tahun-ajaran/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Tahun
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-calendar-days text-xs text-gray-400"></i>
            <span>Daftar Tahun Ajaran</span>
        </div>
        <span><?= $paginator->total ?> data</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="hidden w-16 px-5 py-3 font-semibold sm:table-cell">No</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Tahun Mulai</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Tahun Selesai</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Periode</th>
                    <th scope="col" class="w-28 px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="5" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-calendar-days text-xl"></i>
                                <?= $q !== '' ? 'Tahun ajaran tidak ditemukan.' : 'Belum ada data tahun ajaran.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr class="transition-colors ">
                        <td class="hidden px-5 py-3.5 text-gray-500 sm:table-cell"><?= $paginator->from() + $index ?></td>
                        <td class="hidden px-5 py-3.5 text-gray-500 md:table-cell"><?= e($item['tahun_mulai']) ?></td>
                        <td class="hidden px-5 py-3.5 text-gray-500 md:table-cell"><?= e($item['tahun_selesai']) ?></td>
                        <td class="px-5 py-3.5">
                            <span><?= e($item['tahun_mulai'] . '/' . $item['tahun_selesai']) ?></span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= e(url('tahun-ajaran/' . $item['kode_tahun_ajaran'] . '/edit')) ?>" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-emerald-600 bg-emerald-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Edit" aria-label="Edit <?= e($item['tahun_mulai'] . '/' . $item['tahun_selesai']) ?>">
                                    Edit
                                </a>
                                <form method="post" action="<?= e(url('tahun-ajaran/' . $item['kode_tahun_ajaran'] . '/delete')) ?>" class="inline-flex" data-confirm="Hapus tahun ajaran <?= e($item['tahun_mulai'] . '/' . $item['tahun_selesai']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-red-600 bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Hapus" aria-label="Hapus <?= e($item['tahun_mulai'] . '/' . $item['tahun_selesai']) ?>">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require ROOT_PATH . '/views/partials/pagination.php'; ?>
