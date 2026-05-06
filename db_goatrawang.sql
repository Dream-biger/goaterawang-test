-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 18, 2025 at 12:54 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_goatrawang`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_fasilitas`
--

CREATE TABLE `tb_fasilitas` (
  `id_fas` int NOT NULL,
  `nama_fas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` varchar(1000) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `logo_fas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gambar_fas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_fasilitas`
--

INSERT INTO `tb_fasilitas` (`id_fas`, `nama_fas`, `deskripsi`, `logo_fas`, `gambar_fas`) VALUES
(11, 'Mushola', 'Tempat beribadah untuk umat muslim', 'moon-stars-fill.svg', '1cc50be0-8e7d-4ac7-ad60-7de41015537f.jpg'),
(12, 'Pendopo', 'Aula Pendopo yang luas yang dapat digunakan untuk berbagai kegiatan', '../uploads/buildings-fill.svg', '../uploads/852eede7-7030-4ade-956c-a1210dcdfbe4.jpg'),
(13, 'Tempat Parkir', 'Tempat parkir motor , mobil, bus yang luas', 'car-front-fill.svg', '1e29ac4b-475e-4053-9856-7fdc8e799468.jpg'),
(14, 'Toilet', 'Kami menyediakan fasilitas toilet umum yang bersih, nyaman, dan ramah lingkungan untuk memastikan kenyamanan Anda selama berwisata', 'badge-wc.svg', 'IMG-20250306-WA0052.jpg'),
(15, 'Wahana ATV', 'Bagi pengunjung yang mencari pengalaman petualangan, tersedia wahana ATV yang menawarkan sensasi berkendara di medan yang menantang. Fasilitas ini mencakup penyewaan ATV dengan Harga Sewa Rp. 25.000/ATV.', 'car-front-fill.svg', 'WhatsApp Image 2025-01-17 at 10.34.01 (1).jpeg'),
(16, 'Cafe Dago', 'Kami Menyediakan Cafe di Dalam Goa Terawang yang menyediakan berbagai menu pilihan dengan menikmati keindahan Goa', 'cup-straw.svg', 'WhatsApp Image 2025-01-17 at 09.58.37.jpeg'),
(17, 'Wahana Kolam Kece', 'Bagi pengunjung yang mencari pengalaman petualangan, tersedia wahana ATV yang menawarkan sensasi berkendara di medan yang menantang. Fasilitas ini mencakup penyewaan ATV dengan Harga Sewa Rp. 25.000/ATV.', 'camera.svg', 'e0c1dcad-32ec-42f2-a8e1-deffda7b1f3d.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_galeri`
--

CREATE TABLE `tb_galeri` (
  `id_galeri` int NOT NULL,
  `nama_galeri` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gambar_galeri` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_galeri`
--

INSERT INTO `tb_galeri` (`id_galeri`, `nama_galeri`, `deskripsi`, `gambar_galeri`) VALUES
(1, 'Goa Terawang 5', 'Spot Foto Goa Terawang 5', '5ada4c13-752d-4a2f-99f4-4e05293d8b03.jpg'),
(2, 'Cafe Dago', 'Cafe Dalam Goa Terawang', '../uploads/ac880d8e-a83c-4538-ab16-64719f9e0504.jpg'),
(5, 'RAPAT DAGO', 'Rapat Peresmian dalam Goa', 'WhatsApp Image 2025-01-11 at 13.22.14.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_login`
--

CREATE TABLE `tb_login` (
  `id_user` int NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_login`
--

INSERT INTO `tb_login` (`id_user`, `username`, `password`) VALUES
(2, 'Admin123', 'admin1234');

-- --------------------------------------------------------

--
-- Table structure for table `tb_paketwisata`
--

CREATE TABLE `tb_paketwisata` (
  `id_paket` int NOT NULL,
  `nama_paket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `fasilitas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi_paket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `harga_paket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `foto_paket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_paketwisata`
--

INSERT INTO `tb_paketwisata` (`id_paket`, `nama_paket`, `fasilitas`, `deskripsi_paket`, `harga_paket`, `foto_paket`) VALUES
(1, 'PAKET MEETING DAGO', 'Aula Goa Terawang 4 (Kapasitas 500 org), Tiket Masuk, Free Parkir, Sound Portable, Minum dan Makan 1x, Snack 1x, Air Mineral 1x, Dokumentasi, Banner Ukuran 3x1, Asuransi', 'Paket Meeting di Dalam Goa, Paket ini merupakan paket Meeting didalam Aula Goa Terawang. Minimal Pembelian Paket 30 Pax', 'Rp. 107.250', '../uploads/WhatsApp Image 2025-01-11 at 13.22.17 (1).jpeg'),
(5, 'PAKET FUN GAMES PELAJAR', 'Maximal 500 org,Tempat, Tiket Masuk, Free Parkir, Peralatan Fun Games + Trainer, Sound Portable, 3 Permainan, Makan & Minum 1x, Snack 1x, Air Mineral 1x, Dokumentasi, Banner 3x1, Asuransi, Dorprize, Waktu -+ 3 jam', 'Paket yang disediakan untuk pelajar dengan berbagai permainan dan wisata alam. MINIMAL PEMBELIAN 20 PAX', ' Rp 128.700', 'WhatsApp Image 2025-01-11 at 17.44.04.jpeg'),
(6, 'Paket SENAM', 'Maximal 500 org,Tiket Masuk, Free Parkir, Tempat Senam, Explore Goa Terawang, Makan & Minum 1x, Air Mineral, Panggung, Sound, Max -+3jam', 'Paket ini disediakan untuk kegiatan senam di area wisata Goa Terawang Ecopark. MINIMAL PEMBELIAN 30 PAX', 'Rp 124.150', 'senam.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_saran`
--

CREATE TABLE `tb_saran` (
  `id_saran` int NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pesan` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` datetime NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_saran`
--

INSERT INTO `tb_saran` (`id_saran`, `nama`, `pesan`, `tanggal`, `email`, `gambar`) VALUES
(9, 'ROSVIKA DWI UMANSITI', 'tempatnya bersih, ada atv dan juga rainbow slide', '2025-05-02 07:05:38', '202251120@std.umk.ac.id', '68146ec27f292.jpeg'),
(10, 'Mamo', 'tempatnya bersih, ada atv dan juga rainbow slide, cafe goanya bagus, pelayanannya ramah', '2025-05-02 11:51:07', 'hellomyprennnn@gmail.com', '6814b1abac8fc.jpeg,6814b1abad069.jpeg,6814b1abad74a.jpeg'),
(11, 'Vika Dwi ', 'tempatnya bersih, ada atv dan juga rainbow slide, cafe goanya bagus, pelayanannya ramah', '2025-05-03 01:45:22', 'helloooo@gmail.com', '681575328dd27.jpeg,681575328e914.jpeg,681575328f650.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_fasilitas`
--
ALTER TABLE `tb_fasilitas`
  ADD PRIMARY KEY (`id_fas`);

--
-- Indexes for table `tb_galeri`
--
ALTER TABLE `tb_galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indexes for table `tb_login`
--
ALTER TABLE `tb_login`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `tb_paketwisata`
--
ALTER TABLE `tb_paketwisata`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indexes for table `tb_saran`
--
ALTER TABLE `tb_saran`
  ADD PRIMARY KEY (`id_saran`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_fasilitas`
--
ALTER TABLE `tb_fasilitas`
  MODIFY `id_fas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tb_galeri`
--
ALTER TABLE `tb_galeri`
  MODIFY `id_galeri` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_login`
--
ALTER TABLE `tb_login`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_paketwisata`
--
ALTER TABLE `tb_paketwisata`
  MODIFY `id_paket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_saran`
--
ALTER TABLE `tb_saran`
  MODIFY `id_saran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
