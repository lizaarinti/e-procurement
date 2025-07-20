<style>
/* Fix for SweetAlert2 modal centering */
.swal2-container {
    z-index: 9999 !important;
}

.swal2-popup {
    font-family: inherit;
}

.swal2-confirm, .swal2-cancel {
    min-width: 100px;
}

/* Ensure text is centered in success modals */
.swal2-popup.swal2-modal {
    text-align: center !important;
}

.swal2-title {
    text-align: center !important;
}

.swal2-html-container {
    text-align: center !important;
}

.swal2-content {
    text-align: center !important;
}

/* Exception for left-aligned form content */
.swal2-html-container .form-group {
    text-align: left !important;
}

/* Button Animation Effects */
.btn-hover-effect {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0, 123, 255, 0.3);
    transition: all 0.3s ease;
}

.btn-click-effect {
    transform: scale(0.95);
    transition: transform 0.1s ease;
}

/* Enhanced Send Message Button */
[data-target="#sendMessageModal"] {
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

[data-target="#sendMessageModal"]:before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

[data-target="#sendMessageModal"]:hover:before {
    width: 300px;
    height: 300px;
}

/* Pulse animation for urgent messages */
.btn-primary.urgent-pulse {
    animation: urgentPulse 1.5s infinite;
}

@keyframes urgentPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
    }
}

/* Accept/Reject Response Animation Styles */
.review-processing {
    position: relative;
    overflow: hidden;
}

.review-processing::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Enhanced spinner for review process */
.spinner-border.review-spinner {
    border-width: 4px;
    animation: spin 1s linear infinite, pulse 2s ease-in-out infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1) rotate(0deg); }
    50% { opacity: 0.7; transform: scale(1.1) rotate(180deg); }
}

/* Success checkmark animation */
.success-checkmark {
    width: 80px;
    height: 80px;
    margin: 0 auto;
}

.success-checkmark circle {
    stroke-dasharray: 166;
    stroke-dashoffset: 166;
    stroke-width: 2;
    stroke: #4CAF50;
    fill: none;
    animation: circle-draw 0.6s ease-in-out forwards;
}

.success-checkmark path {
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    stroke: #4CAF50;
    fill: none;
    animation: checkmark-draw 0.3s 0.6s ease-in-out forwards;
}

@keyframes circle-draw {
    to { stroke-dashoffset: 0; }
}

@keyframes checkmark-draw {
    to { stroke-dashoffset: 0; }
}

/* Send Message Loading Animation Styles */
.send-message-loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 123, 255, 0.9), rgba(40, 167, 69, 0.9));
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    animation: overlayFadeIn 0.5s ease-out;
}

.send-message-loading-content {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    text-align: center;
    max-width: 400px;
    width: 90%;
    animation: contentSlideUp 0.6s ease-out;
}

.loading-animation-container {
    position: relative;
    height: 120px;
    margin-bottom: 20px;
}

/* Message Bubble Animation */
.message-bubble-animation {
    position: absolute;
    top: 50%;
    left: 20%;
    transform: translateY(-50%);
}

.bubble {
    width: 12px;
    height: 12px;
    background: #007bff;
    border-radius: 50%;
    position: absolute;
    animation: bubbleFloat 1.5s ease-in-out infinite;
}

.bubble-1 {
    animation-delay: 0s;
    left: 0;
}

.bubble-2 {
    animation-delay: 0.3s;
    left: 20px;
    background: #28a745;
}

.bubble-3 {
    animation-delay: 0.6s;
    left: 40px;
    background: #ffc107;
}

/* Paper Plane Animation */
.paper-plane-animation {
    position: absolute;
    top: 50%;
    right: 20%;
    transform: translateY(-50%);
    font-size: 2.5rem;
    color: #007bff;
    animation: planeFly 2s ease-in-out infinite;
}

.paper-plane-animation.success {
    color: #28a745;
    animation: planeSuccess 0.8s ease-out;
}

/* Loading Steps */
.loading-steps {
    text-align: left;
    margin: 20px 0;
}

.loading-steps .step {
    display: flex;
    align-items: center;
    padding: 8px 0;
    color: #6c757d;
    font-size: 14px;
    transition: all 0.3s ease;
    opacity: 0.5;
}

