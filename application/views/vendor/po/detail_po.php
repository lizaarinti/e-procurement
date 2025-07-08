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
                <?php if ($po->status == 'sent_to_vendor'): ?>
                <button class="btn btn-success btn-block" onclick="acknowledgePO(<?= $po->id_po ?>)">
                    <i class="fa fa-check"></i> Acknowledge PO
                </button>
                <hr>
                <?php endif; ?>

                <?php if (in_array($po->status, ['sent_to_vendor', 'acknowledged', 'in_progress'])): ?>
                <button class="btn btn-info btn-block" onclick="console.log('Update Delivery clicked for PO:', <?= $po->id_po ?>); updateDeliveryModal(<?= $po->id_po ?>);">
                    <i class="fa fa-truck"></i> Update Delivery
                </button>
                <?php endif; ?>

                <?php if (in_array($po->status, ['acknowledged', 'in_progress'])): ?>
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
        
        // Handle different SweetAlert versions for acknowledge
        if (result.isConfirmed === true || result.value !== undefined || (result && typeof result === 'object')) {
            console.log('User confirmed acknowledge, sending request...');
            
            $.ajax({
                url: '<?= base_url('index.php/vendor_po/acknowledge/') ?>' + poId,
                type: 'POST',
                data: {
                    notes: result.value || ''
                },
                dataType: 'json',
                beforeSend: function() {
                    console.log('Acknowledge AJAX beforeSend triggered');
                },
                success: function(response) {
                    console.log('Acknowledge AJAX Success:', response);
                    if (response.status === 'success') {
                        Swal.fire('Success', response.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('Acknowledge AJAX Error:', xhr.responseText);
                    Swal.fire('Error', 'Failed to acknowledge PO. Check console for details.', 'error');
                }
            });
        } else {
            console.log('Acknowledge cancelled by user');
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
    
    console.log('Sending delivery update:', {
        tracking_number: trackingNumber,
        courier_name: courierName,
        delivery_status: status
    });
    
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
            console.log('Response:', response);
            if (response.status === 'success') {
                alert('Delivery information updated successfully!');
                location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function(xhr, status, error) {
            console.log('AJAX Error:', xhr.responseText);
            alert('Failed to update delivery information. Check console for details.');
        }
    });
}

function updateDeliveryModal(poId) {
    console.log('updateDeliveryModal function called with PO ID:', poId);
    
    // Get existing delivery data from PHP
    var existingData = {
        delivery_status: '<?= $po->delivery->delivery_status ?? '' ?>',
        tracking_number: '<?= $po->delivery->tracking_number ?? '' ?>',
        courier_name: '<?= $po->delivery->courier_name ?? '' ?>',
        notes: '<?= $po->delivery->notes ?? '' ?>'
    };
    
    console.log('Existing delivery data:', existingData);
    
    // Test if SweetAlert is available
    if (typeof Swal === 'undefined') {
        alert('SweetAlert not loaded! Using simple form instead.');
        showSimpleDeliveryForm(poId);
        return;
    }
    
    console.log('SweetAlert is available, proceeding with modal...');
    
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

            var dataToReturn = {
                delivery_status: deliveryStatus,
                tracking_number: trackingNumber,
                courier_name: courierService, // Match database column name
                notes: vendorNotes // Match database column name
            };
            
            console.log('Form data to return:', dataToReturn);
            alert('Data yang akan dikirim: ' + JSON.stringify(dataToReturn));
            
            return dataToReturn;
        }
    }).then((result) => {
        console.log('SweetAlert then() called with result:', result);
        console.log('result.isConfirmed:', result.isConfirmed);
        console.log('result.value:', result.value);
        
        // Handle different SweetAlert versions
        if (result.isConfirmed === true || result.value || (result && typeof result === 'object' && result.value)) {
            console.log('User confirmed, sending AJAX request...');
            console.log('Data to send:', result.value || result);
            
            var dataToSend = result.value || result;
            var ajaxUrl = '<?= base_url('index.php/vendor_po/update_delivery/') ?>' + poId;
            console.log('AJAX URL:', ajaxUrl);
            
            $.ajax({
                url: ajaxUrl,
                type: 'POST',
                data: dataToSend,
                dataType: 'json',
                beforeSend: function() {
                    console.log('AJAX beforeSend triggered');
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
                    console.log('AJAX Error Details:');
                    console.log('XHR:', xhr);
                    console.log('Status:', status);
                    console.log('Error:', error);
                    console.log('Response Text:', xhr.responseText);
                    Swal.fire('Error', 'Failed to update delivery information. Check console for details.', 'error');
                }
            });
        } else {
            console.log('User cancelled or modal dismissed');
        }
    }).catch(function(error) {
        console.log('SweetAlert catch() called with error:', error);
        alert('SweetAlert error: ' + error);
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
</style>