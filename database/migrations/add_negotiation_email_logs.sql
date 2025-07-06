-- Migration untuk menambahkan tabel email logs untuk fitur negosiasi
-- File: database/migrations/add_negotiation_email_logs.sql
-- Created: 2025-07-06

-- Buat tabel untuk log email negosiasi
CREATE TABLE IF NOT EXISTS `negotiation_email_logs` (
  `id_email_log` varchar(50) NOT NULL PRIMARY KEY,
  `id_negotiation` varchar(50) NOT NULL,
  `id_round` varchar(50) DEFAULT NULL,
  `email_type` enum('invitation','new_round','response_received','message','completed','reminder','document_notification') NOT NULL,
  `recipient_type` enum('vendor','admin','procurement') NOT NULL DEFAULT 'vendor',
  `recipient_id` varchar(50) NOT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `email_status` enum('pending','sent','failed','bounced') NOT NULL DEFAULT 'pending',
  `sent_at` datetime DEFAULT NULL,
  `failed_reason` text DEFAULT NULL,
  `retry_count` int(11) DEFAULT 0,
  `email_data` longtext DEFAULT NULL COMMENT 'JSON data used for email template',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  -- Foreign Keys
  INDEX `idx_negotiation` (`id_negotiation`),
  INDEX `idx_round` (`id_round`),
  INDEX `idx_recipient` (`recipient_id`),
  INDEX `idx_email_status` (`email_status`),
  INDEX `idx_email_type` (`email_type`),
  INDEX `idx_sent_at` (`sent_at`),
  
  -- Constraints
  CONSTRAINT `fk_email_logs_negotiation` 
    FOREIGN KEY (`id_negotiation`) 
    REFERENCES `tender_negotiations` (`id_negotiation`) 
    ON DELETE CASCADE ON UPDATE CASCADE,
    
  CONSTRAINT `fk_email_logs_round` 
    FOREIGN KEY (`id_round`) 
    REFERENCES `negotiation_rounds` (`id_round`) 
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Buat tabel untuk email templates management (opsional)
CREATE TABLE IF NOT EXISTS `email_templates` (
  `id_template` varchar(50) NOT NULL PRIMARY KEY,
  `template_name` varchar(100) NOT NULL,
  `template_code` varchar(100) NOT NULL UNIQUE,
  `template_type` enum('negotiation','tender','quotation','general') NOT NULL DEFAULT 'negotiation',
  `subject_template` varchar(500) NOT NULL,
  `body_template` longtext NOT NULL,
  `template_variables` longtext DEFAULT NULL COMMENT 'JSON array of available variables',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  INDEX `idx_template_code` (`template_code`),
  INDEX `idx_template_type` (`template_type`),
  INDEX `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default email templates
INSERT INTO `email_templates` (`id_template`, `template_name`, `template_code`, `template_type`, `subject_template`, `body_template`, `template_variables`) VALUES
('TMPL_001', 'Negotiation Invitation', 'negotiation_invitation', 'negotiation', 'Undangan Negosiasi - {{tender_number}}', 'negotiation_invitation.php', '["vendor_name","tender_number","tender_title","negotiation_number","start_date","end_date","procurement_officer","procurement_email","procurement_phone","negotiation_url"]'),
('TMPL_002', 'New Round Notification', 'negotiation_new_round', 'negotiation', 'Round Negosiasi Baru - {{tender_number}}', 'negotiation_new_round.php', '["vendor_name","tender_number","tender_title","round_number","round_type","round_start_date","round_end_date","round_description","current_position","last_price","requirements","round_url"]'),
('TMPL_003', 'Response Received', 'negotiation_response_received', 'negotiation', 'Respon Negosiasi Diterima - {{tender_number}}', 'negotiation_response_received.php', '["tender_number","tender_title","vendor_name","round_number","submit_date","response_status","price_changes","total_old_price","total_new_price","commercial_terms","response_notes","documents","review_url","procurement_officer","round_end_date","remaining_time"]'),
('TMPL_004', 'Negotiation Message', 'negotiation_message', 'negotiation', 'Pesan Negosiasi - {{tender_number}}', 'negotiation_message.php', '["tender_number","tender_title","negotiation_number","round_number","sender_name","sender_role","recipient_name","recipient_role","message_date","message_subject","message_content","attachments","message_type","reply_url","procurement_officer","procurement_email","procurement_phone","deadline_reminder"]'),
('TMPL_005', 'Negotiation Completed', 'negotiation_completed', 'negotiation', 'Negosiasi Selesai - {{tender_number}}', 'negotiation_completed.php', '["vendor_name","tender_number","tender_title","negotiation_number","total_rounds","completion_date","is_winner","final_price","final_results","your_final_rank","your_initial_price","your_final_price","your_price_reduction","your_reduction_percentage","your_total_responses","procurement_officer","procurement_email","procurement_phone","negotiation_detail_url","evaluation_notes"]');

-- Buat tabel untuk email queue (untuk handling bulk emails)
CREATE TABLE IF NOT EXISTS `email_queue` (
  `id_queue` varchar(50) NOT NULL PRIMARY KEY,
  `email_type` varchar(100) NOT NULL,
  `priority` enum('low','normal','high','urgent') NOT NULL DEFAULT 'normal',
  `recipient_email` varchar(255) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `email_body` longtext NOT NULL,
  `email_data` longtext DEFAULT NULL COMMENT 'JSON data for the email',
  `status` enum('pending','processing','sent','failed','cancelled') NOT NULL DEFAULT 'pending',
  `scheduled_at` datetime DEFAULT NULL,
  `sent_at` datetime DEFAULT NULL,
  `failed_reason` text DEFAULT NULL,
  `retry_count` int(11) DEFAULT 0,
  `max_retries` int(11) DEFAULT 3,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  INDEX `idx_status` (`status`),
  INDEX `idx_priority` (`priority`),
  INDEX `idx_scheduled_at` (`scheduled_at`),
  INDEX `idx_email_type` (`email_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Buat view untuk statistik email
CREATE OR REPLACE VIEW `v_email_statistics` AS
SELECT 
    el.email_type,
    COUNT(*) as total_emails,
    SUM(CASE WHEN el.email_status = 'sent' THEN 1 ELSE 0 END) as sent_count,
    SUM(CASE WHEN el.email_status = 'failed' THEN 1 ELSE 0 END) as failed_count,
    SUM(CASE WHEN el.email_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
    ROUND((SUM(CASE WHEN el.email_status = 'sent' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as success_rate,
    DATE(el.created_at) as email_date
FROM `negotiation_email_logs` el
GROUP BY el.email_type, DATE(el.created_at)
ORDER BY el.created_at DESC;

-- Buat stored procedure untuk cleanup old email logs (optional)
DELIMITER //
CREATE PROCEDURE `cleanup_old_email_logs`(IN days_to_keep INT DEFAULT 90)
BEGIN
    DECLARE exit handler for sqlexception
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    
    START TRANSACTION;
    
    -- Delete email logs older than specified days
    DELETE FROM `negotiation_email_logs` 
    WHERE `created_at` < DATE_SUB(NOW(), INTERVAL days_to_keep DAY);
    
    -- Delete old email queue entries
    DELETE FROM `email_queue` 
    WHERE `created_at` < DATE_SUB(NOW(), INTERVAL days_to_keep DAY)
    AND `status` IN ('sent', 'failed', 'cancelled');
    
    COMMIT;
    
    SELECT CONCAT('Cleaned up email logs older than ', days_to_keep, ' days') as result;
END //
DELIMITER ;

-- Buat event untuk auto cleanup (akan berjalan setiap minggu)
-- SET GLOBAL event_scheduler = ON;
-- 
-- CREATE EVENT IF NOT EXISTS `event_cleanup_email_logs`
-- ON SCHEDULE EVERY 1 WEEK
-- STARTS CURRENT_TIMESTAMP
-- DO
--   CALL cleanup_old_email_logs(90);

-- Tambahkan beberapa index tambahan untuk performa
ALTER TABLE `negotiation_email_logs` 
ADD INDEX `idx_composite_status_type` (`email_status`, `email_type`),
ADD INDEX `idx_composite_negotiation_type` (`id_negotiation`, `email_type`);

-- Insert sample log untuk testing (optional - hapus jika tidak diperlukan)
-- INSERT INTO `negotiation_email_logs` 
-- (`id_email_log`, `id_negotiation`, `email_type`, `recipient_type`, `recipient_id`, `recipient_email`, `subject`, `email_status`) 
-- VALUES 
-- ('EML_TEST_001', 'NEG_TEST_001', 'invitation', 'vendor', 'VND_001', 'test@vendor.com', 'Test Email', 'sent');

COMMIT;