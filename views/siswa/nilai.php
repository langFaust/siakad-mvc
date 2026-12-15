<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Nilai Saya</h1>
    <p class="mt-1 text-sm text-gray-500">Nilai harian, UTS, UAS, dan rekap nilai akhir.</p>
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2 lg:max-w-2xl">
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Mata Pelajaran Dinilai</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= count($items) ?></p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700">
                <i class="fa-solid fa-book-open text-sm"></i>
            </span>
        </div>
    </div>
    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-card">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Rata-rata Nilai Akhir</p>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= $rataRata === null ? '-' : e((string) $rataRata) ?></p>
            </div>
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-700">
                <i class="fa-solid fa-chart-line text-sm"></i>
            </span>
        </div>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-star text-xs text-gray-400"></i>
            <span>Rincian Nilai</span>
        </div>
        <span><?= count($items) ?> mata pelajaran</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[880px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Mata Pelajaran</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Semester</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tahun Ajaran</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Tugas</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">UTS</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">UAS</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Akhir</th>
                    <th scope="col" class="px-5 py-3 text-center font-semibold">Predikat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="9" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-star text-xl"></i>
                                Belum ada nilai yang diinput.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $akhir = nilai_akhir($item['nilai_tugas'], $item['nilai_uts'], $item['nilai_uas']); ?>
                    <tr class="transition-colors ">
                        <td class="px-5 py-3.5 text-gray-500"><?= $index + 1 ?></td>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_mapel']) ?></td>
                        <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_semester']) ?></td>
                        <td class="px-5 py-3.5 text-xs text-gray-500"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></td>
                        <td class="px-5 py-3.5 text-center text-gray-500"><?= $item['nilai_tugas'] === null ? '-' : e((string) (float) $item['nilai_tugas']) ?></td>
                        <td class="px-5 py-3.5 text-center text-gray-500"><?= $item['nilai_uts'] === null ? '-' : e((string) (float) $item['nilai_uts']) ?></td>
                        <td class="px-5 py-3.5 text-center text-gray-500"><?= $item['nilai_uas'] === null ? '-' : e((string) (float) $item['nilai_uas']) ?></td>
                        <td class="px-5 py-3.5 text-center">
                            <span>
                                <?= $akhir === null ? '-' : e((string) $akhir) ?>
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-center text-xs font-semibold text-primary-900"><?= e(predikat($akhir)) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
