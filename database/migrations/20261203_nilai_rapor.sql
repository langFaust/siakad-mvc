-- Tambah nilai rapor secara aditif tanpa mengubah data komponen nilai yang sudah ada.
ALTER TABLE `nilai`
    ADD COLUMN `nilai_rapor` DECIMAL(5,2) NULL DEFAULT NULL AFTER `nilai_uas`;
