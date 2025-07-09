<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendors/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Purchase Orders</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fa fa-shopping-cart mr-1"></i> My Purchase Orders
            </h4>
        </div>
    </div>
</div>

<!-- Statistics Cards - Fixed Layout -->
<div id="vendor-po-statistics" class="row" style="margin-bottom: 20px;">
    <div class="col-md-2">
        <div class="card" style="border-left: 4px solid #007bff !important; border-radius: 0.35rem !important; margin-bottom: 1rem !important; min-height: 120px !important;">
            <div class="card-body" style="padding: 1rem !important; text-align: center !important;">
                <div style="font-size: 0.7rem !important; color: #007bff !important; font-weight: bold !important; text-transform: uppercase !important; margin-bottom: 0.5rem !important;">Total POs</div>
                <div style="font-size: 1.75rem !important; color: #5a5c69 !important; font-weight: bold !important; margin-bottom: 0.25rem !important;"><?= $stats['total'] ?></div>
                <small style="color: #6c757d !important;">All Purchase Orders</small>
                <div style="margin-top: 0.5rem !important;">
                    <i class="fas fa-shopping-cart" style="color: #dddfeb !important; font-size: 1.5rem !important;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card" style="border-left: 4px solid #17a2b8 !important; border-radius: 0.35rem !important; margin-bottom: 1rem !important; min-height: 120px !important;">
            <div class="card-body" style="padding: 1rem !important; text-align: center !important;">
                <div style="font-size: 0.7rem !important; color: #17a2b8 !important; font-weight: bold !important; text-transform: uppercase !important; margin-bottom: 0.5rem !important;">New POs</div>
                <div style="font-size: 1.75rem !important; color: #5a5c69 !important; font-weight: bold !important; margin-bottom: 0.25rem !important;"><?= $stats['sent_to_vendor'] ?></div>
                <small style="color: #6c757d !important;">Sent to vendor</small>
                <div style="margin-top: 0.5rem !important;">
                    <i class="fas fa-envelope" style="color: #dddfeb !important; font-size: 1.5rem !important;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card" style="border-left: 4px solid #28a745 !important; border-radius: 0.35rem !important; margin-bottom: 1rem !important; min-height: 120px !important;">
            <div class="card-body" style="padding: 1rem !important; text-align: center !important;">
                <div style="font-size: 0.7rem !important; color: #28a745 !important; font-weight: bold !important; text-transform: uppercase !important; margin-bottom: 0.5rem !important;">Acknowledged</div>
                <div style="font-size: 1.75rem !important; color: #5a5c69 !important; font-weight: bold !important; margin-bottom: 0.25rem !important;"><?= $stats['acknowledged'] ?></div>
                <small style="color: #6c757d !important;">Confirmed</small>
                <div style="margin-top: 0.5rem !important;">
                    <i class="fas fa-check" style="color: #dddfeb !important; font-size: 1.5rem !important;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card" style="border-left: 4px solid #ffc107 !important; border-radius: 0.35rem !important; margin-bottom: 1rem !important; min-height: 120px !important;">
            <div class="card-body" style="padding: 1rem !important; text-align: center !important;">
                <div style="font-size: 0.7rem !important; color: #ffc107 !important; font-weight: bold !important; text-transform: uppercase !important; margin-bottom: 0.5rem !important;">In Progress</div>
                <div style="font-size: 1.75rem !important; color: #5a5c69 !important; font-weight: bold !important; margin-bottom: 0.25rem !important;"><?= $stats['in_progress'] ?></div>
                <small style="color: #6c757d !important;">Processing</small>
                <div style="margin-top: 0.5rem !important;">
                    <i class="fas fa-truck" style="color: #dddfeb !important; font-size: 1.5rem !important;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-2">
        <div class="card" style="border-left: 4px solid #28a745 !important; border-radius: 0.35rem !important; margin-bottom: 1rem !important; min-height: 120px !important;">
            <div class="card-body" style="padding: 1rem !important; text-align: center !important;">
                <div style="font-size: 0.7rem !important; color: #28a745 !important; font-weight: bold !important; text-transform: uppercase !important; margin-bottom: 0.5rem !important;">Completed</div>
                <div style="font-size: 1.75rem !important; color: #5a5c69 !important; font-weight: bold !important; margin-bottom: 0.25rem !important;"><?= $stats['completed'] ?></div>
                <small style="color: #6c757d !important;">Finished</small>
                <div style="margin-top: 0.5rem !important;">
                    <i class="fas fa-flag-checkered" style="color: #dddfeb !important; font-size: 1.5rem !important;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <button type="button" class="btn btn-sm btn-primary mb-3" data-toggle="collapse" data-target="#filterSection">
                    <i class="fa fa-filter"></i> Filter
                </button>
                
                <div class="collapse" id="filterSection">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Status</label>
                            <select class="form-control" id="filter_status">
                                <option value="">All Status</option>
                                <option value="sent_to_vendor">New PO</option>
                                <option value="acknowledged">Acknowledged</option>
                                <option value="in_progress">In Progress</option>
                                <option value="delivered">Delivered</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>&nbsp;</label><br>
                            <button type="button" class="btn btn-primary" id="btn-filter">
                                <i class="fa fa-search"></i> Apply Filter
                            </button>
                            <button type="button" class="btn btn-secondary" id="btn-reset">
                                <i class="fa fa-refresh"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <table id="vendor-po-table" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Actions</th>
                            <th>Status</th>
                            <th>PO Number</th>
                            <th>PO Date</th>
                            <th>Tender</th>
                            <th>Amount</th>
                            <th>Delivery Status</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Guide -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fa fa-question-circle"></i> Quick Actions Guide
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fa fa-check-circle fa-2x text-success mb-2"></i>
                            <h6>Acknowledge PO</h6>
                            <p class="text-muted small">Confirm receipt of new Purchase Orders</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fa fa-truck fa-2x text-info mb-2"></i>
                            <h6>Update Delivery</h6>
                            <p class="text-muted small">Add tracking number and delivery status</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fa fa-camera fa-2x text-warning mb-2"></i>
                            <h6>Upload Proof</h6>
                            <p class="text-muted small">Share delivery proof images</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <i class="fa fa-file-text fa-2x text-primary mb-2"></i>
                            <h6>Submit Documents</h6>
                            <p class="text-muted small">Upload invoice and BAST documents</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
