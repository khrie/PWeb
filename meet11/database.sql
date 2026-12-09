CREATE DATABASE IF NOT EXISTS `laundrycrafty`;
USE `laundrycrafty`;

CREATE TABLE IF NOT EXISTS `user` (
    `id_user` INT NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'kasir') NOT NULL DEFAULT 'kasir',
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `pelanggan` (
    `id_pelanggan` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `alamat` VARCHAR(255) NOT NULL,
    `no_hp` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`id_pelanggan`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `layanan` (
    `id_layanan` INT NOT NULL AUTO_INCREMENT,
    `nama_layanan` VARCHAR(50) NOT NULL,
    `harga_per_kg` INT NOT NULL,
    PRIMARY KEY (`id_layanan`)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `transaksi` (
    `id_transaksi` INT NOT NULL AUTO_INCREMENT,
    `id_pelanggan` INT NOT NULL,
    `id_layanan` INT NOT NULL,
    `tanggal_masuk` DATE NOT NULL,
    `tanggal_selesai` DATE NOT NULL,
    `berat` DECIMAL(6,2) NOT NULL,
    `total_harga` INT NOT NULL,
    `status` ENUM('Proses', 'Selesai', 'Sudah Diambil') NOT NULL DEFAULT 'Proses',
    PRIMARY KEY (`id_transaksi`),
    KEY `idx_pelanggan` (`id_pelanggan`),
    KEY `idx_layanan` (`id_layanan`),
    CONSTRAINT `fk_transaksi_pelanggan` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id_pelanggan`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_transaksi_layanan` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO `user` (`username`, `password`, `role`)
SELECT 'admin', '$2y$10$utFcxuC./h6akDVOS9j1be07Yhiwya/vx5v2QIXLB25mh0GCdorRe', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM `user` WHERE `username` = 'admin');

INSERT INTO `user` (`username`, `password`, `role`)
SELECT 'kasir', '$2y$10$ewxd9AXNr0f3DV/6lCA7BeJdUvqYTppR15LvEUlRL6if/XWL4IlCa', 'kasir'
WHERE NOT EXISTS (SELECT 1 FROM `user` WHERE `username` = 'kasir');

INSERT INTO `layanan` (`nama_layanan`, `harga_per_kg`)
SELECT 'Cuci Kering', 6000
WHERE NOT EXISTS (SELECT 1 FROM `layanan`);

INSERT INTO `layanan` (`nama_layanan`, `harga_per_kg`)
SELECT 'Cuci Setrika', 8000
WHERE (SELECT COUNT(*) FROM `layanan`) = 1;

INSERT INTO `layanan` (`nama_layanan`, `harga_per_kg`)
SELECT 'Express', 12000
WHERE (SELECT COUNT(*) FROM `layanan`) = 2;

INSERT INTO `pelanggan` (`nama`, `alamat`, `no_hp`)
SELECT 'Budi Santoso', 'Jl. Ahmad Yani No. 15, Surabaya', '081234567890'
WHERE NOT EXISTS (SELECT 1 FROM `pelanggan`);

INSERT INTO `pelanggan` (`nama`, `alamat`, `no_hp`)
SELECT 'Siti Aminah', 'Jl. Keputih Tegal No. 8, Surabaya', '081398765432'
WHERE (SELECT COUNT(*) FROM `pelanggan`) = 1;

INSERT INTO `pelanggan` (`nama`, `alamat`, `no_hp`)
SELECT 'Andi Wijaya', 'Jl. Mulyosari No. 22, Surabaya', '085611223344'
WHERE (SELECT COUNT(*) FROM `pelanggan`) = 2;

INSERT INTO `transaksi` (`id_pelanggan`, `id_layanan`, `tanggal_masuk`, `tanggal_selesai`, `berat`, `total_harga`, `status`)
SELECT 1, 2, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 3.50, 28000, 'Proses'
WHERE NOT EXISTS (SELECT 1 FROM `transaksi`);

INSERT INTO `transaksi` (`id_pelanggan`, `id_layanan`, `tanggal_masuk`, `tanggal_selesai`, `berat`, `total_harga`, `status`)
SELECT 2, 3, DATE_SUB(CURDATE(), INTERVAL 1 DAY), CURDATE(), 2.00, 24000, 'Selesai'
WHERE (SELECT COUNT(*) FROM `transaksi`) = 1;

INSERT INTO `transaksi` (`id_pelanggan`, `id_layanan`, `tanggal_masuk`, `tanggal_selesai`, `berat`, `total_harga`, `status`)
SELECT 3, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 5.00, 30000, 'Sudah Diambil'
WHERE (SELECT COUNT(*) FROM `transaksi`) = 2;

INSERT INTO `transaksi` (`id_pelanggan`, `id_layanan`, `tanggal_masuk`, `tanggal_selesai`, `berat`, `total_harga`, `status`)
SELECT 1, 1, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 4.00, 24000, 'Sudah Diambil'
WHERE (SELECT COUNT(*) FROM `transaksi`) = 3;
