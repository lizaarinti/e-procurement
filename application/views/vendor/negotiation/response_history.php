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
                        <a href="<?= base_url('vendor_negotiation/detail/' . $negotiation->id_negotiation) ?>">Negotiation Detail</a>
                    </li>
                    <li class="breadcrumb-item active">Response History</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-clock mr-1"></i> Response History
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fe-clock"></i> Response History - <?= $negotiation->negotiation_title ?>
                </h3>
                <div class="card-tools">
                    <a href="<?= base_url('vendor_negotiation/detail/' . $negotiation->id_negotiation) ?>" 
                       class="btn btn-secondary btn-sm">
                        <i class="fe-arrow-left"></i> Back to Negotiation
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php if (!empty($history)): ?>
                        <?php foreach ($history as $index => $response): ?>
                            <div class="time-label">
                                <span class="bg-<?= $response->round_type === 'final_best_offer' ? 'danger' : 'primary' ?>">
                                    <?= date('d M Y', strtotime($response->submitted_at)) ?>
                                </span>
                            </div>
                            
                            <div>
                                <i class="fe-message-circle bg-<?= $response->status === 'accepted' ? 'success' : ($response->status === 'rejected' ? 'danger' : 'info') ?>"></i>
                                <div class="timeline-item">
                                    <span class="time">
                                        <i class="fe-clock"></i> <?= date('H:i', strtotime($response->submitted_at)) ?>
                                    </span>
                                    
                                    <h3 class="timeline-header">
                                        <strong><?= $response->round_title ?></strong>
                                        <span class="badge badge-<?= $response->status === 'accepted' ? 'success' : ($response->status === 'rejected' ? 'danger' : 'info') ?>">
                                            <?= ucfirst($response->status) ?>
                                        </span>
                                    </h3>
                                    
                                    <div class="timeline-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <strong>Round <?= $response->round_number ?></strong>
                                                <br>
                                                <small class="text-muted"><?= ucwords(str_replace('_', ' ', $response->round_type)) ?></small>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>Price</strong>
                                                <br>
                                                Rp <?= number_format($response->revised_total_price) ?>
                                                <?php if ($response->price_change_percentage): ?>
                                                    <br>
                                                    <small class="badge badge-<?= $response->price_change_percentage < 0 ? 'success' : 'warning' ?>">
                                                        <?= $response->price_change_percentage > 0 ? '+' : '' ?><?= number_format($response->price_change_percentage, 2) ?>%
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-3">
                                                <strong>Delivery</strong>
                                                <br>
                                                <?= $response->delivery_days ?? '-' ?> days
                                            </div>
                                            <div class="col-md-3">
                                                <strong>Warranty</strong>
                                                <br>
                                                <?= $response->warranty_months ?? '-' ?> months
                                            </div>
                                        </div>
                                        
                                        <?php if ($response->payment_terms): ?>
                                            <div class="mt-3">
                                                <strong>Payment Terms:</strong>
                                                <p class="text-muted"><?= nl2br($response->payment_terms) ?></p>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($response->technical_notes): ?>
                                            <div class="mt-3">
                                                <strong>Technical Notes:</strong>
                                                <p class="text-muted"><?= nl2br($response->technical_notes) ?></p>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($response->review_notes): ?>
                                            <div class="mt-3 p-3 bg-light rounded">
                                                <strong>Review Notes:</strong>
                                                <p class="mb-0"><?= nl2br($response->review_notes) ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="timeline-footer">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewResponseDetail('<?= $response->id_response ?>')">
                                            <i class="fe-eye"></i> View Details
                                        </button>
                                        
                                        <?php if ($response->revised_financial_proposal): ?>
                                            <a href="<?= base_url('uploads/negotiation/responses/' . $response->revised_financial_proposal) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fe-file-text"></i> Financial Proposal
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($response->revised_technical_proposal): ?>
                                            <a href="<?= base_url('uploads/negotiation/responses/' . $response->revised_technical_proposal) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-success">
                                                <i class="fe-file-text"></i> Technical Proposal
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($response->supporting_documents): ?>
                                            <?php $docs = json_decode($response->supporting_documents, true); ?>
                                            <?php if ($docs && is_array($docs)): ?>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-toggle="dropdown">
                                                        <i class="fe-paperclip"></i> Documents (<?= count($docs) ?>)
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <?php foreach ($docs as $doc): ?>
                                                            <a class="dropdown-item" href="<?= base_url('uploads/negotiation/responses/' . $doc) ?>" target="_blank">
                                                                <i class="fe-file"></i> <?= $doc ?>
                                                            </a>
                                                        <?php endforeach; ?>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <div>
                            <i class="fe-flag bg-gray"></i>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="fe-info"></i>
                            You haven't submitted any responses yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Summary Statistics -->
