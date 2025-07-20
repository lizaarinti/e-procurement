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
                                            <option value="quote_revision" <?= ($_GET['response_type'] ?? '') == 'quote_revision' ? 'selected' : '' ?>>Quote Revision</option>
                                            <option value="clarification_response" <?= ($_GET['response_type'] ?? '') == 'clarification_response' ? 'selected' : '' ?>>Clarification Response</option>
                                            <option value="final_offer" <?= ($_GET['response_type'] ?? '') == 'final_offer' ? 'selected' : '' ?>>Final Offer</option>
                                            <option value="withdrawal" <?= ($_GET['response_type'] ?? '') == 'withdrawal' ? 'selected' : '' ?>>Withdrawal</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Currency</label>
                                        <select class="form-control" name="currency">
                                            <option value="IDR" <?= ($_GET['currency'] ?? 'IDR') == 'IDR' ? 'selected' : '' ?>>Indonesian Rupiah (IDR)</option>
                                            <option value="USD" <?= ($_GET['currency'] ?? '') == 'USD' ? 'selected' : '' ?>>US Dollar (USD)</option>
                                            <option value="EUR" <?= ($_GET['currency'] ?? '') == 'EUR' ? 'selected' : '' ?>>Euro (EUR)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Revised Total Price *</label>
                                        <input type="number" class="form-control" name="revised_total_price" 
                                               value="<?= $vendor_response->revised_total_price ?? ($_GET['revised_total_price'] ?? ($original_quotation->total_price ?? '')) ?>" 
                                               step="0.01" required>
                                        <?php if ($original_quotation): ?>
                                            <small class="text-muted">
                                                Original: Rp <?= number_format($original_quotation->total_price) ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <!-- Fields for Jasa Konsultasi/Konstruksi -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label><?= ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') ? 'Durasi Konstruksi' : 'Durasi Konsultasi' ?></label>
                                            <input type="number" class="form-control" name="estimated_duration" 
                                                   value="<?= $vendor_response->estimated_duration ?? ($_GET['estimated_duration'] ?? ($original_quotation->estimated_duration ?? '')) ?>">
                                            <?php if ($original_quotation): ?>
                                                <small class="text-muted">
                                                    Original: <?= $original_quotation->estimated_duration ?? '-' ?> 
                                                    <?= $original_quotation->duration_unit ?? 'days' ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Unit Durasi</label>
                                            <select class="form-control" name="duration_unit">
                                                <option value="days" <?= ($vendor_response->duration_unit ?? $original_quotation->duration_unit ?? '') === 'days' ? 'selected' : '' ?>>Hari</option>
                                                <option value="weeks" <?= ($vendor_response->duration_unit ?? $original_quotation->duration_unit ?? '') === 'weeks' ? 'selected' : '' ?>>Minggu</option>
                                                <option value="months" <?= ($vendor_response->duration_unit ?? $original_quotation->duration_unit ?? '') === 'months' ? 'selected' : '' ?>>Bulan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Ukuran Tim</label>
                                            <input type="number" class="form-control" name="team_size" 
                                                   value="<?= $vendor_response->team_size ?? ($_GET['team_size'] ?? ($original_quotation->team_size ?? '')) ?>">
                                            <?php if ($original_quotation): ?>
                                                <small class="text-muted">
                                                    Original: <?= $original_quotation->team_size ?? '-' ?> orang
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <!-- Fields for Barang/Jasa -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Delivery Days</label>
                                            <input type="number" class="form-control" name="delivery_days" 
                                                   value="<?= $vendor_response->delivery_days ?? ($_GET['delivery_days'] ?? ($original_quotation->delivery_days ?? '')) ?>">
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
                                                   value="<?= $vendor_response->warranty_months ?? ($_GET['warranty_months'] ?? ($original_quotation->warranty_months ?? '')) ?>">
                                            <?php if ($original_quotation): ?>
                                                <small class="text-muted">
                                                    Original: <?= $original_quotation->warranty_months ?> months
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Old consultation fields section - keeping for reference but commented out
                                <?php if (false): ?>
                                    <!-- Fields for Konsultasi -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Work Duration (Months)</label>
                                            <input type="number" class="form-control" name="work_duration_months" 
                                                   value="<?= $vendor_response->work_duration_months ?? ($_GET['work_duration_months'] ?? ($original_quotation->work_duration_months ?? '')) ?>">
                                            <?php if ($original_quotation && isset($original_quotation->work_duration_months)): ?>
                                                <small class="text-muted">
                                                    Original: <?= $original_quotation->work_duration_months ?> months
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Team Size (Persons)</label>
                                            <input type="number" class="form-control" name="team_size" 
                                                   value="<?= $vendor_response->team_size ?? ($_GET['team_size'] ?? ($original_quotation->team_size ?? '')) ?>">
                                            <?php if ($original_quotation && isset($original_quotation->team_size)): ?>
                                                <small class="text-muted">
                                                    Original: <?= $original_quotation->team_size ?> persons
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                End of old consultation fields section -->
                            </div>

                            <div class="form-group">
                                <label>Payment Terms</label>
                                <textarea class="form-control" name="payment_terms" rows="2" 
                                          placeholder="Specify your payment terms..."><?= $vendor_response->payment_terms ?? ($_GET['payment_terms'] ?? '') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Technical Notes</label>
                                <textarea class="form-control" name="technical_notes" rows="3" 
                                          placeholder="Any technical considerations or improvements..."><?= $vendor_response->technical_notes ?? ($_GET['technical_notes'] ?? '') ?></textarea>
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
                                <button type="button" id="saveResponseBtn" class="btn btn-success" name="action" value="save">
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
// Use vanilla JavaScript for better compatibility
document.addEventListener('DOMContentLoaded', function() {
    loadRoundMessages();
    
    // Refresh round messages every 30 seconds
    setInterval(loadRoundMessages, 30000);
    
    // Get form and button elements (may not exist if response already submitted)
    const form = document.getElementById('responseForm');
    const saveBtn = document.getElementById('saveResponseBtn');
    
    // Only setup form handlers if form exists
    if (form && saveBtn) {
        setupFormHandlers(form, saveBtn);
    }
});

