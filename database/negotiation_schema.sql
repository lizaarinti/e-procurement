-- =====================================================
-- E-Procurement Negotiation System Database Schema
-- =====================================================

-- 1. Main negotiation sessions table
CREATE TABLE tender_negotiations (
    id_negotiation VARCHAR(20) PRIMARY KEY,
    id_tender INT NOT NULL,
    negotiation_title VARCHAR(255) NOT NULL,
    negotiation_type ENUM('post_evaluation', 'clarification', 'contract') DEFAULT 'post_evaluation',
    status ENUM('initiated', 'active', 'paused', 'completed', 'cancelled') DEFAULT 'initiated',
    current_round INT DEFAULT 1,
    max_rounds INT DEFAULT 3,
    initiated_by INT NOT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NULL,
    deadline DATETIME NOT NULL,
    description TEXT NULL,
    negotiation_parameters JSON NULL, -- Negotiable items: price, delivery, warranty, etc
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tender) REFERENCES tender(id_tender) ON DELETE CASCADE,
    FOREIGN KEY (initiated_by) REFERENCES user(user_id) ON DELETE RESTRICT,
    INDEX idx_tender_negotiations (id_tender),
    INDEX idx_negotiation_status (status),
    INDEX idx_negotiation_dates (start_date, end_date)
);

-- 2. Negotiation participants (selected vendors)
CREATE TABLE negotiation_participants (
    id_participant INT AUTO_INCREMENT PRIMARY KEY,
    id_negotiation VARCHAR(20) NOT NULL,
    id_vendor INT NOT NULL,
    id_quotation INT NOT NULL,
    participation_status ENUM('invited', 'accepted', 'declined', 'withdrawn') DEFAULT 'invited',
    initial_rank INT NULL, -- Rank from evaluation
    initial_score DECIMAL(5,2) NULL, -- Score from evaluation
    invited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    responded_at TIMESTAMP NULL,
    notes TEXT NULL,
    FOREIGN KEY (id_negotiation) REFERENCES tender_negotiations(id_negotiation) ON DELETE CASCADE,
    FOREIGN KEY (id_vendor) REFERENCES vendor(vendor_id) ON DELETE CASCADE,
    FOREIGN KEY (id_quotation) REFERENCES vendor_quotation(id_quotation) ON DELETE CASCADE,
    UNIQUE KEY unique_negotiation_vendor (id_negotiation, id_vendor),
    INDEX idx_negotiation_participants (id_negotiation),
    INDEX idx_vendor_negotiations (id_vendor)
);

-- 3. Negotiation rounds
CREATE TABLE negotiation_rounds (
    id_round VARCHAR(20) PRIMARY KEY,
    id_negotiation VARCHAR(20) NOT NULL,
    round_number INT NOT NULL,
    round_type ENUM('clarification', 'price_negotiation', 'technical_discussion', 'final_offer') DEFAULT 'price_negotiation',
    status ENUM('draft', 'active', 'completed', 'cancelled') DEFAULT 'draft',
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    start_date DATETIME NOT NULL,
    end_date DATETIME NULL,
    deadline DATETIME NOT NULL,
    created_by INT NOT NULL,
    parameters JSON NULL, -- Round-specific parameters
    summary TEXT NULL, -- Round summary after completion
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_negotiation) REFERENCES tender_negotiations(id_negotiation) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES user(user_id) ON DELETE RESTRICT,
    UNIQUE KEY unique_negotiation_round (id_negotiation, round_number),
    INDEX idx_round_status (status),
    INDEX idx_round_dates (start_date, end_date)
);

-- 4. Vendor responses/revisions per round
CREATE TABLE negotiation_responses (
    id_response VARCHAR(20) PRIMARY KEY,
    id_round VARCHAR(20) NOT NULL,
    id_participant INT NOT NULL,
    response_type ENUM('quote_revision', 'technical_clarification', 'commercial_offer', 'final_offer') DEFAULT 'quote_revision',
    status ENUM('draft', 'submitted', 'under_review', 'accepted', 'rejected') DEFAULT 'draft',
    
    -- Financial data
    revised_total_price DECIMAL(15,2) NULL,
    price_change_percentage DECIMAL(5,2) NULL,
    currency VARCHAR(3) DEFAULT 'IDR',
    
    -- Commercial terms
    delivery_days INT NULL,
    warranty_months INT NULL,
    payment_terms VARCHAR(255) NULL,
    
    -- Technical specifications
    technical_notes TEXT NULL,
    specification_changes JSON NULL,
    
    -- Documents
    revised_financial_proposal VARCHAR(255) NULL,
    revised_technical_proposal VARCHAR(255) NULL,
    supporting_documents VARCHAR(255) NULL,
    
    -- Metadata
    submitted_at TIMESTAMP NULL,
    reviewed_at TIMESTAMP NULL,
    reviewed_by INT NULL,
    review_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_round) REFERENCES negotiation_rounds(id_round) ON DELETE CASCADE,
    FOREIGN KEY (id_participant) REFERENCES negotiation_participants(id_participant) ON DELETE CASCADE,
    FOREIGN KEY (reviewed_by) REFERENCES user(user_id) ON DELETE SET NULL,
    INDEX idx_response_round (id_round),
    INDEX idx_response_participant (id_participant),
    INDEX idx_response_status (status)
);

