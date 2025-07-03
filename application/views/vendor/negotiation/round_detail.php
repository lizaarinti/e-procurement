<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendor_negotiation') ?>">My Negotiations</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendor_negotiation/detail/' . $round->id_negotiation) ?>">Negotiation Detail</a>
                    </li>
                    <li class="breadcrumb-item active">Round <?= $round->round_number ?></li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-rotate-cw mr-1"></i> Round <?= $round->round_number ?>: <?= $round->title ?>
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Round Information -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-rotate-cw"></i> Round <?= $round->round_number ?>: <?= $round->title ?>
                </h3>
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
                                    <?php if (strtotime($round->deadline) < time()): ?>
                                        <i class="fe-alert-triangle text-danger"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Negotiation:</strong></td>
                                <td><?= $round->negotiation_title ?></td>
                            </tr>
                            <tr>
                                <td><strong>Tender:</strong></td>
                                <td><?= $round->tender_number ?></td>
                            </tr>
                            <tr>
                                <td><strong>Parameters:</strong></td>
                                <td>
                                    <?php 
                                    $params = json_decode($round->parameters, true);
                                    echo $params ? implode(', ', $params) : 'All';
                                    ?>
                                </td>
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
            </div>
        </div>

        <!-- Response Form -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-edit"></i> Your Response
                    <?php if ($vendor_response): ?>
                        <span class="badge badge-<?= $vendor_response->status === 'submitted' ? 'success' : ($vendor_response->status === 'draft' ? 'warning' : 'info') ?>">
                            <?= ucfirst($vendor_response->status) ?>
                        </span>
                    <?php endif; ?>
                </h3>
            </div>
            <div class="card-body">
                <?php if ($round->status === 'active' && $participant->participation_status === 'accepted'): ?>
                    <?php if (!$vendor_response || $vendor_response->status === 'draft'): ?>
                        <form id="responseForm" enctype="multipart/form-data">
                            <input type="hidden" name="id_round" value="<?= $round->id_round ?>">
                            <input type="hidden" name="id_negotiation" value="<?= $round->id_negotiation ?>">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Response Type</label>
                                        <select class="form-control" name="response_type">
                                            <option value="quote_revision">Quote Revision</option>
                                            <option value="clarification_response">Clarification Response</option>
                                            <option value="final_offer">Final Offer</option>
                                            <option value="withdrawal">Withdrawal</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Currency</label>
                                        <select class="form-control" name="currency">
                                            <option value="IDR">Indonesian Rupiah (IDR)</option>
                                            <option value="USD">US Dollar (USD)</option>
                                            <option value="EUR">Euro (EUR)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Revised Total Price *</label>
                                        <input type="number" class="form-control" name="revised_total_price" 
                                               value="<?= $vendor_response->revised_total_price ?? ($original_quotation->total_price ?? '') ?>" 
                                               step="0.01" required>
                                        <?php if ($original_quotation): ?>
                                            <small class="text-muted">
                                                Original: Rp <?= number_format($original_quotation->total_price) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Delivery Days</label>
                                        <input type="number" class="form-control" name="delivery_days" 
                                               value="<?= $vendor_response->delivery_days ?? ($original_quotation->delivery_days ?? '') ?>">
                                        <?php if ($original_quotation): ?>
                                            <small class="text-muted">
                                                Original: <?= $original_quotation->delivery_days ?> days
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Warranty (Months)</label>
                                        <input type="number" class="form-control" name="warranty_months" 
                                               value="<?= $vendor_response->warranty_months ?? ($original_quotation->warranty_months ?? '') ?>">
                                        <?php if ($original_quotation): ?>
                                            <small class="text-muted">
                                                Original: <?= $original_quotation->warranty_months ?> months
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Payment Terms</label>
                                <textarea class="form-control" name="payment_terms" rows="2" 
                                          placeholder="Specify your payment terms..."><?= $vendor_response->payment_terms ?? '' ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Technical Notes</label>
                                <textarea class="form-control" name="technical_notes" rows="3" 
                                          placeholder="Any technical considerations or improvements..."><?= $vendor_response->technical_notes ?? '' ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Specification Changes (JSON format)</label>
                                <textarea class="form-control" name="specification_changes" rows="3" 
                                          placeholder='{"item1": "change description", "item2": "change description"}'><?= $vendor_response->specification_changes ?? '' ?></textarea>
                                <small class="text-muted">Leave empty if no specification changes</small>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Revised Financial Proposal</label>
                                        <input type="file" class="form-control-file" name="revised_financial_proposal" 
                                               accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <small class="text-muted">PDF, DOC, XLS formats only</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Revised Technical Proposal</label>
                                        <input type="file" class="form-control-file" name="revised_technical_proposal" 
                                               accept=".pdf,.doc,.docx">
                                        <small class="text-muted">PDF, DOC formats only</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Supporting Documents</label>
                                        <input type="file" class="form-control-file" name="supporting_documents[]" multiple 
                                               accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <small class="text-muted">Multiple files allowed</small>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="submit_final" value="1" id="submitFinal">
                                    <label class="form-check-label" for="submitFinal">
                                        <strong>Submit as final response</strong>
                                        <br><small class="text-muted">Check this to submit your response. You can save as draft first if needed.</small>
                                    </label>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success" name="action" value="save">
                                    <i class="fas fa-save"></i> Save Response
                                </button>
                                <a href="<?= base_url('vendor_negotiation/detail/' . $round->id_negotiation) ?>" 
                                   class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- Display submitted response -->
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            You have already submitted your response for this round.
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Revised Price:</strong><br>
                                Rp <?= number_format($vendor_response->revised_total_price) ?>
                                <?php if ($original_quotation): ?>
                                    <br><small class="text-muted">
                                        Original: Rp <?= number_format($original_quotation->total_price) ?>
                                        <?php 
                                        $change = (($vendor_response->revised_total_price - $original_quotation->total_price) / $original_quotation->total_price) * 100;
                                        ?>
                                        <span class="<?= $change < 0 ? 'text-success' : 'text-danger' ?>">
                                            (<?= $change > 0 ? '+' : '' ?><?= number_format($change, 2) ?>%)
                                        </span>
                                    </small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-4">
                                <strong>Delivery:</strong><br>
                                <?= $vendor_response->delivery_days ?> days
                            </div>
                            <div class="col-md-4">
                                <strong>Warranty:</strong><br>
                                <?= $vendor_response->warranty_months ?> months
                            </div>
                        </div>

                        <?php if ($vendor_response->payment_terms): ?>
                            <div class="mt-3">
                                <strong>Payment Terms:</strong>
                                <p><?= nl2br($vendor_response->payment_terms) ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($vendor_response->technical_notes): ?>
                            <div class="mt-3">
                                <strong>Technical Notes:</strong>
                                <p><?= nl2br($vendor_response->technical_notes) ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-clock"></i> Submitted: 
                                <?= date('d/m/Y H:i', strtotime($vendor_response->submitted_at)) ?>
                            </small>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?php if ($round->status !== 'active'): ?>
                            This round is not currently active.
                        <?php else: ?>
                            You need to accept the negotiation invitation to submit responses.
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Original Quotation Reference -->
        <?php if ($original_quotation): ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i> Original Quotation
                    </h3>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Total Price:</strong></td>
                            <td>Rp <?= number_format($original_quotation->total_price) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Delivery:</strong></td>
                            <td><?= $original_quotation->delivery_days ?> days</td>
                        </tr>
                        <tr>
                            <td><strong>Warranty:</strong></td>
                            <td><?= $original_quotation->warranty_months ?> months</td>
                        </tr>
                        <tr>
                            <td><strong>Submitted:</strong></td>
                            <td><?= date('d/m/Y', strtotime($original_quotation->submitted_at)) ?></td>
                        </tr>
                    </table>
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
                <!-- Round-specific messages will be loaded here -->
            </div>
            <div class="card-footer">
                <button class="btn btn-sm btn-primary btn-block" onclick="sendRoundMessage()">
                    <i class="fas fa-envelope"></i> Send Message
                </button>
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
                <button class="btn btn-warning btn-block mb-2" onclick="requestClarification()">
                    <i class="fas fa-question-circle"></i> Request Clarification
                </button>
                <a href="<?= base_url('vendor_negotiation/detail/' . $round->id_negotiation) ?>" 
                   class="btn btn-info btn-block mb-2">
                    <i class="fas fa-arrow-left"></i> Back to Negotiation
                </a>
                <a href="<?= base_url('vendor_negotiation/response_history/' . $round->id_negotiation) ?>" 
                   class="btn btn-secondary btn-block">
                    <i class="fas fa-history"></i> Response History
                </a>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    loadRoundMessages();
    
    // Refresh round messages every 30 seconds
    setInterval(loadRoundMessages, 30000);
});

