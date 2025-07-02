<!-- Send Message Modal -->
<div class="modal fade" id="sendMessageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="sendMessageForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Send Message</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Recipient Type</label>
                                <select class="form-control" name="recipient_type" id="recipientType" required>
                                    <option value="all_participants">All Participants</option>
                                    <option value="vendor">Specific Vendor</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group" id="specificVendorGroup" style="display: none;">
                                <label>Select Vendor</label>
                                <select class="form-control" name="recipient_id" id="recipientId">
                                    <option value="">Select Vendor</option>
                                    <?php foreach ($participants as $participant): ?>
                                        <option value="<?= $participant->id_vendor ?>">
                                            <?= $participant->company_name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Message Type</label>
                                <select class="form-control" name="message_type">
                                    <option value="general">General Message</option>
                                    <option value="announcement">Announcement</option>
                                    <option value="clarification">Clarification Request</option>
                                    <option value="reminder">Reminder</option>
                                    <option value="instruction">Instruction</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Round (Optional)</label>
                                <select class="form-control" name="id_round">
                                    <option value="">Not specific to any round</option>
                                    <?php foreach ($rounds as $round): ?>
                                        <option value="<?= $round->id_round ?>">
                                            Round <?= $round->round_number ?>: <?= $round->title ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Subject *</label>
                        <input type="text" class="form-control" name="subject" required 
                               placeholder="Enter message subject">
                    </div>

                    <div class="form-group">
                        <label>Message *</label>
                        <textarea class="form-control" name="message" rows="5" required 
                                  placeholder="Enter your message here..."></textarea>
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_urgent" id="isUrgent">
                            <label class="form-check-label" for="isUrgent">
                                Mark as urgent
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Attachments (Optional)</label>
                        <input type="file" class="form-control-file" name="attachments[]" multiple 
                               accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                        <small class="text-muted">
                            Supported formats: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG. Max 5MB per file.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#recipientType').change(function() {
    var type = $(this).val();
    if (type === 'vendor') {
        $('#specificVendorGroup').show();
        $('#recipientId').attr('required', true);
    } else {
        $('#specificVendorGroup').hide();
        $('#recipientId').attr('required', false);
    }
});

$('#sendMessageForm').submit(function(e) {
    e.preventDefault();
    
    var formData = new FormData(this);
    
    $.ajax({
        url: '<?= base_url('tender_negotiation/send_message') ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                Swal.fire('Success', result.message, 'success').then(() => {
                    $('#sendMessageModal').modal('hide');
                    $('#sendMessageForm')[0].reset();
                    $('#specificVendorGroup').hide();
                    loadMessages();
                });
            } else {
                Swal.fire('Error', result.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error', 'Failed to send message. Please try again.', 'error');
        }
    });
});
</script>