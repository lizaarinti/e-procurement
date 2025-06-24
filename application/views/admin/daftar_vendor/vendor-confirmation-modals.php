<?php
/**
 * VENDOR CONFIRMATION MODALS - FIXED VERSION
 * File: application/views/admin/vendor/vendor-confirmation-modals.php
 * 
 * Modal konfirmasi untuk approve dan reject vendor
 * Include file ini di halaman yang membutuhkan modal konfirmasi vendor
 */
?>

<!-- Modal Konfirmasi Approve -->
<div class="modal fade" id="modalApproveConfirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i> Konfirmasi Approve Vendor
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-question-circle fa-3x text-success mb-3"></i>
                    <h5>Approve Vendor?</h5>
                </div>
                
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <strong>Vendor akan diapprove:</strong>
                </div>
                
                <div class="vendor-info">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="40%"><strong>Nama Perusahaan:</strong></td>
                            <td id="approve_company_name">-</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td id="approve_email">-</td>
                        </tr>
                        <tr>
                            <td><strong>Contact Person:</strong></td>
                            <td id="approve_contact_person">-</td>
                        </tr>
                        <tr>
                            <td><strong>Kategori Bisnis:</strong></td>
                            <td id="approve_business_category">-</td>
                        </tr>
                    </table>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Perhatian:</strong> Setelah diapprove, vendor akan dapat mengikuti tender dan proses pengadaan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-success" id="btnConfirmApprove">
                    <i class="fas fa-check"></i> Ya, Approve Vendor
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Reject -->
<div class="modal fade" id="modalRejectConfirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle"></i> Konfirmasi Reject Vendor
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <h5>Reject Vendor?</h5>
                </div>
                
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <strong>Vendor akan ditolak:</strong>
                </div>
                
                <div class="vendor-info">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td width="40%"><strong>Nama Perusahaan:</strong></td>
                            <td id="reject_company_name">-</td>
                        </tr>
                        <tr>
                            <td><strong>Email:</strong></td>
                            <td id="reject_email">-</td>
                        </tr>
                        <tr>
                            <td><strong>Contact Person:</strong></td>
                            <td id="reject_contact_person">-</td>
                        </tr>
                        <tr>
                            <td><strong>Kategori Bisnis:</strong></td>
                            <td id="reject_business_category">-</td>
                        </tr>
                    </table>
                </div>
                
                <div class="form-group">
                    <label for="rejection_reason"><strong>Alasan Penolakan <span class="text-danger">*</span></strong></label>
                    <textarea class="form-control" id="rejection_reason" rows="4" 
                              placeholder="Masukkan alasan penolakan vendor ini (minimal 10 karakter)..."
                              required></textarea>
                    <div class="invalid-feedback">
                        Alasan penolakan wajib diisi minimal 10 karakter.
                    </div>
                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle"></i> Alasan ini akan dikirimkan ke vendor melalui email notifikasi.
                    </small>
                    <div class="character-count text-muted mt-1">
                        <small><span id="char-count">0</span>/10 karakter minimum</small>
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i>
                    <strong>Catatan:</strong> Vendor yang ditolak dapat mendaftar ulang setelah memperbaiki dokumen.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" id="btnConfirmReject" disabled>
                    <i class="fas fa-ban"></i> Ya, Reject Vendor
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Loading/Processing -->
<div class="modal fade" id="modalProcessing" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <h6 id="processing_message">Memproses permintaan...</h6>
                <p class="text-muted mb-0" id="processing_detail">Mohon tunggu sebentar</p>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Notification Modal -->
<div class="modal fade" id="modalNotification" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" id="notification-header">
                <h5 class="modal-title" id="notification-title">
                    <i id="notification-icon"></i> <span id="notification-title-text">Notifikasi</span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p id="notification-message">Pesan notifikasi</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<style>
/* =================================
   MODAL CONFIRMATION STYLES
   ================================= */

/* Modal centering */
.modal-dialog-centered {
    display: flex;
    align-items: center;
    min-height: calc(100% - 1rem);
}

/* Vendor info section */
.vendor-info {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
    border: 1px solid #dee2e6;
    margin: 1rem 0;
}

.table-borderless td {
    border: none;
    padding: 0.3rem 0.5rem;
    vertical-align: middle;
}

.table-borderless td:first-child {
    font-weight: 600;
    color: #495057;
}

