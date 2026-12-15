<?php
$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
$jenisKelamin = old_value($old, $item ?? [], 'jenis_kelamin');
$kodeKelas = old_value($old, $item ?? [], 'kode_kelas');

$inputClass = 'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-1';
$inputNormal = 'border-gray-300 focus:border-primary focus:ring-primary';
$inputInvalid = 'border-red-300 focus:border-red-500 focus:ring-red-500';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Master Data</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900"><?= e($title) ?></h1>
        <p class="mt-1 text-sm text-gray-500"><?= $isEdit ? 'Perbarui data siswa. NIS tidak dapat diubah.' : 'Tambahkan data siswa baru.' ?></p>
    </div>
    <div>
        <a href="<?= e(url('siswa')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition-colors ">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>
</div>

<form method="post" action="<?= e($action) ?>" class="max-w-4xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card" novalidate>
    <?= csrf_field() ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-user-graduate text-xs text-gray-400"></i>
            <span>Informasi Siswa</span>
        </div>
        <span><?= $isEdit ? 'Mode edit' : 'Data baru' ?></span>
    </div>

    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
        <div>
            <label class="<?= $labelClass ?>" for="nis">NIS <span class="text-red-500">*</span></label>
            <input
                type="text"
                id="nis"
                name="nis"
                class="<?= $inputClass ?> <?= isset($errors['nis']) ? $inputInvalid : $inputNormal ?> <?= $isEdit ? 'cursor-not-allowed bg-gray-50 text-gray-500' : '' ?>"
                value="<?= e(old_value($old, $item ?? [], 'nis')) ?>"
                maxlength="17"
                <?= $isEdit ? 'readonly' : '' ?>
                required
                autofocus
            >
            <?php if ($isEdit): ?>
                <p class="mt-1.5 flex items-center gap-1.5 text-xs text-gray-500"><i class="fa-solid fa-lock text-[10px]"></i><span>Primary key tidak dapat diubah.</span></p>
            <?php endif; ?>
            <?= field_error($errors, 'nis') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="nama">Nama Siswa <span class="text-red-500">*</span></label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="<?= $inputClass ?> <?= isset($errors['nama']) ? $inputInvalid : $inputNormal ?>"
                value="<?= e(old_value($old, $item ?? [], 'nama')) ?>"
                maxlength="255"
                required
            >
            <?= field_error($errors, 'nama') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="nisn">NISN <span class="text-red-500">*</span></label>
            <input
                type="text"
                id="nisn"
                name="nisn"
                class="<?= $inputClass ?> <?= isset($errors['nisn']) ? $inputInvalid : $inputNormal ?>"
                value="<?= e(old_value($old, $item ?? [], 'nisn')) ?>"
                maxlength="10"
                required
            >
            <?= field_error($errors, 'nisn') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="kode_kelas">Kelas <span class="text-red-500">*</span></label>
            <select id="kode_kelas" name="kode_kelas" class="<?= $inputClass ?> <?= isset($errors['kode_kelas']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih kelas --</option>
                <?php foreach ($kelas as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($kodeKelas, $kode) ?>><?= e($nama) ?></option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'kode_kelas') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="jenis_kelamin">Jenis Kelamin <span class="text-red-500">*</span></label>
            <select id="jenis_kelamin" name="jenis_kelamin" class="<?= $inputClass ?> <?= isset($errors['jenis_kelamin']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="">-- Pilih jenis kelamin --</option>
                <option value="Laki-laki" <?= selected_if($jenisKelamin, 'Laki-laki') ?>>Laki-laki</option>
                <option value="Perempuan" <?= selected_if($jenisKelamin, 'Perempuan') ?>>Perempuan</option>
            </select>
            <?= field_error($errors, 'jenis_kelamin') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="tanggal_lahir">Tanggal Lahir <span class="text-red-500">*</span></label>
            <input
                type="date"
                id="tanggal_lahir"
                name="tanggal_lahir"
                class="<?= $inputClass ?> <?= isset($errors['tanggal_lahir']) ? $inputInvalid : $inputNormal ?>"
                value="<?= e(old_value($old, $item ?? [], 'tanggal_lahir')) ?>"
                required
            >
            <?= field_error($errors, 'tanggal_lahir') ?>
        </div>

        <div class="sm:col-span-2">
            <label class="<?= $labelClass ?>" for="alamat">Alamat <span class="text-red-500">*</span></label>
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
                class="<?= $inputClass ?> <?= isset($errors['alamat']) ? $inputInvalid : $inputNormal ?>"
                required
            ><?= e(old_value($old, $item ?? [], 'alamat')) ?></textarea>
            <?= field_error($errors, 'alamat') ?>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
        <a href="<?= e(url('siswa')) ?>" class="inline-flex h-10 items-center justify-center rounded-lg px-4 text-sm font-medium text-gray-600 transition-colors  ">Batal</a>
        <button type="submit" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan
        </button>
    </div>
</form>
