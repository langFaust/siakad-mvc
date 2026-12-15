<?php

declare(strict_types=1);


function config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = [
            'app'      => require ROOT_PATH . '/config/app.php',
            'database' => require ROOT_PATH . '/config/database.php',
        ];
    }

    if ($key === null) {
        return $config;
    }

    $value = $config;

    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }

        $value = $value[$segment];
    }

    return $value;
}


function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


function url(string $path = ''): string
{
    $path = '/' . ltrim($path, '/');

    return BASE_URL . ($path === '/' ? '' : $path);
}


function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}


function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $uri = is_string($uri) ? $uri : '/';

    if (BASE_URL !== '' && str_starts_with($uri, BASE_URL)) {
        $uri = substr($uri, strlen(BASE_URL));
    }

    return trim($uri, '/');
}


function nav_active(string $path): string
{
    $current = current_path();

    if ($path === '') {
        return $current === '' || $current === 'dashboard' ? 'active' : '';
    }

    return $current === $path || str_starts_with($current, $path . '/') ? 'active' : '';
}


function nav_class(string $path, bool $exact = false): string
{
    $isActive = $exact
        ? current_path() === trim($path, '/')
        : nav_active($path) === 'active';

    $base = 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors';

    return $base . ' ' . ($isActive
        ? 'bg-accent text-primary ring-1 ring-inset ring-accent-600'
        : 'text-[#DDDCC5]');
}


function flash(string $key, mixed $value = null): mixed
{
    if (func_num_args() === 2) {
        $_SESSION['_flash'][$key] = $value;

        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return $value;
}


function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}


function verify_csrf(): void
{
    $token = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('<h1>419</h1><p>Session kedaluwarsa. Silakan muat ulang halaman.</p>');
    }
}


function auth_user(): ?array
{
    return $_SESSION['auth'] ?? null;
}

function auth_check(): bool
{
    return isset($_SESSION['auth']['id']);
}


function auth_role(): ?string
{
    $role = $_SESSION['auth']['role'] ?? null;

    return is_string($role) && $role !== '' ? $role : null;
}


function role_login_path(string $role): string
{
    return 'login';
}


function role_home(string $role): string
{
    return match ($role) {
        'guru'  => 'guru/dashboard',
        'siswa' => 'siswa/dashboard',
        default => 'dashboard',
    };
}

function role_label(?string $role): string
{
    return match ($role) {
        'guru'  => 'Guru',
        'siswa' => 'Siswa',
        'admin' => 'Administrator',
        default => 'Pengguna',
    };
}


function nilai_akhir(mixed $tugas, mixed $uts, mixed $uas, array $bobot = []): ?float
{
    if ($tugas === null || $tugas === '' || $uts === null || $uts === '' || $uas === null || $uas === '') {
        return null;
    }

    $tugasWeight = (float) ($bobot['tugas'] ?? 30) / 100;
    $utsWeight = (float) ($bobot['uts'] ?? 30) / 100;
    $uasWeight = (float) ($bobot['uas'] ?? 40) / 100;

    return round(
        ((float) $tugas * $tugasWeight)
        + ((float) $uts * $utsWeight)
        + ((float) $uas * $uasWeight),
        2
    );
}

function predikat(mixed $nilai): string
{
    if ($nilai === null || $nilai === '') {
        return '-';
    }

    $nilai = (float) $nilai;

    return $nilai >= 95 ? 'A+'
        : ($nilai >= 85 ? 'A'
        : ($nilai >= 80 ? 'B+'
        : ($nilai >= 75 ? 'B'
        : ($nilai >= 70 ? 'C+'
        : ($nilai >= 65 ? 'C' : 'D')))));
}

function format_nilai(mixed $nilai): string
{
    if ($nilai === null || $nilai === '') {
        return '-';
    }

    return rtrim(rtrim(number_format((float) $nilai, 2, '.', ''), '0'), '.');
}


function status_class(string $status): string
{
    return match ($status) {
        'Hadir' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
        'Izin'  => 'bg-amber-50 text-amber-700 ring-amber-100',
        'Sakit' => 'bg-primary-50 text-primary-700 ring-primary-100',
        default => 'bg-red-50 text-red-700 ring-red-100',
    };
}


function old_value(array $old, array $item, string $field, mixed $default = ''): mixed
{
    return $old[$field] ?? $item[$field] ?? $default;
}

function selected_if(mixed $value, mixed $expected): string
{
    return (string) $value === (string) $expected ? 'selected' : '';
}


function field_error(array $errors, string $field): string
{
    if (!isset($errors[$field])) {
        return '';
    }

    return '<p class="mt-1.5 text-xs font-medium text-red-600">' . e($errors[$field]) . '</p>';
}


function paginate_url(int $page): string
{
    $params = $_GET;
    $params['page'] = $page;

    if ($page <= 1) {
        unset($params['page']);
    }

    $query = http_build_query($params);
    $path = current_path();

    return url($path) . ($query !== '' ? '?' . $query : '');
}


function page_number(): int
{
    return max(1, (int) ($_GET['page'] ?? 1));
}


function format_date(?string $date): string
{
    if ($date === null || $date === '') {
        return '-';
    }

    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return $date;
    }

    return date('d', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}
