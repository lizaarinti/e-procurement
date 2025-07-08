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
                <div class="card-tools">
                    <a href="<?= base_url('vendor_po/download_po/' . $po->id_po) ?>" 
                       class="btn btn-sm btn-primary" target="_blank">
                        <i class="fa fa-download"></i> Download PO
                    </a>
                </div>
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

        <!-- Delivery Progress -->
        <?php if ($po->delivery): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-truck"></i> Delivery Progress
                </h5>
            </div>
            <div class="card-body">
                <!-- Progress Steps -->
                <div class="progress-steps mb-4">
                    <div class="step <?= in_array($po->delivery->delivery_status, ['preparing', 'shipped', 'in_transit', 'delivered']) ? 'completed' : '' ?>">
                        <div class="step-icon">
                            <i class="fa fa-box"></i>
                        </div>
                        <div class="step-text">Preparing</div>
                    </div>
                    <div class="step <?= in_array($po->delivery->delivery_status, ['shipped', 'in_transit', 'delivered']) ? 'completed' : '' ?>">
                        <div class="step-icon">
                            <i class="fa fa-truck"></i>
                        </div>
                        <div class="step-text">Shipped</div>
                    </div>
                    <div class="step <?= in_array($po->delivery->delivery_status, ['in_transit', 'delivered']) ? 'completed' : '' ?>">
                        <div class="step-icon">
                            <i class="fa fa-road"></i>
                        </div>
                        <div class="step-text">In Transit</div>
                    </div>
                    <div class="step <?= $po->delivery->delivery_status == 'delivered' ? 'completed' : '' ?>">
                        <div class="step-icon">
                            <i class="fa fa-check"></i>
                        </div>
                        <div class="step-text">Delivered</div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Current Status:</strong></td>
                                <td>
                                    <span class="badge badge-<?= $po->delivery->delivery_status == 'delivered' ? 'success' : 'info' ?>">
                                        <?= ucwords($po->delivery->delivery_status) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tracking Number:</strong></td>
                                <td><?= $po->delivery->tracking_number ?: '-' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Courier Service:</strong></td>
                                <td><?= $po->delivery->courier_name ?: '-' ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Shipped Date:</strong></td>
                                <td><?= $po->delivery->shipped_date ? date('d/m/Y H:i', strtotime($po->delivery->shipped_date)) : '-' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Delivered Date:</strong></td>
                                <td><?= $po->delivery->delivered_date ? date('d/m/Y H:i', strtotime($po->delivery->delivered_date)) : '-' ?></td>
                            </tr>
                            <tr>
                                <td><strong>Received By:</strong></td>
                                <td><?= $po->delivery->recipient_name ?: '-' ?></td>
                            </tr>
                        </table>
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
                <?php if ($po->status == 'sent_to_vendor'): ?>
                <button class="btn btn-success btn-block" onclick="acknowledgePO(<?= $po->id_po ?>)">
                    <i class="fa fa-check"></i> Acknowledge PO
                </button>
                <hr>
                <?php endif; ?>

                <?php if (in_array($po->status, ['acknowledged', 'in_progress'])): ?>
                <button class="btn btn-info btn-block" onclick="updateDeliveryModal(<?= $po->id_po ?>)">
                    <i class="fa fa-truck"></i> Update Delivery
                </button>
                <button class="btn btn-warning btn-block" onclick="uploadProofModal(<?= $po->id_po ?>)">
                    <i class="fa fa-camera"></i> Upload Proof
                </button>
                <hr>
                <?php endif; ?>

                <button class="btn btn-primary btn-block" onclick="uploadDocumentModal(<?= $po->id_po ?>)">
                    <i class="fa fa-upload"></i> Upload Document
                </button>

                <a href="<?= base_url('vendor_po/download_po/' . $po->id_po) ?>" 
                   class="btn btn-secondary btn-block" target="_blank">
                    <i class="fa fa-download"></i> Download PO PDF
                </a>
            </div>
        </div>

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

        <!-- Documents -->
        <?php if (!empty($po->documents)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-file"></i> Documents
                </h5>
            </div>
            <div class="card-body">
                <?php foreach ($po->documents as $doc): ?>
                <div class="document-item">
                    <i class="fa fa-file-<?= strpos($doc->document_name, '.pdf') ? 'pdf' : 'o' ?> text-muted"></i>
                    <div>
                        <a href="<?= base_url('purchase_order/download_document/' . $doc->id_document) ?>" 
                           class="text-decoration-none">
                            <?= $doc->document_name ?>
                        </a>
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
                    <span>Update tracking number when shipped</span>
                </div>
                <div class="guideline-item">
                    <i class="fa fa-camera text-warning"></i>
                    <span>Upload delivery proof photos</span>
                </div>
                <div class="guideline-item">
                    <i class="fa fa-file-text text-primary"></i>
                    <span>Submit invoice and BAST documents</span>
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
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('vendor_po/acknowledge/') ?>' + poId,
                type: 'POST',
                data: {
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
                    Swal.fire('Error', 'Failed to acknowledge PO', 'error');
                }
            });
        }
    });
}

