# Tender Deletion Guide

## Overview
This guide provides instructions for safely removing tender data for SPP/008/07/2025 and SPP/009/07/2025 from the E-Procurement system.

## Target Tender Numbers
- SPP/008/07/2025
- SPP/009/07/2025

## Database Structure Analysis

### Primary Tables
1. **tender** - Main tender table
   - Primary Key: `id_tender`
   - Unique Key: `tender_number`
   - File columns: `specification_file`, `terms_file`

### Related Tables (Foreign Key Dependencies)
1. **vendor_quotation** - Vendor quotations for tenders
   - References: `id_tender` → `tender.id_tender`
   - File columns: `technical_proposal`, `financial_proposal`, `company_profile`, `supporting_docs`

2. **purchase_orders** - Purchase orders created from tenders
   - References: `id_tender` → `tender.id_tender`
   - Child tables: `purchase_order_items`, `po_approvals`, `po_documents`, `po_deliveries`, `po_status_history`

3. **tender_negotiations** - Negotiation records
   - References: `id_tender` → `tender.id_tender`
   - Child tables: `negotiation_rounds`, `negotiation_messages`, `negotiation_responses`, `negotiation_documents`, `negotiation_email_logs`

4. **tender_evaluation** - Evaluation records (if exists)
   - References: `id_tender` → `tender.id_tender`
   - Child tables: `evaluation_scores`, `evaluation_criteria`

5. **vendor_quotation_items** - Quotation item details (if exists)
   - References: `id_quotation` → `vendor_quotation.id_quotation`

## File Types to Check
- Tender specification files
- Terms and conditions files
- Technical proposals
- Financial proposals
- Company profiles
- Supporting documents
- PO documents
- Negotiation documents
- TOR (Terms of Reference) documents
- Evaluation documents

## Deletion Process

### Step 1: Database Analysis
Run the SQL script to check what data exists:
```bash
mysql -u username -p database_name < safe_tender_deletion.sql
```

### Step 2: File Analysis
Run the PHP script to check associated files:
```bash
php cleanup_tender_files.php
```

### Step 3: Backup (CRITICAL)
Before deletion, create a complete backup:
```bash
# Database backup
mysqldump -u username -p database_name > backup_before_deletion.sql

# File backup
tar -czf tender_files_backup.tar.gz uploads/
```

### Step 4: Database Deletion
1. Edit the `safe_tender_deletion.sql` file
2. Uncomment the deletion section
3. Run the script:
```bash
mysql -u username -p database_name < safe_tender_deletion.sql
```

### Step 5: File Cleanup
1. Edit the `cleanup_tender_files.php` file
2. Update database configuration
3. Uncomment the deletion section
4. Run the script:
```bash
php cleanup_tender_files.php
```

## Deletion Order (to avoid FK violations)
1. po_status_history
2. po_deliveries
3. po_documents
4. po_approvals
5. purchase_order_items
6. purchase_orders
7. negotiation_documents
8. negotiation_email_logs
9. negotiation_responses
10. negotiation_messages
11. negotiation_rounds
12. tender_negotiations
13. evaluation_scores
14. evaluation_criteria
15. tender_evaluation
16. vendor_quotation_items
17. vendor_quotation
18. tender (final)

## Safety Measures
1. **Transaction Control**: All deletions wrapped in transactions
2. **Foreign Key Checks**: Temporarily disabled during deletion
3. **Backup Creation**: Automatic backup of files before deletion
4. **Dry Run**: Scripts show what will be deleted before actual deletion
5. **Rollback Capability**: Transaction can be rolled back if issues occur

## Files Created
- `/home/bahari/Eproc-BTM/safe_tender_deletion.sql` - Database deletion script
- `/home/bahari/Eproc-BTM/cleanup_tender_files.php` - File cleanup script
- `/home/bahari/Eproc-BTM/TENDER_DELETION_GUIDE.md` - This documentation

## Pre-Deletion Checklist
- [ ] Database backup created
- [ ] File backup created
- [ ] Database connection tested
- [ ] File permissions checked
- [ ] Scripts reviewed and customized
- [ ] Dry run completed successfully
- [ ] Team notification sent (if applicable)

## Post-Deletion Verification
1. Verify tender records are deleted:
```sql
SELECT * FROM tender WHERE tender_number IN ('SPP/008/07/2025', 'SPP/009/07/2025');
```

2. Check for orphaned records:
```sql
SELECT * FROM vendor_quotation WHERE id_tender NOT IN (SELECT id_tender FROM tender);
```

3. Verify file cleanup:
```bash
find uploads/ -name "*SPP-008-07-2025*" -o -name "*SPP-009-07-2025*"
```

## Recovery Process
If you need to restore the data:
1. Restore database from backup:
```bash
mysql -u username -p database_name < backup_before_deletion.sql
```

2. Restore files from backup:
```bash
tar -xzf tender_files_backup.tar.gz
```

## Notes
- These tender numbers were not found in the current codebase, indicating they exist only in the database
- The deletion scripts are designed to be safe and reversible
- Always test in a development environment first
- Consider the impact on reporting and audit trails before deletion

## Contact
For questions or issues with this deletion process, contact the system administrator or development team.