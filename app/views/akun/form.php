<?php

$old = flash('old') ?? [];
$errors = flash('errors') ?? [];
$isEdit = $item !== null;
$currentRole = (string) old_value($old, $item ?? [], 'role', 'admin');
$currentKodeGuru = (string) old_value($old, $item ?? [], 'kode_guru');
$currentNis = (string) old_value($old, $item ?? [], 'nis');

$inputClass = 'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-1';
$inputNormal = 'border-gray-300 focus:border-primary focus:ring-primary';
$inputInvalid = 'border-red-300 focus:border-red-500 focus:ring-red-500';
$labelClass = 'mb-1.5 block text-sm font-medium text-primary-900';
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Sistem</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900"><?= e($title) ?></h1>
        <p class="mt-1 text-sm text-gray-500"><?= $isEdit ? 'Perbarui akun login dan relasinya.' : 'Buat akun login baru untuk admin, guru, atau siswa.' ?></p>
    </div>
    <div>
        <a href="<?= e(url('akun')) ?>" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition-colors ">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
        </a>
    </div>
</div>

<form method="post" action="<?= e($action) ?>" class="max-w-4xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card" novalidate>
    <?= csrf_field() ?>

    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4 sm:px-6">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-user-shield text-xs text-gray-400"></i>
            <span>Informasi Akun</span>
        </div>
        <span><?= $isEdit ? 'Mode edit' : 'Akun baru' ?></span>
    </div>

    <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
        <div>
            <label class="<?= $labelClass ?>" for="name">Nama <span class="text-red-500">*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                class="<?= $inputClass ?> <?= isset($errors['name']) ? $inputInvalid : $inputNormal ?>"
                value="<?= e(old_value($old, $item ?? [], 'name')) ?>"
                maxlength="255"
                required
                autofocus
            >
            <?= field_error($errors, 'name') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="email">Email <span data-email-required class="text-red-500">*</span></label>
            <input
                type="email"
                id="email"
                name="email"
                class="<?= $inputClass ?> <?= isset($errors['email']) ? $inputInvalid : $inputNormal ?>"
                value="<?= e(old_value($old, $item ?? [], 'email')) ?>"
                maxlength="255"
            >
            <p data-email-hint class="mt-1.5 text-xs text-gray-500">Wajib untuk akun administrator.</p>
            <?= field_error($errors, 'email') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="role">Role <span class="text-red-500">*</span></label>
            <select id="role" name="role" class="<?= $inputClass ?> <?= isset($errors['role']) ? $inputInvalid : $inputNormal ?>" required>
                <option value="admin" <?= selected_if($currentRole, 'admin') ?>>Administrator</option>
                <option value="guru" <?= selected_if($currentRole, 'guru') ?>>Guru</option>
                <option value="siswa" <?= selected_if($currentRole, 'siswa') ?>>Siswa</option>
            </select>
            <?= field_error($errors, 'role') ?>
        </div>

        <div>
            <label class="<?= $labelClass ?>" for="password">
                Password <?= $isEdit ? '<span class="font-normal text-gray-500">(kosongkan jika tidak diubah)</span>' : '<span class="text-red-500">*</span>' ?>
            </label>
            <input
                type="password"
                id="password"
                name="password"
                class="<?= $inputClass ?> <?= isset($errors['password']) ? $inputInvalid : $inputNormal ?>"
                autocomplete="new-password"
                minlength="6"
                placeholder="<?= $isEdit ? 'â€¢â€¢â€¢â€¢â€¢â€¢â€¢â€¢' : 'Minimal 6 karakter' ?>"
                <?= $isEdit ? '' : 'required' ?>
            >
            <?= field_error($errors, 'password') ?>
        </div>

        <div data-role-field="guru">
            <label class="<?= $labelClass ?>" for="kode_guru">Data Guru <span class="text-red-500">*</span></label>
            <select id="kode_guru" name="kode_guru" class="<?= $inputClass ?> <?= isset($errors['kode_guru']) ? $inputInvalid : $inputNormal ?>">
                <option value="">-- Pilih guru --</option>
                <?php foreach ($guru as $kode => $nama): ?>
                    <option value="<?= e($kode) ?>" <?= selected_if($currentKodeGuru, $kode) ?>><?= e($kode . ' - ' . $nama) ?></option>
                <?php endforeach; ?>
            </select>
            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-gray-500"><i class="fa-solid fa-circle-info text-[10px]"></i><span>Wajib untuk role guru.</span></p>
            <?= field_error($errors, 'kode_guru') ?>
        </div>

        <div data-role-field="siswa">
            <label class="<?= $labelClass ?>" for="nis">Data Siswa <span class="text-red-500">*</span></label>
            <select id="nis" name="nis" class="<?= $inputClass ?> <?= isset($errors['nis']) ? $inputInvalid : $inputNormal ?>">
                <option value="">-- Pilih siswa --</option>
                <?php foreach ($siswa as $nis => $nama): ?>
                    <option value="<?= e($nis) ?>" <?= selected_if($currentNis, $nis) ?>><?= e($nis . ' - ' . $nama) ?></option>
                <?php endforeach; ?>
            </select>
            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-gray-500"><i class="fa-solid fa-circle-info text-[10px]"></i><span>Wajib untuk role siswa.</span></p>
            <?= field_error($errors, 'nis') ?>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-2 border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
        <a href="<?= e(url('akun')) ?>" class="inline-flex h-10 items-center justify-center rounded-lg px-4 text-sm font-medium text-gray-600 transition-colors  ">Batal</a>
        <button type="submit" class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-floppy-disk text-xs"></i> Simpan
        </button>
    </div>
</form>

<script>
(function () {
    var role = document.getElementById('role');
    var fields = document.querySelectorAll('[data-role-field]');

    if (!role) {
        return;
    }

    function sync() {
        fields.forEach(function (field) {
            field.style.display = field.getAttribute('data-role-field') === role.value ? '' : 'none';
        });

        var email = document.getElementById('email');
        var requiredMark = document.querySelector('[data-email-required]');
        var hint = document.querySelector('[data-email-hint]');
        var isAdmin = role.value === 'admin';

        email.required = isAdmin;
        requiredMark.style.display = isAdmin ? '' : 'none';
        hint.textContent = isAdmin
            ? 'Wajib untuk akun administrator.'
            : 'Opsional untuk guru dan siswa; tidak perlu diisi jika tidak memiliki email.';
    }

    role.addEventListener('change', sync);
    sync();
})();
</script>