$('#responseForm').submit(function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    
    // Validate JSON in specification_changes
    var specChanges = $('textarea[name="specification_changes"]').val();
    if (specChanges && specChanges.trim() !== '') {
        try {
            JSON.parse(specChanges);
        } catch (e) {
            Swal.fire('Error', 'Specification changes must be in valid JSON format', 'error');
            return;
        }
    }
    
    $.ajax({
        url: '<?= base_url('vendor_negotiation/submit_response') ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                Swal.fire('Success', result.message, 'success').then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to save response. Please try again.', 'error');
        }
    });
});

function loadRoundMessages() {
    // This would load round-specific messages
    // For now, we'll show a placeholder
    $('#roundMessagesContainer').html('<p class="text-muted">No round-specific messages yet.</p>');
}

function sendRoundMessage() {
    Swal.fire({
        title: 'Send Round Message',
        html: `
            <input type="text" id="swal-subject" class="swal2-input" placeholder="Subject">
            <textarea id="swal-message" class="swal2-textarea" placeholder="Message"></textarea>
        `,
        focusConfirm: false,
        preConfirm: () => {
            return {
                subject: document.getElementById('swal-subject').value,
                message: document.getElementById('swal-message').value
            }
        }
    }).then((result) => {
        if (result.isConfirmed && result.value.subject && result.value.message) {
            var formData = {
                id_negotiation: '<?= $round->id_negotiation ?>',
                id_round: '<?= $round->id_round ?>',
                recipient_type: 'procurement',
                subject: result.value.subject,
                message: result.value.message,
                message_type: 'general'
            };
            
            $.post('<?= base_url('vendor_negotiation/send_message') ?>', formData, function(response) {
                var result = JSON.parse(response);
                if (result.status) {
                    Swal.fire('Success', 'Message sent successfully', 'success');
                    loadRoundMessages();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
        }
    });
}

function requestClarification() {
    Swal.fire({
        title: 'Request Clarification',
        html: `
            <input type="text" id="swal-subject" class="swal2-input" placeholder="Clarification Subject" value="Clarification Request for Round <?= $round->round_number ?>">
            <textarea id="swal-message" class="swal2-textarea" placeholder="What do you need clarification on?"></textarea>
        `,
        focusConfirm: false,
        preConfirm: () => {
            return {
                subject: document.getElementById('swal-subject').value,
                message: document.getElementById('swal-message').value
            }
        }
    }).then((result) => {
        if (result.isConfirmed && result.value.subject && result.value.message) {
            var formData = {
                id_negotiation: '<?= $round->id_negotiation ?>',
                id_round: '<?= $round->id_round ?>',
                subject: result.value.subject,
                message: result.value.message
            };
            
            $.post('<?= base_url('vendor_negotiation/send_clarification') ?>', formData, function(response) {
                var result = JSON.parse(response);
                if (result.status) {
                    Swal.fire('Success', 'Clarification request sent successfully', 'success');
                    loadRoundMessages();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            });
        }
    });
}
</script>