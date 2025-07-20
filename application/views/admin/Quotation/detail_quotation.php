<?php
// Pastikan quotation data ada
if (!isset($quotation) || empty($quotation)) {
    show_error('Data quotation tidak ditemukan');
}

// Helper functions untuk format data
function format_currency($amount)
{
    return $amount > 0 ? 'Rp ' . number_format($amount, 0, ',', '.') : 'Tidak ditentukan';
}

function format_date($date)
{
    return $date ? date('d/m/Y H:i', strtotime($date)) : '-';
}

function get_status_badge($status)
{
    $badges = [
        'draft' => 'secondary',
        'submitted' => 'primary',
        'evaluated' => 'info',
        'winner' => 'success',
        'rejected' => 'danger'
    ];
    $class = isset($badges[$status]) ? $badges[$status] : 'secondary';
    return '<span class="badge badge-' . $class . '">' . ucfirst($status) . '</span>';
}

function get_score_badge($score)
{
    if ($score >= 85) return 'success';
    if ($score >= 70) return 'warning';
    if ($score >= 50) return 'info';
    return 'danger';
}
?>

<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Detail Quotation</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('quotation') ?>">Quotation Management</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Quotation</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Quotation Header Info -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-0">
                            <?= html_escape($quotation->quotation_number ?? 'QUO-' . str_pad($quotation->id_quotation ?? 0, 6, '0', STR_PAD_LEFT)) ?>
                        </h4>
                        <p class="card-title-desc mb-0">
                            <?= html_escape($quotation->company_name ?? 'Unknown Vendor') ?>
                        </p>
                    </div>
                    <div class="text-end">
                        <?= get_status_badge($quotation->submission_status ?? 'draft') ?>
                        <?php if ($quotation->is_winner ?? false): ?>
                            <span class="badge badge-success badge-lg ml-2">
                                <i class="fe-award"></i> PEMENANG
                            </span>
                            <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi') && !empty($quotation->work_order_file)): ?>
                                <span class="badge badge-info badge-lg ml-2">
                                    <i class="fa fa-file-text"></i> WORK ORDER SENT
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Action Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="btn-group" role="group">
                            <a href="<?= base_url('quotation') ?>" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>


                            <?php // Tetapkan Pemenang button removed as requested ?>

                            <?php if ($quotation->is_winner ?? false): ?>
                                <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <?php if (!empty($quotation->work_order_file)): ?>
                                        <a href="<?= base_url('uploads/work_orders/' . $quotation->work_order_file) ?>" 
                                           target="_blank" class="btn btn-success">
                                            <i class="fa fa-file-text"></i> View Work Order
                                        </a>
                                        <button type="button" class="btn btn-info" onclick="uploadWorkOrder(<?= $quotation->id_quotation ?>)">
                                            <i class="fa fa-upload"></i> Update Work Order
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-info" onclick="uploadWorkOrder(<?= $quotation->id_quotation ?>)">
                                            <i class="fa fa-file-text"></i> Upload Work Order
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button type="button" class="btn btn-warning" onclick="createPOFromQuotation(<?= $quotation->id_quotation ?>)">
                                        <i class="fa fa-shopping-cart"></i> Create PO
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>

                            <button type="button" class="btn btn-info" onclick="printQuotation()">
                                <i class="fa fa-print"></i> Print
                            </button>

                            <button type="button" class="btn btn-primary" onclick="exportQuotation(<?= $quotation->id_quotation ?>)">
                                <i class="fa fa-download"></i> Export PDF
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informasi Quotation</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">No. Quotation:</td>
                                <td><?= html_escape($quotation->quotation_number ?? 'QUO-' . str_pad($quotation->id_quotation ?? 0, 6, '0', STR_PAD_LEFT)) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Status:</td>
                                <td><?= get_status_badge($quotation->submission_status ?? 'draft') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Dibuat:</td>
                                <td><?= format_date($quotation->created_at ?? null) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Submit:</td>
                                <td><?= format_date($quotation->submitted_at ?? null) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Total Harga:</td>
                                <td>
                                    <strong class="text-success h5">
                                        <?= format_currency($quotation->total_price ?? 0) ?>
                                    </strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Informasi Vendor</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Nama Perusahaan:</td>
                                <td><?= html_escape($quotation->company_name ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Contact Person:</td>
                                <td><?= html_escape($quotation->contact_person ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Email:</td>
                                <td><?= html_escape($quotation->email ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Telepon:</td>
                                <td><?= html_escape($quotation->phone ?? '-') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Alamat:</td>
                                <td><?= html_escape($quotation->address ?? '-') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tender Information -->
<?php if (isset($tender_info) && !empty($tender_info)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Tender/RFQ</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">No. Tender:</td>
                                    <td>
                                        <?php if (!empty($tender_info->id_tender)): ?>
                                            <a href="<?= base_url('admin_tender/detail/' . $tender_info->id_tender) ?>"
                                                class="text-primary">
                                                <?= html_escape($tender_info->tender_number ?? 'N/A') ?>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted"><?= html_escape($tender_info->tender_number ?? 'N/A') ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Judul:</td>
                                    <td><?= html_escape($tender_info->title ?? 'No Title') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status Tender:</td>
                                    <td><?= get_status_badge($tender_info->status ?? 'draft') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Estimasi Budget:</td>
                                    <td>
                                        <strong class="text-info">
                                            <?= format_currency($tender_info->estimated_budget ?? 0) ?>
                                        </strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">Deadline Submisi:</td>
                                    <td>
                                        <span class="<?= (strtotime($tender_info->submission_deadline ?? '') < time()) ? 'text-danger' : 'text-success' ?>">
                                            <?= format_date($tender_info->submission_deadline ?? null) ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Pembukaan:</td>
                                    <td><?= format_date($tender_info->opening_date ?? null) ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Metode Pengadaan:</td>
                                    <td><?= html_escape($tender_info->procurement_method ?? 'Tidak ditentukan') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Created by:</td>
                                    <td><?= html_escape($tender_info->created_by_name ?? 'System') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Evaluation Section -->
<?php if (!empty($quotation->technical_score) || !empty($quotation->financial_score)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fa fa-star"></i> Hasil Evaluasi</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Skor Teknis</h6>
                                    <?php $tech_score = $technical_score ?? 0; ?>
                                    <h3 class="text-<?= get_score_badge($tech_score) ?>">
                                        <?= number_format($tech_score, 1) ?>
                                    </h3>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-<?= get_score_badge($tech_score) ?>"
                                            style="width: <?= $tech_score ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Skor Finansial</h6>
                                    <?php $fin_score = $financial_score ?? 0; ?>
                                    <h3 class="text-<?= get_score_badge($fin_score) ?>">
                                        <?= number_format($fin_score, 1) ?>
                                    </h3>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-<?= get_score_badge($fin_score) ?>"
                                            style="width: <?= $fin_score ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Skor Vendor</h6>
                                    <?php $vend_score = $vendor_score ?? 0; ?>
                                    <h3 class="text-<?= get_score_badge($vend_score) ?>">
                                        <?= number_format($vend_score, 1) ?>
                                    </h3>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-<?= get_score_badge($vend_score) ?>"
                                            style="width: <?= $vend_score ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php 
                    $tech_score = $technical_score ?? 0;
                    $fin_score = $financial_score ?? 0;
                    $vend_score = $vendor_score ?? 0;
                    
                    if ($tech_score > 0 || $fin_score > 0 || $vend_score > 0): ?>
                        <?php 
                        // Use consistent weighted scoring like tender evaluation
                        $technical_weight = 0.45;
                        $financial_weight = 0.35;
                        $vendor_weight = 0.20;
                        
                        $total_score = $total_score ?? (($tech_score * $technical_weight) + 
                                     ($fin_score * $financial_weight) + 
                                     ($vend_score * $vendor_weight));
                        ?>
                        <div class="row mt-3">
                            <div class="col-md-6 mx-auto">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6 class="card-title">Total Skor</h6>
                                        <h2 class="text-<?= get_score_badge($total_score) ?>">
                                            <?= number_format($total_score, 1) ?>%
                                        </h2>
                                        <div class="progress mt-2" style="height: 10px;">
                                            <div class="progress-bar bg-<?= get_score_badge($total_score) ?>"
                                                style="width: <?= $total_score ?>%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($quotation->evaluation_notes)): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary">Catatan Evaluasi</h6>
                                <div class="alert alert-info">
                                    <?= nl2br(html_escape($quotation->evaluation_notes)) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Service Phases (for consultation and construction services) -->
<?php if (isset($service_phases) && !empty($service_phases)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-tasks"></i> 
                        <?php if (isset($tender_info) && $tender_info->jenis_pengadaan === 'jasa_konsultasi'): ?>
                            Fase Layanan Konsultasi
                        <?php elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                            Fase Pekerjaan Konstruksi
                        <?php else: ?>
                            Fase Layanan
                        <?php endif; ?>
                    </h4>
                    <div class="card-header-action">
                        <span class="badge badge-primary">
                            Total: <?= count($service_phases) ?> fase
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th width="8%">Fase</th>
                                    <th width="20%">Nama Fase</th>
                                    <th width="25%">Deskripsi</th>
                                    <th width="20%">Deliverables</th>
                                    <th width="10%">Durasi</th>
                                    <th width="12%">Biaya</th>
                                    <th width="5%">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_phase_cost = 0;
                                $total_duration = 0;
                                foreach ($service_phases as $phase):
                                    $phase_cost = $phase->cost ?? 0;
                                    $total_phase_cost += $phase_cost;
                                    $total_duration += ($phase->duration_days ?? 0);
                                ?>
                                    <tr>
                                        <td class="text-center">
                                            <div class="badge badge-primary badge-lg">
                                                <?= $phase->phase_order ?>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?= html_escape($phase->phase_name ?? 'No Phase Name') ?></strong>
                                        </td>
                                        <td>
                                            <?php if (!empty($phase->description)): ?>
                                                <?= nl2br(html_escape($phase->description)) ?>
                                            <?php else: ?>
                                                <span class="text-muted">No Description</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($phase->deliverables)): ?>
                                                <div class="deliverables-list">
                                                    <?php 
                                                    $deliverables = explode("\n", $phase->deliverables);
                                                    foreach ($deliverables as $deliverable): 
                                                        $deliverable = trim($deliverable);
                                                        if (!empty($deliverable)):
                                                    ?>
                                                        <div class="deliverable-item">
                                                            <i class="fa fa-check-circle text-success"></i>
                                                            <small><?= html_escape($deliverable) ?></small>
                                                        </div>
                                                    <?php 
                                                        endif;
                                                    endforeach; 
                                                    ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted">No Deliverables</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info">
                                                <?= number_format($phase->duration_days ?? 0, 0) ?> hari
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <?php if ($phase_cost > 0): ?>
                                                <strong class="text-success">
                                                    Rp <?= number_format($phase_cost, 0, ',', '.') ?>
                                                </strong>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($phase->payment_percentage)): ?>
                                                <span class="badge badge-warning">
                                                    <?= number_format($phase->payment_percentage, 1) ?>%
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                    <td class="text-center">
                                        <strong class="text-primary">
                                            <?= number_format($total_duration, 0) ?> hari
                                        </strong>
                                    </td>
                                    <td class="text-right">
                                        <strong class="text-primary h5">
                                            Rp <?= number_format($total_phase_cost, 0, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Phase Timeline Visual -->
                    <div class="mt-4">
                        <h6 class="text-primary mb-3">Timeline Pelaksanaan</h6>
                        <div class="phase-timeline">
                            <?php 
                            $cumulative_days = 0;
                            foreach ($service_phases as $index => $phase): 
                                $duration = $phase->duration_days ?? 0;
                                $start_day = $cumulative_days + 1;
                                $end_day = $cumulative_days + $duration;
                                $cumulative_days += $duration;
                            ?>
                                <div class="timeline-phase mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="timeline-marker bg-primary text-white">
                                            <?= $phase->phase_order ?>
                                        </div>
                                        <div class="timeline-content ml-3 flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= html_escape($phase->phase_name) ?></h6>
                                                    <small class="text-muted">
                                                        Hari <?= $start_day ?> - <?= $end_day ?> 
                                                        (<?= $duration ?> hari)
                                                    </small>
                                                </div>
                                                <div class="text-right">
                                                    <strong class="text-success">
                                                        Rp <?= number_format($phase->cost ?? 0, 0, ',', '.') ?>
                                                    </strong>
                                                </div>
                                            </div>
                                            <div class="progress mt-2" style="height: 8px;">
                                                <div class="progress-bar bg-primary" 
                                                     style="width: <?= $total_duration > 0 ? ($duration / $total_duration * 100) : 0 ?>%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php elseif (isset($tender_info) && in_array($tender_info->jenis_pengadaan, ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi'])): ?>
    <!-- No Service Phases Available -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-tasks"></i> 
                        <?php if ($tender_info->jenis_pengadaan === 'jasa_konsultasi'): ?>
                            Fase Layanan Konsultasi
                        <?php elseif (in_array($tender_info->jenis_pengadaan, ['jasa_konstruksi', 'jasa_kontruksi'])): ?>
                            Fase Pekerjaan Konstruksi
                        <?php else: ?>
                            Fase Layanan
                        <?php endif; ?>
                    </h4>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fa fa-tasks fa-3x text-muted mb-3"></i>
                        <p class="text-muted">
                            <?php if ($tender_info->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                Belum ada fase layanan konsultasi yang didefinisikan untuk quotation ini
                            <?php elseif (in_array($tender_info->jenis_pengadaan, ['jasa_konstruksi', 'jasa_kontruksi'])): ?>
                                Belum ada fase pekerjaan konstruksi yang didefinisikan untuk quotation ini
                            <?php else: ?>
                                Belum ada fase layanan yang didefinisikan untuk quotation ini
                            <?php endif; ?>
                        </p>
                        <small class="text-muted">
                            Fase layanan biasanya didefinisikan saat vendor membuat quotation untuk memberikan detail timeline dan deliverables
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Quotation Items -->
<?php if (isset($quotation_items) && !empty($quotation_items)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-list"></i>
                        <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                            Detail Item Layanan
                        <?php else: ?>
                            Detail Item Penawaran Barang
                        <?php endif; ?>
                    </h4>
                    <div class="card-header-action">
                        <span class="badge badge-info">
                            Total: <?= count($quotation_items) ?> item
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Item</th>
                                    <th width="25%">Description</th>
                                    <th width="8%">Qty</th>
                                    <th width="8%">Unit</th>
                                    <th width="12%">Unit Price</th>
                                    <th width="12%">Total Price</th>
                                    <th width="10%">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grand_total = 0;
                                foreach ($quotation_items as $index => $item):
                                    $item_total = ($item->qty ?? 0) * ($item->unit_price ?? 0);
                                    $grand_total += $item_total;
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td>
                                            <strong><?= html_escape($item->item_name ?? 'No Item Name') ?></strong>
                                            <?php if (!empty($item->material_number)): ?>
                                                <br><code class="text-muted"><?= html_escape($item->material_number) ?></code>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($item->description)): ?>
                                                <?= nl2br(html_escape($item->description)) ?>
                                            <?php else: ?>
                                                <span class="text-muted">No Description</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <strong><?= number_format($item->qty ?? 0, 0, ',', '.') ?></strong>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-outline-secondary">
                                                <?= html_escape($item->unit ?? 'pcs') ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <?php if (isset($item->unit_price) && $item->unit_price > 0): ?>
                                                <?= number_format($item->unit_price, 0, ',', '.') ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right">
                                            <?php if ($item_total > 0): ?>
                                                <strong class="text-success">
                                                    <?= number_format($item_total, 0, ',', '.') ?>
                                                </strong>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($item->notes)): ?>
                                                <span class="badge badge-info"
                                                    title="<?= html_escape($item->notes) ?>"
                                                    data-toggle="tooltip">
                                                    <i class="fa fa-info-circle"></i>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="thead-light">
                                <tr>
                                    <td colspan="6" class="text-right"><strong>Grand Total:</strong></td>
                                    <td class="text-right">
                                        <strong class="text-primary h5">
                                            Rp <?= number_format($grand_total, 0, ',', '.') ?>
                                        </strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Documents/Attachments -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Dokumen Pendukung</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Technical Proposal -->
                    <?php if (!empty($quotation->technical_proposal)): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <h6 class="text-primary"><i class="fa fa-file-text-o"></i> Proposal Teknis Konsultasi</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-pdf-o fa-2x text-danger mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->technical_proposal) ?></strong><br>
                                            <small class="text-muted">Metodologi, pendekatan, dan rencana kerja konsultasi</small>
                                        </div>
                                    </div>
                                <?php elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <h6 class="text-primary"><i class="fa fa-file-text-o"></i> Proposal Teknis Konstruksi</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-pdf-o fa-2x text-danger mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->technical_proposal) ?></strong><br>
                                            <small class="text-muted">Metode pelaksanaan, spesifikasi teknis, dan rencana konstruksi</small>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <h6 class="text-primary"><i class="fa fa-file-text-o"></i> <?php 
                                        if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi')) {
                                            echo 'Proposal Teknis & Metodologi';
                                        } elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')) {
                                            echo 'Dokumen Teknis & Desain';
                                        } else {
                                            echo 'Technical Proposal';
                                        }
                                    ?></h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-pdf-o fa-2x text-danger mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->technical_proposal) ?></strong><br>
                                            <small class="text-muted">Technical specification document</small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->technical_proposal) ?>"
                                        target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->technical_proposal) ?>"
                                        target="_blank" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Financial Proposal -->
                    <?php if (!empty($quotation->financial_proposal)): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <h6 class="text-success"><i class="fa fa-calculator"></i> Proposal Biaya Konsultasi</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-excel-o fa-2x text-success mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->financial_proposal) ?></strong><br>
                                            <small class="text-muted">Rincian biaya konsultasi, fee ahli, dan breakdown honor</small>
                                        </div>
                                    </div>
                                <?php elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <h6 class="text-success"><i class="fa fa-calculator"></i> Proposal Biaya Konstruksi</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-excel-o fa-2x text-success mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->financial_proposal) ?></strong><br>
                                            <small class="text-muted">RAB (Rencana Anggaran Biaya), analisa harga satuan, dan breakdown biaya</small>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <h6 class="text-success"><i class="fa fa-calculator"></i> <?php 
                                        if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi')) {
                                            echo 'Proposal Keuangan & RAB';
                                        } elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')) {
                                            echo 'RAB & Rincian Biaya';
                                        } else {
                                            echo 'Financial Proposal';
                                        }
                                    ?></h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-excel-o fa-2x text-success mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->financial_proposal) ?></strong><br>
                                            <small class="text-muted">Price breakdown and costing</small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->financial_proposal) ?>"
                                        target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->financial_proposal) ?>"
                                        target="_blank" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Company Profile -->
                    <?php if (!empty($quotation->company_profile)): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <h6 class="text-info"><i class="fa fa-building-o"></i> Company Profile</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-file-text fa-2x text-info mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->company_profile) ?></strong><br>
                                        <small class="text-muted">Vendor company profile</small>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->company_profile) ?>"
                                        target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->company_profile) ?>"
                                        target="_blank" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Supporting Documents -->
                    <?php if (!empty($quotation->supporting_docs)): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3">
                                <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <h6 class="text-warning"><i class="fa fa-files-o"></i> Dokumen Pendukung Konsultasi</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-archive-o fa-2x text-warning mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->supporting_docs) ?></strong><br>
                                            <small class="text-muted">Sertifikat ahli, portofolio proyek, dan dokumen pendukung lainnya</small>
                                        </div>
                                    </div>
                                <?php elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                    <h6 class="text-warning"><i class="fa fa-files-o"></i> Dokumen Pendukung Konstruksi</h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-archive-o fa-2x text-warning mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->supporting_docs) ?></strong><br>
                                            <small class="text-muted">SIO, SIUJK, sertifikat K3, gambar kerja, dan dokumen pendukung lainnya</small>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <h6 class="text-warning"><i class="fa fa-files-o"></i> <?php 
                                        if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi')) {
                                            echo 'Dokumen Pendukung Konsultasi';
                                        } elseif (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')) {
                                            echo 'Dokumen Pendukung Konstruksi';
                                        } else {
                                            echo 'Supporting Documents';
                                        }
                                    ?></h6>
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-file-archive-o fa-2x text-warning mr-3"></i>
                                        <div>
                                            <strong><?= html_escape($quotation->supporting_docs) ?></strong><br>
                                            <small class="text-muted">Additional supporting files</small>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="mt-2">
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->supporting_docs) ?>"
                                        target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <a href="<?= base_url('uploads/quotations/' . $quotation->supporting_docs) ?>"
                                        target="_blank" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Work Order Document (for consultation and construction services) -->
                    <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi') && !empty($quotation->work_order_file)): ?>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 border-info">
                                <h6 class="text-info"><i class="fa fa-file-text"></i> Work Order / Surat Perintah Kerja</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-file-pdf-o fa-2x text-danger mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->work_order_file) ?></strong><br>
                                        <small class="text-muted">
                                            Uploaded on <?= date('d/m/Y H:i', strtotime($quotation->work_order_uploaded_at)) ?>
                                            <?php if (!empty($quotation->work_order_notes)): ?>
                                                <br><em><?= html_escape($quotation->work_order_notes) ?></em>
                                            <?php endif; ?>
                                        </small>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <a href="<?= base_url('uploads/work_orders/' . $quotation->work_order_file) ?>"
                                        target="_blank" class="btn btn-sm btn-primary">
                                        <i class="fa fa-download"></i> Download
                                    </a>
                                    <a href="<?= base_url('uploads/work_orders/' . $quotation->work_order_file) ?>"
                                        target="_blank" class="btn btn-sm btn-info">
                                        <i class="fa fa-eye"></i> View
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (empty($quotation->technical_proposal) && empty($quotation->financial_proposal) && empty($quotation->company_profile) && empty($quotation->supporting_docs) && empty($quotation->work_order_file)): ?>
                    <div class="text-center py-4">
                        <i class="fa fa-file-o fa-3x text-muted mb-3"></i>
                        <p class="text-muted">
                            <?php if (isset($tender_info) && ($tender_info->jenis_pengadaan === 'jasa_konsultasi' || $tender_info->jenis_pengadaan === 'jasa_konstruksi' || $tender_info->jenis_pengadaan === 'jasa_kontruksi')): ?>
                                Tidak ada dokumen pendukung layanan yang diupload
                            <?php else: ?>
                                Tidak ada dokumen pendukung yang diupload
                            <?php endif; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Negotiation Integration -->
