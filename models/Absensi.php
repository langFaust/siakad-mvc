<?php

declare(strict_types=1);

class Absensi extends Model
{
    protected static string $table = 'absensi';
    protected static string $primaryKey = 'id';
    protected static array $fillable = ['jadwal_id', 'nis', 'tanggal', 'status', 'keterangan'];


    public static function forJadwalTanggal(int $jadwalId, string $tanggal): array
    {
        $rows = Database::fetchAll(
            'SELECT * FROM absensi WHERE jadwal_id = ? AND tanggal = ?',
            [$jadwalId, $tanggal]
        );

        $result = [];

        foreach ($rows as $row) {
            $result[(string) $row['nis']] = $row;
        }

        return $result;
    }

    public static function forStudent(string $nis): array
    {
        return Database::fetchAll(
            'SELECT a.*, jd.jam_masuk, jd.jam_keluar,
                    mp.nama_mapel, g.nama_guru, k.nama_kelas,
                    ta.tahun_mulai, ta.tahun_selesai
             FROM absensi a
             JOIN jadwal jd ON jd.id = a.jadwal_id
             JOIN mata_pelajaran mp ON mp.kode_mapel = jd.kode_mapel
             JOIN guru g ON g.kode_guru = jd.kode_guru
             JOIN kelas k ON k.kode_kelas = jd.kode_kelas
              JOIN tahun_ajaran ta ON ta.kode_tahun_ajaran = jd.kode_tahun_ajaran
             WHERE a.nis = ?
             ORDER BY a.tanggal DESC, jd.jam_masuk ASC',
            [$nis]
        );
    }


    public static function rekapForStudent(string $nis): array
    {
        $rows = Database::fetchAll(
            'SELECT status, COUNT(*) AS total FROM absensi WHERE nis = ? GROUP BY status',
            [$nis]
        );

        $rekap = ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0];

        foreach ($rows as $row) {
            $rekap[(string) $row['status']] = (int) $row['total'];
        }

        return $rekap;
    }


    public static function rekapForJadwal(int $jadwalId): array
    {
        $rows = Database::fetchAll(
            'SELECT nis, status, COUNT(*) AS total
             FROM absensi WHERE jadwal_id = ?
             GROUP BY nis, status',
            [$jadwalId]
        );

        $rekap = [];

        foreach ($rows as $row) {
            $rekap[(string) $row['nis']][(string) $row['status']] = (int) $row['total'];
        }

        return $rekap;
    }

    public static function upsert(
        int $jadwalId,
        string $nis,
        string $tanggal,
        string $status,
        ?string $keterangan
    ): void {
        $now = date('Y-m-d H:i:s');

        Database::execute(
            'INSERT INTO absensi (jadwal_id, nis, tanggal, status, keterangan, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                keterangan = VALUES(keterangan),
                updated_at = VALUES(updated_at)',
            [$jadwalId, $nis, $tanggal, $status, $keterangan, $now, $now]
        );
    }

    public static function countForStudent(string $nis): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM absensi WHERE nis = ?', [$nis]);

        return (int) ($row['total'] ?? 0);
    }
}
