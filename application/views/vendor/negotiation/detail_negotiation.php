<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendor_negotiation') ?>">My Negotiations</a>
                    </li>
                    <li class="breadcrumb-item active">Negotiation Detail</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-handshake mr-1"></i> <?= $negotiation->negotiation_title ?>
            </h4>
        </div>
    </div>
</div>

<!-- Tab Navigation -->
<div class="row">
    <div class="col-12">
        <ul class="nav nav-tabs" id="negotiationTabs">
            <li class="nav-item">
                <a class="nav-link active" id="overview-tab" href="#" onclick="switchToTab('overview'); return false;">
                    <i class="fe-home"></i> Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="messages-tab" href="#" onclick="showMessagesOutside(); return false;">
                    <i class="fe-message-circle"></i> Messages
                    <?php if ($unread_count > 0): ?>
                        <span class="badge badge-danger"><?= $unread_count ?></span>
                    <?php endif; ?>
                </a>
            </li>
        </ul>
        
        
        <!-- Messages Container Outside Tab System -->
        <div id="messagesContainerOutside" style="display: none;">
            <div class="row mt-3">
                <div class="col-md-8">
                    <!-- All Messages -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fe-message-circle"></i> All Messages
                            </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-sm btn-primary" onclick="loadMessagesOutside()">
                                    <i class="fe-refresh-cw"></i> Refresh
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary ml-1" onclick="hideMessagesOutside()">
                                    <i class="fe-x"></i> Close
                                </button>
                            </div>
                        </div>
                        <div class="card-body" style="height: 500px; overflow-y: auto;" id="allMessagesContainerOutside">
                            <!-- Messages will be loaded here -->
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fe-zap"></i> Quick Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <button type="button" class="btn btn-primary btn-block mb-2" onclick="sendMessage()">
                                <i class="fe-edit"></i> Send Message
                            </button>
                            <button type="button" class="btn btn-warning btn-block mb-2" onclick="sendClarification()">
                                <i class="fe-help-circle"></i> Request Clarification
                            </button>
                            <a href="<?= base_url('vendor_negotiation/response_history/' . $negotiation->id_negotiation) ?>" 
                               class="btn btn-info btn-block mb-2">
                                <i class="fe-clock"></i> Response History
                            </a>
                            <?php if ($unread_count > 0): ?>
                                <button type="button" class="btn btn-success btn-block" onclick="markMessagesRead()">
                                    <i class="fe-eye"></i> Mark All as Read (<?= $unread_count ?>)
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Message Statistics -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fe-bar-chart-2"></i> Message Statistics
                            </h3>
                        </div>
                        <div class="card-body">
                            <div id="messageStatsOutside">
                                <!-- Stats will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="custom-tab-content" id="negotiationTabContent">
    <!-- Overview Tab -->
    <div class="custom-tab-pane" id="overview" style="display: block;">
        <div class="row mt-3">
            <div class="col-md-8">
                <!-- Negotiation Overview -->
                <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-handshake"></i> <?= $negotiation->negotiation_title ?>
                </h3>
                <div class="card-tools">
                    <span class="badge badge-<?= $negotiation->status === 'active' ? 'success' : ($negotiation->status === 'completed' ? 'info' : 'secondary') ?>">
                        <?= ucfirst($negotiation->status) ?>
                    </span>
                    <?php if ($unread_count > 0): ?>
                        <span class="badge badge-danger"><?= $unread_count ?> unread</span>
                    <?php endif; ?>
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
                                <td><?= $negotiation->tender_number ?></td>
                            </tr>
                            <tr>
                                <td><strong>Your Status:</strong></td>
                                <td>
                                    <span class="badge badge-<?= $participant->participation_status === 'accepted' ? 'success' : ($participant->participation_status === 'declined' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($participant->participation_status) ?>
                                    </span>
                                </td>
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
                            <?php if ($participant->initial_rank): ?>
                            <tr>
                                <td ><strong>Your Initial Rank:</strong></td>
                                <td>
                                    <span class="badge badge-info">#<?= $participant->initial_rank ?></span>
                                    <?php if ($participant->initial_score): ?>
                                        (Score: <?= number_format($participant->initial_score, 2) ?>)
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endif; ?>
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
                <?php if ($participant->participation_status === 'invited'): ?>
                    <div class="mt-4">
                        <div class="alert alert-warning">
                            <i class="fe-alert-triangle"></i>
                            You have been invited to participate in this negotiation. Please respond to the invitation.
                        </div>
                        <button class="btn btn-success" onclick="respondInvitation('accept')">
                            <i class="fe-check"></i> Accept Invitation
                        </button>
                        <button class="btn btn-danger" onclick="respondInvitation('decline')">
                            <i class="fe-x"></i> Decline Invitation
                        </button>
                    </div>
                <?php elseif ($participant->participation_status === 'accepted'): ?>
                    <div class="mt-4">
                        <button class="btn btn-primary" onclick="sendMessage()">
                            <i class="fe-mail"></i> Send Message
                        </button>
                        <button class="btn btn-warning" onclick="sendClarification()">
                            <i class="fe-help-circle"></i> Request Clarification
                        </button>
                        <a href="<?= base_url('vendor_negotiation/response_history/' . $negotiation->id_negotiation) ?>" 
                           class="btn btn-info">
                            <i class="fe-clock"></i> Response History
                        </a>
                        <?php if ($unread_count > 0): ?>
                            <button class="btn btn-success" onclick="markMessagesRead()">
                                <i class="fe-eye"></i> Mark Messages as Read
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Negotiation Rounds -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-list"></i> Negotiation Rounds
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
                                            Round <?= $round->round_number ?>: <?= $round->title ?>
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
                                        <?php if ($round->response_status): ?>
                                            <span class="badge badge-<?= $round->response_status === 'submitted' ? 'success' : ($round->response_status === 'draft' ? 'warning' : 'info') ?>">
                                                Response: <?= ucfirst($round->response_status) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-light">No Response</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <p><?= $round->description ?></p>
                                
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('vendor_negotiation/round_detail/' . $round->id_round) ?>" 
                                       class="btn btn-outline-primary">
                                        <i class="fe-eye"></i> View Round
                                    </a>
                                    
                                    <?php if ($round->status === 'active' && $participant->participation_status === 'accepted'): ?>
                                        <?php if (!$round->response_status || $round->response_status === 'draft'): ?>
                                            <a href="<?= base_url('vendor_negotiation/round_detail/' . $round->id_round) ?>" 
                                               class="btn btn-outline-success">
                                                <i class="fe-edit"></i> Submit Response
                                            </a>
                                        <?php elseif ($round->response_status === 'submitted'): ?>
                                            <span class="btn btn-outline-info disabled">
                                                <i class="fe-check"></i> Response Submitted
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($round->response_submitted_at): ?>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fe-clock"></i> Response submitted: 
                                            <?= date('d/m/Y H:i', strtotime($round->response_submitted_at)) ?>
                                        </small>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fe-info"></i>
                        No rounds have been created yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
            </div>

            <div class="col-md-4">
                <!-- Messages -->
                <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-message-circle"></i> Messages
                    <?php if ($unread_count > 0): ?>
                        <span class="badge badge-danger"><?= $unread_count ?></span>
                    <?php endif; ?>
                </h3>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;" id="messagesContainer">
                <!-- Messages will be loaded here -->
            </div>
            <div class="card-footer">
                <button class="btn btn-sm btn-primary btn-block" onclick="showAllMessages()">
                    <i class="fe-mail"></i> View All Messages
                </button>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-bar-chart-2"></i> Your Performance
                </h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="info-box bg-info">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Responses</span>
                                <span class="info-box-number text-white"><?= count(array_filter($rounds, function($r) { return $r->response_status === 'submitted'; })) ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-<?= $participant->initial_rank <= 3 ? 'success' : 'warning' ?>">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Initial Rank</span>
                                <span class="info-box-number text-white"><?= $participant->initial_rank ? '#' . $participant->initial_rank : 'N/A' ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Important Information -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-info"></i> Important Notes
                </h3>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li><i class="fe-clock text-warning"></i> Always submit responses before deadline</li>
                    <li><i class="fe-mail text-info"></i> Check messages regularly for updates</li>
                    <li><i class="fe-help-circle text-primary"></i> Use clarification requests when needed</li>
                    <li><i class="fe-file-text text-success"></i> Provide complete documentation</li>
                </ul>
            </div>
        </div>
        </div>
    </div>
    <!-- End Overview Tab -->
    
