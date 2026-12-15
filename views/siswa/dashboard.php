<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
$initial = strtoupper(substr((string) ($siswa['nama'] ?? 'S'), 0, 1));

$stats = [
    ['label' => 'Tugas', 'value' => (int) $totalTugas],
    ['label' => 'Rata-rata Nilai', 'value' => $rataRata === null ? '-' : (string) $rataRata],
    ['label' => 'Hadir', 'value' => (int) ($rekap['Hadir'] ?? 0)],
    ['label' => 'Alpa', 'value' => (int) ($rekap['Alpa'] ?? 0)],
];
?>
<section class="dashboard-overview" aria-label="Ringkasan akademik siswa">
    <div>
        <span class="dashboard-overview-kicker">Portal Siswa</span>
        <h1 class="dashboard-overview-title"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Siswa') ?></h1>
        <p class="dashboard-overview-description"><?= e($siswa['nama_kelas'] ?? '-') ?> &middot; <?= e($siswa['nama_jurusan'] ?? '-') ?>. Pantau jadwal, tugas, nilai, dan kehadiran Anda.</p>
    </div>
    <div class="dashboard-overview-stats">
    <?php foreach ($stats as $stat): ?>
        <div class="dashboard-overview-stat">
            <p class="dashboard-overview-stat-label"><?= e($stat['label']) ?></p>
            <p class="dashboard-overview-stat-value"><?= e($stat['value']) ?></p>
        </div>
    <?php endforeach; ?>
    </div>
</section>

<div class="mt-7 grid gap-4 xl:grid-cols-5">
    <section class="dashboard-panel xl:col-span-2" aria-labelledby="student-profile-title">
        <div class="dashboard-panel-head">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-id-card text-xs text-gray-400"></i>
                <h2 id="student-profile-title" class="dashboard-panel-title">Data saya</h2>
            </div>
        </div>
        <div class="p-5">
            <div class="flex items-center gap-3 border-b border-gray-100 pb-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-semibold text-primary-800"><?= e($initial) ?></span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-primary-900"><?= e($siswa['nama']) ?></p>
                    <p class="truncate text-xs text-gray-500"><?= e($siswa['nama_kelas'] ?? '-') ?> &middot; <?= e($siswa['nama_jurusan'] ?? '-') ?></p>
                </div>
            </div>
            <dl class="divide-y divide-gray-100 text-sm">
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">NIS</dt>
                    <dd class="font-medium tabular-nums text-primary-900"><?= e($siswa['nis']) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">NISN</dt>
                    <dd class="font-medium tabular-nums text-primary-900"><?= e($siswa['nisn']) ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">Kelas</dt>
                    <dd class="font-medium text-primary-900"><?= e($siswa['nama_kelas'] ?? '-') ?></dd>
                </div>
                <div class="flex items-center justify-between gap-4 py-3">
                    <dt class="text-gray-500">Jurusan</dt>
                    <dd class="text-right font-medium text-primary-900"><?= e($siswa['nama_jurusan'] ?? '-') ?></dd>
                </div>
            </dl>
        </div>
    </section>

    <?php
    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    $jadwalByDay = array_fill_keys($days, []);
    foreach ($jadwal as $item) {
        $h = (string) ($item['hari'] ?? '');
        if (isset($jadwalByDay[$h])) {
            $jadwalByDay[$h][] = $item;
        }
    }
    $activeDay = 'Senin';
    ?>
    <section class="dashboard-panel flex flex-col xl:col-span-3" aria-labelledby="student-schedule-title">
        <div class="dashboard-panel-head">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-clock text-xs text-gray-400"></i>
                <h2 id="student-schedule-title" class="dashboard-panel-title">Jadwal kelas</h2>
            </div>
            <div class="flex w-full flex-col gap-2 sm:w-auto sm:items-end">
                <div class="flex max-w-full overflow-x-auto pb-1" role="tablist" aria-label="Pilih hari" data-day-tabs data-no-url-sync>
                    <?php foreach ($days as $day): ?>
                        <?php $isActive = $day === $activeDay; ?>
                        <button type="button"
                                role="tab"
                                aria-selected="<?= $isActive ? 'true' : 'false' ?>"
                                data-day-tab="<?= e($day) ?>"
                                class="shrink-0 border-b-2 px-2.5 py-1.5 text-xs font-medium transition-colors <?= $isActive
                                    ? 'border-primary-600 text-primary-800'
                                    : 'border-transparent text-gray-500  ' ?>">
                            <?= e($day) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php foreach ($days as $day): ?>
            <?php $dayItems = $jadwalByDay[$day] ?? []; ?>
            <div data-day-panel="<?= e($day) ?>" class="overflow-x-auto <?= $day === $activeDay ? '' : 'hidden' ?>">
                <table class="dashboard-table min-w-[480px]">
                    <thead>
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Mapel</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Guru</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($dayItems === []): ?>
                            <tr>
                                <td colspan="3" class="px-5 py-12">
                                    <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                        <i class="fa-solid fa-clock text-xl"></i>
                                        Tidak ada jadwal pada hari <?= e($day) ?>.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($dayItems as $item): ?>
                            <tr>
                                <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></td>
                                <td class="px-5 py-3.5 text-xs text-gray-500"><?= e($item['nama_guru'] ?? '-') ?></td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-gray-500">
                                    <?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endforeach; ?>
    </section>
</div>

<section class="dashboard-panel mt-4" aria-labelledby="student-tasks-title">
    <div class="dashboard-panel-head">
        <div class="flex items-center gap-2">
            <i class="fa-solid fa-file-lines text-xs text-gray-400"></i>
            <h2 id="student-tasks-title" class="dashboard-panel-title">Tugas terbaru</h2>
        </div>
        <a class="text-xs font-medium text-primary-600 transition-colors " href="<?= e(url('siswa/tugas')) ?>">Lihat semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="dashboard-table min-w-[560px]">
            <thead>
                <tr>
                    <th scope="col" class="px-5 py-3 font-semibold">Tugas</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Mapel</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Tenggat</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($tugas === []): ?>
                    <tr>
                        <td colspan="3" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-file-lines text-xl"></i>
                                Belum ada tugas.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($tugas as $item): ?>
                    <tr>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['judul']) ?></td>
                        <td class="px-5 py-3.5 text-xs text-gray-500"><?= e($item['nama_mapel']) ?></td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-xs text-gray-500"><?= e(format_date($item['tenggat'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