.loading-steps .step.active {
    color: #007bff;
    font-weight: 600;
    opacity: 1;
    transform: translateX(10px);
}

.loading-steps .step i {
    margin-right: 10px;
    width: 20px;
    transition: all 0.3s ease;
}

.loading-steps .step.active i {
    animation: iconPulse 0.6s ease-out;
    color: #007bff;
}

.loading-title {
    color: #2c3e50;
    font-weight: 600;
    margin-bottom: 20px;
    animation: titlePulse 2s ease-in-out infinite;
}

/* Enhanced Progress Bar */
.progress {
    height: 8px;
    background: #e9ecef;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

.progress-bar {
    background: linear-gradient(90deg, #007bff, #28a745, #17a2b8);
    background-size: 200% 100%;
    animation: progressGradient 1.5s ease infinite;
    transition: width 0.6s ease;
}

/* Keyframe Animations */
@keyframes overlayFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes contentSlideUp {
    from { 
        opacity: 0; 
        transform: translateY(50px) scale(0.9); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

@keyframes bubbleFloat {
    0%, 100% { 
        transform: translateY(0) scale(1); 
        opacity: 0.7;
    }
    50% { 
        transform: translateY(-20px) scale(1.2); 
        opacity: 1;
    }
}

@keyframes planeFly {
    0% { 
        transform: translateY(-50%) translateX(0) rotate(0deg); 
    }
    25% { 
        transform: translateY(-50%) translateX(10px) rotate(15deg); 
    }
    75% { 
        transform: translateY(-50%) translateX(-5px) rotate(-10deg); 
    }
    100% { 
        transform: translateY(-50%) translateX(0) rotate(0deg); 
    }
}

@keyframes planeSuccess {
    0% { 
        transform: translateY(-50%) scale(1) rotate(0deg); 
    }
    50% { 
        transform: translateY(-50%) scale(1.3) rotate(360deg); 
    }
    100% { 
        transform: translateY(-50%) scale(1.1) rotate(360deg); 
    }
}

@keyframes iconPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.3); }
    100% { transform: scale(1); }
}

@keyframes titlePulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.8; }
}