</div>

<!-- Respond to Invitation Modal -->
<div class="modal fade" id="respondInvitationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="respondInvitationForm">
                <div class="modal-header">
                    <h4 class="modal-title">Respond to Negotiation Invitation</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    <input type="hidden" name="response" id="invitation_response">
                    
                    <div class="alert" id="invitation_alert">
                        <!-- Alert content will be set by JavaScript -->
                    </div>
                    
                    <div class="form-group">
                        <label>Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="3" 
                                  placeholder="Add any notes or comments about your response..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="invitation_confirm_btn">
                        <!-- Button text and class will be set by JavaScript -->
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Send Message Modal -->
<div class="modal fade" id="sendMessageModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="sendMessageForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Send Message</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    <input type="hidden" name="recipient_type" value="procurement">
                    
                    <div class="form-group">
                        <label>Subject *</label>
                        <input type="text" class="form-control" name="subject" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Message *</label>
                        <textarea class="form-control" name="message" rows="5" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_urgent" id="isUrgent">
                            <label class="form-check-label" for="isUrgent">Mark as urgent</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Attachments (Optional)</label>
                        <input type="file" class="form-control-file" name="attachments[]" multiple>
                        <small class="text-muted">Max 5MB per file</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fe-send"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Ensure jQuery is loaded -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    loadMessages();
    
    // Check for tab parameter in URL
    var urlParams = new URLSearchParams(window.location.search);
    var activeTab = urlParams.get('tab');
    
    if (activeTab === 'messages') {
        showMessagesOutside();
    }
    
    // Refresh messages every 30 seconds
    setInterval(loadMessages, 30000);
});

