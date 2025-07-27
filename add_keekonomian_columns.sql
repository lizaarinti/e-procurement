-- Script untuk menambahkan kolom yang hilang ke tabel keekonomian
-- Untuk menyimpan data pemohon, penyetuju, dan jenis pengadaan

ALTER TABLE keekonomian
ADD COLUMN IF NOT EXISTS pemohon_nama VARCHAR(255) DEFAULT NULL COMMENT 'Nama pemohon keekonomian',
ADD COLUMN IF NOT EXISTS jabatan_pemohon VARCHAR(255) DEFAULT NULL COMMENT 'Jabatan pemohon keekonomian',
ADD COLUMN IF NOT EXISTS penyetuju_nama VARCHAR(255) DEFAULT NULL COMMENT 'Nama penyetuju keekonomian',
ADD COLUMN IF NOT EXISTS jabatan_penyetuju VARCHAR(255) DEFAULT NULL COMMENT 'Jabatan penyetuju keekonomian',
ADD COLUMN IF NOT EXISTS jenis_pengadaan VARCHAR(50) DEFAULT NULL COMMENT 'Jenis pengadaan (barang/jasa_konsultasi/jasa_kontruksi)';

-- Untuk database yang tidak support IF NOT EXISTS, gunakan script berikut:
-- Cek dulu apakah kolom sudah ada sebelum menjalankan

/*
ALTER TABLE keekonomian
ADD COLUMN pemohon_nama VARCHAR(255) DEFAULT NULL COMMENT 'Nama pemohon keekonomian',
ADD COLUMN jabatan_pemohon VARCHAR(255) DEFAULT NULL COMMENT 'Jabatan pemohon keekonomian',
ADD COLUMN penyetuju_nama VARCHAR(255) DEFAULT NULL COMMENT 'Nama penyetuju keekonomian',
ADD COLUMN jabatan_penyetuju VARCHAR(255) DEFAULT NULL COMMENT 'Jabatan penyetuju keekonomian',
ADD COLUMN jenis_pengadaan VARCHAR(50) DEFAULT NULL COMMENT 'Jenis pengadaan (barang/jasa_konsultasi/jasa_kontruksi)';
*/