<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Negotiations</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-handshake mr-1"></i> Negotiation Management
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-3">
                    <i class="fas fa-list"></i> List of Negotiations
                </h5>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary btn-sm" onclick="refreshTable()">
                        <i class="fas fa-sync"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="negotiationTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th width="100">Actions</th>
                                <th>Negotiation ID</th>
                                <th>Title</th>
                                <th>Tender Number</th>
                                <th>Tender Title</th>
                                <th>Status</th>
                                <th>Round Progress</th>
                                <th>Participants</th>
                                <th>Start Date</th>
                                <th>Deadline</th>
                                <th>Initiated By</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Start Negotiation Modal -->
<div class="modal fade" id="startNegotiationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Start Negotiation</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to start this negotiation?</p>
                <p class="text-muted">This will notify all participants and activate the first round.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="confirmStartBtn">Start Negotiation</button>
            </div>
        </div>
    </div>
</div>

<!-- Pause Negotiation Modal -->
<div class="modal fade" id="pauseNegotiationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pause Negotiation</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to pause this negotiation?</p>
                <p class="text-muted">This will temporarily halt the negotiation process.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmPauseBtn">Pause Negotiation</button>
            </div>
        </div>
    </div>
</div>

<!-- Complete Negotiation Modal -->
<div class="modal fade" id="completeNegotiationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="completeNegotiationForm">
                <div class="modal-header">
                    <h4 class="modal-title">Complete Negotiation</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Summary</label>
                        <textarea class="form-control" name="summary" rows="4" placeholder="Enter completion summary..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Complete Negotiation</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#negotiationTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '<?= base_url('tender_negotiation/ajax_list') ?>',
                type: 'POST'
            },
            columns: [{
                    data: 0,
                    orderable: false,
                    searchable: false
                }, // Row Number
                {
                    data: 1,
                    orderable: false,
                    searchable: false
                }, // Actions
                {
                    data: 2
                }, // Negotiation ID
                {
                    data: 3
                }, // Title
                {
                    data: 4
                }, // Tender Number
                {
                    data: 5
                }, // Tender Title
                {
                    data: 6
                }, // Status
                {
                    data: 7
                }, // Round Progress
                {
                    data: 8
                }, // Participants
                {
                    data: 9
                }, // Start Date
                {
                    data: 10
                }, // Deadline
                {
                    data: 11
                } // Initiated By
            ],
            order: [
                [10, 'desc']
            ],
            pageLength: 25,
            responsive: true,
            language: {
                processing: "Loading negotiations...",
                emptyTable: "No negotiations found"
            }
        });

        window.refreshTable = function() {
            table.ajax.reload();
        };

        // Global variables for modals
        var currentNegotiationId = null;

        // Start negotiation
        window.startNegotiation = function(id) {
            currentNegotiationId = id;
            $('#startNegotiationModal').modal('show');
        };

        $('#confirmStartBtn').click(function() {
            if (currentNegotiationId) {
                $.post('<?= base_url('tender_negotiation/start/') ?>' + currentNegotiationId, function(response) {
                    try {
                        var result = JSON.parse(response);
                        if (result.status) {
                            Swal.fire('Success', result.message, 'success');
                            table.ajax.reload();
                        } else {
                            Swal.fire('Error', result.message, 'error');
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                        console.log('Raw response:', response);
                        Swal.fire('Error', 'Failed to process server response', 'error');
                    }
                    $('#startNegotiationModal').modal('hide');
                }).fail(function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.log('Response:', xhr.responseText);
                    Swal.fire('Error', 'Failed to start negotiation: ' + error, 'error');
                    $('#startNegotiationModal').modal('hide');
                });
            }
        });

        // Pause negotiation
        window.pauseNegotiation = function(id) {
            currentNegotiationId = id;
            $('#pauseNegotiationModal').modal('show');
        };

        $('#confirmPauseBtn').click(function() {
            if (currentNegotiationId) {
                $.post('<?= base_url('tender_negotiation/pause/') ?>' + currentNegotiationId, function(response) {
                    var result = JSON.parse(response);
                    if (result.status) {
                        Swal.fire('Success', result.message, 'success');
                        table.ajax.reload();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                    $('#pauseNegotiationModal').modal('hide');
                });
            }
        });

        // Complete negotiation
        window.completeNegotiation = function(id) {
            currentNegotiationId = id;
            $('#completeNegotiationModal').modal('show');
        };

        $('#completeNegotiationForm').submit(function(e) {
            e.preventDefault();

            if (currentNegotiationId) {
                var formData = $(this).serialize();

                $.post('<?= base_url('tender_negotiation/complete/') ?>' + currentNegotiationId, formData, function(response) {
                    var result = JSON.parse(response);
                    if (result.status) {
                        Swal.fire('Success', result.message, 'success');
                        table.ajax.reload();
                        $('#completeNegotiationModal').modal('hide');
                        $('#completeNegotiationForm')[0].reset();
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
            }
        });
    });
</script>