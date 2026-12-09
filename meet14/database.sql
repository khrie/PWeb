CREATE DATABASE IF NOT EXISTS `tutorial`;
USE `tutorial`;

CREATE TABLE IF NOT EXISTS `mahasiswa` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nim` VARCHAR(20) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `tanggal_lahir` DATE NOT NULL,
    `no_hp` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_nim` (`nim`)
) ENGINE=InnoDB;

INSERT INTO `mahasiswa` (`nim`, `nama_lengkap`, `tanggal_lahir`, `no_hp`)
SELECT '24250101', 'Ahmad Rizki Pratama', '2009-04-12', '081234567801'
WHERE NOT EXISTS (SELECT 1 FROM `mahasiswa` WHERE `nim` = '24250101');

INSERT INTO `mahasiswa` (`nim`, `nama_lengkap`, `tanggal_lahir`, `no_hp`)
SELECT '24250102', 'Alya Putri Salsabila', '2009-07-23', '081234567802'
WHERE NOT EXISTS (SELECT 1 FROM `mahasiswa` WHERE `nim` = '24250102');

INSERT INTO `mahasiswa` (`nim`, `nama_lengkap`, `tanggal_lahir`, `no_hp`)
SELECT '24250103', 'Bagas Dwi Saputra', '2009-02-05', '081234567803'
WHERE NOT EXISTS (SELECT 1 FROM `mahasiswa` WHERE `nim` = '24250103');

INSERT INTO `mahasiswa` (`nim`, `nama_lengkap`, `tanggal_lahir`, `no_hp`)
SELECT '24250104', 'Dina Permata Sari', '2009-11-18', '081234567804'
WHERE NOT EXISTS (SELECT 1 FROM `mahasiswa` WHERE `nim` = '24250104');

INSERT INTO `mahasiswa` (`nim`, `nama_lengkap`, `tanggal_lahir`, `no_hp`)
SELECT '24250105', 'Fajar Ramadhan', '2009-09-09', '081234567805'
WHERE NOT EXISTS (SELECT 1 FROM `mahasiswa` WHERE `nim` = '24250105');