function switchToTab(tabName) {
    // Remove active class from all tab links
    $('.nav-link').removeClass('active');
    
    if (tabName === 'overview') {
        $('#overview-tab').addClass('active');
        // Hide messages container if visible and show overview
        $('#messagesContainerOutside').hide();
        $('#overview').show();
    }
}

function loadMessages() {
    $.get('<?= base_url('vendor_negotiation/get_messages/' . $negotiation->id_negotiation) ?>', function(response) {
        var result = JSON.parse(response);
        if (result.status) {
            var html = '';
            if (result.messages.length > 0) {
                result.messages.slice(-5).forEach(function(msg) {
                    var urgentClass = msg.is_urgent ? 'border-danger' : '';
                    html += '<div class="card mb-2 ' + urgentClass + '">';
                    html += '<div class="card-body p-2">';
                    html += '<h6 class="card-title mb-1">' + msg.subject;
                    if (msg.is_urgent) {
                        html += ' <span class="badge badge-danger">URGENT</span>';
                    }
                    html += '</h6>';
                    html += '<p class="card-text mb-1">' + msg.message.substring(0, 100);
                    if (msg.message.length > 100) html += '...';
                    html += '</p>';
                    html += '<small class="text-muted">' + msg.sender_name + ' - ' + msg.created_at + '</small>';
                    html += '</div></div>';
                });
            } else {
                html = '<p class="text-muted">No messages yet.</p>';
            }
            $('#messagesContainer').html(html);
        }
    });
}

function respondInvitation(response) {
    $('#invitation_response').val(response);
    
    if (response === 'accept') {
        $('#invitation_alert').removeClass('alert-danger').addClass('alert-success');
        $('#invitation_alert').html('<i class="fe-check-circle"></i> You are accepting this negotiation invitation.');
        $('#invitation_confirm_btn').removeClass('btn-danger').addClass('btn-success');
        $('#invitation_confirm_btn').html('<i class="fe-check"></i> Accept Invitation');
    } else {
        $('#invitation_alert').removeClass('alert-success').addClass('alert-danger');
        $('#invitation_alert').html('<i class="fe-x-circle"></i> You are declining this negotiation invitation.');
        $('#invitation_confirm_btn').removeClass('btn-success').addClass('btn-danger');
        $('#invitation_confirm_btn').html('<i class="fe-x"></i> Decline Invitation');
    }
    
    $('#respondInvitationModal').modal('show');
}

$('#respondInvitationForm').submit(function(e) {
    e.preventDefault();
    
    var formData = $(this).serialize();
    console.log('Submitting form data:', formData);
    
    $.post('<?= base_url('vendor_negotiation/respond_invitation') ?>', formData, function(response) {
        console.log('Response received:', response);
        try {
            var result = JSON.parse(response);
            console.log('Parsed result:', result);
            if (result.status) {
                alert('Success: ' + result.message);
                location.reload();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (e) {
            console.error('JSON Parse error:', e);
            console.log('Raw response:', response);
            alert('Error: Invalid response from server');
        }
        $('#respondInvitationModal').modal('hide');
    }).fail(function(xhr, status, error) {
        console.error('AJAX Error:', error);
        console.log('Status:', status);
        console.log('Response:', xhr.responseText);
        alert('Error: Request failed: ' + error);
    });
});

function sendMessage() {
    $('#sendMessageModal').modal('show');
}

function sendClarification() {
    $('#sendMessageModal').modal('show');
    $('input[name="subject"]').val('Clarification Request');
    $('select[name="message_type"]').val('clarification');
}

$('#sendMessageForm').submit(function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    
    $.ajax({
        url: '<?= base_url('vendor_negotiation/send_message') ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                Swal.fire('Success', result.message, 'success');
                $('#sendMessageModal').modal('hide');
                $('#sendMessageForm')[0].reset();
                loadMessages();
                
                // If messages tab is active, also refresh all messages
                if ($('#messages-tab').hasClass('active')) {
                    loadAllMessages();
                }
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        }
    });
});

function markMessagesRead() {
    $.post('<?= base_url('vendor_negotiation/mark_messages_read/' . $negotiation->id_negotiation) ?>', function(response) {
        var result = JSON.parse(response);
        if (result.status) {
            // Refresh the page to update badge counts
            location.reload();
        }
    });
}


