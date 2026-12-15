<?php

declare(strict_types=1);

class Tugas extends Model
{
    protected static string $table = 'tugas';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'kode_mapel', 'kode_kelas', 'kode_guru', 'judul', 'deskripsi',
        'kode_semester', 'kode_tahun_ajaran', 'tanggal_diberikan', 'tenggat',
    ];

    public static function forKelas(string $kodeKelas): array
    {
        return Database::fetchAll(
            'SELECT t.*, mp.nama_mapel, g.nama_guru, k.nama_kelas
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_mapel = t.kode_mapel
             JOIN guru g ON g.kode_guru = t.kode_guru
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             WHERE t.kode_kelas = ?
             ORDER BY t.tenggat ASC, t.id DESC',
            [$kodeKelas]
        );
    }

    public static function forGuru(string $kodeGuru): array
    {
        return Database::fetchAll(
            'SELECT t.*, mp.nama_mapel, k.nama_kelas, k.tingkat
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_mapel = t.kode_mapel
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             WHERE t.kode_guru = ?
             ORDER BY t.tenggat ASC, t.id DESC',
            [$kodeGuru]
        );
    }

    public static function forJadwal(array $jadwal, ?string $kodeSemester = null): array
    {
        $semester = $kodeSemester ?? '';
        $semesterFilter = $semester === ''
            ? 'AND (t.kode_semester IS NULL OR t.kode_semester = ?)'
            : 'AND (t.kode_semester IS NULL OR t.kode_semester = ?)';

        return Database::fetchAll(
            'SELECT t.*, mp.nama_mapel, k.nama_kelas,
                    sm.nama_semester, ta.tahun_mulai, ta.tahun_selesai
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_mapel = t.kode_mapel
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             LEFT JOIN semester sm ON sm.kode_semester = t.kode_semester
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = t.kode_tahun_ajaran
             WHERE t.kode_guru = ? AND t.kode_mapel = ? AND t.kode_kelas = ?
               ' . $semesterFilter . '
               AND (t.kode_tahun_ajaran IS NULL OR t.kode_tahun_ajaran = ?)
             ORDER BY t.tenggat ASC, t.id ASC',
            [
                $jadwal['kode_guru'],
                $jadwal['kode_mapel'],
                $jadwal['kode_kelas'],
                $semester,
                $jadwal['kode_tahun_ajaran'],
            ]
        );
    }

    public static function scoresForJadwal(array $jadwal, array $nisList, ?string $kodeSemester = null): array
    {
        if ($nisList === []) {
            return [];
        }

        $tasks = self::forJadwal($jadwal, $kodeSemester);
        if ($tasks === []) {
            return [];
        }

        $taskIds = array_map(static fn (array $task): int => (int) $task['id'], $tasks);
        $taskPlaceholders = implode(',', array_fill(0, count($taskIds), '?'));
        $nisPlaceholders = implode(',', array_fill(0, count($nisList), '?'));

        $rows = Database::fetchAll(
            'SELECT tugas_id, nis, nilai
             FROM nilai_tugas
             WHERE tugas_id IN (' . $taskPlaceholders . ')
               AND nis IN (' . $nisPlaceholders . ')',
            array_merge($taskIds, array_values($nisList))
        );

        $result = [];
        foreach ($rows as $row) {
            $result[(string) $row['tugas_id']][(string) $row['nis']] = $row['nilai'];
        }

        return $result;
    }

    public static function detail(int $id): ?array
    {
        return Database::fetch(
            'SELECT t.*, mp.nama_mapel, g.nama_guru, k.nama_kelas
             FROM tugas t
             JOIN mata_pelajaran mp ON mp.kode_mapel = t.kode_mapel
             JOIN guru g ON g.kode_guru = t.kode_guru
             JOIN kelas k ON k.kode_kelas = t.kode_kelas
             WHERE t.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function countForKelas(string $kodeKelas): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM tugas WHERE kode_kelas = ?', [$kodeKelas]);

        return (int) ($row['total'] ?? 0);
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM tugas WHERE kode_guru = ?', [$kodeGuru]);

        return (int) ($row['total'] ?? 0);
    }

    public static function deleteForGuru(int $id, string $kodeGuru): bool
    {
        return Database::execute(
            'DELETE FROM tugas WHERE id = ? AND kode_guru = ?',
            [$id, $kodeGuru]
        );
    }
}
