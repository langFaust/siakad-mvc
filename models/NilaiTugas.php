<?php

declare(strict_types=1);

class NilaiTugas extends Model
{
    protected static string $table = 'nilai_tugas';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'tugas_id', 'nis', 'nilai',
    ];

    public static function scoresForTasks(array $taskIds, array $nisList): array
    {
        if ($taskIds === [] || $nisList === []) {
            return [];
        }

        $taskPlaceholders = implode(',', array_fill(0, count($taskIds), '?'));
        $nisPlaceholders = implode(',', array_fill(0, count($nisList), '?'));

        $rows = Database::fetchAll(
            'SELECT tugas_id, nis, nilai
             FROM nilai_tugas
             WHERE tugas_id IN (' . $taskPlaceholders . ')
               AND nis IN (' . $nisPlaceholders . ')',
            array_merge(array_values($taskIds), array_values($nisList))
        );

        $result = [];

        foreach ($rows as $row) {
            $result[(string) $row['tugas_id']][(string) $row['nis']] = $row['nilai'];
        }

        return $result;
    }

    public static function upsert(int $tugasId, string $nis, ?float $nilai): void
    {
        $now = date('Y-m-d H:i:s');

        Database::execute(
            'INSERT INTO nilai_tugas (tugas_id, nis, nilai, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE nilai = VALUES(nilai), updated_at = VALUES(updated_at)',
            [$tugasId, $nis, $nilai, $now, $now]
        );
    }
}