@keyframes progressGradient {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Success State */
.message-bubble-animation.success .bubble {
    background: #28a745;
    animation: bubbleSuccess 0.8s ease-out;
}

@keyframes bubbleSuccess {
    0% { transform: scale(1); }
    50% { transform: scale(1.5); }
    100% { transform: scale(1); }
}

/* Responsive Design */
@media (max-width: 768px) {
    .send-message-loading-content {
        padding: 30px 20px;
        margin: 20px;
    }
    
    .loading-animation-container {
        height: 80px;
    }
    
    .paper-plane-animation {
        font-size: 2rem;
    }
    
    .loading-steps .step {
        font-size: 13px;
    }
}
</style>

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
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('tender_negotiation/detail/' . $round->id_negotiation) ?>">Detail</a>
                    </li>
                    <li class="breadcrumb-item active">Round <?= $round->round_number ?></li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-circle mr-1"></i> Round <?= $round->round_number ?>: <?= $round->title ?>
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <!-- Round Information -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle"></i> Round Information
                </h5>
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
                                    <?php if (strtotime($round->deadline) < time() && $round->status === 'active'): ?>
                                        <i class="fas fa-exclamation-triangle text-danger" title="Deadline passed"></i>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Created By:</strong></td>
                                <td><?= $round->created_by_name ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Negotiation:</strong></td>
                                <td>
                                    <a href="<?= base_url('tender_negotiation/detail/' . $round->id_negotiation) ?>">
                                        <?= $round->negotiation_title ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Tender:</strong></td>
                                <td>
                                    <a href="<?= base_url('admin_tender/detail/' . $round->id_tender) ?>">
                                        <?= $round->tender_number ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Parameters:</strong></td>
                                <td>
                                    <?php
                                    $params = json_decode($round->parameters, true);
                                    echo $params ? implode(', ', $params) : 'All parameters';
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>End Date:</strong></td>
                                <td><?= $round->end_date ? date('d/m/Y H:i', strtotime($round->end_date)) : 'Not completed' ?></td>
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

                <!-- Action Buttons -->
                <div class="mt-4">
                    <?php if ($round->status === 'draft'): ?>
                        <button class="btn btn-success" onclick="startRound('<?= $round->id_round ?>')">
                            <i class="fas fa-play"></i> Start Round
                        </button>
                    <?php endif; ?>

                    <?php if ($round->status === 'active'): ?>
                        <button class="btn btn-warning" onclick="completeRound('<?= $round->id_round ?>')">
                            <i class="fas fa-check"></i> Complete Round
                        </button>
                        <button class="btn btn-info" onclick="extendDeadline('<?= $round->id_round ?>')">
                            <i class="fas fa-calendar-plus"></i> Extend Deadline
                        </button>
                    <?php endif; ?>

                    <button class="btn btn-primary" data-toggle="modal" data-target="#sendMessageModal">
                        <i class="fas fa-envelope"></i> Send Message
                    </button>
                    <button class="btn btn-secondary" onclick="exportRoundData()">
                        <i class="fas fa-download"></i> Export Data
                    </button>
                </div>
            </div>
        </div>

        <!-- Vendor Responses -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-reply"></i> Vendor Responses
                    <span class="badge badge-info"><?= count($responses) ?> responses</span>
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" onclick="refreshResponses()">
                        <i class="fas fa-sync"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <?php if (!empty($responses)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped" id="responsesTable">
                            <thead>
                                <tr>
                                    <th>Vendor</th>
                                    <th>Status</th>
                                    <th>Original Price</th>
                                    <th>Revised Price</th>
                                    <th>Price Change</th>
                                    <?php if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                        <!-- Untuk Jasa Konsultasi/Konstruksi -->
                                        <th>Timeline</th>
                                        <th>Team Size</th>
                                    <?php else: ?>
                                        <!-- Untuk Barang/Jasa -->
                                        <th>Delivery</th>
                                        <th>Warranty</th>
                                    <?php endif; ?>
                                    <th>Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($responses as $response): ?>
                                    <tr>
                                        <td>
                                            <strong><?= $response->company_name ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge badge-<?= $response->status === 'submitted' ? 'success' : ($response->status === 'under_review' ? 'warning' : ($response->status === 'accepted' ? 'info' : 'secondary')) ?>">
                                                <?= ucfirst($response->status) ?>
                                            </span>
                                        </td>
                                        <td>Rp <?= number_format($response->original_price) ?></td>
                                        <td>
                                            <strong>Rp <?= number_format($response->revised_total_price) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($response->price_change_percentage): ?>
                                                <span class="badge badge-<?= $response->price_change_percentage < 0 ? 'success' : 'danger' ?>">
                                                    <?= $response->price_change_percentage > 0 ? '+' : '' ?><?= number_format($response->price_change_percentage, 2) ?>%
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <?php if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                            <!-- Untuk Jasa Konsultasi/Konstruksi -->
                                            <td>
                                                <?= $response->estimated_duration ?? '-' ?> 
                                                <?= $response->duration_unit ?? 'days' ?>
                                                <?php if (!empty($response->original_duration) && $response->estimated_duration != $response->original_duration): ?>
                                                    <br><small class="text-muted">(was <?= $response->original_duration ?> <?= $response->original_duration_unit ?? 'days' ?>)</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= $response->team_size ?? '-' ?> people
                                                <?php if (!empty($response->original_team_size) && $response->team_size != $response->original_team_size): ?>
                                                    <br><small class="text-muted">(was <?= $response->original_team_size ?>)</small>
                                                <?php endif; ?>
                                            </td>
                                        <?php else: ?>
                                            <!-- Untuk Barang/Jasa -->
                                            <td>
                                                <?= $response->delivery_days ?> days
                                                <?php if ($response->original_delivery && $response->delivery_days != $response->original_delivery): ?>
                                                    <br><small class="text-muted">(was <?= $response->original_delivery ?>)</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= $response->warranty_months ?> months
                                                <?php if ($response->original_warranty && $response->warranty_months != $response->original_warranty): ?>
                                                    <br><small class="text-muted">(was <?= $response->original_warranty ?>)</small>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                        <?php if (false): ?>
                                            <!-- Old consultation section - keeping for reference -->
                                            <td>
                                                <?php if (isset($response->work_duration_months)): ?>
                                                    <?= $response->work_duration_months ?> months
                                                <?php elseif (isset($response->delivery_days)): ?>
                                                    <?= ceil($response->delivery_days / 30) ?> months
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (isset($response->team_size)): ?>
                                                    <?= $response->team_size ?> persons
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        <?php endif; ?>
                                        <td>
                                            <?= $response->submitted_at ? date('d/m/Y H:i', strtotime($response->submitted_at)) : 'Not submitted' ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-info" onclick="viewResponse('<?= $response->id_response ?>')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <?php if ($response->status === 'submitted'): ?>
                                                    <button class="btn btn-outline-success" onclick="reviewResponse('<?= $response->id_response ?>', 'accepted')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" onclick="reviewResponse('<?= $response->id_response ?>', 'rejected')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        No responses have been submitted yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Round Statistics -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Round Statistics
                </h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <div class="info-box bg-info">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Total Responses</span>
                                <span class="info-box-number text-white"><?= $statistics->total_responses ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-success">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Submitted</span>
                                <span class="info-box-number text-white"><?= $statistics->submitted_responses ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-warning">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Under Review</span>
                                <span class="info-box-number text-white"><?= $statistics->under_review ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box bg-primary">
                            <div class="info-box-content py-2">
                                <span class="info-box-text text-white">Accepted</span>
                                <span class="info-box-number text-white"><?= $statistics->accepted_responses ?? 0 ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($statistics->total_responses > 0): ?>
                    <hr>
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td><strong>Best Price:</strong></td>
                            <td>Rp <?= number_format($statistics->min_price) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Highest Price:</strong></td>
                            <td>Rp <?= number_format($statistics->max_price) ?></td>
                        </tr>
                        <tr>
                            <td><strong>Average Price:</strong></td>
                            <td>Rp <?= number_format($statistics->avg_revised_price) ?></td>
                        </tr>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Price Comparison -->
        <?php if (!empty($comparison)): ?>
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-balance-scale"></i> Price Comparison
                    </h3>
                </div>
                <div class="card-body">
                    <canvas id="priceComparisonChart" style="height: 300px;"></canvas>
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
                <!-- Messages will be loaded here -->
            </div>
            <div class="card-footer">
                <button class="btn btn-sm btn-primary btn-block" data-toggle="modal" data-target="#sendMessageModal">
                    <i class="fas fa-envelope"></i> Send Message
                </button>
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

<!-- Review Response Modal -->
<div class="modal fade" id="reviewResponseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="reviewResponseForm">
                <div class="modal-header">
                    <h4 class="modal-title">Review Response</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_response" id="review_response_id">
                    <input type="hidden" name="status" id="review_status">

                    <div class="alert" id="review_alert">
                        <!-- Alert content will be set by JavaScript -->
                    </div>

                    <div class="form-group">
                        <label>Review Notes</label>
                        <textarea class="form-control" name="review_notes" rows="4"
                            placeholder="Add your review comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="review_confirm_btn">
                        <!-- Button text and class will be set by JavaScript -->
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#responsesTable').DataTable({
            responsive: true,
            pageLength: 10,
            order: [
                [7, 'desc']
            ], // Sort by submitted date
            language: {
                emptyTable: "No responses submitted yet"
            }
        });

        loadRoundMessages();
        <?php if (!empty($comparison)): ?>
            loadPriceComparisonChart();
        <?php endif; ?>

        // Refresh messages every 30 seconds
        setInterval(loadRoundMessages, 30000);
    });

    function loadRoundMessages() {
        $('#roundMessagesContainer').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading messages...</div>');
        
        $.get('<?= base_url('tender_negotiation/get_round_messages/' . $round->id_round) ?>', function(response) {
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

    function loadPriceComparisonChart() {
        var comparisonData = <?= json_encode($comparison) ?>;

        var ctx = document.getElementById('priceComparisonChart').getContext('2d');
        var chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: comparisonData.map(item => item.company_name),
                datasets: [{
                    label: 'Original Price',
                    data: comparisonData.map(item => item.original_price),
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }, {
                    label: 'Revised Price',
                    data: comparisonData.map(item => item.revised_total_price),
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'Price Comparison by Vendor'
                    },
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
    }

    function startRound(id) {
        Swal.fire({
            title: 'Start Round?',
            text: 'This will notify participants and activate the round.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, start it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/start_round/') ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.status) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Unknown error', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to start round: ' + error, 'error');
                    }
                });
            }
        });
    }

    function completeRound(id) {
        Swal.fire({
            title: 'Complete Round?',
            text: 'This will mark the round as completed and move to the next phase.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, complete it!'
        }).then((result) => {
            if (result.value === true || result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/complete_round/') ?>' + id,
                    type: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.status) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Unknown error', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to complete round: ' + error, 'error');
                    }
                });
            }
        });
    }

    function extendDeadline(id) {
        Swal.fire({
            title: 'Extend Deadline',
            html: '<input type="datetime-local" id="new_deadline" class="swal2-input" value="<?= date('Y-m-d\TH:i', strtotime($round->deadline . ' +7 days')) ?>">',
            focusConfirm: false,
            preConfirm: () => {
                return document.getElementById('new_deadline').value;
            }
        }).then((result) => {
            if ((result.value || result.isConfirmed) && result.value) {
                $.ajax({
                    url: '<?= base_url('tender_negotiation/extend_deadline/') ?>' + id,
                    type: 'POST',
                    data: { new_deadline: result.value },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response.status) {
                            Swal.fire('Success', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Unknown error', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire('Error', 'Failed to extend deadline: ' + error, 'error');
                    }
                });
            }
        });
    }

    function viewResponse(id) {
        $('#responseDetailModal').modal('show');
        $('#responseDetailContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');

        // Load response details
        $.get('<?= base_url('tender_negotiation/get_response_detail/') ?>' + id, function(response) {
            var result = JSON.parse(response);
            if (result.status) {
                $('#responseDetailContent').html(result.html);
            } else {
                $('#responseDetailContent').html('<div class="alert alert-danger">Failed to load response details.</div>');
            }
        });
    }

    function reviewResponse(id, status) {
        $('#review_response_id').val(id);
        $('#review_status').val(status);

        if (status === 'accepted') {
            $('#review_alert').removeClass('alert-danger').addClass('alert-success');
            $('#review_alert').html('<i class="fas fa-check-circle"></i> You are accepting this response.');
            $('#review_confirm_btn').removeClass('btn-danger').addClass('btn-success');
            $('#review_confirm_btn').html('<i class="fas fa-check"></i> Accept Response');
        } else {
            $('#review_alert').removeClass('alert-success').addClass('alert-danger');
            $('#review_alert').html('<i class="fas fa-times-circle"></i> You are rejecting this response.');
            $('#review_confirm_btn').removeClass('btn-success').addClass('btn-danger');
            $('#review_confirm_btn').html('<i class="fas fa-times"></i> Reject Response');
        }

        $('#reviewResponseModal').modal('show');
    }

    $('#reviewResponseForm').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        var isAccepting = $('#review_status').val() === 'accepted';
        var buttonText = isAccepting ? 'Accepting Response...' : 'Rejecting Response...';
        var originalBtnHtml = $('#review_confirm_btn').html();

        // Disable form elements and show loading animation
        $('#review_confirm_btn').prop('disabled', true)
            .addClass('review-processing')
            .html('<i class="fas fa-spinner fa-spin"></i> ' + buttonText);
        $('textarea[name="review_notes"]').prop('disabled', true);
        $('.modal-footer .btn-secondary').prop('disabled', true);

        // Show loading overlay with animation
        Swal.fire({
            title: isAccepting ? 'Processing Acceptance' : 'Processing Rejection',
            html: `
                <div class="text-center">
                    <div class="spinner-border review-spinner text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    <p class="mb-2">Please wait while we process your response...</p>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" 
                             style="width: 0%;" id="review-progress"></div>
                    </div>
                </div>
            `,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                // Animate progress bar
                let progress = 0;
                const progressInterval = setInterval(() => {
                    progress += Math.random() * 30;
                    if (progress > 90) progress = 90;
                    $('#review-progress').css('width', progress + '%');
                }, 500);

                // Store interval ID to clear later
                Swal.getPopup().progressInterval = progressInterval;
            }
        });

        $.post('<?= base_url('tender_negotiation/review_response') ?>', formData)
            .done(function(response) {
                var result = JSON.parse(response);
                
                // Clear progress interval
                if (Swal.getPopup() && Swal.getPopup().progressInterval) {
                    clearInterval(Swal.getPopup().progressInterval);
                }

                // Complete progress bar
                $('#review-progress').css('width', '100%');

                setTimeout(() => {
                    if (result.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: result.message,
                            showConfirmButton: true,
                            confirmButtonText: 'OK',
                            timer: 3000,
                            timerProgressBar: true
                        }).then(() => {
                            $('#reviewResponseModal').modal('hide');
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: result.message,
                            showConfirmButton: true
                        });
                        
                        // Re-enable form elements
                        $('#review_confirm_btn').prop('disabled', false)
                            .removeClass('review-processing')
                            .html(originalBtnHtml);
                        $('textarea[name="review_notes"]').prop('disabled', false);
                        $('.modal-footer .btn-secondary').prop('disabled', false);
                    }
                }, 500);
            })
            .fail(function() {
                // Clear progress interval
                if (Swal.getPopup() && Swal.getPopup().progressInterval) {
                    clearInterval(Swal.getPopup().progressInterval);
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error!',
                    text: 'Failed to process your request. Please try again.',
                    showConfirmButton: true
                });
                
                // Re-enable form elements
                $('#review_confirm_btn').prop('disabled', false).html(originalBtnHtml);
                $('textarea[name="review_notes"]').prop('disabled', false);
                $('.modal-footer .btn-secondary').prop('disabled', false);
            });
    });

    function sendRoundMessage() {
        
        Swal.fire({
            title: 'Send Round Message',
            html: `
                <div class="form-group text-left">
                    <label for="swal-recipient">Send to:</label>
                    <select id="swal-recipient" class="swal2-select form-control">
                        <option value="all_participants">All Participants</option>
                        <?php foreach ($responses as $response): ?>
                            <option value="<?= $response->id_vendor ?>"><?= $response->company_name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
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
                const recipient = document.getElementById('swal-recipient').value;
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
                    recipient: recipient,
                    subject: subject,
                    message: message
                }
            }
        }).then((result) => {
            if ((result.value || result.isConfirmed) && (result.isConfirmed !== false)) {
                var formData = {
                    id_negotiation: '<?= $round->id_negotiation ?>',
                    id_round: '<?= $round->id_round ?>',
                    recipient_type: result.value.recipient === 'all_participants' ? 'all_participants' : 'vendor',
                    recipient_id: result.value.recipient === 'all_participants' ? null : result.value.recipient,
                    subject: result.value.subject,
                    message: result.value.message,
                    message_type: 'general'
                };

                $.post('<?= base_url('tender_negotiation/send_message') ?>', formData)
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

    function refreshResponses() {
        location.reload();
    }

    function exportRoundData() {
        window.location.href = '<?= base_url('tender_negotiation/export_round_data/' . $round->id_round) ?>';
    }
    
    // Function for modal compatibility
    function loadMessages() {
        loadRoundMessages();
    }
    
    // Add loading effect to send message buttons
    $(document).ready(function() {
        // Add hover effect to send message buttons
        $('[data-target="#sendMessageModal"]').hover(
            function() {
                $(this).addClass('btn-hover-effect');
            },
            function() {
                $(this).removeClass('btn-hover-effect');
            }
        );
        
        // Add click animation
        $('[data-target="#sendMessageModal"]').on('click', function() {
            $(this).addClass('btn-click-effect');
            setTimeout(() => {
                $(this).removeClass('btn-click-effect');
            }, 200);
        });
        
        // Handle send message modal form submission
        $('#sendMessageForm').on('submit', function(e) {
            e.preventDefault();
            
            var formData = new FormData(this);
            var $btn = $('#sendMessageBtn');
            var $btnText = $btn.find('.btn-text');
            var $btnLoading = $btn.find('.btn-loading');
            
            // Show loading state
            $btnText.addClass('d-none');
            $btnLoading.removeClass('d-none');
            $btn.prop('disabled', true);
            
            // Show fancy loading overlay
            showSendMessageLoading();
            
            $.ajax({
                url: '<?= base_url('tender_negotiation/send_message') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(response) {
                    if (response.status) {
                        // Update loading to success state
                        updateLoadingToSuccess();
                        
                        setTimeout(function() {
                            hideSendMessageLoading();
                            $('#sendMessageModal').modal('hide');
                            $('#sendMessageForm')[0].reset();
                            
                            // Show success notification
                            Swal.fire({
                                icon: 'success',
                                title: 'Message Sent!',
                                text: 'Your message has been delivered successfully',
                                showConfirmButton: false,
                                timer: 2000,
                                toast: true,
                                position: 'top-end'
                            });
                            
                            // Auto refresh messages and page content
                            loadRoundMessages();
                            
                            // Refresh page content after a short delay
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        }, 1500);
                    } else {
                        hideSendMessageLoading();
                        Swal.fire('Error', response.message || 'Failed to send message', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    hideSendMessageLoading();
                    Swal.fire('Error', 'Failed to send message. Please try again.', 'error');
                },
                complete: function() {
                    // Reset button state
                    $btnText.removeClass('d-none');
                    $btnLoading.addClass('d-none');
                    $btn.prop('disabled', false);
                }
            });
        });
    });
    
    // Fancy loading functions for send message
    function showSendMessageLoading() {
        var loadingHTML = `
            <div id="sendMessageLoadingOverlay" class="send-message-loading-overlay">
                <div class="send-message-loading-content">
                    <div class="loading-animation-container">
                        <div class="message-bubble-animation">
                            <div class="bubble bubble-1"></div>
                            <div class="bubble bubble-2"></div>
                            <div class="bubble bubble-3"></div>
                        </div>
                        <div class="paper-plane-animation">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                    </div>
                    <h5 class="loading-title">Sending Message...</h5>
                    <div class="loading-steps">
                        <div class="step active" id="step-1">
                            <i class="fas fa-edit"></i> Processing message content
                        </div>
                        <div class="step" id="step-2">
                            <i class="fas fa-upload"></i> Uploading attachments
                        </div>
                        <div class="step" id="step-3">
                            <i class="fas fa-envelope"></i> Delivering to recipients
                        </div>
                        <div class="step" id="step-4">
                            <i class="fas fa-check-circle"></i> Message sent successfully
                        </div>
                    </div>
                    <div class="progress mt-3">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             role="progressbar" style="width: 25%" id="sendingProgress"></div>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(loadingHTML);
        
        // Animate progress through steps
        setTimeout(() => $('#step-2').addClass('active') && updateProgress(50), 800);
        setTimeout(() => $('#step-3').addClass('active') && updateProgress(75), 1600);
    }
    
    function updateLoadingToSuccess() {
        $('#step-4').addClass('active');
        updateProgress(100);
        $('.loading-title').text('Message Sent Successfully!');
        $('.paper-plane-animation').addClass('success');
        $('.message-bubble-animation').addClass('success');
    }
    
    function hideSendMessageLoading() {
        $('#sendMessageLoadingOverlay').fadeOut(500, function() {
            $(this).remove();
        });
    }
    
    function updateProgress(percentage) {
        $('#sendingProgress').css('width', percentage + '%');
    }
    
    // Toggle vendor dropdown in send message modal
    function toggleVendorDropdown() {
        var recipientType = $('#recipientType').val();
        if (recipientType === 'vendor') {
            $('#specificVendorGroup').show();
            $('#recipientId').prop('required', true);
        } else {
            $('#specificVendorGroup').hide();
            $('#recipientId').prop('required', false);
        }
    }
</script>

<!-- Send Message Modal -->
<?php $this->load->view('admin/negotiation/modals/send_message_modal') ?>