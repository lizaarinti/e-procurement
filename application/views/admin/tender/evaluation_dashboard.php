<?php
/**
 * View: Dashboard Evaluasi Tender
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
                    <li class="breadcrumb-item active">Dashboard Evaluasi</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-bar-chart mr-1"></i> Dashboard Evaluasi Tender
                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light ml-2" onclick="recalculateScores()">
                    <i class="fe-refresh-cw"></i> Recalculate
                </button>
                <a href="<?= base_url('tender_evaluation/export_excel/' . $tender->id_tender) ?>" class="btn btn-sm btn-success waves-effect waves-light ml-1">
                    <i class="fe-download"></i> Export Excel
                </a>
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
                    <i class="fe-info mr-1"></i> Informasi Tender
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Nomor Tender:</td>
                                <td><?= $tender->tender_number ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Judul:</td>
                                <td><?= html_escape($tender->title) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Kategori:</td>
                                <td><span class="badge badge-info"><?= $tender->jenis_pengadaan ?></span></td>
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
                                <td><span class="badge badge-secondary"><?= count($evaluation_report) ?> quotations</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Evaluation Summary -->
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Best Score</h5>
                        <h3 class="my-2 py-1"><?= !empty($evaluation_report) ? $evaluation_report[0]['total_score'] : 0 ?></h3>
                        <p class="mb-0 text-muted">
                            <span class="text-success me-2"><i class="fe-trending-up"></i></span>
                            <?= !empty($evaluation_report) ? $evaluation_report[0]['vendor_name'] : 'N/A' ?>
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-success rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-award text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Lowest Price</h5>
                        <h3 class="my-2 py-1">
                            <?php 
                            $prices = array_column($evaluation_report, 'total_price');
                            $prices = array_filter($prices, function($price) { return $price > 0; });
                            echo !empty($prices) ? 'Rp ' . number_format(min($prices), 0, ',', '.') : 'N/A';
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">
                            <span class="text-info me-2"><i class="fe-dollar-sign"></i></span>
                            Best Price Offer
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-info rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-trending-down text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Avg Score</h5>
                        <h3 class="my-2 py-1">
                            <?php 
                            $total_scores = array_column($evaluation_report, 'total_score');
                            echo !empty($total_scores) ? round(array_sum($total_scores) / count($total_scores), 1) : 0;
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">
                            <span class="text-warning me-2"><i class="fe-bar-chart"></i></span>
                            Average Performance
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-warning rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-activity text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Recommended</h5>
                        <h3 class="my-2 py-1">
                            <?php 
                            $recommended = array_filter($evaluation_report, function($item) {
                                return in_array($item['recommendation'], ['Sangat Direkomendasikan', 'Direkomendasikan']);
                            });
                            echo count($recommended);
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">
                            <span class="text-success me-2"><i class="fe-check-circle"></i></span>
                            Vendors Recommended
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-success rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-thumbs-up text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Evaluation Results -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-list mr-1"></i> Hasil Evaluasi
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" id="evaluationTable">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">Rank</th>
                                <th width="12%">No. Quotation</th>
                                <th width="13%">Vendor</th>
                                <th width="13%">Company</th>
                                <th width="12%">Total Price</th>
                                <th width="8%">Technical</th>
                                <th width="8%">Financial</th>
                                <th width="8%">Vendor</th>
                                <th width="8%">Total Score</th>
                                <th width="12%">Recommendation</th>
                                <th width="9%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($evaluation_report as $item): ?>
                            <tr class="<?= $item['ranking'] === 1 ? 'table-success' : ($item['ranking'] <= 3 ? 'table-warning' : '') ?>">
                                <td class="text-center">
                                    <h5 class="mb-0">
                                        <?php if ($item['ranking'] === 1): ?>
                                            <span class="badge badge-success">#<?= $item['ranking'] ?></span>
                                        <?php elseif ($item['ranking'] <= 3): ?>
                                            <span class="badge badge-warning">#<?= $item['ranking'] ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">#<?= $item['ranking'] ?></span>
                                        <?php endif; ?>
                                    </h5>
                                </td>
                                <td>
                                    <strong><?= html_escape($item['quotation_number']) ?></strong>
                                </td>
                                <td>
                                    <strong><?= html_escape($item['vendor_name']) ?></strong>
                                </td>
                                <td>
                                    <?= html_escape($item['company_name']) ?>
                                </td>
                                <td class="text-right">
                                    <strong class="text-primary">
                                        Rp <?= number_format($item['total_price'], 0, ',', '.') ?>
                                    </strong>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $item['technical_score'] >= 80 ? 'success' : ($item['technical_score'] >= 70 ? 'warning' : 'danger') ?>">
                                        <?= $item['technical_score'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $item['financial_score'] >= 80 ? 'success' : ($item['financial_score'] >= 70 ? 'warning' : 'danger') ?>">
                                        <?= $item['financial_score'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-<?= $item['vendor_score'] >= 80 ? 'success' : ($item['vendor_score'] >= 70 ? 'warning' : 'danger') ?>">
                                        <?= $item['vendor_score'] ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <h6 class="mb-0">
                                        <span class="badge badge-<?= $item['total_score'] >= 85 ? 'success' : ($item['total_score'] >= 75 ? 'warning' : 'danger') ?> badge-lg">
                                            <?= $item['total_score'] ?>
                                        </span>
                                    </h6>
                                </td>
                                <td class="text-center">
                                    <small class="<?= in_array($item['recommendation'], ['Sangat Direkomendasikan', 'Direkomendasikan']) ? 'text-success' : 'text-warning' ?>">
                                        <?= $item['recommendation'] ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('tender_evaluation/detail/' . $item['id_quotation']) ?>" 
                                           class="btn btn-info" title="View Detail">
                                            <i class="fe-eye"></i>
                                        </a>
                                        <?php if ($item['ranking'] === 1): ?>
                                        <button type="button" class="btn btn-success" 
                                                onclick="selectWinner(<?= $item['id_quotation'] ?>)" title="Select as Winner">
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
            </div>
        </div>
    </div>
</div>

<!-- Evaluation Criteria Info -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-help-circle mr-1"></i> Kriteria Evaluasi
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="text-primary">Technical (45%)</h6>
                        <ul class="list-unstyled">
                            <?php foreach ($criteria['technical']['criteria'] as $key => $crit): ?>
                            <li><small>• <?= $crit['name'] ?> (<?= $crit['weight'] ?>%)</small></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-success">Financial (35%)</h6>
                        <ul class="list-unstyled">
                            <?php foreach ($criteria['financial']['criteria'] as $key => $crit): ?>
                            <li><small>• <?= $crit['name'] ?> (<?= $crit['weight'] ?>%)</small></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="col-md-4">
                        <h6 class="text-warning">Vendor (20%)</h6>
                        <ul class="list-unstyled">
                            <?php foreach ($criteria['vendor']['criteria'] as $key => $crit): ?>
                            <li><small>• <?= $crit['name'] ?> (<?= $crit['weight'] ?>%)</small></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Winner Selection Modal -->
<div class="modal fade" id="winnerModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Select Winner</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('tender_evaluation/save_decision') ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id_tender" value="<?= $tender->id_tender ?>">
                    <input type="hidden" name="winner_quotation" id="winner_quotation_id">
                    
                    <div class="form-group">
                        <label>Decision Notes</label>
                        <textarea class="form-control" name="decision_notes" rows="4" 
                                  placeholder="Catatan keputusan evaluasi..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fe-info mr-2"></i>
                        Keputusan ini akan menetapkan pemenang tender dan mengubah status quotation lain menjadi tidak terpilih.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fe-award mr-1"></i> Confirm Winner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
// Initialize DataTable
$(document).ready(function() {
    $('#evaluationTable').DataTable({
        "pageLength": 25,
        "order": [[0, "asc"]], // Sort by rank (ascending)
        "columnDefs": [
            { "orderable": false, "targets": [10] }
        ]
    });
});

// Recalculate scores
function recalculateScores() {
    Swal.fire({
        title: 'Recalculating...',
        text: 'Sedang menghitung ulang skor evaluasi',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    $.ajax({
        url: '<?= base_url("tender_evaluation/ajax_recalculate/" . $tender->id_tender) ?>',
        type: 'POST',
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error!', response.message, 'error');
            }
        },
        error: function() {
            Swal.fire('Error!', 'Terjadi kesalahan sistem', 'error');
        }
    });
}

// Select winner
function selectWinner(quotationId) {
    $('#winner_quotation_id').val(quotationId);
    $('#winnerModal').modal('show');
}
</script>