<?php if (isset($quotation->id_tender)): ?>
    <?php
    // Load negotiation integration if available
    if (file_exists(APPPATH . 'models/M_negotiation.php')) {
        $CI = &get_instance();
        $CI->load->model('M_negotiation');

        // Check if negotiation can be started for this tender
        $can_start_negotiation = $CI->M_negotiation->can_start_negotiation($quotation->id_tender);

        // Get existing negotiations for this tender
        $existing_negotiations = $CI->M_negotiation->get_by_tender($quotation->id_tender);
    } else {
        $can_start_negotiation = ['can_start' => false, 'reason' => 'Negotiation module not available'];
        $existing_negotiations = [];
    }
    ?>

    <div class="row">
        <div class="col-12">
            <div class="card border-info">
                <div class="card-header bg-light">
                    <h4 class="card-title text-info">
                        <i class="fas fa-handshake"></i> Negotiation Status
                    </h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($existing_negotiations)): ?>
                        <!-- Existing Negotiations -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> Active Negotiations Found</h6>
                            <p class="mb-0">This tender already has negotiation processes in progress.</p>
                        </div>

                        <?php foreach ($existing_negotiations as $negotiation): ?>
                            <div class="card mb-2">
                                <div class="card-body p-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <h6 class="mb-1">
                                                <a href="<?= base_url('tender_negotiation/detail/' . $negotiation->id_negotiation) ?>" class="text-decoration-none">
                                                    <?= $negotiation->negotiation_title ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted"><?= $negotiation->id_negotiation ?></small>
                                        </div>
                                        <div class="col-md-3">
                                            <span class="badge badge-<?= $negotiation->status === 'active' ? 'success' : ($negotiation->status === 'completed' ? 'info' : 'secondary') ?>">
                                                <?= ucfirst($negotiation->status) ?>
                                            </span>
                                        </div>
                                        <div class="col-md-3 text-right">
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
                            <h6><i class="fas fa-check-circle"></i> Ready for Negotiation</h6>
                            <p class="mb-0">This quotation's tender has completed evaluation and is ready to start the negotiation process with top-performing vendors.</p>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <h6>What happens when you start negotiation:</h6>
                                <ul class="mb-0">
                                    <li>Select top performing vendors from evaluation results</li>
                                    <li>Send negotiation invitations to selected vendors</li>
                                    <li>Facilitate multi-round price and terms negotiation</li>
                                    <li>Track and analyze vendor responses</li>
                                    <li>Achieve better pricing and contract terms</li>
                                </ul>
                            </div>
                            <div class="col-md-4 text-center">
                                <a href="<?= base_url('tender_negotiation/create/' . $quotation->id_tender) ?>"
                                    class="btn btn-success btn-lg">
                                    <i class="fas fa-handshake"></i><br>
                                    Start Negotiation
                                </a>
                            </div>
                        </div>

                    <?php else: ?>
                        <!-- Cannot Start Negotiation -->
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle"></i> Negotiation Not Available</h6>
                            <p class="mb-0"><strong>Reason:</strong> <?= $can_start_negotiation['reason'] ?></p>
                        </div>

                        <?php if (strpos($can_start_negotiation['reason'], 'evaluation') !== false): ?>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6>To enable negotiation:</h6>
                                    <ol class="mb-0">
                                        <li>Complete quotation evaluation for all vendors</li>
                                        <li>Update tender status to "evaluation_completed"</li>
                                        <li>Ensure at least 2 qualified vendors participated</li>
                                        <li>Return to this page to start negotiation process</li>
                                    </ol>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Activity Log -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Log Aktivitas</h4>
            </div>
            <div class="card-body">
                <div class="activity-log">
                    <div class="activity-item">
                        <div class="activity-content">
                            <strong>Quotation Dibuat</strong><br>
                            Quotation dibuat oleh <?= html_escape($quotation->company_name ?? 'Vendor') ?><br>
                            <small class="text-muted"><?= format_date($quotation->created_at) ?></small>
                        </div>
                    </div>

                    <?php if (!empty($quotation->submitted_at)): ?>
                        <div class="activity-item">
                            <div class="activity-content">
                                <strong>Quotation Disubmit</strong><br>
                                Quotation telah disubmit untuk evaluasi<br>
                                <small class="text-muted"><?= format_date($quotation->submitted_at) ?></small>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($quotation->technical_score) || !empty($quotation->financial_score)): ?>
                        <div class="activity-item">
                            <div class="activity-content">
                                <strong>Evaluasi Selesai</strong><br>
                                Quotation telah dievaluasi dengan skor teknis: <?= $quotation->technical_score ?? 0 ?>
                                dan skor finansial: <?= $quotation->financial_score ?? 0 ?><br>
                                <small class="text-muted"><?= format_date($quotation->updated_at) ?></small>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($quotation->is_winner ?? false): ?>
                        <div class="activity-item">
                            <div class="activity-content">
                                <strong>Ditetapkan Sebagai Pemenang</strong><br>
                                Quotation ini telah ditetapkan sebagai pemenang tender<br>
                                <small class="text-muted"><?= format_date($quotation->updated_at) ?></small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Evaluasi -->
