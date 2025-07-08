-- Update tender table to track PO creation
ALTER TABLE `tender` 
ADD COLUMN `po_created` TINYINT(1) DEFAULT 0 COMMENT 'Flag to indicate if PO has been created from this tender',
ADD COLUMN `po_created_date` DATETIME NULL COMMENT 'Date when PO was created';

-- Add index for better performance
CREATE INDEX idx_tender_po_created ON tender(po_created);

-- Update vendor_quotation table to track status better
ALTER TABLE `vendor_quotation` 
ADD COLUMN `po_created` TINYINT(1) DEFAULT 0 COMMENT 'Flag to indicate if PO has been created from this quotation';

-- Add index for better performance
CREATE INDEX idx_quotation_po_created ON vendor_quotation(po_created);