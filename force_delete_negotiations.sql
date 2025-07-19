-- Force delete negotiations NEG0007 and NEG0008
-- First disable foreign key checks temporarily

SET FOREIGN_KEY_CHECKS = 0;

-- Delete from all related tables
DELETE FROM negotiation_logs WHERE id_negotiation IN ('NEG0007', 'NEG0008');
DELETE FROM negotiation_messages WHERE id_negotiation IN ('NEG0007', 'NEG0008');
DELETE FROM negotiation_responses WHERE id_round IN (SELECT id_round FROM negotiation_rounds WHERE id_negotiation IN ('NEG0007', 'NEG0008'));
DELETE FROM negotiation_rounds WHERE id_negotiation IN ('NEG0007', 'NEG0008');
DELETE FROM negotiation_participants WHERE id_negotiation IN ('NEG0007', 'NEG0008');
DELETE FROM tender_negotiations WHERE id_negotiation IN ('NEG0007', 'NEG0008');

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Verify deletion
SELECT 'All tables checked - should show 0 for all:' as status;
SELECT 'tender_negotiations' as table_name, COUNT(*) as remaining FROM tender_negotiations WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'negotiation_participants', COUNT(*) FROM negotiation_participants WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'negotiation_rounds', COUNT(*) FROM negotiation_rounds WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'negotiation_messages', COUNT(*) FROM negotiation_messages WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'negotiation_logs', COUNT(*) FROM negotiation_logs WHERE id_negotiation IN ('NEG0007', 'NEG0008');