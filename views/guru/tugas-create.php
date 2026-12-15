<?php

$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$defaultMulai = date('Y-m-d');
$defaultTenggat = date('Y-m-d', strtotime('+7 days'));

$inputClass = 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
?>
<div class="mb-6">
    <a href="<?= e(url('guru/tugas')) ?>" class="inline-flex items-center gap-2 text-xs font-medium text-gray-500 transition-colors ">
        <i class="fa-solid fa-arrow-left text-[10px]"></i> Kembali ke Tugas
    </a>
    <span class="mt-5 block text-xs font-semibold uppercase tracking-wider text-gray-400">Akademik</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Tambah Tugas</h1>
    <p class="mt-1 text-sm text-gray-500">Buat tugas baru untuk kelas yang Anda ajar.</p>
</div>

<?php if ($errors !== []): ?>
    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
        <span><?= e(reset($errors)) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('guru/tugas/simpan')) ?>" class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <?= csrf_field() ?>

    <div class="flex items-center gap-2 border-b border-gray-200 px-5 py-4 text-sm font-semibold text-primary-900">
        <i class="fa-solid fa-file-pen text-xs text-gray-400"></i>
        <span>Informasi Tugas</span>
    </div>

    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
        <div>
            <label class="<?= $labelClass ?>" for="jadwal_id">Mata Pelajaran - Kelas <span class="text-red-500">*</span></label>
            <select class="<?= $inputClass ?>" id="jadwal_id" name="jadwal_id" required>
                <option value="">-- Pilih mata pelajaran - kelas --</option>
                <?php foreach ($jadwalOptions as $id => $label): ?>
                    <option value="<?= (int) $id ?>" <?= selected_if($old['jadwal_id'] ?? '', $id) ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="judul">Judul Tugas <span class="text-red-500">*</span></label>
            <input type="text" class="<?= $inputClass ?>" id="judul" name="judul" value="<?= e($old['judul'] ?? '') ?>" maxlength="255" required>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_semester">Semester <span class="text-red-500">*</span></label>
            <select class="<?= $inputClass ?>" id="kode_semester" name="kode_semester" required>
                <option value="">-- Pilih semester --</option>
                <?php foreach ($semesterOptions as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($old['kode_semester'] ?? '', $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="tanggal_diberikan">Tanggal Diberikan <span class="text-red-500">*</span></label>
            <input type="date" class="<?= $inputClass ?>" id="tanggal_diberikan" name="tanggal_diberikan" value="<?= e($old['tanggal_diberikan'] ?? $defaultMulai) ?>" required>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="tenggat">Tenggat <span class="text-red-500">*</span></label>
            <input type="date" class="<?= $inputClass ?>" id="tenggat" name="tenggat" value="<?= e($old['tenggat'] ?? $defaultTenggat) ?>" required>
        </div>

        <div class="sm:col-span-2">
            <label class="<?= $labelClass ?>" for="deskripsi">Deskripsi</label>
            <textarea class="<?= $inputClass ?>" id="deskripsi" name="deskripsi" rows="4" placeholder="Instruksi tugas (opsional)"><?= e($old['deskripsi'] ?? '') ?></textarea>
        </div>
    </div>

    <div class="flex justify-end gap-3 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:px-6">
        <a href="<?= e(url('guru/tugas')) ?>" class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-600 transition-colors ">Batal</a>
        <button class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Tugas
        </button>
    </div>
</form>
