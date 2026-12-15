<?php

$roleBadge = static function (string $role): string {
    return match ($role) {
        'guru'  => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'siswa' => 'bg-amber-50 text-amber-700 ring-amber-100',
        default => 'bg-primary-50 text-primary-700 ring-primary-100',
    };
};
?>
<div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
        <span class="text-xs font-semibold uppercase tracking-wider text-gray-400">Sistem</span>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight text-primary-900">Manajemen Akun</h1>
        <p class="mt-1 text-sm text-gray-500">Kelola akun login admin, guru, dan siswa beserta relasinya.</p>
    </div>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
        <form class="relative" method="get" action="<?= e(url('akun')) ?>">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input type="text" name="q" value="<?= e($q) ?>" aria-label="Cari akun" class="h-10 w-full rounded-lg border border-gray-300 bg-white pl-9 pr-3 text-sm text-primary-900 placeholder:text-gray-400 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary sm:w-64" placeholder="Cari nama / identitas / role...">
            <button class="sr-only" type="submit">Cari</button>
        </form>
        <a href="<?= e(url('akun/create')) ?>" class="inline-flex h-10 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Akun
        </a>
    </div>
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-5 py-4">
        <div class="flex items-center gap-2 text-sm font-semibold text-primary-900">
            <i class="fa-solid fa-user-shield text-xs text-gray-400"></i>
            <span>Daftar Akun</span>
        </div>
        <span><?= $paginator->total ?> akun</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-gray-50 text-[11px] uppercase tracking-wider text-gray-500">
                <tr>
                    <th scope="col" class="hidden w-16 px-5 py-3 font-semibold sm:table-cell">No</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Nama</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold md:table-cell">Email / Identitas</th>
                    <th scope="col" class="px-5 py-3 font-semibold">Role</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold lg:table-cell">Terhubung ke</th>
                    <th scope="col" class="hidden px-5 py-3 font-semibold xl:table-cell">Dibuat</th>
                    <th scope="col" class="w-28 px-5 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($items === []): ?>
                    <tr>
                        <td colspan="7" class="px-5 py-12">
                            <div class="flex flex-col items-center gap-2 text-center text-sm text-gray-400">
                                <i class="fa-solid fa-user-shield text-xl"></i>
                                Akun tidak ditemukan.
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $index => $item): ?>
                    <?php $isSelf = (int) $item['id'] === (int) (auth_user()['id'] ?? 0); ?>
                    <tr class="transition-colors ">
                        <td class="hidden px-5 py-3.5 text-gray-500 sm:table-cell"><?= $paginator->from() + $index ?></td>
                        <td class="px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-medium text-primary-900"><?= e($item['name']) ?></span>
                                <?php if ($isSelf): ?>
                                    <span>Anda</span>
                                <?php endif; ?>
                            </div>
                            <p class="mt-0.5 text-xs text-gray-500 md:hidden"><?= e($item['email'] ?: ($item['nip_login'] ?? $item['nis'] ?? '-')) ?></p>
                        </td>
                        <td class="hidden px-5 py-3.5 text-gray-500 md:table-cell"><?= e($item['email'] ?: ($item['nip_login'] ?? $item['nis'] ?? '-')) ?></td>
                        <td class="px-5 py-3.5">
                            <span><?= e(role_label((string) $item['role'])) ?></span>
                        </td>
                        <td class="hidden px-5 py-3.5 text-xs text-gray-500 lg:table-cell">
                            <?php if (($item['role'] ?? '') === 'guru'): ?>
                                <?= e($item['nama_guru'] ?? '-') ?> <span class="text-gray-400">(NIP: <?= e($item['nip_login'] ?? '-') ?>)</span>
                            <?php elseif (($item['role'] ?? '') === 'siswa'): ?>
                                <?= e($item['nama_siswa'] ?? '-') ?> <span class="text-gray-400">(<?= e($item['nis'] ?? '-') ?>)</span>
                            <?php else: ?>
                                <span class="text-gray-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="hidden px-5 py-3.5 text-xs text-gray-500 xl:table-cell"><?= e(format_date($item['created_at'] ?? null)) ?></td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="<?= e(url('akun/' . $item['id'] . '/edit')) ?>" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-emerald-600 bg-emerald-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Edit" aria-label="Edit <?= e($item['name']) ?>">
                                    Edit
                                </a>
                                <?php if (!$isSelf): ?>
                                    <form method="post" action="<?= e(url('akun/' . $item['id'] . '/delete')) ?>" class="inline-flex" data-confirm="Hapus akun <?= e($item['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="inline-flex min-h-8 items-center justify-center whitespace-nowrap rounded-md border border-red-600 bg-red-600 px-2.5 py-1.5 text-xs font-medium text-white" title="Hapus" aria-label="Hapus <?= e($item['name']) ?>">
                                            Hapus
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require ROOT_PATH . '/views/partials/pagination.php'; ?>
