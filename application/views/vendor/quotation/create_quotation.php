<?php
// Validate required data
if (!isset($tender) || empty($tender)) {
    show_error('Data tender tidak ditemukan');
}

// Determine PR data source (keekonomian for investment, direct for non-investment)
$pr_data = isset($tender->pr_keekonomian) ? $tender->pr_keekonomian : $tender;


// Helper functions
function format_currency($amount) {
    return $amount > 0 ? 'Rp ' . number_format($amount, 0, ',', '.') : 'Tidak ditentukan';
}

function get_budget_amount($pr_data, $tender) {
    // Prioritas pengambilan budget:
    // 1. total_pengajuan dari pr_data (untuk non-investasi)
    // 2. nilai_investasi dari pr_data (untuk investasi) 
    // 3. estimated_budget dari tender (fallback)
    
    // Skip nilai yang tidak realistis (1 atau 2147483647)
    $max_int = 2147483647;
    
    if (isset($pr_data->total_pengajuan) && $pr_data->total_pengajuan > 1 && $pr_data->total_pengajuan < $max_int) {
        return $pr_data->total_pengajuan;
    }
    
    if (isset($pr_data->nilai_investasi) && $pr_data->nilai_investasi > 1 && $pr_data->nilai_investasi < $max_int) {
        return $pr_data->nilai_investasi;
    }
    
    if (isset($tender->estimated_budget) && $tender->estimated_budget > 1 && $tender->estimated_budget < $max_int) {
        return $tender->estimated_budget;
    }
    
    // Cek langsung dari tender object jika ada data investasi
    if (isset($tender->nilai_investasi) && $tender->nilai_investasi > 1 && $tender->nilai_investasi < $max_int) {
        return $tender->nilai_investasi;
    }
    
    return 0;
}

function format_date($date) {
    return $date ? date('d/m/Y', strtotime($date)) : '-';
}

// Load existing quotation data if editing
$existing_quotation = null;
$existing_items = [];
if (isset($quotation_data)) {
    $existing_quotation = $quotation_data['quotation'];
    $existing_items = $quotation_data['items'];
}
?>

<style>
/* Fix for SweetAlert2 modal centering */
.swal2-container {
    z-index: 9999 !important;
}

.swal2-popup {
    font-family: inherit;
}

.swal2-confirm, .swal2-cancel {
    min-width: 100px;
}

/* Ensure text is centered in success modals */
.swal2-popup.swal2-modal {
    text-align: center !important;
}

.swal2-title {
    text-align: center !important;
}

.swal2-content {
    text-align: center !important;
}
</style>

<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">
                <?= isset($existing_quotation) ? 'Edit Quotation' : 'Submit Quotation' ?>
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor_tender') ?>">Tender</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor_tender/detail/' . $tender->id_tender) ?>">Detail Tender</a></li>
                    <li class="breadcrumb-item active"><?= isset($existing_quotation) ? 'Edit' : 'Submit' ?> Quotation</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Display flash messages -->
<?php if ($this->session->flashdata('message')): ?>
    <div class="row">
        <div class="col-12">
            <?= $this->session->flashdata('message') ?>
        </div>
    </div>
<?php endif; ?>

