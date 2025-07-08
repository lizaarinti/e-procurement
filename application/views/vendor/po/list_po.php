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

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body">
                <div class="float-right avatar-lg rounded-circle bg-primary">
                    <i class="fa fa-shopping-cart avatar-title font-22 text-white"></i>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-primary"><?= $stats['total'] ?></h3>
                    <p class="text-muted mb-0">Total POs</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body">
                <div class="float-right avatar-lg rounded-circle bg-info">
                    <i class="fa fa-envelope avatar-title font-22 text-white"></i>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-info"><?= $stats['sent_to_vendor'] ?></h3>
                    <p class="text-muted mb-0">New POs</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body">
                <div class="float-right avatar-lg rounded-circle bg-success">
                    <i class="fa fa-check avatar-title font-22 text-white"></i>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-success"><?= $stats['acknowledged'] ?></h3>
                    <p class="text-muted mb-0">Acknowledged</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body">
                <div class="float-right avatar-lg rounded-circle bg-warning">
                    <i class="fa fa-truck avatar-title font-22 text-white"></i>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-warning"><?= $stats['in_progress'] ?></h3>
                    <p class="text-muted mb-0">In Progress</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body">
                <div class="float-right avatar-lg rounded-circle bg-success">
                    <i class="fa fa-flag-checkered avatar-title font-22 text-white"></i>
                </div>
                <div class="overflow-hidden">
                    <h3 class="text-success"><?= $stats['completed'] ?></h3>
                    <p class="text-muted mb-0">Completed</p>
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
                        $('#vendor-po-table').DataTable().ajax.reload();
                        Swal.fire('Success', response.message, 'success');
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
                        Swal.fire('Success', response.message, 'success');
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
.widget-box-one {
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
}

.widget-box-one:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.avatar-lg {
    height: 4rem;
    width: 4rem;
}

.avatar-title {
    align-items: center;
    background-color: #007bff;
    display: flex;
    font-weight: 500;
    height: 100%;
    justify-content: center;
    width: 100%;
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
</style>