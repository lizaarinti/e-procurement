<?php

/**
 * File: application/views/vendor/quotation/create_quotation.php
 * Form untuk membuat/edit quotation
 */
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark"><?= $ml ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('vendors') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('vendor_quotation') ?>">Quotation</a></li>
                        <li class="breadcrumb-item active"><?= $ml ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- Display flash messages -->
            <?php if ($this->session->flashdata('message')): ?>
                <?= $this->session->flashdata('message') ?>
            <?php endif; ?>

            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <!-- Tender Information -->
            <div class="row">
                <div class="col-12">
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-file-contract"></i> Informasi Tender
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><strong><?= $tender->tender_number ?: 'N/A' ?></strong></h5>
                                    <p class="mb-1"><strong><?= $tender->title ?></strong></p>
                                    <p class="text-muted mb-0">Jenis: <?= ucfirst(str_replace('_', ' ', $tender->jenis_pengadaan)) ?></p>
                                </div>
                                <div class="col-md-6 text-md-right">
                                    <p class="mb-1">
                                        <strong>Deadline:</strong>
                                        <?= date('d F Y, H:i', strtotime($tender->submission_deadline)) ?> WIB
                                    </p>
                                    <p class="mb-0">
                                        <strong>Budget:</strong>
                                        <?= $tender->estimated_budget ? 'Rp ' . number_format($tender->estimated_budget, 0, ',', '.') : 'N/A' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quotation Form -->
            <form id="quotationForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="submission_type" id="submission_type" value="draft">

                <!-- Financial Proposal -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-calculator"></i> Penawaran Finansial
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="total_price">Total Penawaran Harga <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <select class="form-control" name="currency" id="currency" required>
                                                        <option value="IDR" <?= (isset($quotation) && $quotation->currency === 'IDR') ? 'selected' : '' ?>>IDR</option>
                                                        <option value="USD" <?= (isset($quotation) && $quotation->currency === 'USD') ? 'selected' : '' ?>>USD</option>
                                                        <option value="EUR" <?= (isset($quotation) && $quotation->currency === 'EUR') ? 'selected' : '' ?>>EUR</option>
                                                    </select>
                                                </div>
                                                <input type="text" class="form-control" name="total_price" id="total_price"
                                                    placeholder="0" required
                                                    value="<?= isset($quotation) ? number_format($quotation->total_price, 0, ',', '.') : '' ?>">
                                            </div>
                                            <small class="text-muted">Format: 1.000.000 (gunakan titik sebagai pemisah ribuan)</small>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="delivery_days">Waktu Pengiriman <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="delivery_days" id="delivery_days"
                                                    placeholder="30" min="1" max="365" required
                                                    value="<?= isset($quotation) ? $quotation->delivery_days : '' ?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">hari</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="payment_terms_type">Syarat Pembayaran <span class="text-danger">*</span></label>
                                            <select class="form-control" name="payment_terms_type" id="payment_terms_type" required>
                                                <option value="">Pilih Syarat Pembayaran</option>
                                                <option value="net_30">Net 30 (Bayar dalam 30 hari)</option>
                                                <option value="net_15">Net 15 (Bayar dalam 15 hari)</option>
                                                <option value="cod">Cash on Delivery</option>
                                                <option value="dp_50">50% DP + 50% Pelunasan</option>
                                                <option value="custom">Custom</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="warranty_months">Masa Garansi</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="warranty_months" id="warranty_months"
                                                    placeholder="12" min="0" max="60"
                                                    value="<?= isset($quotation) ? $quotation->warranty_months : '' ?>">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">bulan</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group" id="custom_payment_terms" style="display: none;">
                                    <label for="payment_terms_custom">Detail Syarat Pembayaran Custom</label>
                                    <textarea class="form-control" name="payment_terms_custom" id="payment_terms_custom" rows="3"
                                        placeholder="Jelaskan syarat pembayaran khusus..."><?= isset($quotation) && strpos($quotation->payment_terms, 'Custom') !== false ? $quotation->payment_terms : '' ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Technical Proposal -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-success">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-cogs"></i> Proposal Teknis
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="technical_notes">Spesifikasi Teknis & Catatan</label>
                                    <textarea class="form-control" name="technical_notes" id="technical_notes" rows="5"
                                        placeholder="Jelaskan spesifikasi teknis, metodologi pelaksanaan, dan catatan khusus..."><?= isset($quotation) ? $quotation->technical_notes : '' ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Document Upload -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-warning">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-upload"></i> Upload Dokumen
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="technical_proposal">Proposal Teknis <span class="text-danger">*</span></label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" name="technical_proposal" id="technical_proposal"
                                                    accept=".pdf,.doc,.docx" <?= !isset($quotation) ? 'required' : '' ?>>
                                                <label class="custom-file-label" for="technical_proposal">Pilih file...</label>
                                            </div>
                                            <small class="text-muted">PDF, DOC, DOCX (Max 10MB)</small>
                                            <?php if (isset($quotation) && $quotation->technical_proposal): ?>
                                                <div class="mt-2">
                                                    <i class="fas fa-file-alt text-primary"></i>
                                                    <a href="<?= base_url('uploads/quotations/' . $quotation->technical_proposal) ?>" target="_blank">
                                                        <?= $quotation->technical_proposal ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="financial_proposal">Proposal Finansial <span class="text-danger">*</span></label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" name="financial_proposal" id="financial_proposal"
                                                    accept=".pdf,.xls,.xlsx" <?= !isset($quotation) ? 'required' : '' ?>>
                                                <label class="custom-file-label" for="financial_proposal">Pilih file...</label>
                                            </div>
                                            <small class="text-muted">PDF, XLS, XLSX (Max 5MB)</small>
                                            <?php if (isset($quotation) && $quotation->financial_proposal): ?>
                                                <div class="mt-2">
                                                    <i class="fas fa-file-alt text-success"></i>
                                                    <a href="<?= base_url('uploads/quotations/' . $quotation->financial_proposal) ?>" target="_blank">
                                                        <?= $quotation->financial_proposal ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="company_profile">Company Profile</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" name="company_profile" id="company_profile"
                                                    accept=".pdf">
                                                <label class="custom-file-label" for="company_profile">Pilih file...</label>
                                            </div>
                                            <small class="text-muted">PDF (Max 5MB)</small>
                                            <?php if (isset($quotation) && $quotation->company_profile): ?>
                                                <div class="mt-2">
                                                    <i class="fas fa-building text-info"></i>
                                                    <a href="<?= base_url('uploads/quotations/' . $quotation->company_profile) ?>" target="_blank">
                                                        <?= $quotation->company_profile ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="supporting_docs">Dokumen Pendukung</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" name="supporting_docs[]" id="supporting_docs"
                                                    accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" multiple>
                                                <label class="custom-file-label" for="supporting_docs">Pilih file...</label>
                                            </div>
                                            <small class="text-muted">Sertifikat, portfolio, referensi (Multiple files, Max 20MB total)</small>
                                            <?php if (isset($quotation) && $quotation->supporting_docs): ?>
                                                <div class="mt-2">
                                                    <i class="fas fa-paperclip text-warning"></i>
                                                    <a href="<?= base_url('uploads/quotations/' . $quotation->supporting_docs) ?>" target="_blank">
                                                        <?= $quotation->supporting_docs ?>
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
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
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i>
                                            Pastikan semua data sudah benar sebelum submit. Quotation yang sudah disubmit tidak dapat diubah.
                                        </small>
                                    </div>
                                    <div>
                                        <a href="<?= base_url('vendor_quotation') ?>" class="btn btn-secondary mr-2">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                        <button type="button" class="btn btn-info mr-2" onclick="saveDraft()">
                                            <i class="fas fa-save"></i> Simpan Draft
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="submitQuotation()">
                                            <i class="fas fa-paper-plane"></i> Submit Quotation
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>

