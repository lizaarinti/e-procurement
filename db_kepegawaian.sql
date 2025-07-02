-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 23, 2025 at 05:10 PM
-- Server version: 8.0.30
-- PHP Version: 7.4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_kepegawaian`
--

-- --------------------------------------------------------

--
-- Table structure for table `bank_list`
--

CREATE TABLE `bank_list` (
  `id_bank` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nm_bank` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cabang` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `kota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bank_list`
--

INSERT INTO `bank_list` (`id_bank`, `nm_bank`, `cabang`, `kota`) VALUES
('BK_1', 'PT. BANK RAKYAT INDONESIA (PERSERO)', NULL, NULL),
('BK_2', 'PT. BANK MANDIRI (PERSERO) TBK', NULL, NULL),
('BK_3', 'PT. BANK NEGARA INDONESIA (PERSERO)', NULL, NULL),
('BK_4', 'PT. BANK CENTRAL ASIA Tbk.', NULL, NULL),
('BK_5', 'PT. BPD SUMSEL DAN BABEL', NULL, NULL),
('BK_6', 'PT. BPD SUMSEL DAN BABEL UNIT USAHA SYARIAH', NULL, NULL),
('BK_7', 'PT. BANK TABUNGAN NEGARA (PERSERO)', NULL, NULL),
('BK_8', 'PT. BANK SYARIAH MANDIRI Tbk.', NULL, NULL),
('BK_9', '1', '2', '2');

-- --------------------------------------------------------

--
-- Table structure for table `berkas_list`
--

CREATE TABLE `berkas_list` (
  `id_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nm_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berkas_list`
--

INSERT INTO `berkas_list` (`id_berkas`, `nm_berkas`) VALUES
('BS_1', 'aaaaa'),
('BS_2', 'lll');

-- --------------------------------------------------------

--
-- Table structure for table `berkas_pendukung`
--

CREATE TABLE `berkas_pendukung` (
  `id_berkas_pendukung` varchar(50) NOT NULL,
  `id_pegawai` varchar(50) NOT NULL,
  `nama_berkas_pendukung` varchar(50) NOT NULL,
  `upload_berkas_pendukung` varchar(50) NOT NULL,
  `time_upload` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `berkas_pendukung`
--

INSERT INTO `berkas_pendukung` (`id_berkas_pendukung`, `id_pegawai`, `nama_berkas_pendukung`, `upload_berkas_pendukung`, `time_upload`) VALUES
('B_PDKNG_1', 'PG_46', 'Tugas 10', 'Tugas 10.pdf', '2023-05-16 14:53:46');

-- --------------------------------------------------------

--
-- Table structure for table `cuti_approval`
--

CREATE TABLE `cuti_approval` (
  `id_cuti_app` varchar(100) NOT NULL,
  `id_pegawai_cuti` varchar(100) NOT NULL,
  `keterangan` varchar(250) NOT NULL,
  `id_app_peg` varchar(100) NOT NULL COMMENT 'id_pegawai yang approve',
  `tgl_approve` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cuti_approval`
--

INSERT INTO `cuti_approval` (`id_cuti_app`, `id_pegawai_cuti`, `keterangan`, `id_app_peg`, `tgl_approve`) VALUES
('%$GoOd34!^7', '%$lOaD77@!7', 'a', 'PG_46', '2023-05-02 14:33:09'),
('&+lOaD15!^4', '#@MiLk34&+4', 'asdasd', 'PG_46', '2023-04-01 08:05:38'),
('&+lOaD70&+10', '*HopE58$#10', 'okey', 'PG_46', '2023-06-19 19:19:18'),
('&+viEw77()2', '$#kEEp53()2', 's', 'PG_46', '2023-03-31 16:55:53'),
('()rAce15^&11', '?-jUnE12?-11', 'a', 'PG_46', '2023-06-20 03:43:38'),
('(*kEEp15@|8', '!^viEw12(*8', 'hati hati ya deck', 'PG_46', '2023-05-09 10:00:37'),
('(*MiLk70(*5', '?-lOaD89$#4', 'E', 'PG_46', '2023-04-01 09:16:30'),
('(*thIs34()1', '^&StAy89()1', 'No', 'PG_46', '2023-03-28 03:02:46'),
('*viEw62#@2', '^&lOaD95?-2', 'sadadadad', 'PG_46', '2023-03-29 08:39:07'),
('?-HopE31^&3', '()rIDe34@!2', 'xd', 'PG_46', '2023-03-31 16:57:42'),
('?-HopE62&&12', '$#kEEp15@|12', 'sw', 'PG_30', '2023-07-02 01:02:34'),
('?-jUnE70*0', '?-rAce62(*0', 'qa', 'PG_46', '2023-03-27 15:57:40'),
('@|kEEp34@!9', '*rIDe15@|9', 'asd', 'PG_46', '2023-06-19 01:03:44'),
('^&GoOd12(*6', '@|jUnE15%$5', 'A', 'PG_46', '2023-04-01 09:16:42');

-- --------------------------------------------------------

--
-- Table structure for table `izin_approval`
--

CREATE TABLE `izin_approval` (
  `id_izin_app` varchar(100) NOT NULL,
  `id_pegawai_izin` varchar(100) NOT NULL,
  `keterangan` varchar(250) NOT NULL,
  `id_app_peg` varchar(100) NOT NULL COMMENT 'id_pegawai yang approve',
  `tgl_approve` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `izin_approval`
--

INSERT INTO `izin_approval` (`id_izin_app`, `id_pegawai_izin`, `keterangan`, `id_app_peg`, `tgl_approve`) VALUES
('!^jUnE12#@4', '&&rIDe34!^4', 'A', 'PG_46', '2023-03-29 06:15:17'),
('!^kEEp31^&11', '#@thIs53()11', '', 'PG_46', '2023-06-23 21:41:10'),
('#@GoOd77()10', '?-StAy19&&10', '', 'PG_46', '2023-06-22 20:55:37'),
('$#StAy31@!2', '#@MiLk77^&2', 'oke', 'PG_46', '2023-03-28 04:57:13'),
('%$MiLk89$#5', '!^kEEp62()5', 'adad', 'PG_46', '2023-03-30 04:15:07'),
('&&jUnE19@|3', '&+GoOd58&+2', 'kau malas lambat masuk', 'PG_46', '2023-03-28 04:58:39'),
('()kEEp15()8', '?-rAce62&&7', '', 'PG_46', '2023-04-01 08:45:08'),
('(*NeeD58&+1', '&&kEEp70@|0', 'G', 'PG_46', '2023-03-28 03:03:33'),
('*thIs95&+10', '(*GaMe77&+9', '', 'PG_46', '2023-04-01 09:17:24'),
('?-rIDe70()6', '@!lOaD31(*6', 'Oke', 'PG_46', '2023-04-01 07:48:39'),
('@!viEw19?-0', '$#MiLk34()0', 'asdasd', 'PG_46', '2023-03-28 02:49:55'),
('@|GoOd12()9', '%$NeeD70#@9', 'OKe', 'PG_46', '2023-04-01 09:06:35'),
('^&rAce15()7', '@|StAy58^&6', 'asdasd', 'PG_46', '2023-04-01 07:57:07');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_izin_list`
--

CREATE TABLE `jenis_izin_list` (
  `id_jenis_izin` varchar(100) NOT NULL,
  `nm_jenis_izin` varchar(100) NOT NULL,
  `lama_jenis_izin` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `jenis_izin_list`
--

INSERT INTO `jenis_izin_list` (`id_jenis_izin`, `nm_jenis_izin`, `lama_jenis_izin`) VALUES
('JI_1', 'Pernikahan Karyawan didalam pulau', 3),
('JI_10', 'Khitanan, aqiqah dan pembaptisan anak karyawan', 3),
('JI_11', 'Umroh yang pertama', 15),
('JI_12', 'Menunaikan ibadah haji yang pertama', 45),
('JI_13', 'Wisuda karyawan dalam pulau', 3),
('JI_14', 'Wisuda karyawan di luar pulau', 5),
('JI_15', 'Mengikuti Lomba Balap Karung', 6),
('JI_2', 'Pernikahan Karyawan diluar pulau', 7),
('JI_3', 'Suami/Istri dan anak karyawan meninggal dunia', 7),
('JI_4', 'Orang tua/mertua, Menantu dan saudara kandung meninggal dunia didalam pulau', 3),
('JI_5', 'Orang tua/mertua, Menantu dan saudara kandung meninggal dunia diluar pulau', 7),
('JI_6', 'Anggota keluarga dalam satu rumah meninggal', 2),
('JI_7', 'Istri Karyawan Melahirkan', 3),
('JI_8', 'Pernikahan Anak Karyawan didalam pulau', 3),
('JI_9', 'Pernikahan Anak Karyawan diluar pulau', 7);

-- --------------------------------------------------------

--
-- Table structure for table `medis_list`
--

CREATE TABLE `medis_list` (
  `id_medis` varchar(11) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nm_medis` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `medis_list`
--

INSERT INTO `medis_list` (`id_medis`, `nm_medis`) VALUES
('MDS', 'Medis'),
('NDS', 'Non Medis / Umum'),
('NPR', 'Paramedis Non Keperawatan'),
('PRW', 'Paramedis Keperawatan');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` varchar(100) NOT NULL,
  `nik` int NOT NULL,
  `nik_lama` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nm_pgl` varchar(100) DEFAULT NULL,
  `gelar1` varchar(100) NOT NULL,
  `gelar2` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `tpt_lahir` varchar(100) NOT NULL,
  `tgl_lahir` date DEFAULT NULL,
  `gol_dar` varchar(2) NOT NULL,
  `tinggi` int NOT NULL,
  `berat` int NOT NULL,
  `agama` varchar(100) NOT NULL,
  `pend_terakhir` varchar(100) DEFAULT NULL,
  `no_ktp` varchar(50) NOT NULL,
  `no_kk` varchar(20) NOT NULL,
  `alamat_ktp` varchar(100) NOT NULL,
  `alamat_dom` varchar(100) NOT NULL,
  `telpon1` varchar(20) NOT NULL,
  `telpon2` varchar(20) NOT NULL,
  `no_telp_keluarga` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status_aktif` int NOT NULL,
  `tgl_pengajuan` date DEFAULT NULL,
  `tgl_keluar` date DEFAULT NULL,
  `alasan_keluar` varchar(100) NOT NULL,
  `ket_keluar` text NOT NULL,
  `status_pegawai` varchar(100) NOT NULL,
  `no_SK` varchar(100) DEFAULT NULL,
  `no_dplk` varchar(100) DEFAULT NULL,
  `fungsi` varchar(100) NOT NULL,
  `status_kwn` varchar(100) NOT NULL,
  `no_bpjs_kes` varchar(100) NOT NULL,
  `no_bpjs_tkerja` varchar(100) NOT NULL,
  `tgl_kerja` date DEFAULT NULL,
  `tgl_diangkat_pwtt` date DEFAULT NULL,
  `tgl_cuti` date DEFAULT NULL,
  `id_medis` varchar(100) NOT NULL,
  `no_strsip` varchar(100) DEFAULT NULL COMMENT 'Nomor STR & SIP',
  `tgl_strsip` varchar(15) DEFAULT NULL COMMENT 'Berlaku Nomor STR & SIP',
  `gol` varchar(100) NOT NULL,
  `sgt` varchar(100) NOT NULL,
  `id_eselon` varchar(100) NOT NULL,
  `tmt_sgt` varchar(100) NOT NULL,
  `tmt_gol` varchar(100) NOT NULL,
  `tmt_eselon` varchar(100) NOT NULL,
  `stat_pajak` varchar(100) NOT NULL,
  `tk_pajak` varchar(100) NOT NULL,
  `pjk_mulai` varchar(100) NOT NULL,
  `pjk_akhir` varchar(100) NOT NULL,
  `npwp` varchar(100) NOT NULL,
  `tgl_npwp` date DEFAULT NULL,
  `id_bank` varchar(23) DEFAULT NULL,
  `no_rek` varchar(100) DEFAULT NULL,
  `atas_nm` varchar(100) DEFAULT NULL,
  `image` varchar(100) DEFAULT NULL,
  `jatah_cuti` varchar(10) DEFAULT NULL,
  `bar_code` varchar(100) NOT NULL,
  `qr_code` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nik`, `nik_lama`, `nama`, `nm_pgl`, `gelar1`, `gelar2`, `jenis_kelamin`, `tpt_lahir`, `tgl_lahir`, `gol_dar`, `tinggi`, `berat`, `agama`, `pend_terakhir`, `no_ktp`, `no_kk`, `alamat_ktp`, `alamat_dom`, `telpon1`, `telpon2`, `no_telp_keluarga`, `email`, `status_aktif`, `tgl_pengajuan`, `tgl_keluar`, `alasan_keluar`, `ket_keluar`, `status_pegawai`, `no_SK`, `no_dplk`, `fungsi`, `status_kwn`, `no_bpjs_kes`, `no_bpjs_tkerja`, `tgl_kerja`, `tgl_diangkat_pwtt`, `tgl_cuti`, `id_medis`, `no_strsip`, `tgl_strsip`, `gol`, `sgt`, `id_eselon`, `tmt_sgt`, `tmt_gol`, `tmt_eselon`, `stat_pajak`, `tk_pajak`, `pjk_mulai`, `pjk_akhir`, `npwp`, `tgl_npwp`, `id_bank`, `no_rek`, `atas_nm`, `image`, `jatah_cuti`, `bar_code`, `qr_code`) VALUES
('PG_1407', 1234567, 0, 'kg Ucok', 'ucok', '', '', 'Pria', 'a', '2023-06-19', 'A', 1, 1, 'Islam', 'SD', '123', '123', 'asd', 'asd', '123', '123', '123', 'labib.ghozy165@gmail.com', 1, '0000-00-00', '0000-00-00', '', '', 'PWT', '-', '1', 'Non Medis / Umum', 'Tidak Kawin', '123', '123', '2023-06-21', '2023-06-19', '2023-06-23', 'Non Medis / Umum', '', '2024-02-28', '1', '3', 'FUNG', '2023-06-27', '2023-06-29', '2023-07-04', 'PT', 'K1', '2', '4', '123', '2023-06-21', 'BK_4', '123', 'ucok', NULL, '12', 'image/codeimage/barcodeimage/123.jpg', 'image/codeimage/qrcodeimage/1234567.png'),
('PG_1413', 12312312, 0, '123123123123123', '123123123123123', 'pmn', 'npm', 'Pria', '123123123123123', '2025-04-01', 'A', 123, 123, 'Kristen Protestan', 'SD', '1231231231231231', '1231231231231231', '1231231231231231', '1231231231231231', '1231231231231231', '1231231231231231', '1231231231231', 'fellychndr@gmail.com', 1, '0000-00-00', '0000-00-00', '', '', 'Mitra', '-', '1231231231231231', 'Manajemen', 'Kawin', '1231231231231231', '1231231231231231', '2025-04-25', '2025-04-25', '2025-04-25', 'Medis', '1231231231231231', '2025-04-25', '1', '0', 'STKL', '2025-04-25', '2025-04-25', '2025-04-25', 'KOM', 'K0', '1', '1', '1231231231231231', '2025-04-25', 'BK_1', '1231231231231231', '1231231231231231', NULL, '12', 'image/codeimage/barcodeimage/1231231231231231.jpg', 'image/codeimage/qrcodeimage/12312312.png'),
('PG_36', 20200007, 20189012, 'Yan Irawan', 'yan', '', '', 'Pria', 'Teluk Agung', '1700-05-08', 'O', 0, 0, 'Islam', 'S1', '1564584564654', '0', 'xxx', 'xxxx', '0254564154', '0254564154', '0254564154', 'yan.irawan1992@gmail.com', 1, '0000-00-00', '0000-00-00', '', '', 'PWTT', NULL, '7777777777', 'Non Medis / Umum', 'Kawin', '0254564154', '0254564154', '1900-12-12', '1899-12-31', '1900-07-01', 'NDS', '', '1900-03-18', '6', '4', 'STKL', '2020-03-11', '2023-03-18', '2022-04-01', 'PT', 'K1', '1', '12', '96.357.165.8.304-000', '0000-00-00', 'BK_7', '123614536135', 'Yan Irawan', NULL, '13', 'image/codeimage/barcodeimage/20200007.jpg', 'image/codeimage/qrcodeimage/20200007.png');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_approval`
--

CREATE TABLE `pegawai_approval` (
  `id_pegawai_approval` varchar(100) NOT NULL,
  `approval` varchar(100) NOT NULL,
  `pengajuan` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pegawai_approval`
--

INSERT INTO `pegawai_approval` (`id_pegawai_approval`, `approval`, `pengajuan`) VALUES
('APRV_10', 'PG_413', 'PG_1130'),
('APRV_11', 'PG_1077', 'PG_449'),
('APRV_12', 'PG_1077', 'PG_462'),
('APRV_13', 'PG_1130', 'PG_112'),
('APRV_14', 'PG_1130', 'PG_31'),
('APRV_15', 'PG_1130', 'PG_446'),
('APRV_16', 'PG_3', 'PG_1006'),
('APRV_17', 'PG_3', 'PG_704'),
('APRV_20', 'PG_1407', 'PG_361'),
('APRV_23', 'PG_1408', 'PG_1409'),
('APRV_24', 'PG_42', 'PG_41'),
('APRV_25', 'PG_42', 'PG_46'),
('APRV_26', 'PG_30', 'PG_35'),
('APRV_27', 'PG_30', 'PG_37'),
('APRV_28', 'PG_30', 'PG_39'),
('APRV_29', 'PG_36', 'PG_31'),
('APRV_30', 'PG_39', 'PG_35'),
('APRV_31', 'PG_39', 'PG_73'),
('APRV_9', 'PG_413', 'PG_1077');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_berkas`
--

CREATE TABLE `pegawai_berkas` (
  `id_pegawai_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `upload_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time_upload` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_berkas`
--

INSERT INTO `pegawai_berkas` (`id_pegawai_berkas`, `id_pegawai`, `id_berkas`, `upload_berkas`, `time_upload`) VALUES
('PB_000001', 'PG_1408', 'BS_10', 'ab75c6f41dedad8496715cdb527a8543.pdf', '2023-03-20 00:22:51');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_cuti`
--

CREATE TABLE `pegawai_cuti` (
  `id_pegawai_cuti` varchar(100) NOT NULL,
  `id_pegawai` varchar(100) NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `lama` smallint NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_akhir` date NOT NULL,
  `jns_cuti` varchar(100) NOT NULL,
  `pelaksanaan_cuti` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `status` tinyint NOT NULL,
  `tgl_input` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `pegawai_cuti`
--

INSERT INTO `pegawai_cuti` (`id_pegawai_cuti`, `id_pegawai`, `tgl_pengajuan`, `lama`, `tgl_mulai`, `tgl_akhir`, `jns_cuti`, `pelaksanaan_cuti`, `keterangan`, `status`, `tgl_input`) VALUES
('$#kEEp15@|12', 'PG_361', '2023-06-22', 2, '2023-06-22', '2023-06-23', 'khusus', 'Dalam Daerah', 'asdasd', 1, '2023-06-22 09:02:53');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_izin`
--

CREATE TABLE `pegawai_izin` (
  `id_pegawai_izin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_pengajuan` date NOT NULL,
  `lama` smallint NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_akhir` date NOT NULL,
  `id_jenis_izin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `lokasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `keterangan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint NOT NULL,
  `tgl_input` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_izin`
--

INSERT INTO `pegawai_izin` (`id_pegawai_izin`, `id_pegawai`, `tgl_pengajuan`, `lama`, `tgl_mulai`, `tgl_akhir`, `id_jenis_izin`, `lokasi`, `keterangan`, `status`, `tgl_input`) VALUES
('!^kEEp62()5', 'PG_102', '2023-03-30', 3, '2023-03-30', '2023-03-31', 'JI_13', NULL, 'asdadadad', 1, '2023-03-30 11:13:34'),
('#@MiLk77^&2', 'PG_30', '2023-03-29', 3, '2023-03-29', '2023-03-31', 'JI_1', NULL, 'nikah', 1, '2023-03-28 11:53:12'),
('#@thIs53()11', 'PG_41', '2023-06-24', 3, '2023-06-28', '2023-06-28', 'JI_1', NULL, 'asd', 2, '2023-06-24 03:36:28'),
('$#MiLk34()0', 'PG_46', '2023-03-28', 3, '2023-03-29', '2023-03-31', 'JI_1', NULL, 'wedding', 1, '2023-03-28 07:49:57'),
('%$NeeD70#@9', 'PG_100', '2023-04-01', 45, '2023-04-26', '2023-04-27', 'JI_12', NULL, 'asdasdqwe', 1, '2023-04-01 15:57:57'),
('&&kEEp70@|0', 'PG_46', '2023-03-28', 15, '2023-03-29', '2023-04-05', 'JI_11', NULL, 'a', 2, '2023-03-28 09:40:53'),
('&&lOaD31(*2', 'PG_41', '2023-03-28', 3, '2023-03-29', '2023-03-31', 'JI_10', NULL, 'asddd', 0, '2023-03-28 11:50:54'),
('&&rIDe34!^4', 'PG_100', '2023-03-29', 3, '2023-03-29', '2023-03-30', 'JI_8', NULL, 'aaaaasd', 1, '2023-03-29 13:14:38'),
('&+GoOd58&+2', 'PG_30', '2023-03-28', 3, '2023-03-29', '2023-03-31', 'JI_10', NULL, 'sunat', 2, '2023-03-28 10:48:36'),
('()lOaD77@!12', 'PG_41', '2023-06-24', 3, '2023-05-24', '2023-05-31', 'JI_1', NULL, 'A', 0, '2023-06-24 06:21:43'),
('(*GaMe77&+9', 'PG_100', '2023-04-01', 3, '2023-04-25', '2023-04-26', 'JI_1', NULL, 'qweqwe', 2, '2023-04-01 15:57:43'),
('?-StAy19&&10', 'PG_41', '2023-06-21', 3, '2023-06-21', '2023-06-22', 'JI_1', NULL, 'aa', 1, '2023-06-21 04:13:19'),
('?-thIs70#@10', 'PG_41', '2023-04-01', 3, '2023-04-25', '2023-05-02', 'JI_10', NULL, 'qweqweeqeqeqe', 0, '2023-04-01 16:22:00');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_jjg_pddk`
--

CREATE TABLE `pegawai_jjg_pddk` (
  `id_pegawai_jjg_pddk` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `jenjang_pendidikan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nm_jenjang_pendidikan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jurusan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tahun_lulus` int DEFAULT NULL,
  `no_ijazah` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_jjg_pddk`
--

INSERT INTO `pegawai_jjg_pddk` (`id_pegawai_jjg_pddk`, `id_pegawai`, `jenjang_pendidikan`, `nm_jenjang_pendidikan`, `jurusan`, `tahun_lulus`, `no_ijazah`) VALUES
('JP_1', 'PG_1407', 'D3', 'ss', 'sss', 2022, 'sdsad'),
('PJJP_1', 'PG_1', 'S2', 'STIE IPWI Jakarta', 'Magister Manajemen', 0, NULL),
('PJJP_10', 'PG_10', 'S1', 'STHB Hukum Bandung', 'Hukum', 2006, NULL),
('PJJP_100', 'PG_100', 'SLTA', 'STM', 'Elektronika', 1994, NULL),
('PJJP_1000', 'PG_1000', 'D3', 'POLTEKES TANJUNG PINANG', 'Kebidanan', 2015, NULL),
('PJJP_1001', 'PG_1001', 'D3', 'Akademi Keperawatan Yayasan Binalita Sudama', 'Keperawatan', 2005, NULL),
('PJJP_1002', 'PG_1002', 'S1', '', 'Profesi Ners.', 0, NULL),
('PJJP_1003', 'PG_1003', 'D3', 'Poltekkes Tg Pinang', 'Keperawatan', 0, NULL),
('PJJP_1004', 'PG_1004', 'SLTA', 'SMA Negeri 1 Tg. Balai Karimun', '', 1988, NULL),
('PJJP_1005', 'PG_1005', 'D3', 'Poltekkes Kemenkes Tg Pinang', 'Keperawatan', 2016, NULL),
('PJJP_1006', 'PG_1006', 'D3', 'Poltekes Kemenkes Jakartta III', 'Kebidanan', 2013, NULL),
('PJJP_1007', 'PG_1007', 'S1', 'UNIVERSITAS BATAM', 'Profesi Ners.', 2016, NULL),
('PJJP_1008', 'PG_1008', 'D3', 'Akper Univ. Batam', 'Keperawatan', 2009, NULL),
('PJJP_1009', 'PG_1009', 'D3', 'Universitas Muhammadiyah Ponorogo', 'Keperawatan', 2015, NULL),
('PJJP_101', 'PG_101', 'D1', 'DI', 'SEKRETARIS', 0, NULL),
('PJJP_1010', 'PG_1010', 'S1', 'STIKES PAYUNG NEGERI', 'Profesi Ners.', 2013, NULL),
('PJJP_1011', 'PG_1011', 'D3', 'Poltekkes Kemenkes Tanjung Pinang', 'Keperawatan', 2012, NULL),
('PJJP_1012', 'PG_1012', 'D3', 'Univ Batam', 'DIII Keperawatan', 2011, NULL),
('PJJP_1013', 'PG_1013', 'S1', 'Stikes Karimun Batam', 'Profesi Ners.', 2014, NULL),
('PJJP_1014', 'PG_1014', 'D3', 'Poltekkes Tg Pinang', 'DIII Keperawatan', 2017, NULL),
('PJJP_1015', 'PG_1015', 'D3', 'Stikes Hangtuah Tg Pinang', 'Keperawatan', 2016, NULL),
('PJJP_1016', 'PG_1016', 'D3', 'Kebidanan Maha Ratu Pekanbaru', 'Kebidanan', 2011, NULL),
('PJJP_1017', 'PG_1017', 'S1', 'Stikes  PMC Pekanbaru', 'Profesi Ners.', 2015, NULL),
('PJJP_1018', 'PG_1018', 'S1', 'Stikes Surya Mitra Husada Kediri', 'Profesi Ners.', 2017, NULL),
('PJJP_1019', 'PG_1019', 'D3', 'AKPER JALUR KHUSU DELI TUA MEDAN', 'Keperawatan', 2002, NULL),
('PJJP_102', 'PG_102', 'S1', 'UAD Yogyakarta', 'Profesi Apoteker', 2008, NULL),
('PJJP_1020', 'PG_1020', 'D3', 'AKPER YAYASAN PURNA BAKTI HUSADA BATUSANGKAR SUMBA', 'Keperawatan', 1999, NULL),
('PJJP_1021', 'PG_1021', 'D3', 'Akper Pemprov Jawa Tengah', 'Keperawatan', 2011, NULL),
('PJJP_1022', 'PG_1022', 'D3', 'UNIVERSITAS MUHAMMADIYAH RIAU', 'Keperawatan', 2015, NULL),
('PJJP_1023', 'PG_1023', 'S1', 'STIKES DELI HUSADA DELI DANTUA SMBIRING ME', 'Profesi Ners.', 2012, NULL),
('PJJP_1024', 'PG_1024', 'D3', '', 'Farmasi', 0, NULL),
('PJJP_1025', 'PG_1025', 'S1', 'Universitas Riau', 'Akutansi', 2016, NULL),
('PJJP_1026', 'PG_1026', 'D3', '', 'Farmasi', 0, NULL),
('PJJP_1027', 'PG_1027', 'S1', 'UNIV. AHMAD DAHLAN', 'Profesi Apoteker', 2009, NULL),
('PJJP_1028', 'PG_1028', 'D3', 'Yayasan Indah Medan', 'DIII Farmasi', 2015, NULL),
('PJJP_1029', 'PG_1029', 'S1', 'Sekolah Tinggi Ilmu Farmasi (STIFARM) Padang', 'Farmasi', 2014, NULL),
('PJJP_103', 'PG_103', 'D3', 'D3', 'Mesin', 2000, NULL),
('PJJP_1030', 'PG_1030', 'D3', 'Universitas Abdurrab', 'DIII Analis Farmasi', 2015, NULL),
('PJJP_1031', 'PG_1031', 'D3', 'Universitas Abdurrab', 'DIII Farmasi', 2018, NULL),
('PJJP_1032', 'PG_1032', 'D3', 'AKADEMI FARMASI PEMDA JAMBI', ' Farmasi', 2005, NULL),
('PJJP_1033', 'PG_1033', 'S1', 'Univ Muhammadiyah yogyakarta', 'Profesi Apoteker', 2019, NULL),
('PJJP_1034', 'PG_1034', 'D3', 'POLTEKES KEMENKES PANGKAL PINANG', 'Farmasi', 2014, NULL),
('PJJP_1035', 'PG_1035', 'D3', 'AKADEMI FARMASI DWI FARMA BUKIT TINGGI', 'Farmasi', 2013, NULL),
('PJJP_1036', 'PG_1036', 'D3', 'Univ. Widya Dharma Harapan Palembang', 'Farmasi', 2010, NULL),
('PJJP_1037', 'PG_1037', 'D3', 'Sekolah Tinggi Ilmu Farmasi Riau', 'Farmasi', 2022, NULL),
('PJJP_1038', 'PG_1038', 'D3', 'Akademi Analis Kesehatan Padang', 'Analis Kesehatan', 1998, NULL),
('PJJP_1039', 'PG_1039', 'D3', 'ANALIS KESEHATAN FAJAR PEKANBARU', 'Analis Kesehatan', 2012, NULL),
('PJJP_104', 'PG_104', 'SLTA', 'SMEA', 'TN', 1987, NULL),
('PJJP_1040', 'PG_1040', 'D3', 'Atro Sinar Amal Bhakti Medan', 'Radiologi', 2016, NULL),
('PJJP_1041', 'PG_1041', 'D3', 'IPB', 'Manajemen Usaha Boga', 0, NULL),
('PJJP_1042', 'PG_1042', 'D3', 'Poltekes Padang', 'Gizi', 2011, NULL),
('PJJP_1043', 'PG_1043', 'S1', 'Universitas Padjajaran', 'Sp Patologi Klinik', 2015, NULL),
('PJJP_1044', 'PG_1044', 'S1', 'Universitas Padjadjaran Bandung', 'Dokter Spesialis', 2014, NULL),
('PJJP_1045', 'PG_1045', 'D3', 'Akademi Kesehatan John Paul II Pekanbaru', 'Analis Kesehatan', 2017, NULL),
('PJJP_1046', 'PG_1046', 'D3', 'Akademi Kesehatan John Paul II Pekanbaru', 'Analis Kesehatan', 2017, NULL),
('PJJP_1047', 'PG_1047', 'SLTA', 'SMAK Pemda Tingkat I Jambi', 'Analis Kesehatan', 1993, NULL),
('PJJP_1048', 'PG_1048', 'D3', 'Akademi Analis Kesehatan Fajar Pekanbaru', 'Analis Kesehatan', 2013, NULL),
('PJJP_1049', 'PG_1049', 'D3', 'Akademi Teknik Radiodiagnostik & Terapy', 'DIII Radiologi', 2019, NULL),
('PJJP_105', 'PG_105', 'SLTA', 'STM', 'Listrik', 1999, NULL),
('PJJP_1050', 'PG_1050', 'S1', 'Universitas Airlangga', 'S1 Gizi', 2018, NULL),
('PJJP_1051', 'PG_1051', 'D3', 'Yayasan Fajar Abdurrab Pekanbaru', ' Analis Kesehatan', 2015, NULL),
('PJJP_1052', 'PG_1052', 'D3', 'Universitas Baiturrahmah Padang', 'Radiologi', 0, NULL),
('PJJP_1053', 'PG_1053', 'S1', 'STISIPOL Tg. Pinang', 'Administrasi Negara', 2010, NULL),
('PJJP_1054', 'PG_1054', 'SLTA', 'SMA Negeri Dabo Singkep', 'IPS', 1990, NULL),
('PJJP_1055', 'PG_1055', 'D3', ' Akademi Analis Kesehatan', 'Analis Kesehatan', 2012, NULL),
('PJJP_1056', 'PG_1056', 'D3', 'Universitas Abdurab Pekanbaru', 'Fisioterapi', 2017, NULL),
('PJJP_1057', 'PG_1057', 'D3', 'ANALIS KESEHATAN FAJAR PEKANBARU', 'Analis Kesehatan', 2012, NULL),
('PJJP_1058', 'PG_1058', 'S1', 'Universitas Widyatama Bandung', 'Akuntansi', 2002, NULL),
('PJJP_1059', 'PG_1059', 'D3', 'Stikes Hang Tuah Pekanbaru', 'Perekam Medis', 2014, NULL),
('PJJP_106', 'PG_106', 'SLTA', 'SMA YPK Toboali', '', 1995, NULL),
('PJJP_1060', 'PG_1060', 'S1', '', 'Ilmu Pendidikan', 0, NULL),
('PJJP_1061', 'PG_1061', 'D3', 'STIKES Hangtuah Pekanbaru', 'Perekam Medis', 2015, NULL),
('PJJP_1062', 'PG_1062', 'D3', 'STIKES DHARMA LANDBOUW PADANG', 'Perekam Medis', 2014, NULL),
('PJJP_1063', 'PG_1063', 'D3', 'APIKES IRIS PADANG', 'Perekam Medis', 2015, NULL),
('PJJP_1064', 'PG_1064', 'SLTA', 'SMA Negeri 1 Dabo Singkep', 'IPS', 1987, NULL),
('PJJP_1065', 'PG_1065', 'D3', 'Apikes Bandung', 'Perekam Medis', 2012, NULL),
('PJJP_1066', 'PG_1066', 'S1', 'STIE Cakrawala Karimun', 'Manajemen', 2022, NULL),
('PJJP_1067', 'PG_1067', 'S1', 'UNIVERSITAS PASUNDAN', 'Hubungan Internasional', 2007, NULL),
('PJJP_1068', 'PG_1068', 'D3', 'APIKES IRIS PADANG', 'Perekam Medis', 2016, NULL),
('PJJP_1069', 'PG_1069', 'SLTA', 'SMA Negeri 1 Dabo Singkep', '', 1987, NULL),
('PJJP_107', 'PG_107', 'SLTA', 'SLTA', 'Sos', 1994, NULL),
('PJJP_1070', 'PG_1070', 'D3', 'Stikes Dharma Landbouw', 'Perekam Medis', 2011, NULL),
('PJJP_1071', 'PG_1071', 'S1', 'Universitas Karimun', 'S1 Komunikasi', 2018, NULL),
('PJJP_1072', 'PG_1072', 'D3', 'STIKES HANG TUAH PEKANBARU', 'Perekam Medis', 2015, NULL),
('PJJP_1073', 'PG_1073', 'SLTA', 'SMEA Yaspika Tg. Balai Karimun', 'Keuangan', 1995, NULL),
('PJJP_1074', 'PG_1074', 'D3', 'STIKES DHARMA LANDBOUW PADANG', 'Perekam Medis', 2014, NULL),
('PJJP_1075', 'PG_1075', 'S1', 'Universitas Trisakti Jakarta', 'Profesi Dokter', 2011, NULL),
('PJJP_1076', 'PG_1076', 'S1', 'Universitas Terbuka', 'Akuntansi', 2018, NULL),
('PJJP_1077', 'PG_1077', 'SLTA', 'SMA Negeri 1 Mentok', '', 1993, NULL),
('PJJP_1078', 'PG_1078', 'SMK', 'SMK Bina Karya 2 Mentok', 'Akuntansi', 2000, NULL),
('PJJP_1079', 'PG_1079', 'S1', 'STMIK PALCPMTECH', 'Teknik Informatika', 2014, NULL),
('PJJP_108', 'PG_108', 'SLTA', 'SMEA', 'Akuntansi', 2001, NULL),
('PJJP_1080', 'PG_1080', 'S1', 'FK Universitas Andalas Padang', 'Profesi Dokter', 2014, NULL),
('PJJP_1081', 'PG_1081', 'SLTA', 'SMA Bina Karya Mentok', '', 1989, NULL),
('PJJP_1082', 'PG_1082', 'S1', 'Universitas Esa Unggul Jakarta', 'Gizi', 2016, NULL),
('PJJP_1083', 'PG_1083', 'S1', 'STIE Widya Wiwaha Yogyakarta', 'Akuntansi', 2004, NULL),
('PJJP_1084', 'PG_1084', 'D1', 'IAI/LPKIA Bandung', 'Sekretaris', 0, NULL),
('PJJP_1085', 'PG_1085', 'SLTA', 'SMAN 8 Cirebon', '', 1996, NULL),
('PJJP_1086', 'PG_1086', 'S1', 'STiKES Indonesia Maju Jakarta', 'Profesi Ners.', 2014, NULL),
('PJJP_1087', 'PG_1087', 'D3', 'Akper Mitra Adiguna Palembang', 'Keperawatan', 2007, NULL),
('PJJP_1088', 'PG_1088', 'D3', 'STIKEP PPNI Jawa Barat', 'Keperawatan', 2010, NULL),
('PJJP_1089', 'PG_1089', 'D3', 'Univ. Dian Nuswantoro Semarang', 'Perekam Medis', 2018, NULL),
('PJJP_109', 'PG_109', 'S1', 'S1', 'Ekonomi', 1999, NULL),
('PJJP_1090', 'PG_1090', 'S1', 'Univ Jendral Achmad Yani', 'Profesi Dokter Umum', 2020, NULL),
('PJJP_1091', 'PG_1091', 'S1', '', 'Profesi Dokter Umum', 0, NULL),
('PJJP_1092', 'PG_1092', 'S1', 'Univ Padjajaran', 'Profesi Dokter Umum', 2020, NULL),
('PJJP_1093', 'PG_1093', 'S1', 'Univ Tarumanegara Fakultas Kedokteran', 'Profesi Dokter Umum', 2021, NULL),
('PJJP_1094', 'PG_1094', 'S1', 'FK', 'Profesi Dokter', 0, NULL),
('PJJP_1095', 'PG_1095', 'S1', 'Universitas Muhammadiyah Palembang', 'Profesi Dokter Umum', 2019, NULL),
('PJJP_1096', 'PG_1096', 'S1', 'S1 Dokter Umum', '', 0, NULL),
('PJJP_1097', 'PG_1097', 'S1', '', 'Profesi Dokter', 0, NULL),
('PJJP_1098', 'PG_1098', 'S1', 'FK Univ. Kristen Maranatha Bandung', 'Profesi Dokter', 2011, NULL),
('PJJP_1099', 'PG_1099', 'D3', 'Akper YKY Yogyakarta', 'Keperawatan', 2008, NULL),
('PJJP_11', 'PG_11', 'SLTA', 'SMKN 1 Pangkalpinang', 'Akuntansi', 2009, NULL),
('PJJP_110', 'PG_110', 'SLTA', 'SMA', '', 0, NULL),
('PJJP_1100', 'PG_1100', 'D3', 'Akper Kesdam I/BB', 'Keperawatan', 2009, NULL),
('PJJP_1101', 'PG_1101', 'D3', 'Akper Mitra Adiguna Palembang', 'Keperawatan', 2005, NULL),
('PJJP_1102', 'PG_1102', 'S1', 'STiKES Rajawali Bandung', 'Profesi Ners.', 2016, NULL),
('PJJP_1103', 'PG_1103', 'D3', 'AKPER Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_1104', 'PG_1104', 'D3', 'Akper Sapta Karya Palembang', 'Keperawatan', 2010, NULL),
('PJJP_1105', 'PG_1105', 'D3', 'Poltekkes Bandung', 'Keperawatan', 2005, NULL),
('PJJP_1106', 'PG_1106', 'D3', 'STiKES Muhammadiyah Palembang', 'Keperawatan', 2009, NULL),
('PJJP_1107', 'PG_1107', 'SMK', 'SMEA Karya Mentok', 'Tata Usaha', 1992, NULL),
('PJJP_1108', 'PG_1108', 'D3', 'STMIK Bandung', 'Komputer Akuntansi', 1997, NULL),
('PJJP_1109', 'PG_1109', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2009, NULL),
('PJJP_111', 'PG_111', 'D3', 'D3 Keperawatan', 'Keperawatan', 2003, NULL),
('PJJP_1110', 'PG_1110', 'D3', 'Akper, Jakarta Timur', 'Keperawatan', 2009, NULL),
('PJJP_1111', 'PG_1111', 'D3', 'Apikes Iris Padang', 'Perekam Medis', 2016, NULL),
('PJJP_1112', 'PG_1112', 'S1', 'STiKES Muhammadiyah Palembang', 'Profesi Ners.', 2017, NULL),
('PJJP_1113', 'PG_1113', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2007, NULL),
('PJJP_1114', 'PG_1114', 'D3', 'AKPER HISARMA', 'Keperawatan', 2000, NULL),
('PJJP_1115', 'PG_1115', 'D3', 'Akper MH. Thamrin Jakarta', 'Keperawatan', 1997, NULL),
('PJJP_1116', 'PG_1116', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Kebidanan', 2015, NULL),
('PJJP_1117', 'PG_1117', 'S2', 'PPDS FK Universitas Udayana Bali', 'Spesialis Obgyn', 2020, NULL),
('PJJP_1118', 'PG_1118', 'S2', '', 'Spesialis Bedah', 0, NULL),
('PJJP_1119', 'PG_1119', 'S2', 'PPDS FK Undip Semarang', 'Spesialis Anak', 2018, NULL),
('PJJP_112', 'PG_112', 'SLTA', 'SMA', 'IPS', 1993, NULL),
('PJJP_1120', 'PG_1120', 'S2', '', 'Spesialis Mata', 0, NULL),
('PJJP_1121', 'PG_1121', 'S2', 'FK Unsri Palembang', 'Spesialis Obgyn', 2012, NULL),
('PJJP_1122', 'PG_1122', 'S2', 'PPDS Univ. Diponegoro Semarang', 'Spesialis Peny. Dalam', 2017, NULL),
('PJJP_1123', 'PG_1123', 'S2', 'Univ. Sebelas Maret Surakarta', 'Spesialis Anak', 2009, NULL),
('PJJP_1124', 'PG_1124', 'S2', 'Kedokteran-Internis', 'Sp. Penyakit Dalam', 0, NULL),
('PJJP_1125', 'PG_1125', 'S1', 'FKG UGM Yogjakarta', 'Profesi Dokter Gigi', 2011, NULL),
('PJJP_1126', 'PG_1126', 'D3', 'Akper Muhamadiyah Palembang', 'Keperawatan', 2003, NULL),
('PJJP_1127', 'PG_1127', 'D3', 'STIKES Muhammadiyah Palembang', 'Keperawatan', 2009, NULL),
('PJJP_1128', 'PG_1128', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_1129', 'PG_1129', 'D3', 'Akbid Bangka Belitung Pangkalpinang', 'Kebidanan', 2014, NULL),
('PJJP_113', 'PG_113', 'SLTA', 'SMA/SLTA', 'IPS', 1986, NULL),
('PJJP_1130', 'PG_1130', 'D3', 'STIKES Muhammadiyah Palembang', 'Keperawatan', 2009, NULL),
('PJJP_1131', 'PG_1131', 'D3', 'Stikes Muhammadiyah Palembang', 'Keperawatan', 2009, NULL),
('PJJP_1132', 'PG_1132', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2007, NULL),
('PJJP_1133', 'PG_1133', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2012, NULL),
('PJJP_1134', 'PG_1134', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_1135', 'PG_1135', 'D3', 'AKPER Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_1136', 'PG_1136', 'D3', 'Yayasan Keperawatan Yogyakarta', 'Keperawatan', 2007, NULL),
('PJJP_1137', 'PG_1137', 'S1', 'STiKES Surya Global Yogyakarta', 'Profesi Ners.', 2017, NULL),
('PJJP_1138', 'PG_1138', 'D3', 'Poltekkes Majapahit Mojokerto', 'Kebidanan', 2008, NULL),
('PJJP_1139', 'PG_1139', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_114', 'PG_114', 'SLTA', 'SMK YPK Toboali', 'Akuntansi', 2008, NULL),
('PJJP_1140', 'PG_1140', 'D3', 'Akbid Budi Mulia Palembang', 'Kebidanan', 2011, NULL),
('PJJP_1141', 'PG_1141', 'D3', 'Poltekkes Pangkalpinang', 'Farmasi', 2015, NULL),
('PJJP_1142', 'PG_1142', 'S1', 'FK Univ. Malahayati Bandar Lampung', 'Profesi Dokter', 2015, NULL),
('PJJP_1143', 'PG_1143', 'S2', 'PPDS FK Universitas Padjadjaran Bandung', 'Sp. K.F.R.', 2016, NULL),
('PJJP_1144', 'PG_1144', 'D3', 'STIKES Abdi Nusa Palembang', 'Analis Kesehatan', 2011, NULL),
('PJJP_1145', 'PG_1145', 'D3', 'Univ. Kader Bangsa Palembang', 'Farmasi', 2013, NULL),
('PJJP_1146', 'PG_1146', 'D3', 'Universitas Kader Bangsa Palembang', 'Radiologi', 2009, NULL),
('PJJP_1147', 'PG_1147', 'D3', 'Poltekkes Depkes Palembang', 'Analis Kesehatan', 2008, NULL),
('PJJP_1148', 'PG_1148', 'S1', 'Universitas Pancasila Jakarta', 'Profesi Apoteker', 2012, NULL),
('PJJP_1149', 'PG_1149', 'D3', 'Univ Kader Bangsa Palembang', '', 2021, NULL),
('PJJP_115', 'PG_115', 'SLTA', 'STM', 'Kons. Bangunan', 1995, NULL),
('PJJP_1150', 'PG_1150', 'D3', 'Politeknik Kesehatan Depkes Palembang', 'Farmasi', 2007, NULL),
('PJJP_1151', 'PG_1151', 'D3', 'STiKES Muhammadiyah Palembang', 'Fisioterapi', 2016, NULL),
('PJJP_1152', 'PG_1152', 'D3', 'STiKES Widya Dharma Palembang', 'Analis Kesehatan', 2010, NULL),
('PJJP_1153', 'PG_1153', 'SLTA', 'SMA Bina Bangsa Mentok', '', 1991, NULL),
('PJJP_1154', 'PG_1154', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'Farmasi', 2020, NULL),
('PJJP_1155', 'PG_1155', 'D3', '', 'Radiology', 0, NULL),
('PJJP_1156', 'PG_1156', 'S2', 'Univ. Muhammadiyah Yogyakarta', 'Manajemen RS', 2012, NULL),
('PJJP_1157', 'PG_1157', 'S1', 'STIE YKPN Yogyakarta', 'Akuntansi', 2009, NULL),
('PJJP_1158', 'PG_1158', 'S1', 'STIE IBEK Pangkalpinang', 'Akuntansi', 2007, NULL),
('PJJP_1159', 'PG_1159', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_116', 'PG_116', 'S1', 'Univ. Muhammadiyah Jakarta', 'Kedokteran', 2014, NULL),
('PJJP_1160', 'PG_1160', 'D3', 'Universitas Padjadjaran Bandung', 'Manajemen Informatika', 2001, NULL),
('PJJP_1161', 'PG_1161', 'S1', 'FK Universitas Airlangga Surabaya', 'Profesi Dokter Gigi', 2019, NULL),
('PJJP_1162', 'PG_1162', 'D3', 'Akbid Univ. Kade Bangsa Palembang', 'Kebidanan', 2013, NULL),
('PJJP_1163', 'PG_1163', 'SLTA', 'PAKET C', 'IPS', 2019, NULL),
('PJJP_1164', 'PG_1164', 'D3', 'ATMA LUHUR', 'Manajemen Informatika', 2014, NULL),
('PJJP_1165', 'PG_1165', 'SLTA', 'SMAN 3 Pangkalpinang', 'IPS', 2015, NULL),
('PJJP_1166', 'PG_1166', 'S1', 'Univ. Malahayati Bandar Lampung', 'Profesi Dokter', 2014, NULL),
('PJJP_1167', 'PG_1167', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2000, NULL),
('PJJP_1168', 'PG_1168', 'D3', 'AMIK ATMA LUHUR', 'Manajemen Informatika', 2009, NULL),
('PJJP_1169', 'PG_1169', 'SLTA', 'SMU NEGERI 1 PANGKALPINANG', '', 2003, NULL),
('PJJP_117', 'PG_117', 'SLTA', 'SMK N 2 Pangkalpinang', 'Tekhnik Listrik', 2018, NULL),
('PJJP_1170', 'PG_1170', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Farmasi', 2015, NULL),
('PJJP_1171', 'PG_1171', 'S1', 'FK UGM Yogyakarta', 'Profesi Dokter', 2002, NULL),
('PJJP_1172', 'PG_1172', 'D3', 'AMIK Atma Luhur Pangkalpinang', 'Akuntansi Komputer', 2009, NULL),
('PJJP_1173', 'PG_1173', 'S1', 'Univ. Widya Dharma Plg', 'Psikologi', 2004, NULL),
('PJJP_1174', 'PG_1174', 'S1', 'STIE PERTIBA Pangkalpinang', 'Manajemen', 2014, NULL),
('PJJP_1175', 'PG_1175', 'S1', 'STiKES Abdi Nusa Pangkalpinang', 'Kesehatan Masyarakat', 2015, NULL),
('PJJP_1176', 'PG_1176', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Gizi', 2014, NULL),
('PJJP_1177', 'PG_1177', 'S1', 'STIKES Ngudi Waluyo Ungaran', 'Profesi Ners.', 2015, NULL),
('PJJP_1178', 'PG_1178', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'D3 - Keperawatan', 2019, NULL),
('PJJP_1179', 'PG_1179', 'D3', 'Poltekes Kemenkes Malang', 'Keperawatan', 2021, NULL),
('PJJP_118', 'PG_118', 'D3', '', 'Manajemen Informatika', 0, NULL),
('PJJP_1180', 'PG_1180', 'S1', 'Profesi Ners.', 'Profesi Ners.', 2017, NULL),
('PJJP_1181', 'PG_1181', 'S1', 'STIK Bina Husada Palembang', 'Profesi Ners', 2012, NULL),
('PJJP_1182', 'PG_1182', 'D3', 'Akademi Keperawatan Pemerintah Kab Belitung', 'D3 - Keperawatan', 2018, NULL),
('PJJP_1183', 'PG_1183', 'D3', 'Akper Prima Jambi', 'Keperawatan', 2012, NULL),
('PJJP_1184', 'PG_1184', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2007, NULL),
('PJJP_1185', 'PG_1185', 'S1', 'FK UGM Yogyakarta', 'Profesi Dokter', 2016, NULL),
('PJJP_1186', 'PG_1186', 'S1', 'Universitas Muhammadiyah Yogyakarta', '', 2014, NULL),
('PJJP_1187', 'PG_1187', 'S1', 'FK Univ. Kristen Indonesia Jakarta', 'Profesi Dokter', 2012, NULL),
('PJJP_1188', 'PG_1188', 'S1', 'Universitas Kristen Indonesia', 'Dokter Umum', 2017, NULL),
('PJJP_1189', 'PG_1189', 'S1', 'FK Universitas Batam', '', 2013, NULL),
('PJJP_119', 'PG_119', 'D3', 'D3', '', 0, NULL),
('PJJP_1190', 'PG_1190', 'S1', 'Universitas Kristen Maranatha', 'Profesi Dokter Umum', 2007, NULL),
('PJJP_1191', 'PG_1191', 'D3', 'STiKES Hang Tuah Pekanbaru', 'Perekam Medis', 2019, NULL),
('PJJP_1192', 'PG_1192', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_1193', 'PG_1193', 'D3', 'Univ. Muhammadiyah Malang', 'Keperawatan', 2018, NULL),
('PJJP_1194', 'PG_1194', 'S1', 'STIK Bina Husada Palembang', 'Profesi NERS', 2014, NULL),
('PJJP_1195', 'PG_1195', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_1196', 'PG_1196', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2007, NULL),
('PJJP_1197', 'PG_1197', 'S1', 'Profesi Ners Stikes Rajawali Bandung', '', 2018, NULL),
('PJJP_1198', 'PG_1198', 'D3', 'STiKES Bhakti Kencana Bandung', 'Kebidanan', 2013, NULL),
('PJJP_1199', 'PG_1199', 'D3', 'Akper Aisyiyah Palembang', 'Keperawatan', 2014, NULL),
('PJJP_12', 'PG_12', 'D4', 'STKS Bandung', 'Pekerjaan Sosial', 2014, NULL),
('PJJP_120', 'PG_120', 'SLTA', 'SMA', 'Ipa', 2006, NULL),
('PJJP_1200', 'PG_1200', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2012, NULL),
('PJJP_1201', 'PG_1201', 'D3', 'Uiversitas Batam Kep. Riau', 'Keperawatan', 2011, NULL),
('PJJP_1202', 'PG_1202', 'D3', 'Akper Pangkalpinang', '', 2018, NULL),
('PJJP_1203', 'PG_1203', 'D3', 'Universitas Batam Kepulauan Riau', 'Keperawatan', 2011, NULL),
('PJJP_1204', 'PG_1204', 'D3', 'STIK Bina Husada Palembang', 'Kebidanan', 2014, NULL),
('PJJP_1205', 'PG_1205', 'S1', 'FK Univ. Muhammadiyah Jakarta', 'Profesi Dokter', 2014, NULL),
('PJJP_1206', 'PG_1206', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2012, NULL),
('PJJP_1207', 'PG_1207', 'D3', 'Akper Sapta Karya Palembang', 'Keperawatan', 2012, NULL),
('PJJP_1208', 'PG_1208', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1209', 'PG_1209', 'S1', 'STiKES Aisyiyah Yogyakarta', 'Profesi Ners.', 2012, NULL),
('PJJP_121', 'PG_121', 'SLTA', 'SMU', 'IPS', 2003, NULL),
('PJJP_1210', 'PG_1210', 'S1', 'Universitas Indonesia Jakarta', 'Kesehatan Masyarakat', 2013, NULL),
('PJJP_1211', 'PG_1211', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2011, NULL),
('PJJP_1212', 'PG_1212', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_1213', 'PG_1213', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2012, NULL),
('PJJP_1214', 'PG_1214', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Gizi', 2014, NULL),
('PJJP_1215', 'PG_1215', 'S1', 'Fakultas Kedokteran Universitas Jambi', '', 2016, NULL),
('PJJP_1216', 'PG_1216', 'S2', 'PPDS FK USU Medan', 'Spesialis Anak', 2016, NULL),
('PJJP_1217', 'PG_1217', 'S1', 'FK Universitas Malahayati Lampung', 'Profesi Dokter', 2014, NULL),
('PJJP_1218', 'PG_1218', 'S1', 'FK Universitas Kristen Krida Wacana Jakarta', 'Profesi Dokter Umum', 2019, NULL),
('PJJP_1219', 'PG_1219', 'S1', 'Fakultas Kedokteran-Universitas Yarsi', 'Profesi Dokter', 2014, NULL),
('PJJP_122', 'PG_122', 'D2', 'D2', 'AK', 1997, NULL),
('PJJP_1220', 'PG_1220', 'S2', 'FK Univ Sriwijaya', 'PPDS', 2021, NULL),
('PJJP_1221', 'PG_1221', 'S1', 'Univ. Kristen Krida Wacana Jakarta', 'Profesi Dokter', 2015, NULL),
('PJJP_1222', 'PG_1222', 'S1', '', 'Dokter Gigi', 0, NULL),
('PJJP_1223', 'PG_1223', 'D3', 'Akper Syuhada Padangsidimpuan', 'Keperawatan', 2009, NULL),
('PJJP_1224', 'PG_1224', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_1225', 'PG_1225', 'SMK', 'SMEA Negeri Sungailiat', 'Manajemen', 1990, NULL),
('PJJP_1226', 'PG_1226', 'SLTA', 'SMU Mentok', '', 1989, NULL),
('PJJP_1227', 'PG_1227', 'S1', 'Universitas Sriwijaya Palembang', 'Teknik Kimia', 2009, NULL),
('PJJP_1228', 'PG_1228', 'SPK', 'SPK Glugur Medan', 'Keperawatan', 1994, NULL),
('PJJP_1229', 'PG_1229', 'SLTA', 'SKB Kab. Bangka', 'IPS', 2010, NULL),
('PJJP_123', 'PG_123', 'SLTA', 'SMA Sederajat', '', 2006, NULL),
('PJJP_1230', 'PG_1230', 'D3', 'Akbid YAPPI Sragen Jateng', 'Kebidanan', 2010, NULL),
('PJJP_1231', 'PG_1231', 'D3', 'STiKES Rajawali Bandung', 'Analis Kesehatan', 2015, NULL),
('PJJP_1232', 'PG_1232', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_1233', 'PG_1233', 'SLTA', 'SMU Jebus', '', 1992, NULL),
('PJJP_1234', 'PG_1234', 'S1', 'Univ Andalas Padang Sumbar', 'Profesi Apoteker', 2009, NULL),
('PJJP_1235', 'PG_1235', 'SLTA', 'SMU Bhakti Jebus', '', 2001, NULL),
('PJJP_1236', 'PG_1236', 'SLTA', 'SMU Bakti Parit Tiga', '', 1999, NULL),
('PJJP_1237', 'PG_1237', 'SLTA', 'SMAN 1 Jebus', 'IPS', 1997, NULL),
('PJJP_1238', 'PG_1238', 'SLTA', 'MA Midanutakim Jombang, Jatim', '', 1992, NULL),
('PJJP_1239', 'PG_1239', 'D3', 'Stikes Harapan Bangsa Purwokerto', 'Keperawatan', 2006, NULL),
('PJJP_124', 'PG_124', 'D3', 'D3 Elektromedik', 'Elektromedis', 2011, NULL),
('PJJP_1240', 'PG_1240', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2005, NULL),
('PJJP_1241', 'PG_1241', 'D3', 'STEI Rawamangun Jakarta', 'Akuntansi', 2003, NULL),
('PJJP_1242', 'PG_1242', 'D3', 'Akper Aisyiyah Palembang', 'Keperawatan', 2010, NULL),
('PJJP_1243', 'PG_1243', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2005, NULL),
('PJJP_1244', 'PG_1244', 'SLTA', 'Paket C Jebus', '', 2009, NULL),
('PJJP_1245', 'PG_1245', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Farmasi', 2013, NULL),
('PJJP_1246', 'PG_1246', 'SMK', 'SMK YPE Kroya', 'Manajemen', 1991, NULL),
('PJJP_1247', 'PG_1247', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2001, NULL),
('PJJP_1248', 'PG_1248', 'D3', 'Akper Ngridi Waluyo Semarang', 'Keperawatan', 1998, NULL),
('PJJP_1249', 'PG_1249', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2008, NULL),
('PJJP_125', 'PG_125', 'SLTA', 'SMA YPK Toboali', 'Akuntansi', 2004, NULL),
('PJJP_1250', 'PG_1250', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2010, NULL),
('PJJP_1251', 'PG_1251', 'S1', 'STiKES Citra Delima Babel', 'Keperawatan', 2016, NULL),
('PJJP_1252', 'PG_1252', 'D3', 'Politeknik Piksi Ganesha Bandung', 'Perekam Medis', 2014, NULL),
('PJJP_1253', 'PG_1253', '', '', '', 0, NULL),
('PJJP_1254', 'PG_1254', 'S1', 'Universitas Jambi', 'Profesi Dokter Umum', 2018, NULL),
('PJJP_1255', 'PG_1255', 'S1', '', 'Profesi Dokter Umum', 0, NULL),
('PJJP_1256', 'PG_1256', 'S1', 'Univ Yarsi Jakarta Pusat', 'Profesi Dokter Umum', 2020, NULL),
('PJJP_1257', 'PG_1257', 'S1', 'Univrsitas Andalas, Padang', 'S1-Dokter Umum', 2019, NULL),
('PJJP_1258', 'PG_1258', 'S1', 'FK UNSRI Palembang', 'Profesi Dokter', 1988, NULL),
('PJJP_1259', 'PG_1259', 'S1', 'FK Kedokteran Gigi Univ. Muhammadiyah Yogyakarta', 'Profesi Dokter Gigi', 2017, NULL),
('PJJP_126', 'PG_126', 'S1', 'S1', 'Ekonomi', 1999, NULL),
('PJJP_1260', 'PG_1260', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2008, NULL),
('PJJP_1261', 'PG_1261', 'SLTA', 'SMKN 2 Bandung', 'Teknik Mesin', 2007, NULL),
('PJJP_1262', 'PG_1262', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2009, NULL),
('PJJP_1263', 'PG_1263', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_1264', 'PG_1264', 'D3', 'Universitas Kader Bangsa Palembang', 'Farmasi', 2013, NULL),
('PJJP_1265', 'PG_1265', 'D3', 'Universitas Padjajaran Bandung', 'Adm Sekretaris', 2003, NULL),
('PJJP_1266', 'PG_1266', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Gizi', 2015, NULL),
('PJJP_1267', 'PG_1267', 'SLTA', 'SMU Muhammadiyah Toboali', '', 2007, NULL),
('PJJP_1268', 'PG_1268', 'D3', 'STIE Inaba Bandung', 'Akuntansi', 2000, NULL),
('PJJP_1269', 'PG_1269', 'D1', 'STMIK IGI Bandung', 'Komputer Akuntansi', 2000, NULL),
('PJJP_127', 'PG_127', 'SLTA', 'SMA TH 1999', 'IPS', 1991, NULL),
('PJJP_1270', 'PG_1270', 'D3', 'Univ. Kader Bangsa Palembang', 'Analis Kesehatan', 2015, NULL),
('PJJP_1271', 'PG_1271', 'D3', 'Akbid Bangka Belitung', 'Kebidanan', 2015, NULL),
('PJJP_1272', 'PG_1272', 'D3', 'Univ. Kader Bangsa Palembang', 'Analis Kesehatan', 2014, NULL),
('PJJP_1273', 'PG_1273', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2008, NULL),
('PJJP_1274', 'PG_1274', 'SPK', 'SPK Pemkab. Bangka', 'Keperawatan', 2008, NULL),
('PJJP_1275', 'PG_1275', 'S1', 'UNPAD Bandung', 'Profesi Apoteker', 2012, NULL),
('PJJP_1276', 'PG_1276', 'D3', 'Akademi Keperawatan Pangkalpinang', 'Keperawatan', 2009, NULL),
('PJJP_1277', 'PG_1277', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_1278', 'PG_1278', 'D3', 'Akper Kebonjati Bandung', 'Keperawatan', 2011, NULL),
('PJJP_1279', 'PG_1279', 'SMK', 'SMK Yapenkop Toboali', 'Akuntansi', 2004, NULL),
('PJJP_128', 'PG_128', 'SLTA', 'STM Bangunan', 'Gedung', 1975, NULL),
('PJJP_1280', 'PG_1280', 'SLTA', 'SMAN 1 Toboli', '', 1996, NULL),
('PJJP_1281', 'PG_1281', 'D3', 'Akper Muhammadiyah Palembang', 'Keperawatan', 2009, NULL),
('PJJP_1282', 'PG_1282', 'S1', 'STiKES Bina Husada Palembang', 'Keperawatan', 2012, NULL),
('PJJP_1283', 'PG_1283', 'D3', 'Universitas Respati Yogyakarta', 'Kebidanan', 2013, NULL),
('PJJP_1284', 'PG_1284', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1285', 'PG_1285', 'D3', 'Poltekkes Kemenkes Palembang', 'Keperawatan', 2009, NULL),
('PJJP_1286', 'PG_1286', 'SMK', 'STM Negeri Pangkalpinang', 'Mesin Produksi', 1991, NULL),
('PJJP_1287', 'PG_1287', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1288', 'PG_1288', 'D3', 'Politeknik Piksi Ganesha Bandung', 'Adm & Keuangan', 2014, NULL),
('PJJP_1289', 'PG_1289', 'D3', 'Akper Pemkab Belitung', 'Keperawatan', 2016, NULL),
('PJJP_129', 'PG_129', 'SLTA', 'SMK 2 1996', 'Bangunan', 1996, NULL),
('PJJP_1290', 'PG_1290', 'D3', 'Akper Pemkab Belitung', 'Keperawatan', 2016, NULL),
('PJJP_1291', 'PG_1291', 'D3', 'Akper Pemkab Belitung', 'Keperawatan', 2009, NULL),
('PJJP_1292', 'PG_1292', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'Kebidanan', 2020, NULL),
('PJJP_1293', 'PG_1293', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_1294', 'PG_1294', 'S1', 'Profesi Dokter FK Univ. Baturahman', 'Profesi Dokter', 2017, NULL),
('PJJP_1295', 'PG_1295', 'S1', 'FK Univ. Sam Ratulangi Manado', 'Profesi Dokter', 2017, NULL),
('PJJP_1296', 'PG_1296', 'S1', 'Univ. Kristen Krida Wacana Jakarta', 'Profesi Dokter', 2016, NULL),
('PJJP_1297', 'PG_1297', 'S1', 'FK Universitas Muhammadiyah Yogyakarta', 'Profesi Dokter', 2014, NULL),
('PJJP_1298', 'PG_1298', 'S1', 'Universitas Sebelas Maret', 'Profesi Dokter Umum', 2018, NULL),
('PJJP_1299', 'PG_1299', 'D3', 'STIK Jenderal Achmad Yani Cimahi', 'Analis Kesehatan', 2015, NULL),
('PJJP_13', 'PG_13', 'D3', 'D3', 'Komputer Akuntansi', 2013, NULL),
('PJJP_130', 'PG_130', 'D3', '', 'Umum', 0, NULL),
('PJJP_1300', 'PG_1300', 'D3', 'AKPER Tanjung Pandan', 'Keperawatan', 2012, NULL),
('PJJP_1301', 'PG_1301', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_1302', 'PG_1302', 'D3', 'Akper Pemkab Belitung', 'Keperawatan', 2016, NULL),
('PJJP_1303', 'PG_1303', 'S1', 'Institut Sains dan Teknologi Nasional Jakarta', 'Profesi Apoteker', 2016, NULL),
('PJJP_1304', 'PG_1304', 'SPK', 'SPK Pemda Kab. Belitung', 'Keperawatan', 2001, NULL),
('PJJP_1305', 'PG_1305', 'D3', 'STIKES PHI Jakarta', 'Keperawatan', 2011, NULL),
('PJJP_1306', 'PG_1306', 'SLTA', 'MAN Tg. Pandan Belitung', '', 2005, NULL),
('PJJP_1307', 'PG_1307', 'SMK', 'SMKN 1 Tanjungpandan', 'Akuntansi', 2007, NULL),
('PJJP_1308', 'PG_1308', 'D3', 'Akper Belitung', 'Keperawatan', 2009, NULL),
('PJJP_1309', 'PG_1309', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_131', 'PG_131', 'SMP', '', '', 0, NULL),
('PJJP_1310', 'PG_1310', 'D3', 'Universitas Islam Sultan Agung Semarang', 'Kebidanan', 2010, NULL),
('PJJP_1311', 'PG_1311', 'D3', 'Akademi Keperawatan Tanjung Pandan', 'Keperawatan', 2012, NULL),
('PJJP_1312', 'PG_1312', 'D3', 'Sekolah Tinggi Analis Bakti Asih Bandung', 'Analis Kesehatan', 2011, NULL),
('PJJP_1313', 'PG_1313', 'S1', 'UII Yogyakarta', 'Ekonomi Pembangunan', 2004, NULL),
('PJJP_1314', 'PG_1314', 'D3', 'Akademi Keperawatan Pemerintah Kabupaten Belitung', 'Keperawatan', 2016, NULL),
('PJJP_1315', 'PG_1315', 'D3', '', 'Farmasi', 2013, NULL),
('PJJP_1316', 'PG_1316', 'D3', 'Akademi Farmasi Harapan Palembang', 'Farmasi', 2013, NULL),
('PJJP_1317', 'PG_1317', 'D3', 'Akper Tanjungpandan', 'Keperawatan', 2004, NULL),
('PJJP_1318', 'PG_1318', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_1319', 'PG_1319', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_132', 'PG_132', 'D3', 'D3 Keperawatan', 'Keperawatan', 2013, NULL),
('PJJP_1320', 'PG_1320', 'D3', 'Akper Raflesia Depok', 'Keperawatan', 2004, NULL),
('PJJP_1321', 'PG_1321', 'SMK', 'SMKN 1 Tanjung Pandan', 'Adm. Perkantoran', 2009, NULL),
('PJJP_1322', 'PG_1322', 'S1', 'Universitas Terbuka', 'Akuntansi', 2022, NULL),
('PJJP_1323', 'PG_1323', 'D3', 'Akper Pemkab Belitung', 'Keperawatan', 2014, NULL),
('PJJP_1324', 'PG_1324', 'D4', 'Universitas Kadiri Kediri', 'Kebidanan', 2017, NULL),
('PJJP_1325', 'PG_1325', 'SLTA', 'SLTA PGRI', '', 2006, NULL),
('PJJP_1326', 'PG_1326', 'D3', 'Akper Tanjung Pandan Belitung', 'Keperawatan', 2005, NULL),
('PJJP_1327', 'PG_1327', 'D3', 'Poltekkes Bandung', 'Keperawatan', 2004, NULL),
('PJJP_1328', 'PG_1328', 'D3', 'Univ. Widya Dharma Palembang', 'Analis Kesehatan', 2008, NULL),
('PJJP_1329', 'PG_1329', 'S1', 'Univ. Islam Indonesia Yogyakarta', 'Profesi Apoteker', 2012, NULL),
('PJJP_133', 'PG_133', 'D3', 'D3 Keperawatan', 'Keperawatan', 2002, NULL),
('PJJP_1330', 'PG_1330', 'D3', 'Akper Yayasan UKI Jakarta', 'Keperawatan', 2013, NULL),
('PJJP_1331', 'PG_1331', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2003, NULL),
('PJJP_1332', 'PG_1332', 'SLTA', 'Paket C SKB Sungailiat', 'IPS', 2009, NULL),
('PJJP_1333', 'PG_1333', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1334', 'PG_1334', 'S1', 'FE UBB (Universitas Bangka Belitung)', 'Akuntansi', 2018, NULL),
('PJJP_1335', 'PG_1335', 'S1', 'FK Univ. Malahayati Bandar Lampung', 'Profesi Dokter', 2018, NULL),
('PJJP_1336', 'PG_1336', 'S1', 'FK UNSRI Palembang', 'Profesi Dokter', 1998, NULL),
('PJJP_1337', 'PG_1337', 'D3', 'Apikes Bandung', 'Perekam Medis', 2011, NULL),
('PJJP_1338', 'PG_1338', 'D3', 'Akbid Sungailiat', 'Kebidanan', 2013, NULL),
('PJJP_1339', 'PG_1339', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Farmasi', 2015, NULL),
('PJJP_134', 'PG_134', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_1340', 'PG_1340', 'D3', 'Stikes PHI Jakarta', 'Keperawatan', 2012, NULL),
('PJJP_1341', 'PG_1341', 'SLTA', 'SMKN 2 Pangkalpinang', 'Mesin', 1997, NULL),
('PJJP_1342', 'PG_1342', 'SLTA', 'SPK Depkes Palembang', 'Keperawatan', 1997, NULL),
('PJJP_1343', 'PG_1343', 'D3', 'STiKES A Yani Bandung', 'Keperawatan', 2009, NULL),
('PJJP_1344', 'PG_1344', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2003, NULL),
('PJJP_1345', 'PG_1345', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2003, NULL),
('PJJP_1346', 'PG_1346', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2010, NULL),
('PJJP_1347', 'PG_1347', 'D3', 'Stikes Dharma Husada Bandung', 'Keperawatan', 2010, NULL),
('PJJP_1348', 'PG_1348', 'D3', 'Akbid Sungailiat', 'Kebidanan', 2012, NULL),
('PJJP_1349', 'PG_1349', 'D3', 'STMIK Pranata Bekasi', 'Manajemen Informatika', 2007, NULL),
('PJJP_135', 'PG_135', 'S2', 'Universitas Sriwijaya', 'Spesialis Anestesi', 2021, NULL),
('PJJP_1350', 'PG_1350', 'D3', 'Stikes Rajawali Bandung', 'Analis Kesehatan', 2012, NULL),
('PJJP_1351', 'PG_1351', 'SMP', 'MTS Sanawiyah Belinyu', '', 1983, NULL),
('PJJP_1352', 'PG_1352', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2005, NULL),
('PJJP_1353', 'PG_1353', 'D3', '', 'Farmasi', 0, NULL),
('PJJP_1354', 'PG_1354', 'D3', 'Akper Pemkot Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1355', 'PG_1355', 'SLTA', 'SMA N 1 Belinyu', '', 1992, NULL),
('PJJP_1356', 'PG_1356', 'S1', 'Universitas Terbuka', 'Administrasi Publik', 2022, NULL),
('PJJP_1357', 'PG_1357', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1358', 'PG_1358', 'D3', 'D3 Keperawatan', 'Keperawatan', 2013, NULL),
('PJJP_1359', 'PG_1359', 'S1', 'S1 Profesi', 'Dokter Gigi', 2013, NULL),
('PJJP_136', 'PG_136', 'D3', 'D3 Keperawatan', 'Keperawatan', 2008, NULL),
('PJJP_1360', 'PG_1360', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_1361', 'PG_1361', 'D3', 'D3', 'Keperawatan', 2013, NULL),
('PJJP_1362', 'PG_1362', 'D3', 'Akfar Harapan Palembang', 'Farmasi', 2002, NULL),
('PJJP_1363', 'PG_1363', 'SLTA', 'SMA Negeri 3 Pangkalpinang', 'IPA', 2014, NULL),
('PJJP_1364', 'PG_1364', 'S1', 'FK Unsri Palembang', 'Profesi Dokter', 1991, NULL),
('PJJP_1365', 'PG_1365', 'S1', 'Universitas Tarumanegara Jakarta', 'Profesi Kedokteran', 2013, NULL),
('PJJP_1366', 'PG_1366', 'S1', 'Universitas Muhammadiyah Yogyakarta', 'Profesi Dokter', 2016, NULL),
('PJJP_1367', 'PG_1367', 'S1', 'Universitas Sriwijaya', 'Profesi Dokter Umum', 2019, NULL),
('PJJP_1368', 'PG_1368', 'S1', 'Univ Kristen Krida Wacana', 'Profesei Kedokteran', 2020, NULL),
('PJJP_1369', 'PG_1369', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_137', 'PG_137', 'D3', 'D3 Keperawatan', 'Keperawatan', 2011, NULL),
('PJJP_1370', 'PG_1370', 'D3', 'Poltekes Kemenkes Pk.pinang', 'Farmasi', 2015, NULL),
('PJJP_1371', 'PG_1371', 'D3', 'D3', 'Kebidanan', 2013, NULL),
('PJJP_1372', 'PG_1372', 'D4', 'D4 Informatika RM', 'Perekam Medis', 2012, NULL),
('PJJP_1373', 'PG_1373', 'D3', 'D3', 'Farmasi', 2013, NULL),
('PJJP_1374', 'PG_1374', 'S1', 'Sekolah Tinggi Farmasi Bandung', 'Profesi Apoteker', 2014, NULL),
('PJJP_1375', 'PG_1375', 'S1', 'S1 Ners', 'Profesi Ners.', 2018, NULL),
('PJJP_1376', 'PG_1376', 'D3', 'STiKES Pembina Palembang', 'Kebidanan', 2015, NULL),
('PJJP_1377', 'PG_1377', 'D3', 'D3', 'Analis Kesehatan', 2013, NULL),
('PJJP_1378', 'PG_1378', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Farmasi', 2017, NULL),
('PJJP_1379', 'PG_1379', 'D3', 'Apikes Harapan Palembang', 'Perekam Medis', 2014, NULL),
('PJJP_138', 'PG_138', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_1380', 'PG_1380', 'D3', 'Akper Berkala Widya Husada Jakarta', 'Keperawatan', 2010, NULL),
('PJJP_1381', 'PG_1381', 'S1', 'S1. Dr. S2. MEN, RS', 'Umum', 1987, NULL),
('PJJP_1382', 'PG_1382', 'D3', 'Akademi Manajemen Administrasi Yogyakarta', 'Adm Obat & Farmasi', 2011, NULL),
('PJJP_1383', 'PG_1383', 'D3', 'STiKES PHI Jakarta', 'Keperawatan', 2012, NULL),
('PJJP_1384', 'PG_1384', 'D3', 'Sekolah Tinggi Analis Bakti Asih (STABA)', 'Analis Kesehatan', 2017, NULL),
('PJJP_1385', 'PG_1385', 'S1', 'Universitas Malahayati Bandar Lampung', 'Profesi Dokter Umum', 2009, NULL),
('PJJP_1386', 'PG_1386', 'SMF', 'SMF Bumi Siliwangi Bandung', 'Farmasi', 1995, NULL),
('PJJP_1387', 'PG_1387', 'S1', 'Universitas Muhammadiyah Purwekerto', 'Profesi Apoteker', 2012, NULL),
('PJJP_1388', 'PG_1388', 'D3', 'Akbid Bangka Belitung Pangkalpinang', 'Kebidanan', 2011, NULL),
('PJJP_1389', 'PG_1389', 'D3', 'Universitas Abdurrab Pekanbaru', 'Keperawatan', 2015, NULL),
('PJJP_139', 'PG_139', 'S1', 'Kedokteran', 'Kedokteran', 2018, NULL),
('PJJP_1390', 'PG_1390', 'S1', 'Universitas Terbuka Tangerang Selatan', 'Adm Publik', 2017, NULL),
('PJJP_1391', 'PG_1391', 'D3', 'Poltekkes Kemenkes Tanjungpinang', 'Keperawatan', 2016, NULL),
('PJJP_1392', 'PG_1392', 'S1', 'Univ Muhammadiyah Sumatera Utara', 'Profesi Dokter Umum', 2020, NULL),
('PJJP_1393', 'PG_1393', 'S1', 'FK Universitas Batam Kep. Riau', 'Profesi Dokter', 2015, NULL),
('PJJP_1394', 'PG_1394', 'S1', 'Univ. Malahayati Bandar Lampung', 'Profesi Dokter', 2015, NULL),
('PJJP_1395', 'PG_1395', 'S1', 'Universitas Andalas Padang', 'Profesi Dokter', 2014, NULL),
('PJJP_1396', 'PG_1396', 'S1', 'Univ Baitturahman Padang', 'Dokter Gigi', 2018, NULL),
('PJJP_1397', 'PG_1397', 'D3', 'Poltekkes Kemenkes Riau', 'Keperawatan', 2011, NULL),
('PJJP_1398', 'PG_1398', 'D3', 'Poltekkes Kemenkes Tanjungpinang', 'Keperawatan', 2017, NULL),
('PJJP_1399', 'PG_1399', 'SLTA', 'SMAN 4 Kundur', 'IPA', 2013, NULL),
('PJJP_14', 'PG_14', 'S2', '', 'MMRs', 0, NULL),
('PJJP_140', 'PG_140', 'D3', 'Akper Hang Tuah Jakarta', 'Keperawatan', 2011, NULL),
('PJJP_1400', 'PG_1400', 'D3', 'AKBID Anugerah Bintan Tanjungpinang', 'Kebidanan', 2016, NULL),
('PJJP_1401', 'PG_1401', 'SLTA', 'SMAN 4 Kundur', 'IPS', 2011, NULL),
('PJJP_1402', 'PG_1402', 'S1', 'Universitas Jember Jawa Timur', 'Profesi Apoteker', 2019, NULL),
('PJJP_1403', 'PG_1403', 'D3', 'Poltekes Tanjung Pinang', 'Keperawatan', 2021, NULL),
('PJJP_1404', 'PG_1404', 'D3', 'Akademi Farmasi Indah Medan', 'Farmasi', 2010, NULL),
('PJJP_1405', 'PG_1405', 'SPK', 'SPK TNI AL Tanjung Pinang', 'Keperawatan', 2001, NULL),
('PJJP_1406', 'PG_1406', 'D3', 'Yayasan Fajar Pekan Baru', 'Analis', 2018, NULL),
('PJJP_141', 'PG_141', 'D4', 'D4', 'Keperawatan', 2014, NULL),
('PJJP_142', 'PG_142', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_143', 'PG_143', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_144', 'PG_144', 'S1', 'UMJ', 'Kedokteran', 2011, NULL),
('PJJP_145', 'PG_145', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2019, NULL),
('PJJP_146', 'PG_146', 'D3', 'D3 Keperawatan', 'Keperawatan', 2002, NULL),
('PJJP_147', 'PG_147', 'D3', 'D3 Keperawatan', 'Keperawatan', 2000, NULL),
('PJJP_148', 'PG_148', 'D3', 'D3', 'Keperawatan', 2010, NULL),
('PJJP_149', 'PG_149', 'S1', 'Stikes Citra Delima', 'Ners', 2018, NULL),
('PJJP_15', 'PG_15', 'S2', '', 'MARS', 0, NULL),
('PJJP_150', 'PG_150', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_151', 'PG_151', 'S1', 'FK UIN Syarif Hidayatullah Jakarta', 'Profesi Kedokteran', 2020, NULL),
('PJJP_152', 'PG_152', 'S1', 'FAKULTAS KEDOKTERAN UNIV. YARSI', 'KEDOKTERAN', 2011, NULL),
('PJJP_153', 'PG_153', 'S2', 'Universitas Sriwijaya', 'Ilmu Kesehatan Anak', 2021, NULL),
('PJJP_154', 'PG_154', 'S1', 'Universitas Lampung', 'Kedokteran', 2019, NULL),
('PJJP_155', 'PG_155', 'S2', 'F UNAIR', 'Spesilias Radiologi', 2006, NULL),
('PJJP_156', 'PG_156', 'S1', 'Univ Tarumanegara', 'Profesi Kedokteran', 2021, NULL),
('PJJP_157', 'PG_157', 'S1', 'Universitas Muhammadiya Palembang', 'Kedokteran', 2020, NULL),
('PJJP_158', 'PG_158', 'S1', 'FK Kedoketeran Univ Prima Indonesia', '', 2019, NULL),
('PJJP_159', 'PG_159', 'S1', '', 'Profesi Dokter Umum', 0, NULL),
('PJJP_16', 'PG_16', 'SLTA', 'SMA', '', 0, NULL),
('PJJP_160', 'PG_160', 'D3', 'D3 Keperawatan', 'Perawat', 2010, NULL),
('PJJP_161', 'PG_161', 'D3', 'D3', 'Keperawatan', 2001, NULL),
('PJJP_162', 'PG_162', 'D3', 'D.III (AKPER)', 'KEPERAWATAN', 0, NULL),
('PJJP_163', 'PG_163', 'S1', 'Univ. TRISAKTI', 'Kedokteran', 2013, NULL),
('PJJP_164', 'PG_164', 'S1', 'FK USU', '', 2011, NULL),
('PJJP_165', 'PG_165', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2017, NULL),
('PJJP_166', 'PG_166', 'D3', 'D3 keperawatan', 'Keperawatan', 0, NULL),
('PJJP_167', 'PG_167', 'D3', 'D3', 'Keperawatan', 2003, NULL),
('PJJP_168', 'PG_168', 'S1', 'Stikes Citra Delima', 'Profesi Ners', 2019, NULL),
('PJJP_169', 'PG_169', 'SLTA', 'SMU N 4 PANGKALPINANG', '', 2016, NULL),
('PJJP_17', 'PG_17', 'S1', 'Universitas Trisakti Jakarta', 'Ekonomi Manajemen', 2011, NULL),
('PJJP_170', 'PG_170', 'D3', 'D3 Keperawatan', 'Keperawatan', 2012, NULL),
('PJJP_171', 'PG_171', 'S1', 'Stikes Citra Delima Babel', 'Keperawatan', 2018, NULL),
('PJJP_172', 'PG_172', 'S1', 'STIMIK ATMA LUHUR', 'Sistem Informasi', 2015, NULL),
('PJJP_173', 'PG_173', 'S1', '', 'Profesi Dokter', 0, NULL),
('PJJP_174', 'PG_174', 'D3', 'D3 Keperawatan', 'Keperawatan', 2013, NULL),
('PJJP_175', 'PG_175', 'D3', 'AKPER PANGKALPINANG', '', 2018, NULL),
('PJJP_176', 'PG_176', 'D3', 'D3 Keperawatan', 'Keperawatan', 2010, NULL),
('PJJP_177', 'PG_177', 'D3', 'D3', 'Keperawatan', 2008, NULL),
('PJJP_178', 'PG_178', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_179', 'PG_179', 'S1', 'S1 Ners', 'Keperawatan', 2018, NULL),
('PJJP_18', 'PG_18', 'S2', 'IMNI', 'MMRs', 2008, NULL),
('PJJP_180', 'PG_180', 'S2', 'S2 Kedokteran', 'Sp. INTERNIS', 0, NULL),
('PJJP_181', 'PG_181', 'D3', 'D3', 'Keperawatan', 2013, NULL),
('PJJP_182', 'PG_182', 'D3', 'D3 Keperawatan', 'Keperawatan', 2005, NULL),
('PJJP_183', 'PG_183', 'D3', 'D3', 'Keperawatan', 2010, NULL),
('PJJP_184', 'PG_184', 'S1', 'FK Univ. Methodist Indonesia Medan', 'Profesi Dokter', 2014, NULL),
('PJJP_185', 'PG_185', 'S1', 'Universitas Andalas', 'Dokter Umum', 2019, NULL),
('PJJP_186', 'PG_186', 'S1', 'Univ Andalas', 'Kedokteran', 2017, NULL),
('PJJP_187', 'PG_187', 'D3', 'D3 Keperawatan', 'Keperawatan', 2014, NULL),
('PJJP_188', 'PG_188', 'S1', 'Universitas Tarumanegara', 'Profesi Dokter Umum', 2020, NULL),
('PJJP_189', 'PG_189', 'D3', 'D3', 'Keperawatan', 2002, NULL),
('PJJP_19', 'PG_19', 'S1', 'Universitas Pasundan Bandung', 'Ilmu Komunikasi', 2017, NULL),
('PJJP_190', 'PG_190', 'D3', 'D3 Keperawatan', 'Keperawatan', 2005, NULL),
('PJJP_191', 'PG_191', 'S1', 'Stikes BINAWAN', 'Ners', 2017, NULL),
('PJJP_192', 'PG_192', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_193', 'PG_193', 'D3', 'D3', 'Keperawatan', 2003, NULL),
('PJJP_194', 'PG_194', 'D3', 'D3', 'Keperawatan', 2009, NULL),
('PJJP_195', 'PG_195', 'D3', 'D3 Akper', 'Keperawatan', 2013, NULL),
('PJJP_196', 'PG_196', 'D3', 'D3 Akper', 'Keperawatan', 2014, NULL),
('PJJP_197', 'PG_197', 'D3', 'D3 AKPER PANGKALPINANG', 'Keperawatan', 2016, NULL),
('PJJP_198', 'PG_198', 'S2', '', 'Spesialis Patologi ana', 0, NULL),
('PJJP_199', 'PG_199', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_2', 'PG_2', 'S1', '', '', 0, NULL),
('PJJP_20', 'PG_20', 'S1', 'ITENAS Bandung', 'Teknik Informatika', 2016, NULL),
('PJJP_200', 'PG_200', 'D3', 'D3', 'Keperawatan', 2006, NULL),
('PJJP_201', 'PG_201', 'S1', 'Stikes Citra Delima Babel', 'Keperawatan', 2018, NULL),
('PJJP_202', 'PG_202', 'S1', 'Universitas Nasional', 'Profesi Ners', 2021, NULL),
('PJJP_203', 'PG_203', 'D3', 'D3 Keperawatan', 'Keperawatan', 2006, NULL),
('PJJP_204', 'PG_204', 'D3', 'D3 Keperawatan', 'Keperawatan', 2000, NULL),
('PJJP_205', 'PG_205', 'D3', 'D3 Keperawatan', 'Keperawatan', 2005, NULL),
('PJJP_206', 'PG_206', 'S1', 'Universitas Muhammadiyah Yogyakarta', 'Profesi Dokter Umum', 2020, NULL),
('PJJP_207', 'PG_207', 'D3', 'D3', 'Keperawatan', 2013, NULL),
('PJJP_208', 'PG_208', 'S2', '', 'Sp.BM', 0, NULL),
('PJJP_209', 'PG_209', 'D3', 'Akper Aisyiyah Palembang', 'Keperawatan', 2013, NULL),
('PJJP_21', 'PG_21', 'S1', 'UPN \"VETERAN\" YOGYAKARTA', 'Ekonomi', 2007, NULL),
('PJJP_210', 'PG_210', 'D3', 'D3 Keperwatan', 'Keperawatan', 2007, NULL),
('PJJP_211', 'PG_211', 'S1', 'STIKES Citra Delima Bangka Belitung', 'Profesi Ners.', 2022, NULL),
('PJJP_212', 'PG_212', 'S2', 'S2 Kedokteran', 'ANASTESI', 0, NULL),
('PJJP_213', 'PG_213', 'D3', 'D3', 'Keperawatan', 2002, NULL),
('PJJP_214', 'PG_214', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_215', 'PG_215', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_216', 'PG_216', 'D3', 'D3', 'Keperawatan', 2002, NULL),
('PJJP_217', 'PG_217', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_218', 'PG_218', 'D4', '', 'Anestesi Reanimasi', 2014, NULL),
('PJJP_219', 'PG_219', 'D3', 'Akper Swakarsa Jakarta Barat', 'D3 - Keperawatan', 2010, NULL),
('PJJP_22', 'PG_22', 'S1', 'STIE-IBEK Pangkalpinang', 'Akuntansi', 2011, NULL),
('PJJP_220', 'PG_220', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_221', 'PG_221', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_222', 'PG_222', 'D3', 'D3 Akper', 'Keperawatan', 2009, NULL),
('PJJP_223', 'PG_223', 'D3', '', 'Keperawatan', 0, NULL),
('PJJP_224', 'PG_224', 'D3', 'D3 Keperawatan', 'Keperawatan', 2000, NULL),
('PJJP_225', 'PG_225', 'D3', 'POLTEKES PK.PINANG', 'Keperawatan', 2014, NULL),
('PJJP_226', 'PG_226', 'D3', 'D3 Keperawatan', 'Keperawatan', 2007, NULL),
('PJJP_227', 'PG_227', 'S2', '', '', 0, NULL),
('PJJP_228', 'PG_228', 'S2', 'S2 KEDOKTERAN', 'Spesialis Bedah', 0, NULL),
('PJJP_229', 'PG_229', 'S2', '', 'Spesialis THT', 0, NULL),
('PJJP_23', 'PG_23', 'S2', 'Universitas Tridinanti Palembang', 'S2 Magister Manajemen', 2019, NULL),
('PJJP_230', 'PG_230', 'D3', 'D3 Keperawatan', '', 2010, NULL),
('PJJP_231', 'PG_231', 'D3', 'D3 Keperawatan', 'Perawat', 2012, NULL),
('PJJP_232', 'PG_232', 'D3', 'D3 Keperawatan', 'KEPERAWATAN', 0, NULL),
('PJJP_233', 'PG_233', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_234', 'PG_234', 'S2', '', 'Spesialis Saraf', 0, NULL),
('PJJP_235', 'PG_235', 'S2', '', 'Spesialis Radiodiagnos', 0, NULL),
('PJJP_236', 'PG_236', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_237', 'PG_237', 'S1', 'NERS STIKES CITRA DELIMA', '', 2019, NULL),
('PJJP_238', 'PG_238', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_239', 'PG_239', 'S1', 'UNIV. Respati Yogyakarta', 'Keperawatan', 2018, NULL),
('PJJP_24', 'PG_24', 'S1', 'Univ. Bangka Belitung', 'Akuntansi', 2010, NULL),
('PJJP_240', 'PG_240', 'D3', 'D3 Keperawatan', 'Keperawatan', 2011, NULL),
('PJJP_241', 'PG_241', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_242', 'PG_242', 'D3', 'D3 Keperawatan', 'Perawat', 2015, NULL),
('PJJP_243', 'PG_243', 'D3', 'D3 Keperawatan', 'Keperawatan', 2006, NULL),
('PJJP_244', 'PG_244', 'S2', 'UNSRI PALEMBANG', 'Ilmu Obgyn', 2014, NULL),
('PJJP_245', 'PG_245', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_246', 'PG_246', 'D3', 'D3 Keperawatan', 'Keperawatan', 2011, NULL),
('PJJP_247', 'PG_247', 'S1', 'Universitas Nasional', 'Profesi Ners', 2021, NULL),
('PJJP_248', 'PG_248', 'S2', 'Kedokteran Spesialis Dermatologi & Venerelogi', 'Spesialis', 2020, NULL),
('PJJP_249', 'PG_249', 'D3', 'D.III (AKPER)', 'KEPERAWATAN', 0, NULL),
('PJJP_25', 'PG_25', 'S1', 'Universitas Jayabaya Jakarta', 'Akuntansi', 1999, NULL),
('PJJP_250', 'PG_250', 'D3', 'D3', 'Keperawatan', 2007, NULL),
('PJJP_251', 'PG_251', 'S1', 'Stikes Citra Delima Babel', 'Profesi Ners', 2020, NULL),
('PJJP_252', 'PG_252', 'D3', 'D3 Akper', 'Perawat', 2009, NULL),
('PJJP_253', 'PG_253', 'D3', 'Akper Pangkalpinang', 'Keperawaan', 2015, NULL),
('PJJP_254', 'PG_254', 'S1', 'S1 Ners', 'KEPERAWATAN', 2018, NULL),
('PJJP_255', 'PG_255', 'S2', 'Universitas Ahmad Dahlan', 'Magister Profesi Psiko', 2018, NULL),
('PJJP_256', 'PG_256', 'D3', 'D3 Keperawatan', '', 2010, NULL),
('PJJP_257', 'PG_257', 'D3', 'DIII', 'KEBIDANAN', 0, NULL),
('PJJP_258', 'PG_258', 'S2', '', '', 0, NULL),
('PJJP_259', 'PG_259', 'D3', 'POLTEKES PKP', 'KEPERAWATAN', 2016, NULL),
('PJJP_26', 'PG_26', 'S1', 'Universitas Terbuka', 'Ilmu Komunikasi', 2018, NULL),
('PJJP_260', 'PG_260', 'D3', 'D3', 'Keperawatan', 2006, NULL),
('PJJP_261', 'PG_261', 'S1', 'S1 Kedokteran', 'Profesi Dokter Gigi', 2010, NULL),
('PJJP_262', 'PG_262', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_263', 'PG_263', '', '', '', 0, NULL),
('PJJP_264', 'PG_264', 'S2', '', 'Kedokteran', 2016, NULL),
('PJJP_265', 'PG_265', 'D3', 'D3', 'Keperawatan', 0, NULL),
('PJJP_266', 'PG_266', 'D3', '', '', 0, NULL),
('PJJP_267', 'PG_267', 'D3', 'D3', 'Keperawatan', 2001, NULL),
('PJJP_268', 'PG_268', 'S2', '', 'Spesialis Rehab Medik', 0, NULL),
('PJJP_269', 'PG_269', 'S1', 'S1 Ners', 'KEPERAWATAN', 2018, NULL),
('PJJP_27', 'PG_27', 'D3', 'Politeknik Negeri Sriwijaya Palembang', 'Akuntansi', 2002, NULL),
('PJJP_270', 'PG_270', 'D3', 'D3 Keperawatan', '', 2006, NULL),
('PJJP_271', 'PG_271', 'D3', 'D3', 'Keperawatan', 2002, NULL),
('PJJP_272', 'PG_272', 'D3', 'D.III (AKPER)', 'KEPERAWATAN', 0, NULL),
('PJJP_273', 'PG_273', '', '', '', 0, NULL),
('PJJP_274', 'PG_274', 'D3', 'DIII', 'KEPERAWATAN', 2015, NULL),
('PJJP_275', 'PG_275', 'S1', '', 'Umum', 0, NULL),
('PJJP_276', 'PG_276', 'S2', '', 'Spesialis Penyakit Dal', 0, NULL),
('PJJP_277', 'PG_277', 'S1', 'S1', 'Keperawatan', 2013, NULL),
('PJJP_278', 'PG_278', 'D3', 'Universitas Bangka Belitung', 'Keperawatan', 2022, NULL),
('PJJP_279', 'PG_279', 'D3', 'D3 Keperawatan', 'Keperawatan', 2013, NULL),
('PJJP_28', 'PG_28', 'S1', 'STIE -IBEK Pangkalpinang', 'Akuntansi', 2013, NULL),
('PJJP_280', 'PG_280', 'D3', 'D.III (AKPER)', 'KEPERAWATAN', 0, NULL),
('PJJP_281', 'PG_281', 'D3', 'D3 Akper', 'Perawat', 2013, NULL),
('PJJP_282', 'PG_282', 'D3', 'D3 Akper', 'Perawat', 2014, NULL),
('PJJP_283', 'PG_283', 'D3', 'D3 Keperawatan', 'Keperawatan', 2003, NULL),
('PJJP_284', 'PG_284', 'D3', 'D3', 'Keperawatan', 2013, NULL),
('PJJP_285', 'PG_285', 'D3', 'D3 Keperawatan', 'Keperawatan', 2004, NULL),
('PJJP_286', 'PG_286', 'D3', 'D.III (AKPER)', 'KEPERAWATAN', 0, NULL),
('PJJP_287', 'PG_287', 'S2', 'S2 Kedokteran', 'Kandungan', 1983, NULL),
('PJJP_288', 'PG_288', 'D3', 'Akper Notokusumo Yogyakarta', 'D3 - Keperawatan', 2016, NULL),
('PJJP_289', 'PG_289', 'D3', 'D3 Keperawatan', 'KEPERAWATAN', 0, NULL),
('PJJP_29', 'PG_29', 'S1', 'STIE IBEK', 'Ekonomi Akuntansi', 2019, NULL),
('PJJP_290', 'PG_290', 'S2', '', 'Spesialis Anak', 0, NULL),
('PJJP_291', 'PG_291', 'S2', '', 'Spesialis THT', 0, NULL),
('PJJP_292', 'PG_292', 'D3', 'D3 Keperawatan ', 'Keperawatan', 2008, NULL),
('PJJP_293', 'PG_293', 'S2', '', 'Spesialis Radiodiagnos', 0, NULL),
('PJJP_294', 'PG_294', 'S2', '', 'Spesialis Jiwa', 0, NULL),
('PJJP_295', 'PG_295', 'D3', 'D3', 'Keperawatan', 2010, NULL);
INSERT INTO `pegawai_jjg_pddk` (`id_pegawai_jjg_pddk`, `id_pegawai`, `jenjang_pendidikan`, `nm_jenjang_pendidikan`, `jurusan`, `tahun_lulus`, `no_ijazah`) VALUES
('PJJP_296', 'PG_296', 'D3', 'D3', 'KEBIDANAN', 0, NULL),
('PJJP_297', 'PG_297', 'D3', 'Univ. Muhammadiyah Jakarta', 'Kebidanan', 2016, NULL),
('PJJP_298', 'PG_298', 'S1', 'Universitas Islam Indonesia', 'S1 - Psikologi', 2005, NULL),
('PJJP_299', 'PG_299', 'S2', 'Spesialis ', 'SPPD', 2011, NULL),
('PJJP_3', 'PG_3', '', '', '', 0, NULL),
('PJJP_30', 'PG_30', 'S1', 'Univ. Muhammadiyah Palembang', 'Teknik Kimia', 2005, NULL),
('PJJP_300', 'PG_300', 'D4', '', '', 0, NULL),
('PJJP_301', 'PG_301', 'D3', 'D3 Keperawatan', 'Keperawatan', 2005, NULL),
('PJJP_302', 'PG_302', 'S2', '', 'Spesialis Anak', 0, NULL),
('PJJP_303', 'PG_303', 'D3', 'D3 Keperawatan', 'Keperawatan', 2011, NULL),
('PJJP_304', 'PG_304', 'D3', 'D3', 'Keperawatan', 2010, NULL),
('PJJP_305', 'PG_305', 'D4', 'Stikes Ngudi Waluyo Ungaran Semarang', 'Kebidanan', 2012, NULL),
('PJJP_306', 'PG_306', 'D3', 'D3', 'Keperawatan', 2000, NULL),
('PJJP_307', 'PG_307', 'S2', 'Univ. Indonesia', 'Urologi', 2014, NULL),
('PJJP_308', 'PG_308', 'D3', 'AKPER Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_309', 'PG_309', 'D3', 'D3 Akper', 'Perawat', 2004, NULL),
('PJJP_31', 'PG_31', 'S1', 'STIE YAI Jakarta', 'Akuntansi', 1995, NULL),
('PJJP_310', 'PG_310', 'D3', 'D.III (AKPER)', 'KEPERAWATAN', 0, NULL),
('PJJP_311', 'PG_311', 'D3', 'D3 Keperawatan', 'KEPERAWATAN', 1996, NULL),
('PJJP_312', 'PG_312', 'S2', 'Universitas Sebelas Maret Surakarta', 'Spesialis Jantung', 2016, NULL),
('PJJP_313', 'PG_313', 'D3', 'Poltekes kemenkes Pangkalpinang', 'Keperawatan', 2020, NULL),
('PJJP_314', 'PG_314', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_315', 'PG_315', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_316', 'PG_316', 'D3', 'STIKES CITRA DELIMA', 'Kebidanan', 2016, NULL),
('PJJP_317', 'PG_317', 'D3', 'STIK BINA HUSADA', 'Keperawatan', 2016, NULL),
('PJJP_318', 'PG_318', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_319', 'PG_319', 'D3', 'D3', 'Keperawatan', 1997, NULL),
('PJJP_32', 'PG_32', 'S1', 'UNIV MUHHAMADIYAH PALEMBANG', 'TEKNIK SIPIL', 1997, NULL),
('PJJP_320', 'PG_320', 'S1', 'STIK PPNI JABAR', 'Ners', 2015, NULL),
('PJJP_321', 'PG_321', 'S1', 'Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_322', 'PG_322', 'D3', 'D3 Keperawatan', 'Keperawatan', 1997, NULL),
('PJJP_323', 'PG_323', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_324', 'PG_324', 'D3', 'D3 Keperawatan', 'Keperawatan', 2009, NULL),
('PJJP_325', 'PG_325', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_326', 'PG_326', 'S1', 'Universitas Nasional', 'Profesi Ners', 2021, NULL),
('PJJP_327', 'PG_327', 'S2', 'Univ. 11 maret Surakarta', 'Spesialis Paru', 2016, NULL),
('PJJP_328', 'PG_328', 'D3', 'D3 Keperawatan', 'Keperawatan', 2010, NULL),
('PJJP_329', 'PG_329', 'D3', 'D3 Keperawatan', 'Keperawatan', 1999, NULL),
('PJJP_33', 'PG_33', 'S1', 'Univ. Sebelas Maret Surakarta', 'Profesi Dokter', 2010, NULL),
('PJJP_330', 'PG_330', 'S1', 'Stikes Citra Delima Babel', 'Ners', 2020, NULL),
('PJJP_331', 'PG_331', 'S2', '', 'Spesialis Obgyn', 0, NULL),
('PJJP_332', 'PG_332', 'S2', '', 'Spesialis Tulang', 0, NULL),
('PJJP_333', 'PG_333', 'D3', 'D3 Keperawatan', 'Keperawatan', 2011, NULL),
('PJJP_334', 'PG_334', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'Keperawatan', 2015, NULL),
('PJJP_335', 'PG_335', 'D3', 'D3', 'Keperawatan', 1998, NULL),
('PJJP_336', 'PG_336', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_337', 'PG_337', 'D3', 'D3 Keperawatan', 'Keperawatan', 2012, NULL),
('PJJP_338', 'PG_338', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_339', 'PG_339', 'D3', 'Universitas Jember', 'Keperawatan', 2019, NULL),
('PJJP_34', 'PG_34', 'S2', 'Universitas Indonesia Jakarta', 'MARS', 2012, NULL),
('PJJP_340', 'PG_340', 'D3', 'D3', 'Keperawatan', 2002, NULL),
('PJJP_341', 'PG_341', 'S1', 'Stikes Citra Delima', 'NERS', 2020, NULL),
('PJJP_342', 'PG_342', 'D3', 'D3 Keperawatan', 'Keperawatan', 2010, NULL),
('PJJP_343', 'PG_343', 'D3', 'D3 Keperawatan', 'Keperawatan', 2014, NULL),
('PJJP_344', 'PG_344', 'S2', '', 'Spesialis Mata', 0, NULL),
('PJJP_345', 'PG_345', 'D3', 'D3 Akper', 'Keperawatan', 2011, NULL),
('PJJP_346', 'PG_346', 'D3', 'Akper pangkalpinang', 'Keperawatan', 2017, NULL),
('PJJP_347', 'PG_347', 'D3', 'D3', 'Keperawatan', 2000, NULL),
('PJJP_348', 'PG_348', 'D3', 'D3 Akper', 'Keperawatan', 2001, NULL),
('PJJP_349', 'PG_349', 'D3', 'DIII', 'KEBIDANAN', 0, NULL),
('PJJP_35', 'PG_35', 'D3', 'STiKes Abdi Nusa Pangkalpinang', 'MPRS', 2014, NULL),
('PJJP_350', 'PG_350', 'D3', 'D3 Akper ', 'Keperawatan', 2009, NULL),
('PJJP_351', 'PG_351', 'D4', 'Keperawatan Gigi', 'Terapis Gigi dan Mulut', 2017, NULL),
('PJJP_352', 'PG_352', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_353', 'PG_353', 'S1', 'S1 Gizi Kesehatan', 'Gizi Kesehatan', 2010, NULL),
('PJJP_354', 'PG_354', 'D3', 'D3', 'Keperawatan', 2006, NULL),
('PJJP_355', 'PG_355', 'D3', 'D3 Refraksi Onis Optisien', 'Perawat Gigi', 2011, NULL),
('PJJP_356', 'PG_356', 'S2', '', 'Spesialis Orthopedi da', 0, NULL),
('PJJP_357', 'PG_357', 'D3', 'D3 Keperawatan', 'Keperawatan', 2004, NULL),
('PJJP_358', 'PG_358', 'D3', 'AKPER Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_359', 'PG_359', 'S1', 'S1 Ners', 'Keperawatan', 2018, NULL),
('PJJP_36', 'PG_36', 'S2', 'UGM Yugyakarta', 'MARS', 2004, NULL),
('PJJP_360', 'PG_360', 'S1', 'S1 Kedokteran', 'KEDOKTERAN', 0, NULL),
('PJJP_361', 'PG_361', 'S2', '', 'Spesialis Bedah', 0, NULL),
('PJJP_362', 'PG_362', 'SLTA', 'SPRG', 'Gigi', 1987, NULL),
('PJJP_363', 'PG_363', 'D3', 'D3', 'Keperawatan', 2013, NULL),
('PJJP_364', 'PG_364', 'D3', 'D3', 'Keperawatan', 2010, NULL),
('PJJP_365', 'PG_365', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_366', 'PG_366', 'D3', 'DIII', 'Keperawatan', 0, NULL),
('PJJP_367', 'PG_367', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_368', 'PG_368', 'S1', 'S1 Ners', 'Profesi Ners.', 2018, NULL),
('PJJP_369', 'PG_369', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2018, NULL),
('PJJP_37', 'PG_37', 'SLTA', '', '', 0, NULL),
('PJJP_370', 'PG_370', 'S2', 'FK Univ. Samratulangi', 'Spesialis Anak', 2015, NULL),
('PJJP_371', 'PG_371', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_372', 'PG_372', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_373', 'PG_373', 'D3', 'D3 Tehnisi Kardio Vaskuler', '', 2008, NULL),
('PJJP_374', 'PG_374', 'D3', 'D3 Akper', 'Keperawatan', 2013, NULL),
('PJJP_375', 'PG_375', 'D3', 'D3 Akper', 'Keperawatan', 2004, NULL),
('PJJP_376', 'PG_376', 'D3', 'D3', 'Keperawatan', 2006, NULL),
('PJJP_377', 'PG_377', 'S2', '', 'Spesialis Bedah', 0, NULL),
('PJJP_378', 'PG_378', 'D3', 'D3', 'Keperawatan', 0, NULL),
('PJJP_379', 'PG_379', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_38', 'PG_38', 'SLTA', 'SMK Negeri 1 Pangkalpinang', 'Pemasaran', 2016, NULL),
('PJJP_380', 'PG_380', 'D3', 'D3 Akper', 'Keperawatan', 2013, NULL),
('PJJP_381', 'PG_381', 'D3', 'D3 Akper', 'Keperawatan', 2009, NULL),
('PJJP_382', 'PG_382', 'D3', 'D3', 'Keperawatan', 2010, NULL),
('PJJP_383', 'PG_383', 'D3', 'D3 Kesehatan Gigi', 'Gigi', 2010, NULL),
('PJJP_384', 'PG_384', 'S2', '', 'Spesialis Obgyn', 0, NULL),
('PJJP_385', 'PG_385', 'S1', 'Univ Kusuma Husada Surakarta', 'Profesi NERS', 2016, NULL),
('PJJP_386', 'PG_386', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_387', 'PG_387', 'D3', 'D3 Akper', 'Keperawatan', 2000, NULL),
('PJJP_388', 'PG_388', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_389', 'PG_389', 'S1', 'STIK Muhammadiyah Pontianak', 'Profesi Ners', 2018, NULL),
('PJJP_39', 'PG_39', 'S1', 'STIH PERTIBA Pangkalpinang', 'Hukum', 2017, NULL),
('PJJP_390', 'PG_390', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_391', 'PG_391', 'D3', 'DIII', 'KEBIDANAN', 0, NULL),
('PJJP_392', 'PG_392', 'D3', 'D3 Akper', 'Keperawatan', 2014, NULL),
('PJJP_393', 'PG_393', 'S1', 'Stikes Pertamedika Jakarta Selatan', 'Profesi NERS', 2012, NULL),
('PJJP_394', 'PG_394', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_395', 'PG_395', 'S1', 'Un. Muhammadiyah Semarang', 'Ilmu Gizi', 2017, NULL),
('PJJP_396', 'PG_396', 'S1', 'Stikes Citra Delima Bangka Belitung', 'Profesi NERS', 2022, NULL),
('PJJP_397', 'PG_397', 'SLTA', 'SMA', '', 1992, NULL),
('PJJP_398', 'PG_398', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_399', 'PG_399', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_4', 'PG_4', 'S2', 'Keselamatan Kesehatan Kerja Universitas Indonesia', 'KKK', 2010, NULL),
('PJJP_40', 'PG_40', 'SLTA', 'SMA Muhammadiyah Pangkalpinang', 'IPS', 1995, NULL),
('PJJP_400', 'PG_400', 'S2', 'UI Jakarta', 'Spesialis Gizi Klinik', 2019, NULL),
('PJJP_401', 'PG_401', 'D3', 'D3 Akper', 'Keperawatan', 2000, NULL),
('PJJP_402', 'PG_402', 'D3', 'D3', 'Keperawatan', 2010, NULL),
('PJJP_403', 'PG_403', 'D3', 'D3', 'Keperawatan', 2004, NULL),
('PJJP_404', 'PG_404', 'D3', 'D III BIDAN', 'Keperawatan', 0, NULL),
('PJJP_405', 'PG_405', 'D3', 'D III BIDAN', 'KEBIDANAN', 0, NULL),
('PJJP_406', 'PG_406', 'D3', 'D3', 'Keperawatan', 2003, NULL),
('PJJP_407', 'PG_407', 'D3', 'D3 Akper', 'Keperawatan', 2005, NULL),
('PJJP_408', 'PG_408', 'D3', 'D3 Keperawatan', 'Keperawatan', 2008, NULL),
('PJJP_409', 'PG_409', 'D3', 'D III BIDAN', 'KEBIDANAN', 0, NULL),
('PJJP_41', 'PG_41', 'S1', 'politeknik CALTEX', '', 0, NULL),
('PJJP_410', 'PG_410', 'S1', '', '', 0, NULL),
('PJJP_411', 'PG_411', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_412', 'PG_412', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_413', 'PG_413', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_414', 'PG_414', 'S1', 'Univ. Muhammadiyah Semarang', 'Keperawatan,Nurse', 214, NULL),
('PJJP_415', 'PG_415', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_416', 'PG_416', 'D3', 'Akbid Babel Pangkalpinang', ' Kebidanan', 2014, NULL),
('PJJP_417', 'PG_417', 'D3', 'D3 Kebidanan', '', 2007, NULL),
('PJJP_418', 'PG_418', 'D3', 'AKBID NUSANTARA PALEMBANG', 'Kebidanan', 2015, NULL),
('PJJP_419', 'PG_419', 'D3', 'POLTEKES PANGKALPINANG', 'Keperawatan', 2016, NULL),
('PJJP_42', 'PG_42', 'D4', 'Politeknik Caltex Riau', 'Teknik Informatika', 2017, NULL),
('PJJP_420', 'PG_420', 'D3', 'D3 Keperawatan', 'Keperawatan', 2004, NULL),
('PJJP_421', 'PG_421', 'D3', 'D3', 'Keperawatan', 1994, NULL),
('PJJP_422', 'PG_422', 'S2', '', 'Spesialis Kulit dan ke', 0, NULL),
('PJJP_423', 'PG_423', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_424', 'PG_424', 'D3', 'D3 Keperawatan', 'Keperawatan', 0, NULL),
('PJJP_425', 'PG_425', 'D3', 'D3 Keperawatan', 'Keperawatan', 2016, NULL),
('PJJP_426', 'PG_426', 'D3', 'D3 Keperawatan', 'Keperawatan', 2013, NULL),
('PJJP_427', 'PG_427', 'S2', '', 'Spesialis Akupuntur', 0, NULL),
('PJJP_428', 'PG_428', 'D3', 'Akper \'Aisyiyah Palembang', 'Keperawatan', 2013, NULL),
('PJJP_429', 'PG_429', 'D3', 'D3 Keperawatan', 'Keperawatan', 2002, NULL),
('PJJP_43', 'PG_43', 'S1', 'Politeknik Caltex Riau', 'DIV -Teknik Informatik', 2020, NULL),
('PJJP_430', 'PG_430', 'D3', 'D3 Keperawatan', 'Keperawatan', 2009, NULL),
('PJJP_431', 'PG_431', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_432', 'PG_432', 'D3', 'DIII', 'KEBIDANAN', 0, NULL),
('PJJP_433', 'PG_433', 'D3', 'POLTEKES KEMENKES PKP', 'GIZI', 2016, NULL),
('PJJP_434', 'PG_434', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_435', 'PG_435', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_436', 'PG_436', 'D3', 'DIII', 'Keperawatan', 0, NULL),
('PJJP_437', 'PG_437', 'S1', 'SARJANA', 'Keperawatan', 2014, NULL),
('PJJP_438', 'PG_438', 'S2', 'Spesialis Bedah Mulut', 'Bedah Mulut', 1982, NULL),
('PJJP_439', 'PG_439', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2016, NULL),
('PJJP_44', 'PG_44', 'D3', 'AMIK Atma Luhur Pangkalpinang', 'Manajemen Informatika', 2009, NULL),
('PJJP_440', 'PG_440', 'D3', '', '', 0, NULL),
('PJJP_441', 'PG_441', 'D3', 'D3 Keperawatan', 'Keperawatan', 2006, NULL),
('PJJP_442', 'PG_442', 'D4', 'Univ. Aisyiyah Yogyakarta', 'Kebidanan', 2016, NULL),
('PJJP_443', 'PG_443', 'D3', 'D3 Keperawatan', '', 2007, NULL),
('PJJP_444', 'PG_444', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'farmasi', 2021, NULL),
('PJJP_445', 'PG_445', 'SLTA', 'SMA', '', 1992, NULL),
('PJJP_446', 'PG_446', 'D3', 'Poltekes PKP', 'farmasi', 2017, NULL),
('PJJP_447', 'PG_447', 'D3', '', 'Farmasi', 0, NULL),
('PJJP_448', 'PG_448', 'D3', 'Poltekes Kemenkes Pk.Pinang', 'Farmasi', 2015, NULL),
('PJJP_449', 'PG_449', 'SLTA', 'SMA', 'IPS', 1985, NULL),
('PJJP_45', 'PG_45', 'S1', 'STMIK Atma Luhur', 'Sistem Informasi', 2016, NULL),
('PJJP_450', 'PG_450', 'D3', 'D3 Farmasi', 'Farmasi', 2014, NULL),
('PJJP_451', 'PG_451', 'SLTA', 'STM', 'Bangunan', 2009, NULL),
('PJJP_452', 'PG_452', 'D3', 'STIFI BP Palembang', 'Farmasi', 2015, NULL),
('PJJP_453', 'PG_453', 'D3', 'Poltekes Kemenkes Pk.Pinang', 'Farmasi', 2015, NULL),
('PJJP_454', 'PG_454', 'D3', 'Univ. Kader Bangsa Palembang', 'Farmasi', 2016, NULL),
('PJJP_455', 'PG_455', 'D3', 'POLTEKES KEMENKES RI PKP', 'FARMASI', 2015, NULL),
('PJJP_456', 'PG_456', 'S1', 'S1 Ilmu Pemerintahan', '', 2013, NULL),
('PJJP_457', 'PG_457', 'SLTA', 'SMF', 'Farmasi', 1994, NULL),
('PJJP_458', 'PG_458', 'SLTA', 'SMA', 'Administrasi', 2004, NULL),
('PJJP_459', 'PG_459', 'SLTA', 'SMF', 'Farmasi', 1987, NULL),
('PJJP_46', 'PG_46', 'S1', 'STMIK Atma Luhur', 'Teknik Informatika', 2017, NULL),
('PJJP_460', 'PG_460', 'SLTA', 'SMF', 'Farmasi', 2004, NULL),
('PJJP_461', 'PG_461', 'SLTA', 'SMF/SAA', 'Farmasi', 1994, NULL),
('PJJP_462', 'PG_462', 'D3', '', 'Farmasi', 0, NULL),
('PJJP_463', 'PG_463', 'D3', 'D3 Farmasi', 'Farmasi', 2009, NULL),
('PJJP_464', 'PG_464', 'D3', 'D3 Farmasi', 'Farmasi', 2012, NULL),
('PJJP_465', 'PG_465', 'SLTA', 'SMF', 'Farmasi', 1988, NULL),
('PJJP_466', 'PG_466', 'S1', 'Univ Pancasila Jakarta', 'Profesi Apt', 2020, NULL),
('PJJP_467', 'PG_467', 'S1', 'STMIK Atma Luhur', 'Sistem informasi', 2017, NULL),
('PJJP_468', 'PG_468', 'D3', 'Poltekes PKP', 'Farmasi', 2017, NULL),
('PJJP_469', 'PG_469', 'SLTA', 'SMF', 'Farmasi', 2007, NULL),
('PJJP_47', 'PG_47', 'S2', 'S2 Kedokteran', 'Spesialis Mata', 2016, NULL),
('PJJP_470', 'PG_470', 'D3', 'Poltekes Pangkalpinang', 'Farmasi', 2019, NULL),
('PJJP_471', 'PG_471', 'S1', 'Univ. Ahmad Dahlan Yogyakarta', 'Apoteker', 2018, NULL),
('PJJP_472', 'PG_472', 'SLTA', 'SMF', 'Farmasi', 1997, NULL),
('PJJP_473', 'PG_473', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'Farmasi', 2018, NULL),
('PJJP_474', 'PG_474', 'D3', 'POLTEKES PKP', 'Farmasi', 2015, NULL),
('PJJP_475', 'PG_475', 'SLTA', 'SMF', '', 1997, NULL),
('PJJP_476', 'PG_476', 'SLTA', 'SMF', '', 1995, NULL),
('PJJP_477', 'PG_477', 'SLTA', 'SMF', '', 2006, NULL),
('PJJP_478', 'PG_478', 'D3', 'poltekes pkp', 'farmasi', 2014, NULL),
('PJJP_479', 'PG_479', 'D3', 'D3', 'Farmasi ', 2013, NULL),
('PJJP_48', 'PG_48', 'S2', 'Spesialisasi', 'Spesialis Radiologi', 2007, NULL),
('PJJP_480', 'PG_480', 'D3', 'Poltekes Kemenkes PKP', 'Farmasi', 2015, NULL),
('PJJP_481', 'PG_481', 'SLTA', 'SMK', 'TATA NIAGA', 2011, NULL),
('PJJP_482', 'PG_482', 'D3', 'Poltekes Kemenkes Pk.Pinang', 'Farmasi', 2015, NULL),
('PJJP_483', 'PG_483', 'SLTA', 'SMA', 'Fisika', 1995, NULL),
('PJJP_484', 'PG_484', 'S1', 'Univ. Sumatera Utara', 'Farmasi /Apoteker', 2017, NULL),
('PJJP_485', 'PG_485', 'S1', 'Apoteker', 'Farmasi', 2002, NULL),
('PJJP_486', 'PG_486', 'SLTA', 'SMF', 'Farmasi', 2002, NULL),
('PJJP_487', 'PG_487', 'D3', 'Poltekes Kemenkes Pangkalpinang', 'Farmasi', 2018, NULL),
('PJJP_488', 'PG_488', 'SLTA', 'Staf', '', 1997, NULL),
('PJJP_489', 'PG_489', 'D3', 'Univ Kader Bangsa Palembang', 'Teknik Rontgen', 2014, NULL),
('PJJP_49', 'PG_49', 'SLTA', 'SMA', 'IPS', 1997, NULL),
('PJJP_490', 'PG_490', 'D3', 'D3 Radiologi ', 'Radiologi', 2010, NULL),
('PJJP_491', 'PG_491', 'D3', 'Politeknik Al Islam Bandung', 'Radiologi', 2016, NULL),
('PJJP_492', 'PG_492', 'D3', 'D3 Analisis Kesehatan', 'Analis Kesehatan', 2011, NULL),
('PJJP_493', 'PG_493', 'D3', 'D3 Radiologi', 'Radiologi', 2015, NULL),
('PJJP_494', 'PG_494', 'D3', 'D3 Keperawatan', 'Keperawatan', 2012, NULL),
('PJJP_495', 'PG_495', 'D3', 'STIKes Awal Bros Pekanbaru', 'Radiologi', 2020, NULL),
('PJJP_496', 'PG_496', 'D3', 'Akademi Analis Kesehatan Pemerintah Aceh', 'Analis Kesehatan', 2019, NULL),
('PJJP_497', 'PG_497', 'SLTA', 'SMA', '', 1993, NULL),
('PJJP_498', 'PG_498', 'S2', '', 'Spesialis Radiodiagnos', 0, NULL),
('PJJP_499', 'PG_499', 'D3', 'D3 Analisis Kesehatan', 'Analisis', 2002, NULL),
('PJJP_5', 'PG_5', 'S2', 'Universitas Tridinanti Palembang', 'Magister Manajemen', 2009, NULL),
('PJJP_50', 'PG_50', 'D3', 'D3 Amik Atma Luhur', 'MI', 2005, NULL),
('PJJP_500', 'PG_500', 'S1', 'S1 Fisioterapi', 'Fisioterapi', 2013, NULL),
('PJJP_501', 'PG_501', 'D3', 'D3 Analisis Kesehatan', 'Analis Kesehatan', 2011, NULL),
('PJJP_502', 'PG_502', 'D3', 'STIKES GUNA BANGSA', 'ANALIS KESEHATAN', 2017, NULL),
('PJJP_503', 'PG_503', 'D3', 'STIKES ABDI NUSA PALEMBANG', 'ANALIS KESEHATAN', 2016, NULL),
('PJJP_504', 'PG_504', 'S1', 'Univ. Padjadjaran', 'Fisika Radiasi Medik', 2018, NULL),
('PJJP_505', 'PG_505', 'D3', 'Univ Kader Bangsa Palembang', 'Analis Kesehatan', 2016, NULL),
('PJJP_506', 'PG_506', 'D3', 'D3 Analisis Kesehatan', 'Analisis', 2013, NULL),
('PJJP_507', 'PG_507', 'S2', 'Univ. Andalas', 'Patalogi Klinis', 2011, NULL),
('PJJP_508', 'PG_508', 'SLTA', 'SPK', 'Keperawatan', 1997, NULL),
('PJJP_509', 'PG_509', 'D3', 'Stikes Muhammadiyah Palembang', 'Fisiotherapi', 2017, NULL),
('PJJP_51', 'PG_51', 'SLTA', 'SLTA', 'Pelayaran', 2003, NULL),
('PJJP_510', 'PG_510', 'D3', 'D3 Analisis Kesehatan', 'Analisis', 2008, NULL),
('PJJP_511', 'PG_511', 'D3', 'Stikes rajawali Bandung', 'D3 Analis Kesehatan', 2015, NULL),
('PJJP_512', 'PG_512', 'D3', 'D3 Radiologi', 'Radiologi', 2012, NULL),
('PJJP_513', 'PG_513', 'D3', 'Universitas Aisyiyah Yogyakarta', 'Radiologi', 2021, NULL),
('PJJP_514', 'PG_514', 'D4', 'Univ. Katolik Musi Charitas', 'Analis Kesehatan', 2017, NULL),
('PJJP_515', 'PG_515', 'D4', '', '', 0, NULL),
('PJJP_516', 'PG_516', 'D3', 'Stikes Muhammadiyah Palembang', 'Fisiotherapi', 2017, NULL),
('PJJP_517', 'PG_517', 'D3', 'D3 Analisis Kesehatan', 'Analisis', 2008, NULL),
('PJJP_518', 'PG_518', 'D3', 'D3 Fisioterapi', 'Fisioterapi', 2011, NULL),
('PJJP_519', 'PG_519', 'D3', 'D3 Analisis Kesehatan', 'Analisis', 2007, NULL),
('PJJP_52', 'PG_52', 'D3', 'D3', 'AK', 1998, NULL),
('PJJP_520', 'PG_520', 'D3', 'D3 Radiologi', 'Radioogi', 2004, NULL),
('PJJP_521', 'PG_521', 'S1', 'Kedokteran', 'Kedokteran', 2016, NULL),
('PJJP_522', 'PG_522', 'S1', 'Univ. \'Aisyiyah yogyakarta', 'Profesi Fisioterapi', 2021, NULL),
('PJJP_523', 'PG_523', 'SLTA', 'SMK N 1 PANGKALPINANG', 'ADMINISTRASI', 2017, NULL),
('PJJP_524', 'PG_524', 'SLTA', 'SMK Pariwisata', 'Perhotelan', 2005, NULL),
('PJJP_525', 'PG_525', 'D4', 'D4 Rekam Medis', 'RM', 2015, NULL),
('PJJP_526', 'PG_526', 'SLTA', 'SMA/SPK', 'Perawat', 2008, NULL),
('PJJP_527', 'PG_527', 'D3', 'Politeknik Piksi Ganesha', 'Rekam Medis', 2016, NULL),
('PJJP_528', 'PG_528', 'SLTA', 'SLTA', 'Sosiologi', 1991, NULL),
('PJJP_529', 'PG_529', 'SLTA', 'SMA', 'IPA', 1989, NULL),
('PJJP_53', 'PG_53', 'D3', 'D3', 'Akuntansi', 2007, NULL),
('PJJP_530', 'PG_530', 'SLTA', 'SLTA', 'IPS', 2006, NULL),
('PJJP_531', 'PG_531', 'S1', 'ISB ATMA LUHUR', 'Sistem Informasi', 2020, NULL),
('PJJP_532', 'PG_532', 'SLTA', 'SMU', 'IPA', 2012, NULL),
('PJJP_533', 'PG_533', 'D3', 'D3 Rekam Medis', 'Perekam Medis', 2011, NULL),
('PJJP_534', 'PG_534', 'SLTA', 'SMK', 'Perhotelan', 2006, NULL),
('PJJP_535', 'PG_535', 'SLTA', 'SMA', '', 0, NULL),
('PJJP_536', 'PG_536', 'S1', 'S1', 'Adm Negara', 2013, NULL),
('PJJP_537', 'PG_537', 'S1', 'Universitas Terbuka', 'Manajemen', 2021, NULL),
('PJJP_538', 'PG_538', 'SLTA', 'SMA', 'IPS', 2000, NULL),
('PJJP_539', 'PG_539', 'D3', 'D3 Rekam Medis', 'Rekam Medis', 0, NULL),
('PJJP_54', 'PG_54', 'SLTA', 'SMK', 'Akuntansi', 2007, NULL),
('PJJP_540', 'PG_540', 'SLTA', 'SPK', '', 1996, NULL),
('PJJP_541', 'PG_541', 'S1', 'S1 Kedokteran', 'KEDOKTERAN', 0, NULL),
('PJJP_542', 'PG_542', 'SLTA', 'SMU', 'IPS', 2012, NULL),
('PJJP_543', 'PG_543', 'D2', 'politeknik Negeri Sriwijaya', 'Manajemen Informatika', 2017, NULL),
('PJJP_544', 'PG_544', 'D3', 'STIKES', 'MPRS', 2012, NULL),
('PJJP_545', 'PG_545', 'SLTA', 'SMK N 4 PKP', '', 2013, NULL),
('PJJP_546', 'PG_546', 'D3', 'APIKES BANDUNG', 'Rekam Medis', 2015, NULL),
('PJJP_547', 'PG_547', 'D3', 'D3', 'Perekam Medis', 2013, NULL),
('PJJP_548', 'PG_548', 'D3', 'Sekolah Tinggi Ilmu Ekonomi Pariwisata', 'Perhotelan', 2002, NULL),
('PJJP_549', 'PG_549', 'SLTA', 'SLTA', 'IPS', 1991, NULL),
('PJJP_55', 'PG_55', 'D3', 'D3', 'Perpajakan', 2008, NULL),
('PJJP_550', 'PG_550', 'D3', '', '', 0, NULL),
('PJJP_551', 'PG_551', 'D3', 'STIKES', 'MPRS', 2012, NULL),
('PJJP_552', 'PG_552', 'SLTA', 'SMEA', 'Pemasaran', 1992, NULL),
('PJJP_553', 'PG_553', 'D3', 'STIKES', 'MPRS', 2012, NULL),
('PJJP_554', 'PG_554', 'D3', 'D3 Keperawatan', 'Keperawatan', 2013, NULL),
('PJJP_555', 'PG_555', 'S1', 'Fakultas Kedokteran Univ YARSI', 'Profesi Dokter', 2011, NULL),
('PJJP_556', 'PG_556', 'S1', 'Univ. Bangka Belitung', 'Akuntansi', 2011, NULL),
('PJJP_557', 'PG_557', 'SLTA', 'SMK 1 Sungailiat', 'Akutansi', 2017, NULL),
('PJJP_558', 'PG_558', 'D3', 'BSI Jakarta', 'Kompuer Akuntansi', 2010, NULL),
('PJJP_559', 'PG_559', 'SMK', 'SMK Negeri 1 Sungailiat', 'Akuntansi', 2013, NULL),
('PJJP_56', 'PG_56', 'D3', 'D3 Komputer Akuntansi', 'KA', 2011, NULL),
('PJJP_560', 'PG_560', 'SLTA', 'SMKN 1 SUNGAILIAT', '', 2011, NULL),
('PJJP_561', 'PG_561', 'SLTA', 'SMU PGRI Pangkalpinang', '', 2001, NULL),
('PJJP_562', 'PG_562', 'D4', 'STPI Jakarta', 'Perpajakan', 2009, NULL),
('PJJP_563', 'PG_563', 'SMK', 'SMK N 1 Sungailiat', 'Akuntansi', 2011, NULL),
('PJJP_564', 'PG_564', 'D3', 'Univ. Tridinanti Palembang', 'Akuntansi', 2012, NULL),
('PJJP_565', 'PG_565', 'S1', 'STISIPOL PAHLAWAN 12 Sarjana Ilmu Politik', 'Administrasi Negara', 2021, NULL),
('PJJP_566', 'PG_566', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2008, NULL),
('PJJP_567', 'PG_567', 'S1', 'Unpad Bandung', 'Adm. Negara', 2004, NULL),
('PJJP_568', 'PG_568', 'D3', 'STIE YPKP Bandung', 'Akuntansi', 2004, NULL),
('PJJP_569', 'PG_569', 'SLTA', 'SMKN 1 Sungailiat', '', 0, NULL),
('PJJP_57', 'PG_57', 'D3', 'D3', 'KA', 2010, NULL),
('PJJP_570', 'PG_570', 'SMK', 'SMKN 1 Sungailiat', 'Akuntansi', 2012, NULL),
('PJJP_571', 'PG_571', 'D3', 'Stikes Abdi Nusa Pangkalpinang', 'MPRS', 2009, NULL),
('PJJP_572', 'PG_572', 'SLTA', 'SMKN 1 Sungailiat', '', 0, NULL),
('PJJP_573', 'PG_573', 'SLTA', 'Paket C PKBM Merawang', '', 2014, NULL),
('PJJP_574', 'PG_574', 'D3', 'Akademi MI Lampung', 'Manajemen Informatika', 2006, NULL),
('PJJP_575', 'PG_575', 'D3', 'STMIK Jakarta', 'Manajemen Informatika', 2004, NULL),
('PJJP_576', 'PG_576', 'S1', 'Univ. Sriwijaya Palembang', 'Dokter Umum', 2003, NULL),
('PJJP_577', 'PG_577', 'S1', 'Stikes Citra Delima', 'Profesi Ners.', 2021, NULL),
('PJJP_578', 'PG_578', 'S1', 'Stikes Citra Delima', 'Profesi Ners.', 2021, NULL),
('PJJP_579', 'PG_579', 'D1', 'SPPH Palembang', 'Sanitarian', 2000, NULL),
('PJJP_58', 'PG_58', 'SLTA', 'SMEA', 'Manajemen', 1996, NULL),
('PJJP_580', 'PG_580', 'D3', 'Akper YPP Jakarta', 'Keperawatan', 2011, NULL),
('PJJP_581', 'PG_581', 'S1', 'Stikes Abdi Nusa', 'Kesehatan Masyarakat', 0, NULL),
('PJJP_582', 'PG_582', 'S1', 'Universitas Terbuka,Sarjana Hukum', 'Hukum', 2020, NULL),
('PJJP_583', 'PG_583', 'D3', 'STiKES Rajawali Bandung', 'Kebidanan', 2011, NULL),
('PJJP_584', 'PG_584', 'D3', 'DIII POLMAN BABEL', 'Mesin', 2017, NULL),
('PJJP_585', 'PG_585', 'D3', 'Program D3 Kebidanan Sismadi', 'Kebidanan', 2016, NULL),
('PJJP_586', 'PG_586', 'S1', 'STIE SIA Surabaya', 'Akuntansi', 2004, NULL),
('PJJP_587', 'PG_587', 'SLTA', 'SMA YPK Toboali', '', 1996, NULL),
('PJJP_588', 'PG_588', 'SLTA', 'SMA Wahana Jaya Plg', '', 1996, NULL),
('PJJP_589', 'PG_589', 'SLTA', 'SMA', '', 2001, NULL),
('PJJP_59', 'PG_59', 'D3', 'D3', 'KA', 2013, NULL),
('PJJP_590', 'PG_590', 'SLTA', 'SMK N 1 Sungailiat', 'Bisnis dan Penjualan', 2008, NULL),
('PJJP_591', 'PG_591', 'SLTA', 'SMA', '', 1999, NULL),
('PJJP_592', 'PG_592', 'SMK', 'SMK N 2 Pangkalpinang', 'Mesin', 1997, NULL),
('PJJP_593', 'PG_593', 'SLTA', 'Paket C PKBM Pemali', '', 2008, NULL),
('PJJP_594', 'PG_594', 'S1', '', 'Ekonomi', 0, NULL),
('PJJP_595', 'PG_595', 'S1', 'FK Univ. Tarumanegara Jakarta Barat', 'Dokter Umum', 2013, NULL),
('PJJP_596', 'PG_596', 'S1', 'S1-ADM NEGARA', 'Administrasi Negara', 2005, NULL),
('PJJP_597', 'PG_597', 'D3', 'Yogyakarta', 'Manajemen Informatika', 2006, NULL),
('PJJP_598', 'PG_598', 'SMK', 'STM Bandung', 'Mesin', 1999, NULL),
('PJJP_599', 'PG_599', 'SMK', 'STM Muhammadiyah Sungailiat', 'Mesin', 2005, NULL),
('PJJP_6', 'PG_6', 'S1', 'Universitas Ahmad Dahlan Yogyakarta', 'Manajemen Keuangan', 2004, NULL),
('PJJP_60', 'PG_60', 'D3', 'D3', 'Adm. Logistik', 2006, NULL),
('PJJP_600', 'PG_600', 'S1', 'STIFI BP Palembang', 'Farmasi', 2007, NULL),
('PJJP_601', 'PG_601', 'SLTA', 'SMU Muhammadiyah', '', 1997, NULL),
('PJJP_602', 'PG_602', 'S1', 'Universitas Airlangga', 'Ners', 2017, NULL),
('PJJP_603', 'PG_603', 'D3', 'STMIK Atma Luhur Pangkalpinang', 'Akuntansi', 2008, NULL),
('PJJP_604', 'PG_604', 'SLTA', 'SMEA Pangkalpinang', '', 1988, NULL),
('PJJP_605', 'PG_605', 'SLTA', 'Paket C Kurnia Pangkalpinang', '', 2005, NULL),
('PJJP_606', 'PG_606', 'S1', 'STIK Bina Husada Palembang', 'Profesi Ners.', 2012, NULL),
('PJJP_607', 'PG_607', 'SLTA', 'SMA 31 Jakarta Timur', '', 1989, NULL),
('PJJP_608', 'PG_608', 'SLTA', 'SPG', '', 1987, NULL),
('PJJP_609', 'PG_609', 'SMK', 'STM Sungailiat', 'Mesin', 1988, NULL),
('PJJP_61', 'PG_61', 'SLTA', '', '', 0, NULL),
('PJJP_610', 'PG_610', 'S1', 'Universitas Teknologi Yogyakarta', 'Akuntansi', 2004, NULL),
('PJJP_611', 'PG_611', 'SLTA', 'SMA Palembang', '', 1996, NULL),
('PJJP_612', 'PG_612', 'SLTA', 'SMK Yapensu Sungailiat', 'Akuntansi', 2009, NULL),
('PJJP_613', 'PG_613', 'D3', 'Akper Perdaki Charitas Palembang', 'Keperawatan', 2004, NULL),
('PJJP_614', 'PG_614', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2010, NULL),
('PJJP_615', 'PG_615', 'D3', 'Akper PPNI Surakarta', 'Keperawatan', 2013, NULL),
('PJJP_616', 'PG_616', 'D3', 'Akper PHI Jakarta', 'Keperawatan', 2011, NULL),
('PJJP_617', 'PG_617', 'D4', 'Poltekes Kemenkes Yogyakarta Perawat Anestesi', 'Keperawatan', 2022, NULL),
('PJJP_618', 'PG_618', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_619', 'PG_619', 'D3', 'AKPER YPP PANGKALPINANG', 'Keperawatan', 2012, NULL),
('PJJP_62', 'PG_62', 'D3', 'D3', 'KA', 2013, NULL),
('PJJP_620', 'PG_620', 'D3', 'Poltek Karya Husada Jakarta', 'Keperawatan', 2012, NULL),
('PJJP_621', 'PG_621', 'D3', 'Akper Siti Khadijah Palembang', 'Keperawatan', 2008, NULL),
('PJJP_622', 'PG_622', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_623', 'PG_623', 'S1', 'Universitas Sriwijaya', 'Kedokteran', 2018, NULL),
('PJJP_624', 'PG_624', 'S2', 'Univeristas Gajah Mada', 'Dokter Spesialis', 0, NULL),
('PJJP_625', 'PG_625', 'S1', 'Universitas Sriwijaya', 'Profesi Dokter Umum', 2018, NULL),
('PJJP_626', 'PG_626', 'S1', 'Universitas Sriwijaya', '', 2016, NULL),
('PJJP_627', 'PG_627', '', '', '', 0, NULL),
('PJJP_628', 'PG_628', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_629', 'PG_629', 'S1', 'Univ Tarumanegara', 'Kedokteran', 2009, NULL),
('PJJP_63', 'PG_63', 'SLTA', 'SMA', 'IPS', 1995, NULL),
('PJJP_630', 'PG_630', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_631', 'PG_631', 'S1', 'Univ. Yarsi Jakarta', 'Dokter Umum', 2010, NULL),
('PJJP_632', 'PG_632', 'S1', 'S1 Kedokteran Universitas Yarsi', 'Dokter Umum', 0, NULL),
('PJJP_633', 'PG_633', 'S1', 'FK Univ. Tarumanegara Jakarta Barat', 'Dokter Umum', 2014, NULL),
('PJJP_634', 'PG_634', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_635', 'PG_635', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_636', 'PG_636', 'S1', 'Universitas Yarsi', '', 2019, NULL),
('PJJP_637', 'PG_637', 'S1', '', 'Dokter Umum', 0, NULL),
('PJJP_638', 'PG_638', 'D3', 'Surabaya', 'Keperawatan', 2012, NULL),
('PJJP_639', 'PG_639', 'D3', 'Stikes Aisyiyah Palembang', 'Keperawatan', 2011, NULL),
('PJJP_64', 'PG_64', 'D3', 'D3', 'Akuntansi', 2000, NULL),
('PJJP_640', 'PG_640', 'D3', 'Akper Kesdam Palembang', 'Keperawatan', 2010, NULL),
('PJJP_641', 'PG_641', 'D3', 'Poltekkes Bandung', 'Keperawatan', 2010, NULL),
('PJJP_642', 'PG_642', 'D3', 'Surabaya', 'Keperawatan', 2012, NULL),
('PJJP_643', 'PG_643', 'D3', '', 'Keperawatan', 0, NULL),
('PJJP_644', 'PG_644', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2012, NULL),
('PJJP_645', 'PG_645', 'S1', 'STIKES BINAAN', 'Ners', 2017, NULL),
('PJJP_646', 'PG_646', 'D3', 'Stikes PHI Jakarta', 'Keperawatan', 2011, NULL),
('PJJP_647', 'PG_647', 'S1', '', 'Profesi Ners.', 0, NULL),
('PJJP_648', 'PG_648', 'D3', 'Stikes PHI Jakarta', 'Keperawatan', 2012, NULL),
('PJJP_649', 'PG_649', 'D3', 'STIKES Dharma Husada Bandung', 'Keperawatan', 2013, NULL),
('PJJP_65', 'PG_65', 'S1', 'Univ. Pembangunan Nasional Veteran Yogyakarta', 'manajemen', 2019, NULL),
('PJJP_650', 'PG_650', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_651', 'PG_651', 'D3', 'Stikes PHI Jakarta', 'Keperawatan', 2011, NULL),
('PJJP_652', 'PG_652', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_653', 'PG_653', 'D3', 'Surabaya', 'Keperawatan', 2012, NULL),
('PJJP_654', 'PG_654', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_655', 'PG_655', 'D3', 'Akper Sapta Karya Palembang', 'Keperawatan', 2012, NULL),
('PJJP_656', 'PG_656', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_657', 'PG_657', 'D3', 'Poltekkes Tj. Karang Lampung', 'Keperawatan', 2009, NULL),
('PJJP_658', 'PG_658', 'S1', 'Profesi Ners Stikes Dharma Husada Bandung', 'Profesi Ners.', 2015, NULL),
('PJJP_659', 'PG_659', 'D3', 'Stikes PHI Jakarta', 'Keperawatan', 2012, NULL),
('PJJP_66', 'PG_66', 'S1', 'S1', 'Ekonomi Manajemen', 2005, NULL),
('PJJP_660', 'PG_660', 'D4', 'Poltekkes Yoyakarta', 'Keperawatan', 2011, NULL),
('PJJP_661', 'PG_661', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_662', 'PG_662', 'S1', 'Stikes Citra Delima', 'Profesi Ners.', 2021, NULL),
('PJJP_663', 'PG_663', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2012, NULL),
('PJJP_664', 'PG_664', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_665', 'PG_665', 'D3', 'Bandung', 'Keperawatan', 2012, NULL),
('PJJP_666', 'PG_666', 'S1', 'STIKES Mitra Lampung', 'Profesi Ners.', 2014, NULL),
('PJJP_667', 'PG_667', 'D3', 'Bandung', 'Keperawatan', 2012, NULL),
('PJJP_668', 'PG_668', 'S1', 'Stikes Citra Delima', 'Profesi Ners.', 2021, NULL),
('PJJP_669', 'PG_669', 'D3', 'Akkes Sapta Bakti Bengkulu', 'Keperawatan', 2010, NULL),
('PJJP_67', 'PG_67', 'SLTA', 'SMK', 'Akuntansi', 2006, NULL),
('PJJP_670', 'PG_670', 'S1', 'FAKULTAS KEDOKTERAN UKRIDA JAKARTA', 'Profesi Dokter', 2019, NULL),
('PJJP_671', 'PG_671', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_672', 'PG_672', 'D3', 'Akper Aisyiyah Palembang', 'Keperawatan', 2013, NULL),
('PJJP_673', 'PG_673', 'D3', 'Akper Kesdam Palembang', 'Keperawatan', 2009, NULL),
('PJJP_674', 'PG_674', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_675', 'PG_675', 'S1', 'STIKES CITRA DELIMA Bangka Belitung', '', 2015, NULL),
('PJJP_676', 'PG_676', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2006, NULL),
('PJJP_677', 'PG_677', 'D3', 'Stikes MH Thamrin Jaktim', 'Kebidanan', 2010, NULL),
('PJJP_678', 'PG_678', 'S1', 'STIKES Citra Delima Pangkalpinang', 'NERS', 2018, NULL),
('PJJP_679', 'PG_679', 'D3', 'Akbid Budi Mulia Palembang', 'Kebidanan', 2009, NULL),
('PJJP_68', 'PG_68', 'D3', 'D3', 'AK', 1999, NULL),
('PJJP_680', 'PG_680', 'D3', 'Akbid Pangkalpinang', 'Kebidanan', 2012, NULL),
('PJJP_681', 'PG_681', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_682', 'PG_682', 'D3', 'Akbid Al- Fathonah Jakarta', '', 2013, NULL),
('PJJP_683', 'PG_683', 'D3', '', 'Keperawatan', 0, NULL),
('PJJP_684', 'PG_684', 'D4', 'Inkes Medistra Lubuk Pakam', 'Kebidanan', 2022, NULL),
('PJJP_685', 'PG_685', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_686', 'PG_686', 'D3', 'STiKES Mitra Adiguna Palembang', 'Keperawatan', 2012, NULL),
('PJJP_687', 'PG_687', 'S2', 'UNDIP', 'Spesialis DV', 0, NULL),
('PJJP_688', 'PG_688', 'S2', '', 'Spesialis Internis', 0, NULL),
('PJJP_689', 'PG_689', 'S2', '', 'Dokter Spesialis', 0, NULL),
('PJJP_69', 'PG_69', 'S1', 'S1', 'AK', 0, NULL),
('PJJP_690', 'PG_690', 'S2', 'Universitas 11 Maret Surakarta', 'Sp. Obgyn', 2020, NULL),
('PJJP_691', 'PG_691', 'S2', 'Universitas Andalas', 'Spesialis Jantung', 0, NULL),
('PJJP_692', 'PG_692', 'S2', '', 'Spesialis Bedah', 0, NULL),
('PJJP_693', 'PG_693', 'S2', '', 'Dokter Spesialis', 0, NULL),
('PJJP_694', 'PG_694', 'S2', 'Dokter Sp. Neorologi', 'Sp. Neorologi', 2020, NULL),
('PJJP_695', 'PG_695', 'S2', 'Univ. Sriwijaya Palembang', 'Spesialis Anak', 2012, NULL),
('PJJP_696', 'PG_696', 'S2', '', 'Spesialis Obgyn', 0, NULL),
('PJJP_697', 'PG_697', 'S2', '', 'Dokter Spesialis', 0, NULL),
('PJJP_698', 'PG_698', 'S2', '', 'Spesialis Internis', 0, NULL),
('PJJP_699', 'PG_699', 'S2', '', 'Spesialis Paru', 0, NULL),
('PJJP_7', 'PG_7', 'S1', 'UNIVERSITAS TERBUKA', 'Ilmu Komunikasi', 2020, NULL),
('PJJP_70', 'PG_70', 'D3', 'D3', 'KA', 2013, NULL),
('PJJP_700', 'PG_700', 'S2', 'Universitas Sriwijaya', 'Dokter Spesialis', 0, NULL),
('PJJP_701', 'PG_701', 'S2', '', 'Spesialis Neorology', 0, NULL),
('PJJP_702', 'PG_702', 'S2', 'Universitas Sam Ratulangi Manado', 'Sp. K.F.R', 2019, NULL),
('PJJP_703', 'PG_703', 'S2', '', 'Spesialis Obgyn', 0, NULL),
('PJJP_704', 'PG_704', 'S2', 'FK UNSRI', 'Sp. Penyakit Dalam', 2016, NULL),
('PJJP_705', 'PG_705', 'S2', 'PPDS I Ilmu Bedah FK Unsri Plg', 'Spesialis Bedah', 2013, NULL),
('PJJP_706', 'PG_706', 'S1', 'Univ. Prof dr. Moestopo', 'Dokter Gigi', 2010, NULL),
('PJJP_707', 'PG_707', 'S2', '', 'Spesialis Bedah Mulut', 0, NULL),
('PJJP_708', 'PG_708', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2009, NULL),
('PJJP_709', 'PG_709', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_71', 'PG_71', 'D3', 'D3', 'AK', 0, NULL),
('PJJP_710', 'PG_710', 'D3', 'Stikes Muhammadiyah', 'Keperawatan', 2011, NULL),
('PJJP_711', 'PG_711', 'D3', 'Univ. Kader Bangsa Palembang', 'Keperawatan', 2006, NULL),
('PJJP_712', 'PG_712', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2004, NULL),
('PJJP_713', 'PG_713', 'S1', 'Akper Citra Delima Pangkalpinang', 'Profesi Ners.', 2020, NULL),
('PJJP_714', 'PG_714', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_715', 'PG_715', 'D3', 'DIII Poltekkes Kemmenkes RI Pangkalpinang', 'Kebidanan', 2013, NULL),
('PJJP_716', 'PG_716', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2001, NULL),
('PJJP_717', 'PG_717', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2012, NULL),
('PJJP_718', 'PG_718', 'D3', 'Stikes PHI Jakarta', 'Keperawatan', 2012, NULL),
('PJJP_719', 'PG_719', 'S1', 'Stikes Surya Global Yogyakarta', 'Profesi Ners.', 2016, NULL),
('PJJP_72', 'PG_72', 'D3', 'D3', 'AK', 2011, NULL),
('PJJP_720', 'PG_720', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_721', 'PG_721', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2012, NULL),
('PJJP_722', 'PG_722', 'D3', 'Akbid Pangkalpinang', 'Kebidanan', 2011, NULL),
('PJJP_723', 'PG_723', 'D3', 'Akbid Elisabeth Medan', 'Kebidanan', 2005, NULL),
('PJJP_724', 'PG_724', 'D3', 'Stikes Muhammadiyah Palembang', 'Keperawatan', 2014, NULL),
('PJJP_725', 'PG_725', 'D3', 'Akbid Yogyakarta', 'Kebidanan', 2011, NULL),
('PJJP_726', 'PG_726', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2010, NULL),
('PJJP_727', 'PG_727', 'D3', 'Poltekkes Depkes RI Plg', 'Perawat Gigi', 2009, NULL),
('PJJP_728', 'PG_728', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_729', 'PG_729', 'D3', 'Akper Medistra', 'Keperawatan', 2009, NULL),
('PJJP_73', 'PG_73', 'S1', 'Apoteker', 'Profesi Apoteker', 2010, NULL),
('PJJP_730', 'PG_730', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2003, NULL),
('PJJP_731', 'PG_731', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_732', 'PG_732', 'S1', 'Profesi Ners', '', 2017, NULL),
('PJJP_733', 'PG_733', 'D3', 'Akbid Kesehatan Baru Doloksanggul', 'Kebidanan', 2014, NULL),
('PJJP_734', 'PG_734', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_735', 'PG_735', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2011, NULL),
('PJJP_736', 'PG_736', 'D3', 'Universitas Kader Bangsa Palembang', ' Refraksi Optisi', 2016, NULL),
('PJJP_737', 'PG_737', 'D3', 'Akbid Persada Palembang', 'Kebidanan', 2010, NULL),
('PJJP_738', 'PG_738', 'D3', 'Akbid Sungailiat Bangka', '', 2015, NULL),
('PJJP_739', 'PG_739', 'D3', 'Politeknik Kesehatan Kemenkes Pangkalpinang', 'Kebidanan', 2015, NULL),
('PJJP_74', 'PG_74', 'S1', 'S1', 'Administrasi', 1991, NULL),
('PJJP_740', 'PG_740', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_741', 'PG_741', 'S1', 'Stikes Citra Delima', 'Profesi Ners.', 2022, NULL),
('PJJP_742', 'PG_742', 'D3', 'Akper Pembina Palembang', 'Keperawatan', 2010, NULL),
('PJJP_743', 'PG_743', 'D3', 'Akbid Aisyiyah Palembang', 'Kebidanan', 2010, NULL),
('PJJP_744', 'PG_744', 'D3', 'Akper Kesdam Palembang', 'Keperawatan', 2010, NULL),
('PJJP_745', 'PG_745', 'D3', 'Akper Pemda Lahat', 'Keperawatan', 2010, NULL),
('PJJP_746', 'PG_746', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2010, NULL),
('PJJP_747', 'PG_747', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_748', 'PG_748', 'D3', 'Poltekkes dr. Rusdi Medan', 'Keperawatan', 2012, NULL),
('PJJP_749', 'PG_749', 'D3', 'Poltekkes Bhakti Mulya', 'Keperawatan', 2012, NULL),
('PJJP_75', 'PG_75', 'S2', 'S2 Hukum (sterta 2)', 'Hukum Tata Negara', 2012, NULL),
('PJJP_750', 'PG_750', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2013, NULL),
('PJJP_751', 'PG_751', 'D3', 'Poltekkes Semarang', 'Keperawatan', 2010, NULL),
('PJJP_752', 'PG_752', 'D3', 'Poltekkes Kemenkes RI Pangkalpinang', 'Kebidanan', 2017, NULL),
('PJJP_753', 'PG_753', 'D3', 'STiKES Wira Husada Yogyakarta', 'Keperawatan', 2013, NULL),
('PJJP_754', 'PG_754', 'SPK', 'SPK Pemda Tj. Pandan', 'Keperawatan', 1995, NULL),
('PJJP_755', 'PG_755', 'D3', 'Akbid Sungailiat', 'Kebidanan', 2011, NULL),
('PJJP_756', 'PG_756', 'D4', 'Poltekkes Bandung', 'Keperawatan', 2012, NULL),
('PJJP_757', 'PG_757', 'D3', 'Akbid Respati Sumedang', 'Kebidanan', 2011, NULL),
('PJJP_758', 'PG_758', 'D3', 'Akper Al Ikhlas Bogor', 'Keperawatan', 2009, NULL),
('PJJP_759', 'PG_759', 'S1', 'S1 Profesi Ners', 'Profesi Ners.', 2016, NULL),
('PJJP_76', 'PG_76', 'SLTA', 'SMEA', '', 0, NULL),
('PJJP_760', 'PG_760', 'D3', 'Akper YPP Pangkalpinang', 'Keperawatan', 2014, NULL),
('PJJP_761', 'PG_761', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2003, NULL),
('PJJP_762', 'PG_762', 'D3', 'Akbid Puteri Andalas Padang', 'Kebidanan', 2016, NULL),
('PJJP_763', 'PG_763', 'D3', 'Akbid Bangka Belitung Pangkalpinang', 'Kebidanan', 2011, NULL),
('PJJP_764', 'PG_764', 'S1', 'Stikes Dharma Husada Bandung', 'Profesi Ners.', 2014, NULL),
('PJJP_765', 'PG_765', 'D3', 'Poltekes Kemneskes Pangkalpinang', 'Farmasi', 2017, NULL),
('PJJP_766', 'PG_766', 'S1', 'Sarjana Sosiologi UBB', 'Sosiologi', 2012, NULL),
('PJJP_767', 'PG_767', 'S1', 'Profesi Apoteker univ.17 Agust 1945 JKt', 'Profesi Apoteker', 0, NULL),
('PJJP_768', 'PG_768', 'D3', 'Poltekkes Kemenkes RI Pangkalpinang', 'Farmasi', 2014, NULL),
('PJJP_769', 'PG_769', 'D3', 'POLTEKES KEMENKES PKP', 'Farmasi', 2020, NULL),
('PJJP_77', 'PG_77', 'D3', 'DIII', 'Manajemen Informatika', 0, NULL),
('PJJP_770', 'PG_770', 'D3', 'Akfar Hang Tuah Jakarta', 'Farmasi', 2011, NULL),
('PJJP_771', 'PG_771', 'D3', 'Poltekkes Kemenkes RI Pkp', 'Farmasi', 2013, NULL),
('PJJP_772', 'PG_772', 'D3', 'Poltekkes Kemenkes RI Pkp', 'Farmasi', 2012, NULL),
('PJJP_773', 'PG_773', 'D3', 'Univ. Kader Bangsa Palembang', 'Farmasi', 2013, NULL),
('PJJP_774', 'PG_774', 'D3', 'POLTEKES KEMENKES PKP', 'Farmasi', 2020, NULL),
('PJJP_775', 'PG_775', 'S1', 'Univ. Ahmad Dahlan Yogyakarta', 'Profesi Apoteker', 2016, NULL),
('PJJP_776', 'PG_776', 'D3', 'Poltekkes Kemenkes RI Pangkalpinang', 'Farmasi', 2013, NULL),
('PJJP_777', 'PG_777', 'SLTA', 'SMA N 1 Sungailiat', '', 1994, NULL),
('PJJP_778', 'PG_778', 'D3', 'Poltekkes Kemenkes RI Pangkalpinang', 'Farmasi', 2014, NULL),
('PJJP_779', 'PG_779', 'D3', 'Poltekkes Depkes RI Plg', 'Farmasi', 2009, NULL),
('PJJP_78', 'PG_78', 'D3', 'DIII', 'Perekam Medis', 0, NULL),
('PJJP_780', 'PG_780', 'D3', 'Poltekkes Kemenkes RI Pangkalpinang', 'Farmasi', 2014, NULL),
('PJJP_781', 'PG_781', 'D3', 'Akfar Harapan Palembang', 'Farmasi', 2010, NULL),
('PJJP_782', 'PG_782', 'D3', 'Poltekkes Kemenkes Pangkalpinang', 'Farmasi', 2017, NULL),
('PJJP_783', 'PG_783', 'D3', 'POLTIKES KEMENKES PALEMBANG', 'Farmasi', 2010, NULL),
('PJJP_784', 'PG_784', 'S1', 'UII Apoteker Yogjakarta', 'Profesi Apoteker', 2018, NULL),
('PJJP_785', 'PG_785', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Farmasi', 2014, NULL),
('PJJP_786', 'PG_786', 'D3', 'DIII farmasi poltekkes Kemneskes Pangkalpinang', 'Farmasi', 2017, NULL),
('PJJP_787', 'PG_787', 'D3', 'Univ. Kader Bangsa Palembang', 'Farmasi', 2012, NULL),
('PJJP_788', 'PG_788', 'S1', 'Universitas 17 Agustus 1945 Jkt', 'S1 Apt', 2021, NULL),
('PJJP_789', 'PG_789', 'SLTA', 'SMA Bengkulu Selatan', '', 1993, NULL),
('PJJP_79', 'PG_79', 'SLTA', 'SMEA', '', 0, NULL),
('PJJP_790', 'PG_790', 'D3', 'Poltekkes Kemenkes R.I Pangkalpinang', 'Gizi', 2014, NULL),
('PJJP_791', 'PG_791', 'D3', 'YAB Yogyakarta', 'Fisioterapi', 2012, NULL),
('PJJP_792', 'PG_792', 'S1PR', 'Profesi Kedokteran', 'Profesi Dokter', 2013, NULL),
('PJJP_793', 'PG_793', 'S2', '', 'Dokter Spesialis', 0, NULL),
('PJJP_794', 'PG_794', 'S2', '', 'Spesialis Patologi Kli', 0, NULL),
('PJJP_795', 'PG_795', 'D3', ' Politeknik Kesehatan Pangkalpinang', 'Gizi', 2015, NULL),
('PJJP_796', 'PG_796', 'S1', 'Universitas Aisyiyah Yogyakarta', 'S1 Profesi Ftsioterapi', 2017, NULL),
('PJJP_797', 'PG_797', 'D3', 'Univ. Kader Bangsa Palembang', 'Radiologi', 2010, NULL),
('PJJP_798', 'PG_798', 'D3', 'Poltekkes Kemenkes RI Plg', 'Analis Kesehatan', 2011, NULL),
('PJJP_799', 'PG_799', 'D3', 'Poltekkes Lampung', 'Analis Kesehatan', 2011, NULL),
('PJJP_8', 'PG_8', 'S1', 'STIH PERTIBA', 'Hukum', 2010, NULL),
('PJJP_80', 'PG_80', 'D3', 'D.III (AKPER)', 'Keperawatan', 0, NULL),
('PJJP_800', 'PG_800', 'D3', 'DIII Antro Palembang', 'DIII Teknik Rontjen', 2014, NULL),
('PJJP_801', 'PG_801', 'S1', 'Univ. Pasundan Bandung', 'Teknologi Pangan', 2009, NULL),
('PJJP_802', 'PG_802', 'S1', '', 'Gizi', 0, NULL),
('PJJP_803', 'PG_803', 'D4', 'D4 STIKES BINAWAN', '', 2017, NULL),
('PJJP_804', 'PG_804', 'D3', 'POLTEKES KEMENKES PALEMBANG', 'Analis Kesehatan', 2020, NULL),
('PJJP_805', 'PG_805', 'D3', 'Akfis Dustira Bandung', 'Fisioterapi', 2008, NULL),
('PJJP_806', 'PG_806', 'D3', 'AAK Manggala Yogyakarta', 'Analis Kesehatan', 2011, NULL),
('PJJP_807', 'PG_807', 'D3', 'DIII Analis Kesehatan Palembang', '', 2020, NULL),
('PJJP_808', 'PG_808', 'D3', 'POLTEKES KEMENKES PALEMBANG', 'Analis Kesehatan', 2020, NULL),
('PJJP_809', 'PG_809', 'D3', 'Univ. Kader Bangsa Plg', 'Analis Kesehatan', 2010, NULL),
('PJJP_81', 'PG_81', 'S1', 'S1 Kes. Masy', 'Kes. Masy', 2008, NULL),
('PJJP_810', 'PG_810', 'D3', 'StiKes Guna Bangsa Yogyakarta', 'Analis Kesehatan', 2013, NULL),
('PJJP_811', 'PG_811', 'D3', '', 'Radiology', 0, NULL),
('PJJP_812', 'PG_812', 'D3', 'Univ. Kader Bangsa Palembang', 'Analis Kesehatan', 2005, NULL),
('PJJP_813', 'PG_813', 'D3', 'Radiologi', 'Radiologi', 0, NULL),
('PJJP_814', 'PG_814', 'D3', 'AAK Widya Dharma Palembang', 'Analis Kesehatan', 2011, NULL),
('PJJP_815', 'PG_815', 'D3', 'Apikes Bandung', 'Perekam Medis', 2014, NULL),
('PJJP_816', 'PG_816', 'SLTA', 'SMA YPN Belinyu', '', 1989, NULL),
('PJJP_817', 'PG_817', 'D3', 'AMIK Atma Luhur Pangkalpinang', 'Manajemen Informatika', 2008, NULL),
('PJJP_818', 'PG_818', 'SLTA', 'SMKN 1 Sungailiat', 'Pemasaran', 2017, NULL),
('PJJP_819', 'PG_819', 'D3', 'Akper Pangkalpinang', 'Keperawatan', 2004, NULL),
('PJJP_82', 'PG_82', 'S1', 'S1', 'Kes mds', 2004, NULL),
('PJJP_820', 'PG_820', 'D3', 'Univ. Esa Unggul Jakarta', 'Perekam Medis', 2014, NULL),
('PJJP_821', 'PG_821', 'SLTA', 'SMA Taman Siswa Palembang', '', 2001, NULL),
('PJJP_822', 'PG_822', 'D3', 'Apikes Bandung', 'Perekam Medis', 2014, NULL),
('PJJP_823', 'PG_823', 'D3', '', 'Kebidanan', 0, NULL),
('PJJP_824', 'PG_824', 'SPK', 'SPK Pemkab. Bangka', 'Keperawatan', 2002, NULL),
('PJJP_825', 'PG_825', 'D3', 'Poltekkes Permata Indonesia Yogyakarta', 'Perekam Medis', 2014, NULL),
('PJJP_826', 'PG_826', 'SLTA', 'SMK Pasundan Cianjur', '', 2010, NULL),
('PJJP_827', 'PG_827', 'D3', 'Akper Baturaja', 'Keperawatan', 1999, NULL),
('PJJP_828', 'PG_828', 'D3', 'Politeknik TEDC Bandung', 'Perekam Medis', 2016, NULL),
('PJJP_829', 'PG_829', 'D3', 'Poltikes Bhakti Setya Indonesia Yogyakarta', 'Perekam Medis', 2015, NULL),
('PJJP_83', 'PG_83', 'S1', 'S1', 'Keperawatan', 2013, NULL),
('PJJP_830', 'PG_830', 'S1', 'Ttikes Rajawali Bandung', 'Profesi Ners.', 2018, NULL),
('PJJP_831', 'PG_831', 'SLTA', 'SLTA N 4 Pangkalpinang', '', 2002, NULL),
('PJJP_832', 'PG_832', 'SPK', 'SPK Pemkab. Bangka', 'Keperawatan', 2006, NULL),
('PJJP_833', 'PG_833', 'D3', 'Poltekkes Bhakti Setya', 'Perekam Medis', 2011, NULL),
('PJJP_834', 'PG_834', 'D3', 'DIII Rekam Medis dan Informasi Kesehatan', 'Rekam Medis', 2014, NULL),
('PJJP_835', 'PG_835', 'S1', '', 'Profesi Ners.', 0, NULL),
('PJJP_836', 'PG_836', 'SPK', 'SPK Pemkab. Bangka', 'Keperawatan', 2007, NULL),
('PJJP_837', 'PG_837', 'SPK', 'SPK Pemkab. Bangka', 'Keperawatan', 2006, NULL),
('PJJP_838', 'PG_838', 'S1', 'UNIV.JENDERAL ACHMAD YANI', 'Profesi Dokter', 2009, NULL),
('PJJP_839', 'PG_839', 'SLTA', 'SMA N 02 KARIMUN', 'IPS', 1999, NULL),
('PJJP_84', 'PG_84', 'SLTA', 'SMEA', 'Akuntansi', 1991, NULL),
('PJJP_840', 'PG_840', 'SLTA', 'SMA NEGERI 1 KARIMUN', 'IPS', 0, NULL),
('PJJP_841', 'PG_841', 'SMP', 'SMP Negeri 2', '', 1989, NULL),
('PJJP_842', 'PG_842', 'SLTA', 'SMAN 1 KARIMUN', 'IPS', 2011, NULL),
('PJJP_843', 'PG_843', 'S1', 'Universitas Karimun', 'Ilmu Pemerintahan', 2014, NULL),
('PJJP_844', 'PG_844', 'SLTA', 'SMA Dabo Singkep', 'IPS', 1987, NULL),
('PJJP_845', 'PG_845', 'D3', 'POLITEKNIK KOMPUTER NIAGA LPKIA BANDUNG', 'Manajemen Informatika', 2003, NULL),
('PJJP_846', 'PG_846', 'D3', 'STIE Trisakti', 'Akuntansi', 2003, NULL),
('PJJP_847', 'PG_847', 'S1', 'UNIVERSITAS BUNG HATTA SUMBAR', 'Akuntansi', 2007, NULL),
('PJJP_848', 'PG_848', 'D3', 'STMIK AMIK Riau', 'D3 Man. Informatika', 2015, NULL),
('PJJP_849', 'PG_849', 'SLTA', 'SMA Negeri 1 Karimun', '', 1992, NULL),
('PJJP_85', 'PG_85', 'SLTA', 'SMAK', 'Analisis', 1998, NULL),
('PJJP_850', 'PG_850', 'S1', 'UNIVERSITAS ISLAM RIAU', 'Ekonomi Manajemen', 2004, NULL),
('PJJP_851', 'PG_851', 'S1', 'POLITEKNIK NEGERI BATAM', 'Akuntansi', 2012, NULL),
('PJJP_852', 'PG_852', 'D3', 'LPKIA BANDUNG (PKN)', 'Administrasi Bisnis', 2000, NULL),
('PJJP_853', 'PG_853', 'S1', 'STIE YPKP BANDUNG', 'Akuntansi', 2006, NULL),
('PJJP_854', 'PG_854', 'S1', 'Universitas Bandung Raya Bandung', 'Akuntansi', 2000, NULL),
('PJJP_855', 'PG_855', 'SLTA', 'SMA Negeri 4 Karimun', '', 2008, NULL),
('PJJP_856', 'PG_856', 'D1', 'PII Komputindo Pekanbaru-Riau', 'Komputer', 2009, NULL),
('PJJP_857', 'PG_857', 'S1', 'Sekolah Tinggi Teknologi Telematika Cakrawala', 'Teknik', 0, NULL),
('PJJP_858', 'PG_858', 'S1', 'STIKES HANG TUAH PEKANBARU', 'Profesi Ners.', 2011, NULL),
('PJJP_859', 'PG_859', 'S1', 'STIE YKPN Yogyakarta', 'Akuntansi', 2005, NULL),
('PJJP_86', 'PG_86', 'S1', 'Universitas Nasional', 'Profesi Ners.', 2021, NULL),
('PJJP_860', 'PG_860', 'S1', 'UIN Suska Riau', 'manajemen', 2009, NULL),
('PJJP_861', 'PG_861', 'S1', 'UNIVERSITAS PASUNDAN BANDUNG', 'Pendidikan', 2013, NULL),
('PJJP_862', 'PG_862', 'S1', 'Stikes Karimun Batam', 'Profesi Ners.', 2014, NULL),
('PJJP_863', 'PG_863', 'D3', 'POLTEKES TG.PINANG', 'Keperawatan', 2010, NULL),
('PJJP_864', 'PG_864', 'SD', 'SD N Dabo', '', 0, NULL),
('PJJP_865', 'PG_865', 'SLTA', 'SMU N 004 KARIMUN', 'IPA', 2004, NULL),
('PJJP_866', 'PG_866', 'D3', 'UNIVERSITAS PADJAJARAN BANDUNG', 'Teknik Komputer', 2009, NULL),
('PJJP_867', 'PG_867', 'S1', 'Universitas Andalas Padang', 'Biologi', 2002, NULL),
('PJJP_868', 'PG_868', 'S1', 'Universitas Riau', 'Ekonomi Pembangunan', 2013, NULL),
('PJJP_869', 'PG_869', 'SLTA', 'SMK Yaspika', 'Penjualan/ Manajemen', 2005, NULL),
('PJJP_87', 'PG_87', 'S1', 'S1 Hukum', 'Bisnis', 2015, NULL),
('PJJP_870', 'PG_870', 'SLTA', 'SMK N 1 Karimun', 'Teknik Listrik', 2004, NULL),
('PJJP_871', 'PG_871', 'SLTA', 'SMK SEI. BATI', 'IPS', 2010, NULL),
('PJJP_872', 'PG_872', 'SLTA', 'SMAN Dangung-Dangung Payakumbuh', 'Sosial', 1991, NULL),
('PJJP_873', 'PG_873', 'SMP', 'Madrasah Tsanawiyah Jember', '', 1989, NULL),
('PJJP_874', 'PG_874', 'SLTA', 'SMK Yaspika', 'Penjualan', 2009, NULL),
('PJJP_875', 'PG_875', 'SLTA', 'SMA N 1 KARIMUN', '', 2002, NULL),
('PJJP_876', 'PG_876', 'S1', 'Universitas Riau', 'S1 - Akuntansi', 2014, NULL),
('PJJP_877', 'PG_877', 'SMP', 'SMP Negeri 1 Dabo Singkep', '', 1987, NULL),
('PJJP_878', 'PG_878', 'S1', 'Universitas Terbuka', 'Manajemen', 2022, NULL),
('PJJP_879', 'PG_879', 'SLTA', 'SMK PERKAPALAN TG.UBAN', 'Mesin', 2003, NULL),
('PJJP_88', 'PG_88', 'S1', 'S1', 'Keperawatan', 2013, NULL),
('PJJP_880', 'PG_880', 'D3', 'YAYASAN BINALITA MEDAN', 'Elektromedis', 2014, NULL),
('PJJP_881', 'PG_881', 'SLTA', 'SMK Bhakti Bangsa Bekasi', 'Farmasi', 2016, NULL),
('PJJP_882', 'PG_882', 'SLTA', 'SMA 02 MERAL', 'IPS', 1994, NULL),
('PJJP_883', 'PG_883', 'SLTA', 'SMK Negeri 01 Karimun', 'Listrik Instalasi', 2011, NULL),
('PJJP_884', 'PG_884', 'S1', 'UNIV. KRISTEN MARANA BANDUNG', 'Psikologi', 2006, NULL),
('PJJP_885', 'PG_885', 'S1', 'Univ. Islam N Suska Pekanbaru', 'Ekonomi Islam', 2009, NULL),
('PJJP_886', 'PG_886', 'SD', 'SD Negeri Tg. Batu Karimun', '', 1992, NULL),
('PJJP_887', 'PG_887', 'SLTA', 'SMA PAKET C BELAKANG PADANG', '', 2011, NULL),
('PJJP_888', 'PG_888', 'SLTA', 'MA USB KARIMUN', '', 2011, NULL),
('PJJP_889', 'PG_889', 'SLTA', 'SMK Negri 1 Tg. Balai Karimun', '', 2004, NULL),
('PJJP_89', 'PG_89', 'SLTA', 'SMK Prog 3 Thn', 'Multimedia', 2014, NULL),
('PJJP_890', 'PG_890', 'D3', 'POLTEKES KEMENKES TANJUNG PINANG', 'Keperawatan', 2015, NULL),
('PJJP_891', 'PG_891', 'D3', 'Stikes Hangtuah Tanjung Pinang', 'Keperawatan', 2013, NULL),
('PJJP_892', 'PG_892', 'S1', 'STIKES DELI HUSADA DEL TUA MEDAN', 'Profesi Ners.', 0, NULL),
('PJJP_893', 'PG_893', 'D3', 'Politeknik Kesehatan Tanjung Pinang', 'Keperawatan', 2011, NULL),
('PJJP_894', 'PG_894', 'D3', 'STIKES AL-IRSYAD AL-ISLAMIYAH CILACAP', 'Keperawatan', 2007, NULL),
('PJJP_895', 'PG_895', 'D3', 'UNIVERSITAS BATAM', 'Keperawatan', 0, NULL),
('PJJP_896', 'PG_896', 'D3', 'STIKES PERSADA HUSADA INDONESIA', 'Keperawatan', 2014, NULL),
('PJJP_897', 'PG_897', 'D3', 'Poltekkes Kemenkes Tanjung Pinang', 'Keperawatan', 2016, NULL),
('PJJP_898', 'PG_898', 'S1', 'STIKES DHARMA HUSADA', 'Profesi Ners.', 2012, NULL),
('PJJP_899', 'PG_899', 'S1', 'Universitas Sriwijaya', '.Profesi Dokter Umum', 2018, NULL);
INSERT INTO `pegawai_jjg_pddk` (`id_pegawai_jjg_pddk`, `id_pegawai`, `jenjang_pendidikan`, `nm_jenjang_pendidikan`, `jurusan`, `tahun_lulus`, `no_ijazah`) VALUES
('PJJP_9', 'PG_9', 'S1', 'STIH PERTIBA Pangkalpinang', 'Hukum', 2018, NULL),
('PJJP_90', 'PG_90', 'SLTA', 'SMK NEGERI 1 PANGKALPINANG', 'ADMINISTRASI', 2012, NULL),
('PJJP_900', 'PG_900', 'S1', 'Fakultas kedokteran Universitas Andalas Padang', 'Profesi Dokter', 2015, NULL),
('PJJP_901', 'PG_901', 'S1', 'UNIV.JENDERAL ACHMAD YANI CIMAHI', 'Profesi Dokter', 2011, NULL),
('PJJP_902', 'PG_902', 'S1', 'Universitas Muhammadiyah Sumatera Utara', 'S1 - Dokter Umum', 2017, NULL),
('PJJP_903', 'PG_903', 'S1', 'UNIVERSITAS METHODIS INDONESIA', 'Profesi Dokter', 0, NULL),
('PJJP_904', 'PG_904', 'S1', 'Univ Gadjah Mada', 'Spesialis Anestesi', 2014, NULL),
('PJJP_905', 'PG_905', 'S1', 'UNIV.JENDERAL ACHMAD YANI', 'Profesi Dokter', 2011, NULL),
('PJJP_906', 'PG_906', 'S1', 'FK Univ Muhammadiyah Sumatera Utara', 'S1 - Dokter Umum', 2016, NULL),
('PJJP_907', 'PG_907', 'D3', 'Akper RSU Herna Medan', 'Keperawatan', 2011, NULL),
('PJJP_908', 'PG_908', 'D3', 'Poltekkes KemenkesTg. Pinang', 'Keperawatan', 2018, NULL),
('PJJP_909', 'PG_909', 'D3', 'Poltekkes Kemenkes Tg Pinang', 'Keperawatan', 2016, NULL),
('PJJP_91', 'PG_91', 'S2', 'S2 Kesehatan', 'Kespr O', 1993, NULL),
('PJJP_910', 'PG_910', 'S1', 'STIKES PERINTIS SUMBAR', 'Profesi Ners.', 2014, NULL),
('PJJP_911', 'PG_911', 'S1', 'Universitas Alma Ata Yogyakarta', 'Profesi Ners.', 2017, NULL),
('PJJP_912', 'PG_912', 'S1', 'STIKES DELI HUSADA', 'Profesi Ners.', 2013, NULL),
('PJJP_913', 'PG_913', 'D3', 'STIKES Putra Abadi Langkat', 'Keperawatan', 2010, NULL),
('PJJP_914', 'PG_914', 'D3', 'STIKES Payung Negeri Pekanbaru', 'Keperawatan', 2011, NULL),
('PJJP_915', 'PG_915', 'D3', 'Poltekkes Kemenkes Tg Pinang', 'DIII Keperawatan', 2019, NULL),
('PJJP_916', 'PG_916', 'S1', 'STIKES Aisyiyah Yogyakarta', 'Profesi Ners', 2012, NULL),
('PJJP_917', 'PG_917', 'D3', 'STKES PAYUNG NEGERI PEKANBARU', 'Keperawatan', 2010, NULL),
('PJJP_918', 'PG_918', 'S1', 'STIKES MERCU Bakti jaya Padang', 'Profesi Ners.', 0, NULL),
('PJJP_919', 'PG_919', 'D3', 'KEPERAWATAN PEMKAB LAMONGAN', 'Keperawatan', 2012, NULL),
('PJJP_92', 'PG_92', 'SMP', 'Mts Plus Bahrul Ulum Sungailiat', '', 2006, NULL),
('PJJP_920', 'PG_920', 'D3', 'Akper Tjoet Nya\'Dhien', 'Keperawatan', 2015, NULL),
('PJJP_921', 'PG_921', 'D3', 'Politeknik Kesehatan Tg Pinang', 'Keperawatan', 2017, NULL),
('PJJP_922', 'PG_922', 'D3', 'Dharma Husada Pekanbaru', 'DIII Keperawatan', 2015, NULL),
('PJJP_923', 'PG_923', 'D3', 'Akper Anging Mammiri', 'Keperawatan', 2013, NULL),
('PJJP_924', 'PG_924', 'D3', 'POLTEKES KEMENKES TG.PINANG', 'Keperawatan', 2012, NULL),
('PJJP_925', 'PG_925', 'D3', 'Keperawatan Pekanbaru', 'Keperawatan', 2011, NULL),
('PJJP_926', 'PG_926', 'D3', 'Poltekkes Kemenkes Tanjung Pinang', 'Keperawatan', 2016, NULL),
('PJJP_927', 'PG_927', 'D3', 'Akper Universitas Dharma Agung Medan', 'Keperawatan', 1996, NULL),
('PJJP_928', 'PG_928', 'S1', 'Universitasa Riau', 'Profesi Ners.', 2011, NULL),
('PJJP_929', 'PG_929', 'D3', 'Poltekes Tg. Pinang', 'Keperawatan', 0, NULL),
('PJJP_93', 'PG_93', 'SLTA', 'SMUN 2', 'IPS', 1997, NULL),
('PJJP_930', 'PG_930', 'D3', 'Poltekkes kemenkes tanjung pinang', 'DIII Keperawatan', 2018, NULL),
('PJJP_931', 'PG_931', 'D3', 'Poltekkes Kemenkes Tg Pinang', 'Keperawatan', 2016, NULL),
('PJJP_932', 'PG_932', 'S1', 'STIKES Payung Negeri Pekanbaru', 'Profesi Ners', 2017, NULL),
('PJJP_933', 'PG_933', 'D3', 'Universitas Batam', 'Keperawatan', 2011, NULL),
('PJJP_934', 'PG_934', 'S1', 'Stikes Mitra Bunda Persada Batam', 'Profesi ners.', 2018, NULL),
('PJJP_935', 'PG_935', 'S1', 'Univ Respati Yogyakarta', 'Profesi Ners.', 2018, NULL),
('PJJP_936', 'PG_936', 'S1', 'STIKES MUHAMMADIYAH PALEMBANG', 'Profesi Ners.', 2013, NULL),
('PJJP_937', 'PG_937', '', '', '', 0, NULL),
('PJJP_938', 'PG_938', 'S1', 'Stikes Karimun Batam', 'Keperawatan', 2014, NULL),
('PJJP_939', 'PG_939', 'D3', 'Poltekes kemenkes tg pinang', 'DIII Keperawatan', 2017, NULL),
('PJJP_94', 'PG_94', 'SLTA', 'SMU 2003', 'IPA', 2003, NULL),
('PJJP_940', 'PG_940', 'D3', 'Poltekkes Tanjung Pinang', 'Keperawatan', 2017, NULL),
('PJJP_941', 'PG_941', 'D3', 'Poltekes Kemenkes Tanjung Pinang', 'Keperawatan', 2015, NULL),
('PJJP_942', 'PG_942', 'S1', 'Stikes fort de kock bukit tinggi', 'Profesi Ners.', 2015, NULL),
('PJJP_943', 'PG_943', 'D3', 'AKPER DHARMA HUSADA CIREBON JAWA BARAT', 'Keperawatan', 2003, NULL),
('PJJP_944', 'PG_944', 'D3', 'STIKES MITRA BUNDA PERSADA BATAM', 'Keperawatan', 2011, NULL),
('PJJP_945', 'PG_945', 'D3', 'Poltekes Depkes Riau', 'Keperawatan', 2010, NULL),
('PJJP_946', 'PG_946', 'D3', 'Akbid Payung Negri Pekanbaru', 'Kebidanan', 2006, NULL),
('PJJP_947', 'PG_947', 'S1', '	STIKES Hang Tuah Tanjung Pinang', 'Profesi Ners.', 0, NULL),
('PJJP_948', 'PG_948', 'D3', 'Akademi Kebidanan Anugerah Bintan Tg Pinang', 'D3 Kebidanan', 2012, NULL),
('PJJP_949', 'PG_949', 'D3', 'keperawatan Hang Tuah Tg.Pinang', 'Keperawatan', 2009, NULL),
('PJJP_95', 'PG_95', 'S1', 'S.1 (DOKTER)', 'Profesi Dokter', 0, NULL),
('PJJP_950', 'PG_950', 'S1', 'KEPERAWATAN', 'Profesi Ners.', 0, NULL),
('PJJP_951', 'PG_951', 'S1', 'STIKES Deli Husada Deli Tua', 'Profesi Ners.', 2015, NULL),
('PJJP_952', 'PG_952', 'D3', 'Akper Indah Medan', 'Keperawatan', 2010, NULL),
('PJJP_953', 'PG_953', 'D3', 'Stikes Mitra Bunda Persada Batam', 'DIII Keperawatan', 2016, NULL),
('PJJP_954', 'PG_954', 'S1', 'STIKES Mitra Bunda Persada Batam', '.Profesi Ners', 2018, NULL),
('PJJP_955', 'PG_955', 'S1', 'Stikes Surya Mitra Husada Kediri', 'Profesi Ners.', 2017, NULL),
('PJJP_956', 'PG_956', 'D3', 'Universitas Batam', 'Keperawatan', 2009, NULL),
('PJJP_957', 'PG_957', 'S1', '	Universitas Hasanuddin', 'Spesialis Anak', 2010, NULL),
('PJJP_958', 'PG_958', 'S2', '', 'Sp. Penyakit Dalam', 0, NULL),
('PJJP_959', 'PG_959', 'S1', 'Universitas Hasanuddin Makasar', 'Spesialis Obgin', 2009, NULL),
('PJJP_96', 'PG_96', 'D3', 'D3 Keperawatan', 'Keperawatan', 1997, NULL),
('PJJP_960', 'PG_960', 'S2', 'Universitas Gajah Madha', 'Spesialis Bedah', 2004, NULL),
('PJJP_961', 'PG_961', 'S1', 'UNIVERSITAS ADJAJARAN', 'Dokter Gigi', 2012, NULL),
('PJJP_962', 'PG_962', 'S1', 'Universitas Andalas', 'Profesi Dokter Gigi', 2020, NULL),
('PJJP_963', 'PG_963', 'D3', 'Unriyo Yogyakarta', 'Kebidanan', 2010, NULL),
('PJJP_964', 'PG_964', 'S1', 'Universitas Sumatera Utara', 'Profesi Ners.', 2011, NULL),
('PJJP_965', 'PG_965', 'D3', 'UNIV. BATAM', 'Keperawatan', 2006, NULL),
('PJJP_966', 'PG_966', 'S1', 'Stikes Surya Mitra Husada Kediri', 'Profesi ners.', 2016, NULL),
('PJJP_967', 'PG_967', 'D3', 'Akper Sungai Penuh Kerinci', 'Keperawatan', 2009, NULL),
('PJJP_968', 'PG_968', 'D3', 'AKADEMIMKEPERAWATAN IMELDA MEDAN', 'keperawatan', 2013, NULL),
('PJJP_969', 'PG_969', 'S1', 'Sekolah Tinggi Ilmu Kesehatan Aisyiyah Yogyakarta', 'Profesi Ners.', 2010, NULL),
('PJJP_97', 'PG_97', 'SLTA', 'Paket C PKBM Kurnia Pangkalpinang', '', 2003, NULL),
('PJJP_970', 'PG_970', 'D3', '', 'Keperawatan', 0, NULL),
('PJJP_971', 'PG_971', 'D3', 'Universitas Batam', 'Kebidanan', 2009, NULL),
('PJJP_972', 'PG_972', 'D3', 'Akper sehat Binjai', 'Keperawatan', 2009, NULL),
('PJJP_973', 'PG_973', 'D3', 'Nauli Husada Sibolga', 'Kebidanan', 2006, NULL),
('PJJP_974', 'PG_974', 'D3', 'Akper Harapan Raya', 'Kebidanan', 2008, NULL),
('PJJP_975', 'PG_975', 'D3', 'Poltekes Tg Pinang', 'Keperawatan', 0, NULL),
('PJJP_976', 'PG_976', 'D3', 'Akper Telegorejo', 'Keperawatan', 2000, NULL),
('PJJP_977', 'PG_977', 'D3', 'Stikes Hang tuah Tg Pinang', 'DIII Keperawatan', 2009, NULL),
('PJJP_978', 'PG_978', 'D3', 'STIKES ST.ELISABETH MEDAN', 'Keperawatan', 2009, NULL),
('PJJP_979', 'PG_979', 'S1', 'KEPERAWATAN', 'Profesi Ners.', 0, NULL),
('PJJP_98', 'PG_98', 'D3', 'D3', 'Akuntansi', 2003, NULL),
('PJJP_980', 'PG_980', 'D3', 'Poltekkes Kemenkes Tanjung Pinang', 'DIII Keperawatan', 2019, NULL),
('PJJP_981', 'PG_981', 'D3', 'UPTD Akper Anging Mammiri Sulsel', 'DIII Keperawatan', 2013, NULL),
('PJJP_982', 'PG_982', 'D3', 'Poltekkes Kemenkes Jambi', 'Keperawatan Gigi', 2014, NULL),
('PJJP_983', 'PG_983', 'D3', 'Keperawatan Bandung', 'Keperawatan', 2007, NULL),
('PJJP_984', 'PG_984', 'D3', 'POLTEKES KEMENKES TANJUNG PINANG', 'Keperawatan', 2015, NULL),
('PJJP_985', 'PG_985', 'D3', 'Akper Hangtuah Tg. Pinang', 'Keperawatan', 2007, NULL),
('PJJP_986', 'PG_986', 'D3', 'Univ Aisyiyah Yogyakarta', 'Kebidanan', 2018, NULL),
('PJJP_987', 'PG_987', 'D3', 'STIKES MITRA BUNDA PERSADA BATAM', 'Keperawatan', 2011, NULL),
('PJJP_988', 'PG_988', 'S1', 'STIKES BATAM', 'Profesi Ners.', 0, NULL),
('PJJP_989', 'PG_989', 'S1', 'Univ Sumut', 'Profesi ners.', 2012, NULL),
('PJJP_99', 'PG_99', 'SLTA', 'SMA 1993', 'IPA', 1993, NULL),
('PJJP_990', 'PG_990', 'S1', 'STIKES Pekanbaru Medical Center', 'Profesi Ners', 2019, NULL),
('PJJP_991', 'PG_991', 'D3', 'Universitas Abdurrab Riau', 'Kebidanan', 2010, NULL),
('PJJP_992', 'PG_992', 'S1', 'STIKES Hangtuah Tg Pinang', 'Profesi Ners', 2019, NULL),
('PJJP_993', 'PG_993', 'S1', 'Stikes Mercu Bakti Jaya Padang', 'Profesi Ners.', 2016, NULL),
('PJJP_994', 'PG_994', 'D3', 'DHARMA HUSADA', 'Keperawatan', 2012, NULL),
('PJJP_995', 'PG_995', 'D3', 'Akper Tanjung Pinang', 'Keperawatan', 2010, NULL),
('PJJP_996', 'PG_996', 'S1', 'Stikes Hangtuah Tanjung Pinang', 'Profesi Ners.', 2016, NULL),
('PJJP_997', 'PG_997', 'D3', 'AKPER INDAH MEDAH', 'Keperawatan', 2007, NULL),
('PJJP_998', 'PG_998', 'D3', 'Poltekes Depkes Riau', 'Keperawatan', 2009, NULL),
('PJJP_999', 'PG_999', 'D3', 'UNISA Yogyakarta', 'DIII Kebidanan', 2016, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_keluarga`
--

CREATE TABLE `pegawai_keluarga` (
  `id_pegawai_keluarga` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_ibu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pekerjaan_ibu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_ayah` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pekerjaan_ayah` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_pelatihan`
--

CREATE TABLE `pegawai_pelatihan` (
  `id_pegawai_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `upload_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time_upload` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_peldik`
--

CREATE TABLE `pegawai_peldik` (
  `id_pegawai_peldik` int NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_penyelenggara_peldik_list` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nm_peldik` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_peldik_mulai` date NOT NULL,
  `tgl_peldik_selesai` date NOT NULL,
  `jml_jam_peldik` time NOT NULL,
  `upload_berkas` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `time_upload` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_peldik`
--

INSERT INTO `pegawai_peldik` (`id_pegawai_peldik`, `id_pegawai`, `id_penyelenggara_peldik_list`, `nm_peldik`, `tgl_peldik_mulai`, `tgl_peldik_selesai`, `jml_jam_peldik`, `upload_berkas`, `time_upload`) VALUES
(4, 'PG_361', 'PD_1', 'nkjk', '2023-05-18', '2023-05-19', '23:59:00', '82b644ea3566dfdc4b56665019853dc0.pdf', '2023-05-15 13:34:29'),
(5, 'PG_361', 'PD_1', 'aaa', '2023-05-15', '2023-05-16', '12:12:00', '23e66e26756e6f7923c4e7fc6b0ec335.pdf', '2023-05-15 21:29:02'),
(7, 'PG_361', 'PD_2', 'a123', '2023-06-01', '2023-05-16', '12:02:00', 'd88f52296a95ab6a9f3c35bc887b9674.pdf', '2023-05-16 11:50:59');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_penempatan`
--

CREATE TABLE `pegawai_penempatan` (
  `id_pengawai_penempatan` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_level` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_bisnis` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_usaha` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_organisasi` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_kerja` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_kerja_sub` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_unit_lokasi` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_penempatan`
--

INSERT INTO `pegawai_penempatan` (`id_pengawai_penempatan`, `id_pegawai`, `id_unit_level`, `id_unit_bisnis`, `id_unit_usaha`, `id_unit_organisasi`, `id_unit_kerja`, `id_unit_kerja_sub`, `id_unit_lokasi`) VALUES
('PP_1', 'PG_1', 'A1', 'B1', 'C1', 'D1', 'E2', 'F4', 'L1'),
('PP_10', 'PG_10', 'A7', 'B1', 'C1', 'D3', 'E6', 'F8', 'L1'),
('PP_100', 'PG_100', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1000', 'PG_1000', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_1001', 'PG_1001', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_1002', 'PG_1002', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1003', 'PG_1003', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1004', 'PG_1004', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_1005', 'PG_1005', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1006', 'PG_1006', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_1007', 'PG_1007', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1008', 'PG_1008', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_1009', 'PG_1009', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_101', 'PG_101', 'A15', 'B2', 'C2', 'D9', 'E19', 'F41', 'L1'),
('PP_1010', 'PG_1010', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1011', 'PG_1011', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1012', 'PG_1012', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1013', 'PG_1013', 'A12', 'B2', 'C4', 'D15', 'E33', 'F71', 'L4'),
('PP_1014', 'PG_1014', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1015', 'PG_1015', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1016', 'PG_1016', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_1017', 'PG_1017', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1018', 'PG_1018', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1019', 'PG_1019', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_102', 'PG_102', 'A12', 'B2', 'C2', 'D9', 'E19', 'F41', 'L1'),
('PP_1020', 'PG_1020', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1021', 'PG_1021', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1022', 'PG_1022', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_1023', 'PG_1023', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_1024', 'PG_1024', 'A15', 'B2', 'C4', 'D16', 'E38', 'F121', 'L4'),
('PP_1025', 'PG_1025', 'A15', 'B2', 'C4', 'D16', 'E38', 'F121', 'L4'),
('PP_1026', 'PG_1026', 'A15', 'B2', 'C4', 'D16', 'E40', 'F123', 'L4'),
('PP_1027', 'PG_1027', 'A12', 'B2', 'C4', 'D16', 'E37', 'F120', 'L4'),
('PP_1028', 'PG_1028', 'A15', 'B2', 'C4', 'D16', 'E38', 'F121', 'L4'),
('PP_1029', 'PG_1029', 'A13', 'B2', 'C4', 'D16', 'E39', 'F122', 'L4'),
('PP_103', 'PG_103', 'A14', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1030', 'PG_1030', 'A15', 'B2', 'C4', 'D16', 'E39', 'F122', 'L4'),
('PP_1031', 'PG_1031', 'A15', 'B2', 'C4', 'D16', 'E39', 'F122', 'L4'),
('PP_1032', 'PG_1032', 'A15', 'B2', 'C4', 'D16', 'E40', 'F123', 'L4'),
('PP_1033', 'PG_1033', 'A15', 'B2', 'C4', 'D16', 'E40', 'F123', 'L4'),
('PP_1034', 'PG_1034', 'A13', 'B2', 'C4', 'D16', 'E38', 'F121', 'L4'),
('PP_1035', 'PG_1035', 'A15', 'B2', 'C4', 'D16', 'E40', 'F123', 'L4'),
('PP_1036', 'PG_1036', 'A15', 'B2', 'C4', 'D16', 'E39', 'F122', 'L4'),
('PP_1037', 'PG_1037', 'A15', 'B2', 'C4', 'D16', 'E39', 'F122', 'L4'),
('PP_1038', 'PG_1038', 'A13', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1039', 'PG_1039', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_104', 'PG_104', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1040', 'PG_1040', 'A15', 'B2', 'C4', 'D17', 'E44', 'F128', 'L4'),
('PP_1041', 'PG_1041', 'A15', 'B2', 'C4', 'D17', 'E45', 'F129', 'L4'),
('PP_1042', 'PG_1042', 'A15', 'B2', 'C4', 'D17', 'E45', 'F129', 'L4'),
('PP_1043', 'PG_1043', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1044', 'PG_1044', 'A15', 'B2', 'C4', 'D17', 'E44', 'F128', 'L4'),
('PP_1045', 'PG_1045', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1046', 'PG_1046', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1047', 'PG_1047', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1048', 'PG_1048', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1049', 'PG_1049', 'A15', 'B2', 'C4', 'D17', 'E44', 'F128', 'L4'),
('PP_105', 'PG_105', 'A15', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1050', 'PG_1050', 'A15', 'B2', 'C4', 'D17', 'E45', 'F129', 'L4'),
('PP_1051', 'PG_1051', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1052', 'PG_1052', 'A13', 'B2', 'C4', 'D17', 'E44', 'F128', 'L4'),
('PP_1053', 'PG_1053', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1054', 'PG_1054', 'A15', 'B2', 'C4', 'D17', 'E45', 'F129', 'L4'),
('PP_1055', 'PG_1055', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1056', 'PG_1056', 'A15', 'B2', 'C4', 'D17', 'E42', 'F125', 'L4'),
('PP_1057', 'PG_1057', 'A15', 'B2', 'C4', 'D17', 'E43', 'F126', 'L4'),
('PP_1058', 'PG_1058', 'A12', 'B2', 'C4', 'D17', 'E41', 'F124', 'L4'),
('PP_1059', 'PG_1059', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_106', 'PG_106', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1060', 'PG_1060', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1061', 'PG_1061', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1062', 'PG_1062', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1063', 'PG_1063', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1064', 'PG_1064', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1065', 'PG_1065', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1066', 'PG_1066', 'A15', 'B2', 'C4', 'D18', 'E46', 'F130', 'L4'),
('PP_1067', 'PG_1067', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1068', 'PG_1068', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1069', 'PG_1069', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_107', 'PG_107', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1070', 'PG_1070', 'A13', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1071', 'PG_1071', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1072', 'PG_1072', 'A15', 'B2', 'C4', 'D18', 'E46', 'F130', 'L4'),
('PP_1073', 'PG_1073', 'A15', 'B2', 'C4', 'D18', 'E47', 'F131', 'L4'),
('PP_1074', 'PG_1074', 'A14', 'B2', 'C4', 'D18', 'E46', 'F130', 'L4'),
('PP_1075', 'PG_1075', 'A9', 'B2', 'C5', 'D10', 'E23', 'F49', 'L1'),
('PP_1076', 'PG_1076', 'A12', 'B2', 'C5', 'D7', 'E14', 'F26', 'L1'),
('PP_1077', 'PG_1077', 'A15', 'B2', 'C5', 'D7', 'E17', 'F28', 'L1'),
('PP_1078', 'PG_1078', 'A13', 'B2', 'C5', 'D7', 'E17', 'F28', 'L1'),
('PP_1079', 'PG_1079', 'A13', 'B2', 'C5', 'D8', 'E15', 'F40', 'L1'),
('PP_108', 'PG_108', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1080', 'PG_1080', 'A15', 'B2', 'C5', 'D9', 'E19', 'F41', 'L1'),
('PP_1081', 'PG_1081', 'A15', 'B2', 'C5', 'D9', 'E21', 'F45', 'L1'),
('PP_1082', 'PG_1082', 'A13', 'B2', 'C5', 'D9', 'E21', 'F44', 'L1'),
('PP_1083', 'PG_1083', 'A12', 'B2', 'C5', 'D9', 'E19', 'F41', 'L1'),
('PP_1084', 'PG_1084', 'A13', 'B2', 'C5', 'D9', 'E21', 'F45', 'L1'),
('PP_1085', 'PG_1085', 'A15', 'B2', 'C5', 'D9', 'E21', 'F45', 'L1'),
('PP_1086', 'PG_1086', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1087', 'PG_1087', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1088', 'PG_1088', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1089', 'PG_1089', 'A15', 'B2', 'C5', 'D18', 'E46', 'F130', 'L1'),
('PP_109', 'PG_109', 'A13', 'B2', 'C2', 'D9', 'E21', 'F44', 'L1'),
('PP_1090', 'PG_1090', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1091', 'PG_1091', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1092', 'PG_1092', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1093', 'PG_1093', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1094', 'PG_1094', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1095', 'PG_1095', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1096', 'PG_1096', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1097', 'PG_1097', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1098', 'PG_1098', 'A12', 'B2', 'C5', 'D14', 'E28', 'F61', 'L1'),
('PP_1099', 'PG_1099', 'A13', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_11', 'PG_11', 'A15', 'B1', 'C1', 'D9', 'E22', 'F48', 'L1'),
('PP_110', 'PG_110', 'A15', 'B2', 'C2', 'D9', 'E21', 'F44', 'L1'),
('PP_1100', 'PG_1100', 'A13', 'B2', 'C5', 'D14', 'E30', 'F63', 'L1'),
('PP_1101', 'PG_1101', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1102', 'PG_1102', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1103', 'PG_1103', 'A15', 'B2', 'C5', 'D14', 'E30', 'F63', 'L1'),
('PP_1104', 'PG_1104', 'A15', 'B2', 'C5', 'D14', 'E30', 'F63', 'L1'),
('PP_1105', 'PG_1105', 'A15', 'B2', 'C5', 'D18', 'E46', 'F130', 'L1'),
('PP_1106', 'PG_1106', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1107', 'PG_1107', 'A15', 'B2', 'C5', 'D18', 'E46', 'F130', 'L1'),
('PP_1108', 'PG_1108', 'A15', 'B2', 'C5', 'D18', 'E46', 'F130', 'L1'),
('PP_1109', 'PG_1109', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_111', 'PG_111', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1110', 'PG_1110', 'A15', 'B2', 'C5', 'D14', 'E29', 'F62', 'L1'),
('PP_1111', 'PG_1111', 'A13', 'B2', 'C5', 'D18', 'E46', 'F130', 'L1'),
('PP_1112', 'PG_1112', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1113', 'PG_1113', 'A12', 'B2', 'C5', 'D15', 'E33', 'F71', 'L1'),
('PP_1114', 'PG_1114', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1115', 'PG_1115', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1116', 'PG_1116', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1117', 'PG_1117', 'A15', 'B2', 'C5', 'D15', 'E34', 'F84', 'L1'),
('PP_1118', 'PG_1118', 'A15', 'B2', 'C5', 'D15', 'E34', 'F79', 'L1'),
('PP_1119', 'PG_1119', 'A15', 'B2', 'C5', 'D15', 'E34', 'F78', 'L1'),
('PP_112', 'PG_112', 'A14', 'B2', 'C2', 'D9', 'E22', 'F48', 'L1'),
('PP_1120', 'PG_1120', 'A15', 'B2', 'C5', 'D15', 'E34', 'F80', 'L1'),
('PP_1121', 'PG_1121', 'A15', 'B2', 'C5', 'D15', 'E34', 'F84', 'L1'),
('PP_1122', 'PG_1122', 'A15', 'B2', 'C5', 'D15', 'E34', 'F86', 'L1'),
('PP_1123', 'PG_1123', 'A15', 'B2', 'C5', 'D15', 'E34', 'F78', 'L1'),
('PP_1124', 'PG_1124', 'A15', 'B2', 'C5', 'D15', 'E34', 'F86', 'L1'),
('PP_1125', 'PG_1125', 'A15', 'B2', 'C5', 'D15', 'E34', 'F76', 'L1'),
('PP_1126', 'PG_1126', 'A13', 'B2', 'C5', 'D15', 'E36', 'F119', 'L1'),
('PP_1127', 'PG_1127', 'A13', 'B2', 'C5', 'D15', 'E34', 'F72', 'L1'),
('PP_1128', 'PG_1128', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1129', 'PG_1129', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_113', 'PG_113', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1130', 'PG_1130', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1131', 'PG_1131', 'A14', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1132', 'PG_1132', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1133', 'PG_1133', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1134', 'PG_1134', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1135', 'PG_1135', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1136', 'PG_1136', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1137', 'PG_1137', 'A15', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1138', 'PG_1138', 'A13', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1139', 'PG_1139', 'A15', 'B2', 'C5', 'D15', 'E34', 'F72', 'L1'),
('PP_114', 'PG_114', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1140', 'PG_1140', 'A14', 'B2', 'C5', 'D15', 'E35', 'F98', 'L1'),
('PP_1141', 'PG_1141', 'A15', 'B2', 'C5', 'D16', 'E37', 'F120', 'L1'),
('PP_1142', 'PG_1142', 'A12', 'B2', 'C5', 'D17', 'E41', 'F124', 'L1'),
('PP_1143', 'PG_1143', 'A15', 'B2', 'C5', 'D17', 'E42', 'F125', 'L1'),
('PP_1144', 'PG_1144', 'A15', 'B2', 'C5', 'D17', 'E43', 'F126', 'L1'),
('PP_1145', 'PG_1145', 'A15', 'B2', 'C5', 'D16', 'E37', 'F120', 'L1'),
('PP_1146', 'PG_1146', 'A15', 'B2', 'C5', 'D17', 'E44', 'F128', 'L1'),
('PP_1147', 'PG_1147', 'A14', 'B2', 'C5', 'D17', 'E43', 'F126', 'L1'),
('PP_1148', 'PG_1148', 'A15', 'B2', 'C5', 'D16', 'E37', 'F120', 'L1'),
('PP_1149', 'PG_1149', 'A15', 'B2', 'C5', 'D17', 'E43', 'F126', 'L1'),
('PP_115', 'PG_115', 'A15', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1150', 'PG_1150', 'A14', 'B2', 'C5', 'D16', 'E37', 'F120', 'L1'),
('PP_1151', 'PG_1151', 'A15', 'B2', 'C5', 'D17', 'E42', 'F125', 'L1'),
('PP_1152', 'PG_1152', 'A15', 'B2', 'C5', 'D17', 'E43', 'F126', 'L1'),
('PP_1153', 'PG_1153', 'A15', 'B2', 'C5', 'D16', 'E38', 'F121', 'L1'),
('PP_1154', 'PG_1154', 'A14', 'B2', 'C5', 'D16', 'E38', 'F121', 'L1'),
('PP_1155', 'PG_1155', 'A15', 'B2', 'C5', 'D17', 'E44', 'F128', 'L1'),
('PP_1156', 'PG_1156', 'A9', 'B3', 'C6', 'D10', 'E23', 'F49', 'L1'),
('PP_1157', 'PG_1157', 'A13', 'B3', 'C6', 'D7', 'E16', 'F27', 'L1'),
('PP_1158', 'PG_1158', 'A12', 'B3', 'C6', 'D7', 'E16', 'F27', 'L1'),
('PP_1159', 'PG_1159', 'A14', 'B3', 'C6', 'D7', 'E16', 'F27', 'L1'),
('PP_116', 'PG_116', 'A15', 'B2', 'C2', 'D9', 'E19', 'F41', 'L1'),
('PP_1160', 'PG_1160', 'A13', 'B3', 'C6', 'D7', 'E17', 'F28', 'L1'),
('PP_1161', 'PG_1161', 'A15', 'B3', 'C6', 'D3', 'E6', 'F9', 'L1'),
('PP_1162', 'PG_1162', 'A15', 'B3', 'C6', 'D3', 'E6', 'F9', 'L1'),
('PP_1163', 'PG_1163', 'A15', 'B3', 'C6', 'D9', 'E21', 'F45', 'L1'),
('PP_1164', 'PG_1164', 'A13', 'B3', 'C6', 'D9', 'E21', 'F44', 'L1'),
('PP_1165', 'PG_1165', 'A15', 'B3', 'C6', 'D9', 'E21', 'F45', 'L1'),
('PP_1166', 'PG_1166', 'A15', 'B3', 'C6', 'D9', 'E19', 'F41', 'L1'),
('PP_1167', 'PG_1167', 'A12', 'B3', 'C6', 'D9', 'E19', 'F41', 'L1'),
('PP_1168', 'PG_1168', 'A14', 'B3', 'C6', 'D9', 'E21', 'F44', 'L1'),
('PP_1169', 'PG_1169', 'A14', 'B3', 'C6', 'D9', 'E21', 'F45', 'L1'),
('PP_117', 'PG_117', 'A15', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1170', 'PG_1170', 'A14', 'B3', 'C6', 'D9', 'E22', 'F48', 'L1'),
('PP_1171', 'PG_1171', 'A15', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1172', 'PG_1172', 'A15', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1173', 'PG_1173', 'A12', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1174', 'PG_1174', 'A15', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1175', 'PG_1175', 'A15', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1176', 'PG_1176', 'A14', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1177', 'PG_1177', 'A15', 'B3', 'C6', 'D11', 'E25', 'F51', 'L1'),
('PP_1178', 'PG_1178', 'A15', 'B3', 'C6', 'D12', 'E26', 'F54', 'L1'),
('PP_1179', 'PG_1179', 'A15', 'B3', 'C6', 'D12', 'E26', 'F53', 'L1'),
('PP_118', 'PG_118', 'A14', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1180', 'PG_1180', 'A15', 'B3', 'C6', 'D12', 'E26', 'F58', 'L2'),
('PP_1181', 'PG_1181', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_1182', 'PG_1182', 'A15', 'B3', 'C6', 'D12', 'E26', 'F58', 'L2'),
('PP_1183', 'PG_1183', 'A15', 'B3', 'C6', 'D12', 'E26', 'F58', 'L2'),
('PP_1184', 'PG_1184', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_1185', 'PG_1185', 'A15', 'B3', 'C6', 'D12', 'E26', 'F54', 'L1'),
('PP_1186', 'PG_1186', 'A15', 'B3', 'C6', 'D12', 'E26', 'F53', 'L1'),
('PP_1187', 'PG_1187', 'A15', 'B3', 'C6', 'D12', 'E26', 'F56', 'L1'),
('PP_1188', 'PG_1188', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_1189', 'PG_1189', 'A15', 'B3', 'C6', 'D12', 'E26', 'F59', 'L4'),
('PP_119', 'PG_119', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1190', 'PG_1190', 'A15', 'B3', 'C6', 'D12', 'E26', 'F58', 'L2'),
('PP_1191', 'PG_1191', 'A15', 'B3', 'C6', 'D12', 'E26', 'F59', 'L4'),
('PP_1192', 'PG_1192', 'A15', 'B3', 'C6', 'D12', 'E26', 'F56', 'L1'),
('PP_1193', 'PG_1193', 'A15', 'B3', 'C6', 'D12', 'E26', 'F57', 'L3'),
('PP_1194', 'PG_1194', 'A15', 'B3', 'C6', 'D12', 'E26', 'F53', 'L1'),
('PP_1195', 'PG_1195', 'A15', 'B3', 'C6', 'D12', 'E26', 'F56', 'L1'),
('PP_1196', 'PG_1196', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_1197', 'PG_1197', 'A15', 'B3', 'C6', 'D12', 'E26', 'F53', 'L1'),
('PP_1198', 'PG_1198', 'A15', 'B3', 'C6', 'D12', 'E26', 'F53', 'L1'),
('PP_1199', 'PG_1199', 'A15', 'B3', 'C6', 'D12', 'E26', 'F53', 'L1'),
('PP_12', 'PG_12', 'A8', 'B1', 'C1', 'D9', 'E22', 'F48', 'L1'),
('PP_120', 'PG_120', 'A15', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1200', 'PG_1200', 'A15', 'B3', 'C6', 'D12', 'E26', 'F54', 'L1'),
('PP_1201', 'PG_1201', 'A15', 'B3', 'C6', 'D12', 'E26', 'F59', 'L4'),
('PP_1202', 'PG_1202', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L2'),
('PP_1203', 'PG_1203', 'A15', 'B3', 'C6', 'D12', 'E26', 'F59', 'L4'),
('PP_1204', 'PG_1204', 'A15', 'B3', 'C6', 'D12', 'E26', 'F56', 'L1'),
('PP_1205', 'PG_1205', 'A15', 'B3', 'C6', 'D12', 'E26', 'F57', 'L3'),
('PP_1206', 'PG_1206', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_1207', 'PG_1207', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_1208', 'PG_1208', 'A15', 'B3', 'C6', 'D12', 'E26', 'F52', 'L1'),
('PP_1209', 'PG_1209', 'A15', 'B3', 'C6', 'D12', 'E26', 'F55', 'L1'),
('PP_121', 'PG_121', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1210', 'PG_1210', 'A12', 'B3', 'C6', 'D12', 'E26', 'F52', 'L1'),
('PP_1211', 'PG_1211', 'A15', 'B3', 'C7', 'D14', 'E29', 'F62', 'L1'),
('PP_1212', 'PG_1212', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1213', 'PG_1213', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1214', 'PG_1214', 'A15', 'B3', 'C7', 'D17', 'E41', 'F124', 'L1'),
('PP_1215', 'PG_1215', 'A15', 'B3', 'C7', 'D15', 'E34', 'F72', 'L1'),
('PP_1216', 'PG_1216', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1217', 'PG_1217', 'A12', 'B3', 'C7', 'D13', 'E27', 'F60', 'L1'),
('PP_1218', 'PG_1218', 'A15', 'B3', 'C7', 'D15', 'E34', 'F72', 'L1'),
('PP_1219', 'PG_1219', 'A15', 'B3', 'C7', 'D15', 'E34', 'F72', 'L1'),
('PP_122', 'PG_122', 'A15', 'B2', 'C2', 'D9', 'E21', 'F44', 'L1'),
('PP_1220', 'PG_1220', 'A15', 'B3', 'C7', 'D15', 'E34', 'F72', 'L1'),
('PP_1221', 'PG_1221', 'A15', 'B3', 'C7', 'D15', 'E34', 'F72', 'L1'),
('PP_1222', 'PG_1222', 'A15', 'B3', 'C7', 'D15', 'E34', 'F72', 'L1'),
('PP_1223', 'PG_1223', 'A15', 'B3', 'C7', 'D14', 'E29', 'F62', 'L1'),
('PP_1224', 'PG_1224', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1225', 'PG_1225', 'A15', 'B3', 'C7', 'D7', 'E14', 'F26', 'L1'),
('PP_1226', 'PG_1226', 'A15', 'B3', 'C7', 'D9', 'E19', 'F41', 'L1'),
('PP_1227', 'PG_1227', 'A15', 'B3', 'C7', 'D9', 'E19', 'F41', 'L1'),
('PP_1228', 'PG_1228', 'A15', 'B3', 'C7', 'D16', 'E37', 'F120', 'L1'),
('PP_1229', 'PG_1229', 'A15', 'B3', 'C7', 'D9', 'E19', 'F41', 'L1'),
('PP_123', 'PG_123', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1230', 'PG_1230', 'A15', 'B3', 'C7', 'D4', 'E8', 'F13', 'L1'),
('PP_1231', 'PG_1231', 'A15', 'B3', 'C7', 'D17', 'E43', 'F126', 'L1'),
('PP_1232', 'PG_1232', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1233', 'PG_1233', 'A15', 'B3', 'C7', 'D17', 'E41', 'F124', 'L1'),
('PP_1234', 'PG_1234', 'A13', 'B3', 'C7', 'D17', 'E41', 'F124', 'L1'),
('PP_1235', 'PG_1235', 'A15', 'B3', 'C7', 'D9', 'E19', 'F41', 'L1'),
('PP_1236', 'PG_1236', 'A15', 'B3', 'C7', 'D18', 'E47', 'F131', 'L1'),
('PP_1237', 'PG_1237', 'A15', 'B3', 'C7', 'D17', 'E41', 'F124', 'L1'),
('PP_1238', 'PG_1238', 'A15', 'B3', 'C7', 'D18', 'E47', 'F131', 'L1'),
('PP_1239', 'PG_1239', 'A15', 'B3', 'C7', 'D14', 'E29', 'F62', 'L1'),
('PP_124', 'PG_124', 'A15', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1240', 'PG_1240', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1241', 'PG_1241', 'A13', 'B3', 'C7', 'D7', 'E16', 'F27', 'L1'),
('PP_1242', 'PG_1242', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1243', 'PG_1243', 'A13', 'B3', 'C7', 'D4', 'E8', 'F13', 'L1'),
('PP_1244', 'PG_1244', 'A15', 'B3', 'C7', 'D9', 'E19', 'F41', 'L1'),
('PP_1245', 'PG_1245', 'A15', 'B3', 'C7', 'D16', 'E37', 'F120', 'L1'),
('PP_1246', 'PG_1246', 'A15', 'B3', 'C7', 'D17', 'E41', 'F124', 'L1'),
('PP_1247', 'PG_1247', 'A15', 'B3', 'C7', 'D14', 'E29', 'F62', 'L1'),
('PP_1248', 'PG_1248', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_1249', 'PG_1249', 'A15', 'B3', 'C7', 'D15', 'E35', 'F98', 'L1'),
('PP_125', 'PG_125', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1250', 'PG_1250', 'A15', 'B3', 'C8', 'D14', 'E29', 'F62', 'L1'),
('PP_1251', 'PG_1251', 'A13', 'B3', 'C8', 'D7', 'E16', 'F27', 'L1'),
('PP_1252', 'PG_1252', 'A15', 'B3', 'C8', 'D18', 'E47', 'F131', 'L1'),
('PP_1253', 'PG_1253', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1254', 'PG_1254', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1255', 'PG_1255', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1256', 'PG_1256', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1257', 'PG_1257', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1258', 'PG_1258', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1259', 'PG_1259', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_126', 'PG_126', 'A13', 'B2', 'C2', 'D9', 'E21', 'F45', 'L1'),
('PP_1260', 'PG_1260', 'A15', 'B3', 'C8', 'D14', 'E29', 'F62', 'L1'),
('PP_1261', 'PG_1261', 'A15', 'B3', 'C8', 'D9', 'E19', 'F41', 'L1'),
('PP_1262', 'PG_1262', 'A13', 'B3', 'C8', 'D4', 'E8', 'F13', 'L1'),
('PP_1263', 'PG_1263', 'A15', 'B3', 'C8', 'D14', 'E29', 'F62', 'L1'),
('PP_1264', 'PG_1264', 'A15', 'B3', 'C8', 'D16', 'E37', 'F120', 'L1'),
('PP_1265', 'PG_1265', 'A15', 'B3', 'C8', 'D9', 'E19', 'F41', 'L1'),
('PP_1266', 'PG_1266', 'A15', 'B3', 'C8', 'D17', 'E41', 'F124', 'L1'),
('PP_1267', 'PG_1267', 'A15', 'B3', 'C8', 'D16', 'E37', 'F120', 'L1'),
('PP_1268', 'PG_1268', 'A15', 'B3', 'C8', 'D7', 'E14', 'F26', 'L1'),
('PP_1269', 'PG_1269', 'A15', 'B3', 'C8', 'D7', 'E14', 'F26', 'L1'),
('PP_127', 'PG_127', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1270', 'PG_1270', 'A15', 'B3', 'C8', 'D17', 'E43', 'F126', 'L1'),
('PP_1271', 'PG_1271', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1272', 'PG_1272', 'A15', 'B3', 'C8', 'D17', 'E43', 'F126', 'L1'),
('PP_1273', 'PG_1273', 'A15', 'B3', 'C8', 'D15', 'E34', 'F72', 'L1'),
('PP_1274', 'PG_1274', 'A15', 'B3', 'C8', 'D7', 'E14', 'F26', 'L1'),
('PP_1275', 'PG_1275', 'A13', 'B3', 'C8', 'D17', 'E41', 'F124', 'L1'),
('PP_1276', 'PG_1276', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1277', 'PG_1277', 'A15', 'B3', 'C8', 'D14', 'E29', 'F62', 'L1'),
('PP_1278', 'PG_1278', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1279', 'PG_1279', 'A15', 'B3', 'C8', 'D7', 'E14', 'F26', 'L1'),
('PP_128', 'PG_128', 'A15', 'B2', 'C2', 'D9', 'E21', 'F47', 'L1'),
('PP_1280', 'PG_1280', 'A15', 'B3', 'C8', 'D18', 'E47', 'F131', 'L1'),
('PP_1281', 'PG_1281', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1282', 'PG_1282', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1283', 'PG_1283', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1284', 'PG_1284', 'A15', 'B3', 'C8', 'D15', 'E35', 'F98', 'L1'),
('PP_1285', 'PG_1285', 'A15', 'B3', 'C8', 'D14', 'E29', 'F62', 'L1'),
('PP_1286', 'PG_1286', 'A15', 'B3', 'C8', 'D9', 'E19', 'F41', 'L1'),
('PP_1287', 'PG_1287', 'A15', 'B3', 'C8', 'D14', 'E29', 'F62', 'L1'),
('PP_1288', 'PG_1288', 'A15', 'B3', 'C9', 'D7', 'E14', 'F26', 'L2'),
('PP_1289', 'PG_1289', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_129', 'PG_129', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1290', 'PG_1290', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1291', 'PG_1291', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1292', 'PG_1292', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1293', 'PG_1293', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1294', 'PG_1294', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1295', 'PG_1295', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1296', 'PG_1296', 'A15', 'B3', 'C9', 'D13', 'E27', 'F60', 'L2'),
('PP_1297', 'PG_1297', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1298', 'PG_1298', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1299', 'PG_1299', 'A15', 'B3', 'C9', 'D17', 'E43', 'F126', 'L2'),
('PP_13', 'PG_13', 'A13', 'B1', 'C1', 'D4', 'E8', 'F11', 'L1'),
('PP_130', 'PG_130', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1300', 'PG_1300', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1301', 'PG_1301', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1302', 'PG_1302', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1303', 'PG_1303', 'A13', 'B3', 'C9', 'D17', 'E41', 'F124', 'L2'),
('PP_1304', 'PG_1304', 'A15', 'B3', 'C9', 'D7', 'E14', 'F26', 'L2'),
('PP_1305', 'PG_1305', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1306', 'PG_1306', 'A15', 'B3', 'C9', 'D9', 'E19', 'F41', 'L2'),
('PP_1307', 'PG_1307', 'A15', 'B3', 'C9', 'D9', 'E19', 'F41', 'L2'),
('PP_1308', 'PG_1308', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1309', 'PG_1309', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_131', 'PG_131', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_1310', 'PG_1310', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1311', 'PG_1311', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1312', 'PG_1312', 'A15', 'B3', 'C9', 'D17', 'E43', 'F126', 'L2'),
('PP_1313', 'PG_1313', 'A15', 'B3', 'C9', 'D9', 'E19', 'F41', 'L2'),
('PP_1314', 'PG_1314', 'A15', 'B3', 'C9', 'D18', 'E47', 'F131', 'L2'),
('PP_1315', 'PG_1315', 'A15', 'B3', 'C9', 'D16', 'E37', 'F120', 'L2'),
('PP_1316', 'PG_1316', 'A15', 'B3', 'C9', 'D16', 'E37', 'F120', 'L2'),
('PP_1317', 'PG_1317', 'A13', 'B3', 'C9', 'D4', 'E8', 'F13', 'L2'),
('PP_1318', 'PG_1318', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1319', 'PG_1319', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_132', 'PG_132', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_1320', 'PG_1320', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1321', 'PG_1321', 'A15', 'B3', 'C9', 'D7', 'E14', 'F26', 'L2'),
('PP_1322', 'PG_1322', 'A13', 'B3', 'C9', 'D7', 'E16', 'F27', 'L2'),
('PP_1323', 'PG_1323', 'A15', 'B3', 'C9', 'D15', 'E34', 'F72', 'L2'),
('PP_1324', 'PG_1324', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1325', 'PG_1325', 'A15', 'B3', 'C9', 'D9', 'E19', 'F41', 'L2'),
('PP_1326', 'PG_1326', 'A15', 'B3', 'C9', 'D15', 'E35', 'F98', 'L2'),
('PP_1327', 'PG_1327', 'A15', 'B3', 'C10', 'D14', 'E29', 'F62', 'L1'),
('PP_1328', 'PG_1328', 'A15', 'B3', 'C10', 'D17', 'E43', 'F126', 'L1'),
('PP_1329', 'PG_1329', 'A13', 'B3', 'C10', 'D16', 'E37', 'F120', 'L1'),
('PP_133', 'PG_133', 'A14', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_1330', 'PG_1330', 'A13', 'B3', 'C10', 'D4', 'E8', 'F13', 'L1'),
('PP_1331', 'PG_1331', 'A15', 'B3', 'C10', 'D15', 'E35', 'F98', 'L1'),
('PP_1332', 'PG_1332', 'A15', 'B3', 'C10', 'D9', 'E19', 'F41', 'L1'),
('PP_1333', 'PG_1333', 'A15', 'B3', 'C10', 'D14', 'E29', 'F62', 'L1'),
('PP_1334', 'PG_1334', 'A15', 'B3', 'C10', 'D9', 'E19', 'F41', 'L1'),
('PP_1335', 'PG_1335', 'A15', 'B3', 'C10', 'D13', 'E27', 'F60', 'L1'),
('PP_1336', 'PG_1336', 'A15', 'B3', 'C10', 'D15', 'E34', 'F72', 'L1'),
('PP_1337', 'PG_1337', 'A15', 'B3', 'C10', 'D18', 'E47', 'F131', 'L1'),
('PP_1338', 'PG_1338', 'A15', 'B3', 'C10', 'D15', 'E34', 'F72', 'L1'),
('PP_1339', 'PG_1339', 'A15', 'B3', 'C10', 'D16', 'E37', 'F120', 'L1'),
('PP_134', 'PG_134', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_1340', 'PG_1340', 'A15', 'B3', 'C10', 'D15', 'E35', 'F98', 'L1'),
('PP_1341', 'PG_1341', 'A15', 'B3', 'C10', 'D16', 'E37', 'F120', 'L1'),
('PP_1342', 'PG_1342', 'A15', 'B3', 'C10', 'D15', 'E35', 'F98', 'L1'),
('PP_1343', 'PG_1343', 'A15', 'B3', 'C10', 'D15', 'E35', 'F98', 'L1'),
('PP_1344', 'PG_1344', 'A15', 'B3', 'C10', 'D15', 'E34', 'F72', 'L1'),
('PP_1345', 'PG_1345', 'A15', 'B3', 'C10', 'D15', 'E34', 'F72', 'L1'),
('PP_1346', 'PG_1346', 'A15', 'B3', 'C10', 'D14', 'E29', 'F62', 'L1'),
('PP_1347', 'PG_1347', 'A15', 'B3', 'C10', 'D15', 'E35', 'F98', 'L1'),
('PP_1348', 'PG_1348', 'A15', 'B3', 'C10', 'D15', 'E34', 'F72', 'L1'),
('PP_1349', 'PG_1349', 'A15', 'B3', 'C10', 'D7', 'E14', 'F26', 'L1'),
('PP_135', 'PG_135', 'A15', 'B2', 'C2', 'D14', 'E30', 'F65', 'L1'),
('PP_1350', 'PG_1350', 'A15', 'B3', 'C10', 'D17', 'E43', 'F126', 'L1'),
('PP_1351', 'PG_1351', 'A15', 'B3', 'C10', 'D9', 'E19', 'F41', 'L1'),
('PP_1352', 'PG_1352', 'A15', 'B3', 'C10', 'D14', 'E29', 'F62', 'L1'),
('PP_1353', 'PG_1353', 'A15', 'B3', 'C10', 'D16', 'E37', 'F120', 'L1'),
('PP_1354', 'PG_1354', 'A15', 'B3', 'C10', 'D15', 'E35', 'F98', 'L1'),
('PP_1355', 'PG_1355', 'A15', 'B3', 'C10', 'D16', 'E37', 'F120', 'L1'),
('PP_1356', 'PG_1356', 'A13', 'B3', 'C10', 'D7', 'E14', 'F26', 'L1'),
('PP_1357', 'PG_1357', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1358', 'PG_1358', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1359', 'PG_1359', 'A12', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_136', 'PG_136', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_1360', 'PG_1360', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1361', 'PG_1361', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1362', 'PG_1362', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1363', 'PG_1363', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1364', 'PG_1364', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1365', 'PG_1365', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1366', 'PG_1366', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1367', 'PG_1367', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1368', 'PG_1368', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1369', 'PG_1369', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_137', 'PG_137', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_1370', 'PG_1370', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1371', 'PG_1371', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1372', 'PG_1372', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1373', 'PG_1373', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1374', 'PG_1374', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1375', 'PG_1375', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1376', 'PG_1376', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1377', 'PG_1377', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1378', 'PG_1378', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1379', 'PG_1379', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_138', 'PG_138', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_1380', 'PG_1380', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1381', 'PG_1381', 'A15', 'B3', 'C11', 'D15', 'E34', 'F75', 'L1'),
('PP_1382', 'PG_1382', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1383', 'PG_1383', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1384', 'PG_1384', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1385', 'PG_1385', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1386', 'PG_1386', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1387', 'PG_1387', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1388', 'PG_1388', 'A15', 'B3', 'C14', 'D15', 'E34', 'F75', 'L2'),
('PP_1389', 'PG_1389', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_139', 'PG_139', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_1390', 'PG_1390', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1391', 'PG_1391', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1392', 'PG_1392', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1393', 'PG_1393', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1394', 'PG_1394', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1395', 'PG_1395', 'A12', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1396', 'PG_1396', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1397', 'PG_1397', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1398', 'PG_1398', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1399', 'PG_1399', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_14', 'PG_14', 'A6', 'B1', 'C1', 'D4', 'E7', 'F10', 'L1'),
('PP_140', 'PG_140', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_1400', 'PG_1400', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1401', 'PG_1401', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1402', 'PG_1402', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1403', 'PG_1403', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1404', 'PG_1404', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1405', 'PG_1405', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_1406', 'PG_1406', 'A15', 'B3', 'C15', 'D15', 'E34', 'F75', 'L4'),
('PP_141', 'PG_141', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_142', 'PG_142', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_143', 'PG_143', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_144', 'PG_144', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_145', 'PG_145', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_146', 'PG_146', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_147', 'PG_147', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_148', 'PG_148', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_149', 'PG_149', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_15', 'PG_15', 'A7', 'B1', 'C1', 'D4', 'E9', 'F14', 'L1'),
('PP_150', 'PG_150', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_151', 'PG_151', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_152', 'PG_152', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_153', 'PG_153', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_154', 'PG_154', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_155', 'PG_155', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_156', 'PG_156', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_157', 'PG_157', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_158', 'PG_158', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_159', 'PG_159', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_16', 'PG_16', 'A8', 'B1', 'C1', 'D5', 'E11', 'F18', 'L1'),
('PP_160', 'PG_160', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_161', 'PG_161', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_162', 'PG_162', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_163', 'PG_163', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_164', 'PG_164', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_165', 'PG_165', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_166', 'PG_166', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_167', 'PG_167', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_168', 'PG_168', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_169', 'PG_169', 'A15', 'B2', 'C2', 'D14', 'E30', 'F66', 'L1'),
('PP_17', 'PG_17', 'A13', 'B1', 'C1', 'D5', 'E12', 'F22', 'L1'),
('PP_170', 'PG_170', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_171', 'PG_171', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_172', 'PG_172', 'A15', 'B2', 'C2', 'D14', 'E30', 'F66', 'L1'),
('PP_173', 'PG_173', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_174', 'PG_174', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_175', 'PG_175', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_176', 'PG_176', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_177', 'PG_177', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_178', 'PG_178', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_179', 'PG_179', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_18', 'PG_18', 'A6', 'B1', 'C1', 'D5', 'E10', 'F17', 'L1'),
('PP_180', 'PG_180', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_181', 'PG_181', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_182', 'PG_182', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_183', 'PG_183', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_184', 'PG_184', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_185', 'PG_185', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_186', 'PG_186', 'A12', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_187', 'PG_187', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_188', 'PG_188', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_189', 'PG_189', 'A14', 'B2', 'C2', 'D14', 'E30', 'F66', 'L1'),
('PP_19', 'PG_19', 'A15', 'B1', 'C1', 'D5', 'E11', 'F18', 'L1'),
('PP_190', 'PG_190', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_191', 'PG_191', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_192', 'PG_192', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_193', 'PG_193', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_194', 'PG_194', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_195', 'PG_195', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_196', 'PG_196', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_197', 'PG_197', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_198', 'PG_198', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_199', 'PG_199', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_2', 'PG_2', 'A3', 'B1', 'C1', 'D1', 'E2', 'F4', 'L1'),
('PP_20', 'PG_20', 'A15', 'B1', 'C1', 'D5', 'E11', 'F18', 'L1'),
('PP_200', 'PG_200', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_201', 'PG_201', 'A13', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_202', 'PG_202', 'A13', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_203', 'PG_203', 'A15', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_204', 'PG_204', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_205', 'PG_205', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_206', 'PG_206', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_207', 'PG_207', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_208', 'PG_208', 'A15', 'B2', 'C2', 'D15', 'E34', 'F87', 'L1'),
('PP_209', 'PG_209', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_21', 'PG_21', 'A7', 'B1', 'C1', 'D7', 'E18', 'F29', 'L1'),
('PP_210', 'PG_210', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_211', 'PG_211', 'A14', 'B2', 'C2', 'D14', 'E32', 'F70', 'L1'),
('PP_212', 'PG_212', 'A15', 'B2', 'C2', 'D14', 'E30', 'F65', 'L1'),
('PP_213', 'PG_213', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_214', 'PG_214', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_215', 'PG_215', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_216', 'PG_216', 'A15', 'B2', 'C2', 'D14', 'E31', 'F67', 'L1'),
('PP_217', 'PG_217', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_218', 'PG_218', 'A15', 'B2', 'C2', 'D14', 'E30', 'F65', 'L1'),
('PP_219', 'PG_219', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_22', 'PG_22', 'A7', 'B1', 'C1', 'D7', 'E17', 'F28', 'L1'),
('PP_220', 'PG_220', 'A15', 'B2', 'C2', 'D14', 'E28', 'F61', 'L1'),
('PP_221', 'PG_221', 'A15', 'B2', 'C2', 'D14', 'E30', 'F64', 'L1'),
('PP_222', 'PG_222', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_223', 'PG_223', 'A15', 'B2', 'C2', 'D14', 'E30', 'F65', 'L1'),
('PP_224', 'PG_224', 'A15', 'B2', 'C2', 'D14', 'E29', 'F62', 'L1'),
('PP_225', 'PG_225', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_226', 'PG_226', 'A15', 'B2', 'C2', 'D15', 'E34', 'F74', 'L1'),
('PP_227', 'PG_227', 'A15', 'B2', 'C2', 'D15', 'E34', 'F83', 'L1'),
('PP_228', 'PG_228', 'A15', 'B2', 'C2', 'D15', 'E34', 'F79', 'L1'),
('PP_229', 'PG_229', 'A15', 'B2', 'C2', 'D15', 'E34', 'F81', 'L1'),
('PP_23', 'PG_23', 'A6', 'B1', 'C1', 'D7', 'E14', 'F26', 'L1'),
('PP_230', 'PG_230', 'A15', 'B2', 'C2', 'D15', 'E34', 'F89', 'L1'),
('PP_231', 'PG_231', 'A15', 'B2', 'C2', 'D15', 'E34', 'F72', 'L1'),
('PP_232', 'PG_232', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_233', 'PG_233', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_234', 'PG_234', 'A15', 'B2', 'C2', 'D15', 'E34', 'F90', 'L1'),
('PP_235', 'PG_235', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_236', 'PG_236', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_237', 'PG_237', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_238', 'PG_238', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_239', 'PG_239', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_24', 'PG_24', 'A8', 'B1', 'C1', 'D7', 'E17', 'F28', 'L1'),
('PP_240', 'PG_240', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_241', 'PG_241', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_242', 'PG_242', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_243', 'PG_243', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_244', 'PG_244', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_245', 'PG_245', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_246', 'PG_246', 'A13', 'B2', 'C2', 'D15', 'E36', 'F119', 'L1'),
('PP_247', 'PG_247', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_248', 'PG_248', 'A15', 'B2', 'C2', 'D15', 'E34', 'F82', 'L1'),
('PP_249', 'PG_249', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_25', 'PG_25', 'A8', 'B1', 'C1', 'D7', 'E17', 'F28', 'L1'),
('PP_250', 'PG_250', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_251', 'PG_251', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_252', 'PG_252', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_253', 'PG_253', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_254', 'PG_254', 'A14', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_255', 'PG_255', 'A15', 'B2', 'C2', 'D15', 'E34', 'F72', 'L1'),
('PP_256', 'PG_256', 'A14', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_257', 'PG_257', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_258', 'PG_258', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_259', 'PG_259', 'A15', 'B2', 'C2', 'D15', 'E34', 'F79', 'L1'),
('PP_26', 'PG_26', 'A14', 'B1', 'C1', 'D7', 'E16', 'F27', 'L1'),
('PP_260', 'PG_260', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_261', 'PG_261', 'A15', 'B2', 'C2', 'D15', 'E34', 'F76', 'L1'),
('PP_262', 'PG_262', 'A15', 'B2', 'C2', 'D15', 'E34', 'F74', 'L1'),
('PP_263', 'PG_263', 'A15', 'B2', 'C2', 'D15', 'E34', 'F82', 'L1'),
('PP_264', 'PG_264', 'A15', 'B2', 'C2', 'D15', 'E34', 'F90', 'L1'),
('PP_265', 'PG_265', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_266', 'PG_266', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_267', 'PG_267', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_268', 'PG_268', 'A15', 'B2', 'C2', 'D15', 'E34', 'F93', 'L1'),
('PP_269', 'PG_269', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_27', 'PG_27', 'A14', 'B1', 'C1', 'D7', 'E16', 'F27', 'L1'),
('PP_270', 'PG_270', 'A15', 'B2', 'C2', 'D15', 'E34', 'F82', 'L1'),
('PP_271', 'PG_271', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_272', 'PG_272', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_273', 'PG_273', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_274', 'PG_274', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_275', 'PG_275', 'A15', 'B2', 'C2', 'D15', 'E34', 'F97', 'L1'),
('PP_276', 'PG_276', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_277', 'PG_277', 'A13', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_278', 'PG_278', 'A15', 'B2', 'C2', 'D15', 'E33', 'F71', 'L1'),
('PP_279', 'PG_279', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_28', 'PG_28', 'A7', 'B1', 'C1', 'D7', 'E16', 'F27', 'L1'),
('PP_280', 'PG_280', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_281', 'PG_281', 'A15', 'B2', 'C2', 'D15', 'E34', 'F89', 'L1'),
('PP_282', 'PG_282', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_283', 'PG_283', 'A14', 'B2', 'C2', 'D15', 'E34', 'F73', 'L1'),
('PP_284', 'PG_284', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_285', 'PG_285', 'A15', 'B2', 'C2', 'D15', 'E34', 'F92', 'L1'),
('PP_286', 'PG_286', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_287', 'PG_287', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_288', 'PG_288', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_289', 'PG_289', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_29', 'PG_29', 'A8', 'B1', 'C1', 'D7', 'E17', 'F28', 'L1'),
('PP_290', 'PG_290', 'A15', 'B2', 'C2', 'D15', 'E34', 'F78', 'L1'),
('PP_291', 'PG_291', 'A15', 'B2', 'C2', 'D15', 'E34', 'F81', 'L1'),
('PP_292', 'PG_292', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_293', 'PG_293', 'A15', 'B2', 'C2', 'D15', 'E34', 'F90', 'L1'),
('PP_294', 'PG_294', 'A15', 'B2', 'C2', 'D15', 'E34', 'F96', 'L1'),
('PP_295', 'PG_295', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_296', 'PG_296', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_297', 'PG_297', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_298', 'PG_298', 'A15', 'B2', 'C2', 'D15', 'E34', 'F72', 'L1'),
('PP_299', 'PG_299', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_3', 'PG_3', 'A2', 'B1', 'C1', 'D1', 'E2', 'F4', 'L1'),
('PP_30', 'PG_30', 'A7', 'B1', 'C1', 'D9', 'E20', 'F42', 'L1'),
('PP_300', 'PG_300', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_301', 'PG_301', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_302', 'PG_302', 'A15', 'B2', 'C2', 'D15', 'E34', 'F78', 'L1'),
('PP_303', 'PG_303', 'A13', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_304', 'PG_304', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_305', 'PG_305', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_306', 'PG_306', 'A13', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_307', 'PG_307', 'A15', 'B2', 'C2', 'D15', 'E34', 'F92', 'L1'),
('PP_308', 'PG_308', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_309', 'PG_309', 'A13', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_31', 'PG_31', 'A14', 'B1', 'C1', 'D9', 'E20', 'F43', 'L1'),
('PP_310', 'PG_310', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_311', 'PG_311', 'A15', 'B2', 'C2', 'D15', 'E34', 'F73', 'L1'),
('PP_312', 'PG_312', 'A15', 'B2', 'C2', 'D15', 'E34', 'F89', 'L1'),
('PP_313', 'PG_313', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_314', 'PG_314', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_315', 'PG_315', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_316', 'PG_316', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_317', 'PG_317', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_318', 'PG_318', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_319', 'PG_319', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_32', 'PG_32', 'A7', 'B1', 'C1', 'D9', 'E21', 'F45', 'L1'),
('PP_320', 'PG_320', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_321', 'PG_321', 'A15', 'B2', 'C2', 'D15', 'E33', 'F71', 'L1'),
('PP_322', 'PG_322', 'A15', 'B2', 'C2', 'D15', 'E34', 'F83', 'L1'),
('PP_323', 'PG_323', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_324', 'PG_324', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_325', 'PG_325', 'A15', 'B2', 'C2', 'D15', 'E34', 'F82', 'L1'),
('PP_326', 'PG_326', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_327', 'PG_327', 'A15', 'B2', 'C2', 'D15', 'E34', 'F83', 'L1'),
('PP_328', 'PG_328', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_329', 'PG_329', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_33', 'PG_33', 'A15', 'B1', 'C1', 'D9', 'E19', 'F41', 'L1'),
('PP_330', 'PG_330', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_331', 'PG_331', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_332', 'PG_332', 'A15', 'B2', 'C2', 'D15', 'E34', 'F88', 'L1'),
('PP_333', 'PG_333', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_334', 'PG_334', 'A15', 'B2', 'C2', 'D15', 'E34', 'F80', 'L1'),
('PP_335', 'PG_335', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_336', 'PG_336', 'A15', 'B2', 'C2', 'D15', 'E34', 'F78', 'L1'),
('PP_337', 'PG_337', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_338', 'PG_338', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_339', 'PG_339', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_34', 'PG_34', 'A6', 'B1', 'C1', 'D9', 'E19', 'F41', 'L1'),
('PP_340', 'PG_340', 'A15', 'B2', 'C2', 'D15', 'E34', 'F78', 'L1'),
('PP_341', 'PG_341', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_342', 'PG_342', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_343', 'PG_343', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_344', 'PG_344', 'A15', 'B2', 'C2', 'D15', 'E34', 'F80', 'L1'),
('PP_345', 'PG_345', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_346', 'PG_346', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_347', 'PG_347', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_348', 'PG_348', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_349', 'PG_349', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_35', 'PG_35', 'A14', 'B1', 'C1', 'D9', 'E20', 'F42', 'L1'),
('PP_350', 'PG_350', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_351', 'PG_351', 'A15', 'B2', 'C2', 'D15', 'E34', 'F76', 'L1'),
('PP_352', 'PG_352', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_353', 'PG_353', 'A13', 'B2', 'C2', 'D15', 'E34', 'F85', 'L1'),
('PP_354', 'PG_354', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_355', 'PG_355', 'A15', 'B2', 'C2', 'D15', 'E34', 'F80', 'L1'),
('PP_356', 'PG_356', 'A15', 'B2', 'C2', 'D15', 'E34', 'F88', 'L1'),
('PP_357', 'PG_357', 'A15', 'B2', 'C2', 'D15', 'E34', 'F81', 'L1'),
('PP_358', 'PG_358', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_359', 'PG_359', 'A15', 'B2', 'C2', 'D15', 'E36', 'F119', 'L1'),
('PP_36', 'PG_36', 'A7', 'B1', 'C1', 'D9', 'E20', 'F43', 'L1'),
('PP_360', 'PG_360', 'A15', 'B2', 'C2', 'D15', 'E34', 'F93', 'L1'),
('PP_361', 'PG_361', 'A15', 'B2', 'C2', 'D15', 'E34', 'F79', 'L1'),
('PP_362', 'PG_362', 'A15', 'B2', 'C2', 'D15', 'E34', 'F87', 'L1'),
('PP_363', 'PG_363', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_364', 'PG_364', 'A15', 'B2', 'C2', 'D15', 'E34', 'F92', 'L1'),
('PP_365', 'PG_365', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_366', 'PG_366', 'A15', 'B2', 'C2', 'D15', 'E35', 'F101', 'L1'),
('PP_367', 'PG_367', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_368', 'PG_368', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_369', 'PG_369', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_37', 'PG_37', 'A15', 'B1', 'C1', 'D9', 'E20', 'F42', 'L1'),
('PP_370', 'PG_370', 'A15', 'B2', 'C2', 'D15', 'E34', 'F78', 'L1'),
('PP_371', 'PG_371', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_372', 'PG_372', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_373', 'PG_373', 'A15', 'B2', 'C2', 'D15', 'E34', 'F89', 'L1'),
('PP_374', 'PG_374', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_375', 'PG_375', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_376', 'PG_376', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_377', 'PG_377', 'A15', 'B2', 'C2', 'D15', 'E34', 'F79', 'L1'),
('PP_378', 'PG_378', 'A13', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_379', 'PG_379', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_38', 'PG_38', 'A15', 'B1', 'C1', 'D9', 'E21', 'F45', 'L1'),
('PP_380', 'PG_380', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_381', 'PG_381', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_382', 'PG_382', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_383', 'PG_383', 'A15', 'B2', 'C2', 'D15', 'E34', 'F76', 'L1'),
('PP_384', 'PG_384', 'A15', 'B2', 'C2', 'D15', 'E34', 'F84', 'L1'),
('PP_385', 'PG_385', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_386', 'PG_386', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_387', 'PG_387', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_388', 'PG_388', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_389', 'PG_389', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_39', 'PG_39', 'A8', 'B1', 'C1', 'D9', 'E20', 'F42', 'L1'),
('PP_390', 'PG_390', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_391', 'PG_391', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_392', 'PG_392', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_393', 'PG_393', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_394', 'PG_394', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_395', 'PG_395', 'A15', 'B2', 'C2', 'D15', 'E34', 'F85', 'L1'),
('PP_396', 'PG_396', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_397', 'PG_397', 'A15', 'B2', 'C2', 'D15', 'E34', 'F73', 'L1'),
('PP_398', 'PG_398', 'A13', 'B2', 'C2', 'D15', 'E34', 'F72', 'L1'),
('PP_399', 'PG_399', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_4', 'PG_4', 'A4', 'B1', 'C1', 'D1', 'E1', 'F1', 'L1');
INSERT INTO `pegawai_penempatan` (`id_pengawai_penempatan`, `id_pegawai`, `id_unit_level`, `id_unit_bisnis`, `id_unit_usaha`, `id_unit_organisasi`, `id_unit_kerja`, `id_unit_kerja_sub`, `id_unit_lokasi`) VALUES
('PP_40', 'PG_40', 'A14', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_400', 'PG_400', 'A15', 'B2', 'C2', 'D15', 'E34', 'F85', 'L1'),
('PP_401', 'PG_401', 'A15', 'B2', 'C2', 'D15', 'E34', 'F72', 'L1'),
('PP_402', 'PG_402', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_403', 'PG_403', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_404', 'PG_404', 'A15', 'B2', 'C2', 'D15', 'E35', 'F106', 'L1'),
('PP_405', 'PG_405', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_406', 'PG_406', 'A15', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_407', 'PG_407', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_408', 'PG_408', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_409', 'PG_409', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_41', 'PG_41', 'A15', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_410', 'PG_410', 'A12', 'B2', 'C2', 'D15', 'E33', 'F71', 'L1'),
('PP_411', 'PG_411', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_412', 'PG_412', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_413', 'PG_413', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_414', 'PG_414', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_415', 'PG_415', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_416', 'PG_416', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_417', 'PG_417', 'A14', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_418', 'PG_418', 'A15', 'B2', 'C2', 'D15', 'E33', 'F71', 'L1'),
('PP_419', 'PG_419', 'A15', 'B2', 'C2', 'D15', 'E34', 'F90', 'L1'),
('PP_42', 'PG_42', 'A8', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_420', 'PG_420', 'A15', 'B2', 'C2', 'D15', 'E34', 'F86', 'L1'),
('PP_421', 'PG_421', 'A13', 'B2', 'C2', 'D15', 'E35', 'F107', 'L1'),
('PP_422', 'PG_422', 'A15', 'B2', 'C2', 'D15', 'E34', 'F82', 'L1'),
('PP_423', 'PG_423', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_424', 'PG_424', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_425', 'PG_425', 'A15', 'B2', 'C2', 'D15', 'E34', 'F72', 'L1'),
('PP_426', 'PG_426', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_427', 'PG_427', 'A15', 'B2', 'C2', 'D15', 'E34', 'F95', 'L1'),
('PP_428', 'PG_428', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_429', 'PG_429', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_43', 'PG_43', 'A15', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_430', 'PG_430', 'A15', 'B2', 'C2', 'D15', 'E35', 'F103', 'L1'),
('PP_431', 'PG_431', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_432', 'PG_432', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_433', 'PG_433', 'A15', 'B2', 'C2', 'D15', 'E34', 'F85', 'L1'),
('PP_434', 'PG_434', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_435', 'PG_435', 'A15', 'B2', 'C2', 'D15', 'E35', 'F102', 'L1'),
('PP_436', 'PG_436', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_437', 'PG_437', 'A15', 'B2', 'C2', 'D15', 'E35', 'F100', 'L1'),
('PP_438', 'PG_438', 'A15', 'B2', 'C2', 'D15', 'E34', 'F87', 'L1'),
('PP_439', 'PG_439', 'A15', 'B2', 'C2', 'D15', 'E35', 'F105', 'L1'),
('PP_44', 'PG_44', 'A13', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_440', 'PG_440', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_441', 'PG_441', 'A15', 'B2', 'C2', 'D15', 'E34', 'F93', 'L1'),
('PP_442', 'PG_442', 'A15', 'B2', 'C2', 'D15', 'E35', 'F104', 'L1'),
('PP_443', 'PG_443', 'A15', 'B2', 'C2', 'D15', 'E35', 'F108', 'L1'),
('PP_444', 'PG_444', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_445', 'PG_445', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_446', 'PG_446', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_447', 'PG_447', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_448', 'PG_448', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_449', 'PG_449', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_45', 'PG_45', 'A8', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_450', 'PG_450', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_451', 'PG_451', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_452', 'PG_452', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_453', 'PG_453', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_454', 'PG_454', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_455', 'PG_455', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_456', 'PG_456', 'A15', 'B2', 'C2', 'D16', 'E38', 'F121', 'L1'),
('PP_457', 'PG_457', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_458', 'PG_458', 'A15', 'B2', 'C2', 'D16', 'E38', 'F121', 'L1'),
('PP_459', 'PG_459', 'A15', 'B2', 'C2', 'D16', 'E38', 'F121', 'L1'),
('PP_46', 'PG_46', 'A13', 'B1', 'C1', 'D8', 'E15', 'F37', 'L1'),
('PP_460', 'PG_460', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_461', 'PG_461', 'A13', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_462', 'PG_462', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_463', 'PG_463', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_464', 'PG_464', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_465', 'PG_465', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_466', 'PG_466', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_467', 'PG_467', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_468', 'PG_468', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_469', 'PG_469', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_47', 'PG_47', 'A10', 'B1', 'C2', 'D10', 'E24', 'F50', 'L1'),
('PP_470', 'PG_470', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_471', 'PG_471', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_472', 'PG_472', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_473', 'PG_473', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_474', 'PG_474', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_475', 'PG_475', 'A13', 'B2', 'C2', 'D16', 'E38', 'F121', 'L1'),
('PP_476', 'PG_476', 'A13', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_477', 'PG_477', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_478', 'PG_478', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_479', 'PG_479', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_48', 'PG_48', 'A9', 'B2', 'C2', 'D10', 'E23', 'F49', 'L1'),
('PP_480', 'PG_480', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_481', 'PG_481', 'A15', 'B2', 'C2', 'D16', 'E39', 'F122', 'L1'),
('PP_482', 'PG_482', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_483', 'PG_483', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_484', 'PG_484', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_485', 'PG_485', 'A12', 'B2', 'C2', 'D16', 'E37', 'F120', 'L1'),
('PP_486', 'PG_486', 'A15', 'B2', 'C2', 'D16', 'E38', 'F121', 'L1'),
('PP_487', 'PG_487', 'A15', 'B2', 'C2', 'D16', 'E40', 'F123', 'L1'),
('PP_488', 'PG_488', 'A15', 'B2', 'C2', 'D16', 'E38', 'F121', 'L1'),
('PP_489', 'PG_489', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_49', 'PG_49', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_490', 'PG_490', 'A13', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_491', 'PG_491', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_492', 'PG_492', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_493', 'PG_493', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_494', 'PG_494', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_495', 'PG_495', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_496', 'PG_496', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_497', 'PG_497', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_498', 'PG_498', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_499', 'PG_499', 'A15', 'B2', 'C2', 'D17', 'E43', 'F127', 'L1'),
('PP_5', 'PG_5', 'A5', 'B1', 'C1', 'D1', 'E1', 'F2', 'L1'),
('PP_50', 'PG_50', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_500', 'PG_500', 'A13', 'B2', 'C2', 'D17', 'E41', 'F124', 'L1'),
('PP_501', 'PG_501', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_502', 'PG_502', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_503', 'PG_503', 'A15', 'B2', 'C2', 'D17', 'E43', 'F127', 'L1'),
('PP_504', 'PG_504', 'A15', 'B2', 'C2', 'D17', 'E41', 'F124', 'L1'),
('PP_505', 'PG_505', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_506', 'PG_506', 'A15', 'B2', 'C2', 'D17', 'E43', 'F127', 'L1'),
('PP_507', 'PG_507', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_508', 'PG_508', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_509', 'PG_509', 'A14', 'B2', 'C2', 'D17', 'E42', 'F125', 'L1'),
('PP_51', 'PG_51', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_510', 'PG_510', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_511', 'PG_511', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_512', 'PG_512', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_513', 'PG_513', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_514', 'PG_514', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_515', 'PG_515', 'A15', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_516', 'PG_516', 'A15', 'B2', 'C2', 'D17', 'E42', 'F125', 'L1'),
('PP_517', 'PG_517', 'A15', 'B2', 'C2', 'D17', 'E43', 'F127', 'L1'),
('PP_518', 'PG_518', 'A15', 'B2', 'C2', 'D17', 'E42', 'F125', 'L1'),
('PP_519', 'PG_519', 'A13', 'B2', 'C2', 'D17', 'E43', 'F126', 'L1'),
('PP_52', 'PG_52', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_520', 'PG_520', 'A15', 'B2', 'C2', 'D17', 'E44', 'F128', 'L1'),
('PP_521', 'PG_521', 'A12', 'B2', 'C2', 'D17', 'E41', 'F124', 'L1'),
('PP_522', 'PG_522', 'A15', 'B2', 'C2', 'D17', 'E42', 'F125', 'L1'),
('PP_523', 'PG_523', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_524', 'PG_524', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_525', 'PG_525', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_526', 'PG_526', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_527', 'PG_527', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_528', 'PG_528', 'A15', 'B2', 'C2', 'D18', 'E47', 'F131', 'L1'),
('PP_529', 'PG_529', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_53', 'PG_53', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_530', 'PG_530', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_531', 'PG_531', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_532', 'PG_532', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_533', 'PG_533', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_534', 'PG_534', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_535', 'PG_535', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_536', 'PG_536', 'A15', 'B2', 'C2', 'D18', 'E47', 'F131', 'L1'),
('PP_537', 'PG_537', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_538', 'PG_538', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_539', 'PG_539', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_54', 'PG_54', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_540', 'PG_540', 'A15', 'B2', 'C2', 'D18', 'E47', 'F131', 'L1'),
('PP_541', 'PG_541', 'A12', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_542', 'PG_542', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_543', 'PG_543', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_544', 'PG_544', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_545', 'PG_545', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_546', 'PG_546', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_547', 'PG_547', 'A13', 'B2', 'C2', 'D18', 'E47', 'F131', 'L1'),
('PP_548', 'PG_548', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_549', 'PG_549', 'A15', 'B2', 'C2', 'D18', 'E47', 'F131', 'L1'),
('PP_55', 'PG_55', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_550', 'PG_550', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_551', 'PG_551', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_552', 'PG_552', 'A15', 'B2', 'C2', 'D18', 'E47', 'F132', 'L1'),
('PP_553', 'PG_553', 'A15', 'B2', 'C2', 'D18', 'E47', 'F131', 'L1'),
('PP_554', 'PG_554', 'A15', 'B2', 'C2', 'D18', 'E48', 'F133', 'L1'),
('PP_555', 'PG_555', 'A9', 'B2', 'C3', 'D10', 'E23', 'F49', 'L1'),
('PP_556', 'PG_556', 'A12', 'B2', 'C3', 'D7', 'E17', 'F28', 'L1'),
('PP_557', 'PG_557', 'A15', 'B2', 'C3', 'D7', 'E17', 'F34', 'L1'),
('PP_558', 'PG_558', 'A15', 'B2', 'C3', 'D7', 'E17', 'F34', 'L1'),
('PP_559', 'PG_559', 'A15', 'B2', 'C3', 'D7', 'E16', 'F31', 'L1'),
('PP_56', 'PG_56', 'A15', 'B2', 'C2', 'D7', 'E16', 'F27', 'L1'),
('PP_560', 'PG_560', 'A13', 'B2', 'C3', 'D7', 'E17', 'F34', 'L1'),
('PP_561', 'PG_561', 'A15', 'B2', 'C3', 'D7', 'E16', 'F27', 'L1'),
('PP_562', 'PG_562', 'A13', 'B2', 'C3', 'D7', 'E16', 'F31', 'L1'),
('PP_563', 'PG_563', 'A15', 'B2', 'C3', 'D7', 'E16', 'F33', 'L1'),
('PP_564', 'PG_564', 'A15', 'B2', 'C3', 'D7', 'E17', 'F34', 'L1'),
('PP_565', 'PG_565', 'A13', 'B2', 'C3', 'D7', 'E17', 'F35', 'L1'),
('PP_566', 'PG_566', 'A15', 'B2', 'C3', 'D7', 'E17', 'F28', 'L1'),
('PP_567', 'PG_567', 'A15', 'B2', 'C3', 'D7', 'E16', 'F27', 'L1'),
('PP_568', 'PG_568', 'A12', 'B2', 'C3', 'D7', 'E16', 'F27', 'L1'),
('PP_569', 'PG_569', 'A15', 'B2', 'C3', 'D7', 'E17', 'F34', 'L1'),
('PP_57', 'PG_57', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_570', 'PG_570', 'A13', 'B2', 'C3', 'D7', 'E16', 'F33', 'L1'),
('PP_571', 'PG_571', 'A15', 'B2', 'C3', 'D7', 'E14', 'F26', 'L1'),
('PP_572', 'PG_572', 'A13', 'B2', 'C3', 'D3', 'E6', 'F9', 'L1'),
('PP_573', 'PG_573', 'A15', 'B2', 'C3', 'D3', 'E6', 'F9', 'L1'),
('PP_574', 'PG_574', 'A13', 'B2', 'C3', 'D8', 'E15', 'F40', 'L1'),
('PP_575', 'PG_575', 'A14', 'B2', 'C3', 'D8', 'E15', 'F40', 'L1'),
('PP_576', 'PG_576', 'A15', 'B2', 'C3', 'D2', 'E3', 'F5', 'L1'),
('PP_577', 'PG_577', 'A13', 'B2', 'C3', 'D4', 'E9', 'F15', 'L1'),
('PP_578', 'PG_578', 'A13', 'B2', 'C3', 'D4', 'E9', 'F16', 'L1'),
('PP_579', 'PG_579', 'A15', 'B2', 'C3', 'D4', 'E9', 'F15', 'L1'),
('PP_58', 'PG_58', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_580', 'PG_580', 'A12', 'B2', 'C3', 'D4', 'E9', 'F14', 'L1'),
('PP_581', 'PG_581', 'A13', 'B2', 'C3', 'D5', 'E11', 'F21', 'L1'),
('PP_582', 'PG_582', 'A12', 'B2', 'C3', 'D5', 'E10', 'F17', 'L1'),
('PP_583', 'PG_583', 'A14', 'B2', 'C3', 'D5', 'E11', 'F20', 'L1'),
('PP_584', 'PG_584', 'A13', 'B2', 'C3', 'D5', 'E10', 'F17', 'L1'),
('PP_585', 'PG_585', 'A15', 'B2', 'C3', 'D5', 'E11', 'F21', 'L1'),
('PP_586', 'PG_586', 'A13', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_587', 'PG_587', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_588', 'PG_588', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_589', 'PG_589', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_59', 'PG_59', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_590', 'PG_590', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_591', 'PG_591', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_592', 'PG_592', 'A15', 'B2', 'C3', 'D9', 'E21', 'F46', 'L1'),
('PP_593', 'PG_593', 'A15', 'B2', 'C3', 'D9', 'E21', 'F46', 'L1'),
('PP_594', 'PG_594', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_595', 'PG_595', 'A15', 'B2', 'C3', 'D9', 'E19', 'F41', 'L1'),
('PP_596', 'PG_596', 'A14', 'B2', 'C3', 'D9', 'E22', 'F48', 'L1'),
('PP_597', 'PG_597', 'A15', 'B2', 'C3', 'D9', 'E22', 'F48', 'L1'),
('PP_598', 'PG_598', 'A15', 'B2', 'C3', 'D9', 'E21', 'F46', 'L1'),
('PP_599', 'PG_599', 'A15', 'B2', 'C3', 'D9', 'E21', 'F46', 'L1'),
('PP_6', 'PG_6', 'A7', 'B1', 'C1', 'D2', 'E3', 'F5', 'L1'),
('PP_60', 'PG_60', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_600', 'PG_600', 'A13', 'B2', 'C3', 'D9', 'E22', 'F48', 'L1'),
('PP_601', 'PG_601', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_602', 'PG_602', 'A15', 'B2', 'C3', 'D9', 'E21', 'F44', 'L1'),
('PP_603', 'PG_603', 'A13', 'B2', 'C3', 'D9', 'E21', 'F44', 'L1'),
('PP_604', 'PG_604', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_605', 'PG_605', 'A15', 'B2', 'C3', 'D9', 'E21', 'F46', 'L1'),
('PP_606', 'PG_606', 'A12', 'B2', 'C3', 'D9', 'E19', 'F41', 'L1'),
('PP_607', 'PG_607', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_608', 'PG_608', 'A14', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_609', 'PG_609', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_61', 'PG_61', 'A15', 'B2', 'C2', 'D7', 'E16', 'F27', 'L1'),
('PP_610', 'PG_610', 'A14', 'B2', 'C3', 'D9', 'E21', 'F44', 'L1'),
('PP_611', 'PG_611', 'A15', 'B2', 'C3', 'D9', 'E21', 'F46', 'L1'),
('PP_612', 'PG_612', 'A15', 'B2', 'C3', 'D9', 'E21', 'F45', 'L1'),
('PP_613', 'PG_613', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_614', 'PG_614', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_615', 'PG_615', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_616', 'PG_616', 'A15', 'B2', 'C3', 'D14', 'E32', 'F70', 'L1'),
('PP_617', 'PG_617', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_618', 'PG_618', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_619', 'PG_619', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_62', 'PG_62', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_620', 'PG_620', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_621', 'PG_621', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_622', 'PG_622', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_623', 'PG_623', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_624', 'PG_624', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_625', 'PG_625', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_626', 'PG_626', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_627', 'PG_627', 'A15', 'B2', 'C3', 'D14', 'E32', 'F70', 'L1'),
('PP_628', 'PG_628', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_629', 'PG_629', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_63', 'PG_63', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_630', 'PG_630', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_631', 'PG_631', 'A12', 'B2', 'C3', 'D14', 'E28', 'F61', 'L1'),
('PP_632', 'PG_632', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_633', 'PG_633', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_634', 'PG_634', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_635', 'PG_635', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_636', 'PG_636', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_637', 'PG_637', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_638', 'PG_638', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_639', 'PG_639', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_64', 'PG_64', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_640', 'PG_640', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_641', 'PG_641', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_642', 'PG_642', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_643', 'PG_643', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_644', 'PG_644', 'A15', 'B2', 'C3', 'D14', 'E30', 'F66', 'L1'),
('PP_645', 'PG_645', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_646', 'PG_646', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_647', 'PG_647', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_648', 'PG_648', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_649', 'PG_649', 'A15', 'B2', 'C3', 'D14', 'E32', 'F70', 'L1'),
('PP_65', 'PG_65', 'A15', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_650', 'PG_650', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_651', 'PG_651', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_652', 'PG_652', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_653', 'PG_653', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_654', 'PG_654', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_655', 'PG_655', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_656', 'PG_656', 'A15', 'B2', 'C3', 'D14', 'E32', 'F70', 'L1'),
('PP_657', 'PG_657', 'A15', 'B2', 'C3', 'D14', 'E32', 'F70', 'L1'),
('PP_658', 'PG_658', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_659', 'PG_659', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_66', 'PG_66', 'A13', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_660', 'PG_660', 'A15', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_661', 'PG_661', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_662', 'PG_662', 'A14', 'B2', 'C3', 'D14', 'E32', 'F70', 'L1'),
('PP_663', 'PG_663', 'A15', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_664', 'PG_664', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_665', 'PG_665', 'A15', 'B2', 'C3', 'D14', 'E30', 'F64', 'L1'),
('PP_666', 'PG_666', 'A13', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_667', 'PG_667', 'A13', 'B2', 'C3', 'D14', 'E30', 'F63', 'L1'),
('PP_668', 'PG_668', 'A14', 'B2', 'C3', 'D14', 'E31', 'F67', 'L1'),
('PP_669', 'PG_669', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_67', 'PG_67', 'A14', 'B2', 'C2', 'D7', 'E17', 'F34', 'L1'),
('PP_670', 'PG_670', 'A15', 'B2', 'C3', 'D14', 'E29', 'F62', 'L1'),
('PP_671', 'PG_671', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_672', 'PG_672', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_673', 'PG_673', 'A13', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_674', 'PG_674', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_675', 'PG_675', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_676', 'PG_676', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_677', 'PG_677', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_678', 'PG_678', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_679', 'PG_679', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_68', 'PG_68', 'A12', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_680', 'PG_680', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_681', 'PG_681', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_682', 'PG_682', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_683', 'PG_683', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_684', 'PG_684', 'A14', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_685', 'PG_685', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_686', 'PG_686', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_687', 'PG_687', 'A15', 'B2', 'C3', 'D15', 'E34', 'F82', 'L1'),
('PP_688', 'PG_688', 'A15', 'B2', 'C3', 'D15', 'E34', 'F86', 'L1'),
('PP_689', 'PG_689', 'A15', 'B2', 'C3', 'D15', 'E34', 'F78', 'L1'),
('PP_69', 'PG_69', 'A12', 'B2', 'C2', 'D7', 'E16', 'F27', 'L1'),
('PP_690', 'PG_690', 'A15', 'B2', 'C3', 'D15', 'E34', 'F84', 'L1'),
('PP_691', 'PG_691', 'A15', 'B2', 'C3', 'D15', 'E34', 'F89', 'L1'),
('PP_692', 'PG_692', 'A15', 'B2', 'C3', 'D15', 'E34', 'F79', 'L1'),
('PP_693', 'PG_693', 'A15', 'B2', 'C3', 'D15', 'E34', 'F78', 'L1'),
('PP_694', 'PG_694', 'A15', 'B2', 'C3', 'D15', 'E34', 'F90', 'L1'),
('PP_695', 'PG_695', 'A15', 'B2', 'C3', 'D15', 'E34', 'F78', 'L1'),
('PP_696', 'PG_696', 'A15', 'B2', 'C3', 'D15', 'E34', 'F84', 'L1'),
('PP_697', 'PG_697', 'A15', 'B2', 'C3', 'D15', 'E34', 'F81', 'L1'),
('PP_698', 'PG_698', 'A15', 'B2', 'C3', 'D15', 'E34', 'F86', 'L1'),
('PP_699', 'PG_699', 'A15', 'B2', 'C3', 'D15', 'E34', 'F83', 'L1'),
('PP_7', 'PG_7', 'A14', 'B1', 'C1', 'D3', 'E6', 'F8', 'L1'),
('PP_70', 'PG_70', 'A14', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_700', 'PG_700', 'A15', 'B2', 'C3', 'D15', 'E34', 'F80', 'L1'),
('PP_701', 'PG_701', 'A15', 'B2', 'C3', 'D15', 'E34', 'F90', 'L1'),
('PP_702', 'PG_702', 'A15', 'B2', 'C3', 'D15', 'E34', 'F93', 'L1'),
('PP_703', 'PG_703', 'A15', 'B2', 'C3', 'D15', 'E34', 'F84', 'L1'),
('PP_704', 'PG_704', 'A15', 'B2', 'C3', 'D15', 'E34', 'F86', 'L1'),
('PP_705', 'PG_705', 'A15', 'B2', 'C3', 'D15', 'E34', 'F79', 'L1'),
('PP_706', 'PG_706', 'A15', 'B2', 'C3', 'D15', 'E34', 'F76', 'L1'),
('PP_707', 'PG_707', 'A15', 'B2', 'C3', 'D15', 'E34', 'F76', 'L1'),
('PP_708', 'PG_708', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_709', 'PG_709', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_71', 'PG_71', 'A13', 'B2', 'C2', 'D7', 'E16', 'F27', 'L1'),
('PP_710', 'PG_710', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_711', 'PG_711', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_712', 'PG_712', 'A14', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_713', 'PG_713', 'A12', 'B2', 'C3', 'D15', 'E33', 'F71', 'L1'),
('PP_714', 'PG_714', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_715', 'PG_715', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_716', 'PG_716', 'A14', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_717', 'PG_717', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_718', 'PG_718', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_719', 'PG_719', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_72', 'PG_72', 'A15', 'B2', 'C2', 'D7', 'E17', 'F28', 'L1'),
('PP_720', 'PG_720', 'A13', 'B2', 'C3', 'D15', 'E35', 'F98', 'L1'),
('PP_721', 'PG_721', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_722', 'PG_722', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_723', 'PG_723', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_724', 'PG_724', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_725', 'PG_725', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_726', 'PG_726', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_727', 'PG_727', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_728', 'PG_728', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_729', 'PG_729', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_73', 'PG_73', 'A15', 'B2', 'C2', 'D16', 'E37', 'F120', 'L1'),
('PP_730', 'PG_730', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_731', 'PG_731', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_732', 'PG_732', 'A15', 'B2', 'C3', 'D15', 'E33', 'F71', 'L1'),
('PP_733', 'PG_733', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_734', 'PG_734', 'A15', 'B2', 'C3', 'D15', 'E34', 'F73', 'L1'),
('PP_735', 'PG_735', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_736', 'PG_736', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_737', 'PG_737', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_738', 'PG_738', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_739', 'PG_739', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_74', 'PG_74', 'A15', 'B2', 'C2', 'D3', 'E6', 'F9', 'L1'),
('PP_740', 'PG_740', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_741', 'PG_741', 'A13', 'B2', 'C3', 'D15', 'E36', 'F119', 'L1'),
('PP_742', 'PG_742', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_743', 'PG_743', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_744', 'PG_744', 'A14', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_745', 'PG_745', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_746', 'PG_746', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_747', 'PG_747', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_748', 'PG_748', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_749', 'PG_749', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_75', 'PG_75', 'A15', 'B2', 'C2', 'D3', 'E6', 'F9', 'L1'),
('PP_750', 'PG_750', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_751', 'PG_751', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_752', 'PG_752', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_753', 'PG_753', 'A15', 'B2', 'C3', 'D15', 'E35', 'F114', 'L1'),
('PP_754', 'PG_754', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_755', 'PG_755', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_756', 'PG_756', 'A14', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_757', 'PG_757', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_758', 'PG_758', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_759', 'PG_759', 'A15', 'B2', 'C3', 'D15', 'E35', 'F112', 'L1'),
('PP_76', 'PG_76', 'A14', 'B2', 'C2', 'D8', 'E15', 'F40', 'L1'),
('PP_760', 'PG_760', 'A15', 'B2', 'C3', 'D15', 'E35', 'F111', 'L1'),
('PP_761', 'PG_761', 'A15', 'B2', 'C3', 'D15', 'E34', 'F72', 'L1'),
('PP_762', 'PG_762', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_763', 'PG_763', 'A15', 'B2', 'C3', 'D15', 'E35', 'F99', 'L1'),
('PP_764', 'PG_764', 'A15', 'B2', 'C3', 'D15', 'E35', 'F105', 'L1'),
('PP_765', 'PG_765', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_766', 'PG_766', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_767', 'PG_767', 'A13', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_768', 'PG_768', 'A15', 'B2', 'C3', 'D16', 'E38', 'F121', 'L1'),
('PP_769', 'PG_769', 'A13', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_77', 'PG_77', 'A14', 'B2', 'C2', 'D8', 'E15', 'F40', 'L1'),
('PP_770', 'PG_770', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_771', 'PG_771', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_772', 'PG_772', 'A13', 'B2', 'C3', 'D16', 'E38', 'F121', 'L1'),
('PP_773', 'PG_773', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_774', 'PG_774', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_775', 'PG_775', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_776', 'PG_776', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_777', 'PG_777', 'A15', 'B2', 'C3', 'D16', 'E38', 'F121', 'L1'),
('PP_778', 'PG_778', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_779', 'PG_779', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_78', 'PG_78', 'A13', 'B2', 'C2', 'D8', 'E15', 'F40', 'L1'),
('PP_780', 'PG_780', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_781', 'PG_781', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_782', 'PG_782', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_783', 'PG_783', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_784', 'PG_784', 'A12', 'B2', 'C3', 'D16', 'E37', 'F120', 'L1'),
('PP_785', 'PG_785', 'A15', 'B2', 'C3', 'D16', 'E40', 'F123', 'L1'),
('PP_786', 'PG_786', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_787', 'PG_787', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_788', 'PG_788', 'A15', 'B2', 'C3', 'D16', 'E39', 'F122', 'L1'),
('PP_789', 'PG_789', 'A15', 'B2', 'C3', 'D16', 'E38', 'F121', 'L1'),
('PP_79', 'PG_79', 'A15', 'B2', 'C2', 'D4', 'E9', 'F15', 'L1'),
('PP_790', 'PG_790', 'A15', 'B2', 'C3', 'D17', 'E45', 'F129', 'L1'),
('PP_791', 'PG_791', 'A13', 'B2', 'C3', 'D17', 'E42', 'F125', 'L1'),
('PP_792', 'PG_792', 'A12', 'B2', 'C3', 'D17', 'E41', 'F124', 'L1'),
('PP_793', 'PG_793', 'A15', 'B2', 'C3', 'D17', 'E44', 'F128', 'L1'),
('PP_794', 'PG_794', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_795', 'PG_795', 'A15', 'B2', 'C3', 'D17', 'E45', 'F129', 'L1'),
('PP_796', 'PG_796', 'A15', 'B2', 'C3', 'D17', 'E42', 'F125', 'L1'),
('PP_797', 'PG_797', 'A15', 'B2', 'C3', 'D17', 'E44', 'F128', 'L1'),
('PP_798', 'PG_798', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_799', 'PG_799', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_8', 'PG_8', 'A14', 'B1', 'C1', 'D3', 'E6', 'F8', 'L1'),
('PP_80', 'PG_80', 'A13', 'B2', 'C2', 'D4', 'E9', 'F15', 'L1'),
('PP_800', 'PG_800', 'A15', 'B2', 'C3', 'D17', 'E44', 'F128', 'L1'),
('PP_801', 'PG_801', 'A15', 'B2', 'C3', 'D17', 'E45', 'F129', 'L1'),
('PP_802', 'PG_802', 'A13', 'B2', 'C3', 'D17', 'E45', 'F129', 'L1'),
('PP_803', 'PG_803', 'A15', 'B2', 'C3', 'D17', 'E44', 'F128', 'L1'),
('PP_804', 'PG_804', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_805', 'PG_805', 'A15', 'B2', 'C3', 'D17', 'E42', 'F125', 'L1'),
('PP_806', 'PG_806', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_807', 'PG_807', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_808', 'PG_808', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_809', 'PG_809', 'A13', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_81', 'PG_81', 'A13', 'B2', 'C2', 'D4', 'E9', 'F16', 'L1'),
('PP_810', 'PG_810', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_811', 'PG_811', 'A15', 'B2', 'C3', 'D17', 'E44', 'F128', 'L1'),
('PP_812', 'PG_812', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_813', 'PG_813', 'A15', 'B2', 'C3', 'D17', 'E44', 'F128', 'L1'),
('PP_814', 'PG_814', 'A15', 'B2', 'C3', 'D17', 'E43', 'F126', 'L1'),
('PP_815', 'PG_815', 'A15', 'B2', 'C3', 'D18', 'E46', 'F130', 'L1'),
('PP_816', 'PG_816', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_817', 'PG_817', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_818', 'PG_818', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_819', 'PG_819', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_82', 'PG_82', 'A14', 'B2', 'C2', 'D4', 'E9', 'F16', 'L1'),
('PP_820', 'PG_820', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_821', 'PG_821', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_822', 'PG_822', 'A13', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_823', 'PG_823', 'A15', 'B2', 'C3', 'D18', 'E48', 'F133', 'L1'),
('PP_824', 'PG_824', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_825', 'PG_825', 'A15', 'B2', 'C3', 'D18', 'E48', 'F133', 'L1'),
('PP_826', 'PG_826', 'A15', 'B2', 'C3', 'D18', 'E48', 'F133', 'L1'),
('PP_827', 'PG_827', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_828', 'PG_828', 'A15', 'B2', 'C3', 'D18', 'E48', 'F133', 'L1'),
('PP_829', 'PG_829', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_83', 'PG_83', 'A12', 'B2', 'C2', 'D4', 'E9', 'F14', 'L1'),
('PP_830', 'PG_830', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_831', 'PG_831', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_832', 'PG_832', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_833', 'PG_833', 'A15', 'B2', 'C3', 'D18', 'E48', 'F133', 'L1'),
('PP_834', 'PG_834', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_835', 'PG_835', 'A12', 'B2', 'C3', 'D18', 'E46', 'F130', 'L1'),
('PP_836', 'PG_836', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_837', 'PG_837', 'A15', 'B2', 'C3', 'D18', 'E47', 'F131', 'L1'),
('PP_838', 'PG_838', 'A9', 'B2', 'C4', 'D10', 'E23', 'F49', 'L4'),
('PP_839', 'PG_839', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_84', 'PG_84', 'A14', 'B2', 'C2', 'D5', 'E11', 'F20', 'L1'),
('PP_840', 'PG_840', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_841', 'PG_841', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_842', 'PG_842', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_843', 'PG_843', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_844', 'PG_844', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_845', 'PG_845', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_846', 'PG_846', 'A13', 'B2', 'C4', 'D7', 'E16', 'F27', 'L4'),
('PP_847', 'PG_847', 'A15', 'B2', 'C4', 'D7', 'E17', 'F35', 'L4'),
('PP_848', 'PG_848', 'A15', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_849', 'PG_849', 'A15', 'B2', 'C4', 'D7', 'E16', 'F27', 'L4'),
('PP_85', 'PG_85', 'A14', 'B2', 'C2', 'D5', 'E11', 'F20', 'L1'),
('PP_850', 'PG_850', 'A13', 'B2', 'C4', 'D7', 'E16', 'F27', 'L4'),
('PP_851', 'PG_851', 'A15', 'B2', 'C4', 'D7', 'E16', 'F27', 'L4'),
('PP_852', 'PG_852', 'A13', 'B2', 'C4', 'D7', 'E17', 'F28', 'L4'),
('PP_853', 'PG_853', 'A15', 'B2', 'C4', 'D7', 'E16', 'F27', 'L4'),
('PP_854', 'PG_854', 'A12', 'B2', 'C4', 'D7', 'E16', 'F27', 'L4'),
('PP_855', 'PG_855', 'A13', 'B2', 'C4', 'D3', 'E6', 'F9', 'L4'),
('PP_856', 'PG_856', 'A13', 'B2', 'C4', 'D8', 'E15', 'F40', 'L4'),
('PP_857', 'PG_857', 'A13', 'B2', 'C4', 'D4', 'E9', 'F15', 'L4'),
('PP_858', 'PG_858', 'A13', 'B2', 'C4', 'D4', 'E9', 'F16', 'L4'),
('PP_859', 'PG_859', 'A15', 'B2', 'C4', 'D5', 'E11', 'F21', 'L4'),
('PP_86', 'PG_86', 'A15', 'B2', 'C2', 'D5', 'E11', 'F20', 'L1'),
('PP_860', 'PG_860', 'A15', 'B2', 'C4', 'D5', 'E11', 'F21', 'L4'),
('PP_861', 'PG_861', 'A14', 'B2', 'C4', 'D5', 'E11', 'F21', 'L4'),
('PP_862', 'PG_862', 'A12', 'B2', 'C4', 'D5', 'E10', 'F17', 'L4'),
('PP_863', 'PG_863', 'A13', 'B2', 'C4', 'D5', 'E11', 'F21', 'L4'),
('PP_864', 'PG_864', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_865', 'PG_865', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_866', 'PG_866', 'A13', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_867', 'PG_867', 'A13', 'B2', 'C4', 'D9', 'E22', 'F48', 'L4'),
('PP_868', 'PG_868', 'A14', 'B2', 'C4', 'D9', 'E22', 'F48', 'L4'),
('PP_869', 'PG_869', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_87', 'PG_87', 'A13', 'B2', 'C2', 'D5', 'E11', 'F21', 'L1'),
('PP_870', 'PG_870', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_871', 'PG_871', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_872', 'PG_872', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_873', 'PG_873', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_874', 'PG_874', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_875', 'PG_875', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_876', 'PG_876', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_877', 'PG_877', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_878', 'PG_878', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_879', 'PG_879', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_88', 'PG_88', 'A12', 'B2', 'C2', 'D5', 'E10', 'F17', 'L1'),
('PP_880', 'PG_880', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_881', 'PG_881', 'A15', 'B2', 'C4', 'D9', 'E21', 'F44', 'L4'),
('PP_882', 'PG_882', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_883', 'PG_883', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_884', 'PG_884', 'A12', 'B2', 'C4', 'D9', 'E19', 'F41', 'L4'),
('PP_885', 'PG_885', 'A13', 'B2', 'C4', 'D9', 'E21', 'F44', 'L4'),
('PP_886', 'PG_886', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_887', 'PG_887', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_888', 'PG_888', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_889', 'PG_889', 'A15', 'B2', 'C4', 'D9', 'E21', 'F45', 'L4'),
('PP_89', 'PG_89', 'A15', 'B2', 'C2', 'D5', 'E11', 'F21', 'L1'),
('PP_890', 'PG_890', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_891', 'PG_891', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_892', 'PG_892', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_893', 'PG_893', 'A14', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_894', 'PG_894', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_895', 'PG_895', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_896', 'PG_896', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_897', 'PG_897', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_898', 'PG_898', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_899', 'PG_899', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_9', 'PG_9', 'A7', 'B1', 'C1', 'D3', 'E5', 'F7', 'L1'),
('PP_90', 'PG_90', 'A15', 'B2', 'C2', 'D5', 'E11', 'F21', 'L1'),
('PP_900', 'PG_900', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_901', 'PG_901', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_902', 'PG_902', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_903', 'PG_903', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_904', 'PG_904', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_905', 'PG_905', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_906', 'PG_906', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_907', 'PG_907', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_908', 'PG_908', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_909', 'PG_909', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_91', 'PG_91', 'A13', 'B2', 'C2', 'D5', 'E11', 'F20', 'L1'),
('PP_910', 'PG_910', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_911', 'PG_911', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_912', 'PG_912', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_913', 'PG_913', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_914', 'PG_914', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_915', 'PG_915', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_916', 'PG_916', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_917', 'PG_917', 'A14', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_918', 'PG_918', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_919', 'PG_919', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_92', 'PG_92', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_920', 'PG_920', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_921', 'PG_921', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_922', 'PG_922', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_923', 'PG_923', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_924', 'PG_924', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_925', 'PG_925', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_926', 'PG_926', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_927', 'PG_927', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_928', 'PG_928', 'A14', 'B2', 'C4', 'D14', 'E32', 'F70', 'L4'),
('PP_929', 'PG_929', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_93', 'PG_93', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_930', 'PG_930', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_931', 'PG_931', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_932', 'PG_932', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_933', 'PG_933', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_934', 'PG_934', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_935', 'PG_935', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_936', 'PG_936', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_937', 'PG_937', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_938', 'PG_938', 'A13', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_939', 'PG_939', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_94', 'PG_94', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_940', 'PG_940', 'A15', 'B2', 'C4', 'D14', 'E29', 'F62', 'L4'),
('PP_941', 'PG_941', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_942', 'PG_942', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_943', 'PG_943', 'A15', 'B2', 'C4', 'D14', 'E31', 'F67', 'L4'),
('PP_944', 'PG_944', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_945', 'PG_945', 'A15', 'B2', 'C4', 'D14', 'E30', 'F63', 'L4'),
('PP_946', 'PG_946', 'A14', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_947', 'PG_947', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_948', 'PG_948', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_949', 'PG_949', 'A14', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_95', 'PG_95', 'A15', 'B2', 'C2', 'D9', 'E19', 'F41', 'L1'),
('PP_950', 'PG_950', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_951', 'PG_951', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_952', 'PG_952', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_953', 'PG_953', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_954', 'PG_954', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_955', 'PG_955', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_956', 'PG_956', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_957', 'PG_957', 'A15', 'B2', 'C4', 'D15', 'E34', 'F78', 'L4'),
('PP_958', 'PG_958', 'A15', 'B2', 'C4', 'D15', 'E34', 'F86', 'L4'),
('PP_959', 'PG_959', 'A15', 'B2', 'C4', 'D15', 'E34', 'F84', 'L4'),
('PP_96', 'PG_96', 'A13', 'B2', 'C2', 'D9', 'E22', 'F48', 'L1'),
('PP_960', 'PG_960', 'A15', 'B2', 'C4', 'D15', 'E34', 'F79', 'L4'),
('PP_961', 'PG_961', 'A15', 'B2', 'C4', 'D15', 'E34', 'F76', 'L4'),
('PP_962', 'PG_962', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_963', 'PG_963', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_964', 'PG_964', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_965', 'PG_965', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_966', 'PG_966', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_967', 'PG_967', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_968', 'PG_968', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_969', 'PG_969', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_97', 'PG_97', 'A15', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_970', 'PG_970', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_971', 'PG_971', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_972', 'PG_972', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_973', 'PG_973', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_974', 'PG_974', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_975', 'PG_975', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_976', 'PG_976', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_977', 'PG_977', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_978', 'PG_978', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_979', 'PG_979', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_98', 'PG_98', 'A14', 'B2', 'C2', 'D9', 'E21', 'F44', 'L1'),
('PP_980', 'PG_980', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_981', 'PG_981', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_982', 'PG_982', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_983', 'PG_983', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_984', 'PG_984', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_985', 'PG_985', 'A13', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_986', 'PG_986', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_987', 'PG_987', 'A13', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_988', 'PG_988', 'A13', 'B2', 'C4', 'D15', 'E36', 'F119', 'L4'),
('PP_989', 'PG_989', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_99', 'PG_99', 'A14', 'B2', 'C2', 'D9', 'E21', 'F46', 'L1'),
('PP_990', 'PG_990', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_991', 'PG_991', 'A15', 'B2', 'C4', 'D15', 'E35', 'F99', 'L4'),
('PP_992', 'PG_992', 'A15', 'B2', 'C4', 'D15', 'E34', 'F72', 'L4'),
('PP_993', 'PG_993', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_994', 'PG_994', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_995', 'PG_995', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_996', 'PG_996', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_997', 'PG_997', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_998', 'PG_998', 'A14', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4'),
('PP_999', 'PG_999', 'A15', 'B2', 'C4', 'D15', 'E35', 'F98', 'L4');

-- --------------------------------------------------------

--
-- Table structure for table `pegawai_tanggungan`
--

CREATE TABLE `pegawai_tanggungan` (
  `id_tanggungan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_pegawai` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nama_tanggungan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `hubungan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `no_ktp` int NOT NULL,
  `tempat_lahir` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `agama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pendidikan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pekerjaan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `golongan_darah` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pegawai_tanggungan`
--

INSERT INTO `pegawai_tanggungan` (`id_tanggungan`, `id_pegawai`, `nama_tanggungan`, `hubungan`, `no_ktp`, `tempat_lahir`, `tgl_lahir`, `agama`, `pendidikan`, `pekerjaan`, `golongan_darah`) VALUES
('TG_1', 'PG_1408', 'asd', 'Suami', 123, 'asd', '2023-03-16', 'Hindu', 'D1', 'asd', 'AB'),
('TG_2', 'PG_1407', 'fdsf', 'Suami', 4545, 'sr', '2023-06-19', 'Islam', 'SMA', 'dfds', 'O');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_pembelian_non_investasi`
--

CREATE TABLE `pengajuan_pembelian_non_investasi` (
  `id_pengajuan_pembelian_non_investasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `order` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `pr_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `document_date` date DEFAULT NULL,
  `recepient` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `requisitioner` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `pemohon` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `jabatan_pemohon` varchar(100) DEFAULT NULL,
  `penyetuju` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `jabatan_penyetuju` varchar(100) DEFAULT NULL,
  `opsional` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nama_barang` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengajuan_pembelian_non_investasi`
--

INSERT INTO `pengajuan_pembelian_non_investasi` (`id_pengajuan_pembelian_non_investasi`, `location`, `address`, `delivery_date`, `order`, `pr_number`, `document_date`, `recepient`, `requisitioner`, `pemohon`, `jabatan_pemohon`, `penyetuju`, `jabatan_penyetuju`, `opsional`, `nama_barang`, `deskripsi`) VALUES
('1', '2', '3', '2025-05-23', '4', '5', '2025-05-23', '6', '7', '8', '9', '1-', '123', '123', '123', '312'),
('BK_1', NULL, NULL, '2025-05-23', NULL, 'BK_1', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_2', NULL, NULL, '2025-05-29', NULL, 'BK_2', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_3', NULL, NULL, '2025-05-23', NULL, 'BK_3', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_4', NULL, NULL, '2025-05-23', NULL, 'BK_4', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_5', NULL, NULL, '2025-05-23', NULL, 'BK_5', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_6', NULL, NULL, '2025-05-23', NULL, 'BK_6', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_7', NULL, NULL, '2025-05-23', NULL, 'BK_7', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_8', NULL, NULL, '2025-05-23', NULL, 'BK_8', '2025-05-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('BK_9', NULL, NULL, '2025-05-24', NULL, 'BK_9', '2025-05-24', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_pembelian_non_investasi_item`
--

CREATE TABLE `pengajuan_pembelian_non_investasi_item` (
  `id_pengajuan_pembelian_non_investasi_item` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `id_pengajuan_pembelian_non_investasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `item` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `material_number` varchar(100) DEFAULT NULL,
  `material_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `qty` int DEFAULT NULL,
  `unit` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `price` bigint DEFAULT NULL,
  `currency` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `note` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengajuan_pembelian_non_investasi_item`
--

INSERT INTO `pengajuan_pembelian_non_investasi_item` (`id_pengajuan_pembelian_non_investasi_item`, `id_pengajuan_pembelian_non_investasi`, `item`, `material_number`, `material_name`, `description`, `qty`, `unit`, `price`, `currency`, `note`) VALUES
('BK_1', 'BK_6', '1', '2', NULL, '3', 4, '5', 6, 'IDR', '7'),
('BK_2265', 'BK_8', '7', '6', NULL, '55', 41, '3', 2, 'USD', '1'),
('BK_4180', 'BK_8', '1', '2', NULL, '3', 4, '5', 6, 'USD', '7'),
('BK_4181', 'BK_9', '123', '132', NULL, '123', 123, '123', 123, 'IDR', '123'),
('BK_4182', 'BK_9', '321', '321', NULL, '312', 312, '312', 312, 'IDR', '321');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_pembelian_non_investasi_rekan`
--

CREATE TABLE `pengajuan_pembelian_non_investasi_rekan` (
  `id_rekanan` varchar(100) NOT NULL,
  `id_pengajuan_pembelian_non_investasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penyelenggara_peldik_list`
--

CREATE TABLE `penyelenggara_peldik_list` (
  `id_penyelenggara_peldik_list` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nm_penyelenggara_peldik_list` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penyelenggara_peldik_list`
--

INSERT INTO `penyelenggara_peldik_list` (`id_penyelenggara_peldik_list`, `nm_penyelenggara_peldik_list`) VALUES
('PD_1', 'FIFA'),
('PD_3', 'a'),
('PD_4', 'b');

-- --------------------------------------------------------

--
-- Table structure for table `unit_bisnis`
--

CREATE TABLE `unit_bisnis` (
  `id_unit_bisnis` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nm_unit_bisnis` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_bisnis`
--

INSERT INTO `unit_bisnis` (`id_unit_bisnis`, `nm_unit_bisnis`) VALUES
('B1', 'Korporat PT BTM'),
('B2', 'Rumah Sakit'),
('B3', 'Managed Care & Clinics (MCC)');

-- --------------------------------------------------------

--
-- Table structure for table `unit_kerja`
--

CREATE TABLE `unit_kerja` (
  `id_unit_kerja` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nm_unit_kerja` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_kerja`
--

INSERT INTO `unit_kerja` (`id_unit_kerja`, `nm_unit_kerja`) VALUES
('E1', 'Direksi'),
('E10', 'Business Development & Marketing'),
('E11', 'Business & Marketing'),
('E12', 'Corporate Planning & Investment'),
('E13', 'Finance & IT'),
('E14', 'Finance'),
('E15', 'Information Technology'),
('E16', 'Controller'),
('E17', 'Treasury'),
('E18', 'Risk Management'),
('E19', 'HC & GA'),
('E2', 'Komisaris'),
('E20', 'Human Capital'),
('E21', 'General Affair & Tehnique'),
('E22', 'Procurement'),
('E23', 'Direktur'),
('E24', 'Vice Director/Manager'),
('E25', 'Managed Care'),
('E26', 'OSCM-Hiperkes'),
('E27', 'Ka. Klinik'),
('E28', 'Medical'),
('E29', 'Emergency Installation'),
('E3', 'Internal Audit'),
('E30', 'Surgery, Anesthesia & CSSD'),
('E31', 'Intensive Care Unit (ICU)'),
('E32', 'Hemodialisa (HD)'),
('E33', 'Nursing'),
('E34', 'Outpatient'),
('E35', 'Inpatient'),
('E36', 'IPCN'),
('E37', 'Pharmacy Installation'),
('E38', 'Pharmacy Warehouse'),
('E39', 'Inpatient Drugstore'),
('E4', 'Corporate Secretary'),
('E40', 'Outpatient Drugstore'),
('E41', 'Medical Support'),
('E42', 'Physiotherapy'),
('E43', 'Laboratory'),
('E44', 'Radiology'),
('E45', 'Nutrient'),
('E46', 'Medical Record & Case Mix'),
('E47', 'Medical Record'),
('E48', 'Case Mix'),
('E5', 'Legal & Compliance'),
('E6', 'Stake Holder Rlt & BOD-BOC Support'),
('E7', 'Medical Operation'),
('E8', 'Operation, Medical & Nursing'),
('E9', 'HSE & Quality Management');

-- --------------------------------------------------------

--
-- Table structure for table `unit_kerja_sub`
--

CREATE TABLE `unit_kerja_sub` (
  `id_unit_kerja_sub` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nm_unit_kerja_sub` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_kerja_sub`
--

INSERT INTO `unit_kerja_sub` (`id_unit_kerja_sub`, `nm_unit_kerja_sub`) VALUES
('F1', 'Direktur Utama'),
('F10', 'Medical Operation'),
('F100', 'Ruang Marwa'),
('F101', 'Ruang Arafah'),
('F102', 'Ruang Al Insan'),
('F103', 'Ruang Shofa'),
('F104', 'Ruang An-Nisa'),
('F105', 'Ruang Anggrek'),
('F106', 'Ruang Melati'),
('F107', 'Ruang Mata Cendrawasih'),
('F108', 'Ruang Iso Covid Merpati'),
('F109', 'Ruang Iso Covid Nusa Indah'),
('F11', 'Operation, Medical & Nursing'),
('F110', 'Ruang Iso Covid'),
('F111', 'Ruang Tulip'),
('F112', 'Ruang Asoka'),
('F113', 'Auang Anggrek'),
('F114', 'Ruang Flamboyan'),
('F115', 'Ruang Mawar'),
('F116', 'Ruang Ar Rahman'),
('F117', 'Ruang Bangsal'),
('F118', 'Ruang Ad Dhuha'),
('F119', 'IPCN'),
('F12', 'Operation'),
('F120', 'Pharmacy Installation'),
('F121', 'Pharmacy Warehouse'),
('F122', 'Inpatient Drugstore'),
('F123', 'Outpatient Drugstore'),
('F124', 'Medical Support'),
('F125', 'Physiotherapy'),
('F126', 'Laboratory'),
('F127', 'Lab PCR'),
('F128', 'Radiology'),
('F129', 'Nutrient'),
('F13', 'Medical & Nursing'),
('F130', 'Medical Record & Case Mix'),
('F131', 'Medical Record'),
('F132', 'Tempat Pendaftaran Pasien'),
('F133', 'Case Mix'),
('F14', 'HSE & Quality Management'),
('F15', 'HSE'),
('F16', 'Quality Management'),
('F17', 'Business Development & Marketing'),
('F18', 'Business & Marketing'),
('F19', 'Customer Care & Corporate Communication'),
('F2', 'Direktur Keuangan'),
('F20', 'Marketing & Development Support'),
('F21', 'Public Relations'),
('F22', 'Corporate Planning & Investment'),
('F23', 'Corporate Planning'),
('F24', 'Investment'),
('F25', 'Finance & IT'),
('F26', 'Finance'),
('F27', 'Controller'),
('F28', 'Treasury'),
('F29', 'Risk Management'),
('F3', 'Komisaris Utama'),
('F30', 'Finance Reporting & Accounting'),
('F31', 'Management Accounting & Budgeting'),
('F32', 'Asset & Inventory'),
('F33', 'AR & AP'),
('F34', 'Cash & Bank Management'),
('F35', 'Taxation'),
('F36', 'Financing'),
('F37', 'Information Technology'),
('F38', 'IT Operation & Infrastructure'),
('F39', 'IT Solution & Development'),
('F4', 'Komisaris'),
('F40', 'ICT'),
('F41', 'HC & GA'),
('F42', 'HC Policy'),
('F43', 'HC Development'),
('F44', 'Human Capital'),
('F45', 'General Affair & Tehnique'),
('F46', 'General Affair'),
('F47', 'Tehnique'),
('F48', 'Procurement/Logistics'),
('F49', 'Direktur'),
('F5', 'Internal Audit'),
('F50', 'Vice Director/Manager'),
('F51', 'Managed Care'),
('F52', 'OSCM-Hiperkes'),
('F53', 'Hiperkes Pangkalpinang'),
('F54', 'Hiperkes Sungailiat'),
('F55', 'Hiperkes Belinyu'),
('F56', 'Hiperkes Muntok'),
('F57', 'Hiperkes Jakarta'),
('F58', 'Hiperkes Belitung'),
('F59', 'Hiperkes Prayun Kundur'),
('F6', 'Corporate Secretary'),
('F60', 'Ka. Klinik'),
('F61', 'Medical'),
('F62', 'Emergency Installation'),
('F63', 'Surgery, Anesthesia & CSSD'),
('F64', 'Surgery'),
('F65', 'Anesthesia'),
('F66', 'CSSD'),
('F67', 'Intensive Care Unit (ICU)'),
('F68', 'PICU'),
('F69', 'NICU'),
('F7', 'Legal & Compliance'),
('F70', 'Hemodialisa (HD)'),
('F71', 'Nursing'),
('F72', 'Outpatient'),
('F73', 'Medical Check Up (MCU)'),
('F74', 'Home Care'),
('F75', 'Poli Umum'),
('F76', 'Poli Gigi'),
('F77', 'Poli Spesialis'),
('F78', 'Poli Anak'),
('F79', 'Poli Bedah'),
('F8', 'Stake Holder Rlt & BOD-BOC Support'),
('F80', 'Poli Mata'),
('F81', 'Poli THT-KL'),
('F82', 'Poli Kulit & Kelamin'),
('F83', 'Poli Paru'),
('F84', 'Poli Kandungan'),
('F85', 'Poli Gizi'),
('F86', 'Poli Internis'),
('F87', 'Poli Bedah Mulut'),
('F88', 'Poli Bedah Orthopedi'),
('F89', 'Poli Jantung'),
('F9', 'Secretary, Law & Licencing'),
('F90', 'Poli Syaraf'),
('F91', 'Poli KGH/Ginjal'),
('F92', 'Poli Urologi'),
('F93', 'Poli Rehabmedik'),
('F94', 'Poli Penyakit Mulut'),
('F95', 'Poli Akupuntur'),
('F96', 'Poli Kesehatan Jiwa'),
('F97', 'Poli Telewicara'),
('F98', 'Inpatient'),
('F99', 'Midwifery Care');

-- --------------------------------------------------------

--
-- Table structure for table `unit_level`
--

CREATE TABLE `unit_level` (
  `id_unit_level` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nm_unit_level` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_level`
--

INSERT INTO `unit_level` (`id_unit_level`, `nm_unit_level`) VALUES
('A1', 'Komisaris Utama'),
('A10', 'Vice Director'),
('A11', 'Manager Unit'),
('A12', 'Chief'),
('A13', 'Senior Officer'),
('A14', 'Junior Officer'),
('A15', 'Officer'),
('A2', 'Komisaris'),
('A3', 'Anggota Komite'),
('A4', 'Direktur Utama'),
('A5', 'Direktur Keuangan'),
('A6', 'Vice President (VP)'),
('A7', 'Manager'),
('A8', 'Asisten Manager'),
('A9', 'Direktur Unit');

-- --------------------------------------------------------

--
-- Table structure for table `unit_lokasi`
--

CREATE TABLE `unit_lokasi` (
  `id_unit_lokasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nm_unit_lokasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_lokasi`
--

INSERT INTO `unit_lokasi` (`id_unit_lokasi`, `nm_unit_lokasi`) VALUES
('L1', 'Bangka'),
('L2', 'Belitung'),
('L3', 'Jakarta'),
('L4', 'Kepualauan Riau');

-- --------------------------------------------------------

--
-- Table structure for table `unit_organisasi`
--

CREATE TABLE `unit_organisasi` (
  `id_unit_organisasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `nm_unit_organisasi` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `unit_organisasi`
--

INSERT INTO `unit_organisasi` (`id_unit_organisasi`, `nm_unit_organisasi`) VALUES
('D1', 'Direksi & Komisaris'),
('D10', 'Direktur & VD'),
('D11', 'Managed Care'),
('D12', 'OSCM-Hiperkes'),
('D13', 'Ka. Klinik'),
('D14', 'Medical'),
('D15', 'Nursing'),
('D16', 'Pharmacy Installation'),
('D17', 'Medical Support'),
('D18', 'Medical Record & Case Mix'),
('D2', 'Internal Audit'),
('D3', 'Corporate Secretary'),
('D4', 'Medical Operation'),
('D5', 'Business Development & Marketing'),
('D6', 'Finance & IT'),
('D7', 'Finance'),
('D8', 'Information Technology'),
('D9', 'HC & GA');

-- --------------------------------------------------------

--
-- Table structure for table `unit_usaha`
--

CREATE TABLE `unit_usaha` (
  `id_unit_usaha` varchar(11) NOT NULL,
  `nm_unit_usaha` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `unit_usaha`
--

INSERT INTO `unit_usaha` (`id_unit_usaha`, `nm_unit_usaha`) VALUES
('C1', 'Korporat PT BTM'),
('C10', 'KMS Belinyu'),
('C11', 'KPBT Pangkalpinang'),
('C12', 'KPBT Pangkal Balam'),
('C13', 'KPBT Jakarta'),
('C14', 'KPBT Manggar'),
('C15', 'KPBT Prayun Kundur'),
('C2', 'RSBT Pangkalpinang'),
('C3', 'RSMS Sungailiat'),
('C4', 'RSBT Karimun'),
('C5', 'RSBT Muntok'),
('C6', 'Managed Care & Clinics (MCC)'),
('C7', 'KBT Parit Tiga'),
('C8', 'KBT Toboali'),
('C9', 'KBT Tanjung Pandan');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` varchar(100) NOT NULL,
  `id_pegawai` varchar(100) NOT NULL,
  `nama` varchar(128) NOT NULL,
  `email` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL,
  `image` varchar(128) NOT NULL,
  `is_active` int NOT NULL,
  `date_created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `role_id` varchar(11) NOT NULL,
  `id_application` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `id_pegawai`, `nama`, `email`, `password`, `image`, `is_active`, `date_created`, `role_id`, `id_application`) VALUES
('PEG000762', 'PG_1413', '123123123123123', 'fellychndr@gmail.com', '$2y$10$coXGHZrZoCn0AjNJFgpiReTHckYv3cvePrpCpgs2NLBRo.taSsQQG', '', 1, '2025-04-25 14:23:55', '2', 'EYAB'),
('PEG0761', 'PG_36', 'Yan Irawan', 'yan.irawan1992@gmail.com', '$2y$10$kN5.udDG82niwm2ltBf3RuAzM6BHAQqVh0CZARyaiAJsvAQZZ0llq', '60d73c207bbc2232545229c059510351.jpg', 1, '2025-03-07 13:44:30', '1', 'EYAB');

-- --------------------------------------------------------

--
-- Table structure for table `_application`
--

CREATE TABLE `_application` (
  `id_application` varchar(4) NOT NULL,
  `nm_application` varchar(120) NOT NULL,
  `nm_perusahaan` varchar(100) NOT NULL,
  `alamat` varchar(120) NOT NULL,
  `kel` varchar(120) NOT NULL,
  `kec` varchar(120) NOT NULL,
  `kab_kota` varchar(120) NOT NULL,
  `prov` varchar(120) NOT NULL,
  `no_telp` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `website` varchar(120) NOT NULL,
  `logo` varchar(100) NOT NULL,
  `favicon` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `_application`
--

INSERT INTO `_application` (`id_application`, `nm_application`, `nm_perusahaan`, `alamat`, `kel`, `kec`, `kab_kota`, `prov`, `no_telp`, `email`, `website`, `logo`, `favicon`) VALUES
('EYAB', 'Bakti Timah One System', 'Bakti Timah Medika', 'Jl. Jendral Sudirman No.51B', 'Taman Bunga', 'Gerunggang', 'Pangkalpinang', 'Bangka Belitung', '(0717) 9100844', 'pt@baktitimah.co.id', 'https://www.baktitimah.co.id', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `_company`
--

CREATE TABLE `_company` (
  `id_company` int NOT NULL,
  `nama_company` varchar(120) NOT NULL,
  `alamat` varchar(120) NOT NULL,
  `kel` varchar(120) NOT NULL,
  `kec` varchar(120) NOT NULL,
  `kab_kota` varchar(120) NOT NULL,
  `prov` varchar(120) NOT NULL,
  `no_telp` varchar(120) NOT NULL,
  `email_company` varchar(120) NOT NULL,
  `website` varchar(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `_company`
--

INSERT INTO `_company` (`id_company`, `nama_company`, `alamat`, `kel`, `kec`, `kab_kota`, `prov`, `no_telp`, `email_company`, `website`) VALUES
(1, 'PT Bakti Timah Medika', 'Jl. Jendral Sudirman No.51B', 'Taman Bunga', 'Gerunggang', 'Pangkalpinang', 'Bangka Belitung', '(0717) 9100844', 'pt@baktitimah.co.id', 'https://www.baktitimah.co.id/');

-- --------------------------------------------------------

--
-- Table structure for table `_setting_smtp_notif_email`
--

CREATE TABLE `_setting_smtp_notif_email` (
  `id_setting` int NOT NULL,
  `protocol` varchar(10) NOT NULL,
  `smtp_host` varchar(100) NOT NULL,
  `smtp_user` varchar(100) NOT NULL,
  `smtp_pass` varchar(100) NOT NULL,
  `smtp_port` int NOT NULL,
  `mailtype` varchar(10) NOT NULL,
  `charset` varchar(10) NOT NULL,
  `newline` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `_setting_smtp_notif_email`
--

INSERT INTO `_setting_smtp_notif_email` (`id_setting`, `protocol`, `smtp_host`, `smtp_user`, `smtp_pass`, `smtp_port`, `mailtype`, `charset`, `newline`) VALUES
(1, 'smtp', 'ssl://smtp.googlemail.com', 'mlghozy@gmail.com', 'dwsiemaijmaxotbm', 465, 'html', 'utf-8', '\\r\\n');

-- --------------------------------------------------------

--
-- Table structure for table `_user_access_menu`
--

CREATE TABLE `_user_access_menu` (
  `id` int NOT NULL,
  `role_id` int NOT NULL,
  `menu_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `_user_access_menu`
--

INSERT INTO `_user_access_menu` (`id`, `role_id`, `menu_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 5),
(10, 1, 10),
(12, 1, 12),
(13, 1, 13),
(15, 1, 15),
(16, 1, 16),
(17, 1, 17),
(21, 1, 21),
(22, 1, 22),
(23, 1, 23),
(66, 1, 25),
(68, 1, 9),
(69, 1, 6),
(70, 1, 7),
(71, 2, 1),
(72, 1, 27);

-- --------------------------------------------------------

--
-- Table structure for table `_user_menu`
--

CREATE TABLE `_user_menu` (
  `id` int NOT NULL,
  `title` varchar(52) NOT NULL,
  `url` varchar(50) NOT NULL,
  `ket` text NOT NULL,
  `icon` varchar(50) NOT NULL,
  `is_main_menu` int NOT NULL,
  `is_aktif` int NOT NULL,
  `no_urut` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `_user_menu`
--


INSERT INTO `_user_menu` (`id`, `title`, `url`, `ket`, `icon`, `is_main_menu`, `is_aktif`, `no_urut`) VALUES
(1, 'Dashboard', 'dashboard', 'Dashboard', 'fe-home', 0, 1, 1),
(2, 'System', '#', 'Pengaturan', 'fe-settings', 0, 1, 2),
(3, 'Menu', 'menu', 'Menu', 'fe-plus', 2, 1, 3),
(4, 'Hak Akses', 'role', 'Role', 'fe-plus', 2, 1, 4),
(5, 'User', 'user', 'User', 'fe-user', 0, 1, 5),
(6, 'Kepegawaian', '#', 'Master', 'fe-plus', 0, 1, 6),
(7, 'Pegawai', 'pegawai', 'Master', 'fe-user-plus', 6, 1, 7),
(8, 'Rekapitulasi', 'rekapitulasi', 'Rekapitulasi', 'fe-plus', 6, 1, 8),
(9, 'Master', '#', 'Pegawai', 'fe-plus', 0, 1, 9),
(10, 'Bank', 'bank', 'Master Pegawai', 'fe-plus', 9, 1, 10),
(11, 'Pengajuan Cuti', 'cuti', 'Cuti', 'fe-plus', 15, 1, 11),
(12, 'Berkas', 'berkas', 'Master Pegawai', 'fe-plus', 9, 1, 12),
(13, 'Pelatihan dan Diklat', 'penyelenggara_peldik', 'Master Pegawai', 'fe-plus', 9, 1, 13),
(14, 'Mapping Approval', 'mapping_approval', 'Mapping Approval', 'fe-plus', 9, 1, 14),
(15, 'Cuti', '#', 'Parent', 'fe-plus', 0, 1, 15),
(16, 'Approve Cuti', 'approve_cuti', 'Cuti', 'fe-plus', 15, 1, 16),
(17, 'Approve Izin', 'approve_izin', 'Izin', 'fe-plus', 18, 1, 17),
(19, 'Pengajuan Izin', 'izin', 'Izin', 'fe-plus', 18, 1, 19),
(21, 'Aplication', 'setting-app', 'System', 'fe-settings', 0, 0, 21),
(22, 'Profile', 'profile', 'Profile User', 'fe-plus', 0, 0, 22),
(23, 'Data Cuti', 'data_cuti', 'Data Cuti HC Policy', 'fe-plus', 15, 1, 0),
(25, 'Berkas Pendukung', 'berkas_pendukung', 'Berkas Pendukung', 'fe-plus', 0, 1, 23),
(27, 'Purchase Request', 'purchase_request', 'Parent', 'fe-home', 0, 1, 0),
(28, 'Daftar Vendor', 'daftar_vendor', 'Manajemen Vendor', 'fe-users', 0, 1, 5.5);

-- --------------------------------------------------------

--
-- Table structure for table `_user_role`
--

CREATE TABLE `_user_role` (
  `id` int NOT NULL,
  `role` varchar(128) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `_user_role`
--

INSERT INTO `_user_role` (`id`, `role`) VALUES
(1, 'Super Administrator IT'),
(2, 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bank_list`
--
ALTER TABLE `bank_list`
  ADD PRIMARY KEY (`id_bank`);

--
-- Indexes for table `berkas_list`
--
ALTER TABLE `berkas_list`
  ADD PRIMARY KEY (`id_berkas`);

--
-- Indexes for table `berkas_pendukung`
--
ALTER TABLE `berkas_pendukung`
  ADD PRIMARY KEY (`id_berkas_pendukung`);

--
-- Indexes for table `cuti_approval`
--
ALTER TABLE `cuti_approval`
  ADD PRIMARY KEY (`id_cuti_app`);

--
-- Indexes for table `izin_approval`
--
ALTER TABLE `izin_approval`
  ADD PRIMARY KEY (`id_izin_app`);

--
-- Indexes for table `jenis_izin_list`
--
ALTER TABLE `jenis_izin_list`
  ADD PRIMARY KEY (`id_jenis_izin`);

--
-- Indexes for table `medis_list`
--
ALTER TABLE `medis_list`
  ADD PRIMARY KEY (`id_medis`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indexes for table `pegawai_approval`
--
ALTER TABLE `pegawai_approval`
  ADD PRIMARY KEY (`id_pegawai_approval`);

--
-- Indexes for table `pegawai_cuti`
--
ALTER TABLE `pegawai_cuti`
  ADD PRIMARY KEY (`id_pegawai_cuti`);

--
-- Indexes for table `pegawai_izin`
--
ALTER TABLE `pegawai_izin`
  ADD PRIMARY KEY (`id_pegawai_izin`);

--
-- Indexes for table `pegawai_jjg_pddk`
--
ALTER TABLE `pegawai_jjg_pddk`
  ADD PRIMARY KEY (`id_pegawai_jjg_pddk`);

--
-- Indexes for table `pegawai_keluarga`
--
ALTER TABLE `pegawai_keluarga`
  ADD PRIMARY KEY (`id_pegawai_keluarga`);

--
-- Indexes for table `pegawai_peldik`
--
ALTER TABLE `pegawai_peldik`
  ADD PRIMARY KEY (`id_pegawai_peldik`);

--
-- Indexes for table `pegawai_penempatan`
--
ALTER TABLE `pegawai_penempatan`
  ADD PRIMARY KEY (`id_pengawai_penempatan`);

--
-- Indexes for table `pegawai_tanggungan`
--
ALTER TABLE `pegawai_tanggungan`
  ADD PRIMARY KEY (`id_tanggungan`);

--
-- Indexes for table `pengajuan_pembelian_non_investasi`
--
ALTER TABLE `pengajuan_pembelian_non_investasi`
  ADD PRIMARY KEY (`id_pengajuan_pembelian_non_investasi`) USING BTREE;

--
-- Indexes for table `pengajuan_pembelian_non_investasi_item`
--
ALTER TABLE `pengajuan_pembelian_non_investasi_item`
  ADD PRIMARY KEY (`id_pengajuan_pembelian_non_investasi_item`) USING BTREE;

--
-- Indexes for table `pengajuan_pembelian_non_investasi_rekan`
--
ALTER TABLE `pengajuan_pembelian_non_investasi_rekan`
  ADD PRIMARY KEY (`id_rekanan`);

--
-- Indexes for table `penyelenggara_peldik_list`
--
ALTER TABLE `penyelenggara_peldik_list`
  ADD PRIMARY KEY (`id_penyelenggara_peldik_list`);

--
-- Indexes for table `unit_bisnis`
--
ALTER TABLE `unit_bisnis`
  ADD PRIMARY KEY (`id_unit_bisnis`);

--
-- Indexes for table `unit_kerja`
--
ALTER TABLE `unit_kerja`
  ADD PRIMARY KEY (`id_unit_kerja`);

--
-- Indexes for table `unit_kerja_sub`
--
ALTER TABLE `unit_kerja_sub`
  ADD PRIMARY KEY (`id_unit_kerja_sub`);

--
-- Indexes for table `unit_level`
--
ALTER TABLE `unit_level`
  ADD PRIMARY KEY (`id_unit_level`);

--
-- Indexes for table `unit_lokasi`
--
ALTER TABLE `unit_lokasi`
  ADD PRIMARY KEY (`id_unit_lokasi`);

--
-- Indexes for table `unit_organisasi`
--
ALTER TABLE `unit_organisasi`
  ADD PRIMARY KEY (`id_unit_organisasi`);

--
-- Indexes for table `unit_usaha`
--
ALTER TABLE `unit_usaha`
  ADD PRIMARY KEY (`id_unit_usaha`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `_setting_smtp_notif_email`
--
ALTER TABLE `_setting_smtp_notif_email`
  ADD PRIMARY KEY (`id_setting`);

--
-- Indexes for table `_user_access_menu`
--
ALTER TABLE `_user_access_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `_user_menu`
--
ALTER TABLE `_user_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `_user_role`
--
ALTER TABLE `_user_role`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pegawai_peldik`
--
ALTER TABLE `pegawai_peldik`
  MODIFY `id_pegawai_peldik` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `_setting_smtp_notif_email`
--
ALTER TABLE `_setting_smtp_notif_email`
  MODIFY `id_setting` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `_user_access_menu`
--
ALTER TABLE `_user_access_menu`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `_user_menu`
--
ALTER TABLE `_user_menu`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `_user_role`
--
ALTER TABLE `_user_role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
