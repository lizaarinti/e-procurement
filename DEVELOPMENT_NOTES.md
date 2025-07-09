# Development Notes - Fitur Approval Purchase Order Non-Investasi

## Tanggal: 2025-07-09
## Status: Planning Phase - Belum Implementasi

---

## Konteks Sistem Yang Ada

### Database Tables:
- `pengajuan_pembelian_investasi` - Pengajuan investasi (sudah ada approval)
- `pengajuan_pembelian_non_investasi` - Pengajuan non-investasi (belum ada approval)
- `purchase_orders` - Purchase orders yang sudah di-generate
- `vendor` - Daftar vendor yang terdaftar

### Alur Sistem Saat Ini:

#### **Investasi (Sudah Ada)**:
1. Pengajuan Pembelian Investasi → Submit
2. **Approval Direktur** (mandatory)
3. Generate Tender → Publish
4. Vendor submit quotation
5. Admin pilih pemenang tender
6. Generate PO

#### **Non-Investasi (Belum Ada)**:
1. Pengajuan Pembelian Non-Investasi → Submit
2. **Langsung ke admin** (tidak perlu approval direktur)
3. Admin pilih vendor langsung dari daftar
4. Generate PO tanpa tender

---

## Requirement Fitur Baru

### Target: Fitur Approval Purchase Order Non-Investasi

#### **Alur yang Diinginkan:**
```
Pengajuan Non-Investasi → Admin Pilih Vendor → Input Harga Manual → Generate PO
```

#### **Spesifikasi Detail:**
1. **Tidak perlu approval direktur** - langsung ke admin
2. **Tidak perlu tender terbuka** - admin pilih vendor langsung
3. **Tidak perlu quotation** - admin input harga manual
4. **Pilih 1 vendor saja** - tidak perlu perbandingan
5. **Ada batas nilai** - tapi tidak perlu dihandle sekarang
6. **Gunakan view yang sudah ada** - jika memungkinkan

#### **Fitur yang Perlu Dibuat:**
1. **Halaman Daftar Pengajuan Non-Investasi**
   - List pengajuan yang ready untuk diproses
   - Status tracking
   
2. **Fitur Pilih Vendor**
   - Dropdown/modal vendor terdaftar
   - Form input harga manual
   - Tombol Generate PO

3. **Generate PO Langsung**
   - Tanpa melalui tender/quotation
   - Langsung dari data pengajuan + vendor + harga

---

## Next Steps (Untuk Implementasi)

### 1. **Explore Codebase**
- Cek struktur table `pengajuan_pembelian_non_investasi`
- Cek view yang sudah ada untuk non-investasi
- Cek model yang sudah ada

### 2. **Identifikasi Komponen**
- Controller untuk non-investasi
- View untuk daftar pengajuan
- Model untuk proses approval

### 3. **Implementasi**
- Buat halaman daftar pengajuan non-investasi
- Buat fitur pilih vendor + input harga
- Buat proses generate PO langsung

---

## Pertanyaan yang Perlu Dijawab Nanti

1. **View yang sudah ada**: Apakah ada view khusus untuk daftar pengajuan non-investasi?
2. **Data harga**: Ketika admin input harga manual, apakah perlu breakdown item atau total harga saja?
3. **Status flow**: Pengajuan non-investasi → status apa setelah admin pilih vendor → generate PO?

---

## Catatan Teknis

- **Branch**: linda
- **Database**: eproc (host: 172.28.1.12)
- **Framework**: CodeIgniter
- **Approval yang dibuat sebelumnya sudah di-revert** dengan `git reset --hard HEAD~1`

---

## Kesimpulan

Fitur ini akan mempermudah admin untuk memproses pengajuan pembelian non-investasi tanpa melalui proses tender yang panjang. Admin bisa langsung pilih vendor dan generate PO, sesuai dengan kebutuhan procurement yang lebih sederhana untuk item non-investasi.

**Status**: Ready untuk implementasi setelah explore codebase yang sudah ada.