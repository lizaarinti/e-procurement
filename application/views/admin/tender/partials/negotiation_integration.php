<?php if (isset($can_start_negotiation) && isset($existing_negotiations)): ?>
    <!-- Negotiation Integration Section -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-handshake"></i> Negotiation Management
            </h3>
        </div>
        <div class="card-body">
            <?php if (!empty($existing_negotiations)): ?>
                <!-- Existing Negotiations -->
                <div class="alert alert-info">
                    <strong>Existing Negotiations Found</strong>
                </div>
                
                <?php foreach ($existing_negotiations as $negotiation): ?>
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5>
                                        <a href="<?= base_url('tender_negotiation/detail/' . $negotiation->id_negotiation) ?>">
                                            <?= $negotiation->negotiation_title ?>
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-2"><?= $negotiation->id_negotiation ?></p>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar"></i> 
                                        <?= date('d/m/Y H:i', strtotime($negotiation->start_date)) ?> - 
                                        <?= date('d/m/Y H:i', strtotime($negotiation->deadline)) ?>
                                    </small>
                                </div>
                                <div class="col-md-4 text-right">
                                    <span class="badge badge-<?= $negotiation->status === 'active' ? 'success' : ($negotiation->status === 'completed' ? 'info' : 'secondary') ?> mb-2">
                                        <?= ucfirst($negotiation->status) ?>
                                    </span>
                                    <br>
                                    <small class="text-muted">
                                        <?= $negotiation->total_participants ?> participants
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                
            <?php elseif ($can_start_negotiation['can_start']): ?>
                <!-- Can Start Negotiation -->
                <div class="alert alert-success">
                    <h5><i class="fas fa-check-circle"></i> Ready for Negotiation</h5>
                    <p>This tender has completed evaluation and is ready to start the negotiation process.</p>
                </div>
                
                <div class="text-center">
                    <a href="<?= base_url('tender_negotiation/create/' . $tender->id_tender) ?>" 
                       class="btn btn-success btn-lg">
                        <i class="fas fa-handshake"></i> Start Negotiation
                    </a>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <h6>What happens next?</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-users text-info"></i> Select top performing vendors</li>
                            <li><i class="fas fa-envelope text-info"></i> Send negotiation invitations</li>
                            <li><i class="fas fa-comments text-info"></i> Facilitate vendor communications</li>
                            <li><i class="fas fa-chart-line text-info"></i> Track price improvements</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6>Benefits of Negotiation:</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-dollar-sign text-success"></i> Achieve better pricing</li>
                            <li><i class="fas fa-clock text-success"></i> Improve delivery terms</li>
                            <li><i class="fas fa-shield-alt text-success"></i> Enhance warranty conditions</li>
                            <li><i class="fas fa-handshake text-success"></i> Build vendor relationships</li>
                        </ul>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Cannot Start Negotiation -->
                <div class="alert alert-warning">
                    <h5><i class="fas fa-exclamation-triangle"></i> Negotiation Not Available</h5>
                    <p><strong>Reason:</strong> <?= $can_start_negotiation['reason'] ?></p>
                </div>
                
                <?php if (strpos($can_start_negotiation['reason'], 'evaluation') !== false): ?>
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6>To enable negotiation:</h6>
                            <ol>
                                <li>Complete vendor quotation evaluation</li>
                                <li>Update tender status to "evaluation_completed"</li>
                                <li>Ensure at least 2 qualified vendors</li>
                                <li>Return to this page to start negotiation</li>
                            </ol>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>