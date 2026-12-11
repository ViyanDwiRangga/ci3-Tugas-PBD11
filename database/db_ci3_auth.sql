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
