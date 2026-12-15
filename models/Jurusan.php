<?php

declare(strict_types=1);

class Jurusan extends Model
{
    protected static string $table = 'jurusan';
    protected static bool $usesTimestamps = false;
    protected static string $primaryKey = 'kode_jurusan';
    protected static array $fillable = ['kode_jurusan', 'nama_jurusan'];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|Paginator
    {
        $keyword = trim((string) $keyword);
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE nama_jurusan LIKE ? OR kode_jurusan LIKE ?';
            $params = ['%' . $keyword . '%', '%' . $keyword . '%'];
        }

        if ($page > 0 && $perPage > 0) {
            return Paginator::fromQuery(
                'SELECT COUNT(*) AS total FROM jurusan' . $where,
                'SELECT * FROM jurusan' . $where . ' ORDER BY nama_jurusan ASC',
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll('SELECT * FROM jurusan' . $where . ' ORDER BY nama_jurusan ASC', $params);
    }

    public static function options(): array
    {
        return parent::optionList('nama_jurusan', 'nama_jurusan ASC');
    }
}
