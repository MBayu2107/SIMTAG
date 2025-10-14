-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 14, 2025 at 12:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simtag`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_akun`
--

CREATE TABLE `tbl_akun` (
  `id_akun` int(20) NOT NULL,
  `password` varchar(200) NOT NULL,
  `name` varchar(200) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_akun`
--

INSERT INTO `tbl_akun` (`id_akun`, `password`, `name`, `role`) VALUES
(2, '81dc9bdb52d04dc20036dbd8313ed055', 'UTD', 'utd'),
(3, '81dc9bdb52d04dc20036dbd8313ed055', 'Farmasi', 'farmasi'),
(4, '81dc9bdb52d04dc20036dbd8313ed055', 'Manajemen', 'manajemen');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_apheresis`
--

CREATE TABLE `tbl_apheresis` (
  `id_apheresis` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `nama_pasien` varchar(200) NOT NULL,
  `no_rmk` varchar(200) NOT NULL,
  `ruangan` varchar(200) NOT NULL,
  `umur` varchar(200) NOT NULL,
  `diagnosa` varchar(200) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `terapi` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_coombtes`
--

CREATE TABLE `tbl_coombtes` (
  `id_coombtes` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `nama_pasien` varchar(200) NOT NULL,
  `no_rmk` varchar(200) NOT NULL,
  `ruangan` varchar(200) NOT NULL,
  `umur` varchar(200) NOT NULL,
  `diagnosa` varchar(200) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `no_pemeriksaan` varchar(200) NOT NULL,
  `hasil` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_crossmatch`
--

CREATE TABLE `tbl_crossmatch` (
  `id_crossmatch` int(20) NOT NULL,
  `nama_pasien` varchar(200) NOT NULL,
  `ruangan` varchar(200) NOT NULL,
  `golda_a` varchar(200) NOT NULL,
  `golda_b` varchar(200) NOT NULL,
  `golda_ab` varchar(200) NOT NULL,
  `golda_o` varchar(200) NOT NULL,
  `diagnosa` varchar(200) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `hasil` varchar(200) NOT NULL,
  `nama_pemeriksa` varchar(200) NOT NULL,
  `jumlah_kantong` int(200) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `jenis_kelamin` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_dashboard`
--

CREATE TABLE `tbl_dashboard` (
  `id_crossmatch` int(20) NOT NULL,
  `id_coombtes` int(20) NOT NULL,
  `id_apheresis` int(20) NOT NULL,
  `id_golda` int(20) NOT NULL,
  `id_phlebotomy` int(20) NOT NULL,
  `id_evidence` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_droping`
--

CREATE TABLE `tbl_droping` (
  `id_droping` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `golda_a_wb` int(200) NOT NULL,
  `golda_b_wb` int(200) NOT NULL,
  `golda_ab_wb` int(200) NOT NULL,
  `golda_o_wb` int(200) NOT NULL,
  `total_distribusi` int(200) NOT NULL,
  `bpjs` int(200) NOT NULL,
  `jamkesda` int(200) NOT NULL,
  `dana_pendamping` int(200) NOT NULL,
  `umum` int(200) NOT NULL,
  `pihak_ketiga` int(200) NOT NULL,
  `golda_a_prc` int(200) NOT NULL,
  `golda_b_prc` int(200) NOT NULL,
  `golda_ab_prc` int(200) NOT NULL,
  `golda_o_prc` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_evidence`
--

CREATE TABLE `tbl_evidence` (
  `id_evidence` int(20) NOT NULL,
  `no_evidence` varchar(200) NOT NULL,
  `tujuan` varchar(200) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `asal` varchar(200) NOT NULL,
  `item_barang` varchar(200) NOT NULL,
  `harga_satuan` int(200) NOT NULL,
  `jumlah_permintaan` int(200) NOT NULL,
  `jumlah_kirim` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_farmasi`
--

CREATE TABLE `tbl_farmasi` (
  `id_farmasi` int(20) NOT NULL,
  `no_farmasi` varchar(200) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `nama_barang` varchar(200) NOT NULL,
  `satuan` varchar(200) NOT NULL,
  `stok_awal` varchar(200) NOT NULL,
  `stok_masuk` varchar(200) NOT NULL,
  `stok_keluar` varchar(200) NOT NULL,
  `stok_akhir` varchar(200) NOT NULL,
  `permintaan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_forward_bakhp`
--

CREATE TABLE `tbl_forward_bakhp` (
  `id_forward_bakhp` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `farmasi` varchar(500) NOT NULL,
  `vendor` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_forward_billing`
--

CREATE TABLE `tbl_forward_billing` (
  `id_forward_billing` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `laporan_kegiatan` varchar(500) NOT NULL,
  `data_droping` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_forward_reply`
--

CREATE TABLE `tbl_forward_reply` (
  `id_forward_reply` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `evidence` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_forward_worksheet`
--

CREATE TABLE `tbl_forward_worksheet` (
  `id_forward_worksheet` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `crossmatch` varchar(500) NOT NULL,
  `coomb_tes` varchar(500) NOT NULL,
  `apheresis` varchar(500) NOT NULL,
  `cek_golda` varchar(500) NOT NULL,
  `phlebotomy` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_golda`
--

CREATE TABLE `tbl_golda` (
  `id_golda` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `nama_pasien` varchar(200) NOT NULL,
  `no_rmk` varchar(200) NOT NULL,
  `ruangan` varchar(200) NOT NULL,
  `umur` varchar(200) NOT NULL,
  `diagnosa` varchar(200) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `no_pemeriksaan` varchar(200) NOT NULL,
  `hasil` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kantong`
--

CREATE TABLE `tbl_kantong` (
  `id_kantong` int(20) NOT NULL,
  `id_crossmatch` int(20) NOT NULL,
  `no_kantong` varchar(200) NOT NULL,
  `rhesus` varchar(200) NOT NULL,
  `wb` varchar(200) NOT NULL,
  `prc` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_laporan_kegiatan`
--

CREATE TABLE `tbl_laporan_kegiatan` (
  `id_crossmatch` int(20) NOT NULL,
  `id_phlebotomy` int(20) NOT NULL,
  `id_apheresis` int(20) NOT NULL,
  `id_coombtes` int(20) NOT NULL,
  `id_golda` int(20) NOT NULL,
  `id_kantong` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_phlebotomy`
--

CREATE TABLE `tbl_phlebotomy` (
  `id_phlebotomy` int(20) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `nama_pasien` varchar(200) NOT NULL,
  `no_rmk` varchar(200) NOT NULL,
  `ruangan` varchar(200) NOT NULL,
  `umur` varchar(200) NOT NULL,
  `diagnosa` varchar(200) NOT NULL,
  `dokter` varchar(200) NOT NULL,
  `no_kantong` varchar(200) NOT NULL,
  `golda_a` varchar(200) NOT NULL,
  `golda_b` varchar(200) NOT NULL,
  `golda_ab` varchar(200) NOT NULL,
  `golda_o` varchar(200) NOT NULL,
  `rhesus` varchar(200) NOT NULL,
  `wb` varchar(200) NOT NULL,
  `nama_pemeriksa` varchar(200) NOT NULL,
  `volume` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vendor`
--

CREATE TABLE `tbl_vendor` (
  `id_vendor` int(20) NOT NULL,
  `no_vendor` varchar(200) NOT NULL,
  `tanggal` varchar(200) NOT NULL,
  `principal` varchar(200) NOT NULL,
  `nama_barang` varchar(200) NOT NULL,
  `merk` varchar(200) NOT NULL,
  `satuan` varchar(200) NOT NULL,
  `stok_awal` varchar(200) NOT NULL,
  `stok_masuk` varchar(200) NOT NULL,
  `stok_keluar` varchar(200) NOT NULL,
  `stok_akhir` varchar(200) NOT NULL,
  `permintaan` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_akun`
--
ALTER TABLE `tbl_akun`
  ADD PRIMARY KEY (`id_akun`);

--
-- Indexes for table `tbl_apheresis`
--
ALTER TABLE `tbl_apheresis`
  ADD PRIMARY KEY (`id_apheresis`);

--
-- Indexes for table `tbl_coombtes`
--
ALTER TABLE `tbl_coombtes`
  ADD PRIMARY KEY (`id_coombtes`);

--
-- Indexes for table `tbl_crossmatch`
--
ALTER TABLE `tbl_crossmatch`
  ADD PRIMARY KEY (`id_crossmatch`);

--
-- Indexes for table `tbl_dashboard`
--
ALTER TABLE `tbl_dashboard`
  ADD PRIMARY KEY (`id_crossmatch`),
  ADD KEY `id_coombtes` (`id_coombtes`),
  ADD KEY `id_apheresis` (`id_apheresis`),
  ADD KEY `id_golda` (`id_golda`),
  ADD KEY `id_phlebotomy` (`id_phlebotomy`),
  ADD KEY `id_evidence` (`id_evidence`);

--
-- Indexes for table `tbl_droping`
--
ALTER TABLE `tbl_droping`
  ADD PRIMARY KEY (`id_droping`);

--
-- Indexes for table `tbl_evidence`
--
ALTER TABLE `tbl_evidence`
  ADD PRIMARY KEY (`id_evidence`);

--
-- Indexes for table `tbl_farmasi`
--
ALTER TABLE `tbl_farmasi`
  ADD PRIMARY KEY (`id_farmasi`);

--
-- Indexes for table `tbl_forward_bakhp`
--
ALTER TABLE `tbl_forward_bakhp`
  ADD PRIMARY KEY (`id_forward_bakhp`);

--
-- Indexes for table `tbl_forward_billing`
--
ALTER TABLE `tbl_forward_billing`
  ADD PRIMARY KEY (`id_forward_billing`);

--
-- Indexes for table `tbl_forward_reply`
--
ALTER TABLE `tbl_forward_reply`
  ADD PRIMARY KEY (`id_forward_reply`);

--
-- Indexes for table `tbl_forward_worksheet`
--
ALTER TABLE `tbl_forward_worksheet`
  ADD PRIMARY KEY (`id_forward_worksheet`);

--
-- Indexes for table `tbl_golda`
--
ALTER TABLE `tbl_golda`
  ADD PRIMARY KEY (`id_golda`);

--
-- Indexes for table `tbl_kantong`
--
ALTER TABLE `tbl_kantong`
  ADD PRIMARY KEY (`id_kantong`),
  ADD KEY `id_crossmatch` (`id_crossmatch`);

--
-- Indexes for table `tbl_laporan_kegiatan`
--
ALTER TABLE `tbl_laporan_kegiatan`
  ADD KEY `id_crossmatch` (`id_crossmatch`),
  ADD KEY `id_phlebotomy` (`id_phlebotomy`),
  ADD KEY `id_apheresis` (`id_apheresis`),
  ADD KEY `id_coombtes` (`id_coombtes`),
  ADD KEY `id_golda` (`id_golda`),
  ADD KEY `id_kantong` (`id_kantong`);

--
-- Indexes for table `tbl_phlebotomy`
--
ALTER TABLE `tbl_phlebotomy`
  ADD PRIMARY KEY (`id_phlebotomy`);

--
-- Indexes for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  ADD PRIMARY KEY (`id_vendor`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_akun`
--
ALTER TABLE `tbl_akun`
  MODIFY `id_akun` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_apheresis`
--
ALTER TABLE `tbl_apheresis`
  MODIFY `id_apheresis` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_coombtes`
--
ALTER TABLE `tbl_coombtes`
  MODIFY `id_coombtes` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_crossmatch`
--
ALTER TABLE `tbl_crossmatch`
  MODIFY `id_crossmatch` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_droping`
--
ALTER TABLE `tbl_droping`
  MODIFY `id_droping` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_evidence`
--
ALTER TABLE `tbl_evidence`
  MODIFY `id_evidence` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_farmasi`
--
ALTER TABLE `tbl_farmasi`
  MODIFY `id_farmasi` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_forward_bakhp`
--
ALTER TABLE `tbl_forward_bakhp`
  MODIFY `id_forward_bakhp` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_forward_billing`
--
ALTER TABLE `tbl_forward_billing`
  MODIFY `id_forward_billing` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_forward_reply`
--
ALTER TABLE `tbl_forward_reply`
  MODIFY `id_forward_reply` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_forward_worksheet`
--
ALTER TABLE `tbl_forward_worksheet`
  MODIFY `id_forward_worksheet` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_golda`
--
ALTER TABLE `tbl_golda`
  MODIFY `id_golda` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_kantong`
--
ALTER TABLE `tbl_kantong`
  MODIFY `id_kantong` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_phlebotomy`
--
ALTER TABLE `tbl_phlebotomy`
  MODIFY `id_phlebotomy` int(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_vendor`
--
ALTER TABLE `tbl_vendor`
  MODIFY `id_vendor` int(20) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_dashboard`
--
ALTER TABLE `tbl_dashboard`
  ADD CONSTRAINT `tbl_dashboard_ibfk_1` FOREIGN KEY (`id_crossmatch`) REFERENCES `tbl_crossmatch` (`id_crossmatch`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_dashboard_ibfk_2` FOREIGN KEY (`id_coombtes`) REFERENCES `tbl_coombtes` (`id_coombtes`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_dashboard_ibfk_3` FOREIGN KEY (`id_apheresis`) REFERENCES `tbl_apheresis` (`id_apheresis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_dashboard_ibfk_4` FOREIGN KEY (`id_golda`) REFERENCES `tbl_golda` (`id_golda`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_dashboard_ibfk_5` FOREIGN KEY (`id_phlebotomy`) REFERENCES `tbl_phlebotomy` (`id_phlebotomy`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_dashboard_ibfk_6` FOREIGN KEY (`id_evidence`) REFERENCES `tbl_evidence` (`id_evidence`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_kantong`
--
ALTER TABLE `tbl_kantong`
  ADD CONSTRAINT `tbl_kantong_ibfk_1` FOREIGN KEY (`id_crossmatch`) REFERENCES `tbl_crossmatch` (`id_crossmatch`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_laporan_kegiatan`
--
ALTER TABLE `tbl_laporan_kegiatan`
  ADD CONSTRAINT `tbl_laporan_kegiatan_ibfk_1` FOREIGN KEY (`id_crossmatch`) REFERENCES `tbl_crossmatch` (`id_crossmatch`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_laporan_kegiatan_ibfk_2` FOREIGN KEY (`id_coombtes`) REFERENCES `tbl_coombtes` (`id_coombtes`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_laporan_kegiatan_ibfk_3` FOREIGN KEY (`id_apheresis`) REFERENCES `tbl_apheresis` (`id_apheresis`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_laporan_kegiatan_ibfk_4` FOREIGN KEY (`id_golda`) REFERENCES `tbl_golda` (`id_golda`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_laporan_kegiatan_ibfk_5` FOREIGN KEY (`id_phlebotomy`) REFERENCES `tbl_phlebotomy` (`id_phlebotomy`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tbl_laporan_kegiatan_ibfk_6` FOREIGN KEY (`id_kantong`) REFERENCES `tbl_kantong` (`id_kantong`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
