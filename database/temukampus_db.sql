-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2026 pada 16.47
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `temukampus_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `api_tokens`
--

CREATE TABLE `api_tokens` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `revoked_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `nama_kategori`, `created_at`) VALUES
(1, 'Elektronik', '2026-11-30 22:18:36'),
(2, 'Kunci Kendaraan', '2026-11-30 22:18:36'),
(3, 'Dompet', '2026-11-30 22:18:36'),
(4, 'Kartu Identitas', '2026-11-30 22:18:36'),
(5, 'Buku dan Alat Tulis', '2026-11-30 22:18:36'),
(6, 'Tas', '2026-11-30 22:18:36'),
(7, 'Pakaian', '2026-11-30 22:18:36'),
(8, 'Aksesoris', '2026-11-30 22:18:36'),
(9, 'Lainnya', '2026-11-30 22:18:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `claims`
--

CREATE TABLE `claims` (
  `id` int(10) UNSIGNED NOT NULL,
  `report_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `alasan_klaim` text NOT NULL,
  `status_klaim` enum('menunggu','disetujui','ditolak','selesai') NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `claims`
--

INSERT INTO `claims` (`id`, `report_id`, `user_id`, `reviewed_by`, `alasan_klaim`, `status_klaim`, `catatan_admin`, `reviewed_at`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 4, 'Laptop itu milik saya. Saya bisa jelaskan ciri khusus pada laptop dan menunjukkan bukti kepemilikan.', 'selesai', 'Barang telah berhasil dikembalikan kepada pemilik.', '2026-12-02 15:14:05', '2026-12-02 21:58:39', '2026-12-02 22:14:05'),
(2, 4, 1, 4, 'earphone itu milik saya. warna hitam. merk soundcore. ketinggalan di perpus', 'selesai', '', '2026-12-03 15:14:00', '2026-12-03 22:13:03', '2026-12-03 22:14:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reports`
--

CREATE TABLE `reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `verified_by` int(10) UNSIGNED DEFAULT NULL,
  `jenis_laporan` enum('hilang','ditemukan') NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `deskripsi` text NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `tanggal_kejadian` date NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status_verifikasi` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `status_barang` enum('tersedia','dalam_klaim','dikembalikan') NOT NULL DEFAULT 'tersedia',
  `catatan_admin` text DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reports`
--

INSERT INTO `reports` (`id`, `user_id`, `category_id`, `verified_by`, `jenis_laporan`, `nama_barang`, `deskripsi`, `lokasi`, `tanggal_kejadian`, `foto`, `status_verifikasi`, `status_barang`, `catatan_admin`, `verified_at`, `created_at`, `updated_at`) VALUES
(2, 1, 1, 4, 'hilang', 'Hp Iphone 15', 'warna hitam case bening', 'kantin kampus', '2026-12-01', NULL, 'disetujui', 'tersedia', 'Laporan telah diperiksa dan disetujui.', '2026-12-01 16:52:52', '2026-12-01 23:49:37', '2026-12-01 23:52:52'),
(3, 5, 4, 4, 'ditemukan', 'Laptop ASUS Hitam', 'Laptop ASUS warna hitam ditemukan di ruang kelas.', 'Ruang Kelas 1A', '2026-12-02', NULL, 'disetujui', 'dikembalikan', 'Laporan telah diperiksa dan disetujui.', '2026-12-02 14:53:27', '2026-12-02 21:47:26', '2026-12-02 22:14:05'),
(4, 5, 1, 4, 'ditemukan', 'Earphone', 'earphone warna hitam ditemukan di perpustakaan.', 'Perpustakaan Kampus', '2026-12-02', NULL, 'disetujui', 'dikembalikan', 'Laporan telah diperiksa dan disetujui.', '2026-12-02 15:52:09', '2026-12-02 22:46:46', '2026-12-03 22:14:00'),
(5, 5, 1, 4, 'ditemukan', 'Mouse Wireless', 'Mouse wireless warna hitam ditemukan di ruang kelas.', 'Ruang Kelas 2B', '2026-12-02', NULL, 'disetujui', 'tersedia', '', '2026-12-03 15:08:45', '2026-12-02 22:58:32', '2026-12-03 22:08:45'),
(6, 5, 2, 4, 'ditemukan', 'kunci motor beat', 'saya nemu kunci motor beat dengan ganyungan kunci boneka beruang coklat', 'parkiran', '2026-12-03', NULL, 'disetujui', 'tersedia', '', '2026-12-03 15:08:40', '2026-12-03 19:21:18', '2026-12-03 22:08:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('mahasiswa','admin') NOT NULL DEFAULT 'mahasiswa',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Raihan', 'raihan.test@example.com', '$2y$10$NHmsPMrWo/jiId59w7dfG.7gpOglbJ0/EYWG4npHXtiuIl30N/07W', 'mahasiswa', 1, '2026-12-01 20:20:59', '2026-12-01 20:20:59'),
(4, 'Admin TemuKampus', 'admin.temukampus@example.com', '$2y$10$bmpGTKghPhhzA/T.C.oi4uCOqv/6U6zA/oMzjNcio4xN2ouMQdFNS', 'admin', 1, '2026-12-01 22:32:33', '2026-12-01 22:32:33'),
(5, 'Rey', 'rey.test@example.com', '$2y$10$/mYeW9ztarGpbsN.U3sc2eJ.N5S9wP4B0BvC7qiMaysGEPVhD22gG', 'mahasiswa', 1, '2026-12-02 21:34:31', '2026-12-02 21:34:31'),
(6, 'Percobaan Admin', 'percobaan.admin@example.com', '$2y$10$goDnFdaqsW.l5uRU3kbWEO7yyDs5lYZSM0IUzrQ4Yrf37ntgJSZXW', 'mahasiswa', 1, '2026-12-02 22:55:08', '2026-12-02 22:55:08'),
(7, 'Nizam', 'nizam1@example.com', '$2y$10$7fKMm2pT2WhRjIWDg/0ep.rLOsFeW79xqR5cLIMK1ceWO6s1UTqsW', 'mahasiswa', 1, '2026-12-03 01:02:21', '2026-12-03 01:02:21');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `api_tokens`
--
ALTER TABLE `api_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `idx_api_tokens_user_id` (`user_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `claims`
--
ALTER TABLE `claims`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_claims_report` (`report_id`),
  ADD KEY `idx_claims_user` (`user_id`),
  ADD KEY `idx_claims_status` (`status_klaim`),
  ADD KEY `fk_claims_reviewer` (`reviewed_by`);

--
-- Indeks untuk tabel `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_reports_user` (`user_id`),
  ADD KEY `idx_reports_category` (`category_id`),
  ADD KEY `idx_reports_type_status` (`jenis_laporan`,`status_verifikasi`),
  ADD KEY `fk_reports_verifier` (`verified_by`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `api_tokens`
--
ALTER TABLE `api_tokens`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `claims`
--
ALTER TABLE `claims`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `api_tokens`
--
ALTER TABLE `api_tokens`
  ADD CONSTRAINT `fk_api_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `claims`
--
ALTER TABLE `claims`
  ADD CONSTRAINT `fk_claims_report` FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_claims_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_claims_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_reports_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reports_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reports_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
