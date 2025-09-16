-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 29, 2025 at 09:39 AM
-- Server version: 10.11.10-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u988309727_cutiumc`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`u988309727_usercuti`@`127.0.0.1` PROCEDURE `GetEmployeeLeaveBalance` (IN `emp_nip` VARCHAR(10))   BEGIN
    DECLARE initial_balance INT DEFAULT 0;
    DECLARE used_balance INT DEFAULT 0;
    
    SELECT sisacuti INTO initial_balance 
    FROM employee WHERE nip = emp_nip;
    
    SELECT COALESCE(SUM(waktuijin), 0) INTO used_balance
    FROM izin 
    WHERE nip = emp_nip 
    AND isapprove = 1 
    AND cuti = 1
    AND tanggalizin >= (SELECT awal FROM periode ORDER BY id DESC LIMIT 1)
    AND tanggalizin <= (SELECT akhir FROM periode ORDER BY id DESC LIMIT 1);
    
    SELECT 
        initial_balance,
        used_balance,
        (initial_balance - used_balance) as current_balance,
        FLOOR((initial_balance - used_balance) / (8 * 60)) as days,
        FLOOR(((initial_balance - used_balance) % (8 * 60)) / 60) as hours,
        ((initial_balance - used_balance) % 60) as minutes;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `approval`
--

CREATE TABLE `approval` (
  `id` int(10) NOT NULL,
  `nip` varchar(10) NOT NULL,
  `approvedby1` varchar(10) NOT NULL,
  `approvedby2` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `approval`
--

CREATE TABLE `employee` (
  `username` varchar(10) NOT NULL,
  `password` varchar(50) NOT NULL,
  `nip` varchar(10) NOT NULL,
  `namalengkap` varchar(50) NOT NULL,
  `posisi` varchar(70) NOT NULL,
  `departemen` varchar(100) NOT NULL,
  `priviledge` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0:staff; 1:supervisor; 2:hrd; 3:admin',
  `status` enum('dosen','dosen_jabatan','tendik') NOT NULL DEFAULT 'tendik' COMMENT 'Status pegawai: dosen, dosen dengan jabatan, atau tenaga kependidikan',
  `linkfoto` varchar(50) NOT NULL,
  `tanggalmasuk` date NOT NULL,
  `email` varchar(50) NOT NULL,
  `sisacuti` int(11) NOT NULL COMMENT 'menit',
  `pass2` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `employee`
--

CREATE TABLE `izin` (
  `id` int(11) NOT NULL,
  `nip` varchar(8) NOT NULL,
  `tanggalpengajuan` date NOT NULL,
  `tanggalizin` date NOT NULL,
  `jamawal` time NOT NULL,
  `jamakhir` time NOT NULL,
  `keterangan` varchar(200) NOT NULL,
  `isapprove` int(11) NOT NULL COMMENT '0:waiting; 1:approved; 2:disapproved, 3: deleted''',
  `approvedby` varchar(8) NOT NULL,
  `tglapprove` date DEFAULT NULL,
  `linksurattugas` varchar(100) NOT NULL,
  `cuti` tinyint(1) NOT NULL DEFAULT 0,
  `jenis` int(11) NOT NULL COMMENT '1:tugas; 2:terlambat; 3:absen; 4:umum; 5:khusus; 6:izin cuti habis',
  `waktuijin` int(11) NOT NULL,
  `kategori_cuti` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `izin`
--

CREATE TABLE `maintenance` (
  `idx` int(11) NOT NULL,
  `status` text NOT NULL,
  `heading` varchar(50) NOT NULL,
  `content` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `maintenance`
--

CREATE TABLE `periode` (
  `id` int(11) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  `awal` date NOT NULL,
  `akhir` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `periode`
--

CREATE TABLE `view_leave_summary` (
`nip` varchar(10)
,`namalengkap` varchar(50)
,`departemen` varchar(100)
,`initial_balance` int(11)
,`used_balance` decimal(32,0)
,`current_balance` decimal(33,0)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `approval`
--
ALTER TABLE `approval`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_approver1` (`approvedby1`),
  ADD KEY `idx_approver2` (`approvedby2`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `NIP` (`nip`),
  ADD KEY `idx_employee_status` (`status`),
  ADD KEY `idx_priviledge` (`priviledge`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `izin`
--
ALTER TABLE `izin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id` (`id`),
  ADD KEY `idx_nip_periode` (`nip`,`tanggalizin`),
  ADD KEY `idx_approval_status` (`isapprove`,`approvedby`),
  ADD KEY `idx_tanggal_jenis` (`tanggalizin`,`jenis`),
  ADD KEY `idx_cuti_status` (`cuti`,`isapprove`);

--
-- Indexes for table `maintenance`
--
ALTER TABLE `maintenance`
  ADD PRIMARY KEY (`idx`),
  ADD KEY `idx` (`idx`);

--
-- Indexes for table `periode`
--
ALTER TABLE `periode`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `approval`
--
ALTER TABLE `approval`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=316;

--
-- AUTO_INCREMENT for table `izin`
--
ALTER TABLE `izin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40655;

-- --------------------------------------------------------

--
-- Structure for view `view_leave_summary`
--
DROP TABLE IF EXISTS `view_leave_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`u988309727_usercuti`@`127.0.0.1` SQL SECURITY DEFINER VIEW `view_leave_summary`  AS SELECT `e`.`nip` AS `nip`, `e`.`namalengkap` AS `namalengkap`, `e`.`departemen` AS `departemen`, `e`.`sisacuti` AS `initial_balance`, coalesce(sum(case when `i`.`isapprove` = 1 and `i`.`cuti` = 1 then `i`.`waktuijin` else 0 end),0) AS `used_balance`, `e`.`sisacuti`- coalesce(sum(case when `i`.`isapprove` = 1 and `i`.`cuti` = 1 then `i`.`waktuijin` else 0 end),0) AS `current_balance` FROM (`employee` `e` left join `izin` `i` on(`e`.`nip` = `i`.`nip` and `i`.`tanggalizin` >= (select `periode`.`awal` from `periode` order by `periode`.`id` desc limit 1) and `i`.`tanggalizin` <= (select `periode`.`akhir` from `periode` order by `periode`.`id` desc limit 1))) GROUP BY `e`.`nip`, `e`.`namalengkap`, `e`.`departemen`, `e`.`sisacuti` ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
