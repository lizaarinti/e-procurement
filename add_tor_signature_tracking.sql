-- Add columns for tracking TOR signature
ALTER TABLE pengajuan_pembelian_investasi 
ADD COLUMN dokumen_tor_konsultasi_signed VARCHAR(255) DEFAULT NULL COMMENT 'Nama file TOR yang sudah ditandatangani',
ADD COLUMN tor_signature_date DATETIME DEFAULT NULL COMMENT 'Tanggal TOR ditandatangani direktur';

-- Add index for better performance
CREATE INDEX idx_tor_signature ON pengajuan_pembelian_investasi(dokumen_tor_konsultasi_signed);
CREATE INDEX idx_tor_signature_date ON pengajuan_pembelian_investasi(tor_signature_date);