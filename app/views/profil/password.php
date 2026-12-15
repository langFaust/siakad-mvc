<?php
$errors = flash('errors') ?? [];
$inputClass = 'block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
?>
<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Profil</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Ubah Password</h1>
    <p class="mt-1 text-sm text-gray-500">Ganti password akun Anda. Password tidak pernah ditampilkan oleh sistem.</p>
</div>

<?php if ($errors !== []): ?>
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <?= e((string) reset($errors)) ?>
    </div>
<?php endif; ?>

<form method="post" action="<?= e(url('profil/password')) ?>" class="max-w-xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <?= csrf_field() ?>
    <div class="space-y-5 p-5 sm:p-6">
        <div>
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="password_lama">Password Lama</label>
            <input class="<?= $inputClass ?>" type="password" id="password_lama" name="password_lama" autocomplete="current-password" required>
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="password_baru">Password Baru</label>
            <input class="<?= $inputClass ?>" type="password" id="password_baru" name="password_baru" minlength="8" autocomplete="new-password" required>
            <p class="mt-1.5 text-xs text-gray-500">Minimal 8 karakter.</p>
        </div>
        <div>
            <label class="mb-1.5 block text-sm font-medium text-primary-900" for="password_baru_confirmation">Konfirmasi Password Baru</label>
            <input class="<?= $inputClass ?>" type="password" id="password_baru_confirmation" name="password_baru_confirmation" minlength="8" autocomplete="new-password" required>
        </div>
    </div>
    <div class="flex justify-end border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:px-6">
        <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white " type="submit">
            <i class="fa-solid fa-key text-xs"></i> Simpan Password
        </button>
    </div>
</form>
