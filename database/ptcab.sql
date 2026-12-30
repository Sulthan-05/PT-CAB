-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: ptcab
-- ------------------------------------------------------
-- Server version	8.0.30

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `ptcab`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ptcab` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `ptcab`;

--
-- Table structure for table `anggota_struktur`
--

DROP TABLE IF EXISTS `anggota_struktur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggota_struktur` (
  `id_anggota` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `id_atasan` int DEFAULT NULL,
  `divisi` varchar(100) DEFAULT NULL,
  `level` tinyint NOT NULL DEFAULT '1',
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `urutan` int DEFAULT '0',
  PRIMARY KEY (`id_anggota`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggota_struktur`
--

LOCK TABLES `anggota_struktur` WRITE;
/*!40000 ALTER TABLE `anggota_struktur` DISABLE KEYS */;
INSERT INTO `anggota_struktur` VALUES (1,'Cahyo','Direktur Utama',NULL,NULL,1,'e28174ae05343fda0057fdb1f7899810.jpg','Menempuh pendidikan S.S juga telah menyelami bidangpenggeloaan pangan yang menjamin pengaruh pesat.',0),(2,'gweh','Keuangan & Administrasi',NULL,'Keuangan & Administrasi',1,'59df900e62214a9a3a7ca392cfb0bd1c.jpeg','Pemimpin eksekutif (anggota dewan direksi) yang bertanggung jawab penuh atas kesehatan finansial, tata kelola perusahaan, serta kelancaran operasional internal dan sumber daya manusia',0);
/*!40000 ALTER TABLE `anggota_struktur` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fasilitas`
--

DROP TABLE IF EXISTS `fasilitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fasilitas` (
  `id_fasilitas` int NOT NULL AUTO_INCREMENT,
  `nama_fasilitas` varchar(255) NOT NULL,
  `deskripsi` text,
  `foto` varchar(255) DEFAULT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_fasilitas`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fasilitas`
--

LOCK TABLES `fasilitas` WRITE;
/*!40000 ALTER TABLE `fasilitas` DISABLE KEYS */;
INSERT INTO `fasilitas` VALUES (1,'Ruang Tunggu Tamu','area khusus kantor yang disediakan untuk menyambut, menerima, dan memberikan kenyamanan bagi pengunjung sebelum mereka bertemu dengan staf atau pimpinan terkait.','5047c005b20442848261d6b8790d8f88.jpeg','Umum'),(2,'Pecah Beras','unit kerja atau bagian khusus dalam pabrik penggilingan padi dan pengolahan beras yang berfungsi untuk mengupas kulit gabah (sekam) menjadi beras pecah kulit (brown rice), serta mengelola pemisahan butir beras utuh dari beras patah (menir atau broken rice).','2b4a9e734d0e13a1ce0457ec55eb07b2.jpeg','Supplier'),(3,'Area Produksi','kjhgf','c4765e6baf50a0e1fe8af2fa4de788a6.jpeg','Umum');
/*!40000 ALTER TABLE `fasilitas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `galeri`
--

DROP TABLE IF EXISTS `galeri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `galeri` (
  `id_galeri` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text,
  `kategori` varchar(100) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id_galeri`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `galeri`
--

LOCK TABLES `galeri` WRITE;
/*!40000 ALTER TABLE `galeri` DISABLE KEYS */;
/*!40000 ALTER TABLE `galeri` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `informasi`
--

DROP TABLE IF EXISTS `informasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `informasi` (
  `id_informasi` int NOT NULL AUTO_INCREMENT,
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
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_informasi`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `informasi`
--

LOCK TABLES `informasi` WRITE;
/*!40000 ALTER TABLE `informasi` DISABLE KEYS */;
INSERT INTO `informasi` VALUES (1,'Lowongan Sebagai Customer Service','lowongan-sebagai-customer-service','Lowongan Kerja','Dibutuhkan sebuah tenaga untuk sebagai operator dan sebagai pelayan untuk pengguna.','untuk info lebih lengkap hubungi pihak PT CAB sesuai informasi yang tertera.','6f73484d116df4423c7d62d06bbcf5d5.jpg','Karanganyar','2026-11-26','2026-12-26','Terbit','2026-11-26 19:14:35','2026-11-26 19:38:16');
/*!40000 ALTER TABLE `informasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jam_operasional`
--

DROP TABLE IF EXISTS `jam_operasional`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jam_operasional` (
  `id_jam` int NOT NULL AUTO_INCREMENT,
  `hari_enum` enum('senin','selasa','rabu','kamis','jumat','sabtu') NOT NULL,
  `jam_buka` time DEFAULT NULL,
  `jam_tutup` time DEFAULT NULL,
  PRIMARY KEY (`id_jam`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jam_operasional`
--

LOCK TABLES `jam_operasional` WRITE;
/*!40000 ALTER TABLE `jam_operasional` DISABLE KEYS */;
/*!40000 ALTER TABLE `jam_operasional` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `slogan` varchar(120) DEFAULT NULL,
  `deskripsi` text,
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kategori`
--

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (28,'Beras Permium',NULL,NULL),(29,'Beras Poles',NULL,NULL),(30,'Beras Aromatik',NULL,NULL),(31,'Beras Bengawan',NULL,NULL),(32,'Beras Laminasi',NULL,NULL);
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kontak`
--

DROP TABLE IF EXISTS `kontak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kontak` (
  `id_kontak` int NOT NULL AUTO_INCREMENT,
  `nama_platform` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_akun` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `informasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ikon` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  PRIMARY KEY (`id_kontak`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kontak`
--

LOCK TABLES `kontak` WRITE;
/*!40000 ALTER TABLE `kontak` DISABLE KEYS */;
INSERT INTO `kontak` VALUES (1,'WhatsApp','+62 812-2908-0618','Hubungi kami melalui WhatsApp resmi PT Citra Abadi Bermartabat.','https://wa.me/6281229080618','fa-brands fa-whatsapp','Aktif'),(2,'Instagram','@citraabadibermartabat','Ikuti informasi dan aktivitas PT Citra Abadi Bermartabat.','https://www.instagram.com/citra_abadi_bermartabat/','fa-brands fa-instagram','Aktif'),(3,'Facebook','Citra Abadi Bermartabat','Temukan informasi perusahaan melalui Facebook.','https://www.facebook.com/p/Citra-Abadi-Bermartabat-100063459881226/','fa-brands fa-facebook','Aktif'),(4,'LinkedIn','PT Citra Abadi Bermartabat','Kenali profil profesional perusahaan kami.','https://www.linkedin.com/','fa-brands fa-linkedin','Aktif');
/*!40000 ALTER TABLE `kontak` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lowongan_kerja`
--

DROP TABLE IF EXISTS `lowongan_kerja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lowongan_kerja` (
  `id_lowongan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `posisi` varchar(150) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `jenis_pekerjaan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `persyaratan` text NOT NULL,
  `tanggal_buka` date NOT NULL,
  `tanggal_tutup` date DEFAULT NULL,
  `status` enum('aktif','tutup') NOT NULL DEFAULT 'aktif',
  `dibuat_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_lowongan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lowongan_kerja`
--

LOCK TABLES `lowongan_kerja` WRITE;
/*!40000 ALTER TABLE `lowongan_kerja` DISABLE KEYS */;
/*!40000 ALTER TABLE `lowongan_kerja` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mitra`
--

DROP TABLE IF EXISTS `mitra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mitra` (
  `id_mitra` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_mitra` varchar(150) NOT NULL,
  `jenis_mitra` enum('supplier','customer') NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `alamat` text,
  `website` varchar(255) DEFAULT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  PRIMARY KEY (`id_mitra`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mitra`
--

LOCK TABLES `mitra` WRITE;
/*!40000 ALTER TABLE `mitra` DISABLE KEYS */;
/*!40000 ALTER TABLE `mitra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan_website`
--

DROP TABLE IF EXISTS `pengaturan_website`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan_website` (
  `id_pengaturan` bigint unsigned NOT NULL AUTO_INCREMENT,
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
  `diperbarui_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengaturan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan_website`
--

LOCK TABLES `pengaturan_website` WRITE;
/*!40000 ALTER TABLE `pengaturan_website` DISABLE KEYS */;
/*!40000 ALTER TABLE `pengaturan_website` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesan_masuk`
--

DROP TABLE IF EXISTS `pesan_masuk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesan_masuk` (
  `id_pesan` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_telepon` varchar(30) DEFAULT NULL,
  `subjek` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Baru',
  `dikirim_pada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `persetujuan_privasi` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_pesan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesan_masuk`
--

LOCK TABLES `pesan_masuk` WRITE;
/*!40000 ALTER TABLE `pesan_masuk` DISABLE KEYS */;
/*!40000 ALTER TABLE `pesan_masuk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id_produk` int NOT NULL AUTO_INCREMENT,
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
  `produk_unggulan` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id_produk`),
  KEY `fk_produk_kategori` (`id_kategori`),
  CONSTRAINT `fk_produk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `produk`
--

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES (4,30,'Beras Mentik Cap Semongko','beras-mentik-cap-semongko','','Beras Semongko adalah Beras pilihan yang di poles dengan kualitas terbaik menggunakan bahan Mentik yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','50Kg','7318bab7e575cc4bd8977346d697989b.jpeg','6281229080618','https://wa.me/p/5501972729931044/6281229080618',0),(5,29,'Beras Kinclong FR. 55%','beras-kinclong-fr-55','','Beras Kinclong adalah Beras pilihan yang di poles dengan kualitas Full Rice  55% menggunakan bahan IR 64 yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','25kg','ed453f39a7eca6268f8cba8a8784b635.jpeg','6281229080618','https://wa.me/p/8578724718838267/6281229080618',0),(6,29,'Beras Diamond FR. 65%','beras-diamond-fr-65','','Beras Diamond adalah Beras pilihan yang di poles dengan kualitas Full Rice 65% menggunakan bahan IR 64 yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','25kg','8d7dd08f75ff780b5b30fe46e1aa772e.jpeg','6281229080618','https://wa.me/p/7717590368347680/6281229080618',0),(7,31,'Beras Bengawan FR. 75%','beras-bengawan-fr-75','','Beras Bengawan adalah Beras pilihan yang di poles dengan kualitas Full Rice  75% menggunakan bahan IR 64 yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','25kg','b991beadd1b34ad7c5c430e52d849e61.jpeg','6281229080618','https://wa.me/p/10024750860874102/6281229080618',0),(8,29,'Beras Kembang FR. 75%','beras-kembang-fr-75','','Beras Kembang adalah Beras pilihan yang di poles dengan kualitas Full Rice 75% menggunakan bahan IR 64 yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','25kg','19dee1da8c151b748e2ad3b388624696.jpeg','6281229080618','https://wa.me/p/8358839034154947/6281229080618',0),(9,29,'Beras Jannyuss FR. 80%','beras-jannyuss-fr-80','','Beras Jannyuss adalah Beras pilihan yang di poles dengan kualitas Full Rice menggunakan bahan IR 64 yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','25kg','ebe70d550f4dcd6a52c587fcb335cc05.jpeg','6281229080618','https://wa.me/p/8351294701616739/6281229080618',0),(10,28,'Beras Naga Citra FR. 85%','beras-naga-citra-fr-85','','Beras Naga Mas adalah Beras pilihan yang di poles dengan kualitas Full Rice 85% menggunakan bahan IR 64 yang fresh dan berkualitas di proses dengan teknologi moderen serta tenaga yang handal.','','50Kg','3e8e0fce19951ffeef308a2520d7ae8c.jpeg','6281229080618','https://wa.me/p/5191772284192858/6281229080618',0);
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `profil_perusahaan`
--

DROP TABLE IF EXISTS `profil_perusahaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `profil_perusahaan` (
  `id_profil` int NOT NULL AUTO_INCREMENT,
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
  `alamat` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_profil`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `profil_perusahaan`
--

LOCK TABLES `profil_perusahaan` WRITE;
/*!40000 ALTER TABLE `profil_perusahaan` DISABLE KEYS */;
INSERT INTO `profil_perusahaan` VALUES (5,'PT Citra Abadi Bermartabat','PT CAB','','PT Citra Abadi Bermartabat (PT CAB) adalah perusahaan produsen dan penggilingan beras premium berskala besar yang berbasis di Kabupaten Karanganyar, Jawa Tengah. Perusahaan ini dikenal sebagai produsen beras berkualitas tinggi yang telah mengantongi sertifikat SPPB PSAT Level 1 dari Dinas Ketahanan Pangan Provinsi Jawa Tengah, sebuah standarisasi tertinggi yang menjamin bahwa seluruh proses produksi dan sanitasi pangan mereka sangat aman serta higienis.\r\n\r\nDalam operasionalnya, PT Citra Abadi Bermartabat menyerap hasil panen padi dari petani lokal untuk diolah menggunakan mesin modern menjadi berbagai merek dagang beras populer di pasar, seperti beras premium Cap Janjoss, Cap Mbok Ben, dan Cap Bengawan yang banyak didistribusikan ke berbagai daerah baik secara konvensional maupun melalui platform e-commerce.',NULL,'Menjadi perusahaan pangan terpercaya dan bermartabat yang menghadirkan produk berkualitas, aman, dan berkelanjutan bagi masyarakat.','• Memproduksi dan mendistribusikan beras serta produk pangan dengan standar mutu, keamanan pangan (PSAT), dan kehalalan yang terjamin.\r\n• Menjalin kemitraan yang adil dan berkelanjutan dengan petani lokal serta mitra distribusi.\r\n• Terus meningkatkan kualitas proses, pelayanan, dan kepuasan pelanggan secara konsisten.','0812-2908-0618','citraabadibermartabat@gmail.com',NULL,NULL,'Jl. Derpoyudo, Gedong, Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716');
/*!40000 ALTER TABLE `profil_perusahaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `story`
--

DROP TABLE IF EXISTS `story`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `story` (
  `id_story` int NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `caption` text COLLATE utf8mb4_unicode_ci,
  `media` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_media` enum('image','video') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `status` enum('Aktif','Nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id_story`),
  KEY `idx_story_aktif_expire` (`status`,`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `story`
--

LOCK TABLES `story` WRITE;
/*!40000 ALTER TABLE `story` DISABLE KEYS */;
INSERT INTO `story` VALUES (1,'Produk','ini nih','77634292f6a627f3ad0f538e2cd5d88d.jpeg','image','Aktif','2026-12-29 03:21:13','2026-12-30 03:21:13');
/*!40000 ALTER TABLE `story` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin') NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `nama_pengguna` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Dila','Dila','Dila@gmail.com','bukanuser','admin');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_beranda`
--

DROP TABLE IF EXISTS `website_beranda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_beranda` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `judul_banner` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `deskripsi_banner` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar_banner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path relatif file gambar, bukan data gambar',
  `teks_cta` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lihat Produk',
  `url_cta` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#produk',
  `statistik_1_nilai` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '150+ Ton',
  `statistik_1_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kapasitas Produksi',
  `statistik_2_nilai` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '121',
  `statistik_2_label` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Fasilitas',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_beranda`
--

LOCK TABLES `website_beranda` WRITE;
/*!40000 ALTER TABLE `website_beranda` DISABLE KEYS */;
INSERT INTO `website_beranda` VALUES (1,'Pusat Industri Penggilingan Padi & Distribusi Beras Berkualitas Terpadu','Menggabungkan presisi teknologi sortasi optik Jepang dengan jaringan kemitraan ribuan\npetani Nusantara. Melayani pengadaan beras retail kemasan higienis, pasokan grosir Horeka,\ndan kontrak kontinu industri pangan nasional dengan jaminan sertifikasi SNI & Halal.',NULL,'Belanja Produk Beras','#produk','150+ Ton','Kapasitas Produksi','100%','Halal','2026-12-08 09:39:39');
/*!40000 ALTER TABLE `website_beranda` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_footer`
--

DROP TABLE IF EXISTS `website_footer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_footer` (
  `id` tinyint unsigned NOT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lokasi_map` text COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `copyright` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '© PT Citra Abadi Bermartabat',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_footer`
--

LOCK TABLES `website_footer` WRITE;
/*!40000 ALTER TABLE `website_footer` DISABLE KEYS */;
INSERT INTO `website_footer` VALUES (1,'PT. Citra Abadi Bermartabat adalah perusahaan industri pengolahan dan produsen beras yang berlokasi di Kabupaten Karanganyar, Jawa Tengah','Jl. Derpoyudo, Gedong, Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716','https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15819.845160096398!2d110.9866213649902!3d-7.579192789455627!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a19da776e9b0f:0x319e708738270a02!2sPT. CITRA ABADI BERMARTABAT!5e0!3m2!1sid!2sus!4v1798509479530!5m2!1sid!2sus','0812-2908-0618','citraabadibermartabat@gmail.com','citra_abadi_bermartabat','Citra Abadi Bermartabat','Citra Abadi Bermartabat','2025 PT Citra Abadi Bermartabat','2026-12-29 02:02:12');
/*!40000 ALTER TABLE `website_footer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_gambar`
--

DROP TABLE IF EXISTS `website_gambar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_gambar` (
  `id_gambar` int NOT NULL AUTO_INCREMENT,
  `halaman` enum('beranda','tentang','produk','informasi','fasilitas','struktur','kontak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'beranda',
  `judul` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_gambar`),
  KEY `idx_gambar_halaman` (`halaman`,`is_active`,`urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_gambar`
--

LOCK TABLES `website_gambar` WRITE;
/*!40000 ALTER TABLE `website_gambar` DISABLE KEYS */;
INSERT INTO `website_gambar` VALUES (1,'beranda','Citra Abadi Bermartabat','0fa1a38f84b07e9580a2d8fc080ae9d5.webp',0,1,'2026-12-29 10:44:36'),(2,'beranda','Pengelolaan Beras Berkualitas','bc67272bf94c5ce67a32da902909013e.jpg',0,1,'2026-12-29 10:45:12'),(3,'beranda','Temukan Produk Yang Premium','283f476da460b1d36dd77afa2466c86d.jpeg',0,1,'2026-12-29 10:46:07');
/*!40000 ALTER TABLE `website_gambar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_header`
--

DROP TABLE IF EXISTS `website_header`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_header` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nama_perusahaan` varchar(180) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PT Citra Abadi Bermartabat',
  `logo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path relatif file logo',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `cta_text` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belanja Produk Beras',
  `cta_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/produk',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_header`
--

LOCK TABLES `website_header` WRITE;
/*!40000 ALTER TABLE `website_header` DISABLE KEYS */;
INSERT INTO `website_header` VALUES (1,'PT Citra Abadi Bermartabat',NULL,'2026-10-13 05:58:47','Belanja Produk Beras','https://wa.me/p/5501972729931044/126821945335831');
/*!40000 ALTER TABLE `website_header` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_navigasi`
--

DROP TABLE IF EXISTS `website_navigasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_navigasi` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `label_menu` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `url_menu` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `urutan` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_website_navigasi_aktif_urutan` (`is_active`,`urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_navigasi`
--

LOCK TABLES `website_navigasi` WRITE;
/*!40000 ALTER TABLE `website_navigasi` DISABLE KEYS */;
INSERT INTO `website_navigasi` VALUES (1,'Beranda','/',1,1,'2026-10-12 12:53:54'),(2,'Tentang Kami','tentang-kami',2,1,'2026-10-12 12:53:54'),(3,'Produk','produk',3,1,'2026-10-12 12:53:54'),(4,'Informasi','informasi',4,1,'2026-10-12 12:53:54'),(5,'Fasilitas','fasilitas',5,1,'2026-10-12 12:53:54'),(6,'Jajaran Struktur','jajaran-struktur',6,1,'2026-10-12 12:53:54'),(7,'Kontak Kami','kontak-kami',7,1,'2026-10-12 12:53:54');
/*!40000 ALTER TABLE `website_navigasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'ptcab'
--

--
-- Dumping routines for database 'ptcab'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-30 16:34:34
