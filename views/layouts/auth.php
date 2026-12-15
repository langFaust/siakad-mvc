<?php

$appName = (string) config('app.name', 'SIAKAD');
$subtitle = (string) config('app.subtitle', 'Sistem Informasi Akademik');
?>
<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1D2326">
    <title><?= e($title ?? 'Masuk') ?> &middot; <?= e($appName) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= e(asset('css/tailwind.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/icons.css')) ?>" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#DDDCC5] font-sans text-sm text-gray-600 antialiased">
    <main class="flex min-h-screen items-center justify-center px-5 py-10 sm:px-8">
        <div class="w-full max-w-md">
            <a class="mb-8 flex items-center gap-3 lg:hidden" href="<?= e(url('login')) ?>">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-primary text-white">
                    <i class="fa-solid fa-graduation-cap text-base"></i>
                </span>
                <span>
                    <strong class="block text-sm font-semibold tracking-tight text-primary-900"><?= e($appName) ?></strong>
                    <small class="block text-xs text-gray-500"><?= e($subtitle) ?></small>
                </span>
            </a>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-card sm:p-8">
                <?= $content ?>
            </div>

        </div>
    </main>
</body>
</html>
