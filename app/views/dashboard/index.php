<?php

$user = auth_user();
$hour = (int) date('G');
$greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));

$stats = [
    ['label' => 'Total Siswa', 'value' => (int) $totalSiswa],
    ['label' => 'Total Guru', 'value' => (int) $totalGuru],
    ['label' => 'Total Kelas', 'value' => (int) $totalKelas],
    ['label' => 'Mata Pelajaran', 'value' => (int) $totalMapel],
    ['label' => 'Jurusan', 'value' => (int) $totalJurusan],
    ['label' => 'Jadwal', 'value' => (int) $totalJadwal],
];
?>
<section class="dashboard-overview" aria-label="Ringkasan data akademik">
    <div>
        <span class="dashboard-overview-kicker">Ringkasan Akademik</span>
        <h1 class="dashboard-overview-title"><?= e($greeting) ?>, <?= e($user['name'] ?? 'Administrator') ?></h1>
        <p class="dashboard-overview-description">Pantau data sekolah dan aktivitas akademik dari satu tempat.</p>
    </div>
    <div class="dashboard-overview-stats dashboard-overview-stats--six">
    <?php foreach ($stats as $stat): ?>
        <div class="dashboard-overview-stat">
            <p class="dashboard-overview-stat-label"><?= e($stat['label']) ?></p>
            <p class="dashboard-overview-stat-value"><?= $stat['value'] ?></p>
        </div>
    <?php endforeach; ?>
    </div>
</section>
