<?php

declare(strict_types=1);

class PengaturanNilai
{
    public static function current(): array
    {
        $row = Database::fetch(
            'SELECT bobot_tugas, bobot_uts, bobot_uas
             FROM pengaturan_nilai WHERE id = 1 LIMIT 1'
        );

        return [
            'tugas' => (float) ($row['bobot_tugas'] ?? 30),
            'uts'   => (float) ($row['bobot_uts'] ?? 30),
            'uas'   => (float) ($row['bobot_uas'] ?? 40),
        ];
    }

    public static function update(float $tugas, float $uts, float $uas): void
    {
        Database::execute(
            'INSERT INTO pengaturan_nilai (id, bobot_tugas, bobot_uts, bobot_uas, updated_at)
             VALUES (1, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                bobot_tugas = VALUES(bobot_tugas),
                bobot_uts = VALUES(bobot_uts),
                bobot_uas = VALUES(bobot_uas),
                updated_at = VALUES(updated_at)',
            [$tugas, $uts, $uas, date('Y-m-d H:i:s')]
        );
    }
}
