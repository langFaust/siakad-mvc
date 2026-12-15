<?php
$homePath = auth_check() ? role_home(auth_role() ?? 'admin') : role_login_path('admin');
$homeLabel = auth_check() ? 'Kembali ke Dashboard' : 'Kembali ke Login';
$appName = (string) config('app.name', 'SIAKAD');
?>
<!doctype html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1D2326">
    <title><?= e($title ?? 'Terjadi Kesalahan') ?> &middot; <?= e($appName) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= e(asset('css/tailwind.css')) ?>" rel="stylesheet">
    <link href="<?= e(asset('css/icons.css')) ?>" rel="stylesheet">
</head>
<body class="flex min-h-screen items-center justify-center bg-[#DDDCC5] px-5 py-10 font-sans text-sm text-gray-600 antialiased">
    <main class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 text-center shadow-card">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-primary text-white">
            <i class="fa-solid fa-triangle-exclamation text-lg"></i>
        </div>
        <p class="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-gray-400">Error <?= e((string) http_response_code()) ?></p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight text-primary-900"><?= e($title ?? 'Terjadi Kesalahan') ?></h1>
        <p class="mt-2 text-sm leading-relaxed text-gray-500"><?= e($detail ?? 'Permintaan Anda tidak dapat diproses.') ?></p>
        <a href="<?= e(url($homePath)) ?>" class="mt-6 inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
            <i class="fa-solid fa-arrow-left text-xs"></i><?= e($homeLabel) ?>
        </a>
    </main>
</body>
</html>
