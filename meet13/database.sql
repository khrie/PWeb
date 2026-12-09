CREATE DATABASE IF NOT EXISTS `multi_user`;
USE `multi_user`;

CREATE TABLE IF NOT EXISTS `user` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `username` VARCHAR(50) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `level` ENUM('admin', 'pegawai', 'pengurus') NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB;

INSERT INTO `user` (`nama`, `username`, `password`, `level`)
SELECT 'Nabil Admin', 'admin', '$2y$10$E7eN0dp90u53UjMV5awl8.rGgWmp7MCvfL63R00Heh3P4jRzc56T.', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM `user` WHERE `username` = 'admin');

INSERT INTO `user` (`nama`, `username`, `password`, `level`)
SELECT 'Diki Pegawai', 'pegawai', '$2y$10$0qJx1Q5V3LLD7i0Yt.H1QOG68R9GpgP6eId36FP6QqnB/TJBycTlm', 'pegawai'
WHERE NOT EXISTS (SELECT 1 FROM `user` WHERE `username` = 'pegawai');

INSERT INTO `user` (`nama`, `username`, `password`, `level`)
SELECT 'Jamaludin Pengurus', 'pengurus', '$2y$10$f0nObwKoU7Di1ut75Mj/1u.492F6ad3CfS/Q6L3DQNvCflCI3Uk1W', 'pengurus'
WHERE NOT EXISTS (SELECT 1 FROM `user` WHERE `username` = 'pengurus');
