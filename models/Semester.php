<?php

declare(strict_types=1);

class Semester extends Model
{
    protected static string $table = 'semester';
    protected static bool $usesTimestamps = false;
    protected static string $primaryKey = 'kode_semester';
    protected static array $fillable = ['kode_semester', 'nama_semester'];

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|Paginator
    {
        $keyword = trim((string) $keyword);
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE nama_semester LIKE ? OR kode_semester LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like];
        }

        if ($page > 0 && $perPage > 0) {
            return Paginator::fromQuery(
                'SELECT COUNT(*) AS total FROM semester' . $where,
                'SELECT * FROM semester' . $where . ' ORDER BY nama_semester ASC',
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll('SELECT * FROM semester' . $where . ' ORDER BY nama_semester ASC', $params);
    }

    public static function options(): array
    {
        return parent::optionList('nama_semester', 'nama_semester ASC');
    }
}
