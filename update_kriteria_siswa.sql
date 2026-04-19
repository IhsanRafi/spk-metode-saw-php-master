-- Update kriteria SPK siswa tanpa import ulang database
-- Jalankan file ini di phpMyAdmin pada database spksaw

START TRANSACTION;

-- Hapus relasi nilai dan bobot lama supaya tidak konflik
DELETE FROM nilai_siswa;
DELETE FROM bobot_kriteria;
DELETE FROM nilai_kriteria;
DELETE FROM kriteria;

-- Reset auto increment
ALTER TABLE kriteria AUTO_INCREMENT = 1;
ALTER TABLE nilai_kriteria AUTO_INCREMENT = 1;
ALTER TABLE bobot_kriteria AUTO_INCREMENT = 1;

-- Kriteria baru
INSERT INTO kriteria (id_kriteria, namaKriteria, sifat) VALUES
(1, 'Nilai Akademik', 'Benefit'),
(2, 'Kehadiran', 'Benefit'),
(3, 'Kedisiplinan', 'Benefit'),
(4, 'Jumlah Pelanggaran Ketertiban', 'Cost');

-- Sub-kriteria baru
INSERT INTO nilai_kriteria (id_nilaikriteria, id_kriteria, nilai, keterangan) VALUES
-- Nilai Akademik
(1, 1, 0.25, '50 - 60'),
(2, 1, 0.5, '61 - 75'),
(3, 1, 0.75, '76 - 85'),
(4, 1, 1, '86 - 100'),
-- Kehadiran
(5, 2, 0.25, '< 75%'),
(6, 2, 0.5, '75% - 84%'),
(7, 2, 0.75, '85% - 94%'),
(8, 2, 1, '95% - 100%'),
-- Kedisiplinan
(9, 3, 0.25, 'Kurang Disiplin'),
(10, 3, 0.5, 'Cukup Disiplin'),
(11, 3, 0.75, 'Disiplin'),
(12, 3, 1, 'Sangat Disiplin'),
-- Jumlah Pelanggaran Ketertiban (Cost)
(13, 4, 0.25, '0 Pelanggaran'),
(14, 4, 0.5, '1 - 2 Pelanggaran'),
(15, 4, 0.75, '3 - 4 Pelanggaran'),
(16, 4, 1, '5 Pelanggaran atau Lebih');

-- Bobot default untuk kelas id 1 (total 1.00)
INSERT INTO bobot_kriteria (id_bobotkriteria, id_kelas, id_kriteria, bobot) VALUES
(1, 1, 1, 0.30),
(2, 1, 2, 0.25),
(3, 1, 3, 0.25),
(4, 1, 4, 0.20);

COMMIT;
