-- Penduduk Desa Konoha
-- Jalankan di phpMyAdmin pada database website.
CREATE TABLE IF NOT EXISTS penduduk_desa_konoha (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(180) NOT NULL,
  nik VARCHAR(32) NOT NULL,
  alamat TEXT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_penduduk_nama (nama),
  KEY idx_penduduk_nik (nik)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
