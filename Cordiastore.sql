/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 8.0.30 : Database - db_cordia
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_cordia` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_cordia`;

/*Table structure for table `tb_barang` */

DROP TABLE IF EXISTS `tb_barang`;

CREATE TABLE `tb_barang` (
  `berat_barang` decimal(10,0) DEFAULT NULL,
  `nama_barang` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_barang` */

insert  into `tb_barang`(`berat_barang`,`nama_barang`) values 
(24,'Cincin a'),
(25,'kalung a'),
(24,'kalung b'),
(15,'gelang q');

/*Table structure for table `tb_cabang` */

DROP TABLE IF EXISTS `tb_cabang`;

CREATE TABLE `tb_cabang` (
  `id_cabang` int NOT NULL AUTO_INCREMENT,
  `nama_cabang` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`id_cabang`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_cabang` */

insert  into `tb_cabang`(`id_cabang`,`nama_cabang`) values 
(11,'Denpasar'),
(12,'Jimbaran'),
(13,'Singaraja');

/*Table structure for table `tb_pembeli` */

DROP TABLE IF EXISTS `tb_pembeli`;

CREATE TABLE `tb_pembeli` (
  `id_pembeli` int NOT NULL AUTO_INCREMENT,
  `kode` char(12) DEFAULT NULL,
  `nama_pembeli` varchar(200) DEFAULT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `telp` char(15) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `barang` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `cabang` int DEFAULT NULL,
  PRIMARY KEY (`id_pembeli`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tb_pembeli` */

insert  into `tb_pembeli`(`id_pembeli`,`kode`,`nama_pembeli`,`alamat`,`telp`,`email`,`barang`,`jumlah`,`cabang`) values 
(42,'234','Indri Magul','Tukad Pulet','081292829033','indrimgl24@gmail.com',25,2,11),
(43,'235','Andi Dima','Tukad Citarum','0812345678910','andi@email.com',15,2,12);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