$(document).ready(function() {
    // Protect vendor PO statistics cards from external modifications
    function protectVendorPOStatistics() {
        const container = document.getElementById('vendor-po-statistics');
        if (container) {
            // Freeze the container's style
            container.style.cssText = container.style.cssText + '; pointer-events: auto !important;';
            
            // Protect all card elements
            const cards = container.querySelectorAll('.card, .card-body');
            cards.forEach(function(card) {
                // Make styles immutable
                const currentStyle = card.getAttribute('style');
                if (currentStyle) {
                    card.setAttribute('style', currentStyle);
                    // Prevent style changes
                    Object.defineProperty(card, 'style', {
                        writable: false,
                        configurable: false
                    });
                }
            });
        }
    }
    
    // Apply protection immediately and repeatedly
    protectVendorPOStatistics();
    setTimeout(protectVendorPOStatistics, 100);
    setTimeout(protectVendorPOStatistics, 500);
    setTimeout(protectVendorPOStatistics, 1000);
    setTimeout(protectVendorPOStatistics, 2000);
    
    // Initialize DataTable
    var table = $('#vendor-po-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 25,
        ajax: {
            url: '<?= base_url('vendor_po/ajax_list') ?>',
            type: 'POST',
            data: function(d) {
                d.status = $('#filter_status').val();
            },
            error: function(xhr, error, thrown) {
                console.error('DataTable Error:', error);
                Swal.fire('Error', 'Failed to load PO data', 'error');
            }
        },
        columns: [
            { data: 0, orderable: false, searchable: false, className: 'text-center' },
            { data: 1, orderable: false, searchable: false, className: 'text-center' },
            { data: 2, orderable: false, searchable: false, className: 'text-center' },
            { data: 3, orderable: true, searchable: true },
            { data: 4, orderable: true, searchable: false, className: 'text-center' },
            { data: 5, orderable: true, searchable: true },
            { data: 6, orderable: true, searchable: false, className: 'text-right' },
            { data: 7, orderable: false, searchable: false, className: 'text-center' }
        ],
        order: [[4, 'desc']], // Order by PO Date
        language: {
            processing: 'Loading your PO data...',
            emptyTable: 'No Purchase Orders found',
            zeroRecords: 'No matching records found'
        }
    });

    // Filter functionality
    $('#btn-filter').on('click', function() {
        table.ajax.reload();
    });

    $('#btn-reset').on('click', function() {
        $('#filter_status').val('');
        table.ajax.reload();
    });
});

// Global functions for DataTable actions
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
        // Handle SweetAlert with textarea input - check if not dismissed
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
                        $('#vendor-po-table').DataTable().ajax.reload();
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
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to acknowledge PO', 'error');
                }
            });
        } else {
            console.log('Acknowledge cancelled by user or result:', result);
        }
    }).catch((error) => {
        console.error('SweetAlert error:', error);
        Swal.fire('Error', 'SweetAlert failed to load. Error: ' + error.message, 'error');
    });
}

function updateDelivery(poId) {
    // Show delivery update modal
    showDeliveryUpdateModal(poId);
}

function showDeliveryUpdateModal(poId) {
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
                    <label>Tracking Number</label>
                    <input type="text" class="form-control" id="tracking_number" placeholder="Enter tracking/resi number">
                </div>
                <div class="form-group">
                    <label>Courier Service</label>
                    <input type="text" class="form-control" id="courier_service" placeholder="e.g., JNE, TIKI, J&T">
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea class="form-control" id="vendor_notes" rows="3" placeholder="Additional notes..."></textarea>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Update',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const deliveryStatus = document.getElementById('delivery_status').value;
            const trackingNumber = document.getElementById('tracking_number').value;
            const courierService = document.getElementById('courier_service').value;
            const vendorNotes = document.getElementById('vendor_notes').value;

            if (!deliveryStatus && !trackingNumber) {
                Swal.showValidationMessage('Please provide delivery status or tracking number');
                return false;
            }

            return {
                delivery_status: deliveryStatus,
                tracking_number: trackingNumber,
                courier_service: courierService,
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
                        $('#vendor-po-table').DataTable().ajax.reload();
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

/* Force layout stability for vendor PO statistics */
#vendor-po-statistics {
    display: flex !important;
    flex-wrap: wrap !important;
    margin-bottom: 20px !important;
}

#vendor-po-statistics .col-md-2 {
    flex: 0 0 20% !important;
    max-width: 20% !important;
    padding: 0 0.75rem !important;
}

#vendor-po-statistics .card {
    border-left: 4px solid !important;
    border-radius: 0.35rem !important;
    margin-bottom: 1rem !important;
    min-height: 120px !important;
    display: block !important;
    width: 100% !important;
}

#vendor-po-statistics .card-body {
    padding: 1rem !important;
    text-align: center !important;
    display: block !important;
}

/* Disable any float or position changes */
#vendor-po-statistics * {
    float: none !important;
    position: static !important;
}

/* Remove problematic widget classes */
.widget-box-one {
    border-left: none !important;
    transition: none !important;
}

.widget-box-one:hover {
    transform: none !important;
    box-shadow: none !important;
}

/* Hide any interfering elements */
#vendor-po-statistics .float-right,
#vendor-po-statistics .overflow-hidden {
    display: none !important;
}

#vendor-po-table th {
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
    font-weight: 600;
}

.badge {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
}

.btn-group-sm > .btn {
    padding: 0.25rem 0.5rem;
    margin: 0 1px;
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

/* Responsive breakpoints */
@media (max-width: 1200px) {
    #vendor-po-statistics .col-md-2 {
        flex: 0 0 33.333333% !important;
        max-width: 33.333333% !important;
    }
}

@media (max-width: 768px) {
    #vendor-po-statistics .col-md-2 {
        flex: 0 0 50% !important;
        max-width: 50% !important;
    }
}

@media (max-width: 576px) {
    #vendor-po-statistics .col-md-2 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
    }
}
</style>