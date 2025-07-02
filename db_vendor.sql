-- =======================================================
-- FIXED VENDOR SCHEMA - EXACT CHARSET/COLLATION MATCH
-- user table: latin1_swedish_ci
-- pengajuan_pembelian_non_investasi table: utf8mb4_0900_ai_ci
-- =======================================================

USE eproc;

-- Drop existing vendor tables
DROP TABLE IF EXISTS quotation_evaluation;
DROP TABLE IF EXISTS vendor_quotation;
DROP TABLE IF EXISTS tender;
DROP TABLE IF EXISTS vendor_documents;
DROP TABLE IF EXISTS vendor;

-- Tambah role vendor
INSERT INTO _user_role (id, role) VALUES (5, 'Vendor') 
ON DUPLICATE KEY UPDATE role = 'Vendor';

-- =======================================================
-- CREATE TABLES WITH EXACT CHARSET/COLLATION MATCH
-- =======================================================

-- 1. Table vendor - MATCH dengan user table (latin1_swedish_ci)
CREATE TABLE vendor (
    id_vendor INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    company_name VARCHAR(255) NOT NULL,
    business_license VARCHAR(100) NULL,
    npwp VARCHAR(50) NULL,
    address TEXT NULL,
    phone VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    contact_person VARCHAR(100) NULL,
    website VARCHAR(255) NULL,
    business_category SET('barang','jasa_konsultasi','jasa_kontruksi') NOT NULL,
    company_size ENUM('small','medium','large') NULL,
    experience_years INT DEFAULT 0,
    registration_status ENUM('pending','active','rejected','suspended') DEFAULT 'pending',
    approved_by VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL,
    approved_date DATETIME NULL,
    rejection_reason TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_vendor_status (registration_status),
    INDEX idx_vendor_category (business_category),
    INDEX idx_vendor_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- 2. Table vendor_documents - MATCH dengan vendor table
CREATE TABLE vendor_documents (
    id_document INT AUTO_INCREMENT PRIMARY KEY,
    id_vendor INT NOT NULL,
    document_type ENUM('siup','npwp','akta','portfolio','sertifikat','lainnya') NOT NULL,
    document_name VARCHAR(255) NULL,
    file_path VARCHAR(500) NULL,
    file_size INT DEFAULT 0,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_vendor_docs (id_vendor, document_type)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- 3. Table tender - MATCH dengan pengajuan_pembelian_non_investasi (utf8mb4_0900_ai_ci)
CREATE TABLE tender (
    id_tender INT AUTO_INCREMENT PRIMARY KEY,
    id_pengajuan_pembelian_non_investasi VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
    tender_number VARCHAR(50) UNIQUE,
    title VARCHAR(255) NULL,
    description TEXT NULL,
    jenis_pengadaan VARCHAR(100) NULL,
    publish_date DATETIME NULL,
    submission_deadline DATETIME NULL,
    evaluation_deadline DATETIME NULL,
    status ENUM('draft','published','submission_open','evaluation','awarded','cancelled') DEFAULT 'draft',
    estimated_budget DECIMAL(15,2) DEFAULT 0,
    currency VARCHAR(3) DEFAULT 'IDR',
    specifications TEXT NULL,
    terms_conditions TEXT NULL,
    specification_file VARCHAR(500) NULL,
    terms_file VARCHAR(500) NULL,
    created_by VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_tender_status (status),
    INDEX idx_tender_jenis (jenis_pengadaan),
    INDEX idx_tender_deadline (submission_deadline),
    INDEX idx_tender_pr (id_pengajuan_pembelian_non_investasi)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 4. Table vendor_quotation - MATCH dengan tender table
CREATE TABLE vendor_quotation (
    id_quotation INT AUTO_INCREMENT PRIMARY KEY,
    id_tender INT NOT NULL,
    id_vendor INT NOT NULL,
    total_price DECIMAL(15,2) DEFAULT 0,
    currency VARCHAR(3) DEFAULT 'IDR',
    delivery_days INT DEFAULT 0,
    warranty_months INT DEFAULT 0,
    payment_terms VARCHAR(255) NULL,
    technical_notes TEXT NULL,
    technical_proposal VARCHAR(500) NULL,
    financial_proposal VARCHAR(500) NULL,
    company_profile VARCHAR(500) NULL,
    supporting_docs VARCHAR(500) NULL,
    submission_status ENUM('draft','submitted','withdrawn') DEFAULT 'draft',
    technical_score DECIMAL(5,2) DEFAULT 0,
    financial_score DECIMAL(5,2) DEFAULT 0,
    total_score DECIMAL(5,2) DEFAULT 0,
    ranking INT DEFAULT 0,
    evaluation_notes TEXT NULL,
    is_winner BOOLEAN DEFAULT FALSE,
    submitted_at DATETIME NULL,
    evaluated_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_quotation_status (submission_status),
    INDEX idx_quotation_score (total_score DESC),
    INDEX idx_quotation_winner (is_winner),
    INDEX idx_quotation_tender (id_tender),
    INDEX idx_quotation_vendor (id_vendor),
    UNIQUE KEY unique_vendor_tender (id_tender, id_vendor)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 5. Table quotation_evaluation - MATCH dengan tender table
CREATE TABLE quotation_evaluation (
    id_evaluation INT AUTO_INCREMENT PRIMARY KEY,
    id_quotation INT NOT NULL,
    evaluator_user_id VARCHAR(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    technical_criteria TEXT NULL COMMENT 'JSON format for technical scoring',
    financial_criteria TEXT NULL COMMENT 'JSON format for financial scoring',
    technical_score DECIMAL(5,2) DEFAULT 0,
    financial_score DECIMAL(5,2) DEFAULT 0,
    recommendation ENUM('highly_recommended','recommended','conditional','not_recommended') DEFAULT 'conditional',
    comments TEXT NULL,
    evaluated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_evaluation_quotation (id_quotation),
    INDEX idx_evaluation_evaluator (evaluator_user_id),
    UNIQUE KEY unique_evaluator_quotation (id_quotation, evaluator_user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =======================================================
-- ADD FOREIGN KEY CONSTRAINTS - SEKARANG HARUS COMPATIBLE
-- =======================================================

-- Vendor table foreign keys (ke user table - latin1_swedish_ci)
ALTER TABLE vendor 
ADD CONSTRAINT fk_vendor_user 
FOREIGN KEY (user_id) REFERENCES user(user_id) 
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE vendor 
ADD CONSTRAINT fk_vendor_approved_by 
FOREIGN KEY (approved_by) REFERENCES user(user_id) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- Vendor documents foreign key
ALTER TABLE vendor_documents
ADD CONSTRAINT fk_vendor_docs_vendor 
FOREIGN KEY (id_vendor) REFERENCES vendor(id_vendor) 
ON DELETE CASCADE;

-- Tender foreign keys
ALTER TABLE tender 
ADD CONSTRAINT fk_tender_pr 
FOREIGN KEY (id_pengajuan_pembelian_non_investasi) 
REFERENCES pengajuan_pembelian_non_investasi(id_pengajuan_pembelian_non_investasi) 
ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE tender 
ADD CONSTRAINT fk_tender_created_by 
FOREIGN KEY (created_by) REFERENCES user(user_id) 
ON DELETE RESTRICT ON UPDATE CASCADE;

-- Vendor quotation foreign keys
ALTER TABLE vendor_quotation
ADD CONSTRAINT fk_quotation_tender 
FOREIGN KEY (id_tender) REFERENCES tender(id_tender) 
ON DELETE CASCADE;

ALTER TABLE vendor_quotation
ADD CONSTRAINT fk_quotation_vendor 
FOREIGN KEY (id_vendor) REFERENCES vendor(id_vendor) 
ON DELETE CASCADE;

-- Quotation evaluation foreign keys
ALTER TABLE quotation_evaluation
ADD CONSTRAINT fk_evaluation_quotation 
FOREIGN KEY (id_quotation) REFERENCES vendor_quotation(id_quotation) 
ON DELETE CASCADE;

ALTER TABLE quotation_evaluation
ADD CONSTRAINT fk_evaluation_evaluator 
FOREIGN KEY (evaluator_user_id) REFERENCES user(user_id) 
ON DELETE CASCADE ON UPDATE CASCADE;

-- =======================================================
-- VERIFICATION & SUCCESS CHECK
-- =======================================================

SELECT 'SUCCESS: All vendor tables created with exact charset/collation match!' AS Result;

-- Verify tables created
SELECT 
    TABLE_NAME, 
    ENGINE, 
    TABLE_COLLATION
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'eproc' 
AND (TABLE_NAME LIKE '%vendor%' OR TABLE_NAME = 'tender')
ORDER BY TABLE_NAME;

-- Verify foreign key constraints
SELECT 
    TABLE_NAME,
    COLUMN_NAME,
    CONSTRAINT_NAME,
    REFERENCED_TABLE_NAME,
    REFERENCED_COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE TABLE_SCHEMA = 'eproc'
AND REFERENCED_TABLE_NAME IS NOT NULL
AND (TABLE_NAME LIKE '%vendor%' OR TABLE_NAME = 'tender')
ORDER BY TABLE_NAME, CONSTRAINT_NAME;

-- Verify charset/collation compatibility
SELECT 'Charset/Collation compatibility check:' AS Info;

SELECT 
    CONCAT(TABLE_NAME, '.', COLUMN_NAME) AS column_ref,
    DATA_TYPE,
    CHARACTER_MAXIMUM_LENGTH,
    CHARACTER_SET_NAME,
    COLLATION_NAME
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = 'eproc' 
AND (
    (TABLE_NAME = 'user' AND COLUMN_NAME = 'user_id') OR
    (TABLE_NAME = 'vendor' AND COLUMN_NAME IN ('user_id', 'approved_by')) OR
    (TABLE_NAME = 'tender' AND COLUMN_NAME IN ('id_pengajuan_pembelian_non_investasi', 'created_by')) OR
    (TABLE_NAME = 'quotation_evaluation' AND COLUMN_NAME = 'evaluator_user_id') OR
    (TABLE_NAME = 'pengajuan_pembelian_non_investasi' AND COLUMN_NAME = 'id_pengajuan_pembelian_non_investasi')
)
ORDER BY TABLE_NAME, COLUMN_NAME;

-- Test compatibility dengan existing data
SELECT 'Compatibility test with existing data:' AS Info;
SELECT user_id, nama, email, role_id FROM user WHERE role_id IN (1,2,3) LIMIT 2;
SELECT id_pengajuan_pembelian_non_investasi, pr_number, status FROM pengajuan_pembelian_non_investasi WHERE status = 'disetujui' LIMIT 2;

-- =======================================================
-- OPTIONAL: SAMPLE TEST DATA
-- =======================================================

-- Sample vendor user (uncomment untuk testing)
/*
INSERT INTO user (user_id, nama, email, password, role_id, is_active, date_created) 
VALUES ('VEND001', 'PT Test Vendor', 'vendor@test.com', MD5('123456'), 5, 1, NOW());

-- Sample vendor profile
INSERT INTO vendor (
    user_id, company_name, business_license, npwp, address, phone, 
    email, contact_person, business_category, company_size, experience_years
) VALUES (
    'VEND001',
    'PT Test Vendor',
    '12345/TEST/2024',
    '01.234.567.8-901.000',
    'Jl. Test No. 123, Jakarta',
    '021-1234567',
    'vendor@test.com',
    'Budi Test',
    'barang,jasa_konsultasi',
    'medium',
    5
);

-- Sample tender dari PR existing
INSERT INTO tender (
    id_pengajuan_pembelian_non_investasi,
    tender_number,
    title,
    jenis_pengadaan,
    status,
    created_by
) VALUES (
    'BK_1',  -- dari sample data PR yang disetujui
    'SPP/001/06/2025',
    'Tender Test Pengadaan',
    'barang',
    'draft',
    'PEG000762'  -- dari sample user existing
);
*/

SELECT 'Database schema setup completed successfully with exact charset compatibility!' AS FinalStatus;