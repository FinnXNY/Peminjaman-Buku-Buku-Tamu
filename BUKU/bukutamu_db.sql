-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 02:52 PM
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
-- Database: `bukutamu_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(15, 'admin', '$2y$10$xmQCq5tkJQG9TAPKPy4RO.3GTGSY5uindX6dMoHgSMBPCOEPzfu36');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `nama_peminjam` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `judul_buku` varchar(255) NOT NULL,
  `pengarang` varchar(100) NOT NULL,
  `tanggal_pinjam` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Dipinjam','Dikembalikan') DEFAULT 'Dipinjam',
  `tanggal_kembali` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `nama_peminjam`, `no_hp`, `judul_buku`, `pengarang`, `tanggal_pinjam`, `status`, `tanggal_kembali`) VALUES
(1, 'Budi Santoso', '081234567890', 'Laskar Pelangi', 'Andrea Hirata', '2026-04-23 02:15:00', 'Dikembalikan', NULL),
(2, 'Siti Aminah', '081298765432', 'Bumi Manusia', 'Pramoedya Ananta Toer', '2026-04-23 04:30:00', 'Dikembalikan', NULL),
(3, 'Dewi Lestari', '082155667788', 'Dasar Data Science', 'John Doe', '2026-04-24 01:45:00', 'Dikembalikan', NULL),
(4, 'Rizky Maulana', '081344556677', 'Tenggelamnya Kapal Van Der Wijck', 'Hamka', '2026-04-24 03:10:00', 'Dikembalikan', NULL),
(5, 'Fajar Nugroho', '081223344556', 'Negeri 5 Menara', 'A. Fuadi', '2026-04-25 02:00:00', 'Dipinjam', NULL),
(6, 'Fajar Nugroho', '081223344556', 'Ranah 3 Warna', 'A. Fuadi', '2026-04-25 02:00:10', 'Dipinjam', NULL),
(7, 'Andi Saputra', '081266778899', 'Computer Vision Python', 'Rinaldi Munir', '2026-04-26 03:30:00', 'Dikembalikan', NULL),
(8, 'Dinda Kartika', '082233445566', 'Hujan', 'Tere Liye', '2026-04-26 06:20:00', 'Dikembalikan', '2026-04-30 11:26:53'),
(9, 'Mila Nabila', '085311224455', 'Laut Bercerita', 'Leila S. Chudori', '2026-04-27 02:10:00', 'Dipinjam', NULL),
(10, 'Mila Nabila', '085311224455', 'Pulang', 'Leila S. Chudori', '2026-04-27 02:10:20', 'Dipinjam', NULL),
(11, 'Mila Nabila', '085311224455', 'Namaku Alam', 'Leila S. Chudori', '2026-04-27 02:10:40', 'Dikembalikan', '2026-04-30 14:44:28'),
(12, 'Rio Febrian', '085277889900', 'Dashboard Interaktif', 'Rosa A.S', '2026-04-28 01:50:00', 'Dikembalikan', '2026-04-30 11:49:19'),
(13, 'Toni Sucipto', '082211223344', 'Seni Bodo Amat', 'Mark Manson', '2026-04-28 07:10:00', 'Dikembalikan', '2026-04-30 11:00:19'),
(14, 'Ahmad Dhani', '081355667788', 'Psychology of Money', 'Morgan Houselt', '2026-04-29 02:05:00', 'Dikembalikan', '2026-04-30 10:52:21'),
(15, 'Ahmad Dhani', '081355667788', 'Atomic Habits', 'James Clear', '2026-04-29 02:05:30', 'Dikembalikan', '2026-04-30 10:16:21'),
(16, 'Iwan Fals', '081922334455', 'Berdamai dengan Diri', 'Mutia', '2026-04-29 08:00:00', 'Dikembalikan', NULL),
(17, 'Siti Aminah', '082144556677', 'Maling kundang', 'joko', '2026-04-30 03:58:12', 'Dikembalikan', '2026-04-30 10:58:19'),
(18, 'Rina Permata', '09090909', 'Laskar Pelangi', 'Joko Anwar', '2026-04-30 04:09:55', 'Dikembalikan', '2026-04-30 11:10:01'),
(19, 'Ilham', '08966662727', 'Manusiawi ', 'Joko', '2026-04-30 07:47:28', 'Dipinjam', NULL),
(20, 'Ilham', '08966662727', 'Manusia berfikir ', 'Budi', '2026-04-30 07:47:28', 'Dikembalikan', '2026-04-30 14:47:46');

-- --------------------------------------------------------

--
-- Table structure for table `tamu`
--

CREATE TABLE `tamu` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL DEFAULT '',
  `pekerjaan` varchar(50) NOT NULL DEFAULT '',
  `pendidikan` varchar(20) NOT NULL DEFAULT '',
  `asal` varchar(100) NOT NULL,
  `alamat` varchar(255) NOT NULL DEFAULT '',
  `tujuan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tamu`
--

INSERT INTO `tamu` (`id`, `nama`, `jenis_kelamin`, `pekerjaan`, `pendidikan`, `asal`, `alamat`, `tujuan`, `tanggal`) VALUES
(47, 'Ahmad Pratama', 'Laki-laki', 'Mahasiswa', 'S1', 'Universitas Bengkulu', 'Jl. S. Parman No. 12, Kota Bengkulu', 'Penelitian Arsip', '2025-05-05 02:15:00'),
(48, 'Siti Aminah', 'Perempuan', 'Pelajar', 'SMA/SMK', 'SMAN 1 Kota Bengkulu', 'Jl. Suprapto No. 45, Bengkulu', 'Membaca Buku', '2025-05-05 03:30:00'),
(49, 'Budi Santoso', 'Laki-laki', 'Pegawai Negeri', 'S1', 'Dinas Pendidikan', 'Jl. Pembangunan No. 02', 'Konsultasi', '2025-05-12 07:00:00'),
(50, 'Dian Lestari', 'Perempuan', 'Mahasiswa', 'S1', 'IAIN Bengkulu', 'Perumahan Gading Cempaka', 'Tugas Sekolah', '2025-05-20 04:00:00'),
(51, 'Eko Wijaya', 'Laki-laki', 'Peneliti', 'S2', 'Arsip Nasional (ANRI)', 'Jakarta (Tamu Pusat)', 'Penelitian Arsip', '2025-06-10 01:45:00'),
(52, 'Fitri Utami', 'Perempuan', 'Guru', 'S1', 'SMPN 2 Bengkulu', 'Jl. Kuala Lempuing', 'Donasi Buku', '2025-06-25 06:20:00'),
(53, 'Gilang Ramadhan', 'Laki-laki', 'Mahasiswa', 'S1', 'UNIB', 'Jl. Unib Belakang', 'Peminjaman', '2025-07-08 03:00:00'),
(54, 'Hany Safitri', 'Perempuan', 'Mahasiswa', 'S1', 'UMB', 'Jl. Salak, Kota Bengkulu', 'Membaca Buku', '2025-07-15 02:30:00'),
(55, 'Irfan Hakim', 'Laki-laki', 'Wirausaha', 'SMA/SMK', 'Umum', 'Jl. Merapi No. 88', 'Membaca Buku', '2025-08-04 08:00:00'),
(56, 'Jelita Sari', 'Perempuan', 'Pelajar', 'SMA/SMK', 'SMKN 3 Bengkulu', 'Jl. Jenggalu', 'Tugas Sekolah', '2025-08-19 04:15:00'),
(57, 'Hendra Kurnia', 'Laki-laki', 'Dosen', 'S3', 'Universitas Dehasen', 'Jl. Tebeng', 'Penelitian Arsip', '2025-09-02 03:45:00'),
(58, 'Ani Rahayu', 'Perempuan', 'Pegawai Swasta', 'D3', 'Bank Bengkulu', 'Jl. Basuki Rahmat', 'Peminjaman', '2025-09-22 07:30:00'),
(59, 'Candra Kirana', 'Laki-laki', 'Mahasiswa', 'S1', 'IAIN Bengkulu', 'Pagar Dewa', 'Penelitian Arsip', '2025-10-06 02:00:00'),
(60, 'Dedi Mulyadi', 'Laki-laki', 'TNI/POLRI', 'SMA/SMK', 'Polres Bengkulu', 'Jl. Ahmad Yani', 'Membaca Buku', '2025-10-27 06:00:00'),
(61, 'Eka Putri', 'Perempuan', 'Mahasiswa', 'S1', 'UNIB', 'Rawa Makmur', 'Tugas Sekolah', '2025-11-10 03:20:00'),
(62, 'Fajar Shadiq', 'Laki-laki', 'Pelajar', 'SMA/SMK', 'SMAN 5 Bengkulu', 'Sido Mulyo', 'Membaca Buku', '2025-11-24 02:45:00'),
(63, 'Gita Gutawa', 'Perempuan', 'Peneliti', 'S2', 'Lembaga Budaya', 'Jl. Veteran', 'Penelitian Arsip', '2025-12-08 04:30:00'),
(64, 'Joko Susilo', 'Laki-laki', 'Pensiunan', 'S1', 'Umum', 'Jl. Timur Indah', 'Membaca Buku', '2025-12-22 07:15:00'),
(65, 'Kusuma Wardani', 'Perempuan', 'Pegawai Negeri', 'S1', 'Pemprov Bengkulu', 'Bentiring', 'Kunjungan Kerja', '2026-01-05 02:00:00'),
(66, 'Lutfi Aziz', 'Laki-laki', 'Mahasiswa', 'S1', 'UMB', 'Kampung Kelawi', 'Peminjaman', '2026-01-19 06:40:00'),
(67, 'Maya Sofa', 'Perempuan', 'Guru', 'S1', 'SDN 10 Bengkulu', 'Tanah Patah', 'Donasi Buku', '2026-02-03 03:00:00'),
(68, 'Nanda Pratama', 'Laki-laki', 'Pelajar', 'SMA/SMK', 'MAN 1 Bengkulu', 'Lingkar Barat', 'Tugas Sekolah', '2026-02-17 04:50:00'),
(69, 'Olivia Putri', 'Perempuan', 'Mahasiswa', 'S1', 'UNIB', 'Jl. Kalimantan', 'Penelitian Arsip', '2026-03-05 01:30:00'),
(70, 'Panji Gumilang', 'Laki-laki', 'Pegawai Swasta', 'S1', 'Telkom Bengkulu', 'Jl. Sukajadi', 'Membaca Buku', '2026-03-24 08:20:00'),
(71, 'Qori Ananda', 'Perempuan', 'Pelajar', 'SMA/SMK', 'SMAN 2 Bengkulu', 'Lempuing', 'Membaca Buku', '2026-04-07 03:10:00'),
(72, 'Rian Hidayat', 'Laki-laki', 'Mahasiswa', 'S1', 'IAIN Bengkulu', 'Jl. Raden Fatah', 'Peminjaman', '2026-04-21 07:00:00'),
(73, 'Siska Dewi', 'Perempuan', 'Mahasiswa', 'S1', 'UNIB', 'Rawa Makmur Permai', 'Penelitian Arsip', '2026-05-04 02:30:00'),
(74, 'Taufik Hidayat', 'Laki-laki', 'Umum', 'S1', 'Wiraswasta', 'Jl. Bali', 'Membaca Buku', '2026-05-11 04:00:00'),
(75, 'Reza Rahadian', 'Laki-Laki', 'Dosen', 'S2', 'UNIB', 'Jl. Unib Depan, Bengkulu', 'Penelitian Arsip', '2026-05-04 02:00:00'),
(76, 'Putri Indah', 'Perempuan', 'Mahasiswa', 'S1', 'IAIN Bengkulu', 'Pagar Dewa', 'Peminjaman', '2026-05-12 03:30:00'),
(77, 'Dimas Anggara', 'Laki-laki', 'Pelajar', 'SMA/SMK', 'SMAN 1 Kota Bengkulu', 'Jl. Suprapto', 'Membaca Buku', '2026-05-19 06:00:00'),
(79, 'Bayu Segara', 'Laki-laki', 'Mahasiswa', 'S1', 'UMB', 'Kampung Kelawi', 'Tugas Sekolah', '2026-04-06 02:45:00'),
(80, 'Winda Amalia', 'Perempuan', 'Guru', 'S1', 'SDN 05 Bengkulu', 'Tanah Patah', 'Donasi Buku', '2026-04-13 04:00:00'),
(81, 'Ferry Irawan', 'Laki-laki', 'Wirausaha', 'SMA/SMK', 'Umum', 'Jl. Bali No. 10', 'Membaca Buku', '2026-04-20 08:00:00'),
(82, 'Gita Permata', 'Perempuan', 'Mahasiswa', 'S1', 'UNIB', 'Rawa Makmur', 'Penelitian Arsip', '2026-04-27 03:20:00'),
(83, 'Hendra Wijaya', 'Laki-laki', 'Peneliti', 'S2', 'Lembaga Sejarah', 'Jl. Veteran', 'Penelitian Arsip', '2026-03-02 01:30:00'),
(84, 'Indah Kusuma', 'Perempuan', 'Pelajar', 'S1', 'SMKN 1 Bengkulu', 'Lingkar Barat', 'Membaca Buku', '2026-03-09 06:45:00'),
(85, 'Jaka Tarub', 'Laki-laki', 'Pegawai Swasta', 'D3', 'PT. Telkom', 'Jl. S. Parman', 'Peminjaman', '2026-03-16 07:00:00'),
(86, 'Kiki Amelia', 'Perempuan', 'Mahasiswa', 'S1', 'IAIN Bengkulu', 'Pagar Dewa', 'Tugas Sekolah', '2026-03-23 03:15:00'),
(87, 'Lutfi Hakim', 'Laki-laki', 'TNI/POLRI', 'SMA/SMK', 'Polda Bengkulu', 'Jl. Adam Malik', 'Membaca Buku', '2026-02-02 02:20:00'),
(88, 'Mila Karmila', 'Perempuan', 'Pegawai Negeri', 'S1', 'Pemkot Bengkulu', 'Kebun Kenanga', 'Kunjungan Kerja', '2026-02-09 04:30:00'),
(89, 'Nino Fernandez', 'Laki-laki', 'Mahasiswa', 'S1', 'UMB', 'Pasar Minggu', 'Peminjaman', '2026-02-16 06:10:00'),
(90, 'Ochi Rosdiana', 'Perempuan', 'Mahasiswa', 'S1', 'UNIB', 'Jl. Kalimantan', 'Penelitian Arsip', '2026-02-23 01:50:00'),
(91, 'Pandu Dewanata', 'Laki-laki', 'Mahasiswa', 'S1', 'Dehasen', 'Tebeng', 'Tugas Sekolah', '2026-01-05 03:00:00'),
(92, 'Qania Putri', 'Perempuan', 'Pelajar', 'SMA/SMK', 'SMAN 5 Bengkulu', 'Sido Mulyo', 'Membaca Buku', '2026-01-12 07:20:00'),
(93, 'Rendy Pangalila', 'Laki-laki', 'Wirausaha', 'S1', 'Umum', 'Jl. Gajah Mada', 'Donasi Buku', '2026-01-19 04:00:00'),
(94, 'Siska Lorensa', 'Perempuan', 'Guru', 'S1', 'SMPN 1 Bengkulu', 'Lempuing', 'Konsultasi', '2026-01-26 02:40:00'),
(95, 'Tegar Pratama', 'Laki-laki', 'Mahasiswa', 'S1', 'UNIB', 'Rawa Makmur', 'Penelitian Arsip', '2025-12-01 03:30:00'),
(96, 'Uli Auliani', 'Perempuan', 'Peneliti', 'S2', 'Arsip Daerah', 'Jl. pembangunan', 'Penelitian Arsip', '2025-12-08 06:00:00'),
(97, 'Vino Bastian', 'Laki-laki', 'Pegawai Swasta', 'S1', 'Bank Mandiri', 'Tanah Patah', 'Membaca Buku', '2025-12-15 08:15:00'),
(98, 'Wulan Guritno', 'Perempuan', 'Mahasiswa', 'S1', 'IAIN Bengkulu', 'Pagar Dewa', 'Peminjaman', '2025-12-22 02:00:00'),
(99, 'Xavi Hernandez', 'Laki-laki', 'Pelajar', 'SMA/SMK', 'SMKN 2 Bengkulu', 'Lingkar Timur', 'Tugas Sekolah', '2025-11-03 04:20:00'),
(100, 'Yulia Baltschun', 'Perempuan', 'Wirausaha', 'D3', 'Umum', 'Jl. Salak', 'Membaca Buku', '2025-11-10 07:40:00'),
(101, 'Zaky Mirza', 'Laki-laki', 'Mahasiswa', 'S1', 'UMB', 'Kampung Kelawi', 'Penelitian Arsip', '2025-11-17 03:00:00'),
(102, 'Zaskia Gotik', 'Perempuan', 'Pelajar', 'SMA/SMK', 'SMAN 2 Bengkulu', 'Lempuing', 'Membaca Buku', '2025-11-24 06:30:00'),
(103, 'Apip', 'Laki-laki', 'Guru', 'S1', 'Dehasen', 'Bengkulu', 'Peminjaman', '2026-05-02 06:31:35'),
(104, 'Putri Indah', 'Laki-laki', 'Mahasiswa', 'S1', 'UNIB', 'Bengkulu', 'Membaca Buku', '2026-05-02 07:03:29'),
(105, 'Kurniawan', 'Laki-laki', 'Pegawai Swasta', 'SMP', 'a', 'aa', 'Studi Banding', '2026-05-02 10:53:16'),
(106, 'Kurniawan', 'Laki-laki', 'Pegawai Swasta', 'SMP', 'as', 'Bengkulu', 'Membaca Buku', '2026-05-02 10:58:16'),
(107, 'Kurniawan', 'Laki-laki', 'Pegawai Negeri', 'SMP', 'IAIN Bengkulu', 'Bengkulu', 'Membaca Buku', '2026-05-02 11:10:17'),
(108, 'Ahmad daroli', 'Laki-laki', 'Pelajar', 'SD', 'Dehasen', 'Bengkulu', 'Membaca Buku', '2026-05-02 11:16:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tamu`
--
ALTER TABLE `tamu`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tamu`
--
ALTER TABLE `tamu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
