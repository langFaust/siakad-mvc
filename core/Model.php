<?php

declare(strict_types=1);


abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    protected static bool $usesTimestamps = true;


    protected static array $fillable = [];

    public static function table(): string
    {
        return static::$table;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        return Database::query($sql, $params);
    }

    public static function all(string $orderBy = 'id ASC'): array
    {
        return Database::fetchAll('SELECT * FROM `' . static::$table . '` ORDER BY ' . $orderBy);
    }

    public static function find(string|int $id): ?array
    {
        return Database::fetch(
            'SELECT * FROM `' . static::$table . '` WHERE `' . static::$primaryKey . '` = ? LIMIT 1',
            [$id]
        );
    }

    public static function create(array $data): string|int
    {
        $data = static::onlyFillable($data);
        if (static::$usesTimestamps) {
            $now = date('Y-m-d H:i:s');
            $data['created_at'] = $now;
            $data['updated_at'] = $now;
        }

        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = 'INSERT INTO `' . static::$table . '` (`' . implode('`, `', $columns) . '`) VALUES ('
            . implode(', ', $placeholders) . ')';

        Database::execute($sql, array_values($data));

        return Database::lastInsertId();
    }

    public static function update(string|int $id, array $data): bool
    {
        $data = static::onlyFillable($data);
        if (static::$usesTimestamps) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        $assignments = [];

        foreach (array_keys($data) as $column) {
            $assignments[] = '`' . $column . '` = ?';
        }

        $sql = 'UPDATE `' . static::$table . '` SET ' . implode(', ', $assignments)
            . ' WHERE `' . static::$primaryKey . '` = ?';

        $params = array_values($data);
        $params[] = $id;

        return Database::execute($sql, $params);
    }

    public static function delete(string|int $id): bool
    {
        return Database::execute(
            'DELETE FROM `' . static::$table . '` WHERE `' . static::$primaryKey . '` = ?',
            [$id]
        );
    }

    public static function count(): int
    {
        $row = Database::fetch('SELECT COUNT(*) AS total FROM `' . static::$table . '`');

        return (int) ($row['total'] ?? 0);
    }

    public static function onlyFillable(array $data): array
    {
        if (static::$fillable === []) {
            return $data;
        }

        return array_intersect_key($data, array_flip(static::$fillable));
    }


    public static function optionList(string $labelColumn = 'nama', string $orderBy = 'id ASC'): array
    {
        $rows = Database::fetchAll(
            'SELECT `' . static::$primaryKey . '` AS id, `' . $labelColumn . '` AS label FROM `'
            . static::$table . '` ORDER BY ' . $orderBy
        );

        $options = [];

        foreach ($rows as $row) {
            $options[(string) $row['id']] = $row['label'];
        }

        return $options;
    }
}
