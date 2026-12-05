CREATE DATABASE IF NOT EXISTS db_ppdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ppdb;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pendaftaran;
DROP TABLE IF EXISTS admin;
DROP TABLE IF EXISTS kuota_jurusan;
DROP TABLE IF EXISTS pengumuman;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admin (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB;

CREATE TABLE kuota_jurusan (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_jurusan ENUM('RPL','TKJ') NOT NULL,
    jumlah_kuota INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kuota_nama_jurusan (nama_jurusan),
    CONSTRAINT chk_jumlah_kuota_nonnegative CHECK (jumlah_kuota >= 0)
) ENGINE=InnoDB;

CREATE TABLE pendaftaran (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nomor_pendaftaran VARCHAR(24) NOT NULL,
    nama_lengkap VARCHAR(120) NOT NULL,
    nisn CHAR(10) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    alamat TEXT NOT NULL,
    asal_sekolah VARCHAR(160) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    jurusan ENUM('RPL','TKJ') NOT NULL,
    status ENUM('Menunggu','Diterima','Ditolak') NOT NULL DEFAULT 'Menunggu',
    tanggal_daftar TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pendaftaran_nomor (nomor_pendaftaran),
    UNIQUE KEY uq_pendaftaran_nisn (nisn),
    KEY idx_pendaftaran_jurusan_status (jurusan, status),
    KEY idx_pendaftaran_tanggal (tanggal_daftar),
    KEY idx_pendaftaran_nama (nama_lengkap),
    CONSTRAINT fk_pendaftaran_kuota_jurusan FOREIGN KEY (jurusan)
        REFERENCES kuota_jurusan (nama_jurusan) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE pengumuman (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    judul VARCHAR(180) NOT NULL,
    isi TEXT NOT NULL,
    tanggal_dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_pengumuman_tanggal (tanggal_dibuat)
) ENGINE=InnoDB;

INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$EssuRGaOtdjw7H.NnAm2Yu/jid8fI91Qtszio3NqzYhhyvmPT/55K', 'Administrator PPDB');

INSERT INTO kuota_jurusan (nama_jurusan, jumlah_kuota) VALUES ('RPL', 60), ('TKJ', 60);
