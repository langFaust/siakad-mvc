<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Nilai;
use App\Models\PengaturanNilai;
use App\Models\Semester;
use App\Models\Siswa;
use App\Models\Tugas;

class GuruPortalController extends Controller
{
    private string $kodeGuru;

    public function __construct()
    {
        $this->requireRole(['guru']);

        $this->kodeGuru = (string) (auth_user()['kode_guru'] ?? '');

        if ($this->kodeGuru === '') {
            $this->forbidden('Akun guru ini belum terhubung ke data guru. Hubungi administrator.');
        }
    }

    public function dashboard(): void
    {
        $jadwal = Jadwal::forGuru($this->kodeGuru);
        $tugas = Tugas::forGuru($this->kodeGuru);

        $this->view('guru.dashboard', [
            'title'        => 'Dashboard Guru',
            'jadwal'       => $jadwal,
            'recentTugas'  => array_slice($tugas, 0, 5),
            'totalJadwal'  => count($jadwal),
            'totalKelas'   => Siswa::countKelasForGuru($this->kodeGuru),
            'totalSiswa'   => Siswa::countForGuru($this->kodeGuru),
            'totalTugas'   => Tugas::countForGuru($this->kodeGuru),
        ]);
    }

    public function jadwal(): void
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $selectedHari = (string) ($_GET['hari'] ?? '');

        if (!in_array($selectedHari, $days, true)) {
            $selectedHari = 'Senin';
        }

        $allItems = Jadwal::forGuru($this->kodeGuru);
        $groupedItems = array_fill_keys($days, []);

        foreach ($allItems as $item) {
            $hari = (string) ($item['hari'] ?? '');

            if (isset($groupedItems[$hari])) {
                $groupedItems[$hari][] = $item;
            }
        }