-- 5. Communication/messaging system
CREATE TABLE negotiation_messages (
    id_message VARCHAR(20) PRIMARY KEY,
    id_negotiation VARCHAR(20) NOT NULL,
    id_round VARCHAR(20) NULL, -- NULL for general negotiation messages
    sender_type ENUM('procurement', 'vendor') NOT NULL,
    sender_id INT NOT NULL, -- user_id or vendor_id based on sender_type
    recipient_type ENUM('procurement', 'vendor', 'all_participants') NOT NULL,
    recipient_id INT NULL, -- NULL for broadcast messages
    
    message_type ENUM('general', 'clarification', 'feedback', 'announcement', 'reminder') DEFAULT 'general',
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    attachments JSON NULL, -- Array of attachment file names
    
    is_read BOOLEAN DEFAULT FALSE,
    is_urgent BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_negotiation) REFERENCES tender_negotiations(id_negotiation) ON DELETE CASCADE,
    FOREIGN KEY (id_round) REFERENCES negotiation_rounds(id_round) ON DELETE SET NULL,
    INDEX idx_message_negotiation (id_negotiation),
    INDEX idx_message_round (id_round),
    INDEX idx_message_sender (sender_type, sender_id),
    INDEX idx_message_recipient (recipient_type, recipient_id),
    INDEX idx_message_read (is_read),
    INDEX idx_message_created (created_at)
);

-- 6. Negotiation activity log
CREATE TABLE negotiation_logs (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_negotiation VARCHAR(20) NOT NULL,
    action_type ENUM('created', 'started', 'round_started', 'response_submitted', 'message_sent', 'status_changed', 'completed', 'cancelled') NOT NULL,
    performed_by INT NOT NULL,
    performed_by_type ENUM('user', 'vendor') DEFAULT 'user',
    target_type ENUM('negotiation', 'round', 'response', 'message') NULL,
    target_id VARCHAR(20) NULL,
    action_data JSON NULL, -- Additional action-specific data
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (id_negotiation) REFERENCES tender_negotiations(id_negotiation) ON DELETE CASCADE,
    INDEX idx_log_negotiation (id_negotiation),
    INDEX idx_log_action (action_type),
    INDEX idx_log_performer (performed_by_type, performed_by),
    INDEX idx_log_created (created_at)
);

-- 7. Negotiation settings/templates
CREATE TABLE negotiation_templates (
    id_template INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(255) NOT NULL,
    template_type ENUM('post_evaluation', 'clarification', 'contract') NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    default_rounds INT DEFAULT 2,
    default_duration_days INT DEFAULT 7,
    allowed_parameters JSON NOT NULL, -- What can be negotiated
    auto_rules JSON NULL, -- Automatic rules/triggers
    description TEXT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES user(user_id) ON DELETE RESTRICT,
    INDEX idx_template_type (template_type),
    INDEX idx_template_active (is_active)
);

-- =====================================================
-- Triggers and Procedures
-- =====================================================

-- Trigger to update tender status when negotiation starts
DELIMITER //
CREATE TRIGGER tr_negotiation_start 
AFTER INSERT ON tender_negotiations
FOR EACH ROW
BEGIN
    IF NEW.status = 'active' THEN
        UPDATE tender SET status = 'negotiation' WHERE id_tender = NEW.id_tender;
    END IF;
END//

-- Trigger to log negotiation activities
CREATE TRIGGER tr_negotiation_activity_log
AFTER UPDATE ON tender_negotiations
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO negotiation_logs (
            id_negotiation, action_type, performed_by, description, action_data
        ) VALUES (
            NEW.id_negotiation, 
            'status_changed', 
            NEW.initiated_by,
            CONCAT('Status changed from ', OLD.status, ' to ', NEW.status),
            JSON_OBJECT('old_status', OLD.status, 'new_status', NEW.status)
        );
    END IF;
END//

