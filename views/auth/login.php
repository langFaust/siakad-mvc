<?php

$errors = flash('errors') ?? [];
$old = flash('old') ?? [];
$old = is_array($old) ? $old : [];
$action = $action ?? 'login';

$inputBase = 'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-primary-900 shadow-sm placeholder:text-gray-400 focus:outline-none focus:ring-1';
?>
<div class="mb-8 text-center">
    <h1 class="font-semibold leading-tight tracking-tight text-primary-900" style="font-size: clamp(1rem, 2.5vw, 1.375rem);">SELAMAT DATANG KEMBALI</h1>
</div>

<form method="post" action="<?= e(url($action)) ?>" class="space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-primary-900" for="identifier">Email / NIP / NIS</label>
        <div class="relative">
            <i class="fa-solid fa-user pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input
                type="text"
                class="<?= $inputBase ?> <?= isset($errors['identifier']) ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-primary focus:ring-primary' ?> pl-9"
                id="identifier"
                name="identifier"
                value="<?= e($old['identifier'] ?? '') ?>"
                placeholder="Email admin, NIP guru, atau NIS siswa"
                autocomplete="username"
                required
                autofocus
            >
        </div>
        <?= field_error($errors, 'identifier') ?>
    </div>

    <div>
        <label class="mb-1.5 block text-sm font-medium text-primary-900" for="password">Password</label>
        <div class="relative">
            <i class="fa-solid fa-lock pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
            <input
                type="password"
                class="<?= $inputBase ?> <?= isset($errors['password']) ? 'border-red-300 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-primary focus:ring-primary' ?> pl-9 pr-10"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
            >
            <button class="absolute right-1.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-md text-gray-400 transition-colors  " type="button" data-toggle-password aria-label="Tampilkan password">
                <i class="fa-solid fa-eye text-xs"></i>
            </button>
        </div>
        <?= field_error($errors, 'password') ?>
    </div>

    <button class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-primary px-4 text-sm font-medium text-white transition-colors  focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2" type="submit">
        <i class="fa-solid fa-right-to-bracket text-xs"></i>
        <span>Masuk</span>
    </button>
</form>

<script>
(function () {
    var toggle = document.querySelector('[data-toggle-password]');
    var password = document.getElementById('password');

    if (toggle && password) {
        toggle.addEventListener('click', function () {
            var showing = password.getAttribute('type') === 'text';
            password.setAttribute('type', showing ? 'password' : 'text');
            toggle.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
            toggle.innerHTML = '<i class="fa-solid ' + (showing ? 'fa-eye' : 'fa-eye-slash') + ' text-xs"></i>';
        });
    }
})();
</script>
