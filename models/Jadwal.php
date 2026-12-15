<?php

declare(strict_types=1);

class Jadwal extends Model
{
    protected static string $table = 'jadwal';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'hari', 'kode_mapel', 'kode_guru', 'kode_kelas', 'kode_tahun_ajaran',
        'jam_masuk', 'jam_keluar',
    ];

    public static function search(
        ?string $keyword,
        int $page = 0,
        int $perPage = 15,
        ?string $kodeTahunAjaran = null,
        ?string $kodeKelas = null
    ): array|Paginator
    {
        $keyword = trim((string) $keyword);
        $from = ' FROM jadwal jd
                LEFT JOIN mata_pelajaran mp ON mp.kode_mapel = jd.kode_mapel
                LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
                LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
                LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran';
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(mp.nama_mapel LIKE ? OR g.nama_guru LIKE ? OR k.nama_kelas LIKE ? OR jd.hari LIKE ? OR ta.tahun_mulai LIKE ? OR ta.tahun_selesai LIKE ?)';
            $like = '%' . $keyword . '%';
            array_push($params, $like, $like, $like, $like, $like, $like);
        }

        if ($kodeTahunAjaran !== null && $kodeTahunAjaran !== '') {
            $conditions[] = 'jd.kode_tahun_ajaran = ?';
            $params[] = $kodeTahunAjaran;
        }

        if ($kodeKelas !== null && $kodeKelas !== '') {
            $conditions[] = 'jd.kode_kelas = ?';
            $params[] = $kodeKelas;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
        $select = 'SELECT jd.*, mp.nama_mapel, g.nama_guru, k.nama_kelas, k.tingkat,
                       ta.tahun_mulai, ta.tahun_selesai';
        $order = " ORDER BY ta.tahun_mulai DESC, k.nama_kelas ASC, FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), jd.jam_masuk ASC";

        if ($page > 0 && $perPage > 0) {
            return Paginator::fromQuery(
                'SELECT COUNT(*) AS total' . $from . $where,
                $select . $from . $where . $order,
                $params,
                $page,
                $perPage,
            );
        }

        return self::deduplicateAnnual(Database::fetchAll($select . $from . $where . $order, $params));
    }

    public static function latest(int $limit = 5): array
    {
        return self::deduplicateAnnual(Database::fetchAll(
            'SELECT jd.*, mp.nama_mapel, g.nama_guru, k.nama_kelas
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_mapel = jd.kode_mapel
             LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
             LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
             ORDER BY jd.id DESC
             LIMIT ' . max(1, $limit)
        ));
    }

    public static function forGuru(string $kodeGuru): array
    {
        return self::deduplicateAnnual(Database::fetchAll(
            "SELECT jd.*, mp.nama_mapel, k.nama_kelas, k.tingkat,
                    ta.tahun_mulai, ta.tahun_selesai,
                    (SELECT COUNT(*) FROM siswa s WHERE s.kode_kelas = jd.kode_kelas) AS jumlah_siswa
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_mapel = jd.kode_mapel
             LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE jd.kode_guru = ?
             ORDER BY FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), k.nama_kelas ASC, jd.jam_masuk ASC",
            [$kodeGuru]
        ));
    }

    public static function forKelas(string $kodeKelas): array
    {
        return self::deduplicateAnnual(Database::fetchAll(
            "SELECT jd.*, mp.nama_mapel, g.nama_guru,
                    ta.tahun_mulai, ta.tahun_selesai
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_mapel = jd.kode_mapel
             LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE jd.kode_kelas = ?
             ORDER BY FIELD(jd.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'), jd.jam_masuk ASC",
            [$kodeKelas]
        ));
    }

    public static function detail(int $id): ?array
    {
        return Database::fetch(
            'SELECT jd.*, mp.nama_mapel, g.nama_guru, k.nama_kelas,
                    ta.tahun_mulai, ta.tahun_selesai
             FROM jadwal jd
             LEFT JOIN mata_pelajaran mp ON mp.kode_mapel = jd.kode_mapel
             LEFT JOIN guru g ON g.kode_guru = jd.kode_guru
             LEFT JOIN kelas k ON k.kode_kelas = jd.kode_kelas
             LEFT JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE jd.id = ? LIMIT 1',
            [$id]
        );
    }

    public static function optionsForGuru(string $kodeGuru): array
    {
        $rows = static::forGuru($kodeGuru);
        $options = [];

        foreach ($rows as $row) {
            $options[(int) $row['id']] = $row['hari'] . ' ' . $row['nama_mapel'] . ' - ' . $row['nama_kelas']
                . ' (' . substr((string) $row['jam_masuk'], 0, 5) . '-' . substr((string) $row['jam_keluar'], 0, 5) . ')';
        }

        return $options;
    }

    public static function optionsForPenilaian(string $kodeGuru): array
    {
        $rows = static::forGuru($kodeGuru);
        $options = [];

        foreach ($rows as $row) {
            $label = $row['nama_mapel'] . ' - ' . $row['nama_kelas']
                . ' (' . ($row['tahun_mulai'] ?? '') . '/' . ($row['tahun_selesai'] ?? '') . ')';
            $combination = implode('|', [
                (string) $row['kode_mapel'],
                (string) $row['kode_kelas'],
                (string) $row['kode_tahun_ajaran'],
            ]);

            if (!isset($options[$combination])) {
                $options[$combination] = [
                    'id' => (int) $row['id'],
                    'label' => $label,
                ];
            }
        }

        $result = [];
        foreach ($options as $option) {
            $result[$option['id']] = $option['label'];
        }

        return $result;
    }

    public static function optionsForMapelKelas(string $kodeGuru): array
    {
        $rows = static::forGuru($kodeGuru);
        $options = [];

        foreach ($rows as $row) {
            $key = (string) $row['kode_mapel'] . '|' . (string) $row['kode_kelas'];

            if (!isset($options[$key])) {
                $options[$key] = [
                    'id' => (int) $row['id'],
                    'label' => $row['nama_mapel'] . ' - ' . $row['nama_kelas'],
                ];
            }
        }

        $result = [];
        foreach ($options as $option) {
            $result[$option['id']] = $option['label'];
        }

        return $result;
    }

    public static function hasConflict(array $data, ?int $ignoreId = null): ?string
    {
        $ignore = '';

        if ($ignoreId !== null) {
            $ignore = ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $classConflict = Database::fetch(
            'SELECT id FROM jadwal
             WHERE kode_tahun_ajaran = ? AND kode_kelas = ? AND hari = ?
               AND jam_masuk < ? AND jam_keluar > ?' . $ignore . ' LIMIT 1',
            [
                $data['kode_tahun_ajaran'],
                $data['kode_kelas'],
                $data['hari'],
                $data['jam_keluar'],
                $data['jam_masuk'],
                ...($ignoreId === null ? [] : [$ignoreId]),
            ]
        );

        if ($classConflict !== null) {
            return 'Jadwal kelas bentrok dengan jadwal lain pada hari dan jam tersebut.';
        }

        $teacherConflict = Database::fetch(
            'SELECT id FROM jadwal
             WHERE kode_tahun_ajaran = ? AND kode_guru = ? AND hari = ?
               AND jam_masuk < ? AND jam_keluar > ?' . $ignore . ' LIMIT 1',
            [
                $data['kode_tahun_ajaran'],
                $data['kode_guru'],
                $data['hari'],
                $data['jam_keluar'],
                $data['jam_masuk'],
                ...($ignoreId === null ? [] : [$ignoreId]),
            ]
        );

        if ($teacherConflict !== null) {
            return 'Guru tersebut sudah memiliki jadwal lain yang bentrok pada hari dan jam tersebut.';
        }

        return null;
    }

    private static function deduplicateAnnual(array $rows): array
    {
        $unique = [];

        foreach ($rows as $row) {
            $key = implode('|', [
                (string) ($row['kode_mapel'] ?? ''),
                (string) ($row['kode_guru'] ?? ''),
                (string) ($row['kode_kelas'] ?? ''),
                (string) ($row['kode_tahun_ajaran'] ?? ''),
                (string) ($row['hari'] ?? ''),
                (string) ($row['jam_masuk'] ?? ''),
                (string) ($row['jam_keluar'] ?? ''),
            ]);

            if (!isset($unique[$key])) {
                $unique[$key] = $row;
            }
        }

        return array_values($unique);
    }

    public static function countForGuru(string $kodeGuru): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM jadwal WHERE kode_guru = ?', [$kodeGuru]);

        return (int) ($row['total'] ?? 0);
    }
}
