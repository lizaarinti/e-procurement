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
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-plus mr-1"></i> Create New Negotiation
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-edit"></i> Negotiation Details
                </h5>
                <div class="card-tools">
                    <a href="<?= base_url('tender_negotiation') ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
            <form id="createNegotiationForm" method="POST" action="<?= base_url('tender_negotiation/store') ?>">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tender Information</label>
                                <div class="form-control-plaintext">
                                    <strong><?= $tender->tender_number ?></strong><br>
                                    <?= $tender->title ?><br>
                                    <small class="text-muted">Budget: Rp <?= number_format($tender->estimated_budget) ?></small>
                                </div>
                                <input type="hidden" name="id_tender" value="<?= $tender->id_tender ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Negotiation Title *</label>
                                <input type="text" class="form-control" name="negotiation_title"
                                    value="<?= $tender->title ?> - Negotiation" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Negotiation Type</label>
                                <select class="form-control" name="negotiation_type">
                                    <option value="post_evaluation">Post Evaluation</option>
                                    <option value="pre_award">Pre Award</option>
                                    <option value="clarification">Clarification</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Maximum Rounds</label>
                                <select class="form-control" name="max_rounds">
                                    <option value="1">1 Round</option>
                                    <option value="2" selected>2 Rounds</option>
                                    <option value="3">3 Rounds</option>
                                    <option value="4">4 Rounds</option>
                                    <option value="5">5 Rounds</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Start Date *</label>
                                <input type="datetime-local" class="form-control" name="start_date"
                                    value="<?= date('Y-m-d\TH:i', strtotime('+1 day')) ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Deadline *</label>
                                <input type="datetime-local" class="form-control" name="deadline"
                                    value="<?= date('Y-m-d\TH:i', strtotime('+14 days')) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description" rows="3"
                            placeholder="Enter negotiation description and objectives..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>Negotiation Parameters</label>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="negotiation_parameters[]"
                                        value="price" id="param_price" checked>
                                    <label class="form-check-label" for="param_price">Price</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="negotiation_parameters[]"
                                        value="delivery_days" id="param_delivery" checked>
                                    <label class="form-check-label" for="param_delivery">Delivery Time</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="negotiation_parameters[]"
                                        value="warranty_months" id="param_warranty">
                                    <label class="form-check-label" for="param_warranty">Warranty</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="negotiation_parameters[]"
                                        value="payment_terms" id="param_payment">
                                    <label class="form-check-label" for="param_payment">Payment Terms</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="negotiation_parameters[]"
                                        value="technical_specs" id="param_technical">
                                    <label class="form-check-label" for="param_technical">Technical Specifications</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Create Negotiation
                    </button>
                    <a href="<?= base_url('tender_negotiation') ?>" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i> Select Participants
                </h3>
            </div>
            <div class="card-body">
                <?php if (!empty($top_vendors)): ?>
                    <p class="text-muted">Select vendors to participate in the negotiation:</p>

                    <?php foreach ($top_vendors as $vendor): ?>
                        <div class="card mb-3">
                            <div class="card-body p-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="selected_vendors[]"
                                        value='<?= json_encode([
                                                    'id_vendor' => $vendor->id_vendor,
                                                    'id_quotation' => $vendor->id_quotation,
                                                    'rank' => $vendor->rank,
                                                    'score' => $vendor->total_score
                                                ]) ?>'
                                        id="vendor_<?= $vendor->id_vendor ?>" checked>
                                    <label class="form-check-label w-100" for="vendor_<?= $vendor->id_vendor ?>">
                                        <strong><?= $vendor->company_name ?></strong>
                                        <br>
                                        <small class="text-muted">
                                            Price: Rp <?= number_format($vendor->total_price) ?>
                                            <?php if ($vendor->total_score): ?>
                                                | Score: <?= number_format($vendor->total_score, 2) ?>
                                            <?php endif; ?>
                                            <?php if ($vendor->rank): ?>
                                                | Rank: #<?= $vendor->rank ?>
                                            <?php endif; ?>
                                        </small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="mt-3">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAllVendors()">
                            Select All
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAllVendors()">
                            Deselect All
                        </button>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        No evaluated vendors found for this tender.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
    $(document).ready(function() {
        $('#createNegotiationForm').submit(function(e) {
            e.preventDefault();

            // Get selected vendors
            var selectedVendors = [];
            $('input[name="selected_vendors[]"]:checked').each(function() {
                selectedVendors.push(JSON.parse($(this).val()));
            });

            if (selectedVendors.length === 0) {
                // Fallback if SweetAlert not available
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error', 'Please select at least one vendor to participate in the negotiation.', 'error');
                } else {
                    alert('Please select at least one vendor to participate in the negotiation.');
                }
                return;
            }

            // Show loading
            var submitBtn = $(this).find('button[type="submit"]');
            var originalText = submitBtn.html();
            submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Creating...');

            // Prepare form data
            var formData = $(this).serializeArray();
            formData.push({
                name: 'selected_vendors',
                value: JSON.stringify(selectedVendors)
            });

            // Submit form
            $.post('<?= base_url('tender_negotiation/store') ?>', $.param(formData), function(response) {
                try {
                    var result = JSON.parse(response);
                    if (result.status) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Success', result.message, 'success').then(function() {
                                if (result.redirect) {
                                    window.location.href = result.redirect;
                                } else {
                                    window.location.href = '<?= base_url('tender_negotiation') ?>';
                                }
                            });
                        } else {
                            alert('Success: ' + result.message);
                            window.location.href = result.redirect || '<?= base_url('tender_negotiation') ?>';
                        }
                    } else {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire('Error', result.message, 'error');
                        } else {
                            alert('Error: ' + result.message);
                        }
                    }
                } catch (e) {
                    console.error('Response parsing error:', e);
                    console.log('Raw response:', response);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error', 'Invalid response from server', 'error');
                    } else {
                        alert('Error: Invalid response from server');
                    }
                }

                // Reset button
                submitBtn.prop('disabled', false).html(originalText);

            }).fail(function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error', 'Failed to create negotiation. Please try again.', 'error');
                } else {
                    alert('Failed to create negotiation. Please try again.');
                }

                // Reset button
                submitBtn.prop('disabled', false).html(originalText);
            });
        });
    });

    function selectAllVendors() {
        $('input[name="selected_vendors[]"]').prop('checked', true);
    }

    function deselectAllVendors() {
        $('input[name="selected_vendors[]"]').prop('checked', false);
    }
</script>