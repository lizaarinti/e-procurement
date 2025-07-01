<?php
// Validate required data
if (!isset($tender) || empty($tender)) {
    show_error('Data tender tidak ditemukan');
}

// Determine PR data source (keekonomian for investment, direct for non-investment)
$pr_data = $tender->pr_keekonomian ?: $tender;

// Helper functions
function format_currency($amount) {
    return $amount > 0 ? 'Rp ' . number_format($amount, 0, ',', '.') : 'Tidak ditentukan';
}

function format_date($date) {
    return $date ? date('d/m/Y', strtotime($date)) : '-';
}
?>

<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Submit Quotation</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor_tender') ?>">Tender</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor_tender/detail/' . $tender->id_tender) ?>">Detail Tender</a></li>
                    <li class="breadcrumb-item active">Submit Quotation</li>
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
                                <td><strong class="text-success"><?= format_currency($pr_data->total_pengajuan ?? 0) ?></strong></td>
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
<form id="quotation_form" action="<?= base_url('vendor_quotation/create/' . $tender->id_tender) ?>" method="post" enctype="multipart/form-data">
    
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
                                <label for="total_price">Total Price <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" name="total_price" id="total_price" 
                                           step="1000" min="0" required
                                           value="<?= isset($existing_quotation) ? $existing_quotation->total_price : '' ?>">
                                </div>
                                <small class="form-text text-muted">Total harga penawaran dalam Rupiah</small>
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
                                    <option value="Net 30" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 30') ? 'selected' : '' ?>>Net 30 (30 hari)</option>
                                    <option value="Net 45" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 45') ? 'selected' : '' ?>>Net 45 (45 hari)</option>
                                    <option value="Net 60" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Net 60') ? 'selected' : '' ?>>Net 60 (60 hari)</option>
                                    <option value="50% Down Payment" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === '50% Down Payment') ? 'selected' : '' ?>>50% Down Payment</option>
                                    <option value="Custom" <?= (isset($existing_quotation) && $existing_quotation->payment_terms === 'Custom') ? 'selected' : '' ?>>Custom (jelaskan di catatan)</option>
                                </select>
                                <small class="form-text text-muted">Syarat pembayaran yang diinginkan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Details Section -->
    <?php if (isset($pr_items) && !empty($pr_items)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-list"></i> Item Details & Pricing
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="items_table">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Item</th>
                                    <th width="15%">Material Number</th>
                                    <th width="8%">Qty</th>
                                    <th width="8%">Unit</th>
                                    <th width="15%">Unit Price (Rp)</th>
                                    <th width="15%">Total Price (Rp)</th>
                                    <th width="14%">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pr_items as $index => $item): ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= html_escape($item->item ?: 'No Item Name') ?></strong>
                                        <input type="hidden" name="items[<?= $index ?>][item_name]" value="<?= html_escape($item->item) ?>">
                                        <input type="hidden" name="items[<?= $index ?>][pr_item_id]" value="<?= $item->id ?? '' ?>">
                                    </td>
                                    <td>
                                        <code><?= html_escape($item->material_number ?: 'N/A') ?></code>
                                        <input type="hidden" name="items[<?= $index ?>][material_number]" value="<?= html_escape($item->material_number) ?>">
                                    </td>
                                    <td class="text-center">
                                        <strong><?= number_format($item->qty ?: 0, 0, ',', '.') ?></strong>
                                        <input type="hidden" name="items[<?= $index ?>][qty]" value="<?= $item->qty ?>">
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-secondary"><?= html_escape($item->unit ?: 'pcs') ?></span>
                                        <input type="hidden" name="items[<?= $index ?>][unit]" value="<?= html_escape($item->unit) ?>">
                                    </td>
                                    <td>
                                        <input type="number" class="form-control unit-price" 
                                               name="items[<?= $index ?>][unit_price]" 
                                               data-index="<?= $index ?>"
                                               data-qty="<?= $item->qty ?>"
                                               step="1000" min="0" required>
                                    </td>
                                    <td>
                                        <div class="form-control-plaintext item-total" id="total_<?= $index ?>">Rp 0</div>
                                    </td>
                                    <td>
                                        <textarea class="form-control" name="items[<?= $index ?>][notes]" 
                                                  rows="2" placeholder="Catatan item..."></textarea>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <td colspan="6" class="text-right"><strong>Grand Total:</strong></td>
                                    <td><strong id="grand_total" class="text-primary">Rp 0</strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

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

</form>

<!-- JavaScript for Auto-calculation and Form Validation -->
<script>
$(document).ready(function() {
    
    // Auto-calculate item totals and grand total
    $('.unit-price').on('input', function() {
        calculateItemTotal($(this));
        calculateGrandTotal();
        updateTotalPrice();
    });
    
    function calculateItemTotal($input) {
        const index = $input.data('index');
        const qty = parseFloat($input.data('qty')) || 0;
        const unitPrice = parseFloat($input.val()) || 0;
        const total = qty * unitPrice;
        
        $('#total_' + index).text('Rp ' + number_format(total, 0, ',', '.'));
    }
    
    function calculateGrandTotal() {
        let grandTotal = 0;
        $('.unit-price').each(function() {
            const qty = parseFloat($(this).data('qty')) || 0;
            const unitPrice = parseFloat($(this).val()) || 0;
            grandTotal += (qty * unitPrice);
        });
        
        $('#grand_total').text('Rp ' + number_format(grandTotal, 0, ',', '.'));
        return grandTotal;
    }
    
    function updateTotalPrice() {
        const grandTotal = calculateGrandTotal();
        $('#total_price').val(grandTotal);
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
    
    // Form validation before submit
    $('#quotation_form').on('submit', function(e) {
        const action = $('button[type="submit"]:focus').val();
        
        if (action === 'submit') {
            // Additional validation for submission
            const totalPrice = parseFloat($('#total_price').val()) || 0;
            const deliveryDays = parseInt($('#delivery_days').val()) || 0;
            
            if (totalPrice <= 0) {
                e.preventDefault();
                alert('Total price harus diisi dan lebih dari 0');
                return false;
            }
            
            if (deliveryDays <= 0) {
                e.preventDefault();
                alert('Delivery time harus diisi dan lebih dari 0 hari');
                return false;
            }
            
            // Confirm submission
            if (!confirm('Apakah Anda yakin ingin submit quotation ini? Setelah disubmit, quotation tidak dapat diubah.')) {
                e.preventDefault();
                return false;
            }
        }
        
        // Show loading indicator
        const $submitBtn = $('button[type="submit"]:focus');
        $submitBtn.prop('disabled', true);
        $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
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

.unit-price:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.card-header {
    border-bottom: 2px solid #dee2e6;
}

.table-bordered th {
    border-color: #dee2e6;
    background-color: #f8f9fa;
    font-weight: 600;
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

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .btn-group-mobile {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
}
</style>