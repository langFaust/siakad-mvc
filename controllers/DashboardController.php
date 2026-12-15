<?php

declare(strict_types=1);

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $this->view('dashboard.index', [
            'title'         => 'Dashboard',
            'totalSiswa'    => Siswa::count(),
            'totalGuru'     => Guru::count(),
            'totalKelas'    => Kelas::count(),
            'totalMapel'    => MataPelajaran::count(),
            'totalJurusan'  => Jurusan::count(),
            'totalJadwal'   => Jadwal::count(),
            'recentSiswa'   => Siswa::latest(6),
            'recentJadwal'  => Jadwal::latest(6),
        ]);
    }
}
