<!-- Create Round Modal -->
<div class="modal fade" id="createRoundModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="createRoundForm">
                <div class="modal-header">
                    <h4 class="modal-title">Create New Round</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Round Type</label>
                                <select class="form-control" name="round_type" required>
                                    <option value="price_negotiation">Price Negotiation</option>
                                    <option value="technical_clarification">Technical Clarification</option>
                                    <option value="final_best_offer">Final Best Offer</option>
                                    <option value="mixed_negotiation">Mixed Negotiation</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Round Title *</label>
                                <input type="text" class="form-control" name="title" required 
                                       placeholder="e.g., Round 2 - Price Negotiation">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea class="form-control" name="description" rows="3" 
                                  placeholder="Describe the objectives and requirements for this round..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Start Date *</label>
                                <input type="datetime-local" class="form-control" name="start_date" 
                                       value="<?= date('Y-m-d\TH:i') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Deadline *</label>
                                <input type="datetime-local" class="form-control" name="deadline" 
                                       value="<?= date('Y-m-d\TH:i', strtotime('+7 days')) ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Negotiation Parameters</label>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="parameters[]" 
                                           value="price" id="round_param_price" checked>
                                    <label class="form-check-label" for="round_param_price">Price</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="parameters[]" 
                                           value="delivery_days" id="round_param_delivery">
                                    <label class="form-check-label" for="round_param_delivery">Delivery Time</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="parameters[]" 
                                           value="warranty_months" id="round_param_warranty">
                                    <label class="form-check-label" for="round_param_warranty">Warranty</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="parameters[]" 
                                           value="payment_terms" id="round_param_payment">
                                    <label class="form-check-label" for="round_param_payment">Payment Terms</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="parameters[]" 
                                           value="technical_specs" id="round_param_technical">
                                    <label class="form-check-label" for="round_param_technical">Technical Specs</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Round</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#createRoundForm').submit(function(e) {
    e.preventDefault();
    
    var formData = $(this).serialize();
    
    $.ajax({
        url: '<?= base_url('tender_negotiation/create_round') ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response && response.status) {
                Swal.fire('Success', response.message, 'success').then((result) => {
                    if (result.value === true || result.isConfirmed) {
                        $('#createRoundModal').modal('hide');
                        $('#createRoundForm')[0].reset();
                        location.reload();
                    }
                });
            } else {
                Swal.fire('Error', response.message || 'Unknown error', 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.fire('Error', 'Failed to create round: ' + error, 'error');
        }
    });
});
</script>