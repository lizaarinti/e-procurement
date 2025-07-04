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

                    <button class="btn btn-primary" onclick="createNewRound()">
                        <i class="fas fa-plus"></i> New Round
                    </button>
                    <button class="btn btn-info" onclick="sendMessage()">
                        <i class="fas fa-envelope"></i> Send Message
                    </button>
                </div>
            </div>
        </div>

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

<?php $this->load->view('templates/includes/footer') ?>

<script>
    $(document).ready(function() {
        console.log('Document ready, jQuery loaded:', typeof $);
        console.log('SweetAlert loaded:', typeof Swal);
        console.log('Bootstrap loaded:', typeof $().modal);
        loadMessages();

        // Refresh messages every 30 seconds
        setInterval(loadMessages, 30000);
    });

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
            if (result.isConfirmed) {
                $.post('<?= base_url('tender_negotiation/start/') ?>' + id, function(response) {
                    console.log('Start response:', response);
                    var result = JSON.parse(response);
                    if (result.status) {
                        Swal.fire('Success', result.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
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
            if (result.isConfirmed) {
                $.post('<?= base_url('tender_negotiation/pause/') ?>' + id, function(response) {
                    var result = JSON.parse(response);
                    if (result.status) {
                        Swal.fire('Success', result.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
            }
        });
    }

    function completeNegotiation(id) {
        Swal.fire({
            title: 'Complete Negotiation?',
            text: 'This will mark the negotiation as completed.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, complete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.post('<?= base_url('tender_negotiation/complete/') ?>' + id, function(response) {
                    var result = JSON.parse(response);
                    if (result.status) {
                        Swal.fire('Success', result.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
            }
        });
    }

    function createNewRound() {
        console.log('createNewRound() called');
        console.log('Modal element exists:', $('#createRoundModal').length);
        console.log('Bootstrap modal available:', typeof $('#createRoundModal').modal);
        
        if ($('#createRoundModal').length === 0) {
            alert('Error: Create Round modal not found in DOM');
            return;
        }
        
        try {
            $('#createRoundModal').modal('show');
            console.log('Modal show() called successfully');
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
            if (result.isConfirmed) {
                $.post('<?= base_url('tender_negotiation/start_round/') ?>' + id, function(response) {
                    var result = JSON.parse(response);
                    if (result.status) {
                        Swal.fire('Success', result.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', result.message, 'error');
                    }
                });
            }
        });
    }
</script>

<!-- Include Messaging Modal -->
<?php $this->load->view('admin/negotiation/modals/messaging_modal'); ?>