/* Modal headers */
.modal-header.bg-success {
    background-color: #28a745 !important;
    border-bottom: 1px solid #1e7e34;
}

.modal-header.bg-danger {
    background-color: #dc3545 !important;
    border-bottom: 1px solid #bd2130;
}

.modal-header.bg-info {
    background-color: #17a2b8 !important;
    border-bottom: 1px solid #117a8b;
}

/* Loading spinner */
.spinner-border {
    width: 3rem;
    height: 3rem;
    animation: spinner-border 0.75s linear infinite;
}

/* Icon animations */
.fa-question-circle,
.fa-exclamation-triangle {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { 
        transform: scale(1); 
        opacity: 1;
    }
    50% { 
        transform: scale(1.05); 
        opacity: 0.8;
    }
    100% { 
        transform: scale(1); 
        opacity: 1;
    }
}

/* Form validation states */
.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.is-valid {
    border-color: #28a745;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

/* Character counter */
.character-count {
    font-size: 0.85em;
    text-align: right;
}

.character-count.text-success {
    color: #28a745 !important;
}

.character-count.text-danger {
    color: #dc3545 !important;
}

/* Button states */
.btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.btn-loading {
    position: relative;
    pointer-events: none;
    opacity: 0.75;
}

.btn-loading::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    margin: -8px 0 0 -8px;
    width: 16px;
    height: 16px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Alert customizations */
.alert {
    border-left: 4px solid;
    border-radius: 0.375rem;
}

.alert-info {
    border-left-color: #17a2b8;
    background-color: #d1ecf1;
}

.alert-warning {
    border-left-color: #ffc107;
    background-color: #fff3cd;
}

.alert-danger {
    border-left-color: #dc3545;
    background-color: #f8d7da;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .modal-lg {
        max-width: 95%;
        margin: 1rem auto;
    }
    
    .vendor-info {
        padding: 0.75rem;
    }
    
    .table-borderless td {
        padding: 0.2rem 0.3rem;
        font-size: 0.9rem;
    }
    
    .modal-body {
        padding: 1rem;
    }
}

/* Focus states untuk accessibility */
.btn:focus,
.form-control:focus {
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    outline: none;
}

/* Modal backdrop improvements */
.modal-backdrop.show {
    opacity: 0.6;
}

/* Notification modal colors */
.notification-success .modal-header {
    background-color: #28a745;
    color: white;
}

.notification-error .modal-header {
    background-color: #dc3545;
    color: white;
}

.notification-info .modal-header {
    background-color: #17a2b8;
    color: white;
}
</style>