<!-- Loading Modal -->
<div class="modal fade" id="loadingModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2 mb-0">Processing...</p>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Payment terms toggle
        $('#payment_terms_type').change(function() {
            if ($(this).val() === 'custom') {
                $('#custom_payment_terms').show();
            } else {
                $('#custom_payment_terms').hide();
            }
        });

        // Set initial payment terms if editing
        <?php if (isset($quotation) && $quotation->payment_terms): ?>
            var paymentTerms = '<?= $quotation->payment_terms ?>';
            if (paymentTerms.includes('Net 30')) {
                $('#payment_terms_type').val('net_30');
            } else if (paymentTerms.includes('Net 15')) {
                $('#payment_terms_type').val('net_15');
            } else if (paymentTerms.includes('Cash on Delivery')) {
                $('#payment_terms_type').val('cod');
            } else if (paymentTerms.includes('50%')) {
                $('#payment_terms_type').val('dp_50');
            } else {
                $('#payment_terms_type').val('custom');
                $('#custom_payment_terms').show();
                $('#payment_terms_custom').val(paymentTerms);
            }
        <?php endif; ?>

        // Currency formatting for price input
        $('#total_price').on('input', function() {
            let value = $(this).val().replace(/[^\d]/g, '');
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
                $(this).val(value);
            }
        });

        // Custom file input labels
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).siblings('.custom-file-label').addClass('selected').html(fileName);
        });

        // Form validation
        $('#quotationForm').on('submit', function(e) {
            e.preventDefault();
            // Validation is handled by the buttons
        });
    });

    function saveDraft() {
        if (validateForm(false)) {
            $('#submission_type').val('draft');
            $('#loadingModal').modal('show');
            $('#quotationForm')[0].submit();
        }
    }

    function submitQuotation() {
        if (validateForm(true)) {
            Swal.fire({
                title: 'Konfirmasi Submit',
                text: 'Apakah Anda yakin ingin submit quotation ini? Data tidak dapat diubah setelah disubmit.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Submit!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#submission_type').val('submit');
                    $('#loadingModal').modal('show');
                    $('#quotationForm')[0].submit();
                }
            });
        }
    }

    function validateForm(isSubmit) {
        var errors = [];

        // Required fields validation
        if (!$('#total_price').val().trim()) {
            errors.push('Total penawaran harga harus diisi');
        }

        if (!$('#delivery_days').val().trim()) {
            errors.push('Waktu pengiriman harus diisi');
        }

        if (!$('#payment_terms_type').val()) {
            errors.push('Syarat pembayaran harus dipilih');
        }

        if ($('#payment_terms_type').val() === 'custom' && !$('#payment_terms_custom').val().trim()) {
            errors.push('Detail syarat pembayaran custom harus diisi');
        }

        // File validation for submit (not draft)
        if (isSubmit) {
            <?php if (!isset($quotation) || !$quotation->technical_proposal): ?>
                if (!$('#technical_proposal')[0].files.length) {
                    errors.push('Proposal teknis harus diupload');
                }
            <?php endif; ?>

            <?php if (!isset($quotation) || !$quotation->financial_proposal): ?>
                if (!$('#financial_proposal')[0].files.length) {
                    errors.push('Proposal finansial harus diupload');
                }
            <?php endif; ?>
        }

        if (errors.length > 0) {
            Swal.fire({
                title: 'Validation Error',
                html: '<ul class="text-left"><li>' + errors.join('</li><li>') + '</li></ul>',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return false;
        }

        return true;
    }
</script>

<!-- Include SweetAlert2 if not already included -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>