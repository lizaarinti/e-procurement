-- Add separate document columns for TOR and KAK files for consultation services
-- and separate columns for technical drawings and RAB for construction services

-- For investment table
ALTER TABLE pengajuan_pembelian_investasi 
ADD COLUMN dokumen_tor_konsultasi VARCHAR(255) NULL AFTER dokumen_pendukung_konsultasi,
ADD COLUMN dokumen_kak_konsultasi VARCHAR(255) NULL AFTER dokumen_tor_konsultasi,
ADD COLUMN dokumen_gambar_teknis_konstruksi VARCHAR(255) NULL AFTER dokumen_pendukung_konstruksi,
ADD COLUMN dokumen_rab_konstruksi VARCHAR(255) NULL AFTER dokumen_gambar_teknis_konstruksi;

-- For non-investment table  
ALTER TABLE pengajuan_pembelian_non_investasi
ADD COLUMN dokumen_tor_konsultasi VARCHAR(255) NULL AFTER dokumen_pendukung_konsultasi,
ADD COLUMN dokumen_kak_konsultasi VARCHAR(255) NULL AFTER dokumen_tor_konsultasi,
ADD COLUMN dokumen_gambar_teknis_konstruksi VARCHAR(255) NULL AFTER dokumen_pendukung_konstruksi,
ADD COLUMN dokumen_rab_konstruksi VARCHAR(255) NULL AFTER dokumen_gambar_teknis_konstruksi;