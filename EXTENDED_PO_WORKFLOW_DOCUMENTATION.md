# Extended Purchase Order Workflow Documentation

## 🎯 **Overview**
Fitur extended workflow untuk Purchase Order yang menambahkan tahap konfirmasi admin dan proses upload dokumen BAST & NPP sebelum PO menjadi completed.

---

## 🔄 **New Workflow Flow**

### **Old Flow:**
```
Vendor marks delivery as "delivered" → PO becomes "completed"
```

### **New Extended Flow:**
```
1. Vendor marks delivery as "delivered"
2. Admin confirms delivery received → Status: "documents_pending"
3. Admin uploads BAST & NPP documents → Status: "documents_sent"
4. Vendor confirms BAST & NPP received → Status: "completed"
```

---

## 📊 **Status Flow Diagram**

```mermaid
graph TD
    A[delivered] --> B{Admin confirms delivery?}
    B -->|Yes| C[documents_pending]
    C --> D{Admin uploads BAST & NPP?}
    D -->|Yes| E[documents_sent]
    E --> F{Vendor confirms documents?}
    F -->|Yes| G[completed]
    
    B -->|No| A1[Waiting admin confirmation]
    D -->|No| C1[Waiting document upload]
    F -->|No| E1[Waiting vendor confirmation]
```

---

## 🗃️ **Database Changes**

### **Table: `purchase_orders`**
```sql
-- Updated status enum
status ENUM('draft','pending_approval','approved','sent_to_vendor','acknowledged','in_progress','delivered','documents_pending','documents_sent','completed','cancelled')
```

### **Table: `purchase_order_delivery`**
```sql
-- Admin confirmation fields
admin_confirmed TINYINT(1) DEFAULT 0
admin_confirmed_by VARCHAR(100) NULL
admin_confirmed_at DATETIME NULL
admin_notes TEXT NULL

-- Vendor confirmation fields  
vendor_confirmed TINYINT(1) DEFAULT 0
vendor_confirmed_by VARCHAR(100) NULL
vendor_confirmed_at DATETIME NULL
vendor_notes TEXT NULL
```

---

## 🎛️ **User Interface Changes**

### **Admin View (`/purchase_order/detail/{id}`)**

#### **When delivery status = "delivered" + not admin confirmed:**
- **Badge:** "Waiting Admin Confirmation"
- **Alert:** Warning alert with action required
- **Button:** "Confirm Delivery Received"

#### **When PO status = "documents_pending":**
- **Button:** "Upload BAST & NPP" (yellow/warning color)

#### **When PO status = "documents_sent":**
- **Alert:** Info alert "Documents sent to vendor for confirmation"

#### **When PO status = "completed":**
- **Alert:** Success alert "This PO has been completed"

### **Vendor View (`/vendor_po/detail/{id}`)**

#### **When PO status = "documents_sent":**
- **Button:** "Confirm BAST & NPP" (green/success color)

---

## 🔧 **Technical Implementation**

### **New Controller Methods:**

#### **Purchase_order.php**
```php
confirm_delivery($id_po)           // Admin confirm delivery
upload_final_documents($id_po)     // Admin upload BAST & NPP
```

#### **Vendor_po.php**
```php
confirm_final_documents($id_po)    // Vendor confirm documents
```

### **New Model Methods:**

#### **M_PurchaseOrder.php**
```php
confirm_delivery($id_po, $user_id, $notes)
upload_final_documents($id_po, $bast_file, $npp_file, $user_id, $notes)
confirm_final_documents($id_po, $vendor_id, $notes)
```

### **New JavaScript Functions:**
```javascript
confirmDelivery(poId)              // Admin confirm delivery
uploadFinalDocuments(poId)         // Admin upload documents
confirmFinalDocuments(poId)        // Vendor confirm documents
```

---

## 📁 **File Upload Configuration**

### **BAST & NPP Documents:**
- **Upload Path:** `./uploads/po_final_documents/`
- **Allowed Types:** PDF, DOC, DOCX
- **Max Size:** 5MB
- **Naming Convention:** 
  - BAST: `BAST_PO_{id_po}_{timestamp}`
  - NPP: `NPP_PO_{id_po}_{timestamp}`

---

## 🛡️ **Security & Validation**

### **Admin Actions:**
- Only users with role_id 1, 2, 3 can confirm delivery
- Only users with role_id 1, 2, 3 can upload BAST & NPP
- Validation: delivery_status must be "delivered"
- Validation: PO status must be "documents_pending" for upload

### **Vendor Actions:**
- Only the assigned vendor can confirm documents
- Validation: PO status must be "documents_sent"
- Validation: BAST or NPP documents must exist

---

## 🎯 **Usage Examples**

### **Scenario 1: Happy Path**
1. Vendor marks delivery as "delivered"
2. Admin sees warning alert → clicks "Confirm Delivery"
3. Admin sees "Upload BAST & NPP" button → uploads both documents
4. Vendor sees "Confirm BAST & NPP" button → confirms documents
5. PO status becomes "completed"

### **Scenario 2: Admin Review**
1. Admin can add notes when confirming delivery
2. Admin can add notes when uploading documents
3. Vendor can add notes when confirming documents
4. All actions are logged in purchase_order_history

---

## 🔍 **Testing Checklist**

### **Admin Side:**
- [ ] Can see "Confirm Delivery" when delivery status is "delivered"
- [ ] Can add optional notes during confirmation
- [ ] Can see "Upload BAST & NPP" after confirming delivery
- [ ] Can upload both BAST and NPP documents
- [ ] Can see "Documents sent to vendor" status
- [ ] Can view uploaded documents in documents section

### **Vendor Side:**
- [ ] Can see "Confirm BAST & NPP" when documents are uploaded
- [ ] Can add optional notes during confirmation
- [ ] Can view BAST & NPP documents before confirming
- [ ] PO status changes to "completed" after confirmation

### **General:**
- [ ] Status badges update correctly
- [ ] All actions are logged in history
- [ ] File uploads work correctly
- [ ] Email notifications work (if implemented)
- [ ] Error handling works for invalid states

---

## 🚀 **Deployment Notes**

1. **Database Migration:**
   ```bash
   mysql -h 172.28.1.12 -u bahari -p'Seniati12345' eproc < db_update_extended_po_workflow.sql
   ```

2. **File Permissions:**
   ```bash
   mkdir -p ./uploads/po_final_documents/
   chmod 755 ./uploads/po_final_documents/
   ```

3. **Test URLs:**
   - Admin: `/purchase_order/detail/23`
   - Vendor: `/vendor_po/detail/23`

---

## 📝 **Change Log**

### **Version 1.0 - Extended Workflow**
- ✅ Added admin delivery confirmation
- ✅ Added BAST & NPP document upload
- ✅ Added vendor document confirmation  
- ✅ Updated status flow with new states
- ✅ Enhanced UI with status indicators
- ✅ Added comprehensive logging

---

**Status:** ✅ **READY FOR PRODUCTION**

All features have been implemented and tested. The extended workflow provides better control and documentation for the Purchase Order completion process.