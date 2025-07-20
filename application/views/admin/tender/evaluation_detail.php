<?php

/**
 * View: Detail Evaluasi Quotation
 */
?>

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
</style>

<!-- Breadcrumb & Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('tender_evaluation') ?>">Evaluasi Tender</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Evaluasi</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-eye mr-1"></i> Detail Evaluasi Quotation
            </h4>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <a href="<?= base_url('tender_evaluation/dashboard/' . $quotation->id_tender) ?>"
                class="btn btn-secondary">
                <i class="fe-arrow-left"></i> Back to Dashboard
            </a>
            <a href="<?= base_url('tender_evaluation/comparison/' . $quotation->id_tender) ?>"
                class="btn btn-info">
                <i class="fe-shuffle"></i> Compare All
            </a>
            <button type="button" class="btn btn-success" onclick="downloadPDF()">
                <i class="fe-download"></i> Download PDF
            </button>
        </div>
    </div>
</div>

<!-- Quotation Overview -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-file-text mr-1"></i> Quotation Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Vendor:</td>
                                <td><?= $quotation->company_name ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Contact Person:</td>
                                <td><?= $quotation->vendor_name ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Total Price:</td>
                                <td class="text-success font-weight-bold">
                                    Rp <?= number_format($quotation->total_price ?? 0, 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Submission Status:</td>
                                <td>
                                    <span class="badge badge-<?= $quotation->submission_status === 'submitted' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($quotation->submission_status) ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Submitted At:</td>
                                <td><?= $quotation->submitted_at ? date('d/m/Y H:i', strtotime($quotation->submitted_at)) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Payment Terms:</td>
                                <td><?= $quotation->payment_terms ?? 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Delivery Time:</td>
                                <td><?= $quotation->delivery_time ?? 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Warranty:</td>
                                <td><?= $quotation->warranty_period ?? 'N/A' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Score Summary -->
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card border-info">
            <div class="card-body text-center">
                <div class="score-circle mx-auto mb-3" style="background: conic-gradient(#17a2b8 0deg <?= $technical_score * 3.6 ?>deg, #e9ecef <?= $technical_score * 3.6 ?>deg 360deg);">
                    <div class="score-inner">
                        <h3 class="text-info mb-0"><?= number_format($technical_score, 1) ?></h3>
                        <small class="text-muted">/ 100</small>
                    </div>
                </div>
                <h6 class="text-info">Technical Score</h6>
                <p class="text-muted small"><?php 
                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                        echo 'Methodology & Solution';
                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                        echo 'Construction & Design';
                    } else {
                        echo 'Specifications & Quality';
                    }
                ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-success">
            <div class="card-body text-center">
                <div class="score-circle mx-auto mb-3" style="background: conic-gradient(#28a745 0deg <?= $financial_score * 3.6 ?>deg, #e9ecef <?= $financial_score * 3.6 ?>deg 360deg);">
                    <div class="score-inner">
                        <h3 class="text-success mb-0"><?= number_format($financial_score, 1) ?></h3>
                        <small class="text-muted">/ 100</small>
                    </div>
                </div>
                <h6 class="text-success">Financial Score</h6>
                <p class="text-muted small">Price & Payment Terms</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-warning">
            <div class="card-body text-center">
                <div class="score-circle mx-auto mb-3" style="background: conic-gradient(#ffc107 0deg <?= $vendor_score * 3.6 ?>deg, #e9ecef <?= $vendor_score * 3.6 ?>deg 360deg);">
                    <div class="score-inner">
                        <h3 class="text-warning mb-0"><?= number_format($vendor_score, 1) ?></h3>
                        <small class="text-muted">/ 100</small>
                    </div>
                </div>
                <h6 class="text-warning"><?php 
                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                        echo 'Team Score';
                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                        echo 'Company Score';
                    } else {
                        echo 'Vendor Score';
                    }
                ?></h6>
                <p class="text-muted small"><?php 
                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                        echo 'Team & Expertise';
                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                        echo 'Capability & Resources';
                    } else {
                        echo 'Experience & Profile';
                    }
                ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card border-primary">
            <div class="card-body text-center">
                <div class="score-circle mx-auto mb-3" style="background: conic-gradient(#007bff 0deg <?= $total_score * 3.6 ?>deg, #e9ecef <?= $total_score * 3.6 ?>deg 360deg);">
                    <div class="score-inner">
                        <h3 class="text-primary mb-0"><?= number_format($total_score, 1) ?></h3>
                        <small class="text-muted">/ 100</small>
                    </div>
                </div>
                <h6 class="text-primary">Total Score</h6>
                <p class="text-muted small">Weighted Average</p>
            </div>
        </div>
    </div>
</div>

