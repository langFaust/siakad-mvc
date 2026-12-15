<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

$stats = [
    ['label' => 'Jadwal Mengajar', 'value' => (int) $totalJadwal],
    ['label' => 'Kelas Diajar', 'value' => (int) $totalKelas],
    ['label' => 'Siswa Diajar', 'value' => (int) $totalSiswa],
    ['label' => 'Tugas Dibuat', 'value' => (int) $totalTugas],
];
?>
<section class="dashboard-overview" aria-label="Ringkasan aktivitas mengajar">
    <div>
        <span class="dashboard-overview-kicker">Ruang Kerja Guru</span>
        <h1 class="dashboard-overview-title"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Guru') ?></h1>
        <p class="dashboard-overview-description">Ringkasan jadwal, kelas, dan tugas yang Anda ampu.</p>
    </div>
    <div class="dashboard-overview-stats">
    <?php foreach ($stats as $stat): ?>
        <div class="dashboard-overview-stat">
            <p class="dashboard-overview-stat-label"><?= e($stat['label']) ?></p>
            <p class="dashboard-overview-stat-value"><?= $stat['value'] ?></p>
        </div>
    <?php endforeach; ?>
    </div>
</section>

<div class="mt-7 grid items-start gap-4 xl:grid-cols-5">
    <section class="dashboard-panel flex flex-col xl:col-span-3" aria-labelledby="teacher-schedule-title">
        <div class="dashboard-panel-head">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-clock text-xs text-gray-400"></i>
                <h2 id="teacher-schedule-title" class="dashboard-panel-title">Jadwal mengajar</h2>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors " href="<?= e(url('guru/jadwal')) ?>">Lihat semua</a>
        </div>
        <ul class="divide-y divide-gray-100">
            <?php if ($jadwal === []): ?>
                <li class="px-5 py-12">
                    <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                        <i class="fa-solid fa-clock text-xl"></i>
                        Belum ada jadwal mengajar.
                    </div>
                </li>
            <?php endif; ?>
            <?php foreach (array_slice($jadwal, 0, 6) as $item): ?>
                <li class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-medium text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></p>
                        <p class="truncate text-xs text-gray-500"><?= e(($item['tahun_mulai'] ?? '') . '/' . ($item['tahun_selesai'] ?? '')) ?></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span><?= e($item['nama_kelas'] ?? '-') ?></span>
                        <span class="text-xs text-gray-500">
                            <?= e($item['hari'] ?? '-') ?> &middot;
                            <span class="tabular-nums"><?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?></span>
                        </span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="dashboard-panel self-start xl:col-span-2" aria-labelledby="teacher-tasks-title">
        <div class="dashboard-panel-head">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-file-pen text-xs text-gray-400"></i>
                <h2 id="teacher-tasks-title" class="dashboard-panel-title">Tugas terbaru</h2>
            </div>
            <a class="text-xs font-medium text-primary-600 transition-colors " href="<?= e(url('guru/tugas')) ?>">Lihat semua</a>
        </div>
        <ul class="divide-y divide-gray-100">
            <?php if ($recentTugas === []): ?>
                <li class="px-5 py-8 text-center text-sm text-gray-500">
                    Belum ada tugas.
                </li>
            <?php endif; ?>
            <?php foreach ($recentTugas as $item): ?>
                <li class="flex flex-wrap items-start justify-between gap-3 px-5 py-4">
                    <div class="min-w-0 flex-1">
                        <p class="break-words text-sm font-medium text-primary-900"><?= e($item['judul']) ?></p>
                        <p class="mt-1 text-xs text-gray-500"><?= e($item['nama_mapel'] ?? '-') ?></p>
                    </div>
                    <div class="flex shrink-0 flex-col items-end gap-2">
                        <span><?= e($item['nama_kelas'] ?? '-') ?></span>
                        <span class="text-xs text-gray-500">Tenggat <?= e(format_date($item['tenggat'])) ?></span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>
