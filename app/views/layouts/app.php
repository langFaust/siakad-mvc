<?php

$user = auth_user();
$role = auth_role() ?? 'admin';
$home = role_home($role);
$appName = (string) config('app.name', 'SIAKAD');
$roleIcons = [
    'admin' => 'fa-user-shield',
    'guru'  => 'fa-chalkboard-user',
    'siswa' => 'fa-user-graduate',
];
$roleIcon = $roleIcons[$role] ?? 'fa-user';
$initial = strtoupper(substr((string) ($user['name'] ?? 'A'), 0, 1));
$loginIdentifier = (string) ($user['login_identifier'] ?? $user['email'] ?? '');
if ($loginIdentifier === '') {
    $loginIdentifier = (string) ($user['nis'] ?? $user['kode_guru'] ?? '');
}
$navIconClass = 'w-4 text-center text-[13px]';
?>
<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1D2326">
    <title><?= e($title ?? 'Dashboard') ?> &middot; <?= e($appName) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= e(asset('css/tailwind.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/icons.css')) ?>" rel="stylesheet">
</head>
<body class="min-h-full bg-[#DDDCC5] font-sans text-sm text-gray-600 antialiased">

<a class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white" href="#main-content">Lewati ke konten utama</a>

<div class="min-h-screen lg:pl-64">
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-[#1D2326] transition-transform duration-200 ease-out lg:translate-x-0" aria-label="Navigasi aplikasi">
        <div class="flex h-[72px] shrink-0 items-center justify-between px-5">
            <a class="flex min-w-0 items-center" href="<?= e(url($home)) ?>">
                <span class="min-w-0">
                    <strong class="block truncate text-sm font-semibold tracking-tight text-white"><?= e($appName) ?></strong>
                    <small class="block truncate text-[11px] text-[#DDDCC5]"><?= e(config('app.subtitle', 'Sistem Informasi Akademik')) ?></small>
                </span>
            </a>
            <button class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-[#DDDCC5] transition-colors lg:hidden" type="button" data-sidebar-toggle aria-label="Tutup navigasi">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi utama">
            <p class="px-3 pb-1 pt-1 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Menu Utama</p>
            <a class="<?= nav_class($home) ?>" href="<?= e(url($home)) ?>">
                <i class="fa-solid fa-border-all <?= $navIconClass ?>"></i> Dashboard
            </a>

            <?php if ($role === 'admin'): ?>
                <p class="px-3 pb-1 pt-6 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Master Data</p>
                <a class="<?= nav_class('jurusan') ?>" href="<?= e(url('jurusan')) ?>">
                    <i class="fa-solid fa-sitemap <?= $navIconClass ?>"></i> Jurusan
                </a>
                <a class="<?= nav_class('guru') ?>" href="<?= e(url('guru')) ?>">
                    <i class="fa-solid fa-chalkboard-user <?= $navIconClass ?>"></i> Guru
                </a>
                <a class="<?= nav_class('kelas') ?>" href="<?= e(url('kelas')) ?>">
                    <i class="fa-solid fa-door-open <?= $navIconClass ?>"></i> Kelas
                </a>
                <a class="<?= nav_class('siswa') ?>" href="<?= e(url('siswa')) ?>">
                    <i class="fa-solid fa-users <?= $navIconClass ?>"></i> Siswa
                </a>
                <a class="<?= nav_class('mata-pelajaran') ?>" href="<?= e(url('mata-pelajaran')) ?>">
                    <i class="fa-solid fa-book-open <?= $navIconClass ?>"></i> Mata Pelajaran
                </a>
                <a class="<?= nav_class('semester') ?>" href="<?= e(url('semester')) ?>">
                    <i class="fa-solid fa-calendar-check <?= $navIconClass ?>"></i> Semester
                </a>
                <a class="<?= nav_class('tahun-ajaran') ?>" href="<?= e(url('tahun-ajaran')) ?>">
                    <i class="fa-solid fa-calendar-days <?= $navIconClass ?>"></i> Tahun Ajaran
                </a>

                <p class="px-3 pb-1 pt-6 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Akademik</p>
                <a class="<?= nav_class('jadwal') ?>" href="<?= e(url('jadwal')) ?>">
                    <i class="fa-solid fa-clock <?= $navIconClass ?>"></i> Jadwal Pelajaran
                </a>

                <p class="px-3 pb-1 pt-6 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Sistem</p>
                <a class="<?= nav_class('akun') ?>" href="<?= e(url('akun')) ?>">
                    <i class="fa-solid fa-user-shield <?= $navIconClass ?>"></i> Manajemen Akun
                </a>
                <a class="<?= nav_class('pengaturan/nilai') ?>" href="<?= e(url('pengaturan/nilai')) ?>">
                    <i class="fa-solid fa-sliders <?= $navIconClass ?>"></i> Bobot Penilaian
                </a>
            <?php elseif ($role === 'guru'): ?>
                <p class="px-3 pb-1 pt-6 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Akademik</p>
                <a class="<?= nav_class('guru/jadwal') ?>" href="<?= e(url('guru/jadwal')) ?>">
                    <i class="fa-solid fa-clock <?= $navIconClass ?>"></i> Jadwal Mengajar
                </a>
                <a class="<?= nav_class('guru/absensi') ?>" href="<?= e(url('guru/absensi')) ?>">
                    <i class="fa-solid fa-clipboard-user <?= $navIconClass ?>"></i> Absensi
                </a>
                <a class="<?= nav_class('guru/tugas') ?>" href="<?= e(url('guru/tugas')) ?>">
                    <i class="fa-solid fa-file-pen <?= $navIconClass ?>"></i> Tugas
                </a>

                <p class="px-3 pb-1 pt-6 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Penilaian</p>
                <a class="<?= nav_class('guru/nilai', true) ?>" href="<?= e(url('guru/nilai')) ?>">
                    <i class="fa-solid fa-pen-to-square <?= $navIconClass ?>"></i> Input Nilai
                </a>
                <a class="<?= nav_class('guru/nilai/rekap') ?>" href="<?= e(url('guru/nilai/rekap')) ?>">
                    <i class="fa-solid fa-table-list <?= $navIconClass ?>"></i> Rekap Nilai
                </a>
            <?php else: ?>
                <p class="px-3 pb-1 pt-6 text-[10px] font-semibold uppercase tracking-[0.14em] text-[#DDDCC5]">Akademik</p>
                <a class="<?= nav_class('siswa/jadwal') ?>" href="<?= e(url('siswa/jadwal')) ?>">
                    <i class="fa-solid fa-clock <?= $navIconClass ?>"></i> Jadwal Pelajaran
                </a>
                <a class="<?= nav_class('siswa/tugas') ?>" href="<?= e(url('siswa/tugas')) ?>">
                    <i class="fa-solid fa-file-lines <?= $navIconClass ?>"></i> Tugas
                </a>
                <a class="<?= nav_class('siswa/nilai') ?>" href="<?= e(url('siswa/nilai')) ?>">
                    <i class="fa-solid fa-star <?= $navIconClass ?>"></i> Nilai
                </a>
                <a class="<?= nav_class('siswa/absensi') ?>" href="<?= e(url('siswa/absensi')) ?>">
                    <i class="fa-solid fa-clipboard-check <?= $navIconClass ?>"></i> Absensi
                </a>
            <?php endif; ?>
        </nav>

    </aside>

    <div id="sidebar-scrim" class="fixed inset-0 z-30 hidden bg-primary-950/40 lg:hidden" data-sidebar-toggle></div>

    <div class="flex min-h-screen flex-col">
        <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-4 bg-[#1D2326] px-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-[#474F43] text-[#DDDCC5] transition-colors lg:hidden" type="button" data-sidebar-toggle aria-label="Buka navigasi" aria-controls="sidebar" aria-expanded="false">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <nav class="flex min-w-0 items-center gap-2 text-xs" aria-label="Breadcrumb">
                    <span class="hidden text-[#DDDCC5] sm:inline"><?= e(role_label($role)) ?></span>
                    <i class="fa-solid fa-angle-right hidden text-[9px] text-[#A6A596] sm:inline"></i>
                    <strong class="truncate font-semibold text-white"><?= e($title ?? 'Dashboard') ?></strong>
                </nav>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <span class="hidden items-center gap-2 text-xs font-medium text-[#DDDCC5] md:inline-flex">
                    <i class="fa-regular fa-calendar text-[11px] text-accent"></i>
                    <?= e(format_date(date('Y-m-d'))) ?>
                </span>

                <div class="relative" data-dropdown>
                    <button class="flex items-center gap-2 rounded-lg p-1.5 text-left transition-colors " type="button" data-dropdown-toggle aria-expanded="false" aria-haspopup="true" aria-label="Menu akun">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent text-xs font-semibold text-primary"><?= e($initial) ?></span>
                        <span class="hidden min-w-0 sm:block">
                            <strong class="block max-w-[160px] truncate text-xs font-semibold text-white"><?= e($user['name'] ?? 'Pengguna') ?></strong>
                            <small class="block max-w-[160px] truncate text-[11px] text-[#DDDCC5]"><?= e($loginIdentifier) ?></small>
                        </span>
                        <i class="fa-solid fa-chevron-down hidden text-[9px] text-[#DDDCC5] sm:inline"></i>
                    </button>
                    <div class="absolute right-0 z-30 mt-2 hidden w-64 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-card" data-dropdown-menu>
                        <div class="border-b border-gray-100 px-4 py-3">
                            <span>
                                <i class="fa-solid <?= e($roleIcon) ?> text-[9px]"></i><?= e(role_label($role)) ?>
                            </span>
                            <strong class="mt-2 block truncate text-sm font-semibold text-primary-900"><?= e($user['name'] ?? 'Pengguna') ?></strong>
                            <small class="block truncate text-xs text-gray-500"><?= e($loginIdentifier) ?></small>
                        </div>
                        <div class="p-1.5">
                            <a class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors  " href="<?= e(url($home)) ?>">
                                <i class="fa-solid fa-border-all w-4 text-center text-xs"></i> Dashboard
                            </a>
                            <a class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 transition-colors  " href="<?= e(url('profil/password')) ?>">
                                <i class="fa-solid fa-key w-4 text-center text-xs"></i> Ubah Password
                            </a>
                            <form method="post" action="<?= e(url('logout')) ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors ">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center text-xs"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-5 sm:px-6 lg:px-8 lg:py-7" id="main-content">
            <div class="mx-auto w-full max-w-screen-2xl">
                <?php if ($message = flash('success')): ?>
                    <div class="mb-5 flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="alert" data-alert>
                        <i class="fa-solid fa-circle-check mt-0.5 text-emerald-600"></i>
                        <span class="flex-1"><?= e($message) ?></span>
                        <button type="button" class="text-emerald-600 transition-colors " data-alert-close aria-label="Tutup">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if ($message = flash('error')): ?>
                    <div class="mb-5 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert" data-alert>
                        <i class="fa-solid fa-circle-exclamation mt-0.5 text-red-600"></i>
                        <span class="flex-1"><?= e($message) ?></span>
                        <button type="button" class="text-red-600 transition-colors " data-alert-close aria-label="Tutup">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </main>

    </div>
</div>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
