<?php

declare(strict_types=1);

class SiswaPortalController extends Controller
{
    private array $siswa;

    public function __construct()
    {
        $this->requireRole(['siswa']);

        $nis = (string) (auth_user()['nis'] ?? '');
        $siswa = $nis === '' ? null : Siswa::detail($nis);

        if ($siswa === null) {
            $this->forbidden('Akun siswa ini belum terhubung ke data siswa. Hubungi administrator.');
        }

        $this->siswa = $siswa;
    }

    public function dashboard(): void
    {
        $jadwal = Jadwal::forKelas((string) $this->siswa['kode_kelas']);
        $tugas = Tugas::forKelas((string) $this->siswa['kode_kelas']);
        $nilai = Nilai::forStudent((string) $this->siswa['nis']);
        $rekap = Absensi::rekapForStudent((string) $this->siswa['nis']);

        $akhir = [];

        foreach ($nilai as $row) {
            $n = nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas']);

            if ($n !== null) {
                $akhir[] = $n;
            }
        }

        $this->view('siswa.dashboard', [
            'title'       => 'Dashboard Siswa',
            'siswa'       => $this->siswa,
            'jadwal'      => $jadwal,
            'tugas'       => array_slice($tugas, 0, 5),
            'rekap'       => $rekap,
            'totalTugas'  => count($tugas),
            'totalNilai'  => count($nilai),
            'rataRata'    => $akhir === [] ? null : round(array_sum($akhir) / count($akhir), 2),
        ]);
    }

    public function jadwal(): void
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $selectedHari = (string) ($_GET['hari'] ?? '');

        if (!in_array($selectedHari, $days, true)) {
            $selectedHari = 'Senin';
        }

        $allItems = Jadwal::forKelas((string) $this->siswa['kode_kelas']);
        $groupedItems = array_fill_keys($days, []);

        foreach ($allItems as $item) {
            $hari = (string) ($item['hari'] ?? '');

            if (isset($groupedItems[$hari])) {
                $groupedItems[$hari][] = $item;
            }
        }

        $this->view('siswa.jadwal', [
            'title'        => 'Jadwal Pelajaran',
            'groupedItems' => $groupedItems,
            'days'         => $days,
            'selectedHari' => $selectedHari,
            'siswa'        => $this->siswa,
        ]);
    }

    public function tugas(): void
    {
        $this->view('siswa.tugas', [
            'title' => 'Tugas',
            'items' => Tugas::forKelas((string) $this->siswa['kode_kelas']),
            'siswa' => $this->siswa,
        ]);
    }

    public function nilai(): void
    {
        $items = Nilai::forStudent((string) $this->siswa['nis']);
        $akhir = [];

        foreach ($items as $row) {
            $n = nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas']);

            if ($n !== null) {
                $akhir[] = $n;
            }
        }

        $this->view('siswa.nilai', [
            'title'    => 'Nilai Saya',
            'items'    => $items,
            'siswa'    => $this->siswa,
            'rataRata' => $akhir === [] ? null : round(array_sum($akhir) / count($akhir), 2),
        ]);
    }

    public function absensi(): void
    {
        $this->view('siswa.absensi', [
            'title' => 'Absensi Saya',
            'items' => Absensi::forStudent((string) $this->siswa['nis']),
            'rekap' => Absensi::rekapForStudent((string) $this->siswa['nis']),
            'siswa' => $this->siswa,
        ]);
    }
}