<div class="modal fade" id="modal_evaluation" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h4 class="modal-title">Evaluasi Quotation</h4>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="form_evaluation">
                <div class="modal-body">
                    <input type="hidden" name="id_quotation" value="<?= $quotation->id_quotation ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Skor Teknis (0-100)</label>
                                <input type="number" name="technical_score" class="form-control"
                                    min="0" max="100" step="0.1"
                                    value="<?= $quotation->technical_score ?? '' ?>" required>
                                <small class="form-text text-muted">Penilaian aspek teknis seperti spesifikasi, kualitas, dll.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Skor Finansial (0-100)</label>
                                <input type="number" name="financial_score" class="form-control"
                                    min="0" max="100" step="0.1"
                                    value="<?= $quotation->financial_score ?? '' ?>" required>
                                <small class="form-text text-muted">Penilaian aspek harga dan finansial</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Catatan Evaluasi</label>
                        <textarea name="evaluation_notes" class="form-control" rows="4"
                            placeholder="Berikan catatan atau feedback untuk evaluasi ini..."><?= $quotation->evaluation_notes ?? '' ?></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fa fa-save"></i> Simpan Evaluasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<!-- JavaScript untuk handling actions -->
<script>
    // Initialize tooltips
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();

        // Check if URL contains #evaluation and auto-open evaluation modal
        if (window.location.hash === '#evaluation') {
            evaluateQuotation(<?= $quotation->id_quotation ?>);
        }
    });


    function evaluateQuotation(id) {
        $('#modal_evaluation').modal('show');
    }

    // setWinner function removed as requested

    function printQuotation() {
        window.print();
    }

    function exportQuotation(id) {
        window.location.href = '<?= base_url("quotation/export_pdf/") ?>' + id;
    }

    function createPOFromQuotation(quotationId) {
        console.log('createPOFromQuotation called with ID:', quotationId);
        
        // Check if SweetAlert2 is available
        if (typeof Swal === 'undefined') {
            alert('SweetAlert2 library not loaded');
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi Create PO',
            text: 'Apakah Anda yakin ingin membuat Purchase Order dari quotation pemenang ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-shopping-cart"></i> Ya, Buat PO',
            cancelButtonText: '<i class="fa fa-times"></i> Batal',
            reverseButtons: true
        }).then((result) => {
            console.log('SweetAlert result:', result);
            if (result.value === true || result.isConfirmed) {
                console.log('User confirmed, starting AJAX call...');
                // Show loading
                Swal.fire({
                    title: 'Membuat Purchase Order...',
                    text: 'Mohon tunggu sebentar',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '<?= base_url("purchase_order/create_from_quotation") ?>',
                    type: 'POST',
                    data: {
                        id_quotation: quotationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('PO Creation Response:', response);
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Purchase Order created successfully with number: ' + response.po_number,
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonText: 'View PO',
                                cancelButtonText: 'Stay Here',
                                confirmButtonColor: '#28a745',
                                cancelButtonColor: '#6c757d',
                                reverseButtons: true
                            }).then((result) => {
                                if (result.value === true || result.isConfirmed) {
                                    window.location.href = '<?= base_url("purchase_order/detail/") ?>' + response.id_po;
                                } else {
                                    location.reload();
                                }
                            });
                        } else {
                            Swal.fire('Error', response.message || 'Gagal membuat Purchase Order', 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        console.error('Response Text:', xhr.responseText);
                        console.error('Status:', xhr.status);
                        Swal.fire('Error', 'Gagal membuat Purchase Order: ' + error, 'error');
                    }
                });
            }
        });
    }

    // Handle form evaluation
    $('#form_evaluation').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '<?= base_url("quotation/evaluate") ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Evaluasi berhasil disimpan');
                    $('#modal_evaluation').modal('hide');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menyimpan evaluasi');
            }
        });
    });

    // Upload Work Order function for consultation and construction services
    function uploadWorkOrder(quotationId) {
        console.log('uploadWorkOrder called with ID:', quotationId);
        
        // Check if SweetAlert2 is available
        if (typeof Swal === 'undefined') {
            alert('SweetAlert2 library not loaded');
            return;
        }
        
        // Create modal for work order upload
        Swal.fire({
            title: 'Upload Work Order',
            html: `
                <div class="form-group text-left">
                    <label for="work_order_file">Pilih file Surat Perintah Kerja (PDF):</label>
                    <input type="file" id="work_order_file" name="work_order_file" 
                           accept=".pdf" class="form-control" required>
                    <small class="text-muted">File harus dalam format PDF, maksimal 5MB</small>
                </div>
                <div class="form-group text-left mt-3">
                    <label for="work_order_notes">Catatan (opsional):</label>
                    <textarea id="work_order_notes" name="work_order_notes" 
                              class="form-control" rows="3" 
                              placeholder="Masukkan catatan tambahan..."></textarea>
                </div>
            `,
            showCancelButton: true,
            confirmButtonColor: '#17a2b8',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-upload"></i> Upload',
            cancelButtonText: '<i class="fa fa-times"></i> Batal',
            preConfirm: () => {
                const fileInput = document.getElementById('work_order_file');
                const notesInput = document.getElementById('work_order_notes');
                
                if (!fileInput.files[0]) {
                    Swal.showValidationMessage('Silakan pilih file PDF terlebih dahulu');
                    return false;
                }
                
                const file = fileInput.files[0];
                if (file.type !== 'application/pdf') {
                    Swal.showValidationMessage('File harus dalam format PDF');
                    return false;
                }
                
                if (file.size > 5 * 1024 * 1024) { // 5MB
                    Swal.showValidationMessage('Ukuran file tidak boleh lebih dari 5MB');
                    return false;
                }
                
                return {
                    file: file,
                    notes: notesInput.value
                };
            }
        }).then((result) => {
            console.log('SweetAlert result:', result);
            if (result.isConfirmed || result.value) {
                console.log('User confirmed, starting upload...');
                // Show loading
                Swal.fire({
                    title: 'Uploading Work Order...',
                    text: 'Mohon tunggu sebentar',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Create FormData for file upload
                const formData = new FormData();
                formData.append('id_quotation', quotationId);
                formData.append('work_order_file', result.value.file);
                formData.append('notes', result.value.notes);

                $.ajax({
                    url: '<?= base_url("quotation/upload_work_order") ?>',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        console.log('Upload Work Order Response:', response);
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#28a745'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: response.message || 'Terjadi kesalahan saat upload work order',
                                icon: 'error',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Upload error:', error);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat upload work order: ' + error,
                            icon: 'error',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            }
        });
    }
</script>

<!-- CSS untuk timeline dan styling tambahan -->
<style>
    /* Print styles */
    @media print {

        .btn,
        .card-header-action,
        .timeline,
        .modal {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }

    .activity-log {
        padding: 0;
    }

    .activity-item {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-content {
        line-height: 1.6;
    }

    .badge-outline-secondary {
        color: #6c757d;
        background-color: transparent;
        border: 1px solid #6c757d;
    }

    .badge-lg {
        font-size: 1em;
        padding: 6px 10px;
    }

    .fw-bold {
        font-weight: 600 !important;
    }

    .card-header-action {
        margin-left: auto;
    }

    .progress {
        height: 8px;
    }

    .card.border-primary {
        border-color: #007bff !important;
    }

    .btn-group .btn {
        margin-right: 5px;
    }

    .border.rounded {
        border: 1px solid #dee2e6 !important;
        border-radius: 0.375rem !important;
    }

    /* Service Phase Styles */
    .deliverables-list {
        max-height: 120px;
        overflow-y: auto;
    }

    .deliverable-item {
        display: flex;
        align-items: center;
        margin-bottom: 4px;
    }

    .deliverable-item i {
        margin-right: 6px;
        flex-shrink: 0;
    }

    .phase-timeline {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
    }

    .timeline-phase {
        position: relative;
    }

    .timeline-marker {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        flex-shrink: 0;
    }

    .timeline-content {
        background: white;
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .timeline-phase:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 19px;
        top: 50px;
        width: 2px;
        height: 30px;
        background: #dee2e6;
        z-index: 1;
    }

    .badge-lg {
        font-size: 0.875rem;
        padding: 8px 12px;
    }
</style>