        $this->view('guru.jadwal', [
            'title'        => 'Jadwal Mengajar',
            'groupedItems' => $groupedItems,
            'days'         => $days,
            'selectedHari' => $selectedHari,
        ]);
    }

    public function nilai(): void
    {
        $tab = trim((string) ($_GET['tab'] ?? 'harian'));
        if (!in_array($tab, ['harian', 'rapor'], true)) {
            $tab = 'harian';
        }
        $selectedId = (int) ($_GET['jadwal'] ?? 0);
        $semesterOptions = Semester::options();
        $selectedSemester = trim((string) ($_GET['semester'] ?? (array_key_first($semesterOptions) ?? '')));
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = trim((string) ($_GET['sort'] ?? 'nama'));
        $direction = trim((string) ($_GET['direction'] ?? 'asc'));
        $selectedJadwal = null;
        $siswa = [];
        $nilaiMap = [];
        $tugas = [];
        $taskScores = [];

        if ($selectedId > 0) {
            $selectedJadwal = $this->jadwalMilik($selectedId);
            $siswa = Nilai::rekapForJadwal($selectedJadwal, $search, $sort, $direction, $selectedSemester);
            foreach ($siswa as $row) {
                $nilaiMap[(string) $row['nis']] = $row;
            }
            $tugas = Tugas::forJadwal($selectedJadwal, $selectedSemester);
            $taskScores = Tugas::scoresForJadwal(
                $selectedJadwal,
                array_map(static fn (array $row): string => (string) $row['nis'], $siswa),
                $selectedSemester
            );
        }

        $this->view('guru.nilai', [
            'title'          => 'Input Nilai',
            'tab'            => $tab,
            'jadwalOptions'  => Jadwal::optionsForPenilaian($this->kodeGuru),
            'selectedId'     => $selectedId,
            'semesterOptions'=> $semesterOptions,
            'selectedSemester' => $selectedSemester,
            'selectedJadwal' => $selectedJadwal,
            'siswa'          => $siswa,
            'nilaiMap'       => $nilaiMap,
            'tugas'          => $tugas,
            'taskScores'     => $taskScores,
            'search'         => $search,
            'sort'           => $sort,
            'direction'      => $direction,
            'bobot'          => PengaturanNilai::current(),
        ]);
    }

    public function nilaiStore(): void
    {
        $tab = ($_POST['tab'] ?? '') === 'rapor' ? 'rapor' : 'harian';
        $redirectUrl = static fn (int $id, string $semester): string =>
            'guru/nilai?tab=' . $tab . '&jadwal=' . $id . '&semester=' . rawurlencode($semester);
        $jadwalId = (int) ($_POST['jadwal_id'] ?? 0);
        $semesterOptions = Semester::options();
        $selectedSemester = trim((string) ($_POST['kode_semester'] ?? ''));
        if (!isset($semesterOptions[$selectedSemester])) {
            flash('error', 'Semester penilaian tidak valid.');
            $this->redirect($redirectUrl($jadwalId, ''));
        }
        $jadwal = $this->jadwalMilik($jadwalId);
        $siswa = Siswa::byKelas((string) $jadwal['kode_kelas']);
        $input = is_array($_POST['nilai'] ?? null) ? $_POST['nilai'] : [];
        $taskInput = is_array($_POST['tugas_nilai'] ?? null) ? $_POST['tugas_nilai'] : [];
        $tasks = Tugas::forJadwal($jadwal, $selectedSemester);
        $allowedNis = [];
        foreach ($siswa as $murid) {
            $allowedNis[(string) $murid['nis']] = true;
        }
        $allowedTasks = [];
        foreach ($tasks as $task) {
            $allowedTasks[(int) $task['id']] = true;
        }

        $errors = [];
        $clean = [];

        foreach ($siswa as $murid) {
            $nis = (string) $murid['nis'];

            $studentInput = is_array($input[$nis] ?? null) ? $input[$nis] : [];
            foreach (['tugas' => 'nilai_tugas', 'uts' => 'nilai_uts', 'uas' => 'nilai_uas'] as $key => $_) {
                if (!array_key_exists($key, $studentInput)) {
                    continue;
                }

                $raw = trim((string) ($studentInput[$key] ?? ''));

                if ($raw === '') {
                    $clean[$nis][$key] = null;
                    continue;
                }

                if (!is_numeric($raw) || (float) $raw < 0 || (float) $raw > 100) {
                    $errors['nilai'] = 'Nilai harus berupa angka antara 0 sampai 100.';
                    $clean[$nis][$key] = null;
                    continue;
                }

                $clean[$nis][$key] = round((float) $raw, 2);
            }
        }

        foreach ($taskInput as $taskId => $scores) {
            if (!isset($allowedTasks[(int) $taskId]) || !is_array($scores)) {
                continue;
            }

            foreach ($scores as $nis => $raw) {
                if (!isset($allowedNis[(string) $nis])) {
                    continue;
                }

                $raw = trim((string) $raw);
                if ($raw !== '' && (!is_numeric($raw) || (float) $raw < 0 || (float) $raw > 100)) {
                    $errors['nilai'] = 'Nilai tugas harus berupa angka antara 0 sampai 100.';
                }
            }
        }

        if ($errors !== []) {
            flash('errors', $errors);
            $this->redirect($redirectUrl($jadwalId, $selectedSemester));
        }

        try {
            Database::beginTransaction();

            foreach ($clean as $nis => $komponen) {
                if (!isset($allowedNis[(string) $nis])) {
                    continue;
                }

                if ($komponen !== []) {
                    $current = Nilai::findForStudentAndJadwal((string) $nis, $jadwal, $selectedSemester) ?? [];
                    Nilai::upsert(
                        (string) $nis,
                        (string) $jadwal['kode_mapel'],
                        $selectedSemester,
                        (string) $jadwal['kode_tahun_ajaran'],
                        array_key_exists('tugas', $komponen) ? $komponen['tugas'] : (($current['nilai_tugas'] ?? null) === null ? null : (float) $current['nilai_tugas']),
                        array_key_exists('uts', $komponen) ? $komponen['uts'] : (($current['nilai_uts'] ?? null) === null ? null : (float) $current['nilai_uts']),
                        array_key_exists('uas', $komponen) ? $komponen['uas'] : (($current['nilai_uas'] ?? null) === null ? null : (float) $current['nilai_uas'])
                    );
                }
            }

            $affectedNis = [];
            foreach ($taskInput as $taskId => $scores) {
                if (!isset($allowedTasks[(int) $taskId]) || !is_array($scores)) {
                    continue;
                }

                foreach ($scores as $nis => $raw) {
                    $nis = (string) $nis;
                    if (!isset($allowedNis[$nis])) {
                        continue;
                    }

                    $value = trim((string) $raw);
                    Nilai::upsertTaskScore(
                        (int) $taskId,
                        $nis,
                        $value === '' ? null : round((float) $value, 2)
                    );
                    $affectedNis[$nis] = true;
                }
            }

            foreach (array_keys($affectedNis) as $nis) {
                Nilai::updateTaskAverage((string) $nis, $jadwal, $selectedSemester);
            }

            Database::commit();
        } catch (\Throwable $exception) {
            if (Database::connection()->inTransaction()) {
                Database::rollBack();
            }
            flash('error', 'Nilai gagal disimpan. Silakan coba lagi.');
            $this->redirect($redirectUrl($jadwalId, $selectedSemester));
        }

        flash('success', 'Nilai berhasil disimpan.');
        $this->redirect($redirectUrl($jadwalId, $selectedSemester));
    }

    public function rekap(): void
    {
        $selectedId = (int) ($_GET['jadwal'] ?? 0);
        $semesterOptions = Semester::options();
        $selectedSemester = trim((string) ($_GET['semester'] ?? (array_key_first($semesterOptions) ?? '')));
        $selectedJadwal = $selectedId > 0 ? $this->jadwalMilik($selectedId) : null;
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = trim((string) ($_GET['sort'] ?? 'nama'));
        $direction = trim((string) ($_GET['direction'] ?? 'asc'));
        $rows = $selectedJadwal === null
            ? []
            : Nilai::rekapForJadwal($selectedJadwal, $search, $sort, $direction, $selectedSemester);
        $bobot = PengaturanNilai::current();

        $akhir = [];
        $lengkap = 0;

        foreach ($rows as $row) {
            $nilai = nilai_akhir($row['nilai_tugas'], $row['nilai_uts'], $row['nilai_uas'], $bobot);

            if ($nilai !== null) {
                $akhir[] = $nilai;
                $lengkap++;
            }
        }

        $this->view('guru.rekap', [
            'title'          => 'Rekap Nilai',
            'items'          => $rows,
            'jadwalOptions'  => Jadwal::optionsForPenilaian($this->kodeGuru),
            'selectedId'     => $selectedId,
            'semesterOptions'=> $semesterOptions,
            'selectedSemester' => $selectedSemester,
            'selectedJadwal' => $selectedJadwal,
            'search'         => $search,
            'sort'           => $sort,
            'direction'      => $direction,
            'bobot'          => $bobot,
            'lengkap'        => $lengkap,
            'belumLengkap'   => count($rows) - $lengkap,
            'rataRata'       => $akhir === [] ? null : round(array_sum($akhir) / count($akhir), 2),
        ]);
    }

    public function absensi(): void
    {
        $today = date('Y-m-d');
        $selectedId = (int) ($_GET['jadwal'] ?? 0);
        $tanggal = trim((string) ($_GET['tanggal'] ?? $today));

        if (!$this->isValidDate($tanggal)) {
            $tanggal = $today;
        }

        $selectedJadwal = null;
        $siswa = [];
        $absensiMap = [];
        $rekap = [];

        if ($selectedId > 0) {
            $selectedJadwal = $this->jadwalMilik($selectedId);
            $siswa = Siswa::byKelas((string) $selectedJadwal['kode_kelas']);
            $absensiMap = Absensi::forJadwalTanggal($selectedId, $tanggal);
            $rekap = Absensi::rekapForJadwal($selectedId);
        }

        $this->view('guru.absensi', [
            'title'          => 'Absensi Siswa',
            'cardGroups'     => $selectedJadwal === null
                ? $this->buildJadwalCards(Jadwal::forGuru($this->kodeGuru), $today)
                : [],
            'todayLabel'     => $this->hariIndonesia($today) . ', ' . format_date($today),
            'selectedJadwal' => $selectedJadwal,
            'tanggal'        => $tanggal,
            'siswa'          => $siswa,
            'absensiMap'     => $absensiMap,
            'rekap'          => $rekap,
        ]);
    }

    public function absensiStore(): void
    {
        $jadwalId = (int) ($_POST['jadwal_id'] ?? 0);
        $jadwal = $this->jadwalMilik($jadwalId);
        $tanggal = trim((string) ($_POST['tanggal'] ?? ''));

        if (!$this->isValidDate($tanggal)) {
            flash('error', 'Tanggal absensi tidak valid.');
            $this->redirect('guru/absensi?jadwal=' . $jadwalId);
        }

        $siswa = Siswa::byKelas((string) $jadwal['kode_kelas']);
        $statuses = is_array($_POST['status'] ?? null) ? $_POST['status'] : [];
        $keterangan = is_array($_POST['keterangan'] ?? null) ? $_POST['keterangan'] : [];
        $allowed = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

        foreach ($siswa as $murid) {
            $nis = (string) $murid['nis'];
            $status = (string) ($statuses[$nis] ?? 'Hadir');

            if (!in_array($status, $allowed, true)) {
                $status = 'Hadir';
            }

            $note = trim((string) ($keterangan[$nis] ?? ''));

            Absensi::upsert($jadwalId, $nis, $tanggal, $status, $note === '' ? null : $note);
        }

        flash('success', 'Absensi tanggal ' . format_date($tanggal) . ' berhasil disimpan.');
        $this->redirect('guru/absensi?jadwal=' . $jadwalId . '&tanggal=' . $tanggal);
    }

    public function tugas(): void
    {
        $this->view('guru.tugas', [
            'title'         => 'Tugas',
            'items'         => Tugas::forGuru($this->kodeGuru),
        ]);
    }

    public function tugasCreate(): void
    {
        $this->view('guru.tugas-create', [
            'title'           => 'Tambah Tugas',
            'jadwalOptions'   => Jadwal::optionsForMapelKelas($this->kodeGuru),
            'semesterOptions' => Semester::options(),
        ]);
    }

    public function tugasStore(): void
    {
        $jadwalId = (int) ($_POST['jadwal_id'] ?? 0);
        $jadwal = $this->jadwalMilik($jadwalId);

        $data = [
            'judul'             => trim((string) ($_POST['judul'] ?? '')),
            'deskripsi'         => trim((string) ($_POST['deskripsi'] ?? '')),
            'kode_semester'     => trim((string) ($_POST['kode_semester'] ?? '')),
            'tanggal_diberikan' => trim((string) ($_POST['tanggal_diberikan'] ?? date('Y-m-d'))),
            'tenggat'           => trim((string) ($_POST['tenggat'] ?? '')),
        ];

        $errors = $this->validate($data, [
            'judul'             => 'required|max:255',
            'kode_semester'     => 'required|exists:semester,kode_semester',
            'tanggal_diberikan' => 'required|date',
            'tenggat'           => 'required|date',
        ]);

        if (!$this->isValidDate($data['tanggal_diberikan'])) {
            $errors['tanggal_diberikan'] = 'Tanggal diberikan tidak valid.';
        }

        if (!$this->isValidDate($data['tenggat'])) {
            $errors['tenggat'] = 'Tenggat tidak valid.';
        }

        if ($errors === [] && $data['tenggat'] < $data['tanggal_diberikan']) {
            $errors['tenggat'] = 'Tenggat tidak boleh lebih awal dari tanggal diberikan.';
        }

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('guru/tugas/create');
        }

        Tugas::create([
            'kode_mapel'        => (string) $jadwal['kode_mapel'],
            'kode_kelas'        => (string) $jadwal['kode_kelas'],
            'kode_guru'         => $this->kodeGuru,
            'kode_semester'     => $data['kode_semester'],
            'kode_tahun_ajaran' => (string) $jadwal['kode_tahun_ajaran'],
            'judul'             => $data['judul'],
            'deskripsi'         => $data['deskripsi'] === '' ? null : $data['deskripsi'],
            'tanggal_diberikan' => $data['tanggal_diberikan'],
            'tenggat'           => $data['tenggat'],
        ]);

        flash('success', 'Tugas berhasil ditambahkan.');
        $this->redirect('guru/tugas');
    }

    public function tugasDestroy(string $id): void
    {
        $deleted = Tugas::deleteForGuru((int) $id, $this->kodeGuru);

        if (!$deleted) {
            $this->notFound('Tugas tidak ditemukan.');
        }

        flash('success', 'Tugas berhasil dihapus.');
        $this->redirect('guru/tugas');
    }

    private function buildJadwalCards(array $items, string $today): array
    {
        $dayOrder = [
            'Senin'  => 1,
            'Selasa' => 2,
            'Rabu'   => 3,
            'Kamis'  => 4,
            'Jumat'  => 5,
            'Sabtu'  => 6,
            'Minggu' => 7,
        ];

        $todayIndex = $dayOrder[$this->hariIndonesia($today)] ?? 7;
        $groups = [];

        foreach ($items as $item) {
            $hari = (string) ($item['hari'] ?? '');

            if (!isset($dayOrder[$hari])) {
                continue;
            }

            $offset = ($dayOrder[$hari] - $todayIndex + 7) % 7;
            $tanggal = date('Y-m-d', strtotime($today . ' +' . $offset . ' days'));

            $item['tanggal_absensi'] = $tanggal;

            if (!isset($groups[$hari])) {
                $groups[$hari] = [
                    'hari'     => $hari,
                    'offset'   => $offset,
                    'tanggal'  => $tanggal,
                    'is_today' => $offset === 0,
                    'label'    => $offset === 0 ? 'Hari Ini' : $hari,
                    'items'    => [],
                ];
            }

            $groups[$hari]['items'][] = $item;
        }

        usort($groups, static function (array $a, array $b): int {
            $byOffset = $a['offset'] <=> $b['offset'];

            return $byOffset !== 0 ? $byOffset : strcmp($a['hari'], $b['hari']);
        });

        foreach ($groups as &$group) {
            usort($group['items'], static function (array $a, array $b): int {
                return strcmp((string) $a['jam_masuk'], (string) $b['jam_masuk']);
            });
        }
        unset($group);

        return $groups;
    }

    private function hariIndonesia(string $date): string
    {
        $days = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];

        $english = date('l', strtotime($date));

        return $days[$english] ?? $english;
    }

    private function jadwalMilik(int $id): array
    {
        $jadwal = Jadwal::detail($id);

        if ($jadwal === null || (string) $jadwal['kode_guru'] !== $this->kodeGuru) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        return $jadwal;
    }

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $matches)) {
            return false;
        }

        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]);
    }
}
