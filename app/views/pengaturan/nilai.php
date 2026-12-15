<?php
$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$old = is_array($old) ? $old : [];
$getValue = static fn (string $key, float $default): string => e((string) ($old[$key] ?? $bobot[$key] ?? $default));
?>
<div class="mb-6">
    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Sistem</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Bobot Penilaian</h1>
    <p class="mt-1 text-sm text-gray-500">Atur bobot perhitungan nilai akhir untuk seluruh kelas.</p>
</div>
<?php if ($errors !== []): ?>
    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><?= e((string) reset($errors)) ?></div>
<?php endif; ?>
<form method="post" action="<?= e(url('pengaturan/nilai')) ?>" class="max-w-2xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <?= csrf_field() ?>
    <div class="grid gap-5 p-5 sm:grid-cols-3 sm:p-6">
        <?php foreach (['tugas' => 'Nilai Tugas', 'uts' => 'Nilai UTS', 'uas' => 'Nilai UAS'] as $key => $label): ?>
            <div>
                <label class="mb-1.5 block text-sm font-medium text-primary-900" for="bobot_<?= $key ?>"><?= e($label) ?></label>
                <div class="relative">
                    <input class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 pr-9 text-sm text-primary-900 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary" type="number" id="bobot_<?= $key ?>" name="bobot_<?= $key ?>" value="<?= $getValue($key, $key === 'uas' ? 40 : 30) ?>" min="0" max="100" step="0.01" required>
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-gray-400">%</span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="flex justify-end border-t border-gray-200 bg-gray-50/60 px-5 py-4 sm:px-6">
        <button class="inline-flex h-10 items-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white " type="submit"><i class="fa-solid fa-floppy-disk text-xs"></i> Simpan Bobot</button>
    </div>
</form>
