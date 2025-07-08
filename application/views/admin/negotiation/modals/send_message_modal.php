<!-- Send Message Modal -->
<style>
/* Loading Animation Styles */
.message-loading-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1060;
    border-radius: 0.25rem;
}

.loading-content {
    text-align: center;
    padding: 2rem;
    max-width: 300px;
}

.loading-spinner {
    margin-bottom: 1rem;
}

.loading-spinner .spinner-border {
    width: 3rem;
    height: 3rem;
    border-width: 0.3em;
}

.loading-text h5 {
    margin-bottom: 1rem;
    font-weight: 600;
}

.progress {
    background-color: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    transition: width 0.3s ease-in-out;
    background: linear-gradient(45deg, #007bff, #0056b3);
}

/* Modal Content Enhancement */
.modal-content {
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.modal-header {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    border-radius: 0.25rem 0.25rem 0 0;
}

.modal-header .modal-title {
    font-weight: 600;
}

.modal-header .close {
    color: white;
    opacity: 0.8;
}

.modal-header .close:hover {
    opacity: 1;
    color: white;
}
</style>

<div class="modal fade" id="sendMessageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="sendMessageForm" method="post" enctype="multipart/form-data">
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
                                <select class="form-control" name="recipient_type" id="recipientType" required onchange="toggleVendorDropdown()">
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
                    <button type="submit" class="btn btn-primary" id="sendMessageBtn">
                        <span class="btn-text">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </span>
                        <span class="btn-loading d-none">
                            <i class="fas fa-spinner fa-spin"></i> Sending...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script akan dimuat di footer -->
