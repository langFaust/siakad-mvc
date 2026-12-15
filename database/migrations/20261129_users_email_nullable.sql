-- Email hanya wajib untuk akun admin. Akun guru dan siswa menggunakan
-- NIP/kode_guru atau NIS sebagai identitas login dan boleh tanpa email.

ALTER TABLE `users`
    MODIFY COLUMN `email` VARCHAR(255) NULL DEFAULT NULL;

UPDATE `users`
SET `email` = NULL
WHERE `role` IN ('guru', 'siswa');
