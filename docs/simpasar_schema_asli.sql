-- SIMPASAR Database Schema
-- Target: MariaDB 10.6+ (InnoDB, utf8mb4)
-- 15 tables. Run on an empty database.
-- Review local tariff rules, SKRD numbering scope, and legal document fields before production.

CREATE DATABASE IF NOT EXISTS simpasar
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE simpasar;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS user_deletion_requests;
DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS ledger_entries;
DROP TABLE IF EXISTS facility_report_photos;
DROP TABLE IF EXISTS facility_reports;
DROP TABLE IF EXISTS permits;
DROP TABLE IF EXISTS retribution_payments;
DROP TABLE IF EXISTS skrd_documents;
DROP TABLE IF EXISTS retribution_tariffs;
DROP TABLE IF EXISTS rental_requests;
DROP TABLE IF EXISTS merchants;
DROP TABLE IF EXISTS market_slots;
DROP TABLE IF EXISTS market_zones;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS markets;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE markets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_pasar VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(150) NOT NULL,
    kelas ENUM('I','II','III') NOT NULL,
    alamat TEXT NOT NULL,
    luas_m2 DECIMAL(12,2) NULL,
    nama_uptd VARCHAR(150) NULL,
    rekening_pembayaran TEXT NULL,
    status ENUM('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pasar BIGINT UNSIGNED NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telepon VARCHAR(20) NULL UNIQUE,
    kata_sandi VARCHAR(255) NOT NULL,
    peran ENUM('pedagang','admin','super_admin') NOT NULL,
    status ENUM('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif',
    path_tanda_tangan VARCHAR(255) NULL,
    tanda_tangan_diperbarui_pada TIMESTAMP NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_market FOREIGN KEY (id_pasar) REFERENCES markets(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_users_market_role (id_pasar, peran)
) ENGINE=InnoDB;

CREATE TABLE market_zones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pasar BIGINT UNSIGNED NOT NULL,
    nama_zona VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_zones_market FOREIGN KEY (id_pasar) REFERENCES markets(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    UNIQUE KEY uq_zone_name_per_market (id_pasar, nama_zona)
) ENGINE=InnoDB;

CREATE TABLE market_slots (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_zona BIGINT UNSIGNED NOT NULL,
    kode_slot VARCHAR(50) NOT NULL,
    nomor_slot VARCHAR(50) NOT NULL,
    jenis_fasilitas ENUM('toko','kios','los','pelataran') NOT NULL,
    luas_m2 DECIMAL(10,2) NOT NULL,
    status_hunian ENUM('kosong','dipesan','dihuni') NOT NULL DEFAULT 'kosong',
    status_kondisi ENUM('baik','rusak','pemeliharaan') NOT NULL DEFAULT 'baik',
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_slots_zone FOREIGN KEY (id_zona) REFERENCES market_zones(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    UNIQUE KEY uq_slot_number_per_zone (id_zona, nomor_slot),
    UNIQUE KEY uq_slot_code_per_zone (id_zona, kode_slot),
    INDEX idx_slots_availability (id_zona, status_hunian, jenis_fasilitas)
) ENGINE=InnoDB;

CREATE TABLE merchants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pengguna BIGINT UNSIGNED NOT NULL UNIQUE,
    nik CHAR(16) NOT NULL UNIQUE,
    nama VARCHAR(150) NOT NULL,
    npwrd VARCHAR(50) NULL UNIQUE,
    foto_ktp VARCHAR(255) NOT NULL,
    alamat TEXT NULL,
    whatsapp VARCHAR(20) NULL,
    komoditas VARCHAR(100) NULL,
    status_verifikasi ENUM('tertunda','terverifikasi','ditolak') NOT NULL DEFAULT 'tertunda',
    diverifikasi_oleh BIGINT UNSIGNED NULL,
    diverifikasi_pada TIMESTAMP NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_merchants_user FOREIGN KEY (id_pengguna) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_merchants_verified_by FOREIGN KEY (diverifikasi_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE rental_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pengguna BIGINT UNSIGNED NOT NULL,
    id_slot BIGINT UNSIGNED NOT NULL,
    id_izin_saat_ini BIGINT UNSIGNED NULL,
    jenis_pengajuan ENUM('baru','perpanjangan') NOT NULL DEFAULT 'baru',
    status ENUM('tertunda','disetujui','ditolak','dibatalkan') NOT NULL DEFAULT 'tertunda',
    diajukan_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    disetujui_oleh BIGINT UNSIGNED NULL,
    disetujui_pada TIMESTAMP NULL,
    alasan_penolakan TEXT NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_requests_user FOREIGN KEY (id_pengguna) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_requests_slot FOREIGN KEY (id_slot) REFERENCES market_slots(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_requests_approved_by FOREIGN KEY (disetujui_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_requests_slot_status (id_slot, status),
    INDEX idx_requests_user_status (id_pengguna, status),
    INDEX idx_requests_current_permit (id_izin_saat_ini)
) ENGINE=InnoDB;

CREATE TABLE retribution_tariffs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kelas_pasar ENUM('I','II','III') NOT NULL,
    jenis_fasilitas ENUM('toko','kios','los','pelataran') NOT NULL,
    tarif_per_m2 DECIMAL(14,2) NOT NULL,
    jenis_periode ENUM('bulanan') NOT NULL DEFAULT 'bulanan',
    berlaku_dari DATE NOT NULL,
    berlaku_sampai DATE NULL,
    dasar_hukum TEXT NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_tariff_rate_positive CHECK (tarif_per_m2 >= 0),
    CONSTRAINT chk_tariff_dates CHECK (berlaku_sampai IS NULL OR berlaku_sampai >= berlaku_dari),
    UNIQUE KEY uq_tariff_start (kelas_pasar, jenis_fasilitas, jenis_periode, berlaku_dari),
    INDEX idx_tariff_lookup (kelas_pasar, jenis_fasilitas, berlaku_dari, berlaku_sampai)
) ENGINE=InnoDB;

CREATE TABLE skrd_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan_sewa BIGINT UNSIGNED NOT NULL UNIQUE,
    id_pedagang BIGINT UNSIGNED NOT NULL,
    id_pasar BIGINT UNSIGNED NOT NULL,
    id_slot BIGINT UNSIGNED NOT NULL,
    id_tarif BIGINT UNSIGNED NOT NULL,
    ditandatangani_oleh BIGINT UNSIGNED NOT NULL,
    snapshot_npwrd VARCHAR(50) NOT NULL,
    nomor_dokumen VARCHAR(100) NOT NULL UNIQUE,
    urutan_dokumen INT UNSIGNED NOT NULL,
    snapshot_kode_pasar VARCHAR(30) NOT NULL,
    snapshot_kode_slot VARCHAR(50) NOT NULL,
    diterbitkan_pada DATETIME NOT NULL,
    deskripsi_objek TEXT NOT NULL,
    awal_periode DATE NOT NULL,
    akhir_periode DATE NOT NULL,
    snapshot_kelas_pasar ENUM('I','II','III') NOT NULL,
    tarif_per_m2 DECIMAL(14,2) NOT NULL,
    luas_m2 DECIMAL(10,2) NOT NULL,
    jumlah_total DECIMAL(14,2) NOT NULL,
    terbilang TEXT NOT NULL,
    jatuh_tempo DATE NOT NULL,
    snapshot_rekening_pembayaran TEXT NULL,
    snapshot_dasar_hukum JSON NULL,
    path_snapshot_tanda_tangan VARCHAR(255) NOT NULL,
    status ENUM('belum_dibayar','dibayar','kedaluwarsa','dibatalkan') NOT NULL DEFAULT 'belum_dibayar',
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_skrd_request FOREIGN KEY (id_pengajuan_sewa) REFERENCES rental_requests(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_skrd_merchant FOREIGN KEY (id_pedagang) REFERENCES merchants(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_skrd_market FOREIGN KEY (id_pasar) REFERENCES markets(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_skrd_slot FOREIGN KEY (id_slot) REFERENCES market_slots(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_skrd_tariff FOREIGN KEY (id_tarif) REFERENCES retribution_tariffs(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_skrd_signer FOREIGN KEY (ditandatangani_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_skrd_period CHECK (akhir_periode >= awal_periode),
    CONSTRAINT chk_skrd_amount CHECK (jumlah_total >= 0),
    CONSTRAINT chk_skrd_area CHECK (luas_m2 > 0),
    UNIQUE KEY uq_skrd_slot_sequence (id_pasar, id_slot, urutan_dokumen),
    INDEX idx_skrd_merchant_period (id_pedagang, awal_periode, akhir_periode),
    INDEX idx_skrd_market_status (id_pasar, status)
) ENGINE=InnoDB;

CREATE TABLE retribution_payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_skrd BIGINT UNSIGNED NOT NULL,
    id_referensi VARCHAR(100) NOT NULL UNIQUE,
    jumlah DECIMAL(14,2) NOT NULL,
    kode_qr TEXT NULL,
    dibuat_pada_qris DATETIME NOT NULL,
    kedaluwarsa_pada DATETIME NOT NULL,
    dibayar_pada DATETIME NULL,
    status ENUM('tertunda','berhasil','kedaluwarsa','gagal') NOT NULL DEFAULT 'tertunda',
    id_transaksi_penyedia VARCHAR(150) NULL UNIQUE,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_skrd FOREIGN KEY (id_skrd) REFERENCES skrd_documents(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_payment_amount CHECK (jumlah >= 0),
    INDEX idx_payments_skrd_status (id_skrd, status)
) ENGINE=InnoDB;

CREATE TABLE permits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_skrd BIGINT UNSIGNED NOT NULL UNIQUE,
    id_pedagang BIGINT UNSIGNED NOT NULL,
    id_slot BIGINT UNSIGNED NOT NULL,
    id_izin_sebelumnya BIGINT UNSIGNED NULL,
    nomor_izin VARCHAR(100) NOT NULL UNIQUE,
    tanggal_terbit DATE NOT NULL,
    berlaku_dari DATE NOT NULL,
    berlaku_sampai DATE NOT NULL,
    status ENUM('aktif','kedaluwarsa','dicabut') NOT NULL DEFAULT 'aktif',
    diterbitkan_oleh BIGINT UNSIGNED NOT NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_permits_skrd FOREIGN KEY (id_skrd) REFERENCES skrd_documents(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_permits_merchant FOREIGN KEY (id_pedagang) REFERENCES merchants(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_permits_slot FOREIGN KEY (id_slot) REFERENCES market_slots(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_permits_previous FOREIGN KEY (id_izin_sebelumnya) REFERENCES permits(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_permits_issuer FOREIGN KEY (diterbitkan_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_permit_dates CHECK (berlaku_sampai >= berlaku_dari),
    INDEX idx_permits_merchant_status (id_pedagang, status),
    INDEX idx_permits_slot_status (id_slot, status)
) ENGINE=InnoDB;

-- Tambahan constraint referensi untuk perpanjangan sewa (berlaku berputar pada tabel permits)
ALTER TABLE rental_requests
    ADD CONSTRAINT fk_requests_current_permit
    FOREIGN KEY (id_izin_saat_ini) REFERENCES permits(id)
    ON UPDATE CASCADE ON DELETE RESTRICT;

CREATE TABLE facility_reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedagang BIGINT UNSIGNED NOT NULL,
    id_slot BIGINT UNSIGNED NULL,
    deskripsi TEXT NOT NULL,
    status ENUM('dilaporkan','diproses','selesai','ditolak') NOT NULL DEFAULT 'dilaporkan',
    ditangani_oleh BIGINT UNSIGNED NULL,
    dilaporkan_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    diselesaikan_pada DATETIME NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_facility_reports_merchant FOREIGN KEY (id_pedagang) REFERENCES merchants(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_facility_reports_slot FOREIGN KEY (id_slot) REFERENCES market_slots(id)
      ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_facility_reports_handler FOREIGN KEY (ditangani_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_facility_reports_status (status, dilaporkan_pada)
) ENGINE=InnoDB;

CREATE TABLE facility_report_photos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_laporan_fasilitas BIGINT UNSIGNED NOT NULL,
    path_foto VARCHAR(255) NOT NULL,
    diunggah_oleh BIGINT UNSIGNED NOT NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_report_photos_report FOREIGN KEY (id_laporan_fasilitas) REFERENCES facility_reports(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_report_photos_uploader FOREIGN KEY (diunggah_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_report_photos_report (id_laporan_fasilitas)
) ENGINE=InnoDB;

CREATE TABLE ledger_entries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pembayaran BIGINT UNSIGNED NOT NULL UNIQUE,
    jenis_entri ENUM('kredit','debit') NOT NULL,
    jumlah DECIMAL(14,2) NOT NULL,
    nomor_referensi VARCHAR(100) NULL,
    deskripsi TEXT NULL,
    dicatat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ledger_payment FOREIGN KEY (id_pembayaran) REFERENCES retribution_payments(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_ledger_amount CHECK (jumlah >= 0),
    INDEX idx_ledger_recorded_at (dicatat_pada)
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pengguna BIGINT UNSIGNED NULL,
    aksi VARCHAR(100) NOT NULL,
    nama_tabel VARCHAR(100) NULL,
    id_rekaman BIGINT UNSIGNED NULL,
    nilai_lama JSON NULL,
    nilai_baru JSON NULL,
    alamat_ip VARCHAR(45) NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_audit_user FOREIGN KEY (id_pengguna) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_audit_user_created (id_pengguna, dibuat_pada),
    INDEX idx_audit_record (nama_tabel, id_rekaman)
) ENGINE=InnoDB;

CREATE TABLE user_deletion_requests (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pengguna BIGINT UNSIGNED NOT NULL,
    diminta_oleh BIGINT UNSIGNED NOT NULL,
    alasan TEXT NOT NULL,
    status ENUM('tertunda','disetujui','ditolak') NOT NULL DEFAULT 'tertunda',
    diputuskan_oleh BIGINT UNSIGNED NULL,
    diputuskan_pada DATETIME NULL,
    dibuat_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    diperbarui_pada TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_deletion_target FOREIGN KEY (id_pengguna) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_deletion_requester FOREIGN KEY (diminta_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_deletion_decider FOREIGN KEY (diputuskan_oleh) REFERENCES users(id)
      ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_deletion_status (status, dibuat_pada)
) ENGINE=InnoDB;