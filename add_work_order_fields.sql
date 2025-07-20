-- Add work order fields to vendor_quotation table for consultation services
-- Run this SQL script to add work order functionality

ALTER TABLE vendor_quotation 
ADD COLUMN work_order_file VARCHAR(500) NULL AFTER supporting_docs,
ADD COLUMN work_order_uploaded_at DATETIME NULL AFTER work_order_file,
ADD COLUMN work_order_uploaded_by VARCHAR(100) NULL AFTER work_order_uploaded_at,
ADD COLUMN work_order_notes TEXT NULL AFTER work_order_uploaded_by;

-- Add indexes for performance
ALTER TABLE vendor_quotation 
ADD INDEX idx_work_order_file (work_order_file),
ADD INDEX idx_work_order_uploaded (work_order_uploaded_at);

-- Create work_orders directory if not exists (this will be handled by the PHP code)
-- The upload directory will be created at: uploads/work_orders/