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
-- Struktur dari tabel `sparepart`
--

CREATE TABLE `sparepart` (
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
  `fixedpr` varchar(70) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `sparepart`
--

INSERT INTO `sparepart` (`uidgid`, `koderak`, `deskripsi`, `spesifikasi`, `foto`, `maker`, `supplier`, `kurs`, `harga`, `maxstok`, `minstok`, `leadtime`, `quantity`, `kategori`, `repeatorder`, `budgetpr`, `fixedpr`) VALUES
(3, 'B1-01-001', 'RUNNER GUIDE', '030.630.0002', 'B1-01-001.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 37600, 8, 4, '45 Day', 2, 'ASSETS', '00-FR', '00-FR', '00-FR'),
(4, 'B1-01-002', 'FILTER ELEMENT', '010FC1093F010.BS', 'B1-01-002.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 75800, 4, 2, '45 Day', 1, 'ASSETS', '00-FR', '00-FR', '00-FR'),
(5, 'B1-01-003', 'RUNNER GUIDE', '030.970.0010', 'B1-01-003.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 147800, 4, 2, '45 Day', 2, 'ASSETS', '00-FR', '00-FR', '00-FR'),
(6, 'B1-01-004', 'MOULD', '030.307.0076', 'B1-01-004.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'USD', 4611, 4, 2, '45 Day', 7, 'ASSETS', '00-FR', '00-FR', '00-FR'),
(7, 'B1-01-005', 'VENTILATING CLEANERS', '010921166', 'B1-01-005.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 9900, 2, 1, '45 Day', 0, 'ASSETS', '', '', ''),
(8, 'B1-01-006', 'WEARING BOTOM', '030.630.0010', 'B1-01-006.jpg', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,.LTD', 'NIPPON STEEL & SUMIKIN BUSAN MATEX CO,LTD', 'JPY', 219700, 2, 1, '45 Day', 0, 'ASSETS', '', '', '');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `sparepart`
--
ALTER TABLE `sparepart`
  ADD PRIMARY KEY (`uidgid`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `sparepart`
--
ALTER TABLE `sparepart`
  MODIFY `uidgid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2874;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