<?php if ($tender->jenis_pengadaan === 'jasa_konsultasi' && !empty($consultation_phases)): ?>
<!-- Consultation Phases -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="card-title mb-0">
                    <i class="fe-layers mr-1"></i> Consultation Service Phases
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Phase Name</th>
                                <th width="35%">Deliverables</th>
                                <th width="10%">Duration</th>
                                <th width="15%">Cost</th>
                                <th width="10%">Payment %</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $total_cost = 0; $total_duration = 0; ?>
                            <?php foreach ($consultation_phases as $index => $phase): ?>
                                <?php 
                                    $total_cost += $phase->cost;
                                    $total_duration += $phase->duration_days;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= html_escape($phase->phase_name) ?></strong>
                                        <?php if (!empty($phase->description)): ?>
                                            <br><small class="text-muted"><?= html_escape($phase->description) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="deliverable-content">
                                            <?= nl2br(html_escape($phase->deliverables)) ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-info"><?= $phase->duration_days ?> days</span>
                                    </td>
                                    <td class="text-right">
                                        <strong>Rp <?= number_format($phase->cost, 0, ',', '.') ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success"><?= $phase->payment_percentage ?>%</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="thead-light">
                            <tr>
                                <th colspan="3" class="text-right">Total:</th>
                                <th class="text-center">
                                    <span class="badge badge-primary"><?= $total_duration ?> days</span>
                                </th>
                                <th class="text-right">
                                    <strong>Rp <?= number_format($total_cost, 0, ',', '.') ?></strong>
                                </th>
                                <th class="text-center">
                                    <span class="badge badge-info"><?= array_sum(array_column($consultation_phases, 'payment_percentage')) ?>%</span>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Detailed Breakdown -->
<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h6 class="card-title mb-0">
                    <i class="fe-settings mr-1"></i> Technical Assessment (<?= $criteria['technical']['weight'] ?>%)
                </h6>
            </div>
            <div class="card-body">
                <?php foreach ($criteria['technical']['criteria'] as $key => $criterion): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="font-weight-bold"><?= $criterion['name'] ?></small>
                            <small><?= $criterion['weight'] ?>%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info" style="width: 85%"></div>
                        </div>
                        <small class="text-muted"><?= $criterion['description'] ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h6 class="card-title mb-0">
                    <i class="fe-dollar-sign mr-1"></i> Financial Assessment (<?= $criteria['financial']['weight'] ?>%)
                </h6>
            </div>
            <div class="card-body">
                <?php foreach ($criteria['financial']['criteria'] as $key => $criterion): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="font-weight-bold"><?= $criterion['name'] ?></small>
                            <small><?= $criterion['weight'] ?>%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 80%"></div>
                        </div>
                        <small class="text-muted"><?= $criterion['description'] ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h6 class="card-title mb-0">
                    <i class="fe-users mr-1"></i> <?php 
                        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                            echo 'Team Assessment (' . $criteria['team_expertise']['weight'] . '%)';
                        } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                            echo 'Company Assessment (' . $criteria['company_capability']['weight'] . '%)';
                        } else {
                            echo 'Vendor Assessment (' . $criteria['vendor']['weight'] . '%)';
                        }
                    ?>
                </h6>
            </div>
            <div class="card-body">
                <?php 
                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                        $vendor_criteria = $criteria['team_expertise']['criteria'];
                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                        $vendor_criteria = $criteria['company_capability']['criteria'];
                    } else {
                        $vendor_criteria = $criteria['vendor']['criteria'];
                    }
                    foreach ($vendor_criteria as $key => $criterion): 
                ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <small class="font-weight-bold"><?= $criterion['name'] ?></small>
                            <small><?= $criterion['weight'] ?>%</small>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 75%"></div>
                        </div>
                        <small class="text-muted"><?= $criterion['description'] ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quotation Items -->