<script>
// Enhanced modal confirmation functions
var VendorConfirmation = (function() {
    'use strict';
    
    var currentVendorId = null;
    var currentVendorData = null;
    
    // Show approve confirmation modal
    function showApproveModal(vendorId, vendorData) {
        currentVendorId = vendorId;
        currentVendorData = vendorData;
        
        console.log('Showing approve modal for:', vendorId, vendorData);
        
        // Populate modal dengan data vendor
        $('#approve_company_name').text(vendorData.company_name || '-');
        $('#approve_email').text(vendorData.email || '-');
        $('#approve_contact_person').text(vendorData.contact_person || '-');
        $('#approve_business_category').text(vendorData.business_category || '-');
        
        // Show modal
        $('#modalApproveConfirm').modal('show');
    }
    
    // Show reject confirmation modal
    function showRejectModal(vendorId, vendorData) {
        currentVendorId = vendorId;
        currentVendorData = vendorData;
        
        console.log('Showing reject modal for:', vendorId, vendorData);
        
        // Populate modal dengan data vendor
        $('#reject_company_name').text(vendorData.company_name || '-');
        $('#reject_email').text(vendorData.email || '-');
        $('#reject_contact_person').text(vendorData.contact_person || '-');
        $('#reject_business_category').text(vendorData.business_category || '-');
        
        // Clear previous rejection reason
        $('#rejection_reason').val('').removeClass('is-invalid is-valid');
        $('#btnConfirmReject').prop('disabled', true);
        updateCharacterCount();
        
        // Show modal
        $('#modalRejectConfirm').modal('show');
        
        // Focus pada textarea
        $('#modalRejectConfirm').on('shown.bs.modal', function() {
            $('#rejection_reason').focus();
        });
    }
    
    // Show processing modal
    function showProcessingModal(message, detail) {
        $('#processing_message').text(message || 'Memproses permintaan...');
        $('#processing_detail').text(detail || 'Mohon tunggu sebentar');
        $('#modalProcessing').modal('show');
    }
    
    // Hide processing modal
    function hideProcessingModal() {
        $('#modalProcessing').modal('hide');
    }
    
    // Validate rejection reason
    function validateRejectionReason() {
        var reason = $('#rejection_reason').val().trim();
        var textarea = $('#rejection_reason');
        var isValid = reason.length >= 10;
        
        if (isValid) {
            textarea.addClass('is-valid').removeClass('is-invalid');
            $('#btnConfirmReject').prop('disabled', false);
        } else {
            textarea.addClass('is-invalid').removeClass('is-valid');
            $('#btnConfirmReject').prop('disabled', true);
        }
        
        updateCharacterCount();
        return isValid;
    }
    
    // Update character count
    function updateCharacterCount() {
        var count = $('#rejection_reason').val().length;
        var countElement = $('#char-count');
        var parentElement = $('.character-count');
        
        countElement.text(count);
        
        if (count >= 10) {
            parentElement.removeClass('text-danger').addClass('text-success');
        } else {
            parentElement.removeClass('text-success').addClass('text-danger');
        }
    }
    
    // Handle approve confirmation
    function handleApproveConfirm() {
        if (!currentVendorId) {
            console.error('No vendor ID to approve');
            return;
        }
        
        console.log('Confirming approve for vendor:', currentVendorId);
        
        // Hide confirm modal
        $('#modalApproveConfirm').modal('hide');
        
        // Call VendorModule approve function
        if (typeof VendorModule !== 'undefined') {
            VendorModule.approveVendor(currentVendorId);
        } else {
            console.error('VendorModule not found');
        }
    }
    
    // Handle reject confirmation
    function handleRejectConfirm() {
        if (!currentVendorId) {
            console.error('No vendor ID to reject');
            return;
        }
        
        // Validate reason
        if (!validateRejectionReason()) {
            return;
        }
        
        var reason = $('#rejection_reason').val().trim();
        
        console.log('Confirming reject for vendor:', currentVendorId, 'with reason:', reason);
        
        // Hide confirm modal
        $('#modalRejectConfirm').modal('hide');
        
        // Call VendorModule reject function
        if (typeof VendorModule !== 'undefined') {
            VendorModule.rejectVendor(currentVendorId, reason);
        } else {
            console.error('VendorModule not found');
        }
    }
    
    // Initialize event listeners
    function init() {
        console.log('Initializing VendorConfirmation...');
        
        // Approve confirm button
        $('#btnConfirmApprove').off('click').on('click', handleApproveConfirm);
        
        // Reject confirm button
        $('#btnConfirmReject').off('click').on('click', handleRejectConfirm);
        
        // Rejection reason validation
        $('#rejection_reason').off('input').on('input', function() {
            validateRejectionReason();
        });
        
        // Character count update
        $('#rejection_reason').off('keyup').on('keyup', function() {
            updateCharacterCount();
        });
        
        // Enter key submit untuk reject modal
        $('#rejection_reason').off('keypress').on('keypress', function(e) {
            if (e.which === 13 && e.ctrlKey) { // Ctrl+Enter
                e.preventDefault();
                if (validateRejectionReason()) {
                    handleRejectConfirm();
                }
            }
        });
        
        // Reset modals when hidden
        $('#modalApproveConfirm').on('hidden.bs.modal', function() {
            currentVendorId = null;
            currentVendorData = null;
        });
        
        $('#modalRejectConfirm').on('hidden.bs.modal', function() {
            currentVendorId = null;
            currentVendorData = null;
            $('#rejection_reason').val('').removeClass('is-invalid is-valid');
            updateCharacterCount();
        });
        
        console.log('VendorConfirmation initialized');
    }
    
    // Public API
    return {
        init: init,
        showApproveModal: showApproveModal,
        showRejectModal: showRejectModal,
        showProcessingModal: showProcessingModal,
        hideProcessingModal: hideProcessingModal,
        getCurrentVendorId: function() { return currentVendorId; },
        getCurrentVendorData: function() { return currentVendorData; }
    };
})();

// Auto-initialize when document ready
$(document).ready(function() {
    // Initialize confirmation modals
    VendorConfirmation.init();
    console.log('VendorConfirmation auto-initialized');
});
</script>