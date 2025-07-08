-- Purchase Order System Tables
-- Created for E-Procurement System

-- 1. Master Purchase Orders
CREATE TABLE `purchase_orders` (
  `id_po` int(11) NOT NULL AUTO_INCREMENT,
  `po_number` varchar(50) NOT NULL UNIQUE,
  `id_tender` int(11) NOT NULL,
  `id_quotation` int(11) NOT NULL,
  `id_vendor` int(11) NOT NULL,
  `po_date` date NOT NULL,
  `delivery_date` date NULL,
  `status` enum('draft','pending_approval','approved','sent_to_vendor','acknowledged','in_progress','delivered','completed','cancelled') DEFAULT 'draft',
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_terms` text NULL,
  `delivery_terms` text NULL,
  `notes` text NULL,
  `created_by` varchar(50) NOT NULL,
  `approved_by` varchar(50) NULL,
  `approved_date` datetime NULL,
  `sent_date` datetime NULL,
  `acknowledged_date` datetime NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_po`),
  KEY `idx_po_tender` (`id_tender`),
  KEY `idx_po_vendor` (`id_vendor`),
  KEY `idx_po_quotation` (`id_quotation`),
  KEY `idx_po_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Purchase Order Items (Detail)
CREATE TABLE `purchase_order_items` (
  `id_po_item` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) NOT NULL,
  `id_quotation_item` int(11) NULL,
  `item_name` varchar(255) NOT NULL,
  `item_description` text NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit` varchar(50) NOT NULL,
  `unit_price` decimal(15,2) NOT NULL,
  `total_price` decimal(15,2) NOT NULL,
  `specifications` text NULL,
  `delivery_schedule` text NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_po_item`),
  KEY `idx_po_items_po` (`id_po`),
  FOREIGN KEY (`id_po`) REFERENCES `purchase_orders`(`id_po`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. PO Approval Workflow
CREATE TABLE `po_approvals` (
  `id_approval` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) NOT NULL,
  `approval_level` int(11) NOT NULL,
  `approver_id` varchar(50) NOT NULL,
  `approver_name` varchar(100) NOT NULL,
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending',
  `approval_date` datetime NULL,
  `notes` text NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_approval`),
  KEY `idx_po_approvals_po` (`id_po`),
  KEY `idx_po_approvals_status` (`approval_status`),
  FOREIGN KEY (`id_po`) REFERENCES `purchase_orders`(`id_po`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. PO Documents
CREATE TABLE `po_documents` (
  `id_document` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) NOT NULL,
  `document_type` enum('po_pdf','acknowledgment','delivery_note','invoice','bast','other') NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int(11) NULL,
  `uploaded_by` varchar(50) NOT NULL,
  `uploaded_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_document`),
  KEY `idx_po_documents_po` (`id_po`),
  KEY `idx_po_documents_type` (`document_type`),
  FOREIGN KEY (`id_po`) REFERENCES `purchase_orders`(`id_po`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. Delivery Tracking (Simple)
CREATE TABLE `po_deliveries` (
  `id_delivery` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) NOT NULL,
  `tracking_number` varchar(100) NULL COMMENT 'Nomor resi dari jasa kirim',
  `courier_service` varchar(100) NULL COMMENT 'Nama jasa kirim (JNE, TIKI, dll)',
  `delivery_status` enum('preparing','shipped','in_transit','delivered','completed') DEFAULT 'preparing',
  `shipped_date` datetime NULL,
  `delivered_date` datetime NULL,
  `delivery_address` text NULL,
  `delivery_notes` text NULL,
  `proof_image` varchar(500) NULL COMMENT 'Foto bukti pengiriman/penerimaan',
  `received_by` varchar(100) NULL COMMENT 'Nama penerima barang',
  `vendor_notes` text NULL,
  `admin_notes` text NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_delivery`),
  KEY `idx_po_deliveries_po` (`id_po`),
  KEY `idx_po_deliveries_status` (`delivery_status`),
  FOREIGN KEY (`id_po`) REFERENCES `purchase_orders`(`id_po`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. PO Status History
CREATE TABLE `po_status_history` (
  `id_history` int(11) NOT NULL AUTO_INCREMENT,
  `id_po` int(11) NOT NULL,
  `old_status` varchar(50) NULL,
  `new_status` varchar(50) NOT NULL,
  `changed_by` varchar(50) NOT NULL,
  `changed_by_name` varchar(100) NOT NULL,
  `notes` text NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_history`),
  KEY `idx_po_history_po` (`id_po`),
  FOREIGN KEY (`id_po`) REFERENCES `purchase_orders`(`id_po`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample approval levels configuration
CREATE TABLE `po_approval_config` (
  `id_config` int(11) NOT NULL AUTO_INCREMENT,
  `min_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `max_amount` decimal(15,2) NULL,
  `approval_level` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_config`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default approval configuration
INSERT INTO `po_approval_config` (`min_amount`, `max_amount`, `approval_level`, `role_id`, `role_name`) VALUES
(0.00, 10000000.00, 1, 2, 'Manager'),
(10000000.01, 50000000.00, 1, 2, 'Manager'),
(10000000.01, 50000000.00, 2, 1, 'Director'),
(50000000.01, NULL, 1, 2, 'Manager'),
(50000000.01, NULL, 2, 1, 'Director'),
(50000000.01, NULL, 3, 1, 'BOD');

-- Add indexes for better performance
CREATE INDEX idx_po_number ON purchase_orders(po_number);
CREATE INDEX idx_po_date ON purchase_orders(po_date);
CREATE INDEX idx_delivery_tracking ON po_deliveries(tracking_number);