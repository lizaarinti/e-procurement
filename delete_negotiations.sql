-- SQL Script to Delete Negotiations NEG0007 and NEG0008
-- This script will delete all related data in the correct order to avoid foreign key constraints

-- Step 1: Delete negotiation logs
DELETE FROM negotiation_logs 
WHERE id_negotiation IN ('NEG0007', 'NEG0008');

-- Step 2: Delete negotiation messages
DELETE FROM negotiation_messages 
WHERE id_negotiation IN ('NEG0007', 'NEG0008');

-- Step 3: Delete negotiation responses
DELETE FROM negotiation_responses 
WHERE id_round IN (
    SELECT id_round 
    FROM negotiation_rounds 
    WHERE id_negotiation IN ('NEG0007', 'NEG0008')
);

-- Step 4: Delete negotiation rounds
DELETE FROM negotiation_rounds 
WHERE id_negotiation IN ('NEG0007', 'NEG0008');

-- Step 5: Delete negotiation participants
DELETE FROM negotiation_participants 
WHERE id_negotiation IN ('NEG0007', 'NEG0008');

-- Step 6: Delete main negotiation records
DELETE FROM tender_negotiations 
WHERE id_negotiation IN ('NEG0007', 'NEG0008');

-- Verify deletion
SELECT 'Checking tender_negotiations:' as table_name, COUNT(*) as remaining_count 
FROM tender_negotiations 
WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'Checking negotiation_participants:', COUNT(*) 
FROM negotiation_participants 
WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'Checking negotiation_rounds:', COUNT(*) 
FROM negotiation_rounds 
WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'Checking negotiation_responses:', COUNT(*) 
FROM negotiation_responses 
WHERE id_round IN (
    SELECT id_round 
    FROM negotiation_rounds 
    WHERE id_negotiation IN ('NEG0007', 'NEG0008')
)
UNION ALL
SELECT 'Checking negotiation_messages:', COUNT(*) 
FROM negotiation_messages 
WHERE id_negotiation IN ('NEG0007', 'NEG0008')
UNION ALL
SELECT 'Checking negotiation_logs:', COUNT(*) 
FROM negotiation_logs 
WHERE id_negotiation IN ('NEG0007', 'NEG0008');