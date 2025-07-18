<?php
/**
 * VENDOR TENDER DETAIL VIEW
 * File: application/views/vendor/tender/detail_tender.php
 * Consistent with existing system styling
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
                        <a href="<?= base_url('vendors') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendor_tender') ?>">Tender Tersedia</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Tender</li>
                </ol>
            </div>
            <h4 class="page-title">
                <a href="<?= base_url('vendor_tender') ?>" class="btn btn-sm btn-secondary waves-effect waves-light">
                    <i class="fe-arrow-left"></i> Kembali
                </a>
                <?php if (isset($tender->submission_deadline) && strtotime($tender->submission_deadline) > time()): ?>
                <button type="button" class="btn btn-sm btn-success waves-effect waves-light" onclick="submit_quotation(<?= $tender->id_tender ?>)">
                    <i class="fe-send"></i> Submit Quotation
                </button>
                <?php endif; ?>
            </h4>
        </div>
    </div>
</div>

<div class="row">
    <!-- Tender Information -->
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-file-text"></i> Informasi Tender
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Nomor Tender</label>
                            <p class="text-muted"><?= $tender->tender_number ?: 'N/A' ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Status</label>
                            <p>
                                <?php 
                                $status_class = '';
                                $status_text = '';
                                switch($tender->status) {
                                    case 'published':
                                        $status_class = 'badge-success';
                                        $status_text = 'Terbuka';
                                        break;
                                    case 'draft':
                                        $status_class = 'badge-warning';
                                        $status_text = 'Draft';
                                        break;
                                    case 'closed':
                                        $status_class = 'badge-danger';
                                        $status_text = 'Tutup';
                                        break;
                                    default:
                                        $status_class = 'badge-secondary';
                                        $status_text = ucfirst($tender->status);
                                }
                                ?>
                                <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Judul Tender</label>
                    <p class="text-muted"><?= $tender->title ?: 'No Title' ?></p>
                </div>

                <div class="form-group">
                    <label class="font-weight-bold">Deskripsi</label>
                    <div class="border p-3 bg-light rounded">
                        <p class="mb-0"><?= nl2br($tender->description ?: 'Tidak ada deskripsi') ?></p>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Jenis Pengadaan</label>
                            <p class="text-muted"><?= $tender->jenis_pengadaan ?: 'N/A' ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Estimasi Budget</label>
                            <p class="text-muted">
                                <?php if (isset($tender->estimated_budget) && $tender->estimated_budget > 0): ?>
                                    Rp <?= number_format($tender->estimated_budget, 0, ',', '.') ?>
                                <?php else: ?>
                                    Tidak ditentukan
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Tanggal Mulai Submission</label>
                            <p class="text-muted">
                                <?php if (isset($tender->submission_start)): ?>
                                    <?= date('d-m-Y H:i', strtotime($tender->submission_start)) ?>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="font-weight-bold">Deadline Submission</label>
                            <p class="text-muted">
                                <?php if (isset($tender->submission_deadline)): ?>
                                    <?= date('d-m-Y H:i', strtotime($tender->submission_deadline)) ?>
                                    <?php 
                                    $deadline = strtotime($tender->submission_deadline);
                                    $now = time();
                                    if ($deadline > $now): 
                                        $diff = $deadline - $now;
                                        $days = floor($diff / (60*60*24));
                                        $hours = floor(($diff % (60*60*24)) / (60*60));
                                    ?>
                                        <br><small class="text-success">
                                            <i class="fe-clock"></i> 
                                            Sisa waktu: <?= $days ?> hari <?= $hours ?> jam
                                        </small>
                                    <?php else: ?>
                                        <br><small class="text-danger">
                                            <i class="fe-alert-circle"></i> Tender sudah ditutup
                                        </small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <?php if (isset($tender->requirements) && !empty($tender->requirements)): ?>
                <div class="form-group">
                    <label class="font-weight-bold">Persyaratan</label>
                    <div class="border p-3 bg-light rounded">
                        <p class="mb-0"><?= nl2br($tender->requirements) ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (isset($tender->specifications) && !empty($tender->specifications)): ?>
                <div class="form-group">
                    <label class="font-weight-bold">Spesifikasi Teknis</label>
                    <div class="border p-3 bg-light rounded">
                        <p class="mb-0"><?= nl2br($tender->specifications) ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Purchase Request Information - Enhanced -->
        <?php 
        // Determine PR data source - check if PR data exists
        $pr_data = null;
        $pr_source = '';
        
        // Priority logic: Check for PR Investasi data first for jasa_konsultasi and jasa_konstruksi
        if (($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') && isset($tender->inv_perusahaan) && !empty($tender->inv_perusahaan)) {
            // For PR Investasi, use investment data directly
            $pr_data = (object)[
                'pr_number' => $tender->pr_number,
                'document_date' => null,
                'recepient' => $tender->inv_perusahaan,
                'no_order' => null,
                'location' => $tender->inv_lokasi,
                'requisitioner' => $tender->inv_direktur,
                'pemohon' => $tender->inv_direktur,
                'jabatan_pemohon' => 'Direktur',
                'penyetuju' => $tender->inv_direktur,
                'jabatan_penyetuju' => 'Direktur',
                'jenis_pengadaan' => $tender->jenis_pengadaan,
                'delivery_date' => null,
                'address' => $tender->inv_wilayah_operasi
            ];
            $pr_source = 'investasi';
        } elseif (isset($tender->pr_keekonomian) && !empty($tender->pr_keekonomian)) {
            // For PR Investasi, use pr_keekonomian data
            $pr_data = $tender->pr_keekonomian;
            $pr_source = 'keekonomian';
        } elseif (!empty($tender->pr_number) || !empty($tender->document_date) || !empty($tender->pemohon)) {
            // For PR Non-Investasi, data is directly in tender object
            $pr_data = $tender;
            $pr_source = 'non_investasi';
        }
        
        // Always show PR section for jasa_konsultasi and jasa_konstruksi even if some fields are empty
        if ($pr_data || $tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi'): 
        ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-file-text"></i> Informasi Purchase Request Lengkap
                </h5>
            </div>
            <div class="card-body">
                <!-- Basic PR Information -->
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="font-weight-bold" width="150">PR Number:</td>
                                <td><?= isset($pr_data->pr_number) && !empty($pr_data->pr_number) ? $pr_data->pr_number : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Document Date:</td>
                                <td><?= isset($pr_data->document_date) && !empty($pr_data->document_date) ? date('d/m/Y', strtotime($pr_data->document_date)) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Recepient:</td>
                                <td><?= isset($pr_data->recepient) && !empty($pr_data->recepient) ? $pr_data->recepient : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">No Order:</td>
                                <td><?= isset($pr_data->no_order) && !empty($pr_data->no_order) ? $pr_data->no_order : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Location:</td>
                                <td><?= isset($pr_data->location) && !empty($pr_data->location) ? $pr_data->location : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Requisitioner:</td>
                                <td><?= isset($pr_data->requisitioner) && !empty($pr_data->requisitioner) ? $pr_data->requisitioner : 'N/A' ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless table-sm">
                            <tr>
                                <td class="font-weight-bold" width="150">Pemohon (Nama/NIK):</td>
                                <td><?= isset($pr_data->pemohon) && !empty($pr_data->pemohon) ? $pr_data->pemohon : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Penyetuju (Nama/NIK):</td>
                                <td><?= isset($pr_data->penyetuju) && !empty($pr_data->penyetuju) ? $pr_data->penyetuju : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Jenis Pengadaan:</td>
                                <td><span class="badge badge-info"><?= isset($pr_data->jenis_pengadaan) && !empty($pr_data->jenis_pengadaan) ? $pr_data->jenis_pengadaan : $tender->jenis_pengadaan ?></span></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Delivery Date:</td>
                                <td><?= isset($pr_data->delivery_date) && !empty($pr_data->delivery_date) ? date('d/m/Y', strtotime($pr_data->delivery_date)) : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Pemohon (Jabatan):</td>
                                <td><?= isset($pr_data->jabatan_pemohon) && !empty($pr_data->jabatan_pemohon) ? $pr_data->jabatan_pemohon : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Penyetuju (Jabatan):</td>
                                <td><?= isset($pr_data->jabatan_penyetuju) && !empty($pr_data->jabatan_penyetuju) ? $pr_data->jabatan_penyetuju : 'N/A' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Additional Information -->
                <?php if (isset($pr_data->address) && !empty($pr_data->address)): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Address:</label>
                            <p class="text-muted"><?= $pr_data->address ?></p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (isset($pr_data->order_text) && !empty($pr_data->order_text)): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Order Text:</label>
                            <div class="border p-3 bg-light rounded">
                                <p class="mb-0"><?= nl2br($pr_data->order_text) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Total Information -->
                <?php if (isset($pr_data->total_pengajuan) && $pr_data->total_pengajuan > 0): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <strong>Total Pengajuan:</strong> 
                            <span class="h5 text-primary">Rp <?= number_format($pr_data->total_pengajuan, 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Detailed Service Information for Jasa Konsultasi and Jasa Konstruksi -->
        <?php if (isset($tender->jenis_pengadaan) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                        <i class="fe-users text-success"></i> Detail Jasa Konsultasi
                    <?php else: ?>
                        <i class="fe-tool text-warning"></i> Detail Jasa Konstruksi
                    <?php endif; ?>
                </h5>
            </div>
            <div class="card-body">
                <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                    <!-- Jasa Konsultasi Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informasi Pekerjaan</h6>
                            <table class="table table-borderless table-sm">
                                <?php if (!empty($pr_data->nama_pekerjaan_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="150">Nama Pekerjaan:</td>
                                        <td><?= $pr_data->nama_pekerjaan_konsultasi ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($pr_data->lokasi_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Lokasi:</td>
                                        <td><?= $pr_data->lokasi_konsultasi ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($pr_data->durasi_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Durasi:</td>
                                        <td>
                                            <?= $pr_data->durasi_konsultasi ?> 
                                            <?= $pr_data->satuan_durasi_konsultasi ?? 'hari' ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($pr_data->estimasi_biaya_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Estimasi Biaya:</td>
                                        <td class="text-success font-weight-bold">
                                            Rp <?= number_format($pr_data->estimasi_biaya_konsultasi, 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Dokumen Terkait</h6>
                            <table class="table table-borderless table-sm">
                                <?php if (!empty($pr_data->dokumen_tor_konsultasi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="150">Dokumen TOR:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $pr_data->dokumen_tor_konsultasi) ?>" 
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
                            </table>
                        </div>
                    </div>
                    <?php if (!empty($pr_data->lingkup_pekerjaan_konsultasi)): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary">Lingkup Pekerjaan</h6>
                                <div class="border rounded p-3 bg-light">
                                    <?= nl2br($pr_data->lingkup_pekerjaan_konsultasi) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($pr_data->justifikasi_kebutuhan_konsultasi)): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary">Justifikasi Kebutuhan</h6>
                                <div class="border rounded p-3 bg-light">
                                    <?= nl2br($pr_data->justifikasi_kebutuhan_konsultasi) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Jasa Konstruksi Details -->
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Informasi Pekerjaan</h6>
                            <table class="table table-borderless table-sm">
                                <?php if (!empty($tender->nama_pekerjaan_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="150">Nama Pekerjaan:</td>
                                        <td><?= $tender->nama_pekerjaan_konstruksi ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->lokasi_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Lokasi:</td>
                                        <td><?= $tender->lokasi_konstruksi ?></td>
                                    </tr>
                                <?php endif; ?>
                                <?php if (!empty($tender->durasi_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold">Durasi:</td>
                                        <td>
                                            <?= $tender->durasi_konstruksi ?> 
                                            <?= $tender->satuan_durasi_konstruksi ?? 'hari' ?>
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
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Dokumen Terkait</h6>
                            <table class="table table-borderless table-sm">
                                <?php if (!empty($tender->dokumen_tor_konstruksi)): ?>
                                    <tr>
                                        <td class="font-weight-bold" width="150">Dokumen TOR:</td>
                                        <td>
                                            <a href="<?= base_url('uploads/procurement/' . $tender->dokumen_tor_konstruksi) ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fe-file"></i> Download TOR
                                            </a>
                                            <?php if (!empty($tender->dokumen_tor_konstruksi_signed)): ?>
                                                <span class="badge badge-success ml-2">
                                                    <i class="fe-check-circle"></i> Dokumen sudah ditandatangani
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
                            </table>
                        </div>
                    </div>
                    <?php if (!empty($tender->lingkup_pekerjaan_konstruksi)): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary">Lingkup Pekerjaan</h6>
                                <div class="border rounded p-3 bg-light">
                                    <?= nl2br($tender->lingkup_pekerjaan_konstruksi) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($tender->justifikasi_kebutuhan_konstruksi)): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary">Justifikasi Kebutuhan</h6>
                                <div class="border rounded p-3 bg-light">
                                    <?= nl2br($tender->justifikasi_kebutuhan_konstruksi) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- PR Items -->
        <?php if (isset($tender->pr_items) && !empty($tender->pr_items)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-list"></i> Item Purchase Request
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Material Number</th>
                                <th>Item</th>
                                <th>Deskripsi</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Harga Estimasi</th>
                                <th>Currency</th>
                                <th>Total</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            $total_amount = 0;
                            foreach ($tender->pr_items as $item): 
                                $item_total = ($item->qty ?? 0) * ($item->price ?? 0);
                                $total_amount += $item_total;
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="text-center">
                                    <?php if (!empty($item->material_number)): ?>
                                        <code><?= $item->material_number ?></code>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= $item->item ?: 'No Item Name' ?></strong></td>
                                <td>
                                    <?php if (!empty($item->description)): ?>
                                        <?= nl2br($item->description) ?>
                                    <?php else: ?>
                                        <span class="text-muted">No Description</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><strong><?= number_format($item->qty ?? 0, 0, ',', '.') ?></strong></td>
                                <td class="text-center">
                                    <span class="badge badge-secondary"><?= $item->unit ?: 'pcs' ?></span>
                                </td>
                                <td class="text-right">
                                    <?php if (isset($item->price) && $item->price > 0): ?>
                                        Rp <?= number_format($item->price, 0, ',', '.') ?>
                                    <?php else: ?>
                                        <span class="text-muted">TBD</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary"><?= $item->currency ?: 'IDR' ?></span>
                                </td>
                                <td class="text-right">
                                    <?php if ($item_total > 0): ?>
                                        <strong class="text-success">Rp <?= number_format($item_total, 0, ',', '.') ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted">TBD</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($item->note)): ?>
                                        <span class="badge badge-info" title="<?= $item->note ?>">
                                            <i class="fe-info"></i>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            
                            <!-- Total Row -->
                            <?php if ($total_amount > 0): ?>
                            <tr class="table-active">
                                <td colspan="8" class="text-right"><strong>Total Keseluruhan:</strong></td>
                                <td class="text-right">
                                    <strong class="text-primary">Rp <?= number_format($total_amount, 0, ',', '.') ?></strong>
                                </td>
                                <td></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Keekonomian Data for Investasi -->
        <?php if (isset($tender->keekonomian_data) && !empty($tender->keekonomian_data)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-trending-up"></i> Data Keekonomian
                </h5>
                <p class="text-muted mb-0">Analisis keekonomian untuk pengajuan investasi</p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td width="150" class="font-weight-bold">NPV:</td>
                                <td width="200"><?= isset($tender->keekonomian_data->npv) ? $tender->keekonomian_data->npv : 'N/A' ?></td>
                                <td width="150" class="font-weight-bold">IRR:</td>
                                <td><?= isset($tender->keekonomian_data->irr) ? $tender->keekonomian_data->irr : 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">PP (Payback Period):</td>
                                <td><?= isset($tender->keekonomian_data->pp) ? $tender->keekonomian_data->pp : 'N/A' ?></td>
                                <td class="font-weight-bold">PI (Profitability Index):</td>
                                <td><?= isset($tender->keekonomian_data->pi) ? $tender->keekonomian_data->pi : 'N/A' ?></td>
                            </tr>
                            <?php if (isset($tender->keekonomian_data->file_additional) || isset($tender->keekonomian_data->file_pr) || isset($tender->keekonomian_data->file_spesifikasi)): ?>
                            <tr>
                                <td class="font-weight-bold">Dokumen:</td>
                                <td colspan="3">
                                    <?php if (!empty($tender->keekonomian_data->file_additional)): ?>
                                        <a href="<?= base_url('uploads/investasi/keekonomian/' . $tender->keekonomian_data->file_additional) ?>" 
                                           target="_blank" class="btn btn-sm btn-outline-primary mr-2">
                                            <i class="fe-download"></i> File Additional
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($tender->keekonomian_data->file_pr)): ?>
                                        <a href="<?= base_url('uploads/investasi/keekonomian/' . $tender->keekonomian_data->file_pr) ?>" 
                                           target="_blank" class="btn btn-sm btn-outline-primary mr-2">
                                            <i class="fe-download"></i> File PR
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($tender->keekonomian_data->file_spesifikasi)): ?>
                                        <a href="<?= base_url('uploads/investasi/keekonomian/' . $tender->keekonomian_data->file_spesifikasi) ?>" 
                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fe-download"></i> File Spesifikasi
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- PR Rekanan -->
        <?php if (isset($tender->pr_rekanan) && !empty($tender->pr_rekanan)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-users"></i> Data Rekanan yang Direkomendasikan
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Rekanan</th>
                                <th>Kategori</th>
                                <th>Kontak</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tender->pr_rekanan as $rekanan): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $rekanan->nama_rekanan ?: '-' ?></td>
                                <td><?= $rekanan->kategori ?: '-' ?></td>
                                <td>
                                    <?php if (isset($rekanan->kontak) && !empty($rekanan->kontak)): ?>
                                        <?= $rekanan->kontak ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= isset($rekanan->status) && $rekanan->status === 'active' ? 'badge-success' : 'badge-secondary' ?>">
                                        <?= ucfirst($rekanan->status ?: 'Unknown') ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tender Documents -->
        <?php if (isset($tender->tender_documents) && !empty($tender->tender_documents)): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-paperclip"></i> Dokumen Tender
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nama Dokumen</th>
                                <th>Ukuran</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tender->tender_documents as $doc): ?>
                            <tr>
                                <td>
                                    <i class="fe-file"></i> <?= $doc->document_name ?: 'Document' ?>
                                </td>
                                <td><?= isset($doc->file_size) ? $doc->file_size : 'N/A' ?></td>
                                <td>
                                    <a href="<?= base_url('uploads/tender/' . $doc->file_path) ?>" 
                                       class="btn btn-xs btn-primary" 
                                       target="_blank">
                                        <i class="fe-download"></i> Download
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- Sidebar -->
    <div class="col-12 col-lg-4">
        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-zap"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($tender->submission_deadline) && strtotime($tender->submission_deadline) > time()): ?>
                    <button type="button" class="btn btn-success btn-block waves-effect waves-light mb-2" onclick="submit_quotation(<?= $tender->id_tender ?>)">
                        <i class="fe-send"></i> Submit Quotation
                    </button>
                    <button type="button" class="btn btn-info btn-block waves-effect waves-light mb-2" onclick="save_draft(<?= $tender->id_tender ?>)">
                        <i class="fe-save"></i> Save as Draft
                    </button>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fe-alert-triangle"></i>
                        Tender sudah ditutup untuk submission
                    </div>
                <?php endif; ?>
                
                <a href="<?= base_url('vendor_tender') ?>" class="btn btn-secondary btn-block waves-effect waves-light">
                    <i class="fe-arrow-left"></i> Kembali ke List
                </a>
            </div>
        </div>

        <!-- Tender Statistics -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-bar-chart-2"></i> Statistik Tender
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-primary"><?= isset($tender->total_participants) ? $tender->total_participants : '0' ?></h3>
                        <p class="text-muted mb-0">Peserta</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-success"><?= isset($tender->total_submissions) ? $tender->total_submissions : '0' ?></h3>
                        <p class="text-muted mb-0">Submission</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fe-phone"></i> Kontak
                </h5>
            </div>
            <div class="card-body">
                <?php if (isset($tender->contact_person) && !empty($tender->contact_person)): ?>
                <p><strong>Contact Person:</strong><br><?= $tender->contact_person ?></p>
                <?php endif; ?>
                
                <?php if (isset($tender->contact_email) && !empty($tender->contact_email)): ?>
                <p><strong>Email:</strong><br>
                    <a href="mailto:<?= $tender->contact_email ?>"><?= $tender->contact_email ?></a>
                </p>
                <?php endif; ?>
                
                <?php if (isset($tender->contact_phone) && !empty($tender->contact_phone)): ?>
                <p><strong>Telepon:</strong><br><?= $tender->contact_phone ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function submit_quotation(id_tender) {
    // Get tender number from the page
    var tenderNumber = '<?= isset($tender->tender_number) ? $tender->tender_number : "Tender ini" ?>';
    
    // Use SweetAlert if available, fallback to confirm
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Submit Quotation',
            html: 'Anda akan membuat quotation untuk:<br><strong>' + tenderNumber + '</strong>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-paper-plane"></i> Ya, Lanjutkan',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Loading...',
                    text: 'Mempersiapkan form quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Redirect to quotation create page
                window.location.href = '<?= base_url('vendors/quotation/create/') ?>' + id_tender;
            }
        });
    } else {
        // Fallback to confirm dialog
        if (confirm('Apakah Anda yakin ingin submit quotation untuk tender ini?')) {
            window.location.href = '<?= base_url('vendors/quotation/create/') ?>' + id_tender;
        }
    }
}

function save_draft(id_tender) {
    window.location.href = '<?= base_url('vendors/quotation/create/') ?>' + id_tender + '?mode=draft';
}
</script>

<?php $this->load->view('templates/includes/footer') ?>