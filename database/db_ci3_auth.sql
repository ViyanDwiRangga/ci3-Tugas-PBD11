CREATE DATABASE IF NOT EXISTS db_ci3_auth
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_ci3_auth;

CREATE TABLE IF NOT EXISTS users (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name             VARCHAR(100) NOT NULL,
  email            VARCHAR(150) NOT NULL,
  password         VARCHAR(255) NOT NULL,
  reset_token      VARCHAR(64)  NULL DEFAULT NULL,
  reset_expires_at DATETIME     NULL DEFAULT NULL,
  created_at       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email),
  KEY idx_users_reset_token (reset_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------
-- Pertemuan 12-13: tabel mahasiswa untuk pencarian & update via AJAX.
-- Aman dijalankan ulang (IF NOT EXISTS + INSERT IGNORE pada id tetap).
-- ------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS mahasiswa (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  nim   VARCHAR(20)  NOT NULL,
  nama  VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO mahasiswa (id, nim, nama, email) VALUES
  (1, '2110010001', 'Andi Pratama',   'andi@kampus.ac.id'),
  (2, '2110010002', 'Budi Santoso',   'budi@kampus.ac.id'),
  (3, '2110010003', 'Citra Lestari',  'citra@kampus.ac.id'),
  (4, '2110010004', 'Dewi Anggraini', 'dewi@kampus.ac.id'),
  (5, '2110010005', 'Eko Prasetyo',   'eko@kampus.ac.id');

