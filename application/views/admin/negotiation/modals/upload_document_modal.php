<!-- Upload Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="uploadDocumentForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">
                        <i class="fas fa-upload"></i> Send Document to Winner
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        Send official documents (PO, BAST, NPP) to the winning vendor: <strong><?= $winner->company_name ?? 'Winner' ?></strong>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_type">Document Type <span class="text-danger">*</span></label>
                                <select class="form-control" name="document_type" id="document_type" required>
                                    <option value="">Select Document Type</option>
                                    <option value="PO">PO (Purchase Order)</option>
                                    <option value="BAST">BAST (Berita Acara Serah Terima)</option>
                                    <option value="NPP">NPP (Nota Perubahan Pesanan)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="document_number">Document Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="document_number" id="document_number" 
                                       placeholder="e.g. PO/2025/001" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" class="form-control" name="subject" id="subject" 
                               placeholder="Document subject (optional)">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" name="message" id="message" rows="3" 
                                  placeholder="Additional message to vendor (optional)"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="document_file">Document File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control-file" name="document_file" id="document_file" 
                               accept=".pdf,.doc,.docx" required>
                        <small class="form-text text-muted">
                            Allowed formats: PDF, DOC, DOCX. Maximum size: 10MB
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="confirmSend" required>
                            <label class="custom-control-label" for="confirmSend">
                                I confirm that this document is ready to be sent to the vendor
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Auto-generate subject based on document type and number
    $('#document_type, #document_number').on('change keyup', function() {
        var docType = $('#document_type').val();
        var docNumber = $('#document_number').val();
        
        if (docType && docNumber) {
            var docTypeNames = {
                'PO': 'Purchase Order',
                'BAST': 'Berita Acara Serah Terima', 
                'NPP': 'Nota Perubahan Pesanan'
            };
            
            var subject = docTypeNames[docType] + ' - ' + docNumber;
            $('#subject').val(subject);
        }
    });
    
    // Handle form submission - prevent multiple bindings
    $('#uploadDocumentForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        
        // Prevent multiple submissions
        var $submitBtn = $(this).find('button[type="submit"]');
        if ($submitBtn.prop('disabled')) {
            return false;
        }
        
        if (!$('#confirmSend').is(':checked')) {
            Swal.fire('Error', 'Please confirm that the document is ready to send', 'error');
            return;
        }
        
        // Disable submit button to prevent multiple submissions
        $submitBtn.prop('disabled', true);
        
        var formData = new FormData(this);
        
        // Show loading
        Swal.fire({
            title: 'Uploading...',
            text: 'Please wait while the document is being uploaded and sent.',
            allowOutsideClick: false,
            showConfirmButton: false,
            willOpen: () => {
                Swal.showLoading();
            }
        });
        
        $.ajax({
            url: '<?= base_url('tender_negotiation/upload_document') ?>',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                Swal.close();
                $submitBtn.prop('disabled', false); // Re-enable button
                
                if (response.status) {
                    Swal.fire('Success', response.message, 'success').then(() => {
                        $('#uploadDocumentModal').modal('hide');
                        $('#uploadDocumentForm')[0].reset();
                        loadDocuments(); // Refresh documents list
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                Swal.close();
                $submitBtn.prop('disabled', false); // Re-enable button
                Swal.fire('Error', 'Failed to upload document: ' + error, 'error');
            }
        });
    });
});
</script>