<div class="row">
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fe-message-circle fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 text-white"><?= count($history) ?></h4>
                        <p class="mb-0">Total Responses</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fe-check fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 text-white"><?= count(array_filter($history, function($h) { return $h->status === 'accepted'; })) ?></h4>
                        <p class="mb-0">Accepted</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fe-dollar-sign fa-2x"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 text-white" style="font-size: 14px;">
                            <?php if (!empty($history)): ?>
                                Rp <?= number_format(min(array_column($history, 'revised_total_price'))) ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </h5>
                        <p class="mb-0">Best Price</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 col-sm-6 col-12">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fe-percent fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 text-white">
                            <?php if (!empty($history)): ?>
                                <?php $best_discount = min(array_filter(array_column($history, 'price_change_percentage'))); ?>
                                <?= number_format(abs($best_discount), 2) ?>%
                            <?php else: ?>
                                0.00%
                            <?php endif; ?>
                        </h4>
                        <p class="mb-0">Best Discount</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Response Detail Modal -->
<div class="modal fade" id="responseDetailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Response Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="responseDetailContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewResponseDetail(responseId) {
    $('#responseDetailModal').modal('show');
    $('#responseDetailContent').html('<div class="text-center"><i class="fe-loader"></i> Loading...</div>');
    
    // Simulate loading response details
    setTimeout(() => {
        var detailHtml = `
            <div class="row">
                <div class="col-md-12">
                    <h5>Response Information</h5>
                    <p>Detailed response information would be loaded here from the server.</p>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th>Response ID</th>
                                <td>` + responseId + `</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge badge-success">Submitted</span></td>
                            </tr>
                            <tr>
                                <th>Submission Date</th>
                                <td>` + new Date().toLocaleString() + `</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        `;
        
        $('#responseDetailContent').html(detailHtml);
    }, 1000);
}

// Auto-refresh timeline every 2 minutes
setInterval(function() {
    // Optionally refresh the page to get latest data
    // location.reload();
}, 120000);
</script>

<style>
.timeline {
    position: relative;
    margin: 0 0 30px 0;
    padding: 0;
    list-style: none;
}

.timeline:before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    left: 30px;
    width: 4px;
    background: #dee2e6;
}

.timeline > div {
    margin-bottom: 15px;
    position: relative;
}

.timeline .time-label > span {
    font-weight: 600;
    color: #fff;
    font-size: 16px;
    padding: 5px 10px;
    display: inline-block;
    border-radius: 4px;
    margin-left: 15px;
}

.timeline-item {
    display: block;
    margin-left: 60px;
    margin-right: 15px;
    margin-top: 0;
    color: #495057;
    border-radius: 8px;
    padding: 0;
    background: #fff;
    border-left: 3px solid #dee2e6;
    box-shadow: 0 1px 3px rgba(0,0,0,.12), 0 1px 2px rgba(0,0,0,.24);
}

.timeline-item > .time {
    color: #999;
    float: right;
    padding: 10px;
    font-size: 12px;
}

.timeline-item > .timeline-header {
    margin: 0;
    color: #555;
    border-bottom: 1px solid #f4f4f4;
    padding: 10px;
    font-size: 16px;
    line-height: 1.1;
}

.timeline-item > .timeline-body,
.timeline-item > .timeline-footer {
    padding: 10px;
}

.timeline i {
    width: 30px;
    height: 30px;
    font-size: 15px;
    line-height: 30px;
    position: absolute;
    color: #666;
    background: #d2d6de;
    border-radius: 50%;
    text-align: center;
    left: 18px;
    top: 0;
}

/* Statistics Cards */
.row .card {
    margin-bottom: 20px;
}

.card-body .d-flex {
    align-items: center !important;
}

.card-body h4, 
.card-body h5 {
    font-weight: 600;
}

.card-body p {
    font-size: 14px;
    opacity: 0.9;
}
</style>