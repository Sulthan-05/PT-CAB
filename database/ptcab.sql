-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 29, 2026 at 06:42 AM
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
-- Database: `ptcab`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota_struktur`
--

CREATE TABLE `anggota_struktur` (
  `id_anggota` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `id_atasan` int DEFAULT NULL,
  `divisi` varchar(100) DEFAULT NULL,
  `level` tinyint NOT NULL DEFAULT '1',
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `urutan` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggota_struktur`
--

INSERT INTO `anggota_struktur` (`id_anggota`, `nama`, `jabatan`, `id_atasan`, `divisi`, `level`, `foto`, `deskripsi`, `urutan`) VALUES
(1, 'Cahyo', 'Direktur Utama', NULL, 'Direksi', 1, 'e28174ae05343fda0057fdb1f7899810.jpg', 'Menempuh pendidikan S.S juga telah menyelami bidangpenggeloaan pangan yang menjamin pengaruh pesat.', 0);

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas`
--

CREATE TABLE `fasilitas` (
  `id_fasilitas` int NOT NULL,
  `nama_fasilitas` varchar(255) NOT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `fasilitas`
--

INSERT INTO `fasilitas` (`id_fasilitas`, `nama_fasilitas`, `deskripsi`, `foto`, `kategori`) VALUES
(1, 'Ruang Tunggu Tamu', 'area khusus kantor yang disediakan untuk menyambut, menerima, dan memberikan kenyamanan bagi pengunjung sebelum mereka bertemu dengan staf atau pimpinan terkait.', '5047c005b20442848261d6b8790d8f88.jpeg', 'Umum'),
(2, 'Pecah Beras', 'unit kerja atau bagian khusus dalam pabrik penggilingan padi dan pengolahan beras yang berfungsi untuk mengupas kulit gabah (sekam) menjadi beras pecah kulit (brown rice), serta mengelola pemisahan butir beras utuh dari beras patah (menir atau broken rice).', '2b4a9e734d0e13a1ce0457ec55eb07b2.jpeg', 'Supplier'),
(3, 'Area Produksi', 'kjhgf', 'c4765e6baf50a0e1fe8af2fa4de788a6.jpeg', 'Umum');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` bigint UNSIGNED NOT NULL,
  `judul` varchar(150) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text,
  `kategori` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `informasi`
--