function setupFormHandlers(form, saveBtn) {
    // Function to submit the form with attractive loading animations
    function submitForm() {
        const formData = new FormData(form);
        
        // Add URL parameters to form data if they exist
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.forEach(function(value, key) {
            if (key !== 'id_round' && key !== 'id_negotiation') {
                formData.append(key, value);
            }
        });
        
        // Validate JSON in specification_changes
        const specChanges = document.querySelector('textarea[name="specification_changes"]');
        if (specChanges && specChanges.value.trim() !== '') {
            try {
                JSON.parse(specChanges.value);
            } catch (e) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error', 'Specification changes must be in valid JSON format', 'error');
                } else {
                    alert('Error: Specification changes must be in valid JSON format');
                }
                return;
            }
        }
        
        // Show attractive loading animation
        showSubmissionLoading();
        
        // Use XMLHttpRequest for better compatibility
        const xhr = new XMLHttpRequest();
        xhr.open('POST', '<?= base_url('vendor_negotiation/submit_response') ?>', true);
        
        // Track upload progress for visual feedback
        xhr.upload.addEventListener('progress', function(e) {
            if (e.lengthComputable) {
                const percentComplete = (e.loaded / e.total) * 100;
                updateProgressBar(percentComplete);
            }
        });
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                // Hide loading animation first
                hideSubmissionLoading();
                
                if (xhr.status === 200) {
                    try {
                        const result = JSON.parse(xhr.responseText);
                        if (result.status) {
                            // Show success animation
                            showSuccessAnimation(result.message);
                        } else {
                            showErrorAnimation(result.message);
                        }
                    } catch (e) {
                        showErrorAnimation('Invalid response from server');
                    }
                } else {
                    showErrorAnimation('Failed to save response. Please try again.');
                }
            }
        };
        
        xhr.send(formData);
    }
    
    // Show attractive loading animation
    function showSubmissionLoading() {
        // Disable the submit button with loading state
        saveBtn.disabled = true;
        const originalButtonText = saveBtn.innerHTML;
        saveBtn.innerHTML = '<i class="fa fa-spinner fa-spin mr-2"></i>Submitting...';
        saveBtn.classList.add('btn-loading');
        
        // Check if form is final submission
        const finalSubmission = document.querySelector('input[name="is_final_submission"]');
        const isSubmittingFinal = finalSubmission && finalSubmission.checked;
        
        // Create comprehensive loading overlay
        const loadingHtml = `
            <div id="responseLoadingOverlay" class="response-loading-overlay">
                <div class="loading-content">
                    <div class="loading-animation">
                        <div class="spinner-container">
                            <div class="response-spinner">
                                <div class="spinner-segment"></div>
                                <div class="spinner-segment"></div>
                                <div class="spinner-segment"></div>
                                <div class="spinner-segment"></div>
                                <div class="spinner-segment"></div>
                                <div class="spinner-segment"></div>
                            </div>
                        </div>
                        <div class="loading-icon">
                            <i class="fa fa-file-text fa-3x text-primary"></i>
                        </div>
                    </div>
                    <div class="loading-text">
                        <h4 class="text-primary mb-3">
                            ${isSubmittingFinal ? '📄 Submitting Final Response...' : '💾 Saving Response...'}
                        </h4>
                        <div class="progress mb-3" style="height: 12px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                                 role="progressbar" style="width: 0%" id="uploadProgressBar"></div>
                        </div>
                        <div class="status-steps">
                            <div class="step active" id="step1">
                                <i class="fa fa-check-circle"></i> Validating Data
                            </div>
                            <div class="step" id="step2">
                                <i class="fa fa-upload"></i> Uploading Files
                            </div>
                            <div class="step" id="step3">
                                <i class="fa fa-database"></i> Saving Response
                            </div>
                            ${isSubmittingFinal ? '<div class="step" id="step4"><i class="fa fa-envelope"></i> Sending Notifications</div>' : ''}
                        </div>
                        <small class="text-muted mt-3 d-block" id="loadingStatus">
                            ${isSubmittingFinal ? 'Processing your final submission...' : 'Preparing to save your response...'}
                        </small>
                    </div>
                </div>
            </div>
        `;
        
        // Add overlay to form
        form.style.position = 'relative';
        form.insertAdjacentHTML('beforeend', loadingHtml);
        
        // Start step animation sequence
        setTimeout(() => {
            document.getElementById('step2').classList.add('active');
            document.getElementById('loadingStatus').textContent = 'Uploading files and attachments...';
        }, 800);
        
        setTimeout(() => {
            document.getElementById('step3').classList.add('active');
            document.getElementById('loadingStatus').textContent = 'Saving response to database...';
        }, 1600);
        
        if (isSubmittingFinal) {
            setTimeout(() => {
                document.getElementById('step4').classList.add('active');
                document.getElementById('loadingStatus').textContent = 'Sending email notifications...';
            }, 2400);
        }
    }
    
    // Update progress bar during upload
    function updateProgressBar(percentage) {
        const progressBar = document.getElementById('uploadProgressBar');
        if (progressBar) {
            progressBar.style.width = percentage + '%';
            progressBar.setAttribute('aria-valuenow', percentage);
        }
    }
    
    // Hide loading animation
    function hideSubmissionLoading() {
        const overlay = document.getElementById('responseLoadingOverlay');
        if (overlay) {
            overlay.remove();
        }
        
        // Reset button state
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fa fa-save mr-2"></i>Save Response';
        saveBtn.classList.remove('btn-loading');
    }
    
    // Show success animation
    function showSuccessAnimation(message) {
        const finalSubmission = document.querySelector('input[name="is_final_submission"]');
        const isSubmittedFinal = finalSubmission && finalSubmission.checked;
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: isSubmittedFinal ? '🎉 Response Submitted Successfully!' : '✅ Response Saved!',
                text: message,
                icon: 'success',
                confirmButtonText: 'Continue',
                allowOutsideClick: false,
                customClass: {
                    popup: 'response-success-popup',
                    title: 'response-success-title',
                    content: 'response-success-content'
                },
                showClass: {
                    popup: 'animate__animated animate__bounceIn animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOut animate__faster'
                }
            }).then(() => {
                // Reload with success animation
                showPageReloadAnimation();
                setTimeout(() => {
                    location.reload();
                }, 1000);
            });
        } else {
            alert('Success: ' + message);
            location.reload();
        }
    }
    
    // Show error animation
    function showErrorAnimation(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: '❌ Submission Failed',
                text: message,
                icon: 'error',
                confirmButtonText: 'Try Again',
                customClass: {
                    popup: 'response-error-popup'
                },
                showClass: {
                    popup: 'animate__animated animate__shakeX animate__faster'
                }
            });
        } else {
            alert('Error: ' + message);
        }
    }
    
    // Show page reload animation
    function showPageReloadAnimation() {
        const reloadHtml = `
            <div id="pageReloadOverlay" style="
                position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(255,255,255,0.9); z-index: 9999; 
                display: flex; align-items: center; justify-content: center;
                backdrop-filter: blur(3px);
            ">
                <div class="text-center">
                    <div class="spinner-border text-success mb-3" style="width: 3rem; height: 3rem;"></div>
                    <h5 class="text-success">Refreshing page...</h5>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', reloadHtml);
    }
    
    // Handle button click
    saveBtn.addEventListener('click', function(e) {
        e.preventDefault();
        submitForm();
    });
    
    // Handle form submission as fallback
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        submitForm();
    });
}

function loadRoundMessages() {
    $('#roundMessagesContainer').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading messages...</div>');
    
    $.get('<?= base_url('vendor_negotiation/get_round_messages/' . $round->id_round) ?>', function(response) {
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

function sendRoundMessage() {
    
    Swal.fire({
        title: 'Send Round Message',
        html: `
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
                subject: subject,
                message: message
            }
        }
    }).then((result) => {
        if (result.value && (result.isConfirmed !== false)) {
            var formData = {
                id_negotiation: '<?= $round->id_negotiation ?>',
                id_round: '<?= $round->id_round ?>',
                recipient_type: 'procurement',
                subject: result.value.subject,
                message: result.value.message,
                message_type: 'general'
            };
            
            $.post('<?= base_url('vendor_negotiation/send_message') ?>', formData)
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

<style>
/* Response Submission Loading Animations */
.response-loading-overlay {
    position: absolute !important;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.95);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
    backdrop-filter: blur(2px);
    border-radius: 8px;
}

.loading-content {
    text-align: center;
    max-width: 400px;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #e3e6f0;
}

.loading-animation {
    position: relative;
    margin-bottom: 30px;
}

.spinner-container {
    position: relative;
    display: inline-block;
    margin-bottom: 20px;
}

.response-spinner {
    width: 60px;
    height: 60px;
    position: relative;
    display: inline-block;
}

.spinner-segment {
    position: absolute;
    width: 8px;
    height: 8px;
    background: linear-gradient(45deg, #007bff, #17a2b8);
    border-radius: 50%;
    animation: responseSpinnerRotate 1.2s linear infinite;
}

.spinner-segment:nth-child(1) { top: 5px; left: 50%; margin-left: -4px; animation-delay: 0s; }
.spinner-segment:nth-child(2) { top: 15px; right: 15px; animation-delay: 0.1s; }
.spinner-segment:nth-child(3) { top: 50%; right: 5px; margin-top: -4px; animation-delay: 0.2s; }
.spinner-segment:nth-child(4) { bottom: 15px; right: 15px; animation-delay: 0.3s; }
.spinner-segment:nth-child(5) { bottom: 5px; left: 50%; margin-left: -4px; animation-delay: 0.4s; }
.spinner-segment:nth-child(6) { bottom: 15px; left: 15px; animation-delay: 0.5s; }

@keyframes responseSpinnerRotate {
    0% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.3; transform: scale(0.8); }
    100% { opacity: 1; transform: scale(1); }
}

.loading-icon {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    animation: pulseIcon 2s ease-in-out infinite;
}

@keyframes pulseIcon {
    0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.8; }
    50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; }
}

