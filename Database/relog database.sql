/*
 Navicat Premium Dump SQL

 Source Server         : relog database
 Source Server Type    : MySQL
 Source Server Version : 80030 (8.0.30)
 Source Host           : localhost:3306
 Source Schema         : relog database

 Target Server Type    : MySQL
 Target Server Version : 80030 (8.0.30)
 File Encoding         : 65001

 Date: 24/01/2026 13:40:14
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for admin
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin`  (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `email_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `password_admin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id_admin`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 8 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of admin
-- ----------------------------
INSERT INTO `admin` VALUES (1, 'admin1@gmail.com', 'admin1aja');
INSERT INTO `admin` VALUES (3, 'adminganteng@gmail.com', '$2y$10$.F4PNdMn8UH7excb6qEMz.Tm7zpaXTECHXz/eQ4xg40oJI3ThudOi');
INSERT INTO `admin` VALUES (4, 'raihan@gmail.com', '$2y$10$QyLGBL7ZUHCG2hg0oXiWL./7Y844e0ausgCbUkWdeW9bgDhrpgRtu');
INSERT INTO `admin` VALUES (5, 'admin3@gmail.com', '$2y$10$zgOKuzHeI1nkn9XTpwVt/.pHkYwnMdWiB7XZhbfljYiolxDTDmeA6');
INSERT INTO `admin` VALUES (6, 'naufaladmin@gmail.com', '$2y$10$DLcY2rGxiWLQQwEm1p3kKOZOLnrVpCmW/p3vBzEH.KGKvdQLsspla');
INSERT INTO `admin` VALUES (7, 'adminbaru@gmail.com', '$2y$10$cONTwfDmsP9wFh5tky9Iz.t7MwZjXCazhOyhmgN4XU0gqlfMy4bQ6');

-- ----------------------------
-- Table structure for pemesanan
-- ----------------------------
DROP TABLE IF EXISTS `pemesanan`;
CREATE TABLE `pemesanan`  (
  `id_pesanan` int NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `harga` int NULL DEFAULT NULL,
  `jumlah` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `tanggal_pemesanan` date NULL DEFAULT NULL,
  `tanggal_pengembalian` date NULL DEFAULT NULL,
  `status_pesanan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `gambar_pembayaran` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id_pesanan`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 25 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of pemesanan
-- ----------------------------
INSERT INTO `pemesanan` VALUES (11, 'Pallet Plastik', 'Rental', 75000, '5', '2024-12-29', '2024-12-31', 'sudah bayar', '6770b9ac10fd6.jpg');
INSERT INTO `pemesanan` VALUES (12, 'Rak Gudang', 'Beli', 16000000, '4', '2024-12-30', NULL, 'sudah bayar', '6770caa38806b.jpg');
INSERT INTO `pemesanan` VALUES (13, 'Pallet Plastik', 'Rental', 45000, '3', '2024-12-29', '2024-12-31', 'sudah bayar', '6770caec4b4f0.jpg');
INSERT INTO `pemesanan` VALUES (14, 'Pallet Plastik', 'Rental', 30000, '2', '2024-12-29', '2024-12-30', 'sudah bayar', '6771579e4817d.jpg');
INSERT INTO `pemesanan` VALUES (15, 'Pallet Plastik', 'Beli', 1500000, '5', '2024-12-29', NULL, 'sudah bayar', '67715b401acff.jpg');
INSERT INTO `pemesanan` VALUES (16, 'Troli Barang', 'Rental', 1600000, '2', '2025-02-28', '2025-03-01', 'sudah bayar', '67b2fe4b78b55.png');
INSERT INTO `pemesanan` VALUES (17, 'Pallet Plastik', 'Beli', 300000, '1', '2025-02-17', NULL, 'sudah bayar', '683462ee2fa5d.jpg');
INSERT INTO `pemesanan` VALUES (18, 'Troli Barang', 'Beli', 800000, '1', '2025-05-26', NULL, 'proses', '6834625839b3a.jpg');
INSERT INTO `pemesanan` VALUES (22, 'Container Box', 'Rental', 2500000, '5', '2025-05-26', '2025-05-29', 'sudah bayar', '68346aca346a4.jpg');

-- ----------------------------
-- Table structure for produk_admin
-- ----------------------------
DROP TABLE IF EXISTS `produk_admin`;
CREATE TABLE `produk_admin`  (
  `id_barang` int NOT NULL AUTO_INCREMENT,
  `nama_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `deskripsi_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `harga_barang_beli` int NULL DEFAULT NULL,
  `kondisi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `jumlah_barang` int NULL DEFAULT NULL,
  `gambar_barang` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `harga_barang_rental` int NULL DEFAULT NULL,
  PRIMARY KEY (`id_barang`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 29 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of produk_admin
-- ----------------------------
INSERT INTO `produk_admin` VALUES (15, 'Pallet Plastik', 'Palet yang digunakan untuk menyusun dan mengangkut barang. Terbuat dari plastik yang tahan lama dan ringan. Cocok untuk gudang dan distribusi logistik.', 300000, 'Baru', 28, 'gambarproduk/Pallet.jpg', 15000);
INSERT INTO `produk_admin` VALUES (16, 'Rak Gudang', 'Rak logistik besar berbahan besi yang digunakan untuk penyimpanan barang berat di gudang. Tersedia dalam berbagai ukuran dan kapasitas.', 4000000, 'Baru', 10, 'gambarproduk/Rak.jpg', 200000);
INSERT INTO `produk_admin` VALUES (17, 'Forklift', 'Alat berat yang digunakan untuk mengangkut dan memindahkan barang di gudang atau lokasi proyek. Tersedia dalam berbagai kapasitas angkat (1-5 ton).', 3000000, 'Baru', 7, 'gambarproduk/Forklift.jpg', 1000000);
INSERT INTO `produk_admin` VALUES (18, 'Troli Barang', 'Alat dorong manual untuk memindahkan barang kecil atau sedang. Terbuat dari bahan besi atau baja ringan.', 800000, 'Baru', 17, 'gambarproduk/Troli Barang.jpg', 20000);
INSERT INTO `produk_admin` VALUES (19, 'Container Box', 'Peti kemas untuk pengangkutan barang dalam jumlah besar. Cocok untuk kebutuhan ekspor, impor, dan distribusi logistik.', 50000000, 'Baru', 2, 'gambarproduk/Container Box.jpg', 500000);
INSERT INTO `produk_admin` VALUES (20, 'Conveyor Belt', 'Sistem ban berjalan untuk memindahkan barang secara otomatis di gudang atau pabrik. Mudah dipasang dan dipindahkan.', 15000000, 'Baru', 5, 'gambarproduk/Conveyor Belt.jpg', 800000);
INSERT INTO `produk_admin` VALUES (21, 'Truk Box', 'Kendaraan logistik yang digunakan untuk pengangkutan barang. Tersedia dalam berbagai ukuran (kecil hingga besar).', 0, 'Baru', 7, 'gambarproduk/Truk Box.jpg', 2500000);
INSERT INTO `produk_admin` VALUES (23, 'Crane Portable', 'Alat angkat untuk barang berat, biasanya digunakan di lokasi konstruksi kecil atau gudang.', 2500000, 'Baru', 9, 'gambarproduk/Crane Portable.jpg', 40000000);
INSERT INTO `produk_admin` VALUES (24, 'Genset Portable', 'Generator listrik untuk mendukung operasional di lokasi logistik yang membutuhkan sumber daya listrik tambahan.', 6000000, 'Baru', 5, 'gambarproduk/Genset Portable.png', 200000);
INSERT INTO `produk_admin` VALUES (26, 'Palet Plastik', 'Palet plastik untuk menyusun barang', 200000, 'Baru', 50, 'gambar/produk/Wrap Plastic.jpg', 10000);
INSERT INTO `produk_admin` VALUES (28, 'Troli', 'untuk mengangkut barang', 250000, 'Baru', 25, 'gambarproduk/Troli Barang.png', 100000);

-- ----------------------------
-- Table structure for profile
-- ----------------------------
DROP TABLE IF EXISTS `profile`;
CREATE TABLE `profile`  (
  `id_customer` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `phone` double NULL DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `bio` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `nama_lengkap` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `phone_number` double NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  `ulangi_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NULL DEFAULT NULL,
  PRIMARY KEY (`id_customer`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 17 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_0900_ai_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of profile
-- ----------------------------
INSERT INTO `profile` VALUES (1, NULL, 'Abdullah Baso', 'naufal@gmail.com', 8385411, 'Admin', 'ada', 'Naufal', 838664, '$2y$10$cWvSeB6/y4xIcoG/r0n.j.EJEeiOdk5wlogFP8Vr7VZciXeDfw44i', 'naufalaja1');
INSERT INTO `profile` VALUES (5, NULL, 'Abdullah Baso', 'naufal1@gmail.com', 8385523, 'Customer', 'Belanja apa aja', 'Naufal ', 83382671, '$2y$10$TFLnfpvvjKUqrwOXY7Qgn.OLb..zHued.KzHyztG/eJv.qxT2mBG6', 'naufal1aja');
INSERT INTO `profile` VALUES (6, NULL, 'alfaridzi', 'raihan@gmail.com', 8322231, 'customer', '', 'Raihan', 8333251, '$2y$10$bIVVufpADmEJTcZEEqToeeJF0lwyqZ7Bcy9GGfEOeHosSwOaMHOHa', 'raihanrelog');
INSERT INTO `profile` VALUES (7, NULL, NULL, 'adit@gmail.com', NULL, NULL, NULL, 'adit', 9333821, '$2y$10$fL5cBveTqAVOFe7AGLUpu.pjT51Er9qPOZNyWlU4RCOVmpx.xv0nm', 'adit10');
INSERT INTO `profile` VALUES (9, NULL, 'Alfaridzi Bogor', 'raihanbogor@gmail.com', 89322321, 'Maharaja', 'Ya', 'Raihan', 895361610051, '$2y$10$bYE5aXDl.rFPTErqKl6z3.XeNVsYIkWw5PfCKbicHoJgsLYu0LQfS', 'naufalrelog');
INSERT INTO `profile` VALUES (10, NULL, 'alfaridzi', 'raihanrelog@gmail.com', 83854111, 'bebas', 'pelanggan biasa', 'Raihan', 888333222, '$2y$10$9iS4k/Kx0D5j3AyP4vAuhueoJnRcCxDmyo9XPzrB/p/lb/Joj.24e', '12345');
INSERT INTO `profile` VALUES (12, NULL, NULL, 'raihan25@gmail.com', NULL, NULL, NULL, 'Raihan Alfaridzi', 838555642, '$2y$10$9wli/X9bOdfOeyCy7gttw.33YzmAzACOLWHqUhQlraRl9yqC4LCDO', '12345678');
INSERT INTO `profile` VALUES (13, NULL, NULL, 'raihan25@gmail.com', NULL, NULL, NULL, 'Raihan Alfaridzi', 97373231, '$2y$10$6mUEgmq0GxvSYR7eNaFSQOhVJjnYWxaFR9PFCe0NqGM8jW3gW7lEu', '12345678');
INSERT INTO `profile` VALUES (14, NULL, NULL, 'raihan25@gmail.com', NULL, NULL, NULL, 'Raihan Alfaridzi', 87764213, '$2y$10$giPWU4gCMRiJ.QZPMgoro.OmxKAZUak.seCIstSCKY8GsCi4jPiZW', '12345678');
INSERT INTO `profile` VALUES (15, NULL, NULL, 'raihan25@gmail.com', NULL, NULL, NULL, 'Raihan Alfaridzi', 87732135, '$2y$10$VNFYM0Qd.3266tlMbHGRKO2VJX0snPEDrZ0tjtBe.Iw8yPCpqdmI.', '12345678');
INSERT INTO `profile` VALUES (16, NULL, NULL, 'andara@gmail.com', NULL, NULL, NULL, 'andara', 99392932, '$2y$10$nFtNbZNxp.42dBqHUwa1yOzfvugpmLmZA1s6vMgqvJE0MABopABIK', 'andara1');

SET FOREIGN_KEY_CHECKS = 1;
