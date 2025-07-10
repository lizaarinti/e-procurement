<?php

/**
 * View: Index Evaluasi Tender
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
                    <li class="breadcrumb-item active">Evaluasi Tender</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-bar-chart mr-1"></i> Evaluasi Tender
            </h4>
        </div>
    </div>
</div>


<!-- Statistics Cards -->
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-8">
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Total Tenders</h5>
                        <h3 class="my-2 py-1"><?= count($tenders) ?></h3>
                        <p class="mb-0 text-muted">
                            <span class="text-success me-2"><i class="fe-trending-up"></i></span>
                            Ready for Evaluation
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-primary rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-file-text text-white" style="font-size: 24px;"></i>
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
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Total Quotations</h5>
                        <h3 class="my-2 py-1">
                            <?php
                            $total_quotations = 0;
                            foreach ($tenders as $tender) {
                                $total_quotations += $tender->total_quotations;
                            }
                            echo $total_quotations;
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">
                            <span class="text-info me-2"><i class="fe-users"></i></span>
                            Submitted Proposals
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-info rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-layers text-white" style="font-size: 24px;"></i>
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
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Pending</h5>
                        <h3 class="my-2 py-1">
                            <?php
                            $pending = array_filter($tenders, function ($tender) {
                                return in_array($tender->status, ['active', 'evaluation']);
                            });
                            echo count($pending);
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">
                            <span class="text-warning me-2"><i class="fe-clock"></i></span>
                            Awaiting Evaluation
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-warning rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-clock text-white" style="font-size: 24px;"></i>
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
                        <h5 class="text-muted fw-normal mt-0 text-truncate">Completed</h5>
                        <h3 class="my-2 py-1">
                            <?php
                            $completed = array_filter($tenders, function ($tender) {
                                return $tender->status === 'evaluated';
                            });
                            echo count($completed);
                            ?>
                        </h3>
                        <p class="mb-0 text-muted">
                            <span class="text-success me-2"><i class="fe-check-circle"></i></span>
                            Evaluation Done
                        </p>
                    </div>
                    <div class="col-4">
                        <div class="text-end">
                            <div class="bg-success rounded-circle" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fe-check-circle text-white" style="font-size: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tender List for Evaluation -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-list mr-1"></i> Daftar Tender untuk Evaluasi
                </h5>
            </div>
            <div class="card-body">
                <?php if (empty($tenders)): ?>
                    <div class="text-center py-5">
                        <i class="fe-file-text fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada tender yang perlu dievaluasi</h5>
                        <p class="text-muted">Belum ada tender dengan quotation yang submitted</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="tendersTable">
                            <thead class="thead-light">
                                <tr>
                                    <th width="10%">Tender Number</th>
                                    <th width="25%">Tender Title</th>
                                    <th width="12%">Category</th>
                                    <th width="12%">HPS</th>
                                    <th width="8%">Quotations</th>
                                    <th width="12%">Deadline</th>
                                    <th width="10%">Status</th>
                                    <th width="11%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tenders as $tender): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary"><?= $tender->tender_number ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?= html_escape($tender->title) ?></strong><br>
                                                <small class="text-muted"><?= character_limiter($tender->description ?? '', 50) ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge badge-info"><?= $tender->jenis_pengadaan ?></span>
                                        </td>
                                        <td class="text-right">
                                            <strong class="text-success">
                                                Rp <?= number_format($tender->estimated_budget ?? 0, 0, ',', '.') ?>
                                            </strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-secondary badge-lg">
                                                <?= $tender->total_quotations ?> quotations
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            $deadline = strtotime($tender->submission_deadline);
                                            $now = time();
                                            $is_expired = $deadline < $now;
                                            ?>
                                            <span class="<?= $is_expired ? 'text-danger' : 'text-warning' ?>">
                                                <?= date('d/m/Y H:i', $deadline) ?>
                                            </span>
                                            <?php if ($is_expired): ?>
                                                <br><small class="text-danger">Expired</small>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($tender->status === 'evaluated'): ?>
                                                <span class="badge badge-success">Evaluated</span>
                                            <?php elseif ($tender->status === 'evaluation'): ?>
                                                <span class="badge badge-warning">Ready for Evaluation</span>
                                            <?php elseif ($tender->status === 'active'): ?>
                                                <span class="badge badge-warning">Pending</span>
                                            <?php else: ?>
                                                <span class="badge badge-secondary"><?= ucfirst($tender->status) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?= base_url('tender_evaluation/dashboard/' . $tender->id_tender) ?>"
                                                    class="btn btn-primary" title="Evaluate">
                                                    <i class="fe-bar-chart"></i> Evaluate
                                                </a>
                                                <?php if ($tender->total_quotations >= 2): ?>
                                                    <a href="<?= base_url('tender_evaluation/comparison/' . $tender->id_tender) ?>"
                                                        class="btn btn-info" title="Compare">
                                                        <i class="fe-shuffle"></i>
                                                    </a>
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

<?php $this->load->view('templates/includes/footer') ?>

<script>
    // Initialize DataTable
    $(document).ready(function() {
        $('#tendersTable').DataTable({
            "pageLength": 25,
            "order": [
                [5, "asc"]
            ], // Sort by deadline
            "columnDefs": [{
                "orderable": false,
                "targets": [7]
            }]
        });
    });
</script>