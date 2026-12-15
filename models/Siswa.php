<?php

declare(strict_types=1);

class Siswa extends Model
{
    protected static string $table = 'siswa';
    protected static bool $usesTimestamps = false;
    protected static string $primaryKey = 'nis';
    protected static array $fillable = [
        'nis', 'nama', 'nisn', 'jenis_kelamin', 'tanggal_lahir', 'alamat', 'kode_kelas',
    ];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|Paginator
    {
        $keyword = trim((string) $keyword);
        $from = ' FROM siswa s
                LEFT JOIN kelas k ON k.kode_kelas = s.kode_kelas
                LEFT JOIN jurusan j ON j.kode_jurusan = k.kode_jurusan';
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE s.nama LIKE ? OR s.nis LIKE ? OR s.nisn LIKE ? OR k.nama_kelas LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like, $like];
        }

        $select = 'SELECT s.*, k.nama_kelas, k.tingkat, k.kode_kelas, j.nama_jurusan';
        $order = ' ORDER BY s.nama ASC';

        if ($page > 0 && $perPage > 0) {
            return Paginator::fromQuery(
                'SELECT COUNT(*) AS total' . $from . $where,
                $select . $from . $where . $order,
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll($select . $from . $where . $order, $params);
    }

    public static function latest(int $limit = 5): array
    {
        return Database::fetchAll(
            'SELECT s.*, k.nama_kelas
             FROM siswa s
             LEFT JOIN kelas k ON k.kode_kelas = s.kode_kelas
             ORDER BY s.nis DESC
             LIMIT ' . max(1, $limit)
        );
    }

    public static function byKelas(string $kodeKelas): array
    {
        return Database::fetchAll(
            'SELECT * FROM siswa WHERE kode_kelas = ? ORDER BY nama ASC',
            [$kodeKelas]
        );
    }

    public static function options(): array
    {
        $rows = Database::fetchAll(
            'SELECT s.nis, s.nama, k.nama_kelas
             FROM siswa s
             LEFT JOIN kelas k ON k.kode_kelas = s.kode_kelas
             ORDER BY s.nama ASC'
        );

        $options = [];

        foreach ($rows as $row) {
            $options[(string) $row['nis']] = $row['nama'] . ' (' . ($row['nama_kelas'] ?? '-') . ')';
        }

        return $options;
    }

    public static function detail(string $nis): ?array
    {
        return Database::fetch(
            'SELECT s.*, k.nama_kelas, k.tingkat, k.kode_jurusan, j.nama_jurusan
             FROM siswa s
             LEFT JOIN kelas k ON k.kode_kelas = s.kode_kelas
             LEFT JOIN jurusan j ON j.kode_jurusan = k.kode_jurusan
             WHERE s.nis = ? LIMIT 1',
            [$nis]
        );
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch(
            'SELECT COUNT(DISTINCT s.nis) AS total
             FROM siswa s
             JOIN jadwal jd ON jd.kode_kelas = s.kode_kelas
             WHERE jd.kode_guru = ?',
            [$kodeGuru]
        );

        return (int) ($row['total'] ?? 0);
    }

    public static function countKelasForGuru(string $kodeGuru): int
    {
        $row = Database::fetch(
            'SELECT COUNT(DISTINCT jd.kode_kelas) AS total FROM jadwal jd WHERE jd.kode_guru = ?',
            [$kodeGuru]
        );

        return (int) ($row['total'] ?? 0);
    }
}
