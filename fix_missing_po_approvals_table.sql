-- ====================================================================
-- FIX: Create missing purchase_order_approvals table
-- ====================================================================
-- Issue: Model M_PurchaseOrder references purchase_order_approvals table that doesn't exist
-- Error: Table 'eproc.purchase_order_approvals' doesn't exist
-- ====================================================================

-- 1. Ensure purchase_orders has primary key
ALTER TABLE purchase_orders ADD PRIMARY KEY (id_po);

-- 2. Create the missing purchase_order_approvals table
CREATE TABLE IF NOT EXISTS purchase_order_approvals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_po INT NOT NULL,
    approver_id VARCHAR(100) NOT NULL,
    approval_level INT NOT NULL DEFAULT 1,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_at TIMESTAMP NULL DEFAULT NULL,
    rejected_at TIMESTAMP NULL DEFAULT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_id_po (id_po),
    INDEX idx_approver_id (approver_id),
    INDEX idx_status (status)
);

-- 3. Verify table creation
SELECT 
    TABLE_NAME,
    TABLE_ROWS,
    CREATE_TIME
FROM 
    INFORMATION_SCHEMA.TABLES 
WHERE 
    TABLE_SCHEMA = DATABASE() 
    AND TABLE_NAME = 'purchase_order_approvals';