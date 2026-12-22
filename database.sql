-- Tabel untuk RENTAL-KENDARAAN-MULTI. Jalankan sekali di database kosong.
CREATE TABLE users (
    id_user INT AUTO_INCREMENT NOT NULL,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(255) NOT NULL,
    UNIQUE INDEX UNIQ_1483A5E9E7927C74 (email),
    PRIMARY KEY(id_user)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;

CREATE TABLE kendaraan (
    id_kendaraan INT AUTO_INCREMENT NOT NULL,
    nama_kendaraan VARCHAR(255) NOT NULL,
    merk VARCHAR(255) NOT NULL,
    jenis VARCHAR(255) NOT NULL,
    harga_sewa NUMERIC(12, 2) NOT NULL,
    status VARCHAR(255) NOT NULL,
    PRIMARY KEY(id_kendaraan)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;

CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT NOT NULL,
    nama VARCHAR(255) NOT NULL,
    alamat LONGTEXT NOT NULL,
    no_hp VARCHAR(255) NOT NULL,
    nomor_identitas VARCHAR(255) NOT NULL,
    UNIQUE INDEX UNIQ_1A984E40BCE0CABC (nomor_identitas),
    PRIMARY KEY(id_pelanggan)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;

CREATE TABLE pembayaran (
    id_pembayaran INT AUTO_INCREMENT NOT NULL,
    id_transaksi INT DEFAULT NULL,
    tanggal_bayar DATE NOT NULL,
    jumlah NUMERIC(14, 2) NOT NULL,
    metode_pembayaran VARCHAR(255) NOT NULL,
    status VARCHAR(255) NOT NULL,
    UNIQUE INDEX UNIQ_6199A503732F58B7 (id_transaksi),
    PRIMARY KEY(id_pembayaran)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;

CREATE TABLE transaksi_sewa (
    id_transaksi INT AUTO_INCREMENT NOT NULL,
    id_user INT DEFAULT NULL,
    id_pelanggan INT DEFAULT NULL,
    id_kendaraan INT DEFAULT NULL,
    tanggal_sewa DATE NOT NULL,
    tanggal_kembali DATE NOT NULL,
    lama_sewa INT NOT NULL,
    total_harga NUMERIC(14, 2) NOT NULL,
    status VARCHAR(255) NOT NULL,
    INDEX IDX_B70772E66B3CA4B (id_user),
    INDEX IDX_B70772E69AADF267 (id_pelanggan),
    INDEX IDX_B70772E69270E29F (id_kendaraan),
    PRIMARY KEY(id_transaksi)
) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB;

ALTER TABLE pembayaran ADD CONSTRAINT FK_6199A503732F58B7 FOREIGN KEY (id_transaksi) REFERENCES transaksi_sewa (id_transaksi);
ALTER TABLE transaksi_sewa ADD CONSTRAINT FK_B70772E66B3CA4B FOREIGN KEY (id_user) REFERENCES users (id_user);
ALTER TABLE transaksi_sewa ADD CONSTRAINT FK_B70772E69AADF267 FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan);
ALTER TABLE transaksi_sewa ADD CONSTRAINT FK_B70772E69270E29F FOREIGN KEY (id_kendaraan) REFERENCES kendaraan (id_kendaraan);
