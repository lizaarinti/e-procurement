<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('tender_negotiation') ?>">Negotiations</a>
                    </li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-handshake mr-1"></i> <?= $negotiation->negotiation_title ?>
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Negotiation Overview -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Negotiation Overview
                </h5>
                <div class="card-tools">
                    <span class="badge badge-<?= $negotiation->status === 'active' ? 'success' : ($negotiation->status === 'completed' ? 'info' : 'secondary') ?>">
                        <?= ucfirst($negotiation->status) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Negotiation ID:</strong></td>
                                <td><?= $negotiation->id_negotiation ?></td>
                            </tr>
                            <tr>
                                <td><strong>Tender:</strong></td>
                                <td>
                                    <a href="<?= base_url('admin_tender/detail/' . $negotiation->id_tender) ?>">
                                        <?= $negotiation->tender_number ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Type:</strong></td>
                                <td><?= ucwords(str_replace('_', ' ', $negotiation->negotiation_type)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Current Round:</strong></td>
                                <td><?= $negotiation->current_round ?> / <?= $negotiation->max_rounds ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Start Date:</strong></td>
                                <td><?= date('d/m/Y H:i', strtotime($negotiation->start_date)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Deadline:</strong></td>
                                <td><?= date('d/m/Y H:i', strtotime($negotiation->deadline)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Initiated By:</strong></td>
                                <td><?= $negotiation->initiated_by_name ?></td>
                            </tr>
                            <tr>
                                <td><strong>Parameters:</strong></td>
                                <td>
                                    <?php
                                    $params = json_decode($negotiation->negotiation_parameters, true);
                                    echo $params ? implode(', ', $params) : 'All';
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($negotiation->description): ?>
                    <div class="mt-3">
                        <strong>Description:</strong>
                        <p class="text-muted"><?= nl2br($negotiation->description) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="mt-4">
                    <?php if ($negotiation->status === 'initiated'): ?>
                        <button class="btn btn-success" onclick="startNegotiation('<?= $negotiation->id_negotiation ?>')">
                            <i class="fas fa-play"></i> Start Negotiation
                        </button>
                    <?php endif; ?>

                    <?php if (in_array($negotiation->status, ['active', 'paused'])): ?>
                        <button class="btn btn-warning" onclick="pauseNegotiation('<?= $negotiation->id_negotiation ?>')">
                            <i class="fas fa-pause"></i> Pause
                        </button>
                        <button class="btn btn-success" onclick="completeNegotiation('<?= $negotiation->id_negotiation ?>')">
                            <i class="fas fa-check"></i> Complete
                        </button>
                    <?php endif; ?>

                    <?php if ($negotiation->status === 'completed' && (!isset($winner) || !$winner)): ?>
                        <button class="btn btn-success" onclick="setWinner('<?= $negotiation->id_negotiation ?>')">
                            <i class="fas fa-trophy"></i> Set Winner
                        </button>
                    <?php endif; ?>

                    <button class="btn btn-primary" onclick="createNewRound()">
                        <i class="fas fa-plus"></i> New Round
                    </button>
                    <button class="btn btn-info" onclick="sendMessage()">
                        <i class="fas fa-envelope"></i> Send Message
                    </button>
                </div>
            </div>
        </div>

        <!-- Document Management Section -->
        <?php if (isset($winner) && $winner): ?>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-file-alt"></i> Document Management
                </h3>
                <div class="card-tools">
                    <button class="btn btn-primary btn-sm" onclick="openDocumentModal()">
                        <i class="fas fa-upload"></i> Send Document
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div id="documentsContainer">
                    <!-- Documents will be loaded here -->
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Winner Information -->
        <?php if (isset($winner) && $winner): ?>
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h3 class="card-title mb-0">
                    <i class="fas fa-trophy"></i> Negotiation Winner
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Winner:</strong></td>
                                <td><?= $winner->company_name ?></td>
                            </tr>
                            <tr>
                                <td><strong>Quotation Value:</strong></td>
                                <td><strong>Rp <?= number_format($winner->total_price) ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Delivery Days:</strong></td>
                                <td><?= $winner->delivery_days ?> days</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Warranty:</strong></td>
                                <td><?= $winner->warranty_months ?> months</td>
                            </tr>
                            <tr>
                                <td><strong>Set as Winner:</strong></td>
                                <td><?= date('d/m/Y H:i', strtotime($winner->awarded_at)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td><span class="badge badge-success">Winner</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="mt-3">
                    <div class="alert alert-success">
                        <i class="fas fa-trophy"></i> This quotation has been marked as the winner of the negotiation.
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Negotiation Rounds -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list"></i> Negotiation Rounds
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($rounds)): ?>
                    <?php foreach ($rounds as $round): ?>
                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-0">
                                            <a href="<?= base_url('tender_negotiation/round_detail/' . $round->id_round) ?>">
                                                Round <?= $round->round_number ?>: <?= $round->title ?>
                                            </a>
                                        </h5>
                                        <small class="text-muted">
                                            <?= date('d/m/Y H:i', strtotime($round->start_date)) ?> -
                                            <?= date('d/m/Y H:i', strtotime($round->deadline)) ?>
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <span class="badge badge-<?= $round->status === 'active' ? 'success' : ($round->status === 'completed' ? 'info' : 'secondary') ?>">
                                            <?= ucfirst($round->status) ?>
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            <?= $round->submitted_responses ?>/<?= $round->total_responses ?> responses
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <p><?= $round->description ?></p>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('tender_negotiation/round_detail/' . $round->id_round) ?>"
                                        class="btn btn-outline-primary">
                                        <i class="fas fa-eye"></i> View Details
                                    </a>
                                    <?php if ($round->status === 'draft'): ?>
                                        <button class="btn btn-outline-success" onclick="startRound('<?= $round->id_round ?>')">
                                            <i class="fas fa-play"></i> Start Round
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        No rounds created yet. Click "New Round" to create the first round.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Statistics -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Statistics
                </h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="info-box bg-info">
                            <div class="info-box-content">
                                <span class="info-box-text">Participants</span>
                                <span class="info-box-number"><?= $statistics['active_participants'] ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-success">
                            <div class="info-box-content">
                                <span class="info-box-text">Responses</span>
                                <span class="info-box-number"><?= $statistics['submitted_responses'] ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Participants -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i> Participants
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($participants)): ?>
                    <?php foreach ($participants as $participant): ?>
                        <div class="media mb-3">
                            <div class="media-body">
                                <h6 class="mt-0"><?= $participant->company_name ?></h6>
                                <small class="text-muted">
                                    Status:
                                    <span class="badge badge-<?= $participant->participation_status === 'accepted' ? 'success' : ($participant->participation_status === 'declined' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($participant->participation_status) ?>
                                    </span>
                                    <?php if ($participant->initial_rank): ?>
                                        | Rank: #<?= $participant->initial_rank ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No participants yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-comments"></i> Recent Messages
                </h3>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;" id="messagesContainer">
                <!-- Messages will be loaded here -->
            </div>
            <div class="card-footer">
                <button class="btn btn-sm btn-primary btn-block" onclick="showMessaging()">
                    <i class="fas fa-envelope"></i> View All Messages
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modals -->
<?php $this->load->view('admin/negotiation/modals/create_round_modal') ?>
<?php $this->load->view('admin/negotiation/modals/send_message_modal') ?>
<?php $this->load->view('admin/negotiation/modals/messaging_modal') ?>

<script>
    $(document).ready(function() {
        loadMessages();
        <?php if (isset($winner) && $winner): ?>
        loadDocuments();
        <?php endif; ?>

        // Refresh messages every 30 seconds
        setInterval(loadMessages, 30000);
        
        // Initialize Create Round Form Handler
        initializeCreateRoundForm();
    });
    
    function initializeCreateRoundForm() {
        console.log('Initializing Create Round Form Handler');
        
        // Check if form exists
        if ($('#createRoundForm').length > 0) {
            console.log('Create Round Form found, binding events');
            
            // Unbind any existing handlers first
            $('#createRoundForm').off('submit');
            $('#createRoundSubmitBtn').off('click');
            
            // Handle submit button click
            $('#createRoundSubmitBtn').on('click', function(e) {
                console.log('Create Round Submit button clicked');
                e.preventDefault();
                e.stopPropagation();
                
                // Get form and validate
                var form = $('#createRoundForm')[0];
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return false;
                }
                
                // Get form data
                var formData = $('#createRoundForm').serialize();
                console.log('Form data to submit:', formData);
                
                // Show loading
                Swal.fire({
                    title: 'Creating Round...',
                    text: 'Please wait while we create the new round',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit via AJAX
                $.ajax({
                    url: '<?= base_url('tender_negotiation/create_round') ?>',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        console.log('Create Round AJAX Success:', response);
                        Swal.close();
                        
                        if (response && response.status) {
                            Swal.fire('Success', response.message, 'success').then((result) => {
                                if (result.value === true || result.isConfirmed) {
                                    $('#createRoundModal').modal('hide');
                                    $('#createRoundForm')[0].reset();
                                    location.reload();
                                }
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Unknown error', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Create Round AJAX Error:', xhr, status, error);
                        console.log('Response Text:', xhr.responseText);
                        Swal.close();
                        Swal.fire('Error', 'Failed to create round: ' + error, 'error');
                    }
                });
                
                return false;
            });
            
            // Also bind form submit as backup
            $('#createRoundForm').on('submit', function(e) {
                console.log('Create Round Form submit triggered');
                e.preventDefault();
                $('#createRoundSubmitBtn').trigger('click');
                return false;
            });
            
        } else {
            console.error('Create Round Form not found in DOM!');
            // Retry after a short delay
            setTimeout(function() {
                if ($('#createRoundForm').length > 0) {
                    console.log('Create Round Form found on retry, binding events');
                    initializeCreateRoundForm();
                }
            }, 500);
        }
    }

    function loadMessages() {
        $.get('<?= base_url('tender_negotiation/get_messages/' . $negotiation->id_negotiation) ?>', function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                var html = '';
                if (result.messages.length > 0) {
                    result.messages.slice(-5).forEach(function(msg) {
                        html += '<div class="media mb-2">';
                        html += '<div class="media-body">';
                        html += '<h6 class="mt-0 mb-1">' + msg.sender_name + '</h6>';
                        html += '<p class="mb-1">' + msg.subject + '</p>';
                        html += '<small class="text-muted">' + msg.created_at + '</small>';
                        html += '</div></div>';
                    });
                } else {
                    html = '<p class="text-muted">No messages yet.</p>';
                }
                $('#messagesContainer').html(html);
            }
        });
    }

    function startNegotiation(id) {
        console.log('startNegotiation called with ID:', id);
        console.log('Swal available:', typeof Swal);
        
        if (typeof Swal === 'undefined') {
            alert('SweetAlert not loaded. Starting negotiation...');
            $.post('<?= base_url('tender_negotiation/start/') ?>' + id, function(response) {
                console.log('Start response:', response);
                try {
                    var result = JSON.parse(response);
                    if (result.status) {
                        alert('Success: ' + result.message);
                        location.reload();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (e) {
                    console.error('Parse error:', e);
                    alert('Error: Invalid response');
                }
            }).fail(function(xhr, status, error) {
                console.error('AJAX Error:', error);
                alert('Request failed: ' + error);
            });
            return;
        }
        
        Swal.fire({
            title: 'Start Negotiation?',
            text: 'This will notify all participants and activate the first round.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, start it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                // Show enhanced loading animation
                Swal.fire({
                    title: '🚀 Starting Negotiation...',
                    html: `
                        <div class="start-loading-content">
                            <div class="start-spinner">
                                <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;"></div>
                            </div>
                            <div class="start-steps">
                                <div class="step active" id="start-step1">
                                    <i class="fa fa-play-circle text-primary"></i> Activating Negotiation
                                </div>
                                <div class="step" id="start-step2">
                                    <i class="fa fa-envelope"></i> Sending Invitations
                                </div>
                                <div class="step" id="start-step3">
                                    <i class="fa fa-users"></i> Notifying Participants
                                </div>
                            </div>
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                                     style="width: 33%" id="start-progress"></div>
                            </div>
                            <small class="text-muted mt-2 d-block" id="start-status">
                                Activating negotiation process...
                            </small>
                        </div>
                    `,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false
                });
                
                // Animate steps
                setTimeout(() => {
                    $('#start-step2').addClass('active');
                    $('#start-progress').css('width', '66%');
                    $('#start-status').text('Sending invitation emails to vendors...');
                }, 800);
                
                setTimeout(() => {
                    $('#start-step3').addClass('active');
                    $('#start-progress').css('width', '100%');
                    $('#start-status').text('Notifying all participants...');
                }, 1600);
                
                $.ajax({
                    url: '<?= base_url('tender_negotiation/start/') ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        setTimeout(() => {
                            if (response && response.status) {
                                Swal.fire({
                                    title: '🎯 Negotiation Started!',
                                    text: 'All participants have been notified and can now participate.',
                                    icon: 'success',
                                    confirmButtonText: 'Continue',
                                    showClass: {
                                        popup: 'animate__animated animate__bounceIn'
                                    }
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', response.message || 'Unknown error', 'error');
                            }
                        }, 400);
                    },
                    error: function(xhr, status, error) {
                        setTimeout(() => {
                            Swal.fire('Error', 'Failed to start negotiation: ' + error, 'error');
                        }, 400);
                    }
                });
            }
        });
    }

    function pauseNegotiation(id) {
        Swal.fire({
            title: 'Pause Negotiation?',
            text: 'This will temporarily halt the negotiation process.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, pause it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/pause/') ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.status) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Unknown error', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to pause negotiation: ' + error, 'error');
                    }
                });
            }
        });
    }

    function completeNegotiation(id) {
        Swal.fire({
            title: 'Complete Negotiation?',
            text: 'This will mark the negotiation as completed and send email notifications to all vendors.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, complete it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                // Show enhanced loading animation
                Swal.fire({
                    title: '🏁 Completing Negotiation...',
                    html: `
                        <div class="completion-loading-content">
                            <div class="completion-spinner">
                                <div class="spinner-border text-success mb-3" style="width: 3rem; height: 3rem;"></div>
                            </div>
                            <div class="completion-steps">
                                <div class="step active" id="complete-step1">
                                    <i class="fa fa-check-circle text-success"></i> Finalizing Results
                                </div>
                                <div class="step" id="complete-step2">
                                    <i class="fa fa-envelope"></i> Sending Email Notifications
                                </div>
                                <div class="step" id="complete-step3">
                                    <i class="fa fa-database"></i> Updating Records
                                </div>
                            </div>
                            <div class="progress mt-3" style="height: 8px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                     style="width: 33%" id="complete-progress"></div>
                            </div>
                            <small class="text-muted mt-2 d-block" id="complete-status">
                                Finalizing negotiation results...
                            </small>
                        </div>
                    `,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false
                });
                
                // Animate steps
                setTimeout(() => {
                    $('#complete-step2').addClass('active');
                    $('#complete-progress').css('width', '66%');
                    $('#complete-status').text('Sending email notifications to vendors...');
                }, 1000);
                
                setTimeout(() => {
                    $('#complete-step3').addClass('active');
                    $('#complete-progress').css('width', '100%');
                    $('#complete-status').text('Updating database records...');
                }, 2000);
                
                $.ajax({
                    url: '<?= base_url('tender_negotiation/complete/') ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        setTimeout(() => {
                            if (response && response.status) {
                                Swal.fire({
                                    title: '🎉 Negotiation Completed!',
                                    text: 'All vendors have been notified of the results.',
                                    icon: 'success',
                                    confirmButtonText: 'Continue',
                                    showClass: {
                                        popup: 'animate__animated animate__bounceIn'
                                    }
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', response.message || 'Unknown error', 'error');
                            }
                        }, 500);
                    },
                    error: function(xhr, status, error) {
                        setTimeout(() => {
                            Swal.fire('Error', 'Failed to complete negotiation: ' + error, 'error');
                        }, 500);
                    }
                });
            }
        });
    }

    function createNewRound() {
        console.log('createNewRound() called');
        console.log('jQuery available:', typeof $);
        console.log('Modal element exists:', $('#createRoundModal').length);
        console.log('Bootstrap modal available:', typeof $('#createRoundModal').modal);
        console.log('Form element exists:', $('#createRoundForm').length);
        
        if ($('#createRoundModal').length === 0) {
            alert('Error: Create Round modal not found in DOM');
            return;
        }
        
        if ($('#createRoundForm').length === 0) {
            alert('Error: Create Round form not found in modal');
            return;
        }
        
        try {
            // Clear any previous form data
            $('#createRoundForm')[0].reset();
            
            // Show the modal
            $('#createRoundModal').modal('show');
            console.log('Modal show() called successfully');
            
            // After modal is shown, reinitialize form handlers and focus
            $('#createRoundModal').on('shown.bs.modal', function() {
                console.log('Modal is now visible, reinitializing form handlers');
                
                // Reinitialize form handlers
                initializeCreateRoundForm();
                
                // Focus on first input
                $('#createRoundForm input[name="title"]').focus();
            });
            
        } catch (e) {
            console.error('Error opening modal:', e);
            alert('Error opening modal: ' + e.message);
        }
    }

    function sendMessage() {
        console.log('sendMessage() called');
        console.log('Send Message modal exists:', $('#sendMessageModal').length);
        
        if ($('#sendMessageModal').length === 0) {
            alert('Error: Send Message modal not found in DOM');
            return;
        }
        
        try {
            $('#sendMessageModal').modal('show');
            console.log('Send Message modal opened successfully');
        } catch (e) {
            console.error('Error opening send message modal:', e);
            alert('Error opening send message modal: ' + e.message);
        }
    }

    function showMessaging() {
        console.log('showMessaging() called');
        console.log('Messaging modal exists:', $('#messagingModal').length);
        
        if ($('#messagingModal').length === 0) {
            alert('Error: Messaging modal not found in DOM');
            return;
        }
        
        try {
            $('#messagingModal').modal('show');
            console.log('Messaging modal opened successfully');
            // Small delay to ensure modal is visible before loading
            setTimeout(function() {
                loadAllMessages();
            }, 300);
        } catch (e) {
            console.error('Error opening messaging modal:', e);
            alert('Error opening messaging modal: ' + e.message);
        }
    }

    function startRound(id) {
        Swal.fire({
            title: 'Start Round?',
            text: 'This will notify participants and activate the round.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, start it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/start_round/') ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.status) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Unknown error', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to start round: ' + error, 'error');
                    }
                });
            }
        });
    }

    function setWinner(id) {
        $('#setWinnerModal').modal('show');
        // No need to load data via AJAX, already loaded in PHP
    }

    function loadParticipantsData(id_negotiation) {
        // Load fresh participants data with best responses
        var url = '<?= base_url('tender_negotiation/get_participants_summary/') ?>' + id_negotiation;
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            xhrFields: {
                withCredentials: true
            },
            success: function(response) {
                if (response.status) {
                    updateParticipantsList(response.participants);
                } else {
                    $('#participantsList').html('<tr><td colspan="6" class="text-center text-danger">Error: ' + response.message + '</td></tr>');
                }
            },
            error: function(xhr, status, error) {
                if (xhr.status === 307 || xhr.status === 302) {
                    $('#participantsList').html('<tr><td colspan="6" class="text-center text-danger">Session expired. Please refresh the page.</td></tr>');
                } else {
                    $('#participantsList').html('<tr><td colspan="6" class="text-center text-danger">Failed to load data: ' + error + '</td></tr>');
                }
            }
        });
    }

    function updateParticipantsList(participants) {
        var tbody = $('#participantsList');
        tbody.empty();
        
        if (participants && participants.length > 0) {
            participants.forEach(function(participant) {
                var finalPrice = participant.best_price || participant.original_price || 0;
                var change = 0;
                if (participant.original_price > 0 && finalPrice > 0) {
                    change = ((finalPrice - participant.original_price) / participant.original_price) * 100;
                }
                
                var deliveryDays = participant.best_delivery_days || participant.original_delivery_days;
                var warrantyMonths = participant.best_warranty_months || participant.original_warranty_months;
                
                var row = `
                <tr>
                    <td class="text-center">
                        <input type="radio" name="id_quotation" value="${participant.id_quotation}" 
                               data-vendor="${participant.company_name}"
                               data-price="${finalPrice}">
                    </td>
                    <td>
                        <strong>${participant.company_name}</strong><br>
                        <small class="text-muted">Rank: ${participant.rank || participant.initial_rank || 'N/A'}</small>
                    </td>
                    <td>
                        <strong>Rp ${finalPrice.toLocaleString()}</strong><br>
                        ${participant.original_price > 0 ? `
                            <small class="text-muted">
                                Original: Rp ${participant.original_price.toLocaleString()}
                                ${change != 0 ? (change > 0 ? `<span class="badge badge-danger">+${change.toFixed(1)}%</span>` : `<span class="badge badge-success">${change.toFixed(1)}%</span>`) : ''}
                            </small>
                        ` : ''}
                    </td>
                    <td>${deliveryDays ? deliveryDays + ' days' : '-'}</td>
                    <td>${warrantyMonths ? warrantyMonths + ' months' : '-'}</td>
                    <td>
                        ${participant.best_round_number ? `Round ${participant.best_round_number}` : '<span class="text-muted">Original</span>'}
                    </td>
                </tr>`;
                tbody.append(row);
            });
        } else {
            tbody.append('<tr><td colspan="6" class="text-center text-muted">No participants data available</td></tr>');
        }
    }

    // Document Management Functions
    function openDocumentModal() {
        $('#uploadDocumentModal').modal('show');
    }

    function loadDocuments() {
        $.get('<?= base_url('tender_negotiation/get_documents/' . $negotiation->id_negotiation) ?>', function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                displayDocuments(result.documents);
            }
        });
    }

    function displayDocuments(documents) {
        // Clear existing content first
        $('#documentsContainer').empty();
        
        var html = '';
        
        if (documents && documents.length > 0) {
            html += '<div class="table-responsive">';
            html += '<table class="table table-bordered table-striped">';
            html += '<thead class="thead-dark">';
            html += '<tr>';
            html += '<th style="color: white;">Document Type</th>';
            html += '<th style="color: white;">Document Number</th>';
            html += '<th style="color: white;">Subject</th>';
            html += '<th style="color: white;">Sent Date</th>';
            html += '<th style="color: white;">Status</th>';
            html += '<th style="color: white;">Actions</th>';
            html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
            
            documents.forEach(function(doc) {
                
                var statusClass = {
                    'draft': 'secondary',
                    'sent': 'primary', 
                    'acknowledged': 'info',
                    'completed': 'success'
                };
                
                var documentTypeClass = {
                    'PO': 'success',
                    'BAST': 'warning', 
                    'NPP': 'info'
                };
                
                var attachments = JSON.parse(doc.attachments || '[]');
                var fileName = attachments.length > 0 ? attachments[0].original_name : 'No file';
                
                html += '<tr>';
                html += '<td><span class="badge badge-' + (documentTypeClass[doc.message_type] || 'secondary') + '">' + doc.message_type + '</span></td>';
                html += '<td>' + (doc.document_number || '-') + '</td>';
                html += '<td>' + doc.subject + '</td>';
                html += '<td>' + formatDate(doc.created_at) + '</td>';
                html += '<td><span class="badge badge-' + (statusClass[doc.document_status] || 'secondary') + '">' + doc.document_status + '</span></td>';
                html += '<td>';
                html += '<button class="btn btn-sm btn-primary" onclick="downloadDocument(\'' + doc.id_message + '\')" title="Download">';
                html += '<i class="fas fa-download"></i>';
                html += '</button>';
                html += '</td>';
                html += '</tr>';
            });
            
            html += '</tbody>';
            html += '</table>';
            html += '</div>';
        } else {
            html = '<div class="alert alert-info">';
            html += '<i class="fas fa-info-circle"></i> ';
            html += 'No documents sent yet. Click "Send Document" to upload PO, BAST, or NPP.';
            html += '</div>';
        }
        
        $('#documentsContainer').html(html);
    }

    function downloadDocument(messageId) {
        window.open('<?= base_url('tender_negotiation/download_document/') ?>' + messageId, '_blank');
    }

    function formatDate(dateString) {
        var date = new Date(dateString);
        return date.toLocaleDateString('id-ID') + ' ' + date.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit'});
    }

    $(document).ready(function() {
        console.log('Document ready, jQuery loaded:', typeof $);
        console.log('SweetAlert loaded:', typeof Swal);
        console.log('Bootstrap loaded:', typeof $().modal);
        
        // Initialize send message modal functionality
        $('#recipientType').on('change', function() {
            var type = $(this).val();
            console.log('Recipient type changed to:', type);
            
            if (type === 'vendor') {
                $('#specificVendorGroup').show();
                $('#recipientId').prop('required', true);
            } else {
                $('#specificVendorGroup').hide();
                $('#recipientId').prop('required', false).val('');
            }
        });
        
        // Handle form submission
        $('#sendMessageForm').on('submit', function(e) {
            e.preventDefault();
            console.log('Form submitted');
            
            var formData = new FormData(this);
            var $btn = $('#sendMessageBtn');
            var $btnText = $btn.find('.btn-text');
            var $btnLoading = $btn.find('.btn-loading');
            
            // Show loading state
            $btn.prop('disabled', true);
            $btnText.addClass('d-none');
            $btnLoading.removeClass('d-none');
            
            // Send AJAX request
            $.ajax({
                url: '<?= base_url('tender_negotiation/send_message') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    console.log('Response:', response);
                    
                    if (response && response.status) {
                        // Success
                        $('#sendMessageModal').modal('hide');
                        
                        // Reset form
                        $('#sendMessageForm')[0].reset();
                        $('#specificVendorGroup').hide();
                        
                        // Reset button
                        $btn.prop('disabled', false);
                        $btnText.removeClass('d-none');
                        $btnLoading.addClass('d-none');
                        
                        // Show success message
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message || 'Message sent successfully!',
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else {
                            alert('Success: ' + (response.message || 'Message sent successfully!'));
                        }
                        
                        // Reload messages
                        loadMessages();
                    } else {
                        // Error
                        $btn.prop('disabled', false);
                        $btnText.removeClass('d-none');
                        $btnLoading.addClass('d-none');
                        
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Failed to send message'
                            });
                        } else {
                            alert('Error: ' + (response.message || 'Failed to send message'));
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.error('XHR Response Text:', xhr.responseText);
                    
                    // Reset button
                    $btn.prop('disabled', false);
                    $btnText.removeClass('d-none');
                    $btnLoading.addClass('d-none');
                    
                    var errorMessage = 'Failed to send message. Please try again.';
                    if (status === 'timeout') {
                        errorMessage = 'Request timed out. Please try again.';
                    } else if (xhr.status === 0) {
                        errorMessage = 'Network error. Please check your connection.';
                    }
                    
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage
                        });
                    } else {
                        alert('Error: ' + errorMessage);
                    }
                }
            });
            
            return false;
        });
        
        // Modal events
        $('#sendMessageModal').on('shown.bs.modal', function() {
            console.log('Send message modal shown');
            $('#recipientType').trigger('change');
        });
        
        $('#sendMessageModal').on('hidden.bs.modal', function() {
            // Reset form and button state
            $('#sendMessageForm')[0].reset();
            $('#specificVendorGroup').hide();
            var $btn = $('#sendMessageBtn');
            $btn.prop('disabled', false);
            $btn.find('.btn-text').removeClass('d-none');
            $btn.find('.btn-loading').addClass('d-none');
        });
        
        loadMessages();
        // Refresh messages every 30 seconds
        setInterval(loadMessages, 30000);
    });

    // Global function untuk toggle vendor dropdown
    function toggleVendorDropdown() {
        var recipientType = document.getElementById('recipientType');
        var vendorGroup = document.getElementById('specificVendorGroup');
        var vendorSelect = document.getElementById('recipientId');
        
        console.log('toggleVendorDropdown called, value:', recipientType.value);
        
        if (recipientType.value === 'vendor') {
            vendorGroup.style.display = 'block';
            vendorSelect.setAttribute('required', 'required');
            console.log('Vendor dropdown shown');
        } else {
            vendorGroup.style.display = 'none';
            vendorSelect.removeAttribute('required');
            vendorSelect.value = '';
            console.log('Vendor dropdown hidden');
        }
    }
</script>

<\!-- Include Messaging Modal -->
<?php $this->load->view("admin/negotiation/modals/messaging_modal"); ?>

<\!-- Create Round Modal included above -->

<\!-- Include Set Winner Modal -->
<?php $this->load->view("admin/negotiation/modals/set_winner_modal"); ?>

<\!-- Include Upload Document Modal -->
<?php if (isset($winner) && $winner): ?>
<?php $this->load->view("admin/negotiation/modals/upload_document_modal"); ?>
<?php endif; ?>
