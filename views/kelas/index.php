<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Master Data</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Data Kelas</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola kelas, jurusan, dan wali kelas dalam satu tempat.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <form class="relative" method="get" action="<?= e(url('kelas')) ?>">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="text" name="q" value="<?= e($q) ?>" aria-label="Cari kelas" class="h-10 w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3 text-sm text-primary-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:w-64" placeholder="Cari kode / kelas / jurusan...">
            <button class="sr-only" type="submit">Cari</button>
        </form>
        <a href="<?= e(url('kelas/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Kelas
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-door-open text-xs text-gray-400"></i>
            <span>Daftar Kelas</span>
        </div>
        <span><?= $paginator->total ?> data</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="hidden w-16 px-5 py-3 font-semibold sm:table-cell">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Kode Kelas</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Nama Kelas</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Tingkat</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">Jurusan</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">Wali Kelas</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold xl:table-cell">Siswa</th>
                    <th scope="col" class="w-28 px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="8" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-door-open text-xl"></i>
                                <?= $q !== '' ? 'Kelas dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data kelas.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr class="transition-colors ">
                        <td class="hidden px-5 py-3.5 text-gray-500 sm:table-cell"><?= $paginator->from() + $index ?></td>
                        <td class="px-5 py-3.5">
                            <span><?= e($item['kode_kelas']) ?></span>
                        </td>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_kelas']) ?></td>
                        <td class="hidden px-5 py-3.5 md:table-cell">
                            <span><?= e($item['tingkat']) ?></span>
                        </td>
                        <td class="hidden px-5 py-3.5 text-gray-500 lg:table-cell"><?= e($item['nama_jurusan'] ?? '-') ?></td>
                        <td class="hidden px-5 py-3.5 text-gray-500 lg:table-cell"><?= e($item['nama_guru'] ?? '-') ?></td>
                        <td class="hidden px-5 py-3.5 xl:table-cell">
                            <span class="text-xs text-gray-500"><?= (int) ($item['jumlah_siswa'] ?? 0) ?> siswa</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= e(url('kelas/' . $item['kode_kelas'] . '/edit')) ?>" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-emerald-600 bg-emerald-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Edit" aria-label="Edit <?= e($item['nama_kelas']) ?>">
                                    Edit
                                </a>
                                <form method="post" action="<?= e(url('kelas/' . $item['kode_kelas'] . '/delete')) ?>" class="inline-flex" data-confirm="Hapus kelas <?= e($item['nama_kelas']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-red-600 bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Hapus" aria-label="Hapus <?= e($item['nama_kelas']) ?>">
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
