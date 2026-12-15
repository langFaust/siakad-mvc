<?php

$errors = flash('errors') ?? [];
$statuses = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
$isDetail = $selectedJadwal !== null;

$cellInput = 'block w-full rounded-md border border-gray-300 bg-white px-2 py-1.5 text-xs text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Absensi Siswa</h1>
        <p class="mt-1 text-sm text-gray-500">
            <?= $isDetail
                ? 'Tandai kehadiran siswa, lalu simpan absensi.'
                : 'Pilih jadwal mengajar hari ini atau jadwal terdekat, lalu masuk ke halaman absensinya.' ?>
        </p>
    </div>
    <?php if ($isDetail): ?>
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?= e(url('guru/absensi')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-200 bg-white px-4 text-sm font-medium text-gray-600 transition-colors   ">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke daftar jadwal
            </a>
        </div>
    <?php endif; ?>
</div>

<?php if ($errors !== []): ?>
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
        <span><?= e(reset($errors)) ?></span>
    </div>
<?php endif; ?>

<?php if (!$isDetail): ?>
    <?php if ($cardGroups === []): ?>
        <div class="rounded-xl border border-gray-200 bg-white px-5 py-16 shadow-card">
            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                <i class="fa-solid fa-clock text-2xl"></i>
                Belum ada jadwal mengajar yang dapat diisi absensinya.
            </div>
        </div>
    <?php else: ?>
        <div class="space-y-7">
            <?php foreach ($cardGroups as $group): ?>
                <?php $isToday = (bool) $group['is_today']; ?>
                <section>
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-sm font-semibold text-primary-900"><?= e($group['label']) ?></h2>
                            <span class="text-xs text-gray-400"><?= e($group['hari']) ?>, <?= e(format_date($group['tanggal'])) ?></span>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                        <?php foreach ($group['items'] as $item): ?>
                            <?php $detailUrl = url('guru/absensi?jadwal=' . (int) $item['id'] . '&tanggal=' . $item['tanggal_absensi']); ?>
                            <div class="flex flex-col gap-3 rounded-xl border p-4 shadow-card <?= $isToday ? 'border-emerald-600 bg-emerald-600' : 'border-gray-200 bg-white' ?>">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold <?= $isToday ? 'text-white' : 'text-primary-900' ?>"><?= e($item['nama_mapel'] ?? '-') ?></p>
                                    <p class="mt-0.5 text-xs <?= $isToday ? 'text-emerald-50' : 'text-gray-500' ?>"><?= e($item['nama_kelas'] ?? '-') ?></p>
                                </div>
                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs <?= $isToday ? 'text-emerald-50' : 'text-gray-500' ?>">
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-clock text-[11px] <?= $isToday ? 'text-emerald-100' : 'text-gray-400' ?>"></i>
                                        <span class="tabular-nums"><?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?></span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar text-[11px] <?= $isToday ? 'text-emerald-100' : 'text-gray-400' ?>"></i>
                                        <?= e($group['hari']) ?>
                                    </span>
                                </div>
                                <div class="mt-auto flex justify-center pt-1">
                                    <a href="<?= e($detailUrl) ?>"
                                       class="inline-flex h-9 items-center justify-center gap-2 rounded-lg px-4 text-xs font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 <?= $isToday ? 'bg-white text-emerald-700  focus:ring-white focus:ring-offset-emerald-600' : 'bg-primary text-white  focus:ring-primary focus:ring-offset-white' ?>">
                                        Isi Absensi
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

<?php else: ?>
    <form method="post" action="<?= e(url('guru/absensi/simpan')) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <?= csrf_field() ?>
        <input type="hidden" name="jadwal_id" value="<?= (int) $selectedJadwal['id'] ?>">
        <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">

        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <span class="flex items-center gap-2 text-sm font-semibold text-primary-900">
                <i class="fa-solid fa-clipboard-user text-xs text-gray-400"></i>
                <span>
                    <?= e($selectedJadwal['nama_mapel'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e($selectedJadwal['nama_kelas'] ?? '-') ?>
                    <span class="font-normal text-gray-400">&middot;</span> <?= e(format_date($tanggal)) ?>
                </span>
            </span>
            <span><?= count($siswa) ?> siswa</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th scope="col" class="w-14 px-5 py-3 font-semibold">No</th>
                        <th scope="col" class="px-5 py-3 font-semibold">NIS</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th scope="col" class="w-36 px-5 py-3 font-semibold">Status</th>
                        <th scope="col" class="w-56 px-5 py-3 font-semibold">Keterangan</th>
                        <th scope="col" class="px-5 py-3 text-center font-semibold">Rekap (H/I/S/A)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($siswa === []): ?>
                        <tr>
                            <td colspan="6" class="px-5 py-12">
                                <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                    <i class="fa-solid fa-users text-xl"></i>
                                    Belum ada siswa di kelas ini.
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($siswa as $index => $murid): ?>
                        <?php
                        $nis = (string) $murid['nis'];
                        $row = $absensiMap[$nis] ?? null;
                        $status = $row['status'] ?? 'Hadir';
                        $rekapSiswa = $rekap[$nis] ?? [];
                        ?>
                        <tr class="transition-colors ">
                            <td class="px-5 py-3 text-gray-500"><?= $index + 1 ?></td>
                            <td class="px-5 py-3">
                                <span><?= e($nis) ?></span>
                            </td>
                            <td class="px-5 py-3 font-medium text-primary-900"><?= e($murid['nama']) ?></td>
                            <td class="px-5 py-3">
                                <select class="<?= $cellInput ?>" name="status[<?= e($nis) ?>]">
                                    <?php foreach ($statuses as $option): ?>
                                        <option value="<?= e($option) ?>" <?= selected_if($status, $option) ?>><?= e($option) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="px-5 py-3">
                                <input
                                    type="text"
                                    class="<?= $cellInput ?>"
                                    name="keterangan[<?= e($nis) ?>]"
                                    value="<?= e($row['keterangan'] ?? '') ?>"
                                    maxlength="255"
                                    placeholder="Opsional"
                                >
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <span><?= (int) ($rekapSiswa['Hadir'] ?? 0) ?></span>
                                    <span><?= (int) ($rekapSiswa['Izin'] ?? 0) ?></span>
                                    <span><?= (int) ($rekapSiswa['Sakit'] ?? 0) ?></span>
                                    <span><?= (int) ($rekapSiswa['Alpa'] ?? 0) ?></span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <small class="text-xs text-gray-500">Rekap: H = Hadir, I = Izin, S = Sakit, A = Alpa.</small>
            <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
                <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Absensi
            </button>
        </div>
    </form>
<?php endif; ?>
