<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Master Data</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Data Siswa</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola data siswa dan kelasnya. NIS menjadi primary key.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <form class="relative" method="get" action="<?= e(url('siswa')) ?>">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="text" name="q" value="<?= e($q) ?>" aria-label="Cari siswa" class="h-10 w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3 text-sm text-primary-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:w-64" placeholder="Cari nama, NIS, atau NISN...">
            <button class="sr-only" type="submit">Cari</button>
        </form>
        <a href="<?= e(url('siswa/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Siswa
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-users text-xs text-gray-400"></i>
            <span>Daftar Siswa</span>
        </div>
        <span><?= $paginator->total ?> data</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="hidden w-16 px-5 py-3 font-semibold sm:table-cell">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">NIS</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">NISN</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Nama Siswa</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold xl:table-cell">JK</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">Tanggal Lahir</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Kelas</th>
                    <th scope="col" class="w-28 px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="8" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-users text-xl"></i>
                                <?= $q !== '' ? 'Siswa dengan kata kunci tersebut tidak ditemukan.' : 'Belum ada data siswa.' ?>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr class="transition-colors ">
                        <td class="hidden px-5 py-3.5 text-gray-500 sm:table-cell"><?= $paginator->from() + $index ?></td>
                        <td class="px-5 py-3.5">
                            <span><?= e($item['nis']) ?></span>
                        </td>
                        <td class="hidden px-5 py-3.5 text-gray-500 lg:table-cell"><?= e($item['nisn']) ?></td>
                        <td class="px-5 py-3.5">
                            <p class="font-medium text-primary-900"><?= e($item['nama']) ?></p>
                            <p class="mt-0.5 hidden max-w-[240px] truncate text-xs text-gray-500 md:block"><?= e($item['alamat']) ?></p>
                        </td>
                        <td class="hidden px-5 py-3.5 text-gray-500 xl:table-cell"><?= $item['jenis_kelamin'] === 'Laki-laki' ? 'L' : 'P' ?></td>
                        <td class="hidden px-5 py-3.5 text-xs text-gray-500 lg:table-cell"><?= e(format_date($item['tanggal_lahir'])) ?></td>
                        <td class="px-5 py-3.5">
                            <span><?= e($item['nama_kelas'] ?? '-') ?></span>
                            <?php if (!empty($item['nama_jurusan'])): ?>
                                <p class="mt-0.5 hidden text-xs text-gray-500 md:block"><?= e($item['nama_jurusan']) ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= e(url('siswa/' . $item['nis'] . '/edit')) ?>" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-emerald-600 bg-emerald-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Edit" aria-label="Edit <?= e($item['nama']) ?>">
                                    Edit
                                </a>
                                <form method="post" action="<?= e(url('siswa/' . $item['nis'] . '/delete')) ?>" class="inline-flex" data-confirm="Hapus siswa <?= e($item['nama']) ?>?">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-red-600 bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Hapus" aria-label="Hapus <?= e($item['nama']) ?>">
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
