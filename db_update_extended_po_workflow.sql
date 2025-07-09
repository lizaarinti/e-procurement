-- Extended PO Workflow: Admin confirmation + BAST & NPP + Vendor confirmation
-- Run this SQL script to complete the extended workflow feature

USE eproc;

-- Verify admin confirmation columns exist
DESCRIBE purchase_order_delivery;

-- Check current data structure
SELECT id_delivery, id_po, delivery_status, admin_confirmed, vendor_confirmed 
FROM purchase_order_delivery 
WHERE id_po IN (SELECT id_po FROM purchase_orders ORDER BY id_po DESC LIMIT 5);

-- Update PO status ENUM to include new statuses (if not already done)
-- Note: Check current enum values first
SELECT COLUMN_TYPE 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'purchase_orders' 
AND COLUMN_NAME = 'status' 
AND TABLE_SCHEMA = 'eproc';

-- If the new statuses are not in the enum, run this:
-- ALTER TABLE purchase_orders 
-- MODIFY COLUMN status ENUM('draft','pending_approval','approved','sent_to_vendor','acknowledged','in_progress','delivered','documents_pending','documents_sent','completed','cancelled') DEFAULT 'draft';

-- Show final table structure
DESCRIBE purchase_order_delivery;