-- Safe Tender Deletion Script
-- For tender numbers: SPP/008/07/2025 and SPP/009/07/2025
-- This script deletes all associated data in the correct order to avoid foreign key violations

-- First, disable foreign key checks to ensure smooth deletion
SET FOREIGN_KEY_CHECKS = 0;

-- Start transaction for safety
START TRANSACTION;

-- Step 1: Get tender IDs for the tender numbers we want to delete
SELECT 
    id_tender,
    tender_number,
    title,
    status,
    created_at,
    specification_file,
    terms_file
FROM tender 
WHERE tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Step 2: Check what data is associated with these tenders
-- Check quotations
SELECT 
    'vendor_quotation' as table_name,
    vq.id_quotation,
    vq.id_tender,
    vq.id_vendor,
    vq.technical_proposal,
    vq.financial_proposal,
    vq.company_profile,
    vq.supporting_docs
FROM vendor_quotation vq
JOIN tender t ON vq.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Check purchase orders
SELECT 
    'purchase_orders' as table_name,
    po.id_po,
    po.po_number,
    po.id_tender,
    po.status
FROM purchase_orders po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Check negotiations
SELECT 
    'tender_negotiations' as table_name,
    tn.id_negotiation,
    tn.id_tender,
    tn.negotiation_number,
    tn.status
FROM tender_negotiations tn
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Check evaluation data (if table exists)
SELECT 
    'tender_evaluation' as table_name,
    te.id_evaluation,
    te.id_tender
FROM tender_evaluation te
JOIN tender t ON te.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Check evaluation scores (if table exists)
SELECT 
    'evaluation_scores' as table_name,
    es.id_score,
    es.id_evaluation
FROM evaluation_scores es
JOIN tender_evaluation te ON es.id_evaluation = te.id_evaluation
JOIN tender t ON te.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Check evaluation criteria (if table exists)
SELECT 
    'evaluation_criteria' as table_name,
    ec.id_criteria,
    ec.id_evaluation
FROM evaluation_criteria ec
JOIN tender_evaluation te ON ec.id_evaluation = te.id_evaluation
JOIN tender t ON te.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- ROLLBACK to prevent any changes during the check phase
ROLLBACK;

-- ============================================================================
-- ACTUAL DELETION SCRIPT (uncomment and run after reviewing above results)
-- ============================================================================

/*
-- Re-enable transaction after review
START TRANSACTION;

-- Step 3: Delete associated data in correct order (from most dependent to least dependent)

-- 3.1: Delete PO status history
DELETE posh FROM po_status_history posh
JOIN purchase_orders po ON posh.id_po = po.id_po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.2: Delete PO deliveries
DELETE pod FROM po_deliveries pod
JOIN purchase_orders po ON pod.id_po = po.id_po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.3: Delete PO documents
DELETE pd FROM po_documents pd
JOIN purchase_orders po ON pd.id_po = po.id_po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.4: Delete PO approvals
DELETE pa FROM po_approvals pa
JOIN purchase_orders po ON pa.id_po = po.id_po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.5: Delete purchase order items
DELETE poi FROM purchase_order_items poi
JOIN purchase_orders po ON poi.id_po = po.id_po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.6: Delete purchase orders
DELETE po FROM purchase_orders po
JOIN tender t ON po.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.7: Delete negotiation documents
DELETE nd FROM negotiation_documents nd
JOIN tender_negotiations tn ON nd.id_negotiation = tn.id_negotiation
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.8: Delete negotiation email logs
DELETE nel FROM negotiation_email_logs nel
JOIN tender_negotiations tn ON nel.id_negotiation = tn.id_negotiation
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.9: Delete negotiation responses
DELETE nr FROM negotiation_responses nr
JOIN negotiation_rounds nrd ON nr.id_round = nrd.id_round
JOIN tender_negotiations tn ON nrd.id_negotiation = tn.id_negotiation
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.10: Delete negotiation messages
DELETE nm FROM negotiation_messages nm
JOIN negotiation_rounds nrd ON nm.id_round = nrd.id_round
JOIN tender_negotiations tn ON nrd.id_negotiation = tn.id_negotiation
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.11: Delete negotiation rounds
DELETE nrd FROM negotiation_rounds nrd
JOIN tender_negotiations tn ON nrd.id_negotiation = tn.id_negotiation
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.12: Delete tender negotiations
DELETE tn FROM tender_negotiations tn
JOIN tender t ON tn.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.13: Delete evaluation scores (if table exists)
DELETE es FROM evaluation_scores es
JOIN tender_evaluation te ON es.id_evaluation = te.id_evaluation
JOIN tender t ON te.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.14: Delete evaluation criteria (if table exists)
DELETE ec FROM evaluation_criteria ec
JOIN tender_evaluation te ON ec.id_evaluation = te.id_evaluation
JOIN tender t ON te.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.15: Delete tender evaluation (if table exists)
DELETE te FROM tender_evaluation te
JOIN tender t ON te.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.16: Delete vendor quotation items (if table exists)
DELETE vqi FROM vendor_quotation_items vqi
JOIN vendor_quotation vq ON vqi.id_quotation = vq.id_quotation
JOIN tender t ON vq.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.17: Delete vendor quotations
DELETE vq FROM vendor_quotation vq
JOIN tender t ON vq.id_tender = t.id_tender
WHERE t.tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- 3.18: Finally, delete the tender records themselves
DELETE FROM tender 
WHERE tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');

-- Show what was deleted
SELECT 
    ROW_COUNT() as deleted_tender_records,
    'Tender records deleted' as description;

-- Commit the transaction
COMMIT;
*/

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Instructions for use:
-- 1. First run the script as-is to see what data exists
-- 2. Review the results to understand what will be deleted
-- 3. Uncomment the deletion section and run it to actually delete the data
-- 4. Make sure to backup your database before running the deletion!