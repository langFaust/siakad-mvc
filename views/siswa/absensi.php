<?php

$stats = [
    ['label' => 'Hadir', 'value' => (int) ($rekap['Hadir'] ?? 0), 'icon' => 'fa-circle-check', 'tone' => 'emerald'],
    ['label' => 'Izin', 'value' => (int) ($rekap['Izin'] ?? 0), 'icon' => 'fa-envelope-open-text', 'tone' => 'amber'],
    ['label' => 'Sakit', 'value' => (int) ($rekap['Sakit'] ?? 0), 'icon' => 'fa-notes-medical', 'tone' => 'primary'],
    ['label' => 'Alpa', 'value' => (int) ($rekap['Alpa'] ?? 0), 'icon' => 'fa-user-xmark', 'tone' => 'red'],
];

$toneClass = [
    'emerald' => 'bg-emerald-50 text-emerald-700',
    'amber'   => 'bg-amber-50 text-amber-700',
    'primary' => 'bg-primary-50 text-primary-700',
    'red'     => 'bg-red-50 text-red-700',
];
?>
<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Absensi Saya</h1>
    <p class="mt-1 text-sm text-gray-500">Riwayat kehadiran Anda pada setiap jadwal pelajaran.</p>
</div>

<div class="mb-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php foreach ($stats as $stat): ?>
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-card">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500"><?= e($stat['label']) ?></p>
                    <p class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= $stat['value'] ?></p>
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg <?= $toneClass[$stat['tone']] ?>">
                    <i class="fa-solid <?= e($stat['icon']) ?> text-sm"></i>
                </span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-clipboard-check text-xs text-gray-400"></i>
            <span>Riwayat Kehadiran</span>
        </div>
        <span><?= count($items) ?> catatan</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tanggal</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Mata Pelajaran</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Guru</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Jam</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Status</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Keterangan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-clipboard-check text-xl"></i>
                                Belum ada data absensi.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <tr class="transition-colors ">
                        <td class="px-5 py-3.5 text-gray-500"><?= $index + 1 ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-gray-500"><?= e(format_date($item['tanggal'])) ?></td>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_mapel']) ?></td>
                        <td class="px-5 py-3.5 text-gray-500"><?= e($item['nama_guru']) ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-gray-500">
                            <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                        </td>
                        <td class="px-5 py-3.5">
                            <span><?= e($item['status']) ?></span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-gray-500"><?= e($item['keterangan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
