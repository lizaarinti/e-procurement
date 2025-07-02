-- ============================================================================
-- NEGOTIATION SYSTEM DATABASE SCHEMA
-- E-Procurement Platform - Complete Negotiation Tables
-- ============================================================================

USE eproc;

-- 1. Main Tender Negotiations Table
CREATE TABLE IF NOT EXISTS `tender_negotiations` (
    `id_negotiation` VARCHAR(20) NOT NULL PRIMARY KEY,
    `id_tender` INT(11) NOT NULL,
    `negotiation_title` VARCHAR(255) NOT NULL,
    `negotiation_type` ENUM('post_evaluation', 'pre_award', 'clarification') DEFAULT 'post_evaluation',
    `status` ENUM('initiated', 'active', 'paused', 'completed', 'cancelled') DEFAULT 'initiated',
    `current_round` INT(11) DEFAULT 1,
    `max_rounds` INT(11) DEFAULT 2,
    `initiated_by` INT(11) NOT NULL,
    `start_date` DATETIME NOT NULL,
    `deadline` DATETIME NOT NULL,
    `end_date` DATETIME NULL,
    `description` TEXT NULL,
    `negotiation_parameters` JSON NULL,
    `summary` TEXT NULL,
    `cancellation_reason` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_tender` (`id_tender`),
    INDEX `idx_status` (`status`),
    INDEX `idx_initiated_by` (`initiated_by`),
    INDEX `idx_dates` (`start_date`, `deadline`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Negotiation Participants Table
CREATE TABLE IF NOT EXISTS `negotiation_participants` (
    `id_participant` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_negotiation` VARCHAR(20) NOT NULL,
    `id_vendor` INT(11) NOT NULL,
    `id_quotation` INT(11) NULL,
    `participation_status` ENUM('invited', 'accepted', 'declined') DEFAULT 'invited',
    `invitation_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `response_date` DATETIME NULL,
    `initial_rank` INT(11) NULL,
    `initial_score` DECIMAL(5,2) NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY `unique_vendor_negotiation` (`id_negotiation`, `id_vendor`),
    INDEX `idx_negotiation` (`id_negotiation`),
    INDEX `idx_vendor` (`id_vendor`),
    INDEX `idx_status` (`participation_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Negotiation Rounds Table
CREATE TABLE IF NOT EXISTS `negotiation_rounds` (
    `id_round` VARCHAR(20) NOT NULL PRIMARY KEY,
    `id_negotiation` VARCHAR(20) NOT NULL,
    `round_number` INT(11) NOT NULL,
    `round_type` ENUM('price_negotiation', 'technical_clarification', 'final_best_offer', 'mixed_negotiation') DEFAULT 'price_negotiation',
    `status` ENUM('draft', 'active', 'completed', 'cancelled') DEFAULT 'draft',
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `start_date` DATETIME NOT NULL,
    `deadline` DATETIME NOT NULL,
    `end_date` DATETIME NULL,
    `created_by` INT(11) NOT NULL,
    `parameters` JSON NULL,
    `summary` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY `unique_round_negotiation` (`id_negotiation`, `round_number`),
    INDEX `idx_negotiation` (`id_negotiation`),
    INDEX `idx_status` (`status`),
    INDEX `idx_dates` (`start_date`, `deadline`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Negotiation Responses Table
CREATE TABLE IF NOT EXISTS `negotiation_responses` (
    `id_response` VARCHAR(20) NOT NULL PRIMARY KEY,
    `id_round` VARCHAR(20) NOT NULL,
    `id_participant` INT(11) NOT NULL,
    `response_type` ENUM('quote_revision', 'clarification_response', 'final_offer', 'withdrawal') DEFAULT 'quote_revision',
    `status` ENUM('draft', 'submitted', 'under_review', 'accepted', 'rejected') DEFAULT 'draft',
    `revised_total_price` DECIMAL(15,2) NULL,
    `currency` VARCHAR(3) DEFAULT 'IDR',
    `price_change_percentage` DECIMAL(5,2) NULL,
    `delivery_days` INT(11) NULL,
    `warranty_months` INT(11) NULL,
    `payment_terms` TEXT NULL,
    `technical_notes` TEXT NULL,
    `specification_changes` JSON NULL,
    `revised_financial_proposal` VARCHAR(255) NULL,
    `revised_technical_proposal` VARCHAR(255) NULL,
    `supporting_documents` JSON NULL,
    `submitted_at` DATETIME NULL,
    `reviewed_at` DATETIME NULL,
    `reviewed_by` INT(11) NULL,
    `review_notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY `unique_response_round_participant` (`id_round`, `id_participant`),
    INDEX `idx_round` (`id_round`),
    INDEX `idx_participant` (`id_participant`),
    INDEX `idx_status` (`status`),
    INDEX `idx_price` (`revised_total_price`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Negotiation Messages Table
CREATE TABLE IF NOT EXISTS `negotiation_messages` (
    `id_message` VARCHAR(20) NOT NULL PRIMARY KEY,
    `id_negotiation` VARCHAR(20) NOT NULL,
    `id_round` VARCHAR(20) NULL,
    `sender_type` ENUM('procurement', 'vendor') NOT NULL,
    `sender_id` INT(11) NOT NULL,
    `recipient_type` ENUM('procurement', 'vendor', 'all_participants') NOT NULL,
    `recipient_id` INT(11) NULL,
    `message_type` ENUM('general', 'clarification', 'announcement', 'reminder', 'instruction') DEFAULT 'general',
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `attachments` JSON NULL,
    `is_urgent` BOOLEAN DEFAULT FALSE,
    `is_read` BOOLEAN DEFAULT FALSE,
    `read_at` DATETIME NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_negotiation` (`id_negotiation`),
    INDEX `idx_round` (`id_round`),
    INDEX `idx_sender` (`sender_type`, `sender_id`),
    INDEX `idx_recipient` (`recipient_type`, `recipient_id`),
    INDEX `idx_read_status` (`is_read`),
    INDEX `idx_urgent` (`is_urgent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Negotiation Activity Logs Table
CREATE TABLE IF NOT EXISTS `negotiation_logs` (
    `id_log` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `id_negotiation` VARCHAR(20) NOT NULL,
    `id_round` VARCHAR(20) NULL,
    `user_type` ENUM('procurement', 'vendor') NOT NULL,
    `user_id` INT(11) NOT NULL,
    `action` VARCHAR(100) NOT NULL,
    `description` TEXT NULL,
    `old_values` JSON NULL,
    `new_values` JSON NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX `idx_negotiation` (`id_negotiation`),
    INDEX `idx_round` (`id_round`),
    INDEX `idx_user` (`user_type`, `user_id`),
    INDEX `idx_action` (`action`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Negotiation Templates Table
CREATE TABLE IF NOT EXISTS `negotiation_templates` (
    `id_template` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `template_name` VARCHAR(255) NOT NULL,
    `template_type` ENUM('negotiation', 'round', 'message') NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `parameters` JSON NULL,
    `is_active` BOOLEAN DEFAULT TRUE,
    `created_by` INT(11) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX `idx_type` (`template_type`),
    INDEX `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- CREATE VIEWS FOR REPORTING
-- ============================================================================

-- View for negotiation statistics
CREATE OR REPLACE VIEW `v_negotiation_stats` AS
SELECT 
    tn.id_negotiation,
    tn.negotiation_title,
    tn.status,
    tn.current_round,
    tn.max_rounds,
    COUNT(DISTINCT np.id_participant) as total_participants,
    SUM(CASE WHEN np.participation_status = 'accepted' THEN 1 ELSE 0 END) as active_participants,
    COUNT(DISTINCT nr.id_round) as total_rounds,
    COUNT(DISTINCT nresp.id_response) as total_responses,
    SUM(CASE WHEN nresp.status = 'submitted' THEN 1 ELSE 0 END) as submitted_responses,
    MIN(nresp.revised_total_price) as best_price,
    AVG(nresp.revised_total_price) as avg_price,
    COUNT(DISTINCT nm.id_message) as total_messages
FROM tender_negotiations tn
LEFT JOIN negotiation_participants np ON np.id_negotiation = tn.id_negotiation
LEFT JOIN negotiation_rounds nr ON nr.id_negotiation = tn.id_negotiation
LEFT JOIN negotiation_responses nresp ON nresp.id_round = nr.id_round
LEFT JOIN negotiation_messages nm ON nm.id_negotiation = tn.id_negotiation
GROUP BY tn.id_negotiation;

-- View for vendor performance
CREATE OR REPLACE VIEW `v_vendor_performance` AS
SELECT 
    np.id_vendor,
    v.company_name,
    COUNT(DISTINCT np.id_negotiation) as negotiations_participated,
    SUM(CASE WHEN np.participation_status = 'accepted' THEN 1 ELSE 0 END) as accepted_invitations,
    COUNT(DISTINCT nresp.id_response) as total_responses,
    AVG(nresp.price_change_percentage) as avg_price_change,
    SUM(CASE WHEN nresp.status = 'accepted' THEN 1 ELSE 0 END) as accepted_responses
FROM negotiation_participants np
LEFT JOIN vendor v ON v.vendor_id = np.id_vendor
LEFT JOIN negotiation_responses nresp ON nresp.id_participant = np.id_participant
GROUP BY np.id_vendor;

-- ============================================================================
-- CREATE TRIGGERS FOR AUDIT LOGGING
-- ============================================================================

-- Trigger for negotiation status changes
DELIMITER $$
CREATE TRIGGER `tr_negotiation_status_change` 
AFTER UPDATE ON `tender_negotiations`
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO negotiation_logs (
            id_negotiation, 
            user_type, 
            user_id, 
            action, 
            description, 
            old_values, 
            new_values
        ) VALUES (
            NEW.id_negotiation,
            'procurement',
            NEW.initiated_by,
            'status_change',
            CONCAT('Status changed from ', OLD.status, ' to ', NEW.status),
            JSON_OBJECT('status', OLD.status),
            JSON_OBJECT('status', NEW.status)
        );
    END IF;
END$$

-- Trigger for response submissions
CREATE TRIGGER `tr_response_submitted` 
AFTER UPDATE ON `negotiation_responses`
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status AND NEW.status = 'submitted' THEN
        INSERT INTO negotiation_logs (
            id_negotiation, 
            id_round,
            user_type, 
            user_id, 
            action, 
            description, 
            new_values
        ) 
        SELECT 
            nr.id_negotiation,
            NEW.id_round,
            'vendor',
            np.id_vendor,
            'response_submitted',
            CONCAT('Vendor submitted response for round ', nr.round_number),
            JSON_OBJECT('response_id', NEW.id_response, 'price', NEW.revised_total_price)
        FROM negotiation_rounds nr
        JOIN negotiation_participants np ON np.id_participant = NEW.id_participant
        WHERE nr.id_round = NEW.id_round;
    END IF;
END$$

DELIMITER ;

-- ============================================================================
-- INSERT DEFAULT TEMPLATES
-- ============================================================================

INSERT IGNORE INTO `negotiation_templates` (`template_name`, `template_type`, `title`, `description`, `parameters`, `created_by`) VALUES
('Standard Price Negotiation', 'negotiation', 'Price Negotiation for {tender_title}', 'Standard price negotiation process for selected vendors', JSON_ARRAY('price', 'delivery_days', 'warranty_months'), 1),
('Technical Clarification', 'negotiation', 'Technical Clarification for {tender_title}', 'Technical specifications clarification process', JSON_ARRAY('technical_specs', 'compliance'), 1),
('Final Best Offer', 'round', 'Final Best and Last Offer', 'Submit your final best offer for this tender', JSON_ARRAY('price', 'delivery_days', 'warranty_months', 'payment_terms'), 1),
('Welcome Message', 'message', 'Welcome to Negotiation Process', 'Thank you for participating in the negotiation process. Please review the requirements and submit your best offer.', NULL, 1);

-- ============================================================================
-- CREATE INDEXES FOR PERFORMANCE OPTIMIZATION
-- ============================================================================

-- Additional composite indexes for better query performance
CREATE INDEX `idx_negotiation_status_date` ON `tender_negotiations` (`status`, `created_at`);
CREATE INDEX `idx_participant_status_vendor` ON `negotiation_participants` (`participation_status`, `id_vendor`);
CREATE INDEX `idx_response_status_price` ON `negotiation_responses` (`status`, `revised_total_price`);
CREATE INDEX `idx_message_unread_recipient` ON `negotiation_messages` (`is_read`, `recipient_type`, `recipient_id`);

-- ============================================================================
-- GRANT PERMISSIONS (if needed)
-- ============================================================================

-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.tender_negotiations TO 'eproc_user'@'%';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.negotiation_participants TO 'eproc_user'@'%';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.negotiation_rounds TO 'eproc_user'@'%';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.negotiation_responses TO 'eproc_user'@'%';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.negotiation_messages TO 'eproc_user'@'%';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.negotiation_logs TO 'eproc_user'@'%';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON eproc.negotiation_templates TO 'eproc_user'@'%';

-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Check if all tables are created successfully
SELECT 
    TABLE_NAME, 
    TABLE_ROWS, 
    DATA_LENGTH, 
    INDEX_LENGTH,
    CREATE_TIME
FROM information_schema.TABLES 
WHERE TABLE_SCHEMA = 'eproc' 
AND TABLE_NAME LIKE '%negotiation%'
ORDER BY TABLE_NAME;

-- Show table structures
-- DESCRIBE tender_negotiations;
-- DESCRIBE negotiation_participants;
-- DESCRIBE negotiation_rounds;
-- DESCRIBE negotiation_responses;
-- DESCRIBE negotiation_messages;
-- DESCRIBE negotiation_logs;
-- DESCRIBE negotiation_templates;

-- ============================================================================
-- END OF SCRIPT
-- ============================================================================