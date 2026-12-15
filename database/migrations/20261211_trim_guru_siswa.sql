-- 20261211_trim_guru_siswa.sql
-- Migrasi data: menyisakan 5 guru dan 10 siswa.
--
-- Guru yang dipertahankan:
--   AHF, BAP, BUS, NUH, SIA
--   (AHF, BUS, dan SIA adalah wali kelas; semua kelas tetap dipertahankan)
--
-- Guru yang dihapus:
--   DEK, RIM, RUH, SRW
--
-- Siswa yang dipertahankan (4 kelas 10, 3 kelas 11, 3 kelas 12):
--   2024001, 2024002, 2024003, 2024004,
--   2024009, 2024010, 2024011,
--   2024017, 2024018, 2024019
--
-- Catatan: penghapusan guru dan siswa akan mengikuti ON DELETE CASCADE yang
-- sedang aktif, sehingga akun users, jadwal, tugas, nilai, nilai_tugas, dan
-- absensi milik baris yang dihapus ikut terhapus.

DELETE FROM `guru`
WHERE `kode_guru` IN ('DEK', 'RIM', 'RUH', 'SRW');

DELETE FROM `siswa`
WHERE `nis` IN (
    '2024005', '2024006', '2024007', '2024008',
    '2024012', '2024013', '2024014', '2024015', '2024016',
    '2024020', '2024021', '2024022', '2024023', '2024024', '2024025'
);
