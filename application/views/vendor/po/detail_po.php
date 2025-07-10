<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendor_po') ?>">Purchase Orders</a>
                    </li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fa fa-shopping-cart mr-1"></i> <?= $po->po_number ?>
                <span class="badge badge-<?= $po->status == 'completed' ? 'success' : ($po->status == 'sent_to_vendor' ? 'info' : 'primary') ?> ml-2">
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
                    <i class="fa fa-info-circle"></i> Purchase Order Details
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
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Related Tender:</strong></td>
                                <td><?= $po->tender_title ?></td>
                            </tr>
                            <tr>
                                <td><strong>Total Amount:</strong></td>
                                <td><strong class="text-success">Rp <?= number_format($po->grand_total, 0, ',', '.') ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    <span class="badge badge-<?= $po->status == 'completed' ? 'success' : ($po->status == 'sent_to_vendor' ? 'info' : 'primary') ?>">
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

                <?php if ($po->payment_terms || $po->delivery_terms): ?>
                <div class="row mt-3">
                    <?php if ($po->payment_terms): ?>
                    <div class="col-md-6">
                        <strong>Payment Terms:</strong>
                        <p class="text-muted"><?= nl2br($po->payment_terms) ?></p>
                    </div>
                    <?php endif; ?>
                    <?php if ($po->delivery_terms): ?>
                    <div class="col-md-6">
                        <strong>Delivery Terms:</strong>
                        <p class="text-muted"><?= nl2br($po->delivery_terms) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- PO Items -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-list"></i> Order Items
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
                            <tr class="table-success">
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
                    <i class="fa fa-truck"></i> Delivery Information
                </h5>
            </div>
            <div class="card-body">

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-borderless">
                            <tr>
                                <td width="30%"><strong>Delivery Status:</strong></td>
                                <td>
                                    <span class="badge badge-<?= $po->delivery->delivery_status == 'delivered' ? 'success' : ($po->delivery->delivery_status == 'shipped' ? 'info' : 'secondary') ?>">
                                        <?= ucwords($po->delivery->delivery_status) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tracking Number (No. Resi):</strong></td>
                                <td><?= $po->delivery->tracking_number ?: '-' ?></td>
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
                        <div class="alert alert-info">
                            <i class="fa fa-info-circle"></i> 
                            <strong>Info:</strong> Admin dapat melacak pengiriman langsung melalui website jasa kirim menggunakan nomor resi yang Anda berikan.
                        </div>
                    </div>
                </div>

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
        <!-- Action Buttons -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-cogs"></i> Actions
                </h5>
            </div>
            <div class="card-body">
                <!-- Payment Information Button - Always visible after sent_to_vendor -->
                <?php if (!in_array($po->status, ['draft', 'pending_approval'])): ?>
                <button class="btn btn-warning btn-block mb-2" onclick="managePaymentInfo(<?= $po->id_po ?>)">
                    <i class="fa fa-bank"></i> 
                    <?= (isset($po->payment_info) && $po->payment_info) ? 'Update Payment Info' : 'Add Payment Info' ?>
                </button>
                <?php endif; ?>

                <?php if (in_array($po->status, ['approved', 'sent_to_vendor'])): ?>
                <button class="btn btn-success btn-block" onclick="acknowledgePO(<?= $po->id_po ?>)">
                    <i class="fa fa-check"></i> Acknowledge PO
                </button>
                <hr>
                <?php endif; ?>

                <?php if (in_array($po->status, ['approved', 'acknowledged', 'in_progress'])): ?>
                <button class="btn btn-info btn-block" onclick="updateDeliveryModal(<?= $po->id_po ?>);">
                    <i class="fa fa-truck"></i> Update Delivery
                </button>
                <?php endif; ?>

                <?php if (in_array($po->status, ['acknowledged', 'in_progress'])): ?>
                <button class="btn btn-warning btn-block" onclick="uploadProofModal(<?= $po->id_po ?>)">
                    <i class="fa fa-camera"></i> Upload Proof
                </button>
                <hr>
                <?php endif; ?>

                <?php if ($po->status == 'documents_sent'): ?>
                <div class="alert alert-warning mb-2">
                    <i class="fa fa-exclamation-triangle"></i> 
                    <strong>Action Required:</strong> Admin has uploaded BAST & NPP documents. Please review and confirm.
                </div>
                <button class="btn btn-success btn-block mb-2" onclick="confirmFinalDocuments(<?= $po->id_po ?>)">
                    <i class="fa fa-check"></i> Confirm BAST & NPP Receipt
                </button>
                <?php endif; ?>

                <button class="btn btn-primary btn-block" onclick="uploadDocumentModal(<?= $po->id_po ?>)">
                    <i class="fa fa-upload"></i> Upload Document
                </button>

            </div>
        </div>

        <!-- Payment Info Status -->
        <?php if (!in_array($po->status, ['draft', 'pending_approval'])): ?>
        <div class="card <?= (isset($po->payment_info) && $po->payment_info) ? 'border-success' : 'border-warning' ?>">
            <div class="card-header <?= (isset($po->payment_info) && $po->payment_info) ? 'bg-success text-white' : 'bg-warning' ?>">
                <h5 class="card-title mb-0">
                    <i class="fa fa-bank"></i> Payment Information
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($po->payment_info) && $po->payment_info): ?>
                    <div class="text-success mb-2">
                        <i class="fa fa-check-circle"></i> Payment info submitted
                    </div>
                    <small class="d-block mb-1"><strong>Bank:</strong> <?= $po->payment_info->bank_name ?></small>
                    <small class="d-block mb-1"><strong>Account:</strong> <?= $po->payment_info->account_number ?></small>
                    <small class="d-block"><strong>Name:</strong> <?= $po->payment_info->account_holder_name ?></small>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        <i class="fa fa-exclamation-triangle"></i> 
                        <strong>Required:</strong> Please add payment information before proceeding with delivery.
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-info"></i> Quick Info
                </h5>
            </div>
            <div class="card-body">
                <div class="info-item">
                    <i class="fa fa-calendar text-primary"></i>
                    <div>
                        <strong>PO Date</strong>
                        <p><?= date('d/m/Y', strtotime($po->po_date)) ?></p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fa fa-clock text-warning"></i>
                    <div>
                        <strong>Delivery Due</strong>
                        <p><?= $po->delivery_date ? date('d/m/Y', strtotime($po->delivery_date)) : 'Not specified' ?></p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fa fa-money text-success"></i>
                    <div>
                        <strong>Total Value</strong>
                        <p>Rp <?= number_format($po->grand_total, 0, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- BAST & NPP Documents (if status is documents_sent) -->
        <?php if ($po->status == 'documents_sent' && !empty($po->documents)): ?>
        <div class="card border-warning">
            <div class="card-header bg-warning text-white">
                <h5 class="card-title mb-0">
                    <i class="fa fa-file-text"></i> BAST & NPP Documents for Review
                </h5>
            </div>
            <div class="card-body">
                <?php 
                $bast_found = false;
                $npp_found = false;
                foreach ($po->documents as $doc): 
                    if ($doc->document_type == 'bast' || $doc->document_type == 'npp'):
                        if ($doc->document_type == 'bast') $bast_found = true;
                        if ($doc->document_type == 'npp') $npp_found = true;
                ?>
                <div class="document-item mb-3">
                    <i class="fa fa-file-pdf-o text-danger fa-2x"></i>
                    <div class="ml-3">
                        <strong><?= $doc->document_type == 'bast' ? 'BAST (Berita Acara Serah Terima)' : 'NPP (Nota Pemeriksaan Penerimaan)' ?></strong>
                        <br>
                        <a href="<?= base_url('vendor_po/download_document/' . $doc->id_document) ?>" 
                           class="btn btn-sm btn-primary mt-1" target="_blank">
                            <i class="fa fa-download"></i> Download & Review
                        </a>
                        <small class="text-muted d-block mt-1">
                            Uploaded: <?= date('d/m/Y H:i', strtotime($doc->uploaded_at)) ?>
                        </small>
                    </div>
                </div>
                <?php 
                    endif;
                endforeach; 
                ?>
                
                <?php if ($bast_found && $npp_found): ?>
                <div class="alert alert-info mt-3">
                    <i class="fa fa-info-circle"></i> Please review both documents before confirming receipt.
                </div>
                <?php else: ?>
                <div class="alert alert-danger mt-3">
                    <i class="fa fa-exclamation-circle"></i> Missing documents: 
                    <?= !$bast_found ? 'BAST ' : '' ?>
                    <?= !$npp_found ? 'NPP' : '' ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- All Documents -->
        <?php if (!empty($po->documents)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-file"></i> All Documents
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($po->documents as $doc): ?>
                <div class="document-item">
                    <i class="fa fa-file-<?= strpos($doc->document_name, '.pdf') ? 'pdf' : 'o' ?> text-muted"></i>
                    <div>
                        <a href="<?= base_url('vendor_po/download_document/' . $doc->id_document) ?>" 
                           class="text-decoration-none">
                            <?= $doc->document_name ?>
                        </a>
                        <br>
                        <small class="text-muted">
                            <?= ucwords(str_replace('_', ' ', $doc->document_type)) ?> - 
                            <?= date('d/m/Y', strtotime($doc->uploaded_at)) ?>
                        </small>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Help & Guidelines -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-question-circle"></i> Guidelines
                </h5>
            </div>
            <div class="card-body">
                <div class="guideline-item">
                    <i class="fa fa-check-circle text-success"></i>
                    <span>Acknowledge PO within 24 hours</span>
                </div>
                <div class="guideline-item">
                    <i class="fa fa-truck text-info"></i>
                    <span>Update nomor resi & jasa kirim saat dikirim</span>
                </div>
                <div class="guideline-item">
                    <i class="fa fa-file-text text-primary"></i>
                    <span>Upload dokumen invoice dan BAST</span>
                </div>
                <div class="alert alert-info mt-3">
                    <i class="fa fa-info-circle"></i>
                    <strong>Catatan:</strong> Admin akan melacak pengiriman langsung melalui website jasa kirim menggunakan nomor resi yang Anda berikan.
                </div>
            </div>
        </div>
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

<?php $this->load->view('templates/includes/footer') ?>

<script>
function showImageModal(imageSrc) {
    $('#modalImage').attr('src', imageSrc);
    $('#imageModal').modal('show');
}

function acknowledgePO(poId) {
    Swal.fire({
        title: 'Acknowledge Purchase Order?',
        text: 'This confirms that you have received and reviewed the PO',
        icon: 'question',
        input: 'textarea',
        inputPlaceholder: 'Add acknowledgment notes (optional)',
        showCancelButton: true,
        confirmButtonText: 'Yes, Acknowledge!',
        confirmButtonColor: '#28a745'
    }).then((result) => {
        console.log('Acknowledge SweetAlert result:', result);
        console.log('result.isConfirmed:', result.isConfirmed);
        console.log('result.value:', result.value);
        console.log('result.dismiss:', result.dismiss);
        
        // Handle SweetAlert confirm action - for input modals, check if not dismissed
        if (result.value !== undefined && !result.dismiss) {
            $.ajax({
                url: '<?= base_url('vendor_po/acknowledge/') ?>' + poId,
                type: 'POST',
                data: {
                    notes: result.value || ''
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            customClass: {
                                popup: 'text-center',
                                title: 'text-center', 
                                content: 'text-center'
                            }
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to acknowledge PO.', 'error');
                }
            });
        }
    });
}

function showSimpleDeliveryForm(poId) {
    var trackingNumber = prompt('Masukkan Nomor Resi:');
    if (!trackingNumber) return;
    
    var courierName = prompt('Masukkan Nama Jasa Kirim (contoh: JNE, TIKI):');
    if (!courierName) return;
    
    var status = prompt('Status Pengiriman (preparing/shipped/delivered):');
    if (!status) status = 'preparing';
    
    $.ajax({
        url: '<?= base_url('index.php/vendor_po/update_delivery/') ?>' + poId,
        type: 'POST',
        data: {
            tracking_number: trackingNumber,
            courier_name: courierName,
            delivery_status: status,
            notes: 'Updated via simple form'
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire({
                    title: 'Success!',
                    text: 'Delivery information updated successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'text-center',
                        title: 'text-center', 
                        content: 'text-center'
                    }
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', 'Error: ' + response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.fire('Error', 'Failed to update delivery information.', 'error');
        }
    });
}

function updateDeliveryModal(poId) {
    // Get existing delivery data from PHP
    var existingData = {
        delivery_status: '<?= $po->delivery->delivery_status ?? '' ?>',
        tracking_number: '<?= $po->delivery->tracking_number ?? '' ?>',
        courier_name: '<?= $po->delivery->courier_name ?? '' ?>',
        notes: '<?= $po->delivery->notes ?? '' ?>'
    };
    
    // Test if SweetAlert is available
    if (typeof Swal === 'undefined') {
        showSimpleDeliveryForm(poId);
        return;
    }
    
    Swal.fire({
        title: 'Update Delivery Information',
        html: `
            <div class="text-left">
                <div class="form-group">
                    <label><strong>Delivery Status</strong></label>
                    <select class="form-control" id="delivery_status">
                        <option value="">Select Status</option>
                        <option value="pending" ${existingData.delivery_status === 'pending' ? 'selected' : ''}>Pending (Sedang dipersiapkan)</option>
                        <option value="shipped" ${existingData.delivery_status === 'shipped' ? 'selected' : ''}>Shipped (Sudah dikirim)</option>
                        <option value="in_transit" ${existingData.delivery_status === 'in_transit' ? 'selected' : ''}>In Transit (Dalam perjalanan)</option>
                        <option value="delivered" ${existingData.delivery_status === 'delivered' ? 'selected' : ''}>Delivered (Sudah sampai)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label><strong>Nomor Resi / Tracking Number</strong></label>
                    <input type="text" class="form-control" id="tracking_number" 
                           placeholder="Contoh: JNE1234567890" 
                           value="${existingData.tracking_number}">
                    <small class="text-muted">Nomor resi dari jasa kirim untuk tracking</small>
                </div>
                <div class="form-group">
                    <label><strong>Jasa Kirim / Courier Service</strong></label>
                    <input type="text" class="form-control" id="courier_service" 
                           placeholder="Contoh: JNE, TIKI, J&T, SiCepat, POS Indonesia"
                           value="${existingData.courier_name}">
                    <small class="text-muted">Nama jasa pengiriman yang digunakan</small>
                </div>
                <div class="form-group">
                    <label>Catatan Pengiriman (opsional)</label>
                    <textarea class="form-control" id="vendor_notes" rows="2" 
                              placeholder="Informasi tambahan tentang pengiriman...">${existingData.notes}</textarea>
                </div>
                <div class="alert alert-info mt-3">
                    <i class="fa fa-info-circle"></i> Admin akan menggunakan nomor resi untuk tracking langsung di website jasa kirim.
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update Delivery Info',
        cancelButtonText: 'Cancel',
        width: '600px',
        preConfirm: () => {
            const deliveryStatus = document.getElementById('delivery_status').value;
            const trackingNumber = document.getElementById('tracking_number').value;
            const courierService = document.getElementById('courier_service').value;
            const vendorNotes = document.getElementById('vendor_notes').value;

            if (!deliveryStatus && !trackingNumber && !courierService) {
                Swal.showValidationMessage('Please provide at least delivery status, tracking number, or courier service');
                return false;
            }

            return {
                delivery_status: deliveryStatus,
                tracking_number: trackingNumber,
                courier_name: courierService,
                notes: vendorNotes
            };
        }
    }).then((result) => {
        // Handle different SweetAlert versions
        if (result.isConfirmed === true || result.value || (result && typeof result === 'object' && result.value)) {
            var dataToSend = result.value || result;
            var ajaxUrl = '<?= base_url('index.php/vendor_po/update_delivery/') ?>' + poId;
            
            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: dataToSend,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            customClass: {
                                popup: 'text-center',
                                title: 'text-center', 
                                content: 'text-center'
                            }
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to update delivery information.', 'error');
                }
            });
        }
    });
}

function uploadProofModal(poId) {
    Swal.fire({
        title: 'Upload Delivery Proof',
        html: `
            <div class="text-left">
                <div class="form-group">
                    <label>Proof Image</label>
                    <input type="file" class="form-control-file" id="proof_image" accept="image/*" required>
                    <small class="text-muted">Upload photo as delivery proof (JPG, PNG max 2MB)</small>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" id="proof_notes" rows="3" placeholder="Describe the proof image..."></textarea>
                </div>
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> <strong>Info:</strong> Untuk mengubah status pengiriman, gunakan tombol "Update Delivery" terlebih dahulu.
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Upload',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const proofImage = document.getElementById('proof_image').files[0];
            const notes = document.getElementById('proof_notes').value;

            if (!proofImage) {
                Swal.showValidationMessage('Please select an image file');
                return false;
            }

            return { proofImage, notes };
        }
    }).then((result) => {
        // Handle different SweetAlert versions for upload proof
        if (result.isConfirmed === true || result.value || (result && typeof result === 'object' && result.value)) {
            
            const resultData = result.value || result;
            const formData = new FormData();
            formData.append('proof_image', resultData.proofImage);
            formData.append('vendor_notes', resultData.notes);

            $.ajax({
                url: '<?= base_url('index.php/vendor_po/update_delivery/') ?>' + poId,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            customClass: {
                                popup: 'text-center',
                                title: 'text-center', 
                                content: 'text-center'
                            }
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to upload proof.', 'error');
                }
            });
        }
    });
}

function uploadDocumentModal(poId) {
    Swal.fire({
        title: 'Upload Document',
        html: `
            <div class="text-left">
                <div class="form-group">
                    <label>Document Type</label>
                    <select class="form-control" id="document_type" required>
                        <option value="">Select Type</option>
                        <option value="invoice">Invoice</option>
                        <option value="bast">BAST (Berita Acara Serah Terima)</option>
                        <option value="delivery_note">Delivery Note</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Document Name</label>
                    <input type="text" class="form-control" id="document_name" placeholder="Enter document name">
                </div>
                <div class="form-group">
                    <label>Select File</label>
                    <input type="file" class="form-control-file" id="document_file" 
                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                    <small class="text-muted">Max 5MB. Allowed: PDF, DOC, DOCX, JPG, PNG</small>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Upload',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const documentType = document.getElementById('document_type').value;
            const documentName = document.getElementById('document_name').value;
            const documentFile = document.getElementById('document_file').files[0];

            if (!documentType) {
                Swal.showValidationMessage('Please select document type');
                return false;
            }

            if (!documentFile) {
                Swal.showValidationMessage('Please select a file');
                return false;
            }

            return { documentType, documentName, documentFile };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('document_type', result.value.documentType);
            formData.append('document_name', result.value.documentName);
            formData.append('document_file', result.value.documentFile);

            $.ajax({
                url: '<?= base_url('vendor_po/upload_document/') ?>' + poId,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            customClass: {
                                popup: 'text-center',
                                title: 'text-center', 
                                content: 'text-center'
                            }
                        }).then(() => {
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
        }
    });
}

function managePaymentInfo(poId) {
    // Get existing payment info if available
    <?php if (isset($po->payment_info) && $po->payment_info): ?>
    const existingPayment = {
        bank_name: '<?= $po->payment_info->bank_name ?>',
        account_number: '<?= $po->payment_info->account_number ?>',
        account_holder_name: '<?= $po->payment_info->account_holder_name ?>',
        branch_name: '<?= $po->payment_info->branch_name ?? '' ?>',
        swift_code: '<?= $po->payment_info->swift_code ?? '' ?>',
        tax_id: '<?= $po->payment_info->tax_id ?? '' ?>',
        payment_notes: '<?= $po->payment_info->payment_notes ?? '' ?>'
    };
    <?php else: ?>
    const existingPayment = null;
    <?php endif; ?>

    Swal.fire({
        title: existingPayment ? 'Update Payment Information' : 'Add Payment Information',
        html: `
            <div class="text-left">
                <p class="text-center mb-3">Please provide your payment information for this Purchase Order</p>
                
                <h6 class="text-primary mb-3"><i class="fa fa-bank"></i> Bank Account Information</h6>
                
                <div class="form-group">
                    <label><strong>Bank Name <span class="text-danger">*</span></strong></label>
                    <input type="text" class="form-control" id="bank_name" placeholder="e.g. Bank Mandiri" 
                           value="${existingPayment ? existingPayment.bank_name : ''}" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Account Number <span class="text-danger">*</span></strong></label>
                    <input type="text" class="form-control" id="account_number" placeholder="e.g. 1234567890" 
                           value="${existingPayment ? existingPayment.account_number : ''}" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Account Holder Name <span class="text-danger">*</span></strong></label>
                    <input type="text" class="form-control" id="account_holder_name" placeholder="Must match bank records" 
                           value="${existingPayment ? existingPayment.account_holder_name : ''}" required>
                </div>
                
                <div class="form-group">
                    <label><strong>Branch Name</strong></label>
                    <input type="text" class="form-control" id="branch_name" placeholder="e.g. KCP Jakarta Pusat"
                           value="${existingPayment ? existingPayment.branch_name : ''}">
                </div>
                
                <div class="form-group">
                    <label><strong>SWIFT Code</strong> <small class="text-muted">(for international payment)</small></label>
                    <input type="text" class="form-control" id="swift_code" placeholder="e.g. BMRIIDJA"
                           value="${existingPayment ? existingPayment.swift_code : ''}">
                </div>
                
                <div class="form-group">
                    <label><strong>Tax ID (NPWP)</strong></label>
                    <input type="text" class="form-control" id="tax_id" placeholder="e.g. 12.345.678.9-123.456"
                           value="${existingPayment ? existingPayment.tax_id : ''}">
                </div>
                
                <div class="form-group">
                    <label><strong>Notes</strong></label>
                    <textarea class="form-control" id="payment_notes" rows="2" 
                              placeholder="Additional payment instructions or notes...">${existingPayment ? existingPayment.payment_notes : ''}</textarea>
                </div>
                
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> <strong>Important:</strong> This payment information is required before you can update delivery status.
                </div>
            </div>
        `,
        width: '600px',
        showCancelButton: true,
        confirmButtonText: existingPayment ? 'Update' : 'Save',
        confirmButtonColor: '#28a745',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const bankName = document.getElementById('bank_name').value.trim();
            const accountNumber = document.getElementById('account_number').value.trim();
            const accountHolderName = document.getElementById('account_holder_name').value.trim();
            const branchName = document.getElementById('branch_name').value.trim();
            const swiftCode = document.getElementById('swift_code').value.trim();
            const taxId = document.getElementById('tax_id').value.trim();
            const paymentNotes = document.getElementById('payment_notes').value.trim();
            
            // Validation
            if (!bankName) {
                Swal.showValidationMessage('Bank name is required');
                return false;
            }
            if (!accountNumber) {
                Swal.showValidationMessage('Account number is required');
                return false;
            }
            if (!accountHolderName) {
                Swal.showValidationMessage('Account holder name is required');
                return false;
            }
            
            return {
                bank_name: bankName,
                account_number: accountNumber,
                account_holder_name: accountHolderName,
                branch_name: branchName,
                swift_code: swiftCode,
                tax_id: taxId,
                payment_notes: paymentNotes
            };
        }
    }).then((result) => {
        if (result.isConfirmed || (result.value && typeof result.value === 'object')) {
            const paymentData = result.value || {};
            
            $.ajax({
                url: '<?= base_url('vendor_po/save_payment_info/') ?>' + poId,
                type: 'POST',
                data: paymentData,
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Saving...',
                        text: 'Please wait while saving payment information',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire('Error', 'Failed to save payment information.', 'error');
                }
            });
        }
    });
}

function confirmFinalDocuments(poId) {
    Swal.fire({
        title: 'Confirm BAST & NPP Documents',
        html: `
            <div class="text-left">
                <p class="text-center mb-3">Please confirm that you have received and reviewed the BAST & NPP documents.</p>
                
                <div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> <strong>Documents to confirm:</strong>
                    <ul class="mt-2 mb-0">
                        <li>BAST (Berita Acara Serah Terima)</li>
                        <li>NPP (Nota Pemeriksaan Penerimaan)</li>
                    </ul>
                </div>
                
                <div class="form-group">
                    <label><strong>Confirmation Notes (optional)</strong></label>
                    <textarea class="form-control" id="confirmation_notes" rows="3" 
                              placeholder="Add any notes about the documents..."></textarea>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i> <strong>Important:</strong> By confirming, you acknowledge receipt of the documents and the PO will be marked as completed.
                </div>
            </div>
        `,
        width: '500px',
        showCancelButton: true,
        confirmButtonText: 'Confirm Receipt',
        confirmButtonColor: '#28a745',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const notes = document.getElementById('confirmation_notes').value.trim();
            return { notes: notes };
        }
    }).then((result) => {
        if (result.isConfirmed === true || (result.value && typeof result.value === 'object')) {
            const confirmationData = result.value || {};
            
            $.ajax({
                url: '<?= base_url('vendor_po/confirm_final_documents/') ?>' + poId,
                type: 'POST',
                data: {
                    confirmation_notes: confirmationData.notes || ''
                },
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Confirming BAST & NPP documents',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.close();
                    Swal.fire('Error', 'Failed to confirm documents.', 'error');
                }
            });
        }
    });
}
</script>

<style>
/* SweetAlert2 Center Text Fix - Only for success/error modals */
.swal2-popup.swal2-icon-success .swal2-title,
.swal2-popup.swal2-icon-success .swal2-content,
.swal2-popup.swal2-icon-success .swal2-html-container,
.swal2-popup.swal2-icon-error .swal2-title,
.swal2-popup.swal2-icon-error .swal2-content,
.swal2-popup.swal2-icon-error .swal2-html-container {
    text-align: center !important;
}

/* Force only success/error SweetAlert elements to center */
.swal2-popup.swal2-icon-success *,
.swal2-popup.swal2-icon-error * {
    text-align: center !important;
}

/* Progress steps CSS removed - using simplified delivery info */

.info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.info-item i {
    margin-right: 10px;
    margin-top: 5px;
    width: 20px;
}

.info-item div strong {
    display: block;
    margin-bottom: 5px;
}

.info-item div p {
    margin: 0;
    color: #666;
}

.document-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
}

.document-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.document-item i {
    margin-right: 10px;
    margin-top: 5px;
    width: 20px;
}

.guideline-item {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
    font-size: 14px;
}

.guideline-item i {
    margin-right: 10px;
    width: 20px;
}

.card-tools {
    margin-left: auto;
}

.table-borderless td {
    border: none;
    padding: 0.5rem 0.75rem;
}

.swal2-html-container {
    text-align: left !important;
}

.swal2-html-container .form-group {
    margin-bottom: 1rem;
}

.swal2-html-container label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
}

/* Center text in SweetAlert success/error modals */
.swal2-title {
    text-align: center !important;
}

.swal2-content {
    text-align: center !important;
}
</style>