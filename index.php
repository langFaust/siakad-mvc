<?php

declare(strict_types=1);

// File utama aplikasi (front controller)
define('ROOT_PATH', __DIR__);

// Muat fungsi bantu dan kelas inti
require_once ROOT_PATH . '/core/helpers.php';
require_once ROOT_PATH . '/core/Database.php';
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Paginator.php';
require_once ROOT_PATH . '/core/Controller.php';
require_once ROOT_PATH . '/core/Router.php';

date_default_timezone_set((string) config('app.timezone', 'Asia/Jakarta'));

// Alamat dasar aplikasi, contoh: /siakad-mvc
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$baseUrl = rtrim(str_replace('/index.php', '', $scriptName), '/');
define('BASE_URL', $baseUrl === '' ? '' : $baseUrl);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Muat seluruh model dan controller
foreach (glob(ROOT_PATH . '/models/*.php') ?: [] as $modelFile) {
    require_once $modelFile;
}

foreach (glob(ROOT_PATH . '/controllers/*.php') ?: [] as $controllerFile) {
    require_once $controllerFile;
}

$router = new Router();

// Halaman utama dan autentikasi
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');
$router->get('/profil/password', 'PasswordController@edit');
$router->post('/profil/password', 'PasswordController@update');

// Dashboard
$router->get('/dashboard', 'DashboardController@index');

// Portal guru
$router->get('/guru/dashboard', 'GuruPortalController@dashboard');
$router->get('/guru/jadwal', 'GuruPortalController@jadwal');
$router->get('/guru/nilai', 'GuruPortalController@nilai');
$router->post('/guru/nilai/simpan', 'GuruPortalController@nilaiStore');
$router->get('/guru/nilai/rekap', 'GuruPortalController@rekap');
$router->get('/guru/absensi', 'GuruPortalController@absensi');
$router->post('/guru/absensi/simpan', 'GuruPortalController@absensiStore');
$router->get('/guru/tugas', 'GuruPortalController@tugas');
$router->get('/guru/tugas/create', 'GuruPortalController@tugasCreate');
$router->post('/guru/tugas/simpan', 'GuruPortalController@tugasStore');
$router->post('/guru/tugas/{id}/hapus', 'GuruPortalController@tugasDestroy');

// Portal siswa
$router->get('/siswa/dashboard', 'SiswaPortalController@dashboard');
$router->get('/siswa/jadwal', 'SiswaPortalController@jadwal');
$router->get('/siswa/tugas', 'SiswaPortalController@tugas');
$router->get('/siswa/nilai', 'SiswaPortalController@nilai');
$router->get('/siswa/absensi', 'SiswaPortalController@absensi');

// Manajemen akun
$router->get('/akun', 'AkunController@index');
$router->get('/akun/create', 'AkunController@create');
$router->post('/akun', 'AkunController@store');
$router->get('/akun/{id}/edit', 'AkunController@edit');
$router->post('/akun/{id}', 'AkunController@update');
$router->post('/akun/{id}/delete', 'AkunController@destroy');

// Pengaturan bobot nilai
$router->get('/pengaturan/nilai', 'PengaturanNilaiController@index');
$router->post('/pengaturan/nilai', 'PengaturanNilaiController@update');

// Master jurusan
$router->get('/jurusan', 'JurusanController@index');
$router->get('/jurusan/create', 'JurusanController@create');
$router->post('/jurusan', 'JurusanController@store');
$router->get('/jurusan/{kode}/edit', 'JurusanController@edit');
$router->post('/jurusan/{kode}', 'JurusanController@update');
$router->post('/jurusan/{kode}/delete', 'JurusanController@destroy');

// Master guru
$router->get('/guru', 'GuruController@index');
$router->get('/guru/create', 'GuruController@create');
$router->post('/guru', 'GuruController@store');
$router->get('/guru/{kode}/edit', 'GuruController@edit');
$router->post('/guru/{kode}', 'GuruController@update');
$router->post('/guru/{kode}/delete', 'GuruController@destroy');

// Master kelas
$router->get('/kelas', 'KelasController@index');
$router->get('/kelas/create', 'KelasController@create');
$router->post('/kelas', 'KelasController@store');
$router->get('/kelas/{kode}/edit', 'KelasController@edit');
$router->post('/kelas/{kode}', 'KelasController@update');
$router->post('/kelas/{kode}/delete', 'KelasController@destroy');

// Master siswa
$router->get('/siswa', 'SiswaController@index');
$router->get('/siswa/create', 'SiswaController@create');
$router->post('/siswa', 'SiswaController@store');
$router->get('/siswa/{nis}/edit', 'SiswaController@edit');
$router->post('/siswa/{nis}', 'SiswaController@update');
$router->post('/siswa/{nis}/delete', 'SiswaController@destroy');

// Master mata pelajaran
$router->get('/mata-pelajaran', 'MataPelajaranController@index');
$router->get('/mata-pelajaran/create', 'MataPelajaranController@create');
$router->post('/mata-pelajaran', 'MataPelajaranController@store');
$router->get('/mata-pelajaran/{kode}/edit', 'MataPelajaranController@edit');
$router->post('/mata-pelajaran/{kode}', 'MataPelajaranController@update');
$router->post('/mata-pelajaran/{kode}/delete', 'MataPelajaranController@destroy');

// Master semester
$router->get('/semester', 'SemesterController@index');
$router->get('/semester/create', 'SemesterController@create');
$router->post('/semester', 'SemesterController@store');
$router->get('/semester/{kode}/edit', 'SemesterController@edit');
$router->post('/semester/{kode}', 'SemesterController@update');
$router->post('/semester/{kode}/delete', 'SemesterController@destroy');

// Master tahun ajaran
$router->get('/tahun-ajaran', 'TahunAjaranController@index');
$router->get('/tahun-ajaran/create', 'TahunAjaranController@create');
$router->post('/tahun-ajaran', 'TahunAjaranController@store');
$router->get('/tahun-ajaran/{kode}/edit', 'TahunAjaranController@edit');
$router->post('/tahun-ajaran/{kode}', 'TahunAjaranController@update');
$router->post('/tahun-ajaran/{kode}/delete', 'TahunAjaranController@destroy');

// Jadwal pelajaran
$router->get('/jadwal', 'JadwalController@index');
$router->get('/jadwal/create', 'JadwalController@create');
$router->post('/jadwal', 'JadwalController@store');
$router->get('/jadwal/{id}/edit', 'JadwalController@edit');
$router->post('/jadwal/{id}', 'JadwalController@update');
$router->post('/jadwal/{id}/delete', 'JadwalController@destroy');

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
