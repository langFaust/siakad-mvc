<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit('Not found');
}

define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', '');

require_once ROOT_PATH . '/core/helpers.php';
require_once ROOT_PATH . '/core/Database.php';
require_once ROOT_PATH . '/core/Model.php';
require_once ROOT_PATH . '/core/Paginator.php';

foreach (glob(ROOT_PATH . '/models/*.php') ?: [] as $modelFile) {
    require_once $modelFile;
}

$createdGuru = 0;
$createdSiswa = 0;

Database::beginTransaction();

try {
    $gurus = Database::fetchAll('SELECT * FROM guru ORDER BY kode_guru ASC');
    foreach ($gurus as $guru) {
        if (User::findByKodeGuru((string) $guru['kode_guru']) === null) {
            User::createForGuru($guru);
            $createdGuru++;
        }
    }

    $siswa = Database::fetchAll('SELECT * FROM siswa ORDER BY nis ASC');
    foreach ($siswa as $student) {
        if (User::findByNis((string) $student['nis']) === null) {
            User::createForSiswa($student);
            $createdSiswa++;
        }
    }

    Database::commit();
    echo "Akun guru dibuat: {$createdGuru}\n";
    echo "Akun siswa dibuat: {$createdSiswa}\n";
} catch (\Throwable $exception) {
    if (Database::connection()->inTransaction()) {
        Database::rollBack();
    }

    fwrite(STDERR, "Backfill akun gagal: " . $exception->getMessage() . PHP_EOL);
    exit(1);
}
