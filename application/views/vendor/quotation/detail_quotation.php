<?php

/**
 * File: application/views/vendor/quotation/detail_quotation.php
 * Detail quotation untuk vendor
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

.swal2-content {
    text-align: center !important;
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

<!-- Breadcrumb & Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendors') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendors/quotation') ?>">Quotation</a>
                    </li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-file-text mr-1"></i> Detail Quotation
                <a href="<?= base_url('vendors/quotation') ?>" class="btn btn-sm btn-secondary waves-effect waves-light ml-2">
                    <i class="fe-arrow-left"></i> Kembali
                </a>
            </h4>
        </div>
    </div>
</div>

<!-- Status Banner -->
<div class="row">
    <div class="col-12">
        <?php 
        // Check if winner first, then submission status
        if ($quotation->is_winner == 1) {
            $alert_class = 'primary';
            $icon = 'award';
            $status_text = 'Won';
            $message = 'Selamat! Quotation Anda telah terpilih sebagai pemenang tender pada ' . date('d/m/Y H:i', strtotime($quotation->updated_at));
        } elseif ($quotation->submission_status === 'submitted') {
            $alert_class = 'success';
            $icon = 'check-circle';
            $status_text = 'Submitted';
            $message = 'Quotation telah berhasil disubmit pada ' . date('d/m/Y H:i', strtotime($quotation->submitted_at));
        } elseif ($quotation->submission_status === 'withdrawn') {
            $alert_class = 'danger';
            $icon = 'x-circle';
            $status_text = 'Withdrawn';
            $message = 'Quotation telah ditarik. Anda dapat submit ulang jika diperlukan.';
        } else {
            $alert_class = 'warning';
            $icon = 'clock';
            $status_text = 'Draft';
            $message = 'Quotation masih dalam status draft. Anda dapat melakukan edit sebelum submit.';
        }
        ?>
        <div class="alert alert-<?= $alert_class ?> alert-dismissible">
            <h5 class="alert-heading">
                <i class="fe-<?= $icon ?>"></i>
                Status: <?= $status_text ?>
            </h5>
            <p class="mb-0">
                <?= $message ?>
                <?php if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') && ($quotation->is_winner ?? false) && !empty($quotation->work_order_file)): ?>
                    <br><br>
                    <span class="badge badge-success badge-lg">
                        <i class="fe-file-text"></i> Work Order Received
                    </span>
                    <small class="text-muted d-block mt-1">
                        Work order document has been sent on <?= date('d/m/Y H:i', strtotime($quotation->work_order_uploaded_at)) ?>
                    </small>
                    <div class="mt-2">
                        <a href="<?= base_url('vendor_quotation/download_work_order/' . $quotation->id_quotation) ?>" 
                           class="btn btn-sm btn-success">
                            <i class="fe-download"></i> Download Work Order
                        </a>
                    </div>
                <?php endif; ?>
            </p>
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
                                <td><?= $tender->tender_number ?: 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Judul:</td>
                                <td><?= html_escape($tender->title) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Kategori:</td>
                                <td>
                                    <span class="badge badge-info"><?= $tender->jenis_pengadaan ?></span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Batas Submit:</td>
                                <td><?= date('d/m/Y H:i', strtotime($tender->submission_deadline)) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">HPS:</td>
                                <td><?= ($tender->currency ?? 'IDR') . ' ' . number_format($tender->estimated_budget ?? 0, 0, ',', '.') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Metode:</td>
                                <td><?= $tender->metode_pengadaan ?? 'N/A' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Service-Specific Information for Jasa Konsultasi and Jasa Konstruksi -->
<?php if (isset($tender->jenis_pengadaan) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                        <i class="fe-users mr-1"></i> Detail Jasa Konsultasi
                    <?php else: ?>
                        <i class="fe-tool mr-1"></i> Detail Jasa Konstruksi
                    <?php endif; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Informasi Pekerjaan</h6>
                        <table class="table table-borderless table-sm">
                            <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                <?php if (!empty($tender->nama_pekerjaan_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Nama Pekerjaan:</td>
                                        <td><?= html_escape($tender->nama_pekerjaan_konsultasi) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->lokasi_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Lokasi:</td>
                                        <td><?= html_escape($tender->lokasi_konsultasi) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->durasi_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Durasi:</td>
                                        <td>
                                            <?= html_escape($tender->durasi_konsultasi) ?> 
                                            <?= html_escape($tender->satuan_durasi_konsultasi ?? 'hari') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->estimasi_biaya_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Estimasi Biaya:</td>
                                        <td class="text-success font-weight-bold">
                                            Rp <?= number_format($tender->estimasi_biaya_konsultasi, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (!empty($tender->nama_pekerjaan_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Nama Pekerjaan:</td>
                                        <td><?= html_escape($tender->nama_pekerjaan_konstruksi) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->lokasi_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Lokasi:</td>
                                        <td><?= html_escape($tender->lokasi_konstruksi) ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->durasi_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Durasi:</td>
                                        <td>
                                            <?= html_escape($tender->durasi_konstruksi) ?> 
                                            <?= html_escape($tender->satuan_durasi_konstruksi ?? 'hari') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->estimasi_biaya_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Estimasi Biaya:</td>
                                        <td class="text-success font-weight-bold">
                                            Rp <?= number_format($tender->estimasi_biaya_konstruksi, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endif; ?>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Dokumen Terkait</h6>
                        <table class="table table-borderless table-sm">
                            <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                <?php if (!empty($tender->dokumen_tor_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Dokumen TOR:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_tor_konsultasi) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fe-file"></i> Download TOR
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->dokumen_kak_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Dokumen KAK:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_kak_konsultasi) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-info">
                                                <i class="fe-file-text"></i> Download KAK
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->dokumen_pendukung_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Dokumen Pendukung:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_pendukung_konsultasi) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="fe-paperclip"></i> Download Pendukung
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (!empty($tender->dokumen_tor_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="40%">Dokumen TOR:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_tor_konstruksi) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fe-file"></i> Download TOR
                                            </a>
                                            <?php if (!empty($tender->dokumen_tor_konstruksi_signed)): ?>
                                                <span class="badge badge-success ml-2">
                                                    <i class="fe-check-circle"></i> Ditandatangani
                                                </span>
                                                <br>
                                                <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_tor_konstruksi_signed) ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-success mt-1">
                                                    <i class="fe-file"></i> Download TOR Signed
                                                </a>
                                                <?php if (!empty($tender->construction_tor_signature_date)): ?>
                                                    <br><small class="text-muted">Ditandatangani: <?= date('d/m/Y H:i', strtotime($tender->construction_tor_signature_date)) ?></small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge badge-warning ml-2">
                                                    <i class="fe-clock"></i> Belum ditandatangani
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->dokumen_pendukung_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Dokumen Pendukung:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_pendukung_konstruksi) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-secondary">
                                                <i class="fe-paperclip"></i> Download Pendukung
                                            </a>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                
                <!-- Scope of Work Section -->
                <?php 
                $lingkup_pekerjaan = '';
                if ($tender->jenis_pengadaan === 'jasa_konsultasi' && !empty($tender->lingkup_pekerjaan_konsultasi)) {
                    $lingkup_pekerjaan = $tender->lingkup_pekerjaan_konsultasi;
                } elseif (($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') && !empty($tender->lingkup_pekerjaan_konstruksi)) {
                    $lingkup_pekerjaan = $tender->lingkup_pekerjaan_konstruksi;
                }
                
                if (!empty($lingkup_pekerjaan)): 
                ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary">Lingkup Pekerjaan</h6>
                        <div class="border rounded p-3 bg-light">
                            <?= nl2br(html_escape($lingkup_pekerjaan)) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Justification Section -->
                <?php 
                $justifikasi = '';
                if ($tender->jenis_pengadaan === 'jasa_konsultasi' && !empty($tender->justifikasi_kebutuhan_konsultasi)) {
                    $justifikasi = $tender->justifikasi_kebutuhan_konsultasi;
                } elseif (($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') && !empty($tender->justifikasi_kebutuhan_konstruksi)) {
                    $justifikasi = $tender->justifikasi_kebutuhan_konstruksi;
                }
                
                if (!empty($justifikasi)): 
                ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary">Justifikasi Kebutuhan</h6>
                        <div class="border rounded p-3 bg-light">
                            <?= nl2br(html_escape($justifikasi)) ?>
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
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fe-layers mr-1"></i> 
                    <?php if (isset($tender->jenis_pengadaan) && $tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                        Fase Layanan Konsultasi
                    <?php elseif (isset($tender->jenis_pengadaan) && ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
                        Fase Pekerjaan Konstruksi
                    <?php else: ?>
                        Fase Layanan
                    <?php endif; ?>
                    <span class="badge badge-primary ml-2"><?= count($service_phases) ?> fase</span>
                </h5>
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
                                                        <i class="fe-check-circle text-success"></i>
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
                                    <strong class="text-primary h6">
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
                    <h6 class="text-primary mb-3"><i class="fe-clock mr-1"></i> Timeline Pelaksanaan</h6>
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
<?php elseif (isset($tender->jenis_pengadaan) && in_array($tender->jenis_pengadaan, ['jasa_konsultasi', 'jasa_konstruksi', 'jasa_kontruksi'])): ?>
    <!-- No Service Phases Available -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="card-title mb-0">
                        <i class="fe-layers mr-1"></i> 
                        <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                            Fase Layanan Konsultasi
                        <?php elseif (in_array($tender->jenis_pengadaan, ['jasa_konstruksi', 'jasa_kontruksi'])): ?>
                            Fase Pekerjaan Konstruksi
                        <?php else: ?>
                            Fase Layanan
                        <?php endif; ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fe-layers fa-3x text-muted mb-3"></i>
                        <p class="text-muted">
                            <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                Belum ada fase layanan konsultasi yang didefinisikan untuk quotation ini
                            <?php elseif (in_array($tender->jenis_pengadaan, ['jasa_konstruksi', 'jasa_kontruksi'])): ?>
                                Belum ada fase pekerjaan konstruksi yang didefinisikan untuk quotation ini
                            <?php else: ?>
                                Belum ada fase layanan yang didefinisikan untuk quotation ini
                            <?php endif; ?>
                        </p>
                        <small class="text-muted">
                            Fase layanan biasanya didefinisikan saat membuat quotation untuk memberikan detail timeline dan deliverables
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Quotation Details -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-dollar-sign mr-1"></i> Detail Penawaran
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Total Harga:</td>
                                <td class="text-success font-weight-bold">
                                    <?= $quotation->total_price > 0 ? 
                                        ($quotation->currency ?? 'IDR') . ' ' . number_format($quotation->total_price, 0, ',', '.') : 
                                        '<span class="text-muted">Belum diisi</span>' ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Delivery Days:</td>
                                <td><?= ($quotation->delivery_days ?? 'N/A') ?> hari</td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Warranty:</td>
                                <td><?= ($quotation->warranty_months ?? 'N/A') ?> bulan</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Payment Terms:</td>
                                <td><?= html_escape($quotation->payment_terms ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Created:</td>
                                <td><?= date('d/m/Y H:i', strtotime($quotation->created_at)) ?></td>
                            </tr>
                            <?php if ($quotation->submission_status === 'submitted'): ?>
                            <tr>
                                <td class="font-weight-bold">Submitted:</td>
                                <td><?= date('d/m/Y H:i', strtotime($quotation->submitted_at)) ?></td>
                            </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                
                <?php if (!empty($quotation->technical_notes)): ?>
                <div class="mt-3">
                    <h6 class="font-weight-bold">Technical Notes:</h6>
                    <div class="border rounded p-3 bg-light">
                        <?= nl2br(html_escape($quotation->technical_notes)) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Service Methodology & Team Details (for Consultation/Construction services) -->
<?php if (isset($tender->jenis_pengadaan) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                        <i class="fe-users mr-1"></i> Detail Metodologi & Tim Konsultasi
                    <?php else: ?>
                        <i class="fe-tool mr-1"></i> Detail Metode Pelaksanaan & Tim Konstruksi
                    <?php endif; ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Pendekatan & Metodologi</h6>
                        <table class="table table-borderless table-sm">
                            <?php if (!empty($quotation->consultation_approach)): ?>
                                <tr>
                                    <td class="font-weight-bold" width="40%"><?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Pendekatan:' : 'Metode Pelaksanaan:' ?></td>
                                    <td>
                                        <span class="badge badge-primary"><?= ucfirst(str_replace('_', ' ', $quotation->consultation_approach)) ?></span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($quotation->estimated_duration)): ?>
                                <tr>
                                    <td class="font-weight-bold">Estimasi Durasi:</td>
                                    <td>
                                        <?= $quotation->estimated_duration ?> 
                                        <?= $quotation->duration_unit ?? 'hari' ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($quotation->team_size)): ?>
                                <tr>
                                    <td class="font-weight-bold">Ukuran Tim:</td>
                                    <td><?= $quotation->team_size ?> orang</td>
                                </tr>
                            <?php endif; ?>
                            <?php if (!empty($quotation->project_location)): ?>
                                <tr>
                                    <td class="font-weight-bold">Lokasi Kerja:</td>
                                    <td>
                                        <span class="badge badge-info"><?= ucfirst($quotation->project_location) ?></span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Tim & Keahlian</h6>
                        <?php if (!empty($quotation->team_structure)): ?>
                            <div class="mb-3">
                                <label class="font-weight-bold">Struktur Tim:</label>
                                <div class="border rounded p-2 bg-light">
                                    <?= nl2br(html_escape($quotation->team_structure)) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($quotation->key_expertise)): ?>
                            <div class="mb-3">
                                <label class="font-weight-bold">Keahlian Utama:</label>
                                <div class="border rounded p-2 bg-light">
                                    <?= nl2br(html_escape($quotation->key_expertise)) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($quotation->previous_experience)): ?>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="text-primary">Pengalaman Relevan</h6>
                        <div class="border rounded p-3 bg-light">
                            <?= nl2br(html_escape($quotation->previous_experience)) ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Item Details & Pricing Section -->
<?php if (!empty($quotation_items) && !empty($quotation_items['items'])): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-list mr-1"></i> Item Details & Pricing
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Device Type</th>
                                <th width="12%">Brand</th>
                                <th width="12%">Model</th>
                                <th width="20%">Specification</th>
                                <th width="8%">Qty</th>
                                <th width="12%">Monthly Price</th>
                                <th width="8%">Period</th>
                                <th width="12%">Total Cost</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $grand_total = 0;
                            foreach ($quotation_items['items'] as $item): 
                                $quantity = $item->quantity ?? 1;
                                $monthly_price = $item->monthly_rental_price ?? 0;
                                $rental_period = $item->rental_period_months ?? 1;
                                $total_cost = $item->total_rental_cost ?? ($quantity * $monthly_price * $rental_period);
                                $grand_total += $total_cost;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td>
                                    <strong><?= html_escape($item->device_type ?? 'N/A') ?></strong>
                                </td>
                                <td>
                                    <strong><?= html_escape($item->device_brand ?? 'N/A') ?></strong>
                                </td>
                                <td>
                                    <strong><?= html_escape($item->device_model ?? 'N/A') ?></strong>
                                </td>
                                <td>
                                    <small class="text-muted"><?= nl2br(html_escape($item->device_specification ?? '')) ?></small>
                                </td>
                                <td class="text-center"><?= number_format($quantity) ?></td>
                                <td class="text-right">
                                    <strong class="text-primary">Rp <?= number_format($monthly_price, 0, ',', '.') ?></strong>
                                </td>
                                <td class="text-center"><?= $rental_period ?> bulan</td>
                                <td class="text-right">
                                    <strong class="text-success">
                                        Rp <?= number_format($total_cost, 0, ',', '.') ?>
                                    </strong>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="thead-light">
                            <tr>
                                <td colspan="8" class="text-right font-weight-bold">Grand Total:</td>
                                <td class="text-right">
                                    <h5 class="text-success mb-0">
                                        Rp <?= number_format($grand_total, 0, ',', '.') ?>
                                    </h5>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Pricing Summary -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="fe-info"></i> Pricing Summary</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm table-borderless mb-0">
                                    <tr>
                                        <td>Subtotal:</td>
                                        <td class="text-right">
                                            Rp <?= number_format($grand_total, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Total Items:</td>
                                        <td class="text-right"><?= count($quotation_items['items']) ?> items</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td><strong>Final Total:</strong></td>
                                        <td class="text-right">
                                            <strong class="text-success">
                                                Rp <?= number_format($grand_total, 0, ',', '.') ?>
                                            </strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card border-warning">
                            <div class="card-header bg-warning text-dark">
                                <h6 class="mb-0"><i class="fe-clock"></i> Terms & Conditions</h6>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li><strong>Delivery:</strong> <?= ($quotation->delivery_days ?? 'N/A') ?> hari kerja</li>
                                    <li><strong>Warranty:</strong> <?= ($quotation->warranty_months ?? 'N/A') ?> bulan</li>
                                    <li><strong>Payment:</strong> <?= html_escape($quotation->payment_terms ?? 'N/A') ?></li>
                                    <li><strong>Currency:</strong> <?= ($quotation->currency ?? 'IDR') ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Purchase Request Details (if available) -->
<?php if (!empty($pr_data)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-file-text mr-1"></i> Purchase Request Details
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">PR Number:</td>
                                <td><?= html_escape($pr_data->pr_number ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Department:</td>
                                <td><?= html_escape($pr_data->department ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Requestor:</td>
                                <td><?= html_escape($pr_data->requestor_name ?? 'N/A') ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Request Date:</td>
                                <td><?= isset($pr_data->request_date) ? date('d/m/Y', strtotime($pr_data->request_date)) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Total Budget:</td>
                                <td class="text-success font-weight-bold">
                                    <?= ($pr_data->currency ?? 'IDR') . ' ' . number_format($pr_data->total_pengajuan ?? 0, 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Status:</td>
                                <td>
                                    <span class="badge badge-info"><?= ucfirst($pr_data->status ?? 'active') ?></span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <?php if (!empty($pr_data->description)): ?>
                <div class="mt-3">
                    <h6 class="font-weight-bold">PR Description:</h6>
                    <div class="border rounded p-3 bg-light">
                        <?= nl2br(html_escape($pr_data->description)) ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Documents Section -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-paperclip mr-1"></i> Dokumen Pendukung
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Technical Proposal -->
                    <?php if (!empty($quotation->technical_proposal)): ?>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                <h6 class="text-primary"><i class="fe-file-text"></i> Proposal Teknis Konsultasi</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-danger mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->technical_proposal) ?></strong><br>
                                        <small class="text-muted">Metodologi, pendekatan, dan rencana kerja konsultasi</small>
                                    </div>
                                </div>
                            <?php elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi'): ?>
                                <h6 class="text-primary"><i class="fe-file-text"></i> Proposal Teknis Konstruksi</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-danger mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->technical_proposal) ?></strong><br>
                                        <small class="text-muted">Metode pelaksanaan, spesifikasi teknis, dan rencana konstruksi</small>
                                    </div>
                                </div>
                            <?php else: ?>
                                <h6 class="text-primary"><i class="fe-file-text"></i> <?php 
                                    if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi')) {
                                        echo 'Proposal Teknis & Metodologi';
                                    } elseif (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')) {
                                        echo 'Dokumen Teknis & Desain';
                                    } else {
                                        echo 'Technical Proposal';
                                    }
                                ?></h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-danger mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->technical_proposal) ?></strong><br>
                                        <small class="text-muted">Technical specification document</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="mt-2">
                                <a href="<?= base_url('uploads/quotations/' . $quotation->technical_proposal) ?>" 
                                   target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fe-download"></i> Download
                                </a>
                                <a href="<?= base_url('uploads/quotations/' . $quotation->technical_proposal) ?>" 
                                   target="_blank" class="btn btn-sm btn-info">
                                    <i class="fe-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Financial Proposal -->
                    <?php if (!empty($quotation->financial_proposal)): ?>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                <h6 class="text-success"><i class="fe-calculator"></i> Proposal Biaya Konsultasi</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-success mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->financial_proposal) ?></strong><br>
                                        <small class="text-muted">Rincian biaya konsultasi, fee ahli, dan breakdown honor</small>
                                    </div>
                                </div>
                            <?php elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi'): ?>
                                <h6 class="text-success"><i class="fe-calculator"></i> Proposal Biaya Konstruksi</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-success mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->financial_proposal) ?></strong><br>
                                        <small class="text-muted">RAB (Rencana Anggaran Biaya), analisa harga satuan, dan breakdown biaya</small>
                                    </div>
                                </div>
                            <?php else: ?>
                                <h6 class="text-success"><i class="fe-calculator"></i> <?php 
                                    if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi')) {
                                        echo 'Proposal Keuangan & RAB';
                                    } elseif (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')) {
                                        echo 'RAB & Rincian Biaya';
                                    } else {
                                        echo 'Financial Proposal';
                                    }
                                ?></h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-success mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->financial_proposal) ?></strong><br>
                                        <small class="text-muted">Price breakdown and costing</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="mt-2">
                                <a href="<?= base_url('uploads/quotations/' . $quotation->financial_proposal) ?>" 
                                   target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fe-download"></i> Download
                                </a>
                                <a href="<?= base_url('uploads/quotations/' . $quotation->financial_proposal) ?>" 
                                   target="_blank" class="btn btn-sm btn-info">
                                    <i class="fe-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Company Profile -->
                    <?php if (!empty($quotation->company_profile)): ?>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <h6 class="text-info"><i class="fe-building"></i> Company Profile</h6>
                            <div class="d-flex align-items-center">
                                <i class="fe-file fa-2x text-info mr-3"></i>
                                <div>
                                    <strong><?= html_escape($quotation->company_profile) ?></strong><br>
                                    <small class="text-muted">Vendor company profile</small>
                                </div>
                            </div>
                            <div class="mt-2">
                                <a href="<?= base_url('uploads/quotations/' . $quotation->company_profile) ?>" 
                                   target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fe-download"></i> Download
                                </a>
                                <a href="<?= base_url('uploads/quotations/' . $quotation->company_profile) ?>" 
                                   target="_blank" class="btn btn-sm btn-info">
                                    <i class="fe-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Supporting Documents -->
                    <?php if (!empty($quotation->supporting_docs)): ?>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3">
                            <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                <h6 class="text-warning"><i class="fe-folder"></i> Dokumen Pendukung Konsultasi</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-warning mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->supporting_docs) ?></strong><br>
                                        <small class="text-muted">Sertifikat ahli, portofolio proyek, dan dokumen pendukung lainnya</small>
                                    </div>
                                </div>
                            <?php elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi'): ?>
                                <h6 class="text-warning"><i class="fe-folder"></i> Dokumen Pendukung Konstruksi</h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-warning mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->supporting_docs) ?></strong><br>
                                        <small class="text-muted">SIO, SIUJK, sertifikat K3, gambar kerja, dan dokumen pendukung lainnya</small>
                                    </div>
                                </div>
                            <?php else: ?>
                                <h6 class="text-warning"><i class="fe-folder"></i> <?php 
                                    if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi')) {
                                        echo 'Dokumen Pendukung Konsultasi';
                                    } elseif (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')) {
                                        echo 'Dokumen Pendukung Konstruksi';
                                    } else {
                                        echo 'Supporting Documents';
                                    }
                                ?></h6>
                                <div class="d-flex align-items-center">
                                    <i class="fe-file fa-2x text-warning mr-3"></i>
                                    <div>
                                        <strong><?= html_escape($quotation->supporting_docs) ?></strong><br>
                                        <small class="text-muted">Additional supporting files</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="mt-2">
                                <a href="<?= base_url('uploads/quotations/' . $quotation->supporting_docs) ?>" 
                                   target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fe-download"></i> Download
                                </a>
                                <a href="<?= base_url('uploads/quotations/' . $quotation->supporting_docs) ?>" 
                                   target="_blank" class="btn btn-sm btn-info">
                                    <i class="fe-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Work Order Document (for consultation services) -->
                    <?php if (isset($tender) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') && ($quotation->is_winner ?? false) && !empty($quotation->work_order_file)): ?>
                    <div class="col-md-6 mb-3">
                        <div class="border rounded p-3 border-success">
                            <h6 class="text-success"><i class="fe-file-text"></i> Work Order / Surat Perintah Kerja</h6>
                            <div class="d-flex align-items-center">
                                <i class="fe-file fa-2x text-danger mr-3"></i>
                                <div>
                                    <strong><?= html_escape($quotation->work_order_file) ?></strong><br>
                                    <small class="text-muted">
                                        Received on <?= date('d/m/Y H:i', strtotime($quotation->work_order_uploaded_at)) ?>
                                        <?php if (!empty($quotation->work_order_notes)): ?>
                                            <br><em><?= html_escape($quotation->work_order_notes) ?></em>
                                        <?php endif; ?>
                                    </small>
                                </div>
                            </div>
                            <div class="mt-2">
                                <a href="<?= base_url('uploads/work_orders/' . $quotation->work_order_file) ?>" 
                                   target="_blank" class="btn btn-sm btn-success">
                                    <i class="fe-download"></i> Download
                                </a>
                                <a href="<?= base_url('uploads/work_orders/' . $quotation->work_order_file) ?>" 
                                   target="_blank" class="btn btn-sm btn-info">
                                    <i class="fe-eye"></i> View
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if (empty($quotation->technical_proposal) && empty($quotation->financial_proposal) && empty($quotation->company_profile) && empty($quotation->supporting_docs) && empty($quotation->work_order_file)): ?>
                    <div class="text-center py-4">
                        <i class="fe-file fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Tidak ada dokumen pendukung yang diupload</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <a href="<?= base_url('vendors/quotation') ?>" class="btn btn-secondary waves-effect waves-light">
                    <i class="fe-arrow-left mr-1"></i> Kembali ke List
                </a>
                
                <?php if ($quotation->is_winner == 1): ?>
                    <div class="alert alert-success mt-3">
                        <i class="fe-award mr-2"></i>
                        <strong>Congratulations!</strong> Quotation ini telah terpilih sebagai pemenang tender.
                    </div>
                <?php elseif ($quotation->submission_status === 'draft'): ?>
                    <a href="<?= base_url('vendor_quotation/edit/' . $quotation->id_quotation) ?>" class="btn btn-warning waves-effect waves-light ml-2">
                        <i class="fe-edit mr-1"></i> Edit Quotation
                    </a>
                    <button type="button" class="btn btn-success waves-effect waves-light ml-2" onclick="submitQuotation(<?= $quotation->id_quotation ?>)">
                        <i class="fe-send mr-1"></i> Submit Quotation
                    </button>
                <?php elseif ($quotation->submission_status === 'submitted'): ?>
                    <button type="button" class="btn btn-warning waves-effect waves-light ml-2" onclick="withdrawQuotation(<?= $quotation->id_quotation ?>)">
                        <i class="fe-x mr-1"></i> Withdraw Quotation
                    </button>
                <?php elseif ($quotation->submission_status === 'withdrawn'): ?>
                    <button type="button" class="btn btn-success waves-effect waves-light ml-2" onclick="submitQuotation(<?= $quotation->id_quotation ?>)">
                        <i class="fe-send mr-1"></i> Submit Ulang
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<!-- Include SweetAlert2 if not already included -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Wait for document to be ready before executing functions
$(document).ready(function() {
    // Submit quotation function
    window.submitQuotation = function(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Submit Quotation',
            text: 'Apakah Anda yakin ingin submit quotation ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Submit!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Sedang memproses submit quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Redirect to submit endpoint
                window.location.href = '<?= base_url() ?>vendor_quotation/submit/' + id_quotation;
            }
        });
    };

    // Withdraw quotation function
    window.withdrawQuotation = function(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

    Swal.fire({
        title: 'Withdraw Quotation',
        text: 'Apakah Anda yakin ingin menarik quotation ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Tarik!',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing...',
                text: 'Sedang menarik quotation',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Debug log
            const withdrawUrl = '<?= base_url() ?>vendor_quotation/withdraw/' + id_quotation;
            console.log('Withdraw URL:', withdrawUrl);
            console.log('ID Quotation:', id_quotation);
            
            // Send AJAX request using vanilla JavaScript
            const xhr = new XMLHttpRequest();
            xhr.open('POST', withdrawUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            xhr.timeout = 30000; // 30 seconds timeout
            
            xhr.onload = function() {
                try {
                    const response = JSON.parse(xhr.responseText);
                    console.log('Withdraw response:', response); // Debug log
                    
                    if (response && response.status) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Redirect back to quotation list
                            window.location.href = '<?= base_url() ?>vendors/quotation';
                        });
                    } else {
                        Swal.fire({
                            title: 'Gagal!',
                            text: (response && response.message) || 'Terjadi kesalahan',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                } catch (e) {
                    console.error('Parse error:', e, 'Response:', xhr.responseText);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Invalid response format',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            };
            
            xhr.onerror = function() {
                console.error('Network error');
                Swal.fire({
                    title: 'Error!',
                    text: 'Network error - check your connection',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            };
            
            xhr.ontimeout = function() {
                console.error('Request timeout');
                Swal.fire({
                    title: 'Error!',
                    text: 'Request timeout - silakan coba lagi',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            };
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status !== 200) {
                        console.error('HTTP Error:', xhr.status, xhr.statusText, xhr.responseText);
                        let errorMessage = 'HTTP Error: ' + xhr.status;
                        if (xhr.status === 404) {
                            errorMessage = 'Endpoint tidak ditemukan';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Internal server error';
                        }
                        
                        Swal.fire({
                            title: 'Error!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                }
            };
            
            xhr.send();
        }
    });
    };
});
</script>