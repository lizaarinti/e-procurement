<?php
/**
 * View: Comparison Matrix Evaluasi Tender
 */
?>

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
                    <li class="breadcrumb-item active">Comparison Matrix</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-shuffle mr-1"></i> Comparison Matrix - <?= $tender->tender_number ?>
            </h4>
        </div>
    </div>
</div>

<!-- Tender Information -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-info mr-1"></i> Tender Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Tender Number:</td>
                                <td><?= $tender->tender_number ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Title:</td>
                                <td><?= $tender->title ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Category:</td>
                                <td><?= $tender->jenis_pengadaan ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">HPS:</td>
                                <td class="text-success font-weight-bold">Rp <?= number_format($tender->estimated_budget ?? 0, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Deadline:</td>
                                <td><?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Total Quotations:</td>
                                <td><span class="badge badge-info"><?= count($comparison_matrix) ?> quotations</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Evaluation Criteria -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-settings mr-1"></i> Evaluation Criteria
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <h6 class="text-primary">Technical Assessment</h6>
                            <h3 class="text-primary"><?= $criteria['technical']['weight'] ?>%</h3>
                            <small class="text-muted">Specifications, Quality, Support</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h6 class="text-success">Financial Assessment</h6>
                            <h3 class="text-success"><?= $criteria['financial']['weight'] ?>%</h3>
                            <small class="text-muted">Price, Payment Terms, TCO</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <h6 class="text-warning">Vendor Assessment</h6>
                            <h3 class="text-warning"><?= $criteria['vendor']['weight'] ?>%</h3>
                            <small class="text-muted">Experience, Profile, Track Record</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comparison Matrix -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fe-grid mr-1"></i> Comparison Matrix
                </h5>
                <button type="button" class="btn btn-light btn-sm" onclick="exportMatrix()">
                    <i class="fe-download"></i> Export Excel
                </button>
            </div>
            <div class="card-body">
                <?php if (empty($comparison_matrix)): ?>
                    <div class="text-center py-5">
                        <i class="fe-file-text fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No quotations to compare</h5>
                        <p class="text-muted">No submitted quotations found for this tender</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="comparisonTable">
                            <thead class="thead-dark">
                                <tr>
                                    <th width="8%">Rank</th>
                                    <th width="20%">Vendor</th>
                                    <th width="15%">Total Price</th>
                                    <th width="12%">Technical</th>
                                    <th width="12%">Financial</th>
                                    <th width="12%">Vendor</th>
                                    <th width="12%">Total Score</th>
                                    <th width="9%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($comparison_matrix as $index => $item): ?>
                                <tr class="<?= $index === 0 ? 'table-success' : '' ?>">
                                    <td class="text-center">
                                        <?php if ($index === 0): ?>
                                            <span class="badge badge-warning badge-lg">
                                                <i class="fe-award"></i> #<?= $index + 1 ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">#<?= $index + 1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?= $item['quotation']->company_name ?></strong><br>
                                            <small class="text-muted"><?= $item['quotation']->vendor_name ?></small>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <strong class="text-primary">
                                            Rp <?= number_format($item['quotation']->total_price ?? 0, 0, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress mb-1" style="height: 8px;">
                                            <div class="progress-bar bg-info" 
                                                 style="width: <?= $item['scores']['technical'] ?>%"></div>
                                        </div>
                                        <small class="font-weight-bold"><?= number_format($item['scores']['technical'], 1) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress mb-1" style="height: 8px;">
                                            <div class="progress-bar bg-success" 
                                                 style="width: <?= $item['scores']['financial'] ?>%"></div>
                                        </div>
                                        <small class="font-weight-bold"><?= number_format($item['scores']['financial'], 1) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress mb-1" style="height: 8px;">
                                            <div class="progress-bar bg-warning" 
                                                 style="width: <?= $item['scores']['vendor'] ?>%"></div>
                                        </div>
                                        <small class="font-weight-bold"><?= number_format($item['scores']['vendor'], 1) ?></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="progress mb-1" style="height: 12px;">
                                            <div class="progress-bar bg-primary" 
                                                 style="width: <?= $item['scores']['total'] ?>%"></div>
                                        </div>
                                        <strong class="text-primary"><?= number_format($item['scores']['total'], 1) ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group-vertical btn-group-sm">
                                            <a href="<?= base_url('tender_evaluation/detail/' . $item['quotation']->id_quotation) ?>" 
                                               class="btn btn-info btn-xs" title="Detail">
                                                <i class="fe-eye"></i>
                                            </a>
                                            <?php if ($index === 0): ?>
                                            <button type="button" class="btn btn-success btn-xs" 
                                                    onclick="selectWinner(<?= $item['quotation']->id_quotation ?>)" 
                                                    title="Select as Winner">
                                                <i class="fe-award"></i>
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Score Breakdown Charts -->
<?php if (!empty($comparison_matrix)): ?>
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Score Comparison Chart</h5>
            </div>
            <div class="card-body">
                <canvas id="scoreChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Price vs Score Analysis</h5>
            </div>
            <div class="card-body">
                <canvas id="priceScoreChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Decision Modal -->
<div class="modal fade" id="winnerModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="decisionForm" method="POST" action="<?= base_url('tender_evaluation/save_decision') ?>">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Select Winner</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_tender" value="<?= $tender->id_tender ?>">
                    <input type="hidden" name="winner_quotation" id="winner_quotation">
                    
                    <div class="form-group">
                        <label>Decision Notes:</label>
                        <textarea class="form-control" name="decision_notes" rows="4" 
                                  placeholder="Enter evaluation decision notes..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fe-info"></i> This action will mark the selected quotation as winner and close the evaluation process.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Confirm Selection</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#comparisonTable').DataTable({
        "pageLength": 25,
        "order": [[6, "desc"]], // Sort by total score
        "columnDefs": [
            { "orderable": false, "targets": [7] }
        ]
    });
    
    <?php if (!empty($comparison_matrix)): ?>
    // Debug: Log comparison matrix data
    console.log('Comparison Matrix:', <?= json_encode($comparison_matrix) ?>);
    
    // Prepare chart data with error handling
    const vendors = [];
    const technicalScores = [];
    const financialScores = [];
    const vendorScores = [];
    const totalScores = [];
    const prices = [];
    
    <?php foreach ($comparison_matrix as $item): ?>
    vendors.push('<?= addslashes($item['quotation']->company_name ?? 'Unknown') ?>');
    technicalScores.push(<?= $item['scores']['technical'] ?? 0 ?>);
    financialScores.push(<?= $item['scores']['financial'] ?? 0 ?>);
    vendorScores.push(<?= $item['scores']['vendor'] ?? 0 ?>);
    totalScores.push(<?= $item['scores']['total'] ?? 0 ?>);
    prices.push(<?= $item['quotation']->total_price ?? 0 ?>);
    <?php endforeach; ?>
    
    // Debug: Log processed data
    console.log('Vendors:', vendors);
    console.log('Technical Scores:', technicalScores);
    console.log('Financial Scores:', financialScores);
    console.log('Vendor Scores:', vendorScores);
    console.log('Total Scores:', totalScores);
    console.log('Prices:', prices);
    
    // Check if we have data before creating charts
    if (vendors.length > 0 && totalScores.length > 0) {
        // Score Comparison Chart
        const scoreCtx = document.getElementById('scoreChart');
        if (scoreCtx) {
            new Chart(scoreCtx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: vendors,
                    datasets: [
                        {
                            label: 'Technical',
                            data: technicalScores,
                            backgroundColor: 'rgba(23, 162, 184, 0.8)',
                            borderColor: 'rgba(23, 162, 184, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Financial',
                            data: financialScores,
                            backgroundColor: 'rgba(40, 167, 69, 0.8)',
                            borderColor: 'rgba(40, 167, 69, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Vendor',
                            data: vendorScores,
                            backgroundColor: 'rgba(255, 193, 7, 0.8)',
                            borderColor: 'rgba(255, 193, 7, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    }
                }
            });
        }
        
        // Price vs Score Chart
        const priceScoreCtx = document.getElementById('priceScoreChart');
        if (priceScoreCtx) {
            const scatterData = vendors.map((vendor, index) => ({
                x: totalScores[index],
                y: prices[index] / 1000000, // Convert to millions
                label: vendor
            }));
            
            console.log('Scatter Data:', scatterData);
            
            new Chart(priceScoreCtx.getContext('2d'), {
                type: 'scatter',
                data: {
                    datasets: [{
                        label: 'Price vs Total Score',
                        data: scatterData,
                        backgroundColor: 'rgba(78, 115, 223, 0.8)',
                        borderColor: 'rgba(78, 115, 223, 1)',
                        borderWidth: 2,
                        pointRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            max: 100,
                            title: {
                                display: true,
                                text: 'Total Score'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Price (Millions IDR)'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const dataPoint = context.raw;
                                    return dataPoint.label + ': Score ' + dataPoint.x + ', Price Rp' + (dataPoint.y * 1000000).toLocaleString();
                                }
                            }
                        },
                        legend: {
                            display: true,
                            position: 'top'
                        }
                    }
                }
            });
        }
    } else {
        console.log('No data available for charts');
    }
    <?php else: ?>
    console.log('No comparison matrix data available');
    <?php endif; ?>
});

function selectWinner(id_quotation) {
    $('#winner_quotation').val(id_quotation);
    $('#winnerModal').modal('show');
}

function exportMatrix() {
    window.location.href = '<?= base_url('tender_evaluation/export_excel/' . $tender->id_tender) ?>';
}
</script>

<style>
.progress {
    background-color: #e9ecef;
}

.table-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.btn-xs {
    padding: 0.25rem 0.4rem;
    font-size: 0.75rem;
    line-height: 1.2;
    border-radius: 0.2rem;
    margin-bottom: 2px;
}

.badge-lg {
    padding: 0.5rem 0.75rem;
    font-size: 0.9rem;
}

</style>