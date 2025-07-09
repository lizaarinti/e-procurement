<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('purchase_order') ?>">Purchase Orders</a>
                    </li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fa fa-shopping-cart mr-1"></i> <?= $po->po_number ?>
                <span class="badge badge-<?= $po->status == 'completed' ? 'success' : ($po->status == 'cancelled' ? 'danger' : 'info') ?> ml-2">
                    <?= ucwords(str_replace('_', ' ', $po->status)) ?>
                </span>
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <!-- PO Information -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-info-circle mr-2"></i> Purchase Order Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>PO Number:</strong></td>
                                <td><?= $po->po_number ?></td>
                            </tr>
                            <tr>
                                <td><strong>PO Date:</strong></td>
                                <td><?= date('d/m/Y', strtotime($po->po_date)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Delivery Date:</strong></td>
                                <td><?= $po->delivery_date ? date('d/m/Y', strtotime($po->delivery_date)) : '-' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Created By:</strong></td>
                                <td><?= $po->created_by_name ?: $po->created_by ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Related Tender:</strong></td>
                                <td>
                                    <a href="<?= base_url('admin_tender/detail/' . $po->id_tender) ?>">
                                        <?= $po->tender_number ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tender Title:</strong></td>
                                <td><?= $po->tender_title ?></td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td><strong>Rp <?= number_format($po->grand_total, 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge badge-<?= $po->status == 'completed' ? 'success' : ($po->status == 'cancelled' ? 'danger' : 'info') ?>">
                                        <?= ucwords(str_replace('_', ' ', $po->status)) ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($po->notes): ?>
                <div class="mt-3">
                    <strong>Notes:</strong>
                    <p class="text-muted"><?= nl2br($po->notes) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- PO Items -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-list mr-2"></i> Order Items
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Item Name</th>
                                <th>Description</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($po->items as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $item->item_name ?></td>
                                <td><?= $item->item_description ?: '-' ?></td>
                                <td><?= number_format($item->quantity, 2) ?></td>
                                <td><?= $item->unit ?></td>
                                <td>Rp <?= number_format($item->unit_price, 0, ',', '.') ?></td>
                                <td>Rp <?= number_format($item->total_price, 0, ',', '.') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-right">Subtotal:</th>
                                <th>Rp <?= number_format($po->total_amount, 0, ',', '.') ?></th>
                            </tr>
                            <?php if ($po->tax_amount > 0): ?>
                            <tr>
                                <th colspan="6" class="text-right">Tax:</th>
                                <th>Rp <?= number_format($po->tax_amount, 0, ',', '.') ?></th>
                            </tr>
                            <?php endif; ?>
                            <tr>
                                <th colspan="6" class="text-right">Grand Total:</th>
                                <th>Rp <?= number_format($po->grand_total, 0, ',', '.') ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Delivery Information -->
        <?php if ($po->delivery): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-truck mr-2"></i> Delivery Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-borderless">
                            <tr>
                                <td width="25%"><strong>Delivery Status:</strong></td>
                                <td>
                                    <span class="badge badge-<?= $po->delivery->delivery_status == 'delivered' ? 'success' : ($po->delivery->delivery_status == 'shipped' ? 'info' : 'secondary') ?>">
                                        <?= ucwords($po->delivery->delivery_status) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tracking Number (No. Resi):</strong></td>
                                <td>
                                    <?php if ($po->delivery->tracking_number): ?>
                                        <strong><?= $po->delivery->tracking_number ?></strong>
                                        <small class="text-muted"> - Lacak di website <?= $po->delivery->courier_name ?: 'jasa kirim' ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada nomor resi</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Courier Service (Jasa Kirim):</strong></td>
                                <td><?= $po->delivery->courier_name ?: '-' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Shipped Date:</strong></td>
                                <td><?= $po->delivery->shipped_date ? date('d/m/Y', strtotime($po->delivery->shipped_date)) : '-' ?></td>
                            </tr>
                        </table>
                        <?php if ($po->delivery->tracking_number): ?>
                        <div class="alert alert-success">
                            <i class="fa fa-info-circle"></i> 
                            <strong>Tracking Info:</strong> Anda dapat melacak pengiriman secara real-time melalui website <?= $po->delivery->courier_name ?: 'jasa kirim' ?> menggunakan nomor resi: <strong><?= $po->delivery->tracking_number ?></strong>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($po->delivery->delivery_address): ?>
                <div class="mt-3">
                    <strong>Delivery Address:</strong>
                    <p class="text-muted"><?= nl2br($po->delivery->delivery_address) ?></p>
                </div>
                <?php endif; ?>

                <?php if ($po->delivery->notes): ?>
                <div class="mt-3">
                    <strong>Delivery Notes:</strong>
                    <p class="text-muted"><?= nl2br($po->delivery->notes) ?></p>
                </div>
                <?php endif; ?>

                <?php if (isset($po->delivery->proof_image) && $po->delivery->proof_image && file_exists($po->delivery->proof_image)): ?>
                <div class="mt-3">
                    <strong>Delivery Proof:</strong><br>
                    <img src="<?= base_url($po->delivery->proof_image) ?>" 
                         alt="Delivery Proof" 
                         class="img-thumbnail" 
                         style="max-width: 300px; cursor: pointer;"
                         onclick="showImageModal('<?= base_url($po->delivery->proof_image) ?>')">
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <!-- Vendor Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-building mr-2"></i> Vendor Information
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Company:</strong></td>
                        <td><?= $po->company_name ?></td>
                    </tr>
                    <tr>
                        <td><strong>Contact Person:</strong></td>
                        <td><?= $po->contact_person ?></td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td><?= $po->phone ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?= $po->vendor_email ?></td>
                    </tr>
                </table>
                
                <?php if ($po->vendor_address): ?>
                <div class="mt-3">
                    <strong>Address:</strong>
                    <p class="text-muted"><?= nl2br($po->vendor_address) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Approval Workflow -->
        <?php if (!empty($po->approvals)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-check-circle mr-2"></i> Approval Workflow
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($po->approvals as $approval): ?>
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar-sm rounded-circle bg-<?= $approval->approval_status == 'approved' ? 'success' : ($approval->approval_status == 'rejected' ? 'danger' : 'secondary') ?> mr-3">
                        <i class="fa fa-<?= $approval->approval_status == 'approved' ? 'check' : ($approval->approval_status == 'rejected' ? 'times' : 'clock') ?> avatar-title text-white"></i>
                    </div>
                    <div>
                        <h6 class="mb-1"><?= $approval->approver_name ?></h6>
                        <p class="mb-0 text-muted">
                            Level <?= $approval->approval_level ?> - 
                            <span class="badge badge-<?= $approval->approval_status == 'approved' ? 'success' : ($approval->approval_status == 'rejected' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($approval->approval_status) ?>
                            </span>
                        </p>
                        <?php if ($approval->approval_date): ?>
                        <small class="text-muted"><?= date('d/m/Y H:i', strtotime($approval->approval_date)) ?></small>
                        <?php endif; ?>
                        <?php if ($approval->notes): ?>
                        <p class="mb-0 mt-1 text-muted"><em><?= $approval->notes ?></em></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-cogs mr-2"></i> Actions
                </h5>
            </div>
            <div class="card-body">
                <?php if ($po->status == 'draft'): ?>
                <button class="btn btn-success btn-block mb-2" onclick="testButton(<?= $po->id_po ?>);">
                    <i class="fa fa-send mr-2"></i> Send to Vendor
                </button>
                <?php endif; ?>

                <button class="btn btn-info btn-block mb-2" onclick="uploadDocument(<?= $po->id_po ?>)">
                    <i class="fa fa-upload mr-2"></i> Upload Document
                </button>

                <?php if ($po->status == 'delivered'): ?>
                <button class="btn btn-primary btn-block" onclick="completePO(<?= $po->id_po ?>)">
                    <i class="fa fa-flag-checkered mr-2"></i> Mark as Completed
                </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Documents -->
        <?php if (!empty($po->documents)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-file mr-2"></i> Documents
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($po->documents as $doc): ?>
                <div class="d-flex align-items-center mb-2">
                    <i class="fa fa-file-<?= strpos($doc->document_name, '.pdf') ? 'pdf' : 'o' ?> text-muted mr-2"></i>
                    <div class="flex-grow-1">
                        <span class="text-muted">
                            <?= $doc->document_name ?>
                        </span>
                        <br>
                        <small class="text-muted">
                            <?= ucwords($doc->document_type) ?> - 
                            <?= date('d/m/Y', strtotime($doc->uploaded_at)) ?>
                        </small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delivery Proof</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Delivery Proof" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Upload Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload Document</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="uploadDocumentForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Document Type</label>
                        <select class="form-control" name="document_type" required>
                            <option value="">Select Type</option>
                            <option value="po_pdf">PO PDF</option>
                            <option value="acknowledgment">Acknowledgment</option>
                            <option value="delivery_note">Delivery Note</option>
                            <option value="invoice">Invoice</option>
                            <option value="bast">BAST</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Document Name</label>
                        <input type="text" class="form-control" name="document_name" placeholder="Enter document name">
                    </div>
                    <div class="form-group">
                        <label>Select File</label>
                        <input type="file" class="form-control-file" name="document_file" 
                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                        <small class="form-text text-muted">Max file size: 5MB. Allowed: PDF, DOC, DOCX, JPG, PNG</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
function testButton(poId) {
    console.log('testButton called with ID:', poId);
    alert('Button test - PO ID: ' + poId);
    
    // Test jQuery
    if (typeof $ === 'undefined') {
        alert('jQuery not loaded!');
        return;
    } else {
        console.log('jQuery loaded successfully');
    }
    
    // Test SweetAlert
    if (typeof Swal === 'undefined') {
        alert('SweetAlert not loaded!');
        return;
    } else {
        console.log('SweetAlert loaded successfully');
    }
    
    // Now call the actual function
    sendToVendor(poId);
}

function showImageModal(imageSrc) {
    $('#modalImage').attr('src', imageSrc);
    $('#imageModal').modal('show');
}

function sendToVendor(poId) {
    console.log('sendToVendor function called with ID:', poId);
    
    // Test simple alert first
    if (typeof Swal === 'undefined') {
        alert('SweetAlert not loaded! Using basic alert.');
        if (confirm('Send to Vendor? This will send the PO directly to the vendor for processing')) {
            updatePOStatus(poId, 'sent_to_vendor', 'PO sent directly to vendor');
        }
        return;
    }
    
    Swal.fire({
        title: 'Send to Vendor?',
        text: 'This will send the PO directly to the vendor for processing',
        type: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Send!',
        cancelButtonText: 'Cancel'
    }).then(function(result) {
        console.log('SweetAlert result:', result);
        console.log('result.isConfirmed:', result.isConfirmed);
        console.log('result.value:', result.value);
        console.log('typeof result:', typeof result);
        
        // Try multiple conditions for different SweetAlert versions
        if (result === true || result.isConfirmed === true || result.value === true || (result && result.value === true)) {
            console.log('Confirmed! Sending PO ID:', poId);
            sendPOToVendorAjax(poId);
        } else {
            console.log('Cancelled by user');
        }
    }, function(dismiss) {
        console.log('SweetAlert dismissed:', dismiss);
    });
}

function processApproval(poId, status) {
    var title = status === 'approved' ? 'Approve PO?' : 'Reject PO?';
    var text = status === 'approved' ? 'This will approve the Purchase Order' : 'This will reject the Purchase Order';
    
    Swal.fire({
        title: title,
        text: text,
        icon: 'question',
        input: 'textarea',
        inputPlaceholder: 'Add notes (optional)',
        showCancelButton: true,
        confirmButtonText: status === 'approved' ? 'Approve' : 'Reject',
        confirmButtonColor: status === 'approved' ? '#28a745' : '#dc3545'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('purchase_order/process_approval/' . $po->id_po) ?>',
                type: 'POST',
                data: {
                    approval_status: status,
                    notes: result.value || ''
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Success', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to process approval', 'error');
                }
            });
        }
    });
}

function sendPOToVendorAjax(poId) {
    console.log('sendPOToVendorAjax called with PO ID:', poId);
    
    var ajaxUrl = '<?= base_url('purchase_order/send_to_vendor/') ?>' + poId;
    console.log('AJAX URL:', ajaxUrl);
    
    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        dataType: 'json',
        beforeSend: function() {
            console.log('Sending AJAX request to send PO to vendor...');
            Swal.fire({
                title: 'Processing...',
                text: 'Sending PO to vendor',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function(response) {
            console.log('AJAX Success Response:', response);
            Swal.close();
            
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    footer: response.email_status ? '<small>' + response.email_status + '</small>' : ''
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.log('AJAX Error:', xhr.responseText);
            console.log('Status:', status);
            console.log('Error:', error);
            Swal.close();
            
            // Try to parse error response
            var errorMessage = 'Failed to send PO to vendor';
            try {
                var errorResponse = JSON.parse(xhr.responseText);
                errorMessage = errorResponse.message || errorMessage;
            } catch (e) {
                errorMessage = 'Server error: ' + error;
            }
            
            Swal.fire('Error', errorMessage, 'error');
        }
    });
}

function updatePOStatus(poId, status, notes) {
    console.log('updatePOStatus called with:', poId, status, notes);
    
    var ajaxUrl = '<?= base_url('purchase_order/update_status/') ?>' + poId;
    console.log('AJAX URL:', ajaxUrl);
    
    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: {
            status: status,
            notes: notes
        },
        dataType: 'json',
        beforeSend: function() {
            console.log('Sending AJAX request to update status...');
        },
        success: function(response) {
            console.log('AJAX Success Response:', response);
            if (response.status === 'success') {
                Swal.fire('Success', response.message, 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.log('AJAX Error:', xhr.responseText);
            console.log('Status:', status);
            console.log('Error:', error);
            Swal.fire('Error', 'Failed to update status: ' + error, 'error');
        }
    });
}

function uploadDocument(poId) {
    $('#uploadDocumentModal').modal('show');
}

function completePO(poId) {
    Swal.fire({
        title: 'Complete PO?',
        text: 'This will mark the Purchase Order as completed',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Complete!'
    }).then((result) => {
        if (result.isConfirmed) {
            updatePOStatus(poId, 'completed', 'PO completed successfully');
        }
    });
}

// Upload Document Form
$('#uploadDocumentForm').on('submit', function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    
    $.ajax({
        url: '<?= base_url('purchase_order/upload_document/' . $po->id_po) ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                $('#uploadDocumentModal').modal('hide');
                Swal.fire('Success', response.message, 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to upload document', 'error');
        }
    });
});
</script>

<style>
.avatar-sm {
    height: 2.5rem;
    width: 2.5rem;
}

.avatar-title {
    align-items: center;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
}

.card-tools {
    margin-left: auto;
}

.table-borderless td {
    border: none;
    padding: 0.5rem 0.75rem;
}

.img-thumbnail {
    transition: transform 0.2s;
}

.img-thumbnail:hover {
    transform: scale(1.05);
}
</style>