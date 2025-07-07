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

/* Button Loading State */
.btn-loading-active {
    position: relative;
    pointer-events: none;
}

.btn-loading-active .btn-text {
    opacity: 0;
}

.btn-loading-active .btn-loading {
    opacity: 1;
}

/* Modal Pulse Animation */
.sending-pulse {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
    }
}

/* Success Animation */
.success-icon {
    animation: successPop 0.6s ease-out;
}

@keyframes successPop {
    0% {
        transform: scale(0);
        opacity: 0;
    }
    50% {
        transform: scale(1.2);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

/* Toast Animation */
.swal2-toast {
    animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Enhanced Progress Bar */
.progress-bar-animated {
    background-image: linear-gradient(45deg, rgba(255,255,255,.15) 25%, transparent 25%, transparent 50%, rgba(255,255,255,.15) 50%, rgba(255,255,255,.15) 75%, transparent 75%, transparent);
    background-size: 1rem 1rem;
}

/* Loading Status Text Animation */
#loadingStatus {
    animation: fadeInOut 2s infinite;
}

@keyframes fadeInOut {
    0%, 100% { opacity: 0.7; }
    50% { opacity: 1; }
}

/* Hover Effects */
.btn-primary:not(.btn-loading-active):hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
    transition: all 0.2s ease;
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

/* Ensure backdrop cleanup */
.modal-backdrop {
    transition: opacity 0.3s ease !important;
}

.modal-backdrop.fade {
    opacity: 0;
}

.modal-backdrop.show {
    opacity: 0.5;
}

/* Force cleanup styles */
body.modal-cleanup {
    overflow: auto !important;
    padding-right: 0 !important;
}

/* Prevent scrollbar jump */
.modal-open {
    overflow: hidden;
}
</style>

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
    var $btn = $('#sendMessageBtn');
    var $btnText = $btn.find('.btn-text');
    var $btnLoading = $btn.find('.btn-loading');
    
    // Show loading state with animation
    $btn.prop('disabled', true).addClass('btn-loading-active');
    $btnText.addClass('d-none');
    $btnLoading.removeClass('d-none');
    
    // Add pulsing animation to modal
    $('#sendMessageModal .modal-content').addClass('sending-pulse');
    
    // Show loading overlay with progress
    var loadingHtml = `
        <div id="messageLoadingOverlay" class="message-loading-overlay">
            <div class="loading-content">
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <div class="loading-text">
                    <h5 class="text-primary">Sending Message...</h5>
                    <div class="progress mb-2" style="height: 8px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 0%"></div>
                    </div>
                    <small class="text-muted" id="loadingStatus">Preparing message...</small>
                </div>
            </div>
        </div>
    `;
    
    $('#sendMessageModal .modal-content').append(loadingHtml);
    
    // Simulate progress updates
    var progress = 0;
    var progressInterval = setInterval(function() {
        progress += Math.random() * 20;
        if (progress > 90) progress = 90;
        
        $('#messageLoadingOverlay .progress-bar').css('width', progress + '%');
        
        if (progress < 30) {
            $('#loadingStatus').text('Validating recipient data...');
        } else if (progress < 60) {
            $('#loadingStatus').text('Processing email templates...');
        } else if (progress < 90) {
            $('#loadingStatus').text('Sending to recipients...');
        }
    }, 200);
    
    $.ajax({
        url: '<?= base_url('tender_negotiation/send_message') ?>',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        timeout: 30000, // 30 seconds timeout
        success: function(response) {
            clearInterval(progressInterval);
            
            // Complete progress
            $('#messageLoadingOverlay .progress-bar').css('width', '100%');
            $('#loadingStatus').text('Message sent successfully!');
            
            setTimeout(function() {
                var result = JSON.parse(response);
                if (result.status) {
                    // Success animation
                    $('#messageLoadingOverlay .loading-content').html(`
                        <div class="text-center">
                            <div class="success-icon mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="text-success">Message Sent Successfully!</h5>
                            <p class="text-muted">Your message has been delivered to the recipients.</p>
                        </div>
                    `);
                    
                    setTimeout(function() {
                        // Complete cleanup and close modal
                        closeModalCompletely();
                        
                        // Reset form
                        $('#sendMessageForm')[0].reset();
                        $('#specificVendorGroup').hide();
                        loadMessages();
                        
                        // Reset button state
                        resetSendButton();
                        
                        // Show success notification
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: result.message,
                            timer: 3000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }, 1500);
                    
                } else {
                    resetSendButton();
                    $('#messageLoadingOverlay').remove();
                    Swal.fire('Error', result.message, 'error');
                }
            }, 500);
        },
        error: function(xhr, status, error) {
            clearInterval(progressInterval);
            resetSendButton();
            $('#messageLoadingOverlay').remove();
            
            var errorMessage = 'Failed to send message. Please try again.';
            if (status === 'timeout') {
                errorMessage = 'Request timed out. The message might still be processing.';
            } else if (xhr.status === 0) {
                errorMessage = 'Network error. Please check your connection.';
            }
            
            Swal.fire('Error', errorMessage, 'error');
        }
    });
    
    function resetSendButton() {
        $btn.prop('disabled', false).removeClass('btn-loading-active');
        $btnText.removeClass('d-none');
        $btnLoading.addClass('d-none');
        $('#sendMessageModal .modal-content').removeClass('sending-pulse');
        $('#messageLoadingOverlay').remove();
    }
    
    function closeModalCompletely() {
        // Hide modal with proper cleanup
        $('#sendMessageModal').modal('hide');
        
        // Immediate cleanup
        setTimeout(function() {
            // Force remove all modal backdrops
            $('.modal-backdrop').fadeOut(200, function() {
                $(this).remove();
            });
            
            // Clean up body classes and styles
            $('body').removeClass('modal-open').addClass('modal-cleanup');
            $('body').css({
                'padding-right': '0px',
                'overflow': 'auto'
            });
            
            // Clean up modal classes and styles
            $('#sendMessageModal').removeClass('show fade in');
            $('#sendMessageModal').css('display', 'none');
            $('#sendMessageModal').attr('aria-hidden', 'true');
            
            // Remove loading overlay
            $('#messageLoadingOverlay').fadeOut(150, function() {
                $(this).remove();
            });
            
            // Reset modal content
            $('#sendMessageModal .modal-content').removeClass('sending-pulse');
            
            // Final cleanup after a short delay
            setTimeout(function() {
                $('body').removeClass('modal-cleanup');
                $('.modal-backdrop').remove(); // Final removal
                
                // Reset any remaining modal states
                $('#sendMessageModal').hide();
                
                // Clear any Bootstrap modal data
                $('#sendMessageModal').removeData('bs.modal');
                
            }, 100);
            
        }, 150); // Shorter delay for better UX
    }
});

