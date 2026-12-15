
CREATE DATABASE IF NOT EXISTS `siakad_mvc`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `siakad_mvc`;

SET NAMES utf8mb4;
    SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `pengaturan_nilai`;
DROP TABLE IF EXISTS `nilai_tugas`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `absensi`;
DROP TABLE IF EXISTS `tugas`;
DROP TABLE IF EXISTS `nilai`;
DROP TABLE IF EXISTS `jadwal`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `kelas`;
DROP TABLE IF EXISTS `mata_pelajaran`;
DROP TABLE IF EXISTS `tahun_ajaran`;
DROP TABLE IF EXISTS `semester`;
DROP TABLE IF EXISTS `guru`;
DROP TABLE IF EXISTS `jurusan`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `jurusan` (
    `kode_jurusan` VARCHAR(20) NOT NULL,
    `nama_jurusan` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`kode_jurusan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `guru` (
    `kode_guru` VARCHAR(20) NOT NULL UNIQUE,
    `nama_guru` VARCHAR(255) NOT NULL,
    `nip` VARCHAR(255) NOT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    PRIMARY KEY (`kode_guru`),
    UNIQUE KEY `guru_nip_unique` (`nip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `kelas` (
    `kode_kelas` VARCHAR(20) NOT NULL,
    `nama_kelas` VARCHAR(255) NOT NULL,
    `tingkat` VARCHAR(255) NOT NULL,
    `kode_jurusan` VARCHAR(20) NOT NULL,
    `kode_guru` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`kode_kelas`),
    KEY `kelas_kode_jurusan_foreign` (`kode_jurusan`),
    KEY `kelas_kode_guru_foreign` (`kode_guru`),
    CONSTRAINT `kelas_kode_jurusan_foreign` FOREIGN KEY (`kode_jurusan`) REFERENCES `jurusan` (`kode_jurusan`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `kelas_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `siswa` (
    `nis` VARCHAR(17) NOT NULL,
    `nama` VARCHAR(255) NOT NULL,
    `nisn` VARCHAR(10) NOT NULL,
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    `alamat` TEXT NOT NULL,
    `kode_kelas` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`nis`),
    UNIQUE KEY `siswa_nisn_unique` (`nisn`),
    KEY `siswa_kode_kelas_foreign` (`kode_kelas`),
    CONSTRAINT `siswa_kode_kelas_foreign` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode_kelas`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `mata_pelajaran` (
    `kode_mapel` VARCHAR(20) NOT NULL,
    `nama_mapel` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`kode_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `semester` (
    `kode_semester` VARCHAR(20) NOT NULL,
    `nama_semester` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`kode_semester`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tahun_ajaran` (
    `kode_tahun_ajaran` VARCHAR(20) NOT NULL,
    `tahun_mulai` VARCHAR(255) NOT NULL,
    `tahun_selesai` VARCHAR(255) NOT NULL,
    PRIMARY KEY (`kode_tahun_ajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jadwal` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_mapel` VARCHAR(20) NOT NULL,
    `kode_guru` VARCHAR(20) NOT NULL,
    `kode_kelas` VARCHAR(20) NOT NULL,
    `kode_semester` VARCHAR(20) NULL DEFAULT NULL,
    `kode_tahun_ajaran` VARCHAR(20) NOT NULL,
    `hari` ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat') NOT NULL DEFAULT 'Senin',
    `jam_masuk` TIME NOT NULL,
    `jam_keluar` TIME NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `jadwal_hari_index` (`hari`),
    KEY `jadwal_kode_mapel_foreign` (`kode_mapel`),
    KEY `jadwal_kode_guru_foreign` (`kode_guru`),
    KEY `jadwal_kode_kelas_foreign` (`kode_kelas`),
    KEY `jadwal_kode_semester_foreign` (`kode_semester`),
    KEY `jadwal_kode_tahun_ajaran_foreign` (`kode_tahun_ajaran`),
    CONSTRAINT `jadwal_kode_mapel_foreign` FOREIGN KEY (`kode_mapel`) REFERENCES `mata_pelajaran` (`kode_mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_kelas_foreign` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_semester_foreign` FOREIGN KEY (`kode_semester`) REFERENCES `semester` (`kode_semester`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `jadwal_kode_tahun_ajaran_foreign` FOREIGN KEY (`kode_tahun_ajaran`) REFERENCES `tahun_ajaran` (`kode_tahun_ajaran`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `nilai` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nis` VARCHAR(17) NOT NULL,
    `kode_mapel` VARCHAR(20) NOT NULL,
    `kode_semester` VARCHAR(20) NOT NULL,
    `kode_tahun_ajaran` VARCHAR(20) NOT NULL,
    `nilai_tugas` DECIMAL(5,2) NULL DEFAULT NULL,
    `nilai_uts` DECIMAL(5,2) NULL DEFAULT NULL,
    `nilai_uas` DECIMAL(5,2) NULL DEFAULT NULL,
    `nilai_rapor` DECIMAL(5,2) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `nilai_unik` (`nis`, `kode_mapel`, `kode_semester`, `kode_tahun_ajaran`),
    KEY `nilai_kode_mapel_foreign` (`kode_mapel`),
    KEY `nilai_kode_semester_foreign` (`kode_semester`),
    KEY `nilai_kode_tahun_ajaran_foreign` (`kode_tahun_ajaran`),
    CONSTRAINT `nilai_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_kode_mapel_foreign` FOREIGN KEY (`kode_mapel`) REFERENCES `mata_pelajaran` (`kode_mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_kode_semester_foreign` FOREIGN KEY (`kode_semester`) REFERENCES `semester` (`kode_semester`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_kode_tahun_ajaran_foreign` FOREIGN KEY (`kode_tahun_ajaran`) REFERENCES `tahun_ajaran` (`kode_tahun_ajaran`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `tugas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kode_mapel` VARCHAR(20) NOT NULL,
    `kode_kelas` VARCHAR(20) NOT NULL,
    `kode_guru` VARCHAR(20) NOT NULL,
    `kode_semester` VARCHAR(20) NULL DEFAULT NULL,
    `kode_tahun_ajaran` VARCHAR(20) NULL DEFAULT NULL,
    `judul` VARCHAR(255) NOT NULL,
    `deskripsi` TEXT NULL DEFAULT NULL,
    `tanggal_diberikan` DATE NOT NULL,
    `tenggat` DATE NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `tugas_kode_mapel_foreign` (`kode_mapel`),
    KEY `tugas_kode_kelas_foreign` (`kode_kelas`),
    KEY `tugas_kode_guru_foreign` (`kode_guru`),
    KEY `tugas_kode_semester_foreign` (`kode_semester`),
    KEY `tugas_kode_tahun_ajaran_foreign` (`kode_tahun_ajaran`),
    CONSTRAINT `tugas_kode_mapel_foreign` FOREIGN KEY (`kode_mapel`) REFERENCES `mata_pelajaran` (`kode_mapel`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tugas_kode_kelas_foreign` FOREIGN KEY (`kode_kelas`) REFERENCES `kelas` (`kode_kelas`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tugas_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tugas_kode_semester_foreign` FOREIGN KEY (`kode_semester`) REFERENCES `semester` (`kode_semester`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `tugas_kode_tahun_ajaran_foreign` FOREIGN KEY (`kode_tahun_ajaran`) REFERENCES `tahun_ajaran` (`kode_tahun_ajaran`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `nilai_tugas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tugas_id` BIGINT UNSIGNED NOT NULL,
    `nis` VARCHAR(17) NOT NULL,
    `nilai` DECIMAL(5,2) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `nilai_tugas_unik` (`tugas_id`, `nis`),
    KEY `nilai_tugas_nis_foreign` (`nis`),
    CONSTRAINT `nilai_tugas_tugas_id_foreign` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `nilai_tugas_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `pengaturan_nilai` (
    `id` TINYINT UNSIGNED NOT NULL,
    `bobot_tugas` DECIMAL(5,2) NOT NULL DEFAULT 30.00,
    `bobot_uts` DECIMAL(5,2) NOT NULL DEFAULT 30.00,
    `bobot_uas` DECIMAL(5,2) NOT NULL DEFAULT 40.00,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO `pengaturan_nilai` (`id`, `bobot_tugas`, `bobot_uts`, `bobot_uas`)
VALUES (1, 30.00, 30.00, 40.00);
CREATE TABLE `absensi` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `jadwal_id` BIGINT UNSIGNED NOT NULL,
    `nis` VARCHAR(17) NOT NULL,
    `tanggal` DATE NOT NULL,
    `status` ENUM('Hadir', 'Izin', 'Sakit', 'Alpa') NOT NULL DEFAULT 'Hadir',
    `keterangan` VARCHAR(255) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `absensi_unik` (`jadwal_id`, `nis`, `tanggal`),
    KEY `absensi_nis_foreign` (`nis`),
    KEY `absensi_tanggal_index` (`tanggal`),
    CONSTRAINT `absensi_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `absensi_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NULL DEFAULT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'guru', 'siswa') NOT NULL DEFAULT 'admin',
    `kode_guru` VARCHAR(20) NULL DEFAULT NULL,
    `nis` VARCHAR(17) NULL DEFAULT NULL,
    `remember_token` VARCHAR(100) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    UNIQUE KEY `users_kode_guru_unique` (`kode_guru`),
    UNIQUE KEY `users_nis_unique` (`nis`),
    CONSTRAINT `users_kode_guru_foreign` FOREIGN KEY (`kode_guru`) REFERENCES `guru` (`kode_guru`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `users_nis_foreign` FOREIGN KEY (`nis`) REFERENCES `siswa` (`nis`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