<?php if (validation_errors()): ?>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-danger">
                <?= validation_errors() ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Tender Information Summary -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fa fa-file-text-o"></i> 
                    Tender: <?= html_escape($tender->tender_number ?: 'N/A') ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Judul:</strong></td>
                                <td><?= html_escape($tender->title ?: 'No Title') ?></td>
                            </tr>
                            <tr>
                                <td><strong>PR Number:</strong></td>
                                <td><?= html_escape($pr_data->pr_number ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Pengadaan:</strong></td>
                                <td><?= html_escape($tender->jenis_pengadaan ?: 'N/A') ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Deadline:</strong></td>
                                <td>
                                    <span class="text-danger">
                                        <?= format_date($tender->submission_deadline) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Budget:</strong></td>
                                <td><strong class="text-success"><?= format_currency(get_budget_amount($pr_data, $tender)) ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Delivery Date:</strong></td>
                                <td><?= format_date($pr_data->delivery_date ?? null) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quotation Form -->
<form id="quotation_form" action="<?= base_url('vendor_quotation/' . (isset($existing_quotation) ? 'update/' . $existing_quotation->id_quotation : 'store/' . $tender->id_tender)) ?>" method="post" enctype="multipart/form-data">
    
    <!-- Commercial Terms Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-handshake-o"></i> Commercial Terms
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="quotation_type">Quotation Type <span class="text-danger">*</span></label>
                                <select class="form-control" name="quotation_type" id="quotation_type" required>
                                    <option value="">Pilih Tipe Quotation</option>
                                    <option value="purchase" <?= (isset($existing_quotation) && $existing_quotation->quotation_type === 'purchase') ? 'selected' : '' ?>>Purchase (Pembelian)</option>
                                    <option value="rental" <?= (isset($existing_quotation) && $existing_quotation->quotation_type === 'rental') ? 'selected' : 'selected' ?>>Rental (Sewa)</option>
                                    <option value="mixed" <?= (isset($existing_quotation) && $existing_quotation->quotation_type === 'mixed') ? 'selected' : '' ?>>Mixed (Kombinasi)</option>
                                </select>
                                <small class="form-text text-muted">Jenis penawaran: pembelian, sewa, atau kombinasi</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="delivery_days">Delivery Time <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="delivery_days" id="delivery_days" 
                                           min="1" max="365" required
                                           value="<?= isset($existing_quotation) ? $existing_quotation->delivery_days : '' ?>">
                                    <div class="input-group-append">
                                        <span class="input-group-text">hari</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Waktu pengiriman dari konfirmasi PO</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="warranty_months">Warranty Period</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="warranty_months" id="warranty_months" 
                                           min="0" max="60" value="<?= isset($existing_quotation) ? $existing_quotation->warranty_months : '12' ?>">
                                    <div class="input-group-append">
                                        <span class="input-group-text">bulan</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Periode garansi produk/jasa</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="payment_terms">Payment Terms</label>
                                <select class="form-control" name="payment_terms" id="payment_terms">
                                    <option value="">Pilih Payment Terms</option>
                                    <option value="Cash Before Delivery" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Cash Before Delivery') ? 'selected' : '' ?>>Cash Before Delivery</option>
                                    <option value="Net 15 (Bayar dalam 15 hari)" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 15 (Bayar dalam 15 hari)') ? 'selected' : '' ?>>Net 15 (15 hari)</option>
                                    <option value="Net 30 (Bayar dalam 30 hari)" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 30 (Bayar dalam 30 hari)') ? 'selected' : '' ?>>Net 30 (30 hari)</option>
                                    <option value="Net 45 (Bayar dalam 45 hari)" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 45 (Bayar dalam 45 hari)') ? 'selected' : '' ?>>Net 45 (45 hari)</option>
                                    <option value="Net 60 (Bayar dalam 60 hari)" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 60 (Bayar dalam 60 hari)') ? 'selected' : '' ?>>Net 60 (60 hari)</option>
                                    <option value="50% Down Payment" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === '50% Down Payment') ? 'selected' : '' ?>>50% Down Payment</option>
                                </select>
                                <small class="form-text text-muted">Syarat pembayaran yang diinginkan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Multiple Items Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-list"></i> Item Details & Pricing
                    </h5>
                    <button type="button" class="btn btn-primary btn-sm" id="add_item_btn">
                        <i class="fa fa-plus"></i> Add Item
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="items_table">
                            <thead class="thead-light">
                                <tr>
                                    <th width="3%">No</th>
                                    <th width="15%">Device Type <span class="text-danger">*</span></th>
                                    <th width="12%">Brand</th>
                                    <th width="12%">Model</th>
                                    <th width="20%">Specification</th>
                                    <th width="6%">Qty <span class="text-danger">*</span></th>
                                    <th width="10%">Monthly Price (Rp) <span class="text-danger">*</span></th>
                                    <th width="8%">Period (Months)</th>
                                    <th width="10%">Total Cost (Rp)</th>
                                    <th width="4%">Action</th>
                                </tr>
                            </thead>
                            <tbody id="items_tbody">
                                <?php if (!empty($existing_items)): ?>
                                    <?php foreach ($existing_items as $index => $item): ?>
                                        <tr data-index="<?= $index ?>">
                                            <td class="text-center item-number"><?= $index + 1 ?></td>
                                            <td>
                                                <input type="text" class="form-control device-type" name="items[<?= $index ?>][device_type]" 
                                                       value="<?= html_escape($item->device_type) ?>" placeholder="Laptop, Server, etc." required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="items[<?= $index ?>][device_brand]" 
                                                       value="<?= html_escape($item->device_brand) ?>" placeholder="Dell, HP, etc.">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="items[<?= $index ?>][device_model]" 
                                                       value="<?= html_escape($item->device_model) ?>" placeholder="Model name">
                                            </td>
                                            <td>
                                                <textarea class="form-control" name="items[<?= $index ?>][device_specification]" 
                                                          rows="2" placeholder="Detailed specs..."><?= html_escape($item->device_specification) ?></textarea>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control quantity" name="items[<?= $index ?>][quantity]" 
                                                       value="<?= $item->quantity ?>" min="1" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control monthly-price" name="items[<?= $index ?>][monthly_rental_price]" 
                                                       value="<?= $item->monthly_rental_price ?>" step="1000" min="0" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control rental-period" name="items[<?= $index ?>][rental_period_months]" 
                                                       value="<?= $item->rental_period_months ?>" min="1" max="60" value="12">
                                            </td>
                                            <td>
                                                <div class="form-control-plaintext item-total">Rp <?= number_format($item->total_rental_cost, 0, ',', '.') ?></div>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm remove-item" title="Remove Item">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <!-- Default first row -->
                                    <tr data-index="0">
                                        <td class="text-center item-number">1</td>
                                        <td>
                                            <input type="text" class="form-control device-type" name="items[0][device_type]" 
                                                   placeholder="Laptop, Server, Printer, dll." required>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="items[0][device_brand]" 
                                                   placeholder="Dell, HP, Lenovo, dll.">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control" name="items[0][device_model]" 
                                                   placeholder="Model perangkat">
                                        </td>
                                        <td>
                                            <textarea class="form-control" name="items[0][device_specification]" 
                                                      rows="2" placeholder="Spesifikasi detail perangkat..."></textarea>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control quantity" name="items[0][quantity]" 
                                                   value="1" min="1" required>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control monthly-price" name="items[0][monthly_rental_price]" 
                                                   step="1000" min="0" placeholder="0" required>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control rental-period" name="items[0][rental_period_months]" 
                                                   value="12" min="1" max="60">
                                        </td>
                                        <td>
                                            <div class="form-control-plaintext item-total">Rp 0</div>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-danger btn-sm remove-item" title="Remove Item">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <td colspan="8" class="text-right"><strong>Grand Total:</strong></td>
                                    <td><strong id="grand_total" class="text-primary">Rp 0</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Hidden field for total price -->
                    <input type="hidden" name="total_price" id="total_price" value="0">
                    
                    <!-- Additional Item Options -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="default_unit_condition">Default Unit Condition</label>
                                <select class="form-control" id="default_unit_condition">
                                    <option value="new">New (Baru)</option>
                                    <option value="refurbished">Refurbished</option>
                                    <option value="used">Used (Bekas)</option>
                                </select>
                                <small class="form-text text-muted">Kondisi default untuk item baru</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Default Services</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="default_maintenance" checked>
                                    <label class="form-check-label" for="default_maintenance">
                                        Include Maintenance
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="default_installation">
                                    <label class="form-check-label" for="default_installation">
                                        Installation Required
                                    </label>
                                </div>
                                <small class="form-text text-muted">Service default untuk item baru</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Technical Specification Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-cogs"></i> Technical Specification & Notes
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="technical_notes">Technical Notes / Specification</label>
                        <textarea class="form-control" name="technical_notes" id="technical_notes" 
                                  rows="6" placeholder="Jelaskan spesifikasi teknis, metodologi, atau catatan penting lainnya..."><?= isset($existing_quotation) ? $existing_quotation->technical_notes : '' ?></textarea>
                        <small class="form-text text-muted">
                            Berikan detail spesifikasi teknis, metodologi pelaksanaan, atau informasi penting lainnya
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Document Upload Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-upload"></i> Supporting Documents
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="technical_proposal">Technical Proposal</label>
                                <input type="file" class="form-control-file" name="technical_proposal" id="technical_proposal" 
                                       accept=".pdf,.doc,.docx">
                                <small class="form-text text-muted">File proposal teknis (PDF, DOC, DOCX - Max 10MB)</small>
                                <?php if (isset($existing_quotation) && $existing_quotation->technical_proposal): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-file-alt text-primary"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->technical_proposal) ?>" target="_blank">
                                            <?= $existing_quotation->technical_proposal ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="financial_proposal">Financial Proposal</label>
                                <input type="file" class="form-control-file" name="financial_proposal" id="financial_proposal" 
                                       accept=".pdf,.doc,.docx,.xls,.xlsx">
                                <small class="form-text text-muted">File proposal finansial (PDF, DOC, XLS - Max 10MB)</small>
                                <?php if (isset($existing_quotation) && $existing_quotation->financial_proposal): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-file-alt text-success"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->financial_proposal) ?>" target="_blank">
                                            <?= $existing_quotation->financial_proposal ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="company_profile">Company Profile</label>
                                <input type="file" class="form-control-file" name="company_profile" id="company_profile" 
                                       accept=".pdf,.doc,.docx">
                                <small class="form-text text-muted">File profil perusahaan (PDF, DOC - Max 5MB)</small>
                                <?php if (isset($existing_quotation) && $existing_quotation->company_profile): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-building text-info"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->company_profile) ?>" target="_blank">
                                            <?= $existing_quotation->company_profile ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="supporting_docs">Other Supporting Documents</label>
                                <input type="file" class="form-control-file" name="supporting_docs" id="supporting_docs" 
                                       accept=".pdf,.doc,.docx,.jpg,.png">
                                <small class="form-text text-muted">Dokumen pendukung lainnya (Max 10MB)</small>
                                <?php if (isset($existing_quotation) && $existing_quotation->supporting_docs): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-paperclip text-warning"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->supporting_docs) ?>" target="_blank">
                                            <?= $existing_quotation->supporting_docs ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Catatan Upload:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Semua file akan dienkripsi dan tersimpan aman</li>
                            <li>Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG</li>
                            <li>Ukuran maksimal per file: 10MB</li>
                            <li>File yang diupload dapat diubah sebelum submission</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="<?= base_url('vendor_tender/detail/' . $tender->id_tender) ?>" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Kembali ke Detail Tender
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="action" value="draft" class="btn btn-warning">
                                <i class="fa fa-save"></i> Simpan Draft
                            </button>
                            <button type="submit" name="action" value="submit" class="btn btn-success">
                                <i class="fa fa-paper-plane"></i> Submit Quotation
                            </button>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fa fa-lock"></i>
                            Data quotation Anda akan dienkripsi dan hanya dapat diakses oleh pihak yang berwenang
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden inputs for item metadata -->
    <input type="hidden" id="item_counter" value="<?= empty($existing_items) ? 1 : count($existing_items) ?>">