// Handle modal events for proper cleanup
$('#sendMessageModal').on('hidden.bs.modal', function() {
    // Aggressive cleanup when modal is closed
    setTimeout(function() {
        // Remove all possible backdrop elements
        $('.modal-backdrop, .modal-backdrop.fade, .modal-backdrop.show').remove();
        
        // Clean body state
        $('body').removeClass('modal-open modal-cleanup');
        $('body').css({
            'padding-right': '0px',
            'overflow': 'auto'
        });
        
        // Remove overlays
        $('#messageLoadingOverlay').remove();
        $('.message-loading-overlay').remove();
        
        // Clean modal state
        $('#sendMessageModal .modal-content').removeClass('sending-pulse');
        $('#sendMessageModal').removeClass('show fade in');
        
        // Reset form and button state
        $('#sendMessageForm')[0].reset();
        $('#specificVendorGroup').hide();
        $('#recipientType').trigger('change');
        
        var $btn = $('#sendMessageBtn');
        var $btnText = $btn.find('.btn-text');
        var $btnLoading = $btn.find('.btn-loading');
        
        $btn.prop('disabled', false).removeClass('btn-loading-active');
        $btnText.removeClass('d-none');
        $btnLoading.addClass('d-none');
        
        // Final verification cleanup
        setTimeout(function() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        }, 50);
        
    }, 50);
});

// Prevent modal from being closed during sending
$('#sendMessageModal').on('hide.bs.modal', function(e) {
    if ($('#sendMessageBtn').hasClass('btn-loading-active')) {
        e.preventDefault();
        return false;
    }
});

// Global cleanup function (can be called from anywhere)
window.forceCleanupModal = function() {
    setTimeout(function() {
        // Nuclear option - remove everything
        $('.modal-backdrop').remove();
        $('.message-loading-overlay').remove();
        $('body').removeClass('modal-open modal-cleanup');
        $('body').css({
            'padding-right': '0px !important',
            'overflow': 'auto !important'
        });
        
        // Clean all modals
        $('.modal').removeClass('show fade in').hide();
        $('.modal .modal-content').removeClass('sending-pulse');
        
        // Log cleanup for debugging
        console.log('Modal cleanup completed');
    }, 10);
};

// Auto cleanup on page load/refresh
$(document).ready(function() {
    // Clean any leftover modal states
    window.forceCleanupModal();
});

// Cleanup on window focus (helps with browser back button issues)
$(window).on('focus', function() {
    if ($('body').hasClass('modal-open') && !$('.modal.show').length) {
        window.forceCleanupModal();
    }
});
</script>