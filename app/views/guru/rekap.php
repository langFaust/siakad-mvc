<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Penilaian Guru</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Rekap Nilai Kelas</h1>
        <p class="mt-1 text-sm text-gray-500">Lihat kelengkapan nilai seluruh siswa pada kelas dan mata pelajaran yang Anda ajar.</p>
    </div>
    <a href="<?= e(url('guru/nilai')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors ">
        <i class="fa-solid fa-pen-to-square text-xs"></i> Input Nilai
    </a>
</div>

<div class="mb-4 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <form method="get" action="<?= e(url('guru/nilai/rekap')) ?>" class="grid gap-4 p-5 sm:grid-cols-4 sm:items-end">
        <div class="sm:col-span-2">
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="jadwal">Mata Pelajaran</label>
            <select class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" id="jadwal" name="jadwal" required>
                <option value="">-- Pilih jadwal --</option>
                <?php foreach ($jadwalOptions as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= selected_if($selectedId, $id) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="semester">Semester Penilaian</label>
            <select class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" id="semester" name="semester" required>
                <?php foreach ($semesterOptions as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($selectedSemester, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="inline-flex h-[42px] items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white " type="submit"><i class="fa-solid fa-filter text-xs"></i> Tampilkan</button>
    </form>
</div>

<?php if ($selectedJadwal === null): ?>
    <div class="rounded-xl border border-gray-200 bg-white px-5 py-16 text-center text-sm text-gray-400 shadow-card">Pilih jadwal untuk melihat rekap nilai.</div>
<?php else: ?>
    <div class="mb-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-card"><p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Total Siswa</p><p class="mt-1 text-2xl font-semibold text-primary-900"><?= count($items) ?></p></div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700">Lengkap</p><p class="mt-1 text-2xl font-semibold text-emerald-800"><?= $lengkap ?></p></div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4"><p class="text-[11px] font-semibold uppercase tracking-wider text-amber-700">Belum Lengkap</p><p class="mt-1 text-2xl font-semibold text-amber-800"><?= $belumLengkap ?></p></div>
        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-card"><p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Rata-rata Akhir</p><p class="mt-1 text-2xl font-semibold text-primary-900"><?= $rataRata === null ? '-' : e((string) $rataRata) ?></p></div>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
            <div><p class="text-sm font-semibold text-primary-900"><?= e($selectedJadwal['nama_mapel'] ?? '-') ?> &middot; <?= e($selectedJadwal['nama_kelas'] ?? '-') ?></p><p class="mt-1 text-xs text-gray-500"><?= e($semesterOptions[$selectedSemester] ?? '-') ?> &middot; <?= e(($selectedJadwal['tahun_mulai'] ?? '') . '/' . ($selectedJadwal['tahun_selesai'] ?? '')) ?></p></div>
            <span class="text-xs text-gray-500">Bobot <?= e((string) $bobot['tugas']) ?>% / <?= e((string) $bobot['uts']) ?>% / <?= e((string) $bobot['uas']) ?>%</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="w-12 px-5 py-3 font-semibold">No</th>
                        <th class="px-5 py-3 font-semibold">NIS</th>
                        <th class="px-5 py-3 font-semibold">Nama Siswa</th>
                        <th class="px-5 py-3 text-center font-semibold">Rata-rata Tugas</th>
                        <th class="px-5 py-3 text-center font-semibold">UTS</th>
                        <th class="px-5 py-3 text-center font-semibold">UAS</th>
                        <th class="px-5 py-3 text-center font-semibold">Nilai Akhir</th>
                        <th class="px-5 py-3 text-center font-semibold">Predikat</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?><tr><td colspan="10" class="px-5 py-12 text-center text-sm text-gray-400">Belum ada siswa atau hasil pencarian tidak ditemukan.</td></tr><?php endif; ?>
                <?php foreach ($items as $index => $item): ?>
                    <?php $akhir = nilai_akhir($item['nilai_tugas'], $item['nilai_uts'], $item['nilai_uas'], $bobot); ?>
                    <tr class="transition-colors ">
                        <td class="px-5 py-3.5 text-gray-500"><?= $index + 1 ?></td>
                        <td class="px-5 py-3.5 text-xs font-medium text-primary-700"><?= e($item['nis']) ?></td>
                        <td class="px-5 py-3.5 font-medium text-primary-900"><?= e($item['nama']) ?></td>
                        <td class="px-5 py-3.5 text-center"><?= $item['nilai_tugas'] === null ? '-' : e((string) $item['nilai_tugas']) ?></td>
                        <td class="px-5 py-3.5 text-center"><?= $item['nilai_uts'] === null ? '-' : e((string) $item['nilai_uts']) ?></td>
                        <td class="px-5 py-3.5 text-center"><?= $item['nilai_uas'] === null ? '-' : e((string) $item['nilai_uas']) ?></td>
                        <td class="px-5 py-3.5 text-center font-semibold"><?= $akhir === null ? '-' : e((string) $akhir) ?></td>
                        <td class="px-5 py-3.5 text-center font-semibold"><?= e(predikat($akhir)) ?></td>
                        <td class="px-5 py-3.5 text-center"><?php if ($akhir === null): ?><span>Belum lengkap</span><?php else: ?><span>Lengkap</span><?php endif; ?></td>
                        <td class="px-5 py-3.5 text-center"><a class="text-xs font-semibold text-primary-700 " href="<?= e(url('guru/nilai?jadwal=' . $selectedId . '&semester=' . rawurlencode($selectedSemester) . '&q=' . rawurlencode((string) $item['nis']))) ?>">Edit</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