function showAllMessages() {
    showMessagesOutside();
}

function showMessagesOutside() {
    // Hide overview content
    $('#overview').hide();
    
    // Show the messages container outside tab system
    $('#messagesContainerOutside').show();
    
    // Update tab styling
    $('.nav-link').removeClass('active');
    $('#messages-tab').addClass('active');
    
    // Load messages
    loadMessagesOutside();
}

function hideMessagesOutside() {
    $('#messagesContainerOutside').hide();
    
    // Show overview content back
    $('#overview').show();
    
    // Reset tab styling to overview
    $('.nav-link').removeClass('active');
    $('#overview-tab').addClass('active');
}

function loadMessagesOutside() {
    $('#allMessagesContainerOutside').html('<div class="text-center py-4"><i class="fe-loader"></i> Loading all messages...</div>');
    
    $.get('<?= base_url('vendor_negotiation/get_messages/' . $negotiation->id_negotiation) ?>', function(response) {
        try {
            var result = JSON.parse(response);
            if (result.status) {
                var html = '';
                if (result.messages.length > 0) {
                    result.messages.forEach(function(msg) {
                        var urgentClass = msg.is_urgent ? 'border-danger' : '';
                        var senderBadge = msg.sender_type === 'procurement' ? 'badge-primary' : 'badge-info';
                        
                        html += '<div class="card mb-3 ' + urgentClass + '">';
                        html += '<div class="card-header p-3">';
                        html += '<div class="d-flex justify-content-between align-items-center">';
                        html += '<div>';
                        html += '<h6 class="mb-1"><strong>' + msg.subject + '</strong>';
                        if (msg.is_urgent) {
                            html += ' <span class="badge badge-danger">URGENT</span>';
                        }
                        html += '</h6>';
                        html += '<small class="text-muted">';
                        html += '<span class="badge ' + senderBadge + '">' + msg.sender_name + '</span> ';
                        html += msg.created_at;
                        html += '</small>';
                        html += '</div>';
                        html += '<span class="badge badge-secondary">' + msg.message_type + '</span>';
                        html += '</div>';
                        html += '</div>';
                        html += '<div class="card-body p-3">';
                        html += '<p class="mb-0">' + msg.message + '</p>';
                        if (msg.attachments && msg.attachments.length > 0) {
                            html += '<div class="mt-2">';
                            html += '<small class="text-muted"><i class="fe-paperclip"></i> Attachments: ';
                            msg.attachments.forEach(function(attachment, index) {
                                if (index > 0) html += ', ';
                                html += '<a href="<?= base_url('uploads/negotiation/attachments/') ?>' + attachment + '" target="_blank">' + attachment + '</a>';
                            });
                            html += '</small>';
                            html += '</div>';
                        }
                        html += '</div>';
                        html += '</div>';
                    });
                } else {
                    html = '<div class="alert alert-info"><i class="fe-info"></i> No messages yet.</div>';
                }
                $('#allMessagesContainerOutside').html(html);
                
                // Update statistics
                updateMessageStatisticsOutside(result.messages);
            } else {
                $('#allMessagesContainerOutside').html('<div class="alert alert-warning">Failed to load messages: ' + (result.message || 'Unknown error') + '</div>');
            }
        } catch (e) {
            $('#allMessagesContainerOutside').html('<div class="alert alert-danger">Error loading messages.</div>');
        }
    }).fail(function(xhr, status, error) {
        $('#allMessagesContainerOutside').html('<div class="alert alert-danger">Failed to load messages. Please try again.</div>');
    });
}

function updateMessageStatisticsOutside(messages) {
    var totalMessages = messages.length;
    var urgentMessages = messages.filter(msg => msg.is_urgent).length;
    var vendorMessages = messages.filter(msg => msg.sender_type === 'vendor').length;
    var procurementMessages = messages.filter(msg => msg.sender_type === 'procurement').length;
    
    var statsHtml = '';
    statsHtml += '<div class="row text-center">';
    statsHtml += '<div class="col-6"><small class="text-muted">Total</small><br><strong>' + totalMessages + '</strong></div>';
    statsHtml += '<div class="col-6"><small class="text-muted">Urgent</small><br><strong class="text-danger">' + urgentMessages + '</strong></div>';
    statsHtml += '</div>';
    statsHtml += '<hr>';
    statsHtml += '<div class="row text-center">';
    statsHtml += '<div class="col-6"><small class="text-muted">From You</small><br><strong>' + vendorMessages + '</strong></div>';
    statsHtml += '<div class="col-6"><small class="text-muted">From Procurement</small><br><strong>' + procurementMessages + '</strong></div>';
    statsHtml += '</div>';
    
    $('#messageStatsOutside').html(statsHtml);
}
</script>