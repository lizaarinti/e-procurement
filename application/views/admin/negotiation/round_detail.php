<style>
/* Button Animation Effects */
.btn-hover-effect {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 123, 255, 0.3);
    transition: all 0.3s ease;
}

.btn-click-effect {
    transform: scale(0.95);
    transition: transform 0.1s ease;
}

/* Enhanced Send Message Button */
[data-target="#sendMessageModal"] {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

[data-target="#sendMessageModal"]:before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

[data-target="#sendMessageModal"]:hover:before {
    width: 300px;
    height: 300px;
}

/* Pulse animation for urgent messages */
.btn-primary.urgent-pulse {
    animation: urgentPulse 1.5s infinite;
}

@keyframes urgentPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
    }
}
</style>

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
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('tender_negotiation/detail/' . $round->id_negotiation) ?>">Detail</a>
                    </li>
                    <li class="breadcrumb-item active">Round <?= $round->round_number ?></li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-circle mr-1"></i> Round <?= $round->round_number ?>: <?= $round->title ?>
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Round Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Round Information
                </h5>
                <div class="card-tools">
                    <span class="badge badge-<?= $round->status === 'active' ? 'success' : ($round->status === 'completed' ? 'info' : 'secondary') ?>">
                        <?= ucfirst($round->status) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Round Type:</strong></td>
                                <td><?= ucwords(str_replace('_', ' ', $round->round_type)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Start Date:</strong></td>
                                <td><?= date('d/m/Y H:i', strtotime($round->start_date)) ?></td>
                            </tr>
                            <tr>
                                <td><strong>Deadline:</strong></td>
                                <td class="<?= strtotime($round->deadline) < time() ? 'text-danger' : '' ?>">
                                    <?= date('d/m/Y H:i', strtotime($round->deadline)) ?>
                                    <?php if (strtotime($round->deadline) < time() && $round->status === 'active'): ?>
                                        <i class="fas fa-exclamation-triangle text-danger" title="Deadline passed"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Created By:</strong></td>
                                <td><?= $round->created_by_name ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Negotiation:</strong></td>
                                <td>
                                    <a href="<?= base_url('tender_negotiation/detail/' . $round->id_negotiation) ?>">
                                        <?= $round->negotiation_title ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tender:</strong></td>
                                <td>
                                    <a href="<?= base_url('admin_tender/detail/' . $round->id_tender) ?>">
                                        <?= $round->tender_number ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Parameters:</strong></td>
                                <td>
                                    <?php
                                    $params = json_decode($round->parameters, true);
                                    echo $params ? implode(', ', $params) : 'All parameters';
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>End Date:</strong></td>
                                <td><?= $round->end_date ? date('d/m/Y H:i', strtotime($round->end_date)) : 'Not completed' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($round->description): ?>
                    <div class="mt-3">
                        <strong>Description:</strong>
                        <p class="text-muted"><?= nl2br($round->description) ?></p>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="mt-4">
                    <?php if ($round->status === 'draft'): ?>
                        <button class="btn btn-success" onclick="startRound('<?= $round->id_round ?>')">
                            <i class="fas fa-play"></i> Start Round
                        </button>
                    <?php endif; ?>

                    <?php if ($round->status === 'active'): ?>
                        <button class="btn btn-warning" onclick="completeRound('<?= $round->id_round ?>')">
                            <i class="fas fa-check"></i> Complete Round
                        </button>
                        <button class="btn btn-info" onclick="extendDeadline('<?= $round->id_round ?>')">
                            <i class="fas fa-calendar-plus"></i> Extend Deadline
                        </button>
                    <?php endif; ?>

                    <button class="btn btn-primary" data-toggle="modal" data-target="#sendMessageModal">
                        <i class="fas fa-envelope"></i> Send Message
                    </button>
                    <button class="btn btn-secondary" onclick="exportRoundData()">
                        <i class="fas fa-download"></i> Export Data
                    </button>
                </div>
            </div>
        </div>

        <!-- Vendor Responses -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-reply"></i> Vendor Responses
                    <span class="badge badge-info"><?= count($responses) ?> responses</span>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" onclick="refreshResponses()">
                        <i class="fas fa-sync"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($responses)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped" id="responsesTable">
                            <thead>
                                <tr>
                                    <th>Vendor</th>
                                    <th>Status</th>
                                    <th>Original Price</th>
                                    <th>Revised Price</th>
                                    <th>Price Change</th>
                                    <th>Delivery</th>
                                    <th>Warranty</th>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($responses as $response): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $response->company_name ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $response->status === 'submitted' ? 'success' : ($response->status === 'under_review' ? 'warning' : ($response->status === 'accepted' ? 'info' : 'secondary')) ?>">
                                                <?= ucfirst($response->status) ?>
                                            </span>
                                        </td>
                                        <td>Rp <?= number_format($response->original_price) ?></td>
                                        <td>
                                            <strong>Rp <?= number_format($response->revised_total_price) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($response->price_change_percentage): ?>
                                                <span class="badge badge-<?= $response->price_change_percentage < 0 ? 'success' : 'danger' ?>">
                                                    <?= $response->price_change_percentage > 0 ? '+' : '' ?><?= number_format($response->price_change_percentage, 2) ?>%
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $response->delivery_days ?> days
                                            <?php if ($response->original_delivery && $response->delivery_days != $response->original_delivery): ?>
                                                <br><small class="text-muted">(was <?= $response->original_delivery ?>)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $response->warranty_months ?> months
                                            <?php if ($response->original_warranty && $response->warranty_months != $response->original_warranty): ?>
                                                <br><small class="text-muted">(was <?= $response->original_warranty ?>)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $response->submitted_at ? date('d/m/Y H:i', strtotime($response->submitted_at)) : 'Not submitted' ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-info" onclick="viewResponse('<?= $response->id_response ?>')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($response->status === 'submitted'): ?>
                                                    <button class="btn btn-outline-success" onclick="reviewResponse('<?= $response->id_response ?>', 'accepted')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="reviewResponse('<?= $response->id_response ?>', 'rejected')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        No responses have been submitted yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Round Statistics -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Round Statistics
                </h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="info-box bg-info">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Total Responses</span>
                                <span class="info-box-number text-white"><?= $statistics->total_responses ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-success">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Submitted</span>
                                <span class="info-box-number text-white"><?= $statistics->submitted_responses ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-warning">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Under Review</span>
                                <span class="info-box-number text-white"><?= $statistics->under_review ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-primary">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Accepted</span>
                                <span class="info-box-number text-white"><?= $statistics->accepted_responses ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($statistics->total_responses > 0): ?>
                    <hr>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Best Price:</strong></td>
                            <td>Rp <?= number_format($statistics->min_price) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Highest Price:</strong></td>
                            <td>Rp <?= number_format($statistics->max_price) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Average Price:</strong></td>
                            <td>Rp <?= number_format($statistics->avg_revised_price) ?></td>
                        </tr>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Price Comparison -->
        <?php if (!empty($comparison)): ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale"></i> Price Comparison
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="priceComparisonChart" style="height: 300px;"></canvas>
                </div>
            </div>
        <?php endif; ?>

        <!-- Round Messages -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-comments"></i> Round Messages
                </h3>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;" id="roundMessagesContainer">
                <!-- Messages will be loaded here -->
            </div>
            <div class="card-footer">
                <button class="btn btn-sm btn-primary btn-block" data-toggle="modal" data-target="#sendMessageModal">
                    <i class="fas fa-envelope"></i> Send Message
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Response Detail Modal -->
<div class="modal fade" id="responseDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Response Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="responseDetailContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Review Response Modal -->
<div class="modal fade" id="reviewResponseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="reviewResponseForm">
                <div class="modal-header">
                    <h4 class="modal-title">Review Response</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_response" id="review_response_id">
                    <input type="hidden" name="status" id="review_status">

                    <div class="alert" id="review_alert">
                        <!-- Alert content will be set by JavaScript -->
                    </div>

                    <div class="form-group">
                        <label>Review Notes</label>
                        <textarea class="form-control" name="review_notes" rows="4"
                            placeholder="Add your review comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="review_confirm_btn">
                        <!-- Button text and class will be set by JavaScript -->
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#responsesTable').DataTable({
            responsive: true,
            pageLength: 10,
            order: [
                [7, 'desc']
            ], // Sort by submitted date
            language: {
                emptyTable: "No responses submitted yet"
            }
        });

        loadRoundMessages();
        <?php if (!empty($comparison)): ?>
            loadPriceComparisonChart();
        <?php endif; ?>

        // Refresh messages every 30 seconds
        setInterval(loadRoundMessages, 30000);
    });

    function loadRoundMessages() {
        $('#roundMessagesContainer').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading messages...</div>');
        
        $.get('<?= base_url('tender_negotiation/get_round_messages/' . $round->id_round) ?>', function(response) {
            try {
                var result = JSON.parse(response);
                if (result.status && result.messages) {
                    var html = '';
                    if (result.messages.length > 0) {
                        result.messages.forEach(function(msg) {
                            var urgentClass = msg.is_urgent ? 'border-warning' : '';
                            var typeIcon = getMessageTypeIcon(msg.message_type);
                            var senderBadge = msg.sender_type === 'procurement' ? 'badge-primary' : 'badge-info';
                            
                            html += '<div class="card mb-2 ' + urgentClass + '">';
                            html += '  <div class="card-body p-2">';
                            html += '    <div class="d-flex justify-content-between align-items-start">';
                            html += '      <div class="flex-grow-1">';
                            html += '        <h6 class="mb-1">';
                            html += '          <i class="' + typeIcon + '"></i> ';
                            html += '          <strong>' + msg.subject + '</strong>';
                            if (msg.is_urgent) {
                                html += ' <span class="badge badge-warning badge-sm">Urgent</span>';
                            }
                            html += '        </h6>';
                            html += '        <p class="mb-1 text-muted small">' + msg.message + '</p>';
                            html += '        <div class="d-flex justify-content-between align-items-center">';
                            html += '          <small class="text-muted">';
                            html += '            <span class="badge ' + senderBadge + '">' + msg.sender_name + '</span> ';
                            html += '            ' + msg.created_at;
                            html += '          </small>';
                            if (msg.attachments && msg.attachments.length > 0) {
                                html += '          <small><i class="fas fa-paperclip"></i> ' + msg.attachments.length + ' file(s)</small>';
                            }
                            html += '        </div>';
                            html += '      </div>';
                            html += '    </div>';
                            html += '  </div>';
                            html += '</div>';
                        });
                    } else {
                        html = '<div class="text-center text-muted py-3">';
                        html += '  <i class="fas fa-comments fa-2x mb-2"></i><br>';
                        html += '  No messages in this round yet.';
                        html += '</div>';
                    }
                    $('#roundMessagesContainer').html(html);
                } else {
                    $('#roundMessagesContainer').html('<div class="alert alert-warning">Failed to load messages.</div>');
                }
            } catch (e) {
                console.error('Error parsing messages response:', e);
                $('#roundMessagesContainer').html('<div class="alert alert-danger">Error loading messages.</div>');
            }
        }).fail(function() {
            $('#roundMessagesContainer').html('<div class="alert alert-danger">Failed to load messages.</div>');
        });
    }
    
    function getMessageTypeIcon(type) {
        switch(type) {
            case 'general': return 'fas fa-comment';
            case 'clarification': return 'fas fa-question-circle';
            case 'announcement': return 'fas fa-bullhorn';
            case 'reminder': return 'fas fa-bell';
            case 'instruction': return 'fas fa-list-ul';
            case 'response_submitted': return 'fas fa-paper-plane';
            case 'response_reviewed': return 'fas fa-check-circle';
            case 'participation_response': return 'fas fa-handshake';
            default: return 'fas fa-envelope';
        }
    }

    function loadPriceComparisonChart() {
        var comparisonData = <?= json_encode($comparison) ?>;

        var ctx = document.getElementById('priceComparisonChart').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: comparisonData.map(item => item.company_name),
                datasets: [{
                    label: 'Original Price',
                    data: comparisonData.map(item => item.original_price),
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }, {
                    label: 'Revised Price',
                    data: comparisonData.map(item => item.revised_total_price),
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Price Comparison by Vendor'
                    },
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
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

    function completeRound(id) {
        Swal.fire({
            title: 'Complete Round?',
            text: 'This will mark the round as completed and move to the next phase.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, complete it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/complete_round/') ?>' + id,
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
                        Swal.fire('Error', 'Failed to complete round: ' + error, 'error');
                    }
                });
            }
        });
    }

    function extendDeadline(id) {
        Swal.fire({
            title: 'Extend Deadline',
            html: '<input type="datetime-local" id="new_deadline" class="swal2-input" value="<?= date('Y-m-d\TH:i', strtotime($round->deadline . ' +7 days')) ?>">',
            focusConfirm: false,
            preConfirm: () => {
                return document.getElementById('new_deadline').value;
            }
        }).then((result) => {
            if ((result.value || result.isConfirmed) && result.value) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/extend_deadline/') ?>' + id,
                    type: 'POST',
                    data: { new_deadline: result.value },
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
                        Swal.fire('Error', 'Failed to extend deadline: ' + error, 'error');
                    }
                });
            }
        });
    }

    function viewResponse(id) {
        $('#responseDetailModal').modal('show');
        $('#responseDetailContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');

        // Load response details
        $.get('<?= base_url('tender_negotiation/get_response_detail/') ?>' + id, function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                $('#responseDetailContent').html(result.html);
            } else {
                $('#responseDetailContent').html('<div class="alert alert-danger">Failed to load response details.</div>');
            }
        });
    }

    function reviewResponse(id, status) {
        $('#review_response_id').val(id);
        $('#review_status').val(status);

        if (status === 'accepted') {
            $('#review_alert').removeClass('alert-danger').addClass('alert-success');
            $('#review_alert').html('<i class="fas fa-check-circle"></i> You are accepting this response.');
            $('#review_confirm_btn').removeClass('btn-danger').addClass('btn-success');
            $('#review_confirm_btn').html('<i class="fas fa-check"></i> Accept Response');
        } else {
            $('#review_alert').removeClass('alert-success').addClass('alert-danger');
            $('#review_alert').html('<i class="fas fa-times-circle"></i> You are rejecting this response.');
            $('#review_confirm_btn').removeClass('btn-success').addClass('btn-danger');
            $('#review_confirm_btn').html('<i class="fas fa-times"></i> Reject Response');
        }

        $('#reviewResponseModal').modal('show');
    }

    $('#reviewResponseForm').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.post('<?= base_url('tender_negotiation/review_response') ?>', formData, function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                Swal.fire('Success', result.message, 'success').then(() => {
                    $('#reviewResponseModal').modal('hide');
                    location.reload();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        });
    });

    function sendRoundMessage() {
        
        Swal.fire({
            title: 'Send Round Message',
            html: `
                <div class="form-group text-left">
                    <label for="swal-recipient">Send to:</label>
                    <select id="swal-recipient" class="swal2-select form-control">
                        <option value="all_participants">All Participants</option>
                        <?php foreach ($responses as $response): ?>
                            <option value="<?= $response->id_vendor ?>"><?= $response->company_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group text-left">
                    <label for="swal-subject">Subject:</label>
                    <input type="text" id="swal-subject" class="swal2-input form-control" placeholder="Enter message subject">
                </div>
                <div class="form-group text-left">
                    <label for="swal-message">Message:</label>
                    <textarea id="swal-message" class="swal2-textarea form-control" placeholder="Enter your message" rows="4"></textarea>
                </div>
            `,
            width: '600px',
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Send Message',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const recipient = document.getElementById('swal-recipient').value;
                const subject = document.getElementById('swal-subject').value.trim();
                const message = document.getElementById('swal-message').value.trim();
                
                if (!subject) {
                    Swal.showValidationMessage('Please enter a subject');
                    return false;
                }
                
                if (!message) {
                    Swal.showValidationMessage('Please enter a message');
                    return false;
                }
                
                return {
                    recipient: recipient,
                    subject: subject,
                    message: message
                }
            }
        }).then((result) => {
            if (result.value && (result.isConfirmed !== false)) {
                var formData = {
                    id_negotiation: '<?= $round->id_negotiation ?>',
                    id_round: '<?= $round->id_round ?>',
                    recipient_type: result.value.recipient === 'all_participants' ? 'all_participants' : 'vendor',
                    recipient_id: result.value.recipient === 'all_participants' ? null : result.value.recipient,
                    subject: result.value.subject,
                    message: result.value.message,
                    message_type: 'general'
                };

                $.post('<?= base_url('tender_negotiation/send_message') ?>', formData)
                    .done(function(response) {
                        try {
                            var result = JSON.parse(response);
                            if (result.status) {
                                Swal.fire('Success', 'Message sent successfully', 'success');
                                loadRoundMessages();
                            } else {
                                Swal.fire('Error', result.message || 'Failed to send message', 'error');
                            }
                        } catch (e) {
                            Swal.fire('Error', 'Invalid response from server', 'error');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        if (status === 'abort') {
                            Swal.fire('Warning', 'Request was cancelled. Please try again.', 'warning');
                        } else if (status === 'timeout') {
                            Swal.fire('Error', 'Request timed out. Please check your connection and try again.', 'error');
                        } else {
                            Swal.fire('Error', 'Failed to send message. Please try again.', 'error');
                        }
                    });
            }
        });
    }

    function refreshResponses() {
        location.reload();
    }

    function exportRoundData() {
        window.location.href = '<?= base_url('tender_negotiation/export_round_data/' . $round->id_round) ?>';
    }
    
    // Function for modal compatibility
    function loadMessages() {
        loadRoundMessages();
    }
    
    // Add loading effect to send message buttons
    $(document).ready(function() {
        // Add hover effect to send message buttons
        $('[data-target="#sendMessageModal"]').hover(
            function() {
                $(this).addClass('btn-hover-effect');
            },
            function() {
                $(this).removeClass('btn-hover-effect');
            }
        );
        
        // Add click animation
        $('[data-target="#sendMessageModal"]').on('click', function() {
            $(this).addClass('btn-click-effect');
            setTimeout(() => {
                $(this).removeClass('btn-click-effect');
            }, 200);
        });
    });
</script>

<!-- Send Message Modal -->
<?php $this->load->view('admin/negotiation/modals/send_message_modal') ?>