-- Trigger to auto-update negotiation status when all rounds completed
CREATE TRIGGER tr_round_completion_check
AFTER UPDATE ON negotiation_rounds  
FOR EACH ROW
BEGIN
    DECLARE total_rounds INT;
    DECLARE completed_rounds INT;
    
    IF NEW.status = 'completed' AND OLD.status != 'completed' THEN
        SELECT COUNT(*) INTO total_rounds 
        FROM negotiation_rounds 
        WHERE id_negotiation = NEW.id_negotiation;
        
        SELECT COUNT(*) INTO completed_rounds 
        FROM negotiation_rounds 
        WHERE id_negotiation = NEW.id_negotiation AND status = 'completed';
        
        IF total_rounds = completed_rounds THEN
            UPDATE tender_negotiations 
            SET status = 'completed', end_date = NOW()
            WHERE id_negotiation = NEW.id_negotiation;
        END IF;
    END IF;
END//

DELIMITER ;

-- =====================================================
-- Initial Data / Templates
-- =====================================================

-- Default negotiation template for post-evaluation
INSERT INTO negotiation_templates (
    template_name, template_type, default_rounds, default_duration_days,
    allowed_parameters, description, created_by
) VALUES (
    'Standard Post-Evaluation Negotiation',
    'post_evaluation',
    2,
    7,
    JSON_ARRAY('price', 'delivery_days', 'warranty_months', 'payment_terms', 'technical_specifications'),
    'Standard template for post-evaluation negotiations with top vendors',
    1
), (
    'Quick Clarification Round',
    'clarification', 
    1,
    3,
    JSON_ARRAY('technical_specifications', 'delivery_details'),
    'Quick clarification template for technical questions',
    1
), (
    'Contract Terms Negotiation',
    'contract',
    3,
    14,
    JSON_ARRAY('payment_terms', 'delivery_schedule', 'penalties', 'warranty_terms', 'support_terms'),
    'Template for negotiating final contract terms',
    1
);

-- =====================================================
-- Views for Easy Data Access
-- =====================================================

-- View: Active negotiations with summary
CREATE VIEW v_active_negotiations AS
SELECT 
    tn.id_negotiation,
    tn.id_tender,
    t.tender_number,
    t.title AS tender_title,
    tn.negotiation_title,
    tn.status,
    tn.current_round,
    tn.max_rounds,
    tn.start_date,
    tn.deadline,
    COUNT(np.id_participant) AS total_participants,
    SUM(CASE WHEN np.participation_status = 'accepted' THEN 1 ELSE 0 END) AS active_participants,
    u.nama AS initiated_by_name
FROM tender_negotiations tn
JOIN tender t ON tn.id_tender = t.id_tender
LEFT JOIN negotiation_participants np ON tn.id_negotiation = np.id_negotiation
LEFT JOIN user u ON tn.initiated_by = u.user_id
WHERE tn.status IN ('initiated', 'active', 'paused')
GROUP BY tn.id_negotiation;

-- View: Vendor negotiation dashboard
CREATE VIEW v_vendor_negotiations AS  
SELECT 
    tn.id_negotiation,
    tn.id_tender,
    t.tender_number,
    t.title AS tender_title,
    tn.negotiation_title,
    tn.status AS negotiation_status,
    tn.current_round,
    tn.deadline,
    np.participation_status,
    np.initial_rank,
    np.initial_score,
    v.company_name AS vendor_name,
    COUNT(nr.id_response) AS total_responses,
    MAX(nr.submitted_at) AS last_response_date
FROM tender_negotiations tn
JOIN tender t ON tn.id_tender = t.id_tender  
JOIN negotiation_participants np ON tn.id_negotiation = np.id_negotiation
JOIN vendor v ON np.id_vendor = v.vendor_id
LEFT JOIN negotiation_responses nr ON np.id_participant = nr.id_participant
GROUP BY tn.id_negotiation, np.id_participant;

-- =====================================================
-- Indexes for Performance
-- =====================================================

-- Additional indexes for common queries
CREATE INDEX idx_tender_status_negotiation ON tender(status) WHERE status = 'negotiation';
CREATE INDEX idx_negotiation_deadline ON tender_negotiations(deadline);
CREATE INDEX idx_response_submitted ON negotiation_responses(submitted_at) WHERE submitted_at IS NOT NULL;
CREATE INDEX idx_message_unread ON negotiation_messages(is_read, recipient_type, recipient_id) WHERE is_read = FALSE;

-- =====================================================
-- Comments for Documentation
-- =====================================================

ALTER TABLE tender_negotiations COMMENT = 'Main table for managing negotiation sessions';
ALTER TABLE negotiation_participants COMMENT = 'Vendors participating in specific negotiations';
ALTER TABLE negotiation_rounds COMMENT = 'Individual rounds within a negotiation session';
ALTER TABLE negotiation_responses COMMENT = 'Vendor responses and quote revisions per round';
ALTER TABLE negotiation_messages COMMENT = 'Communication messages between procurement and vendors';
ALTER TABLE negotiation_logs COMMENT = 'Activity log for audit trail and reporting';
ALTER TABLE negotiation_templates COMMENT = 'Reusable templates for different negotiation types';