</form>

<!-- JavaScript for Multiple Items Management -->
<script>
$(document).ready(function() {
    let itemCounter = parseInt($('#item_counter').val());
    
    // Add new item row
    $('#add_item_btn').on('click', function() {
        addNewItemRow();
    });
    
    // Remove item row
    $(document).on('click', '.remove-item', function() {
        if ($('#items_tbody tr').length > 1) {
            $(this).closest('tr').remove();
            updateItemNumbers();
            calculateGrandTotal();
        } else {
            alert('Minimal harus ada 1 item dalam quotation');
        }
    });
    
    // Auto-calculate when values change
    $(document).on('input', '.quantity, .monthly-price, .rental-period', function() {
        calculateItemTotal($(this).closest('tr'));
        calculateGrandTotal();
    });
    
    function addNewItemRow() {
        const defaultCondition = $('#default_unit_condition').val();
        const defaultMaintenance = $('#default_maintenance').is(':checked');
        const defaultInstallation = $('#default_installation').is(':checked');
        
        const newRow = `
            <tr data-index="${itemCounter}">
                <td class="text-center item-number">${itemCounter + 1}</td>
                <td>
                    <input type="text" class="form-control device-type" name="items[${itemCounter}][device_type]" 
                           placeholder="Laptop, Server, Printer, dll." required>
                </td>
                <td>
                    <input type="text" class="form-control" name="items[${itemCounter}][device_brand]" 
                           placeholder="Dell, HP, Lenovo, dll.">
                </td>
                <td>
                    <input type="text" class="form-control" name="items[${itemCounter}][device_model]" 
                           placeholder="Model perangkat">
                </td>
                <td>
                    <textarea class="form-control" name="items[${itemCounter}][device_specification]" 
                              rows="2" placeholder="Spesifikasi detail perangkat..."></textarea>
                </td>
                <td>
                    <input type="number" class="form-control quantity" name="items[${itemCounter}][quantity]" 
                           value="1" min="1" required>
                </td>
                <td>
                    <input type="number" class="form-control monthly-price" name="items[${itemCounter}][monthly_rental_price]" 
                           step="1000" min="0" placeholder="0" required>
                </td>
                <td>
                    <input type="number" class="form-control rental-period" name="items[${itemCounter}][rental_period_months]" 
                           value="12" min="1" max="60">
                </td>
                <td>
                    <div class="form-control-plaintext item-total">Rp 0</div>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-item" title="Remove Item">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        
        $('#items_tbody').append(newRow);
        itemCounter++;
        $('#item_counter').val(itemCounter);
        updateItemNumbers();
        calculateGrandTotal();
    }
    
    function updateItemNumbers() {
        $('#items_tbody tr').each(function(index) {
            $(this).find('.item-number').text(index + 1);
            
            // Update input names to maintain proper indexing
            $(this).find('input, textarea, select').each(function() {
                const name = $(this).attr('name');
                if (name && name.includes('items[')) {
                    const newName = name.replace(/items\[\d+\]/, `items[${index}]`);
                    $(this).attr('name', newName);
                }
            });
            
            $(this).attr('data-index', index);
        });
    }
    
    function calculateItemTotal($row) {
        const quantity = parseFloat($row.find('.quantity').val()) || 0;
        const monthlyPrice = parseFloat($row.find('.monthly-price').val()) || 0;
        const rentalPeriod = parseFloat($row.find('.rental-period').val()) || 12;
        
        const total = quantity * monthlyPrice * rentalPeriod;
        
        $row.find('.item-total').text('Rp ' + number_format(total, 0, ',', '.'));
        return total;
    }
    
    function calculateGrandTotal() {
        let grandTotal = 0;
        
        $('#items_tbody tr').each(function() {
            grandTotal += calculateItemTotal($(this));
        });
        
        $('#grand_total').text('Rp ' + number_format(grandTotal, 0, ',', '.'));
        $('#total_price').val(grandTotal); // Update hidden field
        return grandTotal;
    }
    
    // Number formatting function
    function number_format(number, decimals, dec_point, thousands_sep) {
        number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function (n, prec) {
                var k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        if (s[0].length > 3) {
            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }
    
    // Initialize calculations for existing items
    calculateGrandTotal();
    
    // Quotation type change handler
    $('#quotation_type').on('change', function() {
        const quotationType = $(this).val();
        
        // Update rental period visibility and requirements based on type
        if (quotationType === 'purchase') {
            $('.rental-period').each(function() {
                $(this).val(1).prop('readonly', true);
            });
            $('.monthly-price').each(function() {
                $(this).closest('th, td').find('label, small').text(function() {
                    return $(this).text().replace('Monthly', 'Unit');
                });
            });
        } else {
            $('.rental-period').prop('readonly', false);
            $('.monthly-price').each(function() {
                $(this).closest('th, td').find('label, small').text(function() {
                    return $(this).text().replace('Unit', 'Monthly');
                });
            });
        }
        
        calculateGrandTotal();
    });
    
    // Form validation before submit
    $('#quotation_form').on('submit', function(e) {
        const action = $('button[type="submit"]:focus').val();
        
        // Validate at least one item
        if ($('#items_tbody tr').length === 0) {
            e.preventDefault();
            alert('Harus ada minimal 1 item dalam quotation');
            return false;
        }
        
        // Validate required fields in items
        let hasEmptyRequired = false;
        $('#items_tbody tr').each(function() {
            const deviceType = $(this).find('.device-type').val().trim();
            const quantity = parseFloat($(this).find('.quantity').val()) || 0;
            const monthlyPrice = parseFloat($(this).find('.monthly-price').val()) || 0;
            
            if (!deviceType || quantity <= 0 || monthlyPrice <= 0) {
                hasEmptyRequired = true;
                return false;
            }
        });
        
        if (hasEmptyRequired) {
            e.preventDefault();
            alert('Semua item harus memiliki Device Type, Quantity > 0, dan Monthly Price > 0');
            return false;
        }
        
        if (action === 'submit') {
            // Additional validation for submission
            const quotationType = $('#quotation_type').val();
            const deliveryDays = parseInt($('#delivery_days').val()) || 0;
            const grandTotal = calculateGrandTotal();
            
            if (!quotationType) {
                e.preventDefault();
                alert('Quotation Type harus dipilih');
                return false;
            }
            
            if (deliveryDays <= 0) {
                e.preventDefault();
                alert('Delivery Time harus diisi dan lebih dari 0 hari');
                return false;
            }
            
            if (grandTotal <= 0) {
                e.preventDefault();
                alert('Total quotation harus lebih dari 0');
                return false;
            }
            
            // Confirm submission with SweetAlert
            e.preventDefault();
            
            const form = this;
            const $submitBtn = $('button[type="submit"]:focus');
            
            // Use SweetAlert if available, fallback to confirm
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Submit Quotation',
                    text: 'Apakah Anda yakin ingin submit quotation ini? Data tidak dapat diubah setelah disubmit.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Submit!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.value || result.isConfirmed) {
                        // Show loading indicator
                        $submitBtn.prop('disabled', true);
                        $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                        
                        // Submit form
                        form.submit();
                    }
                });
            } else {
                // Fallback to confirm dialog
                if (confirm('Apakah Anda yakin ingin submit quotation ini? Data tidak dapat diubah setelah disubmit.')) {
                    // Show loading indicator
                    $submitBtn.prop('disabled', true);
                    $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                } else {
                    return false;
                }
            }
        } else {
            // For draft action, just show loading
            const $submitBtn = $('button[type="submit"]:focus');
            $submitBtn.prop('disabled', true);
            $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
        }
    });
    
    // File upload validation
    $('input[type="file"]').on('change', function() {
        const file = this.files[0];
        if (file) {
            const maxSize = $(this).attr('id') === 'company_profile' ? 5 * 1024 * 1024 : 10 * 1024 * 1024; // 5MB or 10MB
            
            if (file.size > maxSize) {
                alert('File terlalu besar. Maksimal ' + (maxSize / (1024*1024)) + 'MB');
                $(this).val('');
                return false;
            }
        }
    });
    
    // Auto-suggest device types
    const deviceTypeSuggestions = [
        'Laptop', 'Desktop Computer', 'Server', 'Storage', 'Network Switch', 
        'Router', 'Firewall', 'Access Point', 'Printer', 'Scanner', 
        'Monitor', 'Projector', 'UPS', 'Camera', 'Tablet', 'Smartphone'
    ];
    
    $(document).on('input', '.device-type', function() {
        const $input = $(this);
        const value = $input.val().toLowerCase();
        
        // Simple autocomplete functionality
        if (value.length >= 2) {
            const suggestions = deviceTypeSuggestions.filter(item => 
                item.toLowerCase().includes(value)
            );
            
            // You can implement dropdown suggestions here if needed
        }
    });
    
    // Brand suggestions based on device type
    const brandSuggestions = {
        'laptop': ['Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'Apple', 'Microsoft'],
        'server': ['Dell', 'HP', 'IBM', 'Lenovo', 'Cisco', 'Supermicro'],
        'storage': ['Synology', 'QNAP', 'Dell EMC', 'NetApp', 'HPE'],
        'network': ['Cisco', 'Ubiquiti', 'TP-Link', 'Mikrotik', 'Aruba'],
        'printer': ['HP', 'Canon', 'Epson', 'Brother', 'Xerox'],
        'monitor': ['Dell', 'LG', 'Samsung', 'ASUS', 'ViewSonic']
    };
    
    $(document).on('blur', '.device-type', function() {
        const deviceType = $(this).val().toLowerCase();
        const $brandInput = $(this).closest('tr').find('input[name*="[device_brand]"]');
        
        // Auto-suggest brands based on device type
        for (const [type, brands] of Object.entries(brandSuggestions)) {
            if (deviceType.includes(type)) {
                $brandInput.attr('placeholder', brands.join(', '));
                break;
            }
        }
    });
});
</script>

<!-- Additional CSS for better styling -->
<style>
.form-control-plaintext {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    padding: 0.375rem 0.75rem;
    font-weight: 600;
}

.device-type:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 2px solid #dee2e6;
}

.table-bordered th {
    border-color: #dee2e6;
    background-color: #f8f9fa;
    font-weight: 600;
    font-size: 0.9rem;
}

.table-bordered td {
    border-color: #dee2e6;
}

.badge-secondary {
    background-color: #6c757d;
}

.alert-info {
    border-left: 4px solid #17a2b8;
}

#items_table tbody tr:hover {
    background-color: #f8f9fa;
}

.input-group-text {
    background-color: #e9ecef;
    border-color: #ced4da;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-warning {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529;
}

.text-primary {
    color: #007bff !important;
}

.text-danger {
    color: #dc3545 !important;
}

.text-success {
    color: #28a745 !important;
}

/* Item table responsive */
.table-responsive {
    max-height: 600px;
    overflow-y: auto;
}

.table-responsive .table {
    margin-bottom: 0;
}

/* Remove item button */
.remove-item {
    transition: all 0.3s ease;
}

.remove-item:hover {
    transform: scale(1.1);
}

/* Form controls in table */
#items_table .form-control {
    font-size: 0.875rem;
    padding: 0.25rem 0.5rem;
}

#items_table textarea.form-control {
    resize: vertical;
    min-height: 60px;
}

/* Sticky table header */
#items_table thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #f8f9fa;
}

/* Form validation highlights */
.form-control:invalid {
    border-color: #dc3545;
}

.form-control:valid {
    border-color: #28a745;
}

/* Loading state */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    #items_table .form-control {
        font-size: 0.75rem;
        padding: 0.2rem 0.4rem;
    }
    
    #items_table th,
    #items_table td {
        padding: 0.3rem;
    }
    
    .btn-sm {
        padding: 0.2rem 0.4rem;
        font-size: 0.75rem;
    }
}

@media (max-width: 576px) {
    .card-header .d-flex {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    #add_item_btn {
        align-self: flex-start;
    }
}

/* Print styles */
@media print {
    .btn, .form-control-file, .alert {
        display: none !important;
    }
    
    .table-responsive {
        max-height: none;
        overflow: visible;
    }
    
    .card {
        border: none;
        box-shadow: none;
    }
}

/* Auto-suggestion dropdown (if implemented) */
.suggestions-dropdown {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ced4da;
    border-top: none;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
}

.suggestion-item {
    padding: 0.5rem;
    cursor: pointer;
    border-bottom: 1px solid #f8f9fa;
}

.suggestion-item:hover {
    background-color: #f8f9fa;
}
</style>

<?php $this->load->view('templates/includes/footer') ?>