<?php

declare(strict_types=1);

class TahunAjaran extends Model
{
    protected static string $table = 'tahun_ajaran';
    protected static bool $usesTimestamps = false;
    protected static string $primaryKey = 'kode_tahun_ajaran';
    protected static array $fillable = ['kode_tahun_ajaran', 'tahun_mulai', 'tahun_selesai'];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|Paginator
    {
        $keyword = trim((string) $keyword);
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE tahun_mulai LIKE ? OR tahun_selesai LIKE ? OR kode_tahun_ajaran LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like];
        }

        if ($page > 0 && $perPage > 0) {
            return Paginator::fromQuery(
                'SELECT COUNT(*) AS total FROM tahun_ajaran' . $where,
                'SELECT * FROM tahun_ajaran' . $where . ' ORDER BY tahun_mulai ASC',
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll('SELECT * FROM tahun_ajaran' . $where . ' ORDER BY tahun_mulai ASC', $params);
    }

    public static function options(): array
    {
        $rows = Database::fetchAll(
            'SELECT kode_tahun_ajaran, tahun_mulai, tahun_selesai FROM tahun_ajaran ORDER BY tahun_mulai ASC'
        );
        $options = [];

        foreach ($rows as $row) {
            $options[(string) $row['kode_tahun_ajaran']] = $row['tahun_mulai'] . '/' . $row['tahun_selesai'];
        }

        return $options;
    }
}
