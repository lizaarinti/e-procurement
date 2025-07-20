-- ====================================================================
-- CRITICAL DATABASE MIGRATION: Add missing columns to Purchase Request tables
-- ====================================================================
-- Issue: The code references several columns that don't exist in the database
-- This causes PRs with SPK to have empty status field even though catatan shows "SELESAI"
-- ====================================================================

-- 1. Add missing columns to pengajuan_pembelian_non_investasi table
ALTER TABLE `pengajuan_pembelian_non_investasi`
ADD COLUMN IF NOT EXISTS `status` VARCHAR(50) NULL DEFAULT NULL AFTER `deskripsi`,
ADD COLUMN IF NOT EXISTS `catatan` TEXT NULL AFTER `status`,
ADD COLUMN IF NOT EXISTS `type` VARCHAR(50) NULL DEFAULT 'non_investasi' AFTER `catatan`,
ADD COLUMN IF NOT EXISTS `jenis_pengadaan` VARCHAR(100) NULL DEFAULT NULL AFTER `type`,
ADD COLUMN IF NOT EXISTS `no_order` VARCHAR(100) NULL DEFAULT NULL AFTER `jenis_pengadaan`,
ADD COLUMN IF NOT EXISTS `order_text` TEXT NULL AFTER `no_order`,
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `order_text`,
ADD COLUMN IF NOT EXISTS `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`;

-- 2. Add indexes for better performance
ALTER TABLE `pengajuan_pembelian_non_investasi`
ADD INDEX IF NOT EXISTS `idx_status` (`status`),
ADD INDEX IF NOT EXISTS `idx_type` (`type`),
ADD INDEX IF NOT EXISTS `idx_jenis_pengadaan` (`jenis_pengadaan`),
ADD INDEX IF NOT EXISTS `idx_created_at` (`created_at`);

-- 3. Create the investasi table if it doesn't exist (mirror structure of non_investasi)
CREATE TABLE IF NOT EXISTS `pengajuan_pembelian_investasi` (
  `id_pengajuan_pembelian_investasi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `order` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `pr_number` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `document_date` date DEFAULT NULL,
  `recepient` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `requisitioner` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `pemohon` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `jabatan_pemohon` varchar(100) DEFAULT NULL,
  `penyetuju` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `jabatan_penyetuju` varchar(100) DEFAULT NULL,
  `opsional` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nama_barang` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `status` VARCHAR(50) NULL DEFAULT NULL,
  `catatan` TEXT NULL,
  `type` VARCHAR(50) NULL DEFAULT 'investasi',
  `jenis_pengadaan` VARCHAR(100) NULL DEFAULT NULL,
  `no_order` VARCHAR(100) NULL DEFAULT NULL,
  `order_text` TEXT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pengajuan_pembelian_investasi`),
  INDEX `idx_status` (`status`),
  INDEX `idx_type` (`type`),
  INDEX `idx_jenis_pengadaan` (`jenis_pengadaan`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 4. Fix existing data: Update PRs that have "SELESAI" in catatan but empty status
UPDATE `pengajuan_pembelian_non_investasi` 
SET `status` = 'selesai' 
WHERE (`status` IS NULL OR `status` = '') 
AND `catatan` LIKE '%SELESAI%';

-- 5. Set default status for records without any status
UPDATE `pengajuan_pembelian_non_investasi` 
SET `status` = 'draft' 
WHERE `status` IS NULL OR `status` = '';

-- 6. Verify the changes
SELECT 
    'pengajuan_pembelian_non_investasi' as table_name,
    COUNT(*) as total_records,
    SUM(CASE WHEN status IS NULL OR status = '' THEN 1 ELSE 0 END) as null_status_count,
    SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as completed_count,
    SUM(CASE WHEN catatan LIKE '%SELESAI%' THEN 1 ELSE 0 END) as catatan_selesai_count
FROM 
    `pengajuan_pembelian_non_investasi`;

-- 7. Show table structure after migration
SELECT 
    COLUMN_NAME,
    DATA_TYPE,
    CHARACTER_MAXIMUM_LENGTH,
    IS_NULLABLE,
    COLUMN_DEFAULT
FROM 
    INFORMATION_SCHEMA.COLUMNS
WHERE 
    TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'pengajuan_pembelian_non_investasi'
ORDER BY 
    ORDINAL_POSITION;