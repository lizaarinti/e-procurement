-- Add vendor payment information table
-- This table will store payment details submitted by vendor when confirming BAST & NPP

USE eproc;

-- Create vendor payment info table
CREATE TABLE IF NOT EXISTS vendor_payment_info (
    id_payment INT AUTO_INCREMENT PRIMARY KEY,
    id_po INT NOT NULL,
    id_vendor INT NOT NULL,
    bank_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    account_holder_name VARCHAR(255) NOT NULL,
    branch_name VARCHAR(200),
    swift_code VARCHAR(20),
    tax_id VARCHAR(50) COMMENT 'NPWP Number',
    payment_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_po) REFERENCES purchase_orders(id_po) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_vendor) REFERENCES vendor(id_vendor) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY unique_po_payment (id_po)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Add payment info submitted flag to delivery table
ALTER TABLE purchase_order_delivery 
ADD COLUMN payment_info_submitted TINYINT(1) DEFAULT 0 AFTER vendor_notes,
ADD COLUMN payment_info_submitted_at DATETIME NULL AFTER payment_info_submitted;

-- Show updated structure
DESCRIBE vendor_payment_info;
DESCRIBE purchase_order_delivery;