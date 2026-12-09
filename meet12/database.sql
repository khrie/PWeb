CREATE DATABASE IF NOT EXISTS `ppdb_banua_12`;
USE `ppdb_banua_12`;

CREATE TABLE IF NOT EXISTS `users` (
    `id_user` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `pendaftar_ppdb` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nisn` VARCHAR(20) NOT NULL,
    `nama` VARCHAR(100) NOT NULL,
    `jenis_kelamin` VARCHAR(20) NOT NULL,
    `sekolah_asal` VARCHAR(100) NOT NULL,
    `jurusan` VARCHAR(20) NOT NULL,
    `nilai_rata` DECIMAL(5,2) NOT NULL,
    `alamat` VARCHAR(255) NOT NULL,
    `foto` VARCHAR(255) NOT NULL,
    `status_seleksi` VARCHAR(20) NOT NULL DEFAULT 'Menunggu',
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_nisn` (`nisn`)
) ENGINE=InnoDB;

INSERT INTO `users` (`username`, `password`, `nama_lengkap`)
SELECT 'admin', '$2y$10$utFcxuC./h6akDVOS9j1be07Yhiwya/vx5v2QIXLB25mh0GCdorRe', 'Panitia PPDB'
WHERE NOT EXISTS (SELECT 1 FROM `users` WHERE `username` = 'admin');

INSERT INTO `pendaftar_ppdb` (`nisn`, `nama`, `jenis_kelamin`, `sekolah_asal`, `jurusan`, `nilai_rata`, `alamat`, `foto`, `status_seleksi`)
SELECT '0091234501', 'Ahmad Fauzan', 'Laki-laki', 'SMPN 1 Banjarbaru', 'IPA', 88.50, 'Jl. A. Yani Km 33, Banjarbaru', 'assets/default-laki.png', 'Diterima'
WHERE NOT EXISTS (SELECT 1 FROM `pendaftar_ppdb`);

INSERT INTO `pendaftar_ppdb` (`nisn`, `nama`, `jenis_kelamin`, `sekolah_asal`, `jurusan`, `nilai_rata`, `alamat`, `foto`, `status_seleksi`)
SELECT '0091234502', 'Siti Aisyah', 'Perempuan', 'MTsN 2 Martapura', 'IPS', 84.75, 'Jl. Pendidikan No. 12, Martapura', 'assets/default-perempuan.png', 'Menunggu'
WHERE (SELECT COUNT(*) FROM `pendaftar_ppdb`) = 1;