CREATE TABLE `informasi` (
  `id_informasi` int NOT NULL,
  `judul` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `kategori` enum('Event','Lowongan Kerja','Informasi Perusahaan') NOT NULL,
  `ringkasan` text NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `lokasi` varchar(200) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('Draft','Terbit') NOT NULL DEFAULT 'Draft',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `informasi`
--

INSERT INTO `informasi` (`id_informasi`, `judul`, `slug`, `kategori`, `ringkasan`, `isi`, `gambar`, `lokasi`, `tanggal_mulai`, `tanggal_selesai`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Lowongan Sebagai Customer Service', 'lowongan-sebagai-customer-service', 'Lowongan Kerja', 'Dibutuhkan sebuah tenaga untuk sebagai operator dan sebagai pelayan untuk pengguna.', 'untuk info lebih lengkap hubungi pihak PT CAB sesuai informasi yang tertera.', '6f73484d116df4423c7d62d06bbcf5d5.jpg', 'Karanganyar', '2026-11-26', '2026-12-26', 'Terbit', '2026-11-26 19:14:35', '2026-11-26 19:38:16');

-- --------------------------------------------------------

--
-- Table structure for table `jam_operasional`
--

CREATE TABLE `jam_operasional` (
  `id_jam` int NOT NULL,
  `hari_enum` enum('senin','selasa','rabu','kamis','jumat','sabtu') NOT NULL,
  `jam_buka` time DEFAULT NULL,
  `jam_tutup` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `slogan` varchar(120) DEFAULT NULL,
  `deskripsi` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `slogan`, `deskripsi`) VALUES
(28, 'Beras Permium', NULL, NULL),
(29, 'Beras Poles', NULL, NULL),
(30, 'Beras Aromatik', NULL, NULL),
(31, 'Beras Bengawan', NULL, NULL),
(32, 'Beras Laminasi', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id_kontak` int NOT NULL,
  `nama_platform` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_akun` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `informasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ikon` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kontak`
--

INSERT INTO `kontak` (`id_kontak`, `nama_platform`, `nama_akun`, `informasi`, `url`, `ikon`, `status`) VALUES
(1, 'WhatsApp', '+62 812-2908-0618', 'Hubungi kami melalui WhatsApp resmi PT Citra Abadi Bermartabat.', 'https://wa.me/6281229080618', 'fa-brands fa-whatsapp', 'Aktif'),
(2, 'Instagram', '@citraabadibermartabat', 'Ikuti informasi dan aktivitas PT Citra Abadi Bermartabat.', 'https://www.instagram.com/', 'fa-brands fa-instagram', 'Aktif'),
(3, 'Facebook', 'Citra Abadi Bermartabat', 'Temukan informasi perusahaan melalui Facebook.', 'https://www.facebook.com/', 'fa-brands fa-facebook', 'Aktif'),
(4, 'LinkedIn', 'PT Citra Abadi Bermartabat', 'Kenali profil profesional perusahaan kami.', 'https://www.linkedin.com/', 'fa-brands fa-linkedin', 'Aktif'),
(5, 'DIscord', 'Citra Abadi Bermartabat', 'Gunakan untuk menngobrolin apa aja', 'https://animejs.com', 'fa-brands fa-discord', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `lowongan_kerja`
--

CREATE TABLE `lowongan_kerja` (
  `id_lowongan` bigint UNSIGNED NOT NULL,
  `posisi` varchar(150) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `jenis_pekerjaan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `persyaratan` text NOT NULL,
  `tanggal_buka` date NOT NULL,
  `tanggal_tutup` date DEFAULT NULL,
  `status` enum('aktif','tutup') NOT NULL DEFAULT 'aktif',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mitra`
--

CREATE TABLE `mitra` (
  `id_mitra` bigint UNSIGNED NOT NULL,
  `nama_mitra` varchar(150) NOT NULL,
  `jenis_mitra` enum('supplier','customer') NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `alamat` text,
  `website` varchar(255) DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengaturan_website`
--

CREATE TABLE `pengaturan_website` (
  `id_pengaturan` bigint UNSIGNED NOT NULL,
  `nama_website` varchar(150) NOT NULL,
  `deskripsi_singkat` text,
  `logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `nomor_whatsapp` varchar(30) DEFAULT NULL,
  `link_shopee` varchar(255) DEFAULT NULL,
  `link_google_maps` text,
  `instagram` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pesan_masuk`
--

CREATE TABLE `pesan_masuk` (
  `id_pesan` bigint UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_telepon` varchar(30) DEFAULT NULL,
  `subjek` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Baru',
  `dikirim_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `persetujuan_privasi` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int NOT NULL,
  `id_kategori` int NOT NULL,
  `nama_produk` varchar(150) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `deskripsi_singkat` text,
  `deskripsi` text,
  `spesifikasi` text,
  `berat` varchar(100) DEFAULT NULL,
  `foto_utama` varchar(255) DEFAULT NULL,
  `nomor_whatsapp` varchar(50) DEFAULT NULL,
  `tautan_whatsapp` varchar(500) DEFAULT NULL,
  `produk_unggulan` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profil_perusahaan`
--

CREATE TABLE `profil_perusahaan` (
  `id_profil` int NOT NULL,
  `nama_perusahaan` varchar(150) NOT NULL,
  `nama_singkat` varchar(100) DEFAULT NULL,
  `slogan` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `sejarah` text,
  `visi` text,
  `misi` text,
  `nomor_telepon` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `ikon_situs` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `profil_perusahaan`
--

INSERT INTO `profil_perusahaan` (`id_profil`, `nama_perusahaan`, `nama_singkat`, `slogan`, `deskripsi`, `sejarah`, `visi`, `misi`, `nomor_telepon`, `email`, `logo`, `ikon_situs`, `alamat`) VALUES
(5, 'PT Citra Abadi Bermartabat', 'PT CAB', '', 'PT Citra Abadi Bermartabat (PT CAB) adalah perusahaan produsen dan penggilingan beras premium berskala besar yang berbasis di Kabupaten Karanganyar, Jawa Tengah. Perusahaan ini dikenal sebagai produsen beras berkualitas tinggi yang telah mengantongi sertifikat SPPB PSAT Level 1 dari Dinas Ketahanan Pangan Provinsi Jawa Tengah, sebuah standarisasi tertinggi yang menjamin bahwa seluruh proses produksi dan sanitasi pangan mereka sangat aman serta higienis.\r\n\r\nDalam operasionalnya, PT Citra Abadi Bermartabat menyerap hasil panen padi dari petani lokal untuk diolah menggunakan mesin modern menjadi berbagai merek dagang beras populer di pasar, seperti beras premium Cap Janjoss, Cap Mbok Ben, dan Cap Bengawan yang banyak didistribusikan ke berbagai daerah baik secara konvensional maupun melalui platform e-commerce.', NULL, 'Menjadi perusahaan pangan terpercaya dan bermartabat yang menghadirkan produk berkualitas, aman, dan berkelanjutan bagi masyarakat.', '• Memproduksi dan mendistribusikan beras serta produk pangan dengan standar mutu, keamanan pangan (PSAT), dan kehalalan yang terjamin.\r\n• Menjalin kemitraan yang adil dan berkelanjutan dengan petani lokal serta mitra distribusi.\r\n• Terus meningkatkan kualitas proses, pelayanan, dan kepuasan pelanggan secara konsisten.', '0812-2908-0618', 'citraabadibermartabat@gmail.com', NULL, NULL, 'Jl. Derpoyudo, Gedong, Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716');

-- --------------------------------------------------------

--
-- Table structure for table `story`
--

CREATE TABLE `story` (
  `id_story` int NOT NULL,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci,
  `media` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_media` enum('image','video') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `story`
--

INSERT INTO `story` (`id_story`, `judul`, `caption`, `media`, `tipe_media`, `status`, `created_at`, `expires_at`) VALUES
(1, 'Produk', 'ini nih', '77634292f6a627f3ad0f538e2cd5d88d.jpeg', 'image', 'Aktif', '2026-12-29 03:21:13', '2026-12-30 03:21:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `email`, `password`, `role`) VALUES
(1, 'Dila', 'Dila', 'Dila@gmail.com', 'bukanuser', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `website_beranda`
--

CREATE TABLE `website_beranda` (
  `id` int UNSIGNED NOT NULL,
  `judul_banner` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deskripsi_banner` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar_banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path relatif file gambar, bukan data gambar',
  `teks_cta` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lihat Produk',
  `url_cta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#produk',
  `statistik_1_nilai` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '150+ Ton',
  `statistik_1_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kapasitas Produksi',
  `statistik_2_nilai` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '121',
  `statistik_2_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Fasilitas',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_beranda`
--

INSERT INTO `website_beranda` (`id`, `judul_banner`, `deskripsi_banner`, `gambar_banner`, `teks_cta`, `url_cta`, `statistik_1_nilai`, `statistik_1_label`, `statistik_2_nilai`, `statistik_2_label`, `updated_at`) VALUES
(1, 'Pusat Industri Penggilingan Padi & Distribusi Beras Berkualitas Terpadu', 'Menggabungkan presisi teknologi sortasi optik Jepang dengan jaringan kemitraan ribuan\npetani Nusantara. Melayani pengadaan beras retail kemasan higienis, pasokan grosir Horeka,\ndan kontrak kontinu industri pangan nasional dengan jaminan sertifikasi SNI & Halal.', NULL, 'Belanja Produk Beras', '#produk', '150+ Ton', 'Kapasitas Produksi', '100%', 'Halal', '2026-12-08 09:39:39');

-- --------------------------------------------------------

--
-- Table structure for table `website_footer`
--

CREATE TABLE `website_footer` (
  `id` tinyint UNSIGNED NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lokasi_map` text COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `copyright` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '© PT Citra Abadi Bermartabat',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_footer`
--

INSERT INTO `website_footer` (`id`, `deskripsi`, `alamat`, `lokasi_map`, `telepon`, `email`, `instagram_url`, `facebook_url`, `youtube_url`, `copyright`, `updated_at`) VALUES
(1, 'PT. Citra Abadi Bermartabat adalah perusahaan industri pengolahan dan produsen beras yang berlokasi di Kabupaten Karanganyar, Jawa Tengah', 'Jl. Derpoyudo, Gedong, Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716', 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15819.845160096398!2d110.9866213649902!3d-7.579192789455627!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a19da776e9b0f:0x319e708738270a02!2sPT. CITRA ABADI BERMARTABAT!5e0!3m2!1sid!2sus!4v1798509479530!5m2!1sid!2sus', '0812-2908-0618', 'citraabadibermartabat@gmail.com', 'citra_abadi_bermartabat', 'Citra Abadi Bermartabat', 'Citra Abadi Bermartabat', '2025 PT Citra Abadi Bermartabat', '2026-12-29 02:02:12');

-- --------------------------------------------------------

--
-- Table structure for table `website_gambar`
--

CREATE TABLE `website_gambar` (
  `id_gambar` int NOT NULL,
  `halaman` enum('beranda','tentang','produk','informasi','fasilitas','struktur','kontak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'beranda',
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_gambar`
--

INSERT INTO `website_gambar` (`id_gambar`, `halaman`, `judul`, `gambar`, `urutan`, `is_active`, `created_at`) VALUES
(1, 'beranda', 'Citra Abadi Bermartabat', '0fa1a38f84b07e9580a2d8fc080ae9d5.webp', 0, 1, '2026-12-29 10:44:36'),
(2, 'beranda', 'Pengelolaan Beras Berkualitas', 'bc67272bf94c5ce67a32da902909013e.jpg', 0, 1, '2026-12-29 10:45:12'),
(3, 'beranda', 'Temukan Produk Yang Premium', '283f476da460b1d36dd77afa2466c86d.jpeg', 0, 1, '2026-12-29 10:46:07');

-- --------------------------------------------------------

--
-- Table structure for table `website_header`
--

CREATE TABLE `website_header` (
  `id` int UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PT Citra Abadi Bermartabat',
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path relatif file logo',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cta_text` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belanja Produk Beras',
  `cta_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/produk'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_header`
--

INSERT INTO `website_header` (`id`, `nama_perusahaan`, `logo`, `updated_at`, `cta_text`, `cta_url`) VALUES
(1, 'PT Citra Abadi Bermartabat', NULL, '2026-10-13 05:58:47', 'Belanja Produk Beras', 'https://wa.me/p/5501972729931044/126821945335831');

-- --------------------------------------------------------

--
-- Table structure for table `website_navigasi`
--

CREATE TABLE `website_navigasi` (
  `id` int UNSIGNED NOT NULL,
  `label_menu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `url_menu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` smallint UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_navigasi`
--

INSERT INTO `website_navigasi` (`id`, `label_menu`, `url_menu`, `urutan`, `is_active`, `updated_at`) VALUES
(1, 'Beranda', '/', 1, 1, '2026-10-12 12:53:54'),
(2, 'Tentang Kami', 'tentang-kami', 2, 1, '2026-10-12 12:53:54'),
(3, 'Produk', 'produk', 3, 1, '2026-10-12 12:53:54'),
(4, 'Informasi', 'informasi', 4, 1, '2026-10-12 12:53:54'),
(5, 'Fasilitas', 'fasilitas', 5, 1, '2026-10-12 12:53:54'),
(6, 'Jajaran Struktur', 'jajaran-struktur', 6, 1, '2026-10-12 12:53:54'),
(7, 'Kontak Kami', 'kontak-kami', 7, 1, '2026-10-12 12:53:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota_struktur`
--
ALTER TABLE `anggota_struktur`
  ADD PRIMARY KEY (`id_anggota`);

--
-- Indexes for table `fasilitas`
--
ALTER TABLE `fasilitas`
  ADD PRIMARY KEY (`id_fasilitas`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- Indexes for table `informasi`
--
ALTER TABLE `informasi`
  ADD PRIMARY KEY (`id_informasi`);

--
-- Indexes for table `jam_operasional`
--
ALTER TABLE `jam_operasional`
  ADD PRIMARY KEY (`id_jam`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id_kontak`);

--
-- Indexes for table `lowongan_kerja`
--
ALTER TABLE `lowongan_kerja`
  ADD PRIMARY KEY (`id_lowongan`);

--
-- Indexes for table `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id_mitra`);

--
-- Indexes for table `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  ADD PRIMARY KEY (`id_pengaturan`);

--
-- Indexes for table `pesan_masuk`
--
ALTER TABLE `pesan_masuk`
  ADD PRIMARY KEY (`id_pesan`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `fk_produk_kategori` (`id_kategori`);

--
-- Indexes for table `profil_perusahaan`
--
ALTER TABLE `profil_perusahaan`
  ADD PRIMARY KEY (`id_profil`);

--
-- Indexes for table `story`
--
ALTER TABLE `story`
  ADD PRIMARY KEY (`id_story`),
  ADD KEY `idx_story_aktif_expire` (`status`,`expires_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `nama_pengguna` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `website_beranda`
--
ALTER TABLE `website_beranda`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_footer`
--
ALTER TABLE `website_footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_gambar`
--
ALTER TABLE `website_gambar`
  ADD PRIMARY KEY (`id_gambar`),
  ADD KEY `idx_gambar_halaman` (`halaman`,`is_active`,`urutan`);

--
-- Indexes for table `website_header`
--
ALTER TABLE `website_header`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_navigasi`
--
ALTER TABLE `website_navigasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_website_navigasi_aktif_urutan` (`is_active`,`urutan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota_struktur`
--
ALTER TABLE `anggota_struktur`
  MODIFY `id_anggota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fasilitas`
--
ALTER TABLE `fasilitas`
  MODIFY `id_fasilitas` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `informasi`
--
ALTER TABLE `informasi`
  MODIFY `id_informasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jam_operasional`
--
ALTER TABLE `jam_operasional`
  MODIFY `id_jam` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id_kontak` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `lowongan_kerja`
--
ALTER TABLE `lowongan_kerja`
  MODIFY `id_lowongan` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id_mitra` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengaturan_website`
--
ALTER TABLE `pengaturan_website`
  MODIFY `id_pengaturan` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pesan_masuk`
--
ALTER TABLE `pesan_masuk`
  MODIFY `id_pesan` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `profil_perusahaan`
--
ALTER TABLE `profil_perusahaan`
  MODIFY `id_profil` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `story`
--
ALTER TABLE `story`
  MODIFY `id_story` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `website_beranda`
--
ALTER TABLE `website_beranda`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `website_gambar`
--
ALTER TABLE `website_gambar`
  MODIFY `id_gambar` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `website_header`
--
ALTER TABLE `website_header`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `website_navigasi`
--
ALTER TABLE `website_navigasi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