.loading-text h4 {
    margin-bottom: 20px;
    font-weight: 600;
    animation: fadeInUp 0.5s ease-out;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.progress {
    background-color: #f8f9fa;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

.progress-bar {
    transition: width 0.3s ease;
    background: linear-gradient(90deg, #28a745, #20c997, #17a2b8);
    background-size: 200% 100%;
    animation: progressGradient 2s ease infinite;
}

@keyframes progressGradient {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

.status-steps {
    text-align: left;
    margin: 20px 0;
}

.step {
    display: flex;
    align-items: center;
    padding: 8px 0;
    color: #6c757d;
    font-size: 14px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.step.active {
    color: #28a745;
    font-weight: 600;
    transform: translateX(5px);
}

.step.active i {
    color: #28a745;
    animation: checkPulse 0.5s ease-out;
}

@keyframes checkPulse {
    0% { transform: scale(0.8); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

.step i {
    margin-right: 10px;
    width: 16px;
    transition: all 0.3s ease;
}

#loadingStatus {
    font-style: italic;
    transition: all 0.3s ease;
    animation: statusFade 1s ease-in-out infinite alternate;
}

@keyframes statusFade {
    from { opacity: 0.7; }
    to { opacity: 1; }
}

/* Button loading state */
.btn-loading {
    position: relative;
    overflow: hidden;
}

.btn-loading::after {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: buttonShine 1.5s infinite;
}

@keyframes buttonShine {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Success Animation Enhancements */
.response-success-popup {
    border-radius: 15px !important;
    border: 3px solid #28a745 !important;
}

.response-success-title {
    color: #28a745 !important;
    font-weight: 700 !important;
}

.response-success-content {
    font-size: 16px !important;
    line-height: 1.5 !important;
}

.response-error-popup {
    border-radius: 15px !important;
    border: 3px solid #dc3545 !important;
}

/* Additional Animation Classes */
@keyframes bounceIn {
    0% { transform: scale(0.3); opacity: 0; }
    50% { transform: scale(1.05); }
    70% { transform: scale(0.9); }
    100% { transform: scale(1); opacity: 1; }
}

@keyframes shakeX {
    0%, 100% { transform: translateX(0); }
    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    20%, 40%, 60%, 80% { transform: translateX(5px); }
}

@keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
}

/* Responsive Design */
@media (max-width: 768px) {
    .loading-content {
        max-width: 300px;
        padding: 20px;
    }
    
    .response-spinner {
        width: 50px;
        height: 50px;
    }
    
    .loading-text h4 {
        font-size: 18px;
    }
    
    .step {
        font-size: 13px;
    }
}

/* Add Animate.css fallback classes if not loaded */
.animate__animated {
    animation-duration: 1s;
    animation-fill-mode: both;
}

.animate__bounceIn {
    animation-name: bounceIn;
}

.animate__shakeX {
    animation-name: shakeX;
}

.animate__fadeOut {
    animation-name: fadeOut;
}

.animate__faster {
    animation-duration: 0.5s;
}
</style>