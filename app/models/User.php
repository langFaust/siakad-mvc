<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static string $primaryKey = 'id';
    protected static array $fillable = [
        'name', 'email', 'password', 'role', 'kode_guru', 'nis',
    ];

    public static function findByEmail(string $email): ?array
    {
        return Database::fetch(
            'SELECT * FROM users WHERE email = ? AND role = \'admin\' LIMIT 1',
            [$email]
        );
    }

    /**
     * Cari akun berdasarkan email admin, NIP guru, atau NIS siswa.
     */
    public static function findByIdentifier(string $identifier): ?array
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return Database::fetch(
                'SELECT * FROM users WHERE email = ? AND role = \'admin\' LIMIT 1',
                [$identifier]
            );
        }

        $guru = Database::fetch(
             'SELECT u.* FROM users u
             INNER JOIN guru g ON g.kode_guru = u.kode_guru
             WHERE u.role = \'guru\'
               AND LEFT(g.nip, 8) = ?
             LIMIT 1',
            [$identifier]
        );

        if ($guru !== null) {
            return $guru;
        }

        return Database::fetch(
            'SELECT * FROM users WHERE nis = ? AND role = \'siswa\' LIMIT 1',
            [$identifier]
        );
    }

    public static function isValidGuruSiswaIdentifier(string $identifier): bool
    {
        $identifier = trim($identifier);

        return $identifier !== ''
            && mb_strlen($identifier) <= 20
            && preg_match('/^[A-Za-z0-9._-]+$/', $identifier) === 1;
    }

    public static function createForGuru(array $guru): string|int
    {
        $kodeGuru = (string) $guru['kode_guru'];
        if (self::findByKodeGuru($kodeGuru) !== null) {
            throw new \RuntimeException('Guru sudah memiliki akun login.');
        }

        return self::create([
            'name' => $guru['nama_guru'],
            'email' => null,
            'password' => password_hash((string) $guru['tanggal_lahir'], PASSWORD_DEFAULT),
            'role' => 'guru',
            'kode_guru' => $kodeGuru,
            'nis' => null,
        ]);
    }

    public static function createForSiswa(array $siswa): string|int
    {
        $nis = (string) $siswa['nis'];
        if (self::findByNis($nis) !== null) {
            throw new \RuntimeException('Siswa sudah memiliki akun login.');
        }

        return self::create([
            'name' => $siswa['nama'],
            'email' => null,
            'password' => password_hash((string) $siswa['tanggal_lahir'], PASSWORD_DEFAULT),
            'role' => 'siswa',
            'kode_guru' => null,
            'nis' => $nis,
        ]);
    }

    public static function syncGuru(string $kodeGuru, string $name): void
    {
        Database::execute(
            'UPDATE users SET name = ? WHERE kode_guru = ? AND role = \'guru\'',
            [$name, $kodeGuru]
        );
    }

    public static function syncSiswa(string $nis, string $name): void
    {
        Database::execute(
            'UPDATE users SET name = ? WHERE nis = ? AND role = \'siswa\'',
            [$name, $nis]
        );
    }

    public static function updatePasswordForUser(int $id, string $password): bool
    {
        return Database::execute(
            'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $id]
        );
    }

    public static function findByKodeGuru(string $kodeGuru, ?int $ignoreId = null): ?array
    {
        $sql = 'SELECT * FROM users WHERE kode_guru = ?';
        $params = [$kodeGuru];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        return Database::fetch($sql . ' LIMIT 1', $params);
    }

    public static function findByNis(string $nis, ?int $ignoreId = null): ?array
    {
        $sql = 'SELECT * FROM users WHERE nis = ?';
        $params = [$nis];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        return Database::fetch($sql . ' LIMIT 1', $params);
    }

    public static function withRelations(): array
    {
        return Database::fetchAll(
            'SELECT u.*, g.nama_guru, LEFT(g.nip, 8) AS nip_login, s.nama AS nama_siswa
             FROM users u
             LEFT JOIN guru g ON g.kode_guru = u.kode_guru
             LEFT JOIN siswa s ON s.nis = u.nis
             ORDER BY FIELD(u.role, \'admin\', \'guru\', \'siswa\'), u.name ASC'
        );
    }

    public static function search(?string $keyword, int $page = 0, int $perPage = 15): array|\App\Core\Paginator
    {
        $keyword = trim((string) $keyword);
        $from = ' FROM users u
             LEFT JOIN guru g ON g.kode_guru = u.kode_guru
             LEFT JOIN siswa s ON s.nis = u.nis';
        $where = '';
        $params = [];

        if ($keyword !== '') {
            $where = ' WHERE u.name LIKE ? OR u.email LIKE ? OR u.kode_guru LIKE ? OR g.nip LIKE ? OR u.nis LIKE ? OR u.role LIKE ? OR g.nama_guru LIKE ? OR s.nama LIKE ?';
            $like = '%' . $keyword . '%';
            $params = [$like, $like, $like, $like, $like, $like, $like, $like];
        }

        $select = 'SELECT u.*, g.nama_guru, LEFT(g.nip, 8) AS nip_login, s.nama AS nama_siswa';
        $order = " ORDER BY FIELD(u.role, 'admin', 'guru', 'siswa'), u.name ASC";

        if ($page > 0 && $perPage > 0) {
            return \App\Core\Paginator::fromQuery(
                'SELECT COUNT(*) AS total' . $from . $where,
                $select . $from . $where . $order,
                $params,
                $page,
                $perPage,
            );
        }

        return Database::fetchAll($select . $from . $where . $order, $params);
    }

    public static function updatePassword(int $id, string $password): bool
    {
        return Database::execute(
            'UPDATE users SET password = ?, updated_at = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $id]
        );
    }
}
