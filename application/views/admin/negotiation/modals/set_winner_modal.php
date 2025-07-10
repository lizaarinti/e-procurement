<!-- Set Winner Modal -->
<div class="modal fade" id="setWinnerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="setWinnerForm">
                <div class="modal-header">
                    <h4 class="modal-title">Set Negotiation Winner</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_negotiation" value="<?= $negotiation->id_negotiation ?>">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Select the winning vendor based on the best final offer from the negotiation rounds.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="50">Select</th>
                                    <th>Vendor</th>
                                    <th>Final Price</th>
                                    <th>Delivery Days</th>
                                    <th>Warranty</th>
                                    <th>Best Round</th>
                                </tr>
                            </thead>
                            <tbody id="participantsList">
                                <?php if (isset($participants_for_winner) && !empty($participants_for_winner)): ?>
                                    <?php foreach ($participants_for_winner as $participant): ?>
                                        <tr>
                                            <td class="text-center">
                                                <input type="radio" name="id_quotation" value="<?= $participant->id_quotation ?>" 
                                                       data-vendor="<?= $participant->company_name ?>"
                                                       data-price="<?= $participant->best_price ?? $participant->original_price ?? 0 ?>">
                                            </td>
                                            <td>
                                                <strong><?= $participant->company_name ?></strong><br>
                                                <small class="text-muted">Rank: <?= $participant->rank ?? ($participant->initial_rank ?? 'N/A') ?> (Score: <?= $participant->total_score ?? $participant->evaluation_score ?? '0' ?>)</small>
                                            </td>
                                            <td>
                                                <?php 
                                                $original_price = $participant->original_price ?? 0;
                                                $best_price = $participant->best_price ?? $original_price;
                                                ?>
                                                <strong>Rp <?= number_format($best_price) ?></strong><br>
                                                <?php if ($original_price > 0): ?>
                                                    <small class="text-muted">
                                                        Original: Rp <?= number_format($original_price) ?>
                                                        <?php 
                                                        $change = (($best_price - $original_price) / $original_price) * 100;
                                                        if ($change != 0): ?>
                                                            <?php if ($change > 0): ?>
                                                                <span class="badge badge-danger">+<?= number_format($change, 1) ?>%</span>
                                                            <?php else: ?>
                                                                <span class="badge badge-success"><?= number_format($change, 1) ?>%</span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $delivery = $participant->best_delivery_days ?? 
                                                           $participant->original_delivery_days ?? 
                                                           $participant->original_delivery ?? null;
                                                echo $delivery ? $delivery . ' days' : '-';
                                                ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $warranty = $participant->best_warranty_months ?? 
                                                           $participant->original_warranty_months ?? 
                                                           $participant->original_warranty ?? null;
                                                echo $warranty ? $warranty . ' months' : '-';
                                                ?>
                                            </td>
                                            <td>
                                                <?php if (isset($participant->best_round_number) && $participant->best_round_number): ?>
                                                    Round <?= $participant->best_round_number ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Original</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No participants data available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> <strong>Note:</strong> This will set the selected quotation as winner using the existing quotation winner system.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-trophy"></i> Set as Winner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$('#setWinnerForm').submit(function(e) {
    e.preventDefault();
    
    if (!$('input[name="id_quotation"]:checked').length) {
        Swal.fire('Error', 'Please select a winner', 'error');
        return;
    }
    
    var formData = $(this).serialize();
    
    // Show enhanced loading animation
    Swal.fire({
        title: '🏆 Setting Winner...',
        html: `
            <div class="winner-loading-content">
                <div class="winner-spinner">
                    <div class="spinner-border text-warning mb-3" style="width: 3rem; height: 3rem;"></div>
                </div>
                <div class="winner-steps">
                    <div class="step active" id="winner-step1">
                        <i class="fa fa-trophy text-warning"></i> Selecting Winner
                    </div>
                    <div class="step" id="winner-step2">
                        <i class="fa fa-envelope"></i> Sending Notifications
                    </div>
                    <div class="step" id="winner-step3">
                        <i class="fa fa-check-circle"></i> Finalizing Results
                    </div>
                </div>
                <div class="progress mt-3" style="height: 8px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" 
                         style="width: 33%" id="winner-progress"></div>
                </div>
                <small class="text-muted mt-2 d-block" id="winner-status">
                    Processing winner selection...
                </small>
            </div>
        `,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false
    });
    
    // Animate steps
    setTimeout(() => {
        $('#winner-step2').addClass('active');
        $('#winner-progress').css('width', '66%');
        $('#winner-status').text('Sending winner notification emails...');
    }, 1000);
    
    setTimeout(() => {
        $('#winner-step3').addClass('active');
        $('#winner-progress').css('width', '100%');
        $('#winner-status').text('Finalizing winner announcement...');
    }, 2000);
    
    $.ajax({
        url: '<?= base_url('tender_negotiation/set_winner') ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            setTimeout(() => {
                if (response && response.status) {
                    Swal.fire({
                        title: '🎉 Winner Set Successfully!',
                        text: 'All vendors have been notified of the results.',
                        icon: 'success',
                        confirmButtonText: 'Continue',
                        showClass: {
                            popup: 'animate__animated animate__bounceIn'
                        }
                    }).then((result) => {
                        if (result.value === true || result.isConfirmed) {
                            $('#setWinnerModal').modal('hide');
                            $('#setWinnerForm')[0].reset();
                            location.reload();
                        }
                    });
                } else {
                    Swal.fire('Error', response.message || 'Unknown error', 'error');
                }
            }, 500);
        },
        error: function(xhr, status, error) {
            setTimeout(() => {
                Swal.fire('Error', 'Failed to set winner: ' + error, 'error');
            }, 500);
        }
    });
});
</script>