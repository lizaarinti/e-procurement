<div class="row">
    <!-- Statistics Cards -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $statistics->total_negotiations ?? 0 ?></h3>
                <p>Total Negotiations</p>
            </div>
            <div class="icon">
                <i class="fas fa-handshake"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $statistics->active_negotiations ?? 0 ?></h3>
                <p>Active Negotiations</p>
            </div>
            <div class="icon">
                <i class="fas fa-play-circle"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $statistics->accepted_invitations ?? 0 ?></h3>
                <p>Accepted Invitations</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $statistics->total_responses ?? 0 ?></h3>
                <p>Total Responses</p>
            </div>
            <div class="icon">
                <i class="fas fa-reply"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Negotiations List -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list"></i> My Negotiations
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($negotiations)): ?>
                    <?php foreach ($negotiations as $negotiation): ?>
                        <div class="card mb-3">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="mb-0">
                                            <a href="<?= base_url('vendor_negotiation/detail/' . $negotiation->id_negotiation) ?>">
                                                <?= $negotiation->negotiation_title ?>
                                            </a>
                                        </h5>
                                        <small class="text-muted">
                                            Tender: <?= $negotiation->tender_number ?> - <?= $negotiation->tender_title ?>
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <span class="badge badge-<?= $negotiation->status === 'active' ? 'success' : ($negotiation->status === 'completed' ? 'info' : 'secondary') ?>">
                                            <?= ucfirst($negotiation->status) ?>
                                        </span>
                                        <br>
                                        <span class="badge badge-<?= $negotiation->participation_status === 'accepted' ? 'success' : ($negotiation->participation_status === 'declined' ? 'danger' : 'warning') ?>">
                                            <?= ucfirst($negotiation->participation_status) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> 
                                            <?= date('d/m/Y H:i', strtotime($negotiation->start_date)) ?> - 
                                            <?= date('d/m/Y H:i', strtotime($negotiation->deadline)) ?>
                                        </small>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <small class="text-muted">
                                            <i class="fas fa-reply"></i> <?= $negotiation->total_responses ?> responses
                                            <?php if ($negotiation->initial_rank): ?>
                                                | <i class="fas fa-trophy"></i> Rank #<?= $negotiation->initial_rank ?>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('vendor_negotiation/detail/' . $negotiation->id_negotiation) ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i> View Details
                                        </a>
                                        
                                        <?php if ($negotiation->participation_status === 'invited'): ?>
                                            <button class="btn btn-outline-success" 
                                                    onclick="respondInvitation('<?= $negotiation->id_negotiation ?>', 'accept')">
                                                <i class="fas fa-check"></i> Accept
                                            </button>
                                            <button class="btn btn-outline-danger" 
                                                    onclick="respondInvitation('<?= $negotiation->id_negotiation ?>', 'decline')">
                                                <i class="fas fa-times"></i> Decline
                                            </button>
                                        <?php endif; ?>
                                        
                                        <?php if ($negotiation->participation_status === 'accepted' && $negotiation->status === 'active'): ?>
                                            <a href="<?= base_url('vendor_negotiation/response_history/' . $negotiation->id_negotiation) ?>" 
                                               class="btn btn-outline-info">
                                                <i class="fas fa-history"></i> Response History
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        You haven't been invited to any negotiations yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Recent Messages -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-envelope"></i> Recent Messages
                </h3>
            </div>
            <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                <?php if (!empty($recent_messages)): ?>
                    <?php foreach ($recent_messages as $message): ?>
                        <div class="media mb-3">
                            <div class="media-body">
                                <h6 class="mt-0">
                                    <?= $message->subject ?>
                                    <?php if ($message->is_urgent): ?>
                                        <span class="badge badge-danger">URGENT</span>
                                    <?php endif; ?>
                                </h6>
                                <p class="mb-1"><?= substr($message->message, 0, 100) ?>...</p>
                                <small class="text-muted">
                                    From: <?= $message->sender_name ?> | 
                                    <?= date('d/m/Y H:i', strtotime($message->created_at)) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">No recent messages.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bolt"></i> Quick Actions
                </h3>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-primary btn-block" onclick="refreshNotifications()">
                        <i class="fas fa-bell"></i> Check Notifications
                    </button>
                    <button class="btn btn-info btn-block" onclick="viewActiveNegotiations()">
                        <i class="fas fa-eye"></i> View Active Negotiations
                    </button>
                    <a href="<?= base_url('vendor_quotation') ?>" class="btn btn-secondary btn-block">
                        <i class="fas fa-file-alt"></i> My Quotations
                    </a>
                </div>
            </div>
        </div>
    </div>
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
                    <input type="hidden" name="id_negotiation" id="invitation_negotiation_id">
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

<script>
$(document).ready(function() {
    // Auto-refresh notifications every 5 minutes
    setInterval(refreshNotifications, 300000);
});

function respondInvitation(negotiationId, response) {
    $('#invitation_negotiation_id').val(negotiationId);
    $('#invitation_response').val(response);
    
    if (response === 'accept') {
        $('#invitation_alert').removeClass('alert-danger').addClass('alert-success');
        $('#invitation_alert').html('<i class="fas fa-check-circle"></i> You are accepting this negotiation invitation.');
        $('#invitation_confirm_btn').removeClass('btn-danger').addClass('btn-success');
        $('#invitation_confirm_btn').html('<i class="fas fa-check"></i> Accept Invitation');
    } else {
        $('#invitation_alert').removeClass('alert-success').addClass('alert-danger');
        $('#invitation_alert').html('<i class="fas fa-times-circle"></i> You are declining this negotiation invitation.');
        $('#invitation_confirm_btn').removeClass('btn-success').addClass('btn-danger');
        $('#invitation_confirm_btn').html('<i class="fas fa-times"></i> Decline Invitation');
    }
    
    $('#respondInvitationModal').modal('show');
}

$('#respondInvitationForm').submit(function(e) {
    e.preventDefault();
    
    var formData = $(this).serialize();
    
    $.post('<?= base_url('vendor_negotiation/respond_invitation') ?>', formData, function(response) {
        var result = JSON.parse(response);
        if (result.status) {
            Swal.fire('Success', result.message, 'success').then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error', result.message, 'error');
        }
        $('#respondInvitationModal').modal('hide');
    }).fail(function() {
        Swal.fire('Error', 'Failed to submit response. Please try again.', 'error');
        $('#respondInvitationModal').modal('hide');
    });
});

function refreshNotifications() {
    // Simulate notification refresh
    Swal.fire({
        title: 'Checking for updates...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    setTimeout(() => {
        Swal.close();
        location.reload();
    }, 1500);
}

function viewActiveNegotiations() {
    // Filter and show only active negotiations
    $('.card').each(function() {
        var statusBadge = $(this).find('.badge').first();
        if (statusBadge.hasClass('badge-success')) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
    
    // Add a reset button
    if (!$('#resetFilterBtn').length) {
        $('.card-header').first().append(
            '<button id="resetFilterBtn" class="btn btn-sm btn-outline-secondary float-right ml-2" onclick="resetFilter()">' +
            '<i class="fas fa-undo"></i> Show All' +
            '</button>'
        );
    }
}

function resetFilter() {
    $('.card').show();
    $('#resetFilterBtn').remove();
}
</script>