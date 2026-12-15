<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Jadwal Pelajaran</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola jadwal berdasarkan tahun ajaran dan kelas.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <a href="<?= e(url('jadwal/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors ">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Jadwal
        </a>
    </div>
</div>

<form method="get" action="<?= e(url('jadwal')) ?>" class="mb-5 rounded-xl border border-gray-200 bg-white p-5 shadow-card">
    <div class="grid gap-4 md:grid-cols-2 md:items-end">
        <div>
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="kode_tahun_ajaran">Tahun Ajaran</label>
            <select id="kode_tahun_ajaran" name="kode_tahun_ajaran" class="block h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua tahun ajaran</option>
                <?php foreach ($tahunAjaran as $kode => $label): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($kodeTahunAjaran, $kode) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="kode_kelas">Kelas</label>
            <select id="kode_kelas" name="kode_kelas" class="block h-10 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Semua kelas</option>
                <?php foreach ($kelas as $kode => $label): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($kodeKelas, $kode) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="mt-4 flex flex-wrap items-center justify-end gap-2">
        <a href="<?= e(url('jadwal')) ?>" class="inline-flex h-9 items-center rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-600 transition-colors   ">Reset</a>
        <button type="submit" class="inline-flex h-9 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors ">
            <i class="fa-solid fa-filter text-xs"></i> Terapkan Filter
        </button>
    </div>
</form>

<div class="mb-4 flex items-center justify-between rounded-xl border border-gray-200 bg-white px-5 py-4 shadow-card">
    <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
        <i class="fa-solid fa-clock text-xs text-gray-400"></i>
        <span>Daftar Jadwal</span>
    </div>
    <span><?= (int) $total ?> data</span>
</div>

<?php if ($items === []): ?>
    <div class="rounded-xl border border-gray-200 bg-white px-5 py-12 text-center text-sm text-gray-400 shadow-card">
        <i class="fa-solid fa-clock mb-2 block text-xl"></i>
        <?= ($q !== '' || $kodeTahunAjaran !== '' || $kodeKelas !== '') ? 'Jadwal sesuai filter tidak ditemukan.' : 'Belum ada data jadwal.' ?>
    </div>
<?php endif; ?>

<?php if ($items !== []): ?>
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-600">
                    <tr>
                        <th class="border-b border-gray-200 px-5 py-3 font-semibold">Hari</th>
                        <th class="border-b border-gray-200 px-5 py-3 font-semibold">Mata Pelajaran</th>
                        <th class="border-b border-gray-200 px-5 py-3 font-semibold">Guru</th>
                        <th class="border-b border-gray-200 px-5 py-3 font-semibold">Kelas</th>
                        <th class="border-b border-gray-200 px-5 py-3 font-semibold">Jam</th>
                        <th class="w-28 border-b border-gray-200 px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr class="transition-colors ">
                            <td class="border-b border-gray-100 px-5 py-3.5 font-medium text-primary-900"><?= e($item['hari'] ?? '-') ?></td>
                            <td class="border-b border-gray-100 px-5 py-3.5 text-primary-900"><?= e($item['nama_mapel'] ?? '-') ?></td>
                            <td class="border-b border-gray-100 px-5 py-3.5 text-gray-600"><?= e($item['nama_guru'] ?? '-') ?></td>
                            <td class="border-b border-gray-100 px-5 py-3.5 text-gray-600"><?= e($item['nama_kelas'] ?? '-') ?></td>
                            <td class="whitespace-nowrap border-b border-gray-100 px-5 py-3.5 tabular-nums text-gray-600"><?= e(substr((string) $item['jam_masuk'], 0, 5)) ?>&ndash;<?= e(substr((string) $item['jam_keluar'], 0, 5)) ?></td>
                            <td class="border-b border-gray-100 px-5 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="<?= e(url('jadwal/' . $item['id'] . '/edit')) ?>" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-emerald-600 bg-emerald-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Edit" aria-label="Edit jadwal">Edit</a>
                                    <form method="post" action="<?= e(url('jadwal/' . $item['id'] . '/delete')) ?>" class="inline-flex" data-confirm="Hapus jadwal ini?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-red-600 bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Hapus" aria-label="Hapus jadwal">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
