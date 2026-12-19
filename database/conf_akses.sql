-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 18 Des 2026 pada 14.56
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
-- Struktur dari tabel `conf_akses`
--

CREATE TABLE `conf_akses` (
  `id_confdb` int NOT NULL,
  `confdb_pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `conf_akses`
--

INSERT INTO `conf_akses` (`id_confdb`, `confdb_pass`) VALUES
(6, '17c4520f6cfd1ab53d8745e84681eb49');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `conf_akses`
--
ALTER TABLE `conf_akses`
  ADD PRIMARY KEY (`id_confdb`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `conf_akses`
--
ALTER TABLE `conf_akses`
  MODIFY `id_confdb` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
