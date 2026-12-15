<?php

declare(strict_types=1);

class MataPelajaran extends Model
{
    protected static string $table = 'mata_pelajaran';
    protected static bool $usesTimestamps = false;
    protected static string $primaryKey = 'kode_mapel';
    protected static array $fillable = ['kode_mapel', 'nama_mapel'];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|Paginator
    {
        $keyword = trim((string) $keyword);
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE nama_mapel LIKE ? OR kode_mapel LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like];
        }

        if ($page > 0 && $perPage > 0) {
            return Paginator::fromQuery(
                'SELECT COUNT(*) AS total FROM mata_pelajaran' . $where,
                'SELECT * FROM mata_pelajaran' . $where . ' ORDER BY nama_mapel ASC',
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll('SELECT * FROM mata_pelajaran' . $where . ' ORDER BY nama_mapel ASC', $params);
    }

    public static function options(): array
    {
        return parent::optionList('nama_mapel', 'nama_mapel ASC');
    }
}
