<?php

declare(strict_types=1);

use App\Core\Router;
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->post('/logout', 'AuthController@logout');
$router->get('/profil/password', 'PasswordController@edit');
$router->post('/profil/password', 'PasswordController@update');
$router->get('/dashboard', 'DashboardController@index');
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
$router->get('/siswa/dashboard', 'SiswaPortalController@dashboard');
$router->get('/siswa/jadwal', 'SiswaPortalController@jadwal');
$router->get('/siswa/tugas', 'SiswaPortalController@tugas');
$router->get('/siswa/nilai', 'SiswaPortalController@nilai');
$router->get('/siswa/absensi', 'SiswaPortalController@absensi');
$router->get('/akun', 'AkunController@index');
$router->get('/akun/create', 'AkunController@create');
$router->post('/akun', 'AkunController@store');
$router->get('/akun/{id}/edit', 'AkunController@edit');
$router->post('/akun/{id}', 'AkunController@update');
$router->post('/akun/{id}/delete', 'AkunController@destroy');
$router->get('/pengaturan/nilai', 'PengaturanNilaiController@index');
$router->post('/pengaturan/nilai', 'PengaturanNilaiController@update');
$router->get('/jurusan', 'JurusanController@index');
$router->get('/jurusan/create', 'JurusanController@create');
$router->post('/jurusan', 'JurusanController@store');
$router->get('/jurusan/{kode}/edit', 'JurusanController@edit');
$router->post('/jurusan/{kode}', 'JurusanController@update');
$router->post('/jurusan/{kode}/delete', 'JurusanController@destroy');

$router->get('/guru', 'GuruController@index');
$router->get('/guru/create', 'GuruController@create');
$router->post('/guru', 'GuruController@store');
$router->get('/guru/{kode}/edit', 'GuruController@edit');
$router->post('/guru/{kode}', 'GuruController@update');
$router->post('/guru/{kode}/delete', 'GuruController@destroy');

$router->get('/kelas', 'KelasController@index');
$router->get('/kelas/create', 'KelasController@create');
$router->post('/kelas', 'KelasController@store');
$router->get('/kelas/{kode}/edit', 'KelasController@edit');
$router->post('/kelas/{kode}', 'KelasController@update');
$router->post('/kelas/{kode}/delete', 'KelasController@destroy');

$router->get('/siswa', 'SiswaController@index');
$router->get('/siswa/create', 'SiswaController@create');
$router->post('/siswa', 'SiswaController@store');
$router->get('/siswa/{nis}/edit', 'SiswaController@edit');
$router->post('/siswa/{nis}', 'SiswaController@update');
$router->post('/siswa/{nis}/delete', 'SiswaController@destroy');

$router->get('/mata-pelajaran', 'MataPelajaranController@index');
$router->get('/mata-pelajaran/create', 'MataPelajaranController@create');
$router->post('/mata-pelajaran', 'MataPelajaranController@store');
$router->get('/mata-pelajaran/{kode}/edit', 'MataPelajaranController@edit');
$router->post('/mata-pelajaran/{kode}', 'MataPelajaranController@update');
$router->post('/mata-pelajaran/{kode}/delete', 'MataPelajaranController@destroy');

$router->get('/semester', 'SemesterController@index');
$router->get('/semester/create', 'SemesterController@create');
$router->post('/semester', 'SemesterController@store');
$router->get('/semester/{kode}/edit', 'SemesterController@edit');
$router->post('/semester/{kode}', 'SemesterController@update');
$router->post('/semester/{kode}/delete', 'SemesterController@destroy');

$router->get('/tahun-ajaran', 'TahunAjaranController@index');
$router->get('/tahun-ajaran/create', 'TahunAjaranController@create');
$router->post('/tahun-ajaran', 'TahunAjaranController@store');
$router->get('/tahun-ajaran/{kode}/edit', 'TahunAjaranController@edit');
$router->post('/tahun-ajaran/{kode}', 'TahunAjaranController@update');
$router->post('/tahun-ajaran/{kode}/delete', 'TahunAjaranController@destroy');
$router->get('/jadwal', 'JadwalController@index');
$router->get('/jadwal/create', 'JadwalController@create');
$router->post('/jadwal', 'JadwalController@store');
$router->get('/jadwal/{id}/edit', 'JadwalController@edit');
$router->post('/jadwal/{id}', 'JadwalController@update');
$router->post('/jadwal/{id}/delete', 'JadwalController@destroy');
