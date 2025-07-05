-- Table for negotiation documents (PO, BAST, NPP)
CREATE TABLE `negotiation_documents` (
  `id_document` varchar(20) NOT NULL,
  `id_negotiation` varchar(20) NOT NULL,
  `document_type` enum('PO','BAST','NPP') NOT NULL,
  `document_title` varchar(255) NOT NULL,
  `document_number` varchar(100) DEFAULT NULL,
  `file_path` varchar(500) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `uploaded_by` int(11) NOT NULL,
  `upload_date` datetime NOT NULL,
  `status` enum('draft','sent','acknowledged','signed') DEFAULT 'draft',
  `vendor_acknowledged_at` datetime DEFAULT NULL,
  `vendor_acknowledged_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_document`),
  KEY `idx_negotiation` (`id_negotiation`),
  KEY `idx_document_type` (`document_type`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_nego_docs_negotiation` FOREIGN KEY (`id_negotiation`) REFERENCES `tender_negotiations` (`id_negotiation`) ON DELETE CASCADE,
  CONSTRAINT `fk_nego_docs_uploader` FOREIGN KEY (`uploaded_by`) REFERENCES `user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table for document recipients/vendors
CREATE TABLE `negotiation_document_recipients` (
  `id_recipient` int(11) NOT NULL AUTO_INCREMENT,
  `id_document` varchar(20) NOT NULL,
  `id_vendor` int(11) NOT NULL,
  `sent_at` datetime DEFAULT NULL,
  `acknowledged_at` datetime DEFAULT NULL,
  `download_count` int(11) DEFAULT 0,
  `last_downloaded_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_recipient`),
  UNIQUE KEY `unique_doc_vendor` (`id_document`, `id_vendor`),
  KEY `idx_vendor` (`id_vendor`),
  CONSTRAINT `fk_nego_doc_recipients_document` FOREIGN KEY (`id_document`) REFERENCES `negotiation_documents` (`id_document`) ON DELETE CASCADE,
  CONSTRAINT `fk_nego_doc_recipients_vendor` FOREIGN KEY (`id_vendor`) REFERENCES `vendor` (`id_vendor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add indexes for better performance
CREATE INDEX `idx_nego_docs_upload_date` ON `negotiation_documents` (`upload_date`);
CREATE INDEX `idx_nego_docs_type_status` ON `negotiation_documents` (`document_type`, `status`);
CREATE INDEX `idx_recipients_sent` ON `negotiation_document_recipients` (`sent_at`);
CREATE INDEX `idx_recipients_acknowledged` ON `negotiation_document_recipients` (`acknowledged_at`);