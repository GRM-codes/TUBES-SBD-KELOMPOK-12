CREATE DATABASE IF NOT EXISTS `toko_elektro_tubes`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_0900_ai_ci;

USE `toko_elektro_tubes`;

CREATE TABLE IF NOT EXISTS `pelanggan` (
  `id_pelanggan` INT NOT NULL AUTO_INCREMENT,
  `nama_pelanggan` VARCHAR(100) NOT NULL,
  `no_telepon` VARCHAR(20) DEFAULT NULL,
  `kota` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`id_pelanggan`),
  KEY `idx_pelanggan_kota` (`kota`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `produk` (
  `id_produk` INT NOT NULL AUTO_INCREMENT,
  `sku` VARCHAR(30) NOT NULL,
  `nama_produk` VARCHAR(150) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `harga` DECIMAL(12,2) NOT NULL,
  `stok` INT NOT NULL,
  PRIMARY KEY (`id_produk`),
  UNIQUE KEY `uk_produk_sku` (`sku`),
  KEY `idx_produk_kategori_stok` (`kategori`, `stok`),
  CONSTRAINT `chk_produk_harga_nonnegatif` CHECK (`harga` >= 0),
  CONSTRAINT `chk_produk_stok_nonnegatif` CHECK (`stok` >= 0)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `transaksi` (
  `id_transaksi` INT NOT NULL AUTO_INCREMENT,
  `id_pelanggan` INT NOT NULL,
  `tanggal_transaksi` DATETIME NOT NULL,
  `total_bayar` DECIMAL(14,2) NOT NULL,
  `metode_pembayaran` VARCHAR(30) NOT NULL,
  `status_transaksi` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id_transaksi`),
  KEY `id_pelanggan` (`id_pelanggan`),
  KEY `idx_transaksi_metode_status` (`metode_pembayaran`, `status_transaksi`),
  CONSTRAINT `fk_transaksi_pelanggan`
    FOREIGN KEY (`id_pelanggan`)
    REFERENCES `pelanggan` (`id_pelanggan`),
  CONSTRAINT `chk_transaksi_total_nonnegatif` CHECK (`total_bayar` >= 0)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id_detail` INT NOT NULL AUTO_INCREMENT,
  `id_transaksi` INT NOT NULL,
  `id_produk` INT NOT NULL,
  `jumlah` INT NOT NULL,
  `harga_satuan` DECIMAL(12,2) NOT NULL,
  `subtotal` DECIMAL(14,2) NOT NULL,
  PRIMARY KEY (`id_detail`),
  KEY `id_transaksi` (`id_transaksi`),
  KEY `id_produk` (`id_produk`),
  CONSTRAINT `fk_detail_transaksi_transaksi`
    FOREIGN KEY (`id_transaksi`)
    REFERENCES `transaksi` (`id_transaksi`),
  CONSTRAINT `fk_detail_transaksi_produk`
    FOREIGN KEY (`id_produk`)
    REFERENCES `produk` (`id_produk`),
  CONSTRAINT `chk_detail_jumlah_positif` CHECK (`jumlah` > 0),
  CONSTRAINT `chk_detail_harga_nonnegatif` CHECK (`harga_satuan` >= 0),
  CONSTRAINT `chk_detail_subtotal_nonnegatif` CHECK (`subtotal` >= 0)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_0900_ai_ci;