-- Database SQL untuk aplikasi Perpustakaan
-- Impor file ini melalui phpMyAdmin atau Laragon MySQL.

CREATE DATABASE IF NOT EXISTS `perpustakaan`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `perpustakaan`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `loans`;
DROP TABLE IF EXISTS `books`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `no_hp` VARCHAR(20) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'anggota',
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `categories` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `books` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT(11) UNSIGNED NOT NULL,
  `judul` VARCHAR(200) NOT NULL,
  `penulis` VARCHAR(150) NOT NULL,
  `isbn` VARCHAR(20) DEFAULT NULL,
  `tahun` SMALLINT(4) DEFAULT NULL,
  `sinopsis` TEXT DEFAULT NULL,
  `cover` VARCHAR(150) DEFAULT NULL,
  `stok_total` INT(11) NOT NULL DEFAULT 0,
  `stok_tersedia` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `books_category_id_foreign` (`category_id`),
  CONSTRAINT `books_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `loans` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `book_id` INT(11) UNSIGNED NOT NULL,
  `tgl_pinjam` DATE NOT NULL,
  `jatuh_tempo` DATE NOT NULL,
  `tgl_kembali` DATE DEFAULT NULL,
  `denda` INT(10) UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `loans_user_id_foreign` (`user_id`),
  KEY `loans_book_id_foreign` (`book_id`),
  CONSTRAINT `loans_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE ON UPDATE RESTRICT,
  CONSTRAINT `loans_book_id_foreign`
    FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
    ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`nama`) VALUES
  ('Fiksi'),
  ('Sejarah'),
  ('Teknologi'),
  ('Pengembangan Diri');

INSERT INTO `users` (`nama`, `email`, `no_hp`, `alamat`, `password`, `role`, `created_at`) VALUES
  ('Admin Demo', 'admin@perpus.test', NULL, NULL,
   '$2y$10$pwHaxWMbm.youqMXIWFgdOnhS8mD4sJhhn5IqbpJYfpsaCCbzqxge',
   'admin', NOW()),
  ('Anggota Demo', 'anggota@perpus.test', NULL, NULL,
   '$2y$10$pwHaxWMbm.youqMXIWFgdOnhS8mD4sJhhn5IqbpJYfpsaCCbzqxge',
   'anggota', NOW());

INSERT INTO `books`
  (`category_id`, `judul`, `penulis`, `isbn`, `tahun`, `sinopsis`, `cover`, `stok_total`, `stok_tersedia`)
VALUES
  (1, 'Laskar Pelangi', 'Andrea Hirata', '9786020000011', 2005,
   'Kisah sepuluh anak di sebuah desa di Belitung yang berjuang mendapatkan pendidikan di tengah keterbatasan. Novel ini mengikuti persahabatan, mimpi, dan perubahan yang dibawa oleh seorang guru.',
   'laskar-pelangi.png', 5, 3),
  (1, 'Bumi Manusia', 'Pramoedya Ananta Toer', '9786020000012', 1980,
   'Sinopsis belum diisi.', 'bumi-manusia.png', 3, 2),
  (2, 'Sapiens', 'Yuval Noah Harari', '9786020000013', 2011,
   'Sinopsis belum diisi.', 'sapiens.png', 5, 4),
  (2, 'Sejarah Indonesia Modern', 'M.C. Ricklefs', '9786020000014', 1981,
   'Sinopsis belum diisi.', 'sejarah-indonesia.png', 2, 0),
  (3, 'Clean Code', 'Robert C. Martin', '9786020000015', 2008,
   'Sinopsis belum diisi.', 'clean-code.png', 3, 1),
  (3, 'Algoritma dan Pemrograman', 'Rinaldi Munir', '9786020000016', 2011,
   'Sinopsis belum diisi.', 'algoritma.png', 4, 2),
  (4, 'Atomic Habits', 'James Clear', '9786020000017', 2018,
   'Sinopsis belum diisi.', 'atomic-habits.png', 6, 5),
  (4, 'Filosofi Teras', 'Henry Manampiring', '9786020000018', 2018,
   'Sinopsis belum diisi.', 'filosofi-teras.png', 3, 2);
   
ALTER TABLE `loans`
  ADD COLUMN `denda` INT(10) UNSIGNED NOT NULL DEFAULT 0;

UPDATE `loans`
SET `denda` = GREATEST(DATEDIFF(`tgl_kembali`, `jatuh_tempo`), 0) * 1500
WHERE `tgl_kembali` IS NOT NULL;
