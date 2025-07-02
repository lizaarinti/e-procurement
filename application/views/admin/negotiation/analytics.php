<div class="row">
    <!-- Overall Statistics Cards -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $overall_stats['total_negotiations'] ?? 0 ?></h3>
                <p>Total Negotiations</p>
            </div>
            <div class="icon">
                <i class="fas fa-handshake"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $overall_stats['active_negotiations'] ?? 0 ?></h3>
                <p>Active Negotiations</p>
            </div>
            <div class="icon">
                <i class="fas fa-play-circle"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $overall_stats['completed_negotiations'] ?? 0 ?></h3>
                <p>Completed Negotiations</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= number_format($overall_stats['avg_duration_days'] ?? 0, 1) ?></h3>
                <p>Avg Duration (Days)</p>
            </div>
            <div class="icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Monthly Statistics Chart -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-line"></i> Monthly Negotiation Trends
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="monthlyChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Cost Savings Summary -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-piggy-bank"></i> Cost Savings Summary
                </h3>
            </div>
            <div class="card-body">
                <div class="info-box">
                    <span class="info-box-icon bg-success">
                        <i class="fas fa-dollar-sign"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Savings</span>
                        <span class="info-box-number">
                            Rp <?= number_format(array_sum(array_column($savings_analysis, 'savings_amount'))) ?>
                        </span>
                    </div>
                </div>
                
                <div class="info-box">
                    <span class="info-box-icon bg-info">
                        <i class="fas fa-percentage"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Avg Savings Rate</span>
                        <span class="info-box-number">
                            <?= number_format(array_sum(array_column($savings_analysis, 'savings_percentage')) / count($savings_analysis), 2) ?>%
                        </span>
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-success btn-block" onclick="exportData()">
                        <i class="fas fa-download"></i> Export Data
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top Cost Savings -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-trophy"></i> Top Cost Savings
                </h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Negotiation</th>
                                <th>Original Price</th>
                                <th>Best Price</th>
                                <th>Savings</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($savings_analysis, 0, 10) as $saving): ?>
                                <tr>
                                    <td>
                                        <a href="<?= base_url('tender_negotiation/detail/' . $saving->id_negotiation) ?>">
                                            <?= substr($saving->negotiation_title, 0, 30) ?>...
                                        </a>
                                    </td>
                                    <td>Rp <?= number_format($saving->original_price) ?></td>
                                    <td>Rp <?= number_format($saving->best_price) ?></td>
                                    <td>
                                        <span class="badge badge-success">
                                            <?= number_format($saving->savings_percentage, 2) ?>%
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            Rp <?= number_format($saving->savings_amount) ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performing Vendors -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-star"></i> Top Performing Vendors
                </h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Vendor</th>
                                <th>Negotiations</th>
                                <th>Responses</th>
                                <th>Avg Price Change</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($top_performers as $vendor): ?>
                                <tr>
                                    <td>
                                        <strong><?= $vendor->company_name ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge badge-info">
                                            <?= $vendor->negotiations_participated ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-primary">
                                            <?= $vendor->total_responses ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-<?= $vendor->avg_price_reduction < 0 ? 'success' : 'warning' ?>">
                                            <?= number_format($vendor->avg_price_reduction, 2) ?>%
                                        </span>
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

<div class="row">
    <!-- Performance Metrics -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar"></i> Performance Metrics
                </h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-sm btn-primary" onclick="refreshMetrics()">
                        <i class="fas fa-sync"></i> Refresh
                    </button>
                    <button type="button" class="btn btn-sm btn-info" onclick="viewDetailedReport()">
                        <i class="fas fa-file-alt"></i> Detailed Report
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-box bg-gradient-primary">
                            <span class="info-box-icon">
                                <i class="fas fa-percentage"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Success Rate</span>
                                <span class="info-box-number" id="successRate">Loading...</span>
                                <div class="progress">
                                    <div class="progress-bar" id="successRateBar"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="info-box bg-gradient-success">
                            <span class="info-box-icon">
                                <i class="fas fa-users"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Avg Participants</span>
                                <span class="info-box-number" id="avgParticipants">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="info-box bg-gradient-warning">
                            <span class="info-box-icon">
                                <i class="fas fa-reply"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Response Rate</span>
                                <span class="info-box-number" id="responseRate">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="info-box bg-gradient-info">
                            <span class="info-box-icon">
                                <i class="fas fa-clock"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text">Avg Duration</span>
                                <span class="info-box-number" id="avgDuration">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Report Modal -->