function updateDeliveryModal(poId) {
    Swal.fire({
        title: 'Update Delivery Information',
        html: `
            <div class="text-left">
                <div class="form-group">
                    <label>Delivery Status</label>
                    <select class="form-control" id="delivery_status">
                        <option value="">Select Status</option>
                        <option value="preparing">Preparing</option>
                        <option value="shipped">Shipped</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tracking Number / Resi</label>
                    <input type="text" class="form-control" id="tracking_number" placeholder="Enter tracking/resi number">
                </div>
                <div class="form-group">
                    <label>Courier Service</label>
                    <input type="text" class="form-control" id="courier_service" placeholder="e.g., JNE, TIKI, J&T, SiCepat">
                </div>
                <div class="form-group">
                    <label>Received By (if delivered)</label>
                    <input type="text" class="form-control" id="received_by" placeholder="Name of receiver">
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" id="vendor_notes" rows="3" placeholder="Additional delivery notes..."></textarea>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update',
        cancelButtonText: 'Cancel',
        width: '600px',
        preConfirm: () => {
            const deliveryStatus = document.getElementById('delivery_status').value;
            const trackingNumber = document.getElementById('tracking_number').value;
            const courierService = document.getElementById('courier_service').value;
            const receivedBy = document.getElementById('received_by').value;
            const vendorNotes = document.getElementById('vendor_notes').value;

            if (!deliveryStatus && !trackingNumber) {
                Swal.showValidationMessage('Please provide delivery status or tracking number');
                return false;
            }

            return {
                delivery_status: deliveryStatus,
                tracking_number: trackingNumber,
                courier_service: courierService,
                received_by: receivedBy,
                vendor_notes: vendorNotes
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('vendor_po/update_delivery/') ?>' + poId,
                type: 'POST',
                data: result.value,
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
                    Swal.fire('Error', 'Failed to update delivery information', 'error');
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
                    <label>Delivery Status</label>
                    <select class="form-control" id="proof_delivery_status" required>
                        <option value="">Select Status</option>
                        <option value="shipped">Shipped</option>
                        <option value="in_transit">In Transit</option>
                        <option value="delivered">Delivered</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Proof Image</label>
                    <input type="file" class="form-control-file" id="proof_image" accept="image/*" required>
                    <small class="text-muted">Upload photo as delivery proof (JPG, PNG max 2MB)</small>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" id="proof_notes" rows="3" placeholder="Describe the proof image..."></textarea>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Upload',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const deliveryStatus = document.getElementById('proof_delivery_status').value;
            const proofImage = document.getElementById('proof_image').files[0];
            const notes = document.getElementById('proof_notes').value;

            if (!deliveryStatus) {
                Swal.showValidationMessage('Please select delivery status');
                return false;
            }

            if (!proofImage) {
                Swal.showValidationMessage('Please select an image file');
                return false;
            }

            return { deliveryStatus, proofImage, notes };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('delivery_status', result.value.deliveryStatus);
            formData.append('proof_image', result.value.proofImage);
            formData.append('vendor_notes', result.value.notes);

            $.ajax({
                url: '<?= base_url('vendor_po/update_delivery/') ?>' + poId,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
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
                    Swal.fire('Error', 'Failed to upload proof', 'error');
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
        }
    });
}
</script>

<style>
.progress-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
}

.progress-steps::before {
    content: '';
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 2px;
    background-color: #e0e0e0;
    z-index: 1;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
}

.step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 8px;
    transition: all 0.3s;
}

.step.completed .step-icon {
    background-color: #28a745;
    color: white;
}

.step-text {
    font-size: 12px;
    text-align: center;
    color: #666;
}

.step.completed .step-text {
    color: #28a745;
    font-weight: 600;
}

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
</style>