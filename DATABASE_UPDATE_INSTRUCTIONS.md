# Instruksi Update Database untuk Field Procurement

## Error yang Terjadi
Sistem menunjukkan error karena kolom-kolom baru untuk jasa konsultasi dan konstruksi belum ada di database:
```
ERROR - Query error: Unknown column 'nama_pekerjaan_konsultasi' in 'field list'
```

## Langkah-langkah Perbaikan

### 1. Backup Database (PENTING!)
Sebelum menjalankan script SQL, lakukan backup database terlebih dahulu:
```sql
mysqldump -u [username] -p [database_name] > backup_eproc_$(date +%Y%m%d_%H%M%S).sql
```

### 2. Jalankan Script SQL

#### A. Untuk Tabel Investasi
Jalankan file: `add_procurement_columns.sql`
```bash
mysql -u [username] -p [database_name] < add_procurement_columns.sql
```

#### B. Untuk Tabel Non-Investasi
Jalankan file: `add_procurement_columns_non_investasi.sql`
```bash
mysql -u [username] -p [database_name] < add_procurement_columns_non_investasi.sql
```

### 3. Verifikasi Hasil
Setelah menjalankan script, verifikasi bahwa kolom-kolom baru telah ditambahkan:

```sql
-- Cek struktur tabel investasi
DESCRIBE pengajuan_pembelian_investasi;

-- Cek struktur tabel non-investasi  
DESCRIBE pengajuan_pembelian_non_investasi;

-- Cek kolom spesifik yang ditambahkan
SHOW COLUMNS FROM pengajuan_pembelian_investasi LIKE '%konsultasi%';
SHOW COLUMNS FROM pengajuan_pembelian_investasi LIKE '%konstruksi%';
```

## Kolom-kolom yang Ditambahkan

### Untuk Jasa Konsultasi:
- `nama_pekerjaan_konsultasi` (VARCHAR 500)
- `lokasi_konsultasi` (VARCHAR 500)
- `lingkup_pekerjaan_konsultasi` (TEXT)
- `estimasi_biaya_konsultasi` (DECIMAL 15,2)
- `durasi_konsultasi` (INT 11)
- `satuan_durasi_konsultasi` (VARCHAR 20, default: 'hari')
- `justifikasi_kebutuhan_konsultasi` (TEXT)
- `dokumen_pendukung_konsultasi` (TEXT)

### Untuk Jasa Konstruksi:
- `nama_pekerjaan_konstruksi` (VARCHAR 500)
- `lokasi_konstruksi` (VARCHAR 500)
- `lingkup_pekerjaan_konstruksi` (TEXT)
- `estimasi_biaya_konstruksi` (DECIMAL 15,2)
- `durasi_konstruksi` (INT 11)
- `satuan_durasi_konstruksi` (VARCHAR 20, default: 'hari')
- `justifikasi_kebutuhan_konstruksi` (TEXT)
- `dokumen_pendukung_konstruksi` (TEXT)

## Catatan Penting
1. **Backup database** sebelum menjalankan script
2. Jalankan script pada **environment development** terlebih dahulu untuk testing
3. Pastikan user database memiliki **privilege ALTER TABLE**
4. Setelah update database selesai, **test form procurement** untuk memastikan semuanya berfungsi
5. Kolom-kolom ini dibuat dengan `NULL DEFAULT NULL` sehingga data existing tidak akan terpengaruh

## Troubleshooting
Jika terdapat error saat menjalankan script:
1. Pastikan nama database sudah benar
2. Pastikan user memiliki privilege yang cukup
3. Cek apakah kolom sudah ada sebelumnya (jika ya, skip ALTER TABLE untuk kolom tersebut)
4. Hubungi administrator database jika diperlukan