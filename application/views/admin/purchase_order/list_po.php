<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Purchase Orders</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fa fa-shopping-cart mr-1"></i> Purchase Order Management
            </h4>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body d-flex align-items-center">
                <div class="widget-content flex-fill">
                    <h3 class="text-primary mb-1"><?= $stats['total'] ?></h3>
                    <p class="text-muted mb-0 small">Total POs</p>
                </div>
                <div class="widget-icon">
                    <div class="avatar-lg rounded-circle bg-primary d-flex align-items-center justify-content-center">
                        <i class="fa fa-shopping-cart font-22 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body d-flex align-items-center">
                <div class="widget-content flex-fill">
                    <h3 class="text-warning mb-1"><?= $stats['pending_approval'] ?></h3>
                    <p class="text-muted mb-0 small">Pending Approval</p>
                </div>
                <div class="widget-icon">
                    <div class="avatar-lg rounded-circle bg-warning d-flex align-items-center justify-content-center">
                        <i class="fa fa-clock font-22 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body d-flex align-items-center">
                <div class="widget-content flex-fill">
                    <h3 class="text-success mb-1"><?= $stats['approved'] ?></h3>
                    <p class="text-muted mb-0 small">Approved</p>
                </div>
                <div class="widget-icon">
                    <div class="avatar-lg rounded-circle bg-success d-flex align-items-center justify-content-center">
                        <i class="fa fa-check font-22 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body d-flex align-items-center">
                <div class="widget-content flex-fill">
                    <h3 class="text-info mb-1"><?= $stats['in_progress'] ?></h3>
                    <p class="text-muted mb-0 small">In Progress</p>
                </div>
                <div class="widget-icon">
                    <div class="avatar-lg rounded-circle bg-info d-flex align-items-center justify-content-center">
                        <i class="fa fa-truck font-22 text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2">
        <div class="card widget-box-one">
            <div class="card-body d-flex align-items-center">
                <div class="widget-content flex-fill">
                    <h3 class="text-purple mb-1"><?= $stats['completed'] ?></h3>
                    <p class="text-muted mb-0 small">Completed</p>
                </div>
                <div class="widget-icon">
                    <div class="avatar-lg rounded-circle bg-purple d-flex align-items-center justify-content-center">
                        <i class="fa fa-flag-checkered font-22 text-white"></i>
                    </div>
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
                    <i class="fa fa-filter"></i> Filter & Search
                </button>
                
                <div class="collapse" id="filterSection">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Status</label>
                            <select class="form-control" id="filter_status">
                                <option value="">All Status</option>
                                <option value="draft">Draft</option>
                                <option value="pending_approval">Pending Approval</option>
                                <option value="approved">Approved</option>
                                <option value="sent_to_vendor">Sent to Vendor</option>
                                <option value="acknowledged">Acknowledged</option>
                                <option value="in_progress">In Progress</option>
                                <option value="delivered">Delivered</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Date From</label>
                            <input type="date" class="form-control" id="filter_date_from">
                        </div>
                        <div class="col-md-3">
                            <label>Date To</label>
                            <input type="date" class="form-control" id="filter_date_to">
                        </div>
                        <div class="col-md-3">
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
                <table id="po-table" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Actions</th>
                            <th>Status</th>
                            <th>PO Number</th>
                            <th>PO Date</th>
                            <th>Vendor</th>
                            <th>Tender</th>
                            <th>Amount</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update PO Status</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="updateStatusForm">
                <div class="modal-body">
                    <input type="hidden" id="update_po_id">
                    <div class="form-group">
                        <label>New Status</label>
                        <select class="form-control" id="new_status" required>
                            <option value="">Select Status</option>
                            <option value="pending_approval">Send for Approval</option>
                            <option value="approved">Approve</option>
                            <option value="sent_to_vendor">Send to Vendor</option>
                            <option value="cancelled">Cancel</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea class="form-control" id="status_notes" rows="3" placeholder="Optional notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#po-table').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 25,
        ajax: {
            url: '<?= base_url('purchase_order/ajax_list') ?>',
            type: 'POST',
            data: function(d) {
                d.status = $('#filter_status').val();
                d.date_from = $('#filter_date_from').val();
                d.date_to = $('#filter_date_to').val();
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
            { data: 6, orderable: true, searchable: true },
            { data: 7, orderable: true, searchable: false, className: 'text-right' },
            { data: 8, orderable: true, searchable: true }
        ],
        order: [[4, 'desc']], // Order by PO Date
        language: {
            processing: 'Loading PO data...',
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
        $('#filter_date_from').val('');
        $('#filter_date_to').val('');
        table.ajax.reload();
    });

    // Update Status Form
    $('#updateStatusForm').on('submit', function(e) {
        e.preventDefault();
        
        var poId = $('#update_po_id').val();
        var newStatus = $('#new_status').val();
        var notes = $('#status_notes').val();

        $.ajax({
            url: '<?= base_url('purchase_order/update_status/') ?>' + poId,
            type: 'POST',
            data: {
                status: newStatus,
                notes: notes
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#updateStatusModal').modal('hide');
                    table.ajax.reload();
                    Swal.fire('Success', response.message, 'success');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to update status', 'error');
            }
        });
    });
});

