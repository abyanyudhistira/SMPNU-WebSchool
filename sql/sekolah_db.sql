-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 09:32 AM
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
-- Database: `sekolah_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `created_at`) VALUES
(1, 'HARI SANTRI NASIONAL 2023', 'Santri adalah sebutan bagi siapapun yang mempunyai semangat tinggi di dalam mencari ilmu agama...', 'upacara.png', '2025-02-11 02:35:26'),
(5, 'PEMBACAAN SURAT YASIN DAN TAHLIL', 'Dengan segala kerendahan hati, marilah kita bersama-sama memohon rahmat dan ridho Allah SWT dalam pembacaan Surat Yasin dan Tahlil ini. Semoga segala doa dan amalan yang kita panjatkan diterima oleh Allah SWT dan menjadi amal kebaikan bagi kita semua.\r\n\r\nSurat Yasin\r\nMarilah kita mulai dengan pembacaan Surat Yasin. Bagi yang hadir, mari kita bersama-sama membacanya dengan khusyuk, memohon agar segala doa kita dikabulkan dan mendapatkan keberkahan dari Allah SWT.\r\n\r\nTahlil\r\nSetelah pembacaan Surat Yasin, kita akan melanjutkan dengan Tahlil. Marilah kita ikuti dengan penuh keikhlasan, mendoakan keselamatan, ketenangan, dan kesejahteraan bagi kita semua serta bagi keluarga dan saudara-saudara kita yang telah lebih dahulu mendahului kita.\r\n\r\nAllahumma shalli ‘ala sayyidina Muhammad wa \'ala ali sayyidina Muhammad.', 'berita2.jpg', '2025-02-19 01:27:50'),
(7, 'PENANAMAN KARAKTER SEJAK DINI MELALUI BERJAMAAH', 'Penanaman karakter pada anak sejak dini merupakan langkah penting dalam membentuk pribadi yang baik dan bertanggung jawab. Salah satu cara efektif untuk menanamkan nilai-nilai karakter adalah melalui kegiatan berjamaah, yang tidak hanya membentuk kedisiplinan, tetapi juga menumbuhkan rasa kebersamaan, tanggung jawab, dan kepedulian terhadap orang lain.\r\n\r\nManfaat Berjamaah dalam Pembentukan Karakter Anak\r\nKegiatan berjamaah seperti salat berjamaah di sekolah atau di lingkungan rumah dapat memberikan banyak manfaat bagi anak. Beberapa manfaat tersebut antara lain:\r\n\r\nKedisiplinan: Dengan berjamaah, anak diajarkan untuk tepat waktu dan mengikuti aturan yang ada, yang penting dalam membentuk karakter disiplin.\r\nKebersamaan: Berjamaah melatih anak untuk merasakan kebersamaan dan kekompakan dengan orang lain.\r\nRasa Empati: Berjamaah mengajarkan anak untuk menghargai orang lain dan meningkatkan empati kepada sesama.\r\n\r\nCara Menerapkan Kegiatan Berjamaah Sejak Dini\r\nAda beberapa cara yang dapat dilakukan untuk menerapkan kegiatan berjamaah dalam kehidupan sehari-hari, di antaranya:\r\n\r\nMengajak anak untuk salat berjamaah bersama keluarga di rumah.\r\nMendorong anak untuk berpartisipasi dalam kegiatan-kegiatan keagamaan di sekolah atau lingkungan sekitar.\r\nMengajarkan nilai-nilai kejujuran, tanggung jawab, dan saling menghargai dalam setiap kesempatan berjamaah.\r\n\r\nMelalui kegiatan berjamaah, anak-anak dapat tumbuh menjadi pribadi yang memiliki karakter baik, mampu beradaptasi, dan peduli terhadap lingkungan sekitarnya.\r\n\r\nPenanaman karakter sejak dini melalui kegiatan berjamaah adalah langkah kecil yang dapat memberikan dampak besar dalam kehidupan anak di masa depan.', 'berita3.jpg', '2025-02-19 07:44:40'),
(8, 'PENYERAHAN HADIAH OLEH BAPAK BUPATI', 'Kami memberikan hadiah kepada para murid berprestasi sebagai bentuk apresiasi dari kami.', 'piagam.png', '2025-02-20 01:44:39'),
(9, 'OUTING CLASS', 'Selamat datang di acara Outing Class! Kegiatan luar ruangan ini bertujuan untuk mempererat kebersamaan dan meningkatkan pengalaman belajar kita. Jangan lupa untuk:\r\n- Membawa perlengkapan yang diperlukan (seperti topi, sunblock, dan air minum).\r\n- Menjaga kebersihan lingkungan sekitar.\r\n- Berinteraksi dengan teman-teman baru dan menikmati kegiatan di luar kelas.\r\n\r\nSemoga outing ini membawa pengalaman yang menyenangkan dan bermanfaat!', 'berita(5).jpg', '2025-02-21 00:05:30');

-- --------------------------------------------------------

--
-- Table structure for table `ekstrakurikuler`
--

CREATE TABLE `ekstrakurikuler` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ekstrakurikuler`
--

INSERT INTO `ekstrakurikuler` (`id`, `nama`, `gambar`) VALUES
(13, 'Futsal', '../images/esk (2).png'),
(14, 'Keputrian', '../images/esk (4).png'),
(15, 'Basket', '../images/gedung-sekolah-lama-2-10.png'),
(16, 'Al-Banjari', '../images/esk (6).png'),
(17, 'Marching Band', '../images/esk (5).png'),
(18, 'Pramuka', '../images/esk (3).png');

-- --------------------------------------------------------

--
-- Table structure for table `kepala_sekolah`
--

CREATE TABLE `kepala_sekolah` (
  `id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `nomor_urut` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `periode` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kepala_sekolah`
--

INSERT INTO `kepala_sekolah` (`id`, `image`, `nomor_urut`, `nama`, `periode`) VALUES
(16, 'kepsek1baru.png', 1, 'K.H. ABDUL MUCHID MUZADI', '1963-1965'),
(17, 'kepsek2baru.png', 2, 'MUHAMMAD MARCHUM', '1965-1989'),
(18, 'kepsek4baru.png', 4, 'ABD. ROSYID SYAHID', '1994-2003'),
(19, 'kepsek3baru.png', 3, 'MUHAMMAD RIFA\'I', '1989-1994'),
(20, 'kepsek5baru.png', 5, 'ACHMAD ISOM', '2003-2005'),
(21, 'kepsek6baru.png', 6, 'H. MAHMUDI S.Pd', '2005-2021'),
(22, 'kepsek7baru.png', 7, 'NURUL ULUM S.Pdl', '2021-SEKARANG'),
(23, 'jota.png', 8, 'Abyan Alif Yudhistira', '2012-2017');

-- --------------------------------------------------------

--
-- Table structure for table `organisasi_sekolah`
--

CREATE TABLE `organisasi_sekolah` (
  `id` int(11) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `nama_guru` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organisasi_sekolah`
--

INSERT INTO `organisasi_sekolah` (`id`, `jabatan`, `nama_guru`) VALUES
(1, 'Kepala Sekolah', 'NURUL ULUM S.PdI'),
(2, 'Komite Sekolah', 'Drs. BISRI'),
(3, 'Wakil Kepala Sekolah', 'Hj. ERNA FARIDHATUL ULFAH, M. Si'),
(4, 'Kepala Tata Usaha', 'NURUL ULUM, S. PdI'),
(5, 'Bendahara', 'LAILATUL HUSNIYAH'),
(6, 'Sarana Prasarana', 'DIKI ARIFULLOH, S. Pd'),
(7, 'Kesiswaan', 'NUR ZUHROTUL WARDAH, S. Pd'),
(8, 'Kurikulum', 'SULIPAN, S. Pd'),
(9, 'Humas', 'MUHAMMAD HASYIM, S. Pd.SH'),
(10, 'Bimbingan Konseling', 'AGUS KUSWANTORO, S. Pd'),
(11, 'Pembina Osis', 'ENDANG ISTIKHOMAH, S. Pd'),
(14, 'Satpam', 'BUDIONO');

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prestasi`
--

INSERT INTO `prestasi` (`id`, `judul`, `description`, `image`, `created_at`) VALUES
(2, 'Abyan', 'as', 'berita3.jpg', '2025-02-12 07:18:43'),
(4, 'PENANAMAN KARAKTER SEJAK DINI MELALUI BERJAMAAH', 'wa', 'muasis.jpg', '2025-02-19 07:37:45'),
(5, 'PEMBACAAN SURAT YASIN DAN TAHLIL', 'sde', 'kepsek6.png', '2025-02-19 07:39:04'),
(6, 'epro', 'aqwqdw', 'silat.png', '2025-02-19 07:39:18'),
(7, 'awedqw', 'feA', 'esk (4).png', '2025-02-19 07:39:35'),
(8, 'Mantap', 'adw', 'labkom.png', '2025-02-19 07:39:45');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal_submit` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id`, `nama`, `email`, `pesan`, `tanggal_submit`) VALUES
(1, 'Zakhi Alfrizal', 'ea@gmail.com', 'mantap', '2025-02-12 14:24:03'),
(2, 'Abyan Alif Yudhistira', 'yannbndtc@gmail.com', 'Mantap\r\n', '2025-02-21 01:07:45');

-- --------------------------------------------------------

--
-- Table structure for table `sarpras`
--

CREATE TABLE `sarpras` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sarpras`
--

INSERT INTO `sarpras` (`id`, `nama`, `description`, `image`) VALUES
(1, 'Laboratorium Sains', 'Laboratorium berstandar nasional yang dirancang untuk mendukung pelajaran sains modern dan eksperimental.', 'labipa.png'),
(2, 'Laboratorium Komputer', 'Pusat pembelajaran digital yang dilengkapi teknologi terkini untuk mengembangkan keterampilan.', 'labkom.png'),
(3, 'Perpustakaan', 'Perpustakaan modern yang menggabungkan koleksi fisik dan digital untuk mendukung pembelajaran.', 'perpus.png'),
(4, 'Masjid Al-Amin', 'Pusat ibadah dan pembinaan karakter yang dilengkapi fasilitas modern untuk kegiatan keagamaan.', 'masjid.png'),
(5, 'Lapangan Serbaguna', 'Ruangan yang dirancang untuk pengembangan bakat seni siswa dengan berbagai fasilitas kreatif.', 'parkir.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` enum('Admin','Kepala Sekolah','Wakil Kepala Sekolah','Staff TU','Guru') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_approved` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `first_name`, `last_name`, `email`, `username`, `password`, `position`, `created_at`, `is_approved`) VALUES
(1, 'Abyan', 'Yudhistiraa', 'abyan@gmail.com', 'AbyanY', '123', 'Kepala Sekolah', '2025-02-10 00:56:37', 1),
(6, 'Alpis', 'Tuasalomony', 'ea@gmail.com', 'AlpisT', '123', 'Wakil Kepala Sekolah', '2025-02-18 07:09:59', 1),
(11, 'Lukman', 'Maulana', 'eboa@gmail.com', 'LukmanM', '1234', 'Guru', '2025-02-18 15:16:36', 1);

-- --------------------------------------------------------

--
-- Table structure for table `wali_kelas`
--

CREATE TABLE `wali_kelas` (
  `id` int(11) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `nama_guru` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wali_kelas`
--

INSERT INTO `wali_kelas` (`id`, `kelas`, `nama_guru`) VALUES
(1, '7A', 'ENDANG ISTIKHOMAH, S. Pd'),
(2, '7B', 'YOHANA DEVI WARDANI, S. Pd'),
(3, '7C', 'Dra. DWI KORDIAH HURRIYAH, S. Pd'),
(4, '7D', 'HAIKAL JADID, S. Pd'),
(5, '8A', 'Dra. SULIANAH'),
(6, '8B', 'ACH. NASICH SANTOSO'),
(7, '8C', 'BAMBANG SETYO CAHYONO, S. Pd'),
(8, '9A', 'Dra. MASLUKHAH'),
(9, '9B', 'LAILATUL YUNAIFIAH, S. Ag'),
(10, '9C', 'FITRIYAH ADHI UTAMA, S. Pd'),
(11, '9D', 'YONO, S. Pd');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kepala_sekolah`
--
ALTER TABLE `kepala_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organisasi_sekolah`
--
ALTER TABLE `organisasi_sekolah`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sarpras`
--
ALTER TABLE `sarpras`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `ekstrakurikuler`
--
ALTER TABLE `ekstrakurikuler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kepala_sekolah`
--
ALTER TABLE `kepala_sekolah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `organisasi_sekolah`
--
ALTER TABLE `organisasi_sekolah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sarpras`
--
ALTER TABLE `sarpras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wali_kelas`
--
ALTER TABLE `wali_kelas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