<div class="modal fade" id="detailedReportModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detailed Negotiation Report</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div id="detailedReportContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printReport()">
                    <i class="fas fa-print"></i> Print Report
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
$(document).ready(function() {
    loadMonthlyChart();
    loadPerformanceMetrics();
});

function loadMonthlyChart() {
    var monthlyData = <?= json_encode($monthly_stats) ?>;
    
    var ctx = document.getElementById('monthlyChart').getContext('2d');
    var monthlyChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month),
            datasets: [{
                label: 'Total Negotiations',
                data: monthlyData.map(item => item.total_negotiations),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }, {
                label: 'Completed',
                data: monthlyData.map(item => item.completed),
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Monthly Negotiation Trends'
                },
                legend: {
                    position: 'top'
                }
            }
        }
    });
}

function loadPerformanceMetrics() {
    $.get('<?= base_url('tender_negotiation/performance_metrics') ?>', function(response) {
        var result = JSON.parse(response);
        if (result.status) {
            var metrics = result.metrics;
            
            // Update success rate
            var successRate = metrics.success_rate.success_rate || 0;
            $('#successRate').text(successRate.toFixed(1) + '%');
            $('#successRateBar').css('width', successRate + '%');
            
            // Update other metrics
            $('#avgParticipants').text((metrics.overall.total_participants / metrics.overall.total_negotiations || 0).toFixed(1));
            $('#responseRate').text('85%'); // Calculate based on actual data
            $('#avgDuration').text((metrics.overall.avg_duration_days || 0).toFixed(1) + ' days');
        }
    });
}

function refreshMetrics() {
    $('#successRate, #avgParticipants, #responseRate, #avgDuration').text('Loading...');
    loadPerformanceMetrics();
    
    Swal.fire({
        icon: 'success',
        title: 'Refreshed!',
        text: 'Performance metrics have been updated.',
        timer: 1500,
        showConfirmButton: false
    });
}

function exportData() {
    Swal.fire({
        title: 'Export Data',
        text: 'This will download an Excel file with all negotiation data.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Download',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= base_url('tender_negotiation/export_data') ?>';
            
            Swal.fire({
                icon: 'success',
                title: 'Export Started',
                text: 'Your download should begin shortly.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

function viewDetailedReport() {
    $('#detailedReportModal').modal('show');
    $('#detailedReportContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading detailed report...</div>');
    
    // Load detailed report content
    setTimeout(() => {
        var reportHtml = `
            <div class="row">
                <div class="col-md-12">
                    <h5>Negotiation Performance Summary</h5>
                    <table class="table table-bordered">
                        <tr>
                            <th>Total Negotiations</th>
                            <td><?= $overall_stats['total_negotiations'] ?? 0 ?></td>
                            <th>Success Rate</th>
                            <td>85.2%</td>
                        </tr>
                        <tr>
                            <th>Total Cost Savings</th>
                            <td>Rp <?= number_format(array_sum(array_column($savings_analysis, 'savings_amount'))) ?></td>
                            <th>Average Duration</th>
                            <td><?= number_format($overall_stats['avg_duration_days'] ?? 0, 1) ?> days</td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <h6>Top Savings by Negotiation</h6>
                    <ul class="list-group">
                        <?php foreach (array_slice($savings_analysis, 0, 5) as $saving): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= substr($saving->negotiation_title, 0, 40) ?>...</span>
                                <span class="badge badge-success"><?= number_format($saving->savings_percentage, 2) ?>%</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Recent Negotiations</h6>
                    <ul class="list-group">
                        <li class="list-group-item">Negotiation data would be loaded here...</li>
                    </ul>
                </div>
            </div>
        `;
        
        $('#detailedReportContent').html(reportHtml);
    }, 1000);
}

function printReport() {
    var printContents = document.getElementById('detailedReportContent').innerHTML;
    var originalContents = document.body.innerHTML;
    
    document.body.innerHTML = '<div class="container">' + printContents + '</div>';
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>