-- Membuat database
CREATE DATABASE IF NOT EXISTS `multi_user` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `multi_user`;

-- Struktur tabel `user` sesuai skema
CREATE TABLE IF NOT EXISTS `user` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(255) NOT NULL,
    `username` VARCHAR(255) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `level` VARCHAR(20) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_user_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data akun contoh (password di-hash menggunakan SHA2 256-bit)
INSERT INTO `user` (`nama`, `username`, `password`, `level`) VALUES
('Administrator', 'admin', SHA2('admin123', 256), 'admin'),
('Budi Santoso', 'pegawai', SHA2('pegawai123', 256), 'pegawai'),
('Siti Aminah', 'pengurus', SHA2('pengurus123', 256), 'pengurus')
ON DUPLICATE KEY UPDATE
    `nama` = VALUES(`nama`),
    `password` = VALUES(`password`),
    `level` = VALUES(`level`);
