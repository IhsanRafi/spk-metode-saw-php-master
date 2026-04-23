-- ===================================
-- Setup Database SPK SAW - Siswa Terbaik
-- ===================================

-- Tabel User
CREATE TABLE IF NOT EXISTS `user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_user` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert user default (username: admin, password: admin123)
INSERT INTO `user` (`username`, `password`, `nama_user`) VALUES 
('admin', MD5('admin123'), 'Administrator') 
ON DUPLICATE KEY UPDATE `username`=VALUES(`username`);

-- Tabel Kelas
CREATE TABLE IF NOT EXISTS `kelas` (
  `id_kelas` int(11) NOT NULL AUTO_INCREMENT,
  `namaKelas` varchar(50) NOT NULL UNIQUE,
  PRIMARY KEY (`id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS `siswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `namaSiswa` varchar(100) NOT NULL,
  `nisn` varchar(20) UNIQUE,
  PRIMARY KEY (`id_siswa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Kriteria
CREATE TABLE IF NOT EXISTS `kriteria` (
  `id_kriteria` int(11) NOT NULL AUTO_INCREMENT,
  `namaKriteria` varchar(100) NOT NULL,
  `sifat` enum('Benefit','Cost') NOT NULL,
  PRIMARY KEY (`id_kriteria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Nilai Kriteria (Sub Kriteria)
CREATE TABLE IF NOT EXISTS `nilai_kriteria` (
  `id_nilaikriteria` int(11) NOT NULL AUTO_INCREMENT,
  `id_kriteria` int(11) NOT NULL,
  `nilai` decimal(3,2) NOT NULL,
  `keterangan` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_nilaikriteria`),
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria`(`id_kriteria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Bobot Kriteria
CREATE TABLE IF NOT EXISTS `bobot_kriteria` (
  `id_bobot` int(11) NOT NULL AUTO_INCREMENT,
  `id_kelas` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `bobot` decimal(5,3) NOT NULL,
  PRIMARY KEY (`id_bobot`),
  FOREIGN KEY (`id_kelas`) REFERENCES `kelas`(`id_kelas`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria`(`id_kriteria`) ON DELETE CASCADE,
  UNIQUE KEY `unique_bobot` (`id_kelas`, `id_kriteria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Nilai Siswa
CREATE TABLE IF NOT EXISTS `nilai_siswa` (
  `id_nilaisisiswa` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `id_nilaikriteria` int(11) NOT NULL,
  PRIMARY KEY (`id_nilaisisiswa`),
  FOREIGN KEY (`id_siswa`) REFERENCES `siswa`(`id_siswa`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kelas`) REFERENCES `kelas`(`id_kelas`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria`(`id_kriteria`) ON DELETE CASCADE,
  FOREIGN KEY (`id_nilaikriteria`) REFERENCES `nilai_kriteria`(`id_nilaikriteria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Hasil Penilaian
CREATE TABLE IF NOT EXISTS `hasil` (
  `id_hasil` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` int(11) NOT NULL,
  `id_kelas` int(11) NOT NULL,
  `hasil` decimal(10,5) DEFAULT NULL,
  PRIMARY KEY (`id_hasil`),
  FOREIGN KEY (`id_siswa`) REFERENCES `siswa`(`id_siswa`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kelas`) REFERENCES `kelas`(`id_kelas`) ON DELETE CASCADE,
  UNIQUE KEY `unique_hasil` (`id_siswa`, `id_kelas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===================================
-- Insert Data Awal Kriteria
-- ===================================
INSERT INTO `kriteria` (`namaKriteria`, `sifat`) VALUES 
('Nilai Akademik', 'Benefit'),
('Kehadiran', 'Benefit'),
('Kedisiplinan', 'Benefit'),
('Jumlah Pelanggaran Ketertiban', 'Cost')
ON DUPLICATE KEY UPDATE `namaKriteria`=VALUES(`namaKriteria`);

-- ===================================
-- Insert Data Awal Nilai Kriteria (Sub Kriteria)
-- ===================================

-- Nilai Akademik (Benefit) - Range 50-100
INSERT INTO `nilai_kriteria` (`id_kriteria`, `nilai`, `keterangan`) VALUES 
(1, 0.25, '50-60'),
(1, 0.50, '61-75'),
(1, 0.75, '76-85'),
(1, 1.00, '86-100')
ON DUPLICATE KEY UPDATE `keterangan`=VALUES(`keterangan`);

-- Kehadiran (Benefit) - Persentase
INSERT INTO `nilai_kriteria` (`id_kriteria`, `nilai`, `keterangan`) VALUES 
(2, 0.25, '< 75%'),
(2, 0.50, '75-84%'),
(2, 0.75, '85-94%'),
(2, 1.00, '95-100%')
ON DUPLICATE KEY UPDATE `keterangan`=VALUES(`keterangan`);

-- Kedisiplinan (Benefit)
INSERT INTO `nilai_kriteria` (`id_kriteria`, `nilai`, `keterangan`) VALUES 
(3, 0.25, 'Kurang Disiplin'),
(3, 0.50, 'Cukup Disiplin'),
(3, 0.75, 'Disiplin'),
(3, 1.00, 'Sangat Disiplin')
ON DUPLICATE KEY UPDATE `keterangan`=VALUES(`keterangan`);

-- Jumlah Pelanggaran (Cost) - Semakin sedikit semakin baik
INSERT INTO `nilai_kriteria` (`id_kriteria`, `nilai`, `keterangan`) VALUES 
(4, 0.25, '0 Pelanggaran'),
(4, 0.50, '1-2 Pelanggaran'),
(4, 0.75, '3-4 Pelanggaran'),
(4, 1.00, '5+ Pelanggaran')
ON DUPLICATE KEY UPDATE `keterangan`=VALUES(`keterangan`);

-- ===================================
-- Insert Data Awal Kelas (Contoh)
-- ===================================
INSERT INTO `kelas` (`namaKelas`) VALUES 
('X-A'),
('X-B'),
('XI-A'),
('XI-B'),
('XII-A'),
('XII-B')
ON DUPLICATE KEY UPDATE `namaKelas`=VALUES(`namaKelas`);

-- ===================================
-- Insert Data Awal Siswa (Contoh)
-- ===================================
INSERT INTO `siswa` (`namaSiswa`, `nisn`) VALUES 
('Ahmad Rizki', '1001001001'),
('Budi Santoso', '1001001002'),
('Citra Dewi', '1001001003'),
('Dina Putri', '1001001004'),
('Eka Putra', '1001001005')
ON DUPLICATE KEY UPDATE `namaSiswa`=VALUES(`namaSiswa`);

-- ===================================
-- Insert Data Awal Bobot Kriteria (Contoh untuk X-A)
-- ===================================
INSERT INTO `bobot_kriteria` (`id_kelas`, `id_kriteria`, `bobot`) VALUES 
(1, 1, 0.30),
(1, 2, 0.25),
(1, 3, 0.25),
(1, 4, 0.20)
ON DUPLICATE KEY UPDATE `bobot`=VALUES(`bobot`);

-- Tabel legacy untuk kompatibilitas (jika diperlukan)
CREATE TABLE IF NOT EXISTS `jenis_barang` (
  `id_jenisbarang` int(11) NOT NULL AUTO_INCREMENT,
  `namaJenisBarang` varchar(50) NOT NULL,
  `namaBarang` varchar(50),
  PRIMARY KEY (`id_jenisbarang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `supplier` (
  `id_supplier` int(11) NOT NULL AUTO_INCREMENT,
  `namaSupplier` varchar(100) NOT NULL,
  PRIMARY KEY (`id_supplier`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `nilai_supplier` (
  `id_nilaisupplier` int(11) NOT NULL AUTO_INCREMENT,
  `id_supplier` int(11) NOT NULL,
  `id_jenisbarang` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `id_nilaikriteria` int(11) NOT NULL,
  PRIMARY KEY (`id_nilaisupplier`),
  FOREIGN KEY (`id_supplier`) REFERENCES `supplier`(`id_supplier`) ON DELETE CASCADE,
  FOREIGN KEY (`id_jenisbarang`) REFERENCES `jenis_barang`(`id_jenisbarang`) ON DELETE CASCADE,
  FOREIGN KEY (`id_kriteria`) REFERENCES `kriteria`(`id_kriteria`) ON DELETE CASCADE,
  FOREIGN KEY (`id_nilaikriteria`) REFERENCES `nilai_kriteria`(`id_nilaikriteria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ===================================
-- Database Setup Selesai
-- ===================================
