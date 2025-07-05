-- Extend negotiation_messages table to support document management
-- Add document types (PO, BAST, NPP) to message_type enum

ALTER TABLE `negotiation_messages` 
MODIFY COLUMN `message_type` ENUM('general','notification','announcement','document','PO','BAST','NPP') DEFAULT 'general';

-- Add document_number field for tracking official document numbers
ALTER TABLE `negotiation_messages` 
ADD COLUMN `document_number` VARCHAR(100) NULL AFTER `message_type`,
ADD COLUMN `document_status` ENUM('draft','sent','acknowledged','completed') DEFAULT 'draft' AFTER `document_number`;

-- Add indexes for better performance on document queries
CREATE INDEX `idx_nego_msg_doc_type` ON `negotiation_messages` (`message_type`, `document_status`);
CREATE INDEX `idx_nego_msg_doc_number` ON `negotiation_messages` (`document_number`);

-- Create directory structure for documents
-- uploads/negotiation/documents/PO/
-- uploads/negotiation/documents/BAST/  
-- uploads/negotiation/documents/NPP/