// Global functions for DataTable actions
function sendToApproval(poId) {
    $('#update_po_id').val(poId);
    $('#new_status').val('pending_approval');
    $('#updateStatusModal').modal('show');
}

function sendToVendor(poId) {
    Swal.fire({
        title: 'Send PO to Vendor?',
        text: 'This will notify the vendor about the Purchase Order',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Send it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('purchase_order/update_status/') ?>' + poId,
                type: 'POST',
                data: {
                    status: 'sent_to_vendor',
                    notes: 'PO sent to vendor via email'
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#po-table').DataTable().ajax.reload();
                        Swal.fire('Success', 'PO sent to vendor successfully', 'success');
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to send PO to vendor', 'error');
                }
            });
        }
    });
}

function createPOFromQuotation(quotationId) {
    Swal.fire({
        title: 'Create Purchase Order?',
        text: 'This will generate a PO from the winning quotation',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, Create PO!'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Creating PO...',
                allowOutsideClick: false,
                showConfirmButton: false,
                onOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '<?= base_url('purchase_order/create_from_quotation/') ?>' + quotationId,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            showCancelButton: true,
                            confirmButtonText: 'View PO',
                            cancelButtonText: 'Stay Here'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '<?= base_url('purchase_order/detail/') ?>' + response.po_id;
                            } else {
                                $('#po-table').DataTable().ajax.reload();
                            }
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire('Error', 'Failed to create Purchase Order', 'error');
                }
            });
        }
    });
}
</script>

<style>
.widget-box-one {
    border-left: 4px solid #007bff !important;
    transition: all 0.3s ease !important;
    min-height: 100px !important;
    margin-bottom: 1rem !important;
}

.widget-box-one:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1) !important;
}

/* Border colors for different widgets */
.row .col-md-2:nth-child(1) .widget-box-one { border-left-color: #007bff !important; }
.row .col-md-2:nth-child(2) .widget-box-one { border-left-color: #ffc107 !important; }
.row .col-md-2:nth-child(3) .widget-box-one { border-left-color: #28a745 !important; }
.row .col-md-2:nth-child(4) .widget-box-one { border-left-color: #17a2b8 !important; }
.row .col-md-2:nth-child(5) .widget-box-one { border-left-color: #6f42c1 !important; }

.widget-box-one .card-body {
    padding: 1.25rem !important;
    min-height: 80px !important;
}

.widget-content h3 {
    font-size: 1.75rem !important;
    font-weight: 700 !important;
    margin-bottom: 0.25rem !important;
    line-height: 1.2 !important;
}

.widget-content p {
    font-size: 0.8rem !important;
    margin-bottom: 0 !important;
    line-height: 1.2 !important;
    font-weight: 500 !important;
}

.widget-icon .avatar-lg {
    height: 3.5rem !important;
    width: 3.5rem !important;
    flex-shrink: 0 !important;
}

/* Custom colors */
.text-purple { color: #6f42c1 !important; }
.bg-purple { background-color: #6f42c1 !important; }

#po-table th {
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
</style>