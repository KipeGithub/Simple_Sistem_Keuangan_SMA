
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `catering`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `catering` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` smallint(6) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `waktu` date NOT NULL,
  `time` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `catering` WRITE;
/*!40000 ALTER TABLE `catering` DISABLE KEYS */;
/*!40000 ALTER TABLE `catering` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `coa_akun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coa_akun` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` enum('ASET','LIABILITAS','ASET_NETO','PENDAPATAN','BEBAN') NOT NULL,
  `normal_balance` enum('DEBIT','KREDIT') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `coa_akun` WRITE;
/*!40000 ALTER TABLE `coa_akun` DISABLE KEYS */;
INSERT INTO `coa_akun` (`id`, `code`, `name`, `category`, `normal_balance`, `is_active`, `description`) VALUES (1,'1-1101','Kas Tunai Bendahara','ASET','DEBIT',1,NULL),(2,'1-1201','Bank Operasional SPP & Yayasan','ASET','DEBIT',1,NULL),(3,'1-1202','Bank Penampung Dana BOS Reguler','ASET','DEBIT',1,NULL),(4,'1-1301','Piutang SPP & Biaya Sekolah Siswa','ASET','DEBIT',1,NULL),(5,'1-1501','Peralatan & Laboratorium Komputer SMK','ASET','DEBIT',1,NULL),(6,'2-1101','Utang Operasional & Belanja Barang','LIABILITAS','KREDIT',1,NULL),(7,'2-1201','Liabilitas Titipan Tabungan Siswa','LIABILITAS','KREDIT',1,NULL),(8,'3-1101','Aset Neto Tanpa Pembatasan (Yayasan/SPP)','ASET_NETO','KREDIT',1,NULL),(9,'3-1201','Aset Neto Dengan Pembatasan (Dana BOS Pemerintah)','ASET_NETO','KREDIT',1,NULL),(10,'4-1101','Pendapatan SPP Bulanan Siswa','PENDAPATAN','KREDIT',1,NULL),(11,'4-1201','Pendapatan Biaya Praktik Kejuruan SMK','PENDAPATAN','KREDIT',1,NULL),(12,'4-1301','Pendapatan Pendaftaran / Uang Pangkal','PENDAPATAN','KREDIT',1,NULL),(13,'4-2101','Pendapatan Dana BOS Reguler Pemerintah','PENDAPATAN','KREDIT',1,NULL),(14,'5-1101','Beban Praktik Kejuruan & Workshop SMK','BEBAN','DEBIT',1,NULL),(15,'5-1201','Beban Pemeliharaan Sarpras & Komputer','BEBAN','DEBIT',1,NULL),(16,'5-1301','Beban Honor & Gaji Pendidik / Tenaga Kependidikan','BEBAN','DEBIT',1,NULL),(17,'5-1401','Beban Kegiatan Pembelajaran & Ekstrakurikuler','BEBAN','DEBIT',1,NULL),(18,'5-1501','Beban Administrasi Bank & Operasional Kantor','BEBAN','DEBIT',1,NULL),(32,'4-3101','Pendapatan Kas Masuk Lainnya / Non-BOS','PENDAPATAN','KREDIT',1,NULL);
/*!40000 ALTER TABLE `coa_akun` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `gaji`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gaji` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_guru` tinyint(4) NOT NULL,
  `periode` varchar(20) NOT NULL,
  `jam` varchar(4) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `time` date NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `gaji` WRITE;
/*!40000 ALTER TABLE `gaji` DISABLE KEYS */;
INSERT INTO `gaji` (`id`, `id_guru`, `periode`, `jam`, `nominal`, `time`, `tanggal`) VALUES (1,1,'Oktober-2026','20',40000.00,'2026-10-28','2026-10-28 07:00:00'),(2,1,'November-2026','25',40000.00,'2026-11-28','2026-11-28 07:00:00'),(3,2,'Oktober-2026','20',40000.00,'2026-10-28','2026-10-28 07:15:00'),(4,2,'November-2026','20',40000.00,'2026-11-28','2026-11-28 07:15:00');
/*!40000 ALTER TABLE `gaji` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `guru`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `guru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `sex` enum('Pria','Wanita') NOT NULL,
  `nip` varchar(15) NOT NULL,
  `bidang` varchar(40) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `status` enum('Berhenti','Cuti','Aktif') NOT NULL,
  `number` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `guru` WRITE;
/*!40000 ALTER TABLE `guru` DISABLE KEYS */;
INSERT INTO `guru` (`id`, `name`, `sex`, `nip`, `bidang`, `alamat`, `status`, `number`) VALUES (1,'Bpk. Budi Santoso, S.Pd','Pria','198203152008011','Pemrograman Web (RPL)','Jl. Merdeka Raya No. 15, Jakarta','Aktif','0812-3456-7801'),(2,'Ibu Ratna Dewi, S.E','Wanita','198507222010012','Akuntansi Lembaga (AKL)','Jl. Pendidikan Baru No. 28, Jakarta','Aktif','0813-9876-5402');
/*!40000 ALTER TABLE `guru` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jurnal_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jurnal_detail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `journal_id` int(11) NOT NULL,
  `account_code` varchar(20) NOT NULL,
  `debit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(15,2) NOT NULL DEFAULT 0.00,
  `note` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jurnal_detail` WRITE;
/*!40000 ALTER TABLE `jurnal_detail` DISABLE KEYS */;
INSERT INTO `jurnal_detail` (`id`, `journal_id`, `account_code`, `debit`, `credit`, `note`) VALUES (1,1,'5-1301',800000.00,0.00,'Beban Honor & Gaji Guru'),(2,1,'1-1201',0.00,800000.00,'Bank Giro Operasional SPP & Yayasan'),(3,2,'5-1301',800000.00,0.00,'Beban Honor & Gaji Guru'),(4,2,'1-1201',0.00,800000.00,'Bank Giro Operasional SPP & Yayasan'),(5,3,'1-1101',200000.00,0.00,'Kas Tunai Bendahara'),(6,3,'4-1301',0.00,200000.00,'Pendapatan Pendaftaran / PPDB'),(7,4,'1-1101',300000.00,0.00,'Kas Tunai Bendahara'),(8,4,'2-1201',0.00,300000.00,'Liabilitas Titipan Tabungan Siswa'),(9,5,'1-1101',200000.00,0.00,'Kas Tunai Bendahara'),(10,5,'2-1201',0.00,200000.00,'Liabilitas Titipan Tabungan Siswa'),(11,6,'1-1202',25000000.00,0.00,'Bank Penampung Dana BOS Reguler'),(12,6,'4-2101',0.00,25000000.00,'Pendapatan Dana BOS Reguler Pemerintah'),(13,7,'5-1101',5000000.00,0.00,'Beban Praktik Kejuruan & Workshop SMK'),(14,7,'1-1202',0.00,5000000.00,'Bank Penampung Dana BOS Reguler'),(15,8,'5-1201',3000000.00,0.00,'Beban Pemeliharaan Sarpras & Komputer'),(16,8,'1-1202',0.00,3000000.00,'Bank Penampung Dana BOS Reguler'),(17,9,'5-1501',450000.00,0.00,'Beban Administrasi & Operasional Kantor'),(18,9,'1-1101',0.00,450000.00,'Kas Tunai Bendahara'),(19,10,'5-1301',1000000.00,0.00,'Beban Honor & Gaji Guru'),(20,10,'1-1201',0.00,1000000.00,'Bank Giro Operasional SPP & Yayasan'),(21,11,'5-1301',800000.00,0.00,'Beban Honor & Gaji Guru'),(22,11,'1-1201',0.00,800000.00,'Bank Giro Operasional SPP & Yayasan'),(23,12,'1-1101',350000.00,0.00,'Kas Tunai Bendahara'),(24,12,'4-1101',0.00,350000.00,'Pendapatan SPP Bulanan Siswa'),(25,13,'1-1101',200000.00,0.00,'Kas Tunai Bendahara'),(26,13,'4-1301',0.00,200000.00,'Pendapatan Pendaftaran / PPDB'),(27,14,'2-1201',50000.00,0.00,'Liabilitas Titipan Tabungan Siswa Berkurang'),(28,14,'1-1101',0.00,50000.00,'Kas Tunai Bendahara'),(29,15,'1-1101',1500000.00,0.00,'Kas Tunai Bendahara'),(30,15,'4-3101',0.00,1500000.00,'Pendapatan Kas Masuk Lainnya / Non-BOS'),(31,16,'5-1501',750000.00,0.00,'Beban Administrasi & Operasional Kantor'),(32,16,'1-1101',0.00,750000.00,'Kas Tunai Bendahara'),(33,17,'1-1201',150000.00,0.00,'Bank Giro Operasional SPP & Yayasan'),(34,17,'4-1101',0.00,150000.00,'Pendapatan SPP Bulanan Siswa'),(35,18,'1-1101',100000.00,0.00,'Kas Tunai Bendahara'),(36,18,'2-1201',0.00,100000.00,'Liabilitas Titipan Tabungan Siswa');
/*!40000 ALTER TABLE `jurnal_detail` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jurnal_umum`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jurnal_umum` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entry_number` varchar(50) NOT NULL,
  `transaction_date` date NOT NULL,
  `reference_type` varchar(50) NOT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `fund_source` enum('BOS','YAYASAN_SPP','TABUNGAN_SISWA','KOMITE') NOT NULL,
  `description` text NOT NULL,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_by` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `entry_number` (`entry_number`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jurnal_umum` WRITE;
/*!40000 ALTER TABLE `jurnal_umum` DISABLE KEYS */;
INSERT INTO `jurnal_umum` (`id`, `entry_number`, `transaction_date`, `reference_type`, `reference_id`, `fund_source`, `description`, `total_amount`, `created_by`, `created_at`) VALUES (1,'JUR-20261028-001','2026-10-28','GAJI_GURU',1,'YAYASAN_SPP','Pembayaran Honor Guru Bpk. Budi Santoso, S.Pd (Oktober-2026, 20 Jam)',800000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(2,'JUR-20261028-002','2026-10-28','GAJI_GURU',3,'YAYASAN_SPP','Pembayaran Honor Guru Ibu Ratna Dewi, S.E (Oktober-2026, 20 Jam)',800000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(3,'JUR-20261101-001','2026-11-01','PENDAFTARAN',1,'YAYASAN_SPP','Penerimaan Uang Pendaftaran a.n Muhammad Rizky Pratama',200000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(4,'JUR-20261110-001','2026-11-10','TABUNGAN_SISWA',1,'TABUNGAN_SISWA','Setoran Tabungan a.n Muhammad Rizky Pratama',300000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(5,'JUR-20261112-001','2026-11-12','TABUNGAN_SISWA',3,'TABUNGAN_SISWA','Setoran Tabungan a.n Aulia Salsabila Putri',200000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(6,'JUR-20261115-001','2026-11-15','KAS_MASUK_LAINNYA',1,'BOS','Pencairan Dana BOS Reguler Tahap II TA 2026/2027',25000000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(7,'JUR-20261118-001','2026-11-18','BELANJA_BOS',1,'BOS','Realisasi Belanja BOS: Pengadaan Bahan Praktik Lab RPL & Komputer',5000000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(8,'JUR-20261125-001','2026-11-25','BELANJA_BOS',2,'BOS','Realisasi Belanja BOS: Pemeliharaan Ruang Kelas & Jaringan Internet',3000000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(9,'JUR-20261120-001','2026-11-20','PENGELUARAN_OPS',1,'YAYASAN_SPP','Pengeluaran ATK: Pembelian Kertas HVS, Spidol, dan Tinta Printer TU',450000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(10,'JUR-20261128-001','2026-11-28','GAJI_GURU',2,'YAYASAN_SPP','Pembayaran Honor Guru Bpk. Budi Santoso, S.Pd (November-2026, 25 Jam)',1000000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(11,'JUR-20261128-002','2026-11-28','GAJI_GURU',4,'YAYASAN_SPP','Pembayaran Honor Guru Ibu Ratna Dewi, S.E (November-2026, 20 Jam)',800000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(12,'JUR-20261201-001','2026-12-01','PEMBAYARAN_SPP',1,'YAYASAN_SPP','Penerimaan SPP Bulan November 2026 a.n Muhammad Rizky Pratama (KWT/SMK/2026/12/00001)',350000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(13,'JUR-20261201-002','2026-12-01','PENDAFTARAN',2,'YAYASAN_SPP','Penerimaan Uang Pendaftaran a.n Nadia Putri Ramadhani',200000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(14,'JUR-20261201-003','2026-12-01','TABUNGAN_SISWA',2,'TABUNGAN_SISWA','Penarikan Tabungan a.n Muhammad Rizky Pratama',50000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(15,'JUR-20261201-004','2026-12-01','KAS_MASUK_LAINNYA',2,'YAYASAN_SPP','Sewa Kantin/Koperasi: Penerimaan Sewa Kantin Sekolah Bulan Desember 2026',1500000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(16,'JUR-20261201-005','2026-12-01','PENGELUARAN_OPS',2,'YAYASAN_SPP','Pengeluaran Operasional: Pembayaran Tagihan Listrik PLN & Internet Fiber Sekolah',750000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(17,'JUR-20261202-001','2026-12-02','PEMBAYARAN_SPP',2,'YAYASAN_SPP','Penerimaan SPP Bulan November 2026 a.n Aulia Salsabila Putri (KWT/SMK/2026/12/00002)',150000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54'),(18,'JUR-20261202-002','2026-12-02','TABUNGAN_SISWA',4,'TABUNGAN_SISWA','Setoran Tabungan a.n Aulia Salsabila Putri',100000.00,'Ibu Siti Rahmawati, S.E','2026-12-03 15:39:54');
/*!40000 ALTER TABLE `jurnal_umum` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jurusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jurusan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `head_teacher` varchar(100) NOT NULL,
  `monthly_spp` decimal(15,2) NOT NULL DEFAULT 350000.00,
  `practice_fee` decimal(15,2) NOT NULL DEFAULT 150000.00,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jurusan` WRITE;
/*!40000 ALTER TABLE `jurusan` DISABLE KEYS */;
INSERT INTO `jurusan` (`id`, `code`, `name`, `head_teacher`, `monthly_spp`, `practice_fee`, `description`, `created_at`) VALUES (1,'RPL','Rekayasa Perangkat Lunak','Bpk. Budi Santoso, S.Pd',350000.00,150000.00,'Kompetensi Keahlian Pemrograman Web, Mobile, dan Basis Data','2026-12-03 15:39:54'),(2,'AKL','Akuntansi dan Keuangan Lembaga','Ibu Ratna Dewi, S.E',300000.00,100000.00,'Kompetensi Keahlian Pembukuan, Komputer Akuntansi, dan Perpajakan','2026-12-03 15:39:54');
/*!40000 ALTER TABLE `jurusan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kelas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(15) NOT NULL,
  `wali` varchar(50) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` (`id`, `nama`, `wali`, `keterangan`) VALUES (1,'X RPL 1','Bpk. Budi Santoso, S.Pd','Rombel Rekayasa Perangkat Lunak'),(2,'X AKL 1','Ibu Ratna Dewi, S.E','Rombel Akuntansi & Keuangan Lembaga');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `lainnya`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lainnya` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sekarang` varchar(15) NOT NULL,
  `time` date NOT NULL,
  `jenis` varchar(64) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `lainnya` WRITE;
/*!40000 ALTER TABLE `lainnya` DISABLE KEYS */;
INSERT INTO `lainnya` (`id`, `sekarang`, `time`, `jenis`, `keterangan`, `nominal`, `tanggal`) VALUES (1,'261115','2026-11-15','Dana BOS','Pencairan Dana BOS Reguler Tahap II TA 2026/2027',25000000.00,'2026-11-15 03:00:00'),(2,'261201','2026-12-01','Sewa Kantin/Koperasi','Penerimaan Sewa Kantin Sekolah Bulan Desember 2026',1500000.00,'2026-12-01 06:00:00');
/*!40000 ALTER TABLE `lainnya` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `laporan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `laporan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `saldo_awal` varchar(15) NOT NULL DEFAULT '0',
  `kas_masuk` varchar(15) DEFAULT '0',
  `kas_keluar` varchar(15) NOT NULL DEFAULT '0',
  `tanggal` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `laporan` WRITE;
/*!40000 ALTER TABLE `laporan` DISABLE KEYS */;
INSERT INTO `laporan` (`id`, `saldo_awal`, `kas_masuk`, `kas_keluar`, `tanggal`) VALUES (1,'45350000','0','0','2026-12-03');
/*!40000 ALTER TABLE `laporan` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tipe` enum('KM','KK') NOT NULL,
  `kode` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` (`id`, `nama`, `nominal`, `tipe`, `kode`) VALUES (1,'Uang SPP',70000.00,'KM','KM-0001'),(2,'Uang Ujian',50000.00,'KM','KM-0002'),(3,'Uang Snack',5000.00,'KM','KM-0003'),(4,'Uang Catering',15000.00,'KM','KM-0004'),(5,'Uang Pendaftaran',200000.00,'KM','KM-0005'),(6,'Pembayaran Gaji',40000.00,'KK','KK-0001');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pembayaran_sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pembayaran_sekolah` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `receipt_number` varchar(50) NOT NULL,
  `bill_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `cash_account_code` varchar(20) NOT NULL,
  `payment_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_method` enum('TUNAI','TRANSFER_BANK','QRIS') NOT NULL DEFAULT 'TUNAI',
  `note` text DEFAULT NULL,
  `received_by` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_number` (`receipt_number`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pembayaran_sekolah` WRITE;
/*!40000 ALTER TABLE `pembayaran_sekolah` DISABLE KEYS */;
INSERT INTO `pembayaran_sekolah` (`id`, `receipt_number`, `bill_id`, `student_id`, `cash_account_code`, `payment_date`, `amount`, `payment_method`, `note`, `received_by`, `created_at`) VALUES (1,'KWT/SMK/2026/12/00001',1,1,'1-1101','2026-12-01',350000.00,'TUNAI','Pembayaran SPP Bulan November 2026 Lunas','Ibu Siti Rahmawati, S.E','2026-12-01 09:00:00'),(2,'KWT/SMK/2026/12/00002',3,2,'1-1201','2026-12-02',150000.00,'TRANSFER_BANK','Pembayaran SPP Bulan November 2026 (KIP 50%)','Ibu Siti Rahmawati, S.E','2026-12-02 10:15:00');
/*!40000 ALTER TABLE `pembayaran_sekolah` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pendaftaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pendaftaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `time` date NOT NULL,
  `siswa` varchar(50) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pendaftaran` WRITE;
/*!40000 ALTER TABLE `pendaftaran` DISABLE KEYS */;
INSERT INTO `pendaftaran` (`id`, `nominal`, `time`, `siswa`, `tanggal`) VALUES (1,200000.00,'2026-11-01','Muhammad Rizky Pratama','2026-11-01 03:00:00'),(2,200000.00,'2026-12-01','Nadia Putri Ramadhani','2026-12-01 03:30:00');
/*!40000 ALTER TABLE `pendaftaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `pengeluaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pengeluaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `sekarang` varchar(10) NOT NULL,
  `time` date NOT NULL,
  `jenis` varchar(64) NOT NULL,
  `keterangan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `pengeluaran` WRITE;
/*!40000 ALTER TABLE `pengeluaran` DISABLE KEYS */;
INSERT INTO `pengeluaran` (`id`, `nominal`, `sekarang`, `time`, `jenis`, `keterangan`, `tanggal`) VALUES (1,450000.00,'261120','2026-11-20','ATK','Pembelian Kertas HVS, Spidol, dan Tinta Printer TU','2026-11-20 04:00:00'),(2,750000.00,'261201','2026-12-01','Operasional','Pembayaran Tagihan Listrik PLN & Internet Fiber Sekolah','2026-12-01 07:30:00');
/*!40000 ALTER TABLE `pengeluaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rekening_kas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rekening_kas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `bank_name` varchar(100) NOT NULL,
  `account_number` varchar(50) NOT NULL,
  `fund_type` enum('TUNAI','SPP_YAYASAN','DANA_BOS','TABUNGAN') NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rekening_kas` WRITE;
/*!40000 ALTER TABLE `rekening_kas` DISABLE KEYS */;
INSERT INTO `rekening_kas` (`id`, `code`, `name`, `bank_name`, `account_number`, `fund_type`, `balance`, `description`, `created_at`, `updated_at`) VALUES (1,'1-1101','Kas Tunai Bendahara Sekolah','KAS TUNAI','-','TUNAI',6600000.00,'Penerimaan harian tunai SPP, Pendaftaran, Kas Lainnya, dan Titipan Tabungan','2026-12-03 15:39:54','2026-12-03 15:39:54'),(2,'1-1201','Bank Giro Operasional SPP & Yayasan','Bank BNI','0234-5678-901','SPP_YAYASAN',21750000.00,'Rekening operasional SPP transfer dan pembayaran gaji/honor guru','2026-12-03 15:39:54','2026-12-03 15:39:54'),(3,'1-1202','Bank Rekening Khusus Dana BOS','Bank BJB','1002-3344-556','DANA_BOS',17000000.00,'Rekening penyaluran resmi Dana BOS Reguler Kemendikbudristek','2026-12-03 15:39:54','2026-12-03 15:39:54');
/*!40000 ALTER TABLE `rekening_kas` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rkas_anggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rkas_anggaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fiscal_year` varchar(20) NOT NULL,
  `snp_code` varchar(10) NOT NULL,
  `snp_name` varchar(150) NOT NULL,
  `activity_code` varchar(20) NOT NULL,
  `activity_name` varchar(255) NOT NULL,
  `fund_source` enum('BOS_REGULER','BOS_KINERJA','YAYASAN_SPP','KOMITE') NOT NULL DEFAULT 'BOS_REGULER',
  `allocated_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `realized_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('DRAFT','DISETUJUI','DITUTUP') NOT NULL DEFAULT 'DISETUJUI',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rkas_anggaran` WRITE;
/*!40000 ALTER TABLE `rkas_anggaran` DISABLE KEYS */;
INSERT INTO `rkas_anggaran` (`id`, `fiscal_year`, `snp_code`, `snp_name`, `activity_code`, `activity_name`, `fund_source`, `allocated_amount`, `realized_amount`, `remaining_amount`, `status`, `created_at`, `updated_at`) VALUES (1,'2026/2027','SNP-03','Standar Proses','RKAS-03-01','Pengadaan Bahan Praktik Lab RPL & Komputer','BOS_REGULER',15000000.00,5000000.00,10000000.00,'DISETUJUI','2026-12-03 15:39:54','2026-12-03 15:39:54'),(2,'2026/2027','SNP-06','Standar Sarana & Prasarana','RKAS-06-01','Pemeliharaan Ruang Kelas & Jaringan Internet','BOS_REGULER',10000000.00,3000000.00,7000000.00,'DISETUJUI','2026-12-03 15:39:54','2026-12-03 15:39:54');
/*!40000 ALTER TABLE `rkas_anggaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `rkas_belanja`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rkas_belanja` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `expense_number` varchar(50) NOT NULL,
  `budget_id` int(11) NOT NULL,
  `cash_account_code` varchar(20) NOT NULL,
  `expense_date` date NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `recipient` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `proof_file` varchar(255) DEFAULT NULL,
  `created_by` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `expense_number` (`expense_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `rkas_belanja` WRITE;
/*!40000 ALTER TABLE `rkas_belanja` DISABLE KEYS */;
/*!40000 ALTER TABLE `rkas_belanja` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `nis` varchar(15) NOT NULL,
  `nisn` varchar(10) DEFAULT NULL,
  `major_code` varchar(10) NOT NULL DEFAULT 'RPL',
  `sex` enum('Pria','Wanita') NOT NULL,
  `status` enum('Berhenti','Cuti','Aktif') NOT NULL,
  `wali` varchar(50) NOT NULL,
  `parent_email` varchar(100) DEFAULT NULL,
  `scholarship_status` enum('REGULER','KIP_SEKOLAH','PRESTASI','YATIM_PIATU') NOT NULL DEFAULT 'REGULER',
  `discount_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `user_id` int(11) DEFAULT NULL,
  `tempat` varchar(20) NOT NULL,
  `tanggal` date NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `kelas` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` (`id`, `name`, `nis`, `nisn`, `major_code`, `sex`, `status`, `wali`, `parent_email`, `scholarship_status`, `discount_percent`, `user_id`, `tempat`, `tanggal`, `alamat`, `kelas`) VALUES (1,'Muhammad Rizky Pratama','20260001','0081234501','RPL','Pria','Aktif','Bpk. Hendra Pratama','wali.rizky@gmail.com','REGULER',0.00,104,'Jakarta','2009-05-14','Jl. Pendidikan Kejuruan No. 12, Jakarta',1),(2,'Aulia Salsabila Putri','20260002','0081234502','AKL','Wanita','Aktif','Ibu Dewi Lestari','wali.aulia@gmail.com','KIP_SEKOLAH',50.00,105,'Bogor','2009-08-20','Jl. Melati Indah No. 08, Jakarta',2);
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `snack`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `snack` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` smallint(6) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `time` date NOT NULL,
  `waktu` date NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `snack` WRITE;
/*!40000 ALTER TABLE `snack` DISABLE KEYS */;
/*!40000 ALTER TABLE `snack` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `spp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` smallint(6) NOT NULL,
  `time` date NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `spp` WRITE;
/*!40000 ALTER TABLE `spp` DISABLE KEYS */;
/*!40000 ALTER TABLE `spp` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tabungan_mutasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tabungan_mutasi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `savings_id` int(11) NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `transaction_type` enum('SETOR','TARIK') NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `balance_after` decimal(15,2) NOT NULL DEFAULT 0.00,
  `cash_account_code` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `transaction_date` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `receipt_number` (`receipt_number`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tabungan_mutasi` WRITE;
/*!40000 ALTER TABLE `tabungan_mutasi` DISABLE KEYS */;
INSERT INTO `tabungan_mutasi` (`id`, `savings_id`, `receipt_number`, `transaction_type`, `amount`, `balance_after`, `cash_account_code`, `description`, `transaction_date`, `created_by`) VALUES (1,1,'SETOR-TAB-20261110-001','SETOR',300000.00,300000.00,'1-1101','Setoran awal tabungan siswa','2026-11-10 09:00:00','Ibu Siti Rahmawati, S.E'),(2,1,'TARIK-TAB-20261201-002','TARIK',50000.00,250000.00,'1-1101','Penarikan untuk pembelian alat praktik','2026-12-01 11:00:00','Ibu Siti Rahmawati, S.E'),(3,2,'SETOR-TAB-20261112-003','SETOR',200000.00,200000.00,'1-1101','Setoran awal tabungan siswa','2026-11-12 09:30:00','Ibu Siti Rahmawati, S.E'),(4,2,'SETOR-TAB-20261202-004','SETOR',100000.00,300000.00,'1-1101','Setoran tabungan mingguan siswa','2026-12-02 11:30:00','Ibu Siti Rahmawati, S.E');
/*!40000 ALTER TABLE `tabungan_mutasi` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tabungan_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tabungan_siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `account_number` varchar(30) NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('AKTIF','DIBEKUKAN','DITUTUP') NOT NULL DEFAULT 'AKTIF',
  `opened_at` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`),
  UNIQUE KEY `account_number` (`account_number`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tabungan_siswa` WRITE;
/*!40000 ALTER TABLE `tabungan_siswa` DISABLE KEYS */;
INSERT INTO `tabungan_siswa` (`id`, `student_id`, `account_number`, `balance`, `status`, `opened_at`, `created_at`, `updated_at`) VALUES (1,1,'TAB-SMK-2026-0001',250000.00,'AKTIF','2026-11-10','2026-11-10 09:00:00','2026-12-01 11:00:00'),(2,2,'TAB-SMK-2026-0002',300000.00,'AKTIF','2026-11-12','2026-11-12 09:30:00','2026-12-02 11:30:00');
/*!40000 ALTER TABLE `tabungan_siswa` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tagihan_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tagihan_siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `bill_number` varchar(50) NOT NULL,
  `student_id` int(11) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `bill_type` enum('SPP','PRAKTIK_SMK','PENDAFTARAN','LAINNYA') NOT NULL,
  `month` tinyint(2) DEFAULT NULL,
  `year` int(4) DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('UNPAID','PARTIAL','PAID') NOT NULL DEFAULT 'UNPAID',
  `due_date` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `bill_number` (`bill_number`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tagihan_siswa` WRITE;
/*!40000 ALTER TABLE `tagihan_siswa` DISABLE KEYS */;
INSERT INTO `tagihan_siswa` (`id`, `bill_number`, `student_id`, `academic_year`, `bill_type`, `month`, `year`, `title`, `amount`, `discount_amount`, `net_amount`, `paid_amount`, `status`, `due_date`, `created_at`, `updated_at`) VALUES (1,'SPP-202611-0001',1,'2026/2027','SPP',11,2026,'SPP Bulan November 2026',350000.00,0.00,350000.00,350000.00,'PAID','2026-11-10','2026-11-01 08:00:00','2026-12-01 09:00:00'),(2,'SPP-202612-0001',1,'2026/2027','SPP',12,2026,'SPP Bulan Desember 2026',350000.00,0.00,350000.00,0.00,'UNPAID','2026-12-10','2026-12-01 08:00:00','2026-12-01 08:00:00'),(3,'SPP-202611-0002',2,'2026/2027','SPP',11,2026,'SPP Bulan November 2026 (Potongan KIP 50%)',300000.00,150000.00,150000.00,150000.00,'PAID','2026-11-10','2026-11-01 08:00:00','2026-12-02 10:15:00'),(4,'SPP-202612-0002',2,'2026/2027','SPP',12,2026,'SPP Bulan Desember 2026 (Potongan KIP 50%)',300000.00,150000.00,150000.00,0.00,'UNPAID','2026-12-10','2026-12-01 08:00:00','2026-12-01 08:00:00');
/*!40000 ALTER TABLE `tagihan_siswa` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tahun_ajaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tahun_ajaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `year` varchar(20) NOT NULL,
  `semester` enum('Ganjil','Genap') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tahun_ajaran` WRITE;
/*!40000 ALTER TABLE `tahun_ajaran` DISABLE KEYS */;
INSERT INTO `tahun_ajaran` (`id`, `year`, `semester`, `is_active`, `created_at`) VALUES (1,'2026/2027','Ganjil',1,'2026-12-03 15:39:54'),(2,'2026/2027','Genap',0,'2026-12-03 15:39:54');
/*!40000 ALTER TABLE `tahun_ajaran` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `tanggal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tanggal` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tgl` date NOT NULL,
  `Keterangan` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `tanggal` WRITE;
/*!40000 ALTER TABLE `tanggal` DISABLE KEYS */;
/*!40000 ALTER TABLE `tanggal` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `temp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `temp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `nis` varchar(15) NOT NULL,
  `tempat` varchar(50) NOT NULL,
  `tanggal` date NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `wali` varchar(100) NOT NULL,
  `sex` enum('Pria','Wanita') NOT NULL,
  `status` enum('Non-Aktif','Aktif') NOT NULL,
  `kelas` tinyint(4) NOT NULL,
  `bayar` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `temp` WRITE;
/*!40000 ALTER TABLE `temp` DISABLE KEYS */;
INSERT INTO `temp` (`id`, `name`, `nis`, `tempat`, `tanggal`, `alamat`, `wali`, `sex`, `status`, `kelas`, `bayar`) VALUES (1,'Fajar Nugroho','20260003','Bekasi','2009-03-18','Jl. Harapan Jaya No. 05, Bekasi','Bpk. Agus Nugroho','Pria','Non-Aktif',0,0),(2,'Nadia Putri Ramadhani','20260004','Depok','2009-09-25','Jl. Margonda Raya No. 42, Depok','Ibu Rina Kusuma','Wanita','Non-Aktif',0,1);
/*!40000 ALTER TABLE `temp` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `ujian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ujian` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_siswa` smallint(6) NOT NULL,
  `nominal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `periode` varchar(20) NOT NULL,
  `time` date NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `ujian` WRITE;
/*!40000 ALTER TABLE `ujian` DISABLE KEYS */;
/*!40000 ALTER TABLE `ujian` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `auth_provider` varchar(50) NOT NULL DEFAULT 'local',
  `parent_email` varchar(100) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `role` int(11) NOT NULL,
  `active` enum('1','0') NOT NULL,
  `gambar` varchar(128) NOT NULL,
  `created_on` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `email`, `password`, `google_id`, `avatar`, `auth_provider`, `parent_email`, `name`, `role`, `active`, `gambar`, `created_on`) VALUES (101,'admin@smkn1akuntansi.sch.id','$2y$10$ZT9VkH.Rv3y9kevqS9ZbEeCXQKqaRIC9w8LMQLiiJfGa1PnH265X2',NULL,NULL,'local',NULL,'Bpk. Bambang Irawan, S.Kom',1,'1','user.png','2026-12-03 08:39:54'),(102,'bendahara@smkn1akuntansi.sch.id','$2y$10$ZT9VkH.Rv3y9kevqS9ZbEeCXQKqaRIC9w8LMQLiiJfGa1PnH265X2',NULL,NULL,'local',NULL,'Ibu Siti Rahmawati, S.E',2,'1','user.png','2026-12-03 08:39:54'),(103,'kepsek@smkn1akuntansi.sch.id','$2y$10$ZT9VkH.Rv3y9kevqS9ZbEeCXQKqaRIC9w8LMQLiiJfGa1PnH265X2',NULL,NULL,'local',NULL,'Drs. H. Ahmad Fauzi, M.Pd',3,'1','user.png','2026-12-03 08:39:54'),(104,'wali.rizky@gmail.com','$2y$10$ZT9VkH.Rv3y9kevqS9ZbEeCXQKqaRIC9w8LMQLiiJfGa1PnH265X2',NULL,NULL,'local','wali.rizky@gmail.com','Bpk. Hendra Pratama',4,'1','user.png','2026-12-03 08:39:54'),(105,'wali.aulia@gmail.com','$2y$10$ZT9VkH.Rv3y9kevqS9ZbEeCXQKqaRIC9w8LMQLiiJfGa1PnH265X2',NULL,NULL,'local','wali.aulia@gmail.com','Ibu Dewi Lestari',4,'1','user.png','2026-12-03 08:39:54');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

