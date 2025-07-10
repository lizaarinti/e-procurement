<!-- Messaging Modal -->
<div class="modal fade" id="messagingModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fas fa-comments"></i> Negotiation Messages
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Messages Display -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Conversation</h5>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-sm btn-primary" onclick="refreshMessages()">
                                        <i class="fas fa-sync"></i> Refresh
                                    </button>
                                </div>
                            </div>
                            <div class="card-body" style="height: 400px; overflow-y: auto;" id="allMessagesContainer">
                                <!-- Messages will be loaded here -->
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Quick Actions -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <button type="button" class="btn btn-primary btn-block mb-2" onclick="composeMessage()">
                                    <i class="fas fa-edit"></i> Compose Message
                                </button>
                                <button type="button" class="btn btn-warning btn-block mb-2" onclick="sendReminder()">
                                    <i class="fas fa-bell"></i> Send Reminder
                                </button>
                                <button type="button" class="btn btn-info btn-block" onclick="broadcastAnnouncement()">
                                    <i class="fas fa-bullhorn"></i> Broadcast Announcement
                                </button>
                            </div>
                        </div>

                        <!-- Message Statistics -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Message Statistics</h5>
                            </div>
                            <div class="card-body">
                                <div id="messageStats">
                                    <!-- Stats will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Participants Online Status -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Participants</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($participants as $participant): ?>
                                    <div class="media mb-2">
                                        <div class="media-object">
                                            <i class="fas fa-circle text-<?= $participant->participation_status === 'accepted' ? 'success' : 'muted' ?>"></i>
                                        </div>
                                        <div class="media-body ml-2">
                                            <h6 class="mt-0 mb-0"><?= $participant->company_name ?></h6>
                                            <small class="text-muted"><?= ucfirst($participant->participation_status) ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Compose Modal -->
<div class="modal fade" id="quickComposeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="quickComposeForm">
                <div class="modal-header">
                    <h4 class="modal-title">Quick Message</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    
                    <div class="form-group">
                        <label>Recipient</label>
                        <select class="form-control" name="recipient_type" required>
                            <option value="all_participants">All Participants</option>
                            <?php foreach ($participants as $participant): ?>
                                <option value="vendor" data-vendor-id="<?= $participant->id_vendor ?>">
                                    <?= $participant->company_name ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Subject</label>
                        <input type="text" class="form-control" name="subject" required>
                    </div>

                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" name="message" rows="4" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function loadAllMessages() {
    $('#allMessagesContainer').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading messages...</div>');
    
    $.get('<?= base_url('tender_negotiation/get_messages/' . $negotiation->id_negotiation) ?>', function(response) {
        try {
            var result = JSON.parse(response);
            if (result.status) {
            var html = '';
            if (result.messages.length > 0) {
                result.messages.forEach(function(msg) {
                    var urgentClass = msg.is_urgent ? 'border-danger' : '';
                    var senderBadge = msg.sender_type === 'procurement' ? 'badge-primary' : 'badge-info';
                    
                    html += '<div class="card mb-2 ' + urgentClass + '">';
                    html += '<div class="card-header p-2">';
                    html += '<div class="d-flex justify-content-between align-items-center">';
                    html += '<div>';
                    html += '<strong>' + msg.subject + '</strong>';
                    if (msg.is_urgent) {
                        html += ' <span class="badge badge-danger">URGENT</span>';
                    }
                    html += '<br><small class="text-muted">';
                    html += '<span class="badge ' + senderBadge + '">' + msg.sender_name + '</span> ';
                    html += msg.created_at;
                    html += '</small>';
                    html += '</div>';
                    html += '<span class="badge badge-secondary">' + msg.message_type + '</span>';
                    html += '</div>';
                    html += '</div>';
                    html += '<div class="card-body p-2">';
                    html += '<p class="mb-0">' + msg.message + '</p>';
                    if (msg.attachments && msg.attachments.length > 0) {
                        html += '<div class="mt-2">';
                        html += '<small class="text-muted">Attachments: ';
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
                html = '<div class="alert alert-info">No messages yet.</div>';
            }
            $('#allMessagesContainer').html(html);
            
            // Update stats
            updateMessageStats(result.messages);
            } else {
                $('#allMessagesContainer').html('<div class="alert alert-warning">Failed to load messages: ' + (result.message || 'Unknown error') + '</div>');
            }
        } catch (e) {
            console.error('Error parsing messages response:', e);
            $('#allMessagesContainer').html('<div class="alert alert-danger">Error loading messages.</div>');
        }
    }).fail(function(xhr, status, error) {
        console.error('AJAX error:', status, error);
        $('#allMessagesContainer').html('<div class="alert alert-danger">Failed to load messages. Please try again.</div>');
    });
}

function updateMessageStats(messages) {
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
    statsHtml += '<div class="col-6"><small class="text-muted">From Vendors</small><br><strong>' + vendorMessages + '</strong></div>';
    statsHtml += '<div class="col-6"><small class="text-muted">From Procurement</small><br><strong>' + procurementMessages + '</strong></div>';
    statsHtml += '</div>';
    
    $('#messageStats').html(statsHtml);
}

function refreshMessages() {
    loadAllMessages();
}

function composeMessage() {
    $('#quickComposeModal').modal('show');
}

function sendReminder() {
    var message = "This is a reminder regarding the ongoing negotiation. Please check your dashboard for any pending responses or actions required.";
    
    sendQuickMessage("Negotiation Reminder", message, "reminder");
}

function broadcastAnnouncement() {
    Swal.fire({
        title: 'Broadcast Announcement',
        input: 'textarea',
        inputPlaceholder: 'Enter your announcement message...',
        showCancelButton: true,
        confirmButtonText: 'Send Announcement',
        inputValidator: (value) => {
            if (!value) {
                return 'Please enter a message';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            sendQuickMessage("Important Announcement", result.value, "announcement");
        }
    });
}

function sendQuickMessage(subject, message, type) {
    var formData = {
        id_negotiation: '<?= $negotiation->id_negotiation ?>',
        recipient_type: 'all_participants',
        subject: subject,
        message: message,
        message_type: type,
        is_urgent: type === 'reminder'
    };
    
    $.post('<?= base_url('tender_negotiation/send_message') ?>', formData, function(response) {
        var result = JSON.parse(response);
        if (result.status) {
            Swal.fire('Success', 'Message sent successfully', 'success');
            loadAllMessages();
            loadMessages(); // Refresh main messages too
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    });
}

$('#quickComposeForm').submit(function(e) {
    e.preventDefault();
    
    var formData = $(this).serializeArray();
    var recipient = $('select[name="recipient_type"]').find(':selected');
    
    if (recipient.data('vendor-id')) {
        formData.push({name: 'recipient_id', value: recipient.data('vendor-id')});
        formData.find(item => item.name === 'recipient_type').value = 'vendor';
    }
    
    $.post('<?= base_url('tender_negotiation/send_message') ?>', $.param(formData), function(response) {
        var result = JSON.parse(response);
        if (result.status) {
            Swal.fire('Success', result.message, 'success');
            $('#quickComposeModal').modal('hide');
            $('#quickComposeForm')[0].reset();
            loadAllMessages();
            loadMessages();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    });
});
</script>