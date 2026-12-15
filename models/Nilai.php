<?php

declare(strict_types=1);

class Nilai extends Model
{
    protected static string $table = 'nilai';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'nis', 'kode_mapel', 'kode_semester', 'kode_tahun_ajaran',
        'nilai_tugas', 'nilai_uts', 'nilai_uas',
    ];


    public static function forStudent(string $nis): array
    {
        return Database::fetchAll(
            'SELECT n.*, mp.nama_mapel, sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM nilai n
             JOIN mata_pelajaran mp ON mp.kode_mapel = n.kode_mapel
             JOIN semester sm ON sm.kode_semester = n.kode_semester
             JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = n.kode_tahun_ajaran
             WHERE n.nis = ?
             ORDER BY ta.tahun_mulai DESC, sm.nama_semester ASC, mp.nama_mapel ASC',
            [$nis]
        );
    }


    public static function forJadwal(array $jadwal, ?string $kodeSemester = null): array
    {
        $semester = $kodeSemester ?? (string) ($jadwal['kode_semester'] ?? '');
        $rows = Database::fetchAll(
            'SELECT n.* FROM nilai n
             WHERE n.kode_mapel = ? AND n.kode_semester = ? AND n.kode_tahun_ajaran = ?
               AND n.nis IN (SELECT s.nis FROM siswa s WHERE s.kode_kelas = ?)',
            [
                $jadwal['kode_mapel'],
                $semester,
                $jadwal['kode_tahun_ajaran'],
                $jadwal['kode_kelas'],
            ]
        );

        $result = [];

        foreach ($rows as $row) {
            $result[(string) $row['nis']] = $row;
        }

        return $result;
    }

    public static function rekapForJadwal(
        array $jadwal,
        string $search = '',
        string $sort = 'nama',
        string $direction = 'asc',
        ?string $kodeSemester = null
    ): array {
        $semester = $kodeSemester ?? (string) ($jadwal['kode_semester'] ?? '');
        $allowedSorts = [
            'nis' => 's.nis',
            'nama' => 's.nama',
            'tugas' => 'nilai_tugas',
            'uts' => 'n.nilai_uts',
            'uas' => 'n.nilai_uas',
        ];
        $orderBy = $allowedSorts[$sort] ?? $allowedSorts['nama'];
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
        $where = '';
        $params = [
            $jadwal['kode_kelas'],
            $jadwal['kode_mapel'],
             $semester,
            $jadwal['kode_tahun_ajaran'],
        ];

        if ($search !== '') {
            $where = ' AND (s.nama LIKE ? OR s.nis LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
        }

        return Database::fetchAll(
            'SELECT s.nis, s.nama, n.id, n.nilai_uts, n.nilai_uas,
                    CASE WHEN task_summary.total_tugas > 0
                         THEN task_summary.rata_rata_tugas
                         ELSE n.nilai_tugas END AS nilai_tugas,
                    COALESCE(task_summary.total_tugas, 0) AS total_tugas,
                    COALESCE(task_summary.terisi_tugas, 0) AS terisi_tugas
             FROM siswa s
             LEFT JOIN nilai n
               ON n.nis = s.nis
              AND n.kode_mapel = ?
              AND n.kode_semester = ?
              AND n.kode_tahun_ajaran = ?
             LEFT JOIN (
                 SELECT t.kode_kelas, t.kode_mapel, nt.nis,
                        COUNT(DISTINCT t.id) AS total_tugas,
                        COUNT(nt.nilai) AS terisi_tugas,
                        AVG(nt.nilai) AS rata_rata_tugas
                 FROM tugas t
                 LEFT JOIN nilai_tugas nt ON nt.tugas_id = t.id
                 WHERE t.kode_kelas = ? AND t.kode_mapel = ?
                   AND (t.kode_semester IS NULL OR t.kode_semester = ?)
                   AND (t.kode_tahun_ajaran IS NULL OR t.kode_tahun_ajaran = ?)
                 GROUP BY t.kode_kelas, t.kode_mapel, nt.nis
             ) task_summary
               ON task_summary.kode_kelas = s.kode_kelas
              AND task_summary.nis = s.nis
              AND task_summary.kode_mapel = ?
             WHERE s.kode_kelas = ?' . $where . '
             ORDER BY ' . $orderBy . ' ' . $direction . ', s.nis ASC',
            [
                 $jadwal['kode_mapel'],
                 $semester,
                 $jadwal['kode_tahun_ajaran'],
                 $jadwal['kode_kelas'],
                 $jadwal['kode_mapel'],
                 $semester,
                 $jadwal['kode_tahun_ajaran'],
                 $jadwal['kode_mapel'],
                 $jadwal['kode_kelas'],
                ...array_slice($params, 4),
            ]
        );
    }

    public static function findForStudentAndJadwal(string $nis, array $jadwal, ?string $kodeSemester = null): ?array
    {
        $semester = $kodeSemester ?? (string) ($jadwal['kode_semester'] ?? '');
        return Database::fetch(
            'SELECT * FROM nilai
             WHERE nis = ? AND kode_mapel = ? AND kode_semester = ? AND kode_tahun_ajaran = ?
             LIMIT 1',
            [$nis, $jadwal['kode_mapel'], $semester, $jadwal['kode_tahun_ajaran']]
        );
    }

    public static function updateTaskAverage(string $nis, array $jadwal, ?string $kodeSemester = null): void
    {
        $semester = $kodeSemester ?? (string) ($jadwal['kode_semester'] ?? '');
        $average = Database::fetch(
            'SELECT COUNT(DISTINCT t.id) AS total_tugas,
                    COUNT(nt.nilai) AS jumlah_nilai,
                    AVG(nt.nilai) AS rata_rata
             FROM tugas t
             LEFT JOIN nilai_tugas nt ON nt.tugas_id = t.id AND nt.nis = ?
             WHERE t.kode_guru = ? AND t.kode_mapel = ?
               AND t.kode_kelas = ?
               AND (t.kode_semester IS NULL OR t.kode_semester = ?)
               AND (t.kode_tahun_ajaran IS NULL OR t.kode_tahun_ajaran = ?)',
            [
                $nis,
                $jadwal['kode_guru'],
                $jadwal['kode_mapel'],
                $jadwal['kode_kelas'],
                $semester,
                $jadwal['kode_tahun_ajaran'],
            ]
        );

        $current = self::findForStudentAndJadwal($nis, $jadwal, $semester);
        $taskValue = (int) ($average['total_tugas'] ?? 0) > 0
            ? ($average['rata_rata'] === null ? null : round((float) $average['rata_rata'], 2))
            : ($current['nilai_tugas'] ?? null);

        self::upsert(
            $nis,
            (string) $jadwal['kode_mapel'],
            $semester,
            (string) $jadwal['kode_tahun_ajaran'],
            $taskValue,
            ($current['nilai_uts'] ?? null) === null ? null : (float) $current['nilai_uts'],
            ($current['nilai_uas'] ?? null) === null ? null : (float) $current['nilai_uas']
        );
    }


    public static function upsert(
        string $nis,
        string $kodeMapel,
        string $kodeSemester,
        string $kodeTahunAjaran,
        ?float $tugas,
        ?float $uts,
        ?float $uas
    ): void {
        $now = date('Y-m-d H:i:s');

        Database::execute(
            'INSERT INTO nilai
                (nis, kode_mapel, kode_semester, kode_tahun_ajaran, nilai_tugas, nilai_uts, nilai_uas, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                nilai_tugas = VALUES(nilai_tugas),
                nilai_uts = VALUES(nilai_uts),
                nilai_uas = VALUES(nilai_uas),
                updated_at = VALUES(updated_at)',
            [$nis, $kodeMapel, $kodeSemester, $kodeTahunAjaran, $tugas, $uts, $uas, $now, $now]
        );
    }

    public static function upsertTaskScore(int $tugasId, string $nis, ?float $nilai): void
    {
        $now = date('Y-m-d H:i:s');

        Database::execute(
            'INSERT INTO nilai_tugas (tugas_id, nis, nilai, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE nilai = VALUES(nilai), updated_at = VALUES(updated_at)',
            [$tugasId, $nis, $nilai, $now, $now]
        );
    }


    public static function rekapForGuru(string $kodeGuru): array
    {
        return Database::fetchAll(
            'SELECT n.*, s.nama, s.kode_kelas, k.nama_kelas, k.tingkat,
                    mp.nama_mapel, sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM nilai n
             JOIN siswa s ON s.nis = n.nis
             JOIN kelas k ON k.kode_kelas = s.kode_kelas
             JOIN mata_pelajaran mp ON mp.kode_mapel = n.kode_mapel
             JOIN semester sm ON sm.kode_semester = n.kode_semester
             JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = n.kode_tahun_ajaran
             WHERE EXISTS (
                 SELECT 1 FROM jadwal jd
                 WHERE jd.kode_guru = ?
                   AND jd.kode_mapel = n.kode_mapel
                   AND jd.kode_kelas = s.kode_kelas
             )
             ORDER BY ta.tahun_mulai DESC, k.nama_kelas ASC, s.nama ASC, mp.nama_mapel ASC',
            [$kodeGuru]
        );
    }

    public static function countForStudent(string $nis): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM nilai WHERE nis = ?', [$nis]);

        return (int) ($row['total'] ?? 0);
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch(
            'SELECT COUNT(*) AS total
             FROM nilai n
             JOIN siswa s ON s.nis = n.nis
             WHERE EXISTS (
                 SELECT 1 FROM jadwal jd
                 WHERE jd.kode_guru = ?
                   AND jd.kode_mapel = n.kode_mapel
                   AND jd.kode_kelas = s.kode_kelas
             )',
            [$kodeGuru]
        );

        return (int) ($row['total'] ?? 0);
    }
}
