-- Update admin confirmation fields in purchase_order_delivery table
-- Columns already exist, just need to fix the data type and add constraints

USE eproc;

-- Fix the data type for admin_confirmed_by to match user.user_id (varchar(100))
ALTER TABLE purchase_order_delivery 
MODIFY COLUMN admin_confirmed_by VARCHAR(100) NULL;

-- Add foreign key constraint for admin_confirmed_by
ALTER TABLE purchase_order_delivery 
ADD CONSTRAINT fk_admin_confirmed_by 
FOREIGN KEY (admin_confirmed_by) REFERENCES user(user_id) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- Add index for better performance (if not exists)
CREATE INDEX IF NOT EXISTS idx_admin_confirmed ON purchase_order_delivery(admin_confirmed);
CREATE INDEX IF NOT EXISTS idx_admin_confirmed_by ON purchase_order_delivery(admin_confirmed_by);

-- Show the updated table structure
DESCRIBE purchase_order_delivery;