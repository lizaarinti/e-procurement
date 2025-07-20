# CRITICAL DATABASE MIGRATION REQUIRED

## Issue Summary
The `pengajuan_pembelian_non_investasi` table is missing several critical columns that are referenced in the application code. This causes Purchase Requests (PRs) with SPK to have empty/null status fields even though the `catatan` field shows "SELESAI".

## Root Cause
The database schema in `db_kepegawaian.sql` is missing the following columns:
- `status` - Used to track PR status (draft, direview, disetujui, ditolak, selesai)
- `catatan` - Used to store notes and completion information
- `type` - Used to differentiate between investasi/non_investasi
- `jenis_pengadaan` - Used to specify procurement type (barang, jasa_konsultasi, jasa_konstruksi)
- `no_order` - Used to store order number
- `order_text` - Used to store order text/description
- `created_at` - Timestamp fields
- `updated_at` - Timestamp fields

## Impact
1. When SPK is uploaded and PR is marked complete, the code tries to update the `status` field to 'selesai'
2. Since the column doesn't exist, the update silently fails
3. The `catatan` field gets updated with "SELESAI" information, but `status` remains NULL
4. This causes inconsistency in the application where completed PRs don't show proper status

## Solution
Run the migration script: `add_missing_pr_columns.sql`

```bash
mysql -u [username] -p [database_name] < add_missing_pr_columns.sql
```

## What the Migration Does
1. Adds all missing columns to `pengajuan_pembelian_non_investasi` table
2. Creates `pengajuan_pembelian_investasi` table if it doesn't exist
3. Fixes existing data by setting status='selesai' for records with "SELESAI" in catatan
4. Sets default status='draft' for records without any status
5. Adds indexes for better performance

## Code References
- `Purchase_request.php::upload_spk_and_select_vendor()` - Line where status='selesai' is set
- `M_pengajuan_pembelian_non_investasi.php` - Model expects these columns to exist
- `Vendor.php` - Queries filter by status field
- Various views that display status information

## Verification
After running the migration, verify:
1. All columns are added successfully
2. Existing PRs with "SELESAI" in catatan now have status='selesai'
3. No more NULL status values in the table
4. Application properly updates status when SPK is uploaded