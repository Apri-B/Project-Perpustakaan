-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 20, 2026 at 12:29 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `judul` varchar(200) COLLATE utf8mb4_general_ci NOT NULL,
  `penulis` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `isbn` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun` smallint DEFAULT NULL,
  `sinopsis` text COLLATE utf8mb4_general_ci,
  `cover` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `stok_total` int NOT NULL DEFAULT '0',
  `stok_tersedia` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `category_id`, `judul`, `penulis`, `isbn`, `tahun`, `sinopsis`, `cover`, `stok_total`, `stok_tersedia`) VALUES
(1, 1, 'Laskar Pelangi', 'Andrea Hirata', '9786020000011', 2005, 'Kisah sepuluh anak di sebuah desa di Belitung yang berjuang mendapatkan pendidikan di tengah keterbatasan. Novel ini mengikuti persahabatan, mimpi, dan perubahan yang dibawa oleh seorang guru.', 'laskar-pelangi.png', 5, 3),
(2, 1, 'Bumi Manusia', 'Pramoedya Ananta Toer', '9786020000012', 1980, 'Sinopsis belum diisi.', '1797769259_b9a1dabfa2f7fe4b22f8.jpg', 3, 2),
(3, 2, 'Sapiens', 'Yuval Noah Harari', '9786020000013', 2011, 'Sinopsis belum diisi.', '1797769336_61ae2ddd6a98ee62eb1e.jpg', 5, 4),
(4, 2, 'Sejarah Indonesia Modern', 'M.C. Ricklefs', '9786020000014', 1981, 'Sinopsis belum diisi.', '1797769362_54a19e0b02f84829ba5e.jpg', 2, 0),
(5, 3, 'Clean Code', 'Robert C. Martin', '9786020000015', 2008, 'Sinopsis belum diisi.', '1797769283_260a980575a945917ce8.jpg', 3, 1),
(6, 3, 'Algoritma dan Pemrograman', 'Rinaldi Munir', '9786020000016', 2011, 'Sinopsis belum diisi.', '1797769049_663bf74bed3bd07c8b7d.jpg', 4, 2),
(7, 4, 'Atomic Habits', 'James Clear', '9786020000017', 2018, 'Sinopsis belum diisi.', '1797769069_8f2ed0d77aaa1e724c51.jpg', 6, 5),
(8, 4, 'Filosofi Teras', 'Henry Manampiring', '9786020000018', 2018, 'Sinopsis belum diisi.', '1797769312_f4cb5a5fde55aad71448.jpg', 3, 2);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `nama`) VALUES
(1, 'Fiksi'),
(2, 'Sejarah'),
(3, 'Teknologi'),
(4, 'Pengembangan Diri');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `tgl_pinjam` date NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `denda` int UNSIGNED NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'anggota',
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `no_hp`, `alamat`, `password`, `role`, `created_at`) VALUES
(1, 'Admin Marvel', 'admin@perpus.test', '083843053416', NULL, '$2y$10$pwHaxWMbm.youqMXIWFgdOnhS8mD4sJhhn5IqbpJYfpsaCCbzqxge', 'admin', '2026-12-20 09:30:58'),
(3, 'Anggota Demo', 'anggota@perpus.test', NULL, NULL, '$2y$10$pwHaxWMbm.youqMXIWFgdOnhS8mD4sJhhn5IqbpJYfpsaCCbzqxge', 'anggota', '2026-12-20 09:47:04'),
(4, 'Reyes', 'reyes1@gmail.com', '098765434513', 'Sukoharjo', '$2y$10$pvZGVYrPmahL9Y7mIKe.Q.uoskqjusPPFyQSh4C/DoIIJ/SqvByVy', 'anggota', '2026-12-20 02:53:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `books_category_id_foreign` (`category_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loans_user_id_foreign` (`user_id`),
  ADD KEY `loans_book_id_foreign` (`book_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `loans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
