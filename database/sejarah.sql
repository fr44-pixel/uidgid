-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 18 Des 2026 pada 14.57
-- Versi server: 8.0.46
-- Versi PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ruslan_uidgid`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `sejarah`
--

CREATE TABLE `sejarah` (
  `uidgid` int NOT NULL,
  `koderak` varchar(50) DEFAULT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `spesifikasi` varchar(255) DEFAULT NULL,
  `foto` varchar(30) DEFAULT NULL,
  `maker` varchar(255) DEFAULT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `kurs` varchar(15) DEFAULT NULL,
  `harga` int DEFAULT NULL,
  `maxstok` int DEFAULT NULL,
  `minstok` int DEFAULT NULL,
  `leadtime` varchar(20) DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `kategori` varchar(30) DEFAULT NULL,
  `repeatorder` varchar(10) DEFAULT NULL,
  `budgetpr` varchar(70) DEFAULT NULL,
  `fixedpr` varchar(70) DEFAULT NULL,
  `status` varchar(200) DEFAULT NULL,
  `tglauto` datetime DEFAULT NULL,
  `tglmanual` date DEFAULT NULL,
  `userlogin` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `sejarah`
--

INSERT INTO `sejarah` (`uidgid`, `koderak`, `deskripsi`, `spesifikasi`, `foto`, `maker`, `supplier`, `kurs`, `harga`, `maxstok`, `minstok`, `leadtime`, `quantity`, `kategori`, `repeatorder`, `budgetpr`, `fixedpr`, `status`, `tglauto`, `tglmanual`, `userlogin`) VALUES
(5, 'B1-01-003', 'RUNNER GUIDE', '030.970.0010', 'B1-01-003.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 147800, 4, 2, '45 Day', 2, 'ASSETS', '00-FR', '00-FR', '00-FR', 'Ubah_Data', '2026-12-18 10:54:04', '2026-12-18', 'firman'),
(6, 'B1-01-001', 'RUNNER GUIDE', '030.630.0002', 'B1-01-001.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 37600, 8, 4, '45 Day', 2, 'ASSETS', '00-FR', '00-FR', '00-FR', 'Ubah_Data', '2026-12-18 10:54:21', '2026-12-18', 'firman');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `sejarah`
--
ALTER TABLE `sejarah`
  ADD PRIMARY KEY (`uidgid`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `sejarah`
--
ALTER TABLE `sejarah`
  MODIFY `uidgid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
