<div class="mb-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Tugas</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola tugas untuk kelas yang Anda ajar dan pantau tenggatnya.</p>
        </div>
        <a href="<?= e(url('guru/tugas/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-plus text-xs"></i> Buat Tugas Baru
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-list-check text-xs text-gray-400"></i>
            <span>Daftar Tugas</span>
        </div>
        <span><?= count($items) ?> tugas</span>
    </div>
    <ul class="divide-y divide-gray-100">
        <?php if ($items === []): ?>
            <li class="px-5 py-16">
                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                    <i class="fa-solid fa-file-pen text-2xl"></i>
                    Belum ada tugas yang dibuat.
                </div>
            </li>
        <?php endif; ?>

        <?php foreach ($items as $item): ?>
            <li class="flex items-start gap-4 px-5 py-4">
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <strong class="text-sm font-semibold text-primary-900"><?= e($item['judul']) ?></strong>
                        <span><?= e($item['nama_kelas']) ?></span>
                        <?php if (strtotime((string) $item['tenggat']) < strtotime(date('Y-m-d'))): ?>
                            <span>Lewat</span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($item['deskripsi'])): ?>
                        <p class="mt-1.5 text-sm text-gray-500"><?= e($item['deskripsi']) ?></p>
                    <?php endif; ?>

                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-gray-500">
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-book-open text-[10px] text-gray-400"></i><?= e($item['nama_mapel']) ?></span>
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-calendar-plus text-[10px] text-gray-400"></i>Diberikan <?= e(format_date($item['tanggal_diberikan'])) ?></span>
                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-hourglass-half text-[10px] text-gray-400"></i>Tenggat <?= e(format_date($item['tenggat'])) ?></span>
                    </div>
                </div>

                <form method="post" action="<?= e(url('guru/tugas/' . $item['id'] . '/hapus')) ?>" data-confirm="Hapus tugas <?= e($item['judul']) ?>?">
                    <?= csrf_field() ?>
                    <button type="submit" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-red-600 bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Hapus" aria-label="Hapus tugas <?= e($item['judul']) ?>">Hapus</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