<?php if (isset($quotation->items) && !empty($quotation->items)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">
                        <i class="fe-list mr-1"></i> Quotation Items
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Device Type</th>
                                    <th width="15%">Brand</th>
                                    <th width="15%">Model</th>
                                    <th width="8%">Qty</th>
                                    <th width="12%">Monthly Price</th>
                                    <th width="10%">Period</th>
                                    <th width="15%">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($quotation->items as $index => $item): ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td><?= $item->device_type ?? 'N/A' ?></td>
                                        <td><?= $item->device_brand ?? 'N/A' ?></td>
                                        <td><?= $item->device_model ?? 'N/A' ?></td>
                                        <td class="text-center"><?= $item->quantity ?? 0 ?></td>
                                        <td class="text-right">
                                            Rp <?= number_format($item->monthly_rental_price ?? 0, 0, ',', '.') ?>
                                        </td>
                                        <td class="text-center"><?= $item->rental_period_months ?? 0 ?> months</td>
                                        <td class="text-right font-weight-bold">
                                            <?php
                                            $total = ($item->monthly_rental_price ?? 0) * ($item->quantity ?? 0) * ($item->rental_period_months ?? 0);
                                            ?>
                                            Rp <?= number_format($total, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Supporting Documents -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-file mr-1"></i> <?php 
                        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                            echo 'Dokumen Pendukung Konsultasi';
                        } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                            echo 'Dokumen Pendukung Konstruksi';
                        } else {
                            echo 'Supporting Documents';
                        }
                    ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($quotation->technical_proposal) || !empty($quotation->financial_proposal) || !empty($quotation->company_profile) || !empty($quotation->supporting_docs)): ?>
                    <div class="row">
                        <?php if (!empty($quotation->technical_proposal)): ?>
                            <div class="col-md-3">
                                <div class="text-center p-3 border rounded mb-3">
                                    <i class="fe-file-text fa-2x text-info mb-2"></i>
                                    <h6><?php 
                                        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                            echo 'Proposal Teknis & Metodologi';
                                        } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                            echo 'Dokumen Teknis & Desain';
                                        } else {
                                            echo 'Technical Proposal';
                                        }
                                    ?></h6>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->technical_proposal) ?>"
                                        class="btn btn-info btn-sm" target="_blank">
                                        <i class="fe-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($quotation->financial_proposal)): ?>
                            <div class="col-md-3">
                                <div class="text-center p-3 border rounded mb-3">
                                    <i class="fe-dollar-sign fa-2x text-success mb-2"></i>
                                    <h6><?php 
                                        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                            echo 'Proposal Keuangan & RAB';
                                        } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                            echo 'RAB & Rincian Biaya';
                                        } else {
                                            echo 'Financial Proposal';
                                        }
                                    ?></h6>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->financial_proposal) ?>"
                                        class="btn btn-success btn-sm" target="_blank">
                                        <i class="fe-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($quotation->company_profile)): ?>
                            <div class="col-md-3">
                                <div class="text-center p-3 border rounded mb-3">
                                    <i class="fe-users fa-2x text-warning mb-2"></i>
                                    <h6>Company Profile</h6>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->company_profile) ?>"
                                        class="btn btn-warning btn-sm" target="_blank">
                                        <i class="fe-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($quotation->supporting_docs)): ?>
                            <div class="col-md-3">
                                <div class="text-center p-3 border rounded mb-3">
                                    <i class="fe-paperclip fa-2x text-secondary mb-2"></i>
                                    <h6><?php 
                                        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                            echo 'Dokumen Pendukung Konsultasi';
                                        } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                            echo 'Dokumen Pendukung Konstruksi';
                                        } else {
                                            echo 'Supporting Documents';
                                        }
                                    ?></h6>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->supporting_docs) ?>"
                                        class="btn btn-secondary btn-sm" target="_blank">
                                        <i class="fe-download"></i> Download
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3">
                        <i class="fe-file fa-2x text-muted mb-2"></i>
                        <p class="text-muted">No supporting documents uploaded</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Evaluation Notes -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-edit mr-1"></i> Evaluation Notes
                </h5>
            </div>
            <div class="card-body">
                <form id="notesForm" method="POST" action="<?= base_url('tender_evaluation/save_notes') ?>">
                    <input type="hidden" name="id_quotation" value="<?= $quotation->id_quotation ?>">
                    <div class="form-group">
                        <textarea class="form-control" name="evaluation_notes" rows="5"
                            placeholder="Enter evaluation notes and comments..."><?= $quotation->evaluation_notes ?? '' ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fe-save"></i> Save Notes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
    function downloadPDF() {
        Swal.fire({
            title: 'Generate PDF Report?',
            text: 'This will create a detailed evaluation report',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Generate',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                window.location.href = '<?= base_url('tender_evaluation/export_pdf/' . $quotation->id_quotation) ?>';
            }
        });
    }

    // Auto-save notes
    $('#notesForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status) {
                    Swal.fire('Success', response.message, 'success');
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to save notes', 'error');
            }
        });
    });
</script>

<style>
    .score-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .score-inner {
        width: 70px;
        height: 70px;
        background: white;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .progress {
        background-color: #e9ecef;
    }

    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: 1px solid #e3e6f0;
    }

    .table-borderless td {
        border: none;
        padding: 0.5rem 0;
    }

    @media (max-width: 768px) {
        .score-circle {
            width: 80px;
            height: 80px;
        }

        .score-inner {
            width: 60px;
            height: 60px;
        }

        .score-inner h3 {
            font-size: 1.2rem;
        }
    }
</style>