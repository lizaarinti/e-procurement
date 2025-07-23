-- Fix purchase_orders table AUTO_INCREMENT issue
-- The table exists but AUTO_INCREMENT is not set on id_po

-- First, check current state
SELECT AUTO_INCREMENT FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchase_orders';

-- Modify the id_po column to ensure it has AUTO_INCREMENT
ALTER TABLE `purchase_orders` 
MODIFY COLUMN `id_po` int(11) NOT NULL AUTO_INCREMENT;

-- Set the AUTO_INCREMENT value to start from the next available ID
-- Get the max existing id_po and set AUTO_INCREMENT to max+1
SET @max_id = (SELECT COALESCE(MAX(id_po), 0) + 1 FROM purchase_orders);
SET @sql = CONCAT('ALTER TABLE purchase_orders AUTO_INCREMENT = ', @max_id);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verify the fix
SELECT AUTO_INCREMENT FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchase_orders';

-- Show table structure to confirm
DESCRIBE purchase_orders;