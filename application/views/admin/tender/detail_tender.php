<?php
// Pastikan tender data ada
if (!isset($tender) || empty($tender)) {
    show_error('Data tender tidak ditemukan');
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
        'published' => 'primary',
        'submission_open' => 'success',
        'evaluation' => 'warning',
        'awarded' => 'info',
        'cancelled' => 'danger'
    ];
    $class = isset($badges[$status]) ? $badges[$status] : 'info';
    return '<span class="badge badge-' . $class . '">' . ucfirst($status) . '</span>';
}

function get_priority_badge($priority)
{
    $badges = [
        'urgent' => 'danger',
        'high' => 'warning',
        'normal' => 'primary',
        'low' => 'secondary'
    ];
    $class = isset($badges[$priority]) ? $badges[$priority] : 'primary';
    return '<span class="badge badge-' . $class . '">' . ucfirst($priority) . '</span>';
}

// Determine source of items based on tender type
$items_source = '';
$pr_keekonomian_data = null;
if (!empty($tender->id_pengajuan_pembelian_non_investasi)) {
    $items_source = 'PR Non-Investasi';
} elseif (!empty($tender->id_pengajuan_pembelian_investasi)) {
    $items_source = 'PR Keekonomian (dari PR Investasi)';
    $pr_keekonomian_data = $pr_keekonomian ?? null;
}
?>

<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Detail Tender</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('admin_tender') ?>">Tender Management</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Tender</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Tender Header Info -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="card-title mb-0">
                            <?= html_escape($tender->tender_number ?? 'N/A') ?>
                        </h4>
                        <p class="card-title-desc mb-0">
                            <?= html_escape($tender->title ?? 'No Title') ?>
                        </p>
                    </div>
                    <div class="text-end">
                        <?= get_status_badge($tender->status ?? 'draft') ?>
                        <?php if (isset($tender->priority)): ?>
                            <?= get_priority_badge($tender->priority) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <!-- Action Buttons -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="btn-group" role="group">
                            <a href="<?= base_url('admin_tender') ?>" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Kembali
                            </a>

                            <?php if ($tender->status === 'draft'): ?>
                                <button type="button" class="btn btn-warning" onclick="editTender(<?= $tender->id_tender ?>)">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button type="button" class="btn btn-success" onclick="publishTender(<?= $tender->id_tender ?>)">
                                    <i class="fa fa-paper-plane"></i> Publish
                                </button>
                            <?php endif; ?>

                            <?php if (in_array($tender->status, ['published', 'submission_open'])): ?>
                                <a href="<?= base_url('admin_tender/edit_deadline/' . $tender->id_tender) ?>" class="btn btn-warning">
                                    <i class="fe-clock"></i> Edit Deadline
                                </a>
                            <?php endif; ?>

                            <?php if (!in_array($tender->status, ['awarded', 'cancelled'])): ?>
                                <button type="button" class="btn btn-danger" onclick="cancelTender(<?= $tender->id_tender ?>)">
                                    <i class="fa fa-times"></i> Cancel
                                </button>
                            <?php endif; ?>

                            <button type="button" class="btn btn-info" onclick="printTender()">
                                <i class="fa fa-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Nomor Tender:</td>
                                <td><?= html_escape($tender->tender_number ?? 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Judul:</td>
                                <td><?= html_escape($tender->title ?? 'No Title') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Jenis Pengadaan:</td>
                                <td>
                                    <?php 
                                    $jenis_pengadaan = $tender->jenis_pengadaan ?? 'Tidak ditentukan';
                                    $badge_class = 'badge-outline-primary';
                                    $icon = 'fa-box';
                                    
                                    if ($jenis_pengadaan === 'jasa_konsultasi') {
                                        $badge_class = 'badge-outline-success';
                                        $icon = 'fa-users';
                                        $display_text = 'Jasa Konsultasi';
                                    } elseif ($jenis_pengadaan === 'jasa_konstruksi' || $jenis_pengadaan === 'jasa_kontruksi') {
                                        $badge_class = 'badge-outline-warning';
                                        $icon = 'fa-tools';
                                        $display_text = 'Jasa Konstruksi';
                                    } elseif ($jenis_pengadaan === 'barang') {
                                        $badge_class = 'badge-outline-primary';
                                        $icon = 'fa-box';
                                        $display_text = 'Barang';
                                    } else {
                                        $display_text = ucfirst(str_replace('_', ' ', $jenis_pengadaan));
                                    }
                                    ?>
                                    <span class="badge <?= $badge_class ?>">
                                        <i class="fas <?= $icon ?>"></i> <?= html_escape($display_text) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Metode Pengadaan:</td>
                                <td><?= html_escape($tender->procurement_method ?? 'Tidak ditentukan') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Estimasi Budget:</td>
                                <td>
                                    <strong class="text-success">
                                        <?= format_currency($tender->estimated_budget ?? 0) ?>
                                    </strong>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="fw-bold" width="150">Tanggal Dibuat:</td>
                                <td><?= format_date($tender->created_at ?? null) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Publish:</td>
                                <td><?= format_date($tender->publish_date ?? null) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Deadline Submisi:</td>
                                <td>
                                    <span class="<?= (strtotime($tender->submission_deadline ?? '') < time()) ? 'text-danger' : 'text-success' ?>">
                                        <strong><?= format_date($tender->submission_deadline ?? null) ?></strong>
                                    </span>
                                    <?php if (in_array($tender->status, ['published', 'submission_open'])): ?>
                                        <button type="button" class="btn btn-sm btn-outline-warning ml-2" 
                                                onclick="quickEditDeadline(<?= $tender->id_tender ?>, '<?= $tender->submission_deadline ?>')"
                                                title="Quick Edit Deadline">
                                            <i class="fe-edit-2"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Tanggal Pembukaan:</td>
                                <td><?= format_date($tender->opening_date ?? null) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Dibuat oleh:</td>
                                <td><?= html_escape($tender->created_by_name ?? 'System') ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PR Keekonomian Information (untuk PR Investasi) -->
<?php if (!empty($tender->id_pengajuan_pembelian_investasi) && isset($pr_keekonomian_data)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data PR Keekonomian</h4>
                    <p class="card-title-desc">Data pengajuan pembelian untuk analisis keekonomian</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">PR Number:</td>
                                    <td><?= html_escape($pr_keekonomian_data->pr_number ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Document Date:</td>
                                    <td><?= format_date($pr_keekonomian_data->document_date ?? null) ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Recepient:</td>
                                    <td><?= html_escape($pr_keekonomian_data->recepient ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">No Order:</td>
                                    <td><?= html_escape($pr_keekonomian_data->no_order ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Location:</td>
                                    <td><?= html_escape($pr_keekonomian_data->location ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Pemohon (Nama/NIK):</td>
                                    <td><?= html_escape($pr_keekonomian_data->pemohon ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Penyetuju (Nama/NIK):</td>
                                    <td><?= html_escape($pr_keekonomian_data->penyetuju ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">Jenis Pengadaan:</td>
                                    <td>
                                        <span class="badge badge-outline-primary">
                                            <?= html_escape($pr_keekonomian_data->jenis_pengadaan ?? 'N/A') ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Delivery Date:</td>
                                    <td><?= format_date($pr_keekonomian_data->delivery_date ?? null) ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Requisitioner:</td>
                                    <td><?= html_escape($pr_keekonomian_data->requisitioner ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Order Text:</td>
                                    <td><?= html_escape($pr_keekonomian_data->order_text ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Address:</td>
                                    <td><?= html_escape($pr_keekonomian_data->address ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Pemohon (Jabatan):</td>
                                    <td><?= html_escape($pr_keekonomian_data->jabatan_pemohon ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Penyetuju (Jabatan):</td>
                                    <td><?= html_escape($pr_keekonomian_data->jabatan_penyetuju ?? 'N/A') ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Data Keekonomian (untuk PR Investasi) -->
<?php if (!empty($tender->id_pengajuan_pembelian_investasi) && isset($keekonomian_data) && $keekonomian_data): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"><i class="fa fa-calculator"></i> Data Keekonomian</h4>
                    <p class="card-title-desc">Analisis keekonomian untuk pengajuan investasi</p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-centered table-borderless mt-2" style="font-weight: normal">
                            <tbody class="bg-light">
                                <tr>
                                    <td colspan="6"><strong>Data Keekonomian</strong></td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr>
                                    <td width="150" class="fw-bold">NPV</td>
                                    <td width="10">:</td>
                                    <td width="200"><?= html_escape($keekonomian_data->npv ?? 'N/A') ?></td>
                                    <td width="150" class="fw-bold">IRR</td>
                                    <td width="10">:</td>
                                    <td><?= html_escape($keekonomian_data->irr ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">PP</td>
                                    <td>:</td>
                                    <td><?= html_escape($keekonomian_data->pp ?? 'N/A') ?></td>
                                    <td class="fw-bold">PI</td>
                                    <td>:</td>
                                    <td><?= html_escape($keekonomian_data->pi ?? 'N/A') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">File Additional</td>
                                    <td>:</td>
                                    <td>
                                        <?php if (!empty($keekonomian_data->file_additional)): ?>
                                            <a href="<?= base_url('uploads/investasi/keekonomian/' . $keekonomian_data->file_additional) ?>"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ada file</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold">File PR</td>
                                    <td>:</td>
                                    <td>
                                        <?php if (!empty($keekonomian_data->file_pr)): ?>
                                            <a href="<?= base_url('uploads/investasi/keekonomian/' . $keekonomian_data->file_pr) ?>"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ada file</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">File Spesifikasi</td>
                                    <td>:</td>
                                    <td colspan="4">
                                        <?php if (!empty($keekonomian_data->file_spesifikasi)): ?>
                                            <a href="<?= base_url('uploads/investasi/keekonomian/' . $keekonomian_data->file_spesifikasi) ?>"
                                                target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fa fa-download"></i> Download
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ada file</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Purchase Request Information (untuk PR Non-Investasi) -->
<?php if (!empty($tender->id_pengajuan_pembelian_non_investasi) && empty($tender->id_pengajuan_pembelian_investasi)): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Purchase Request Non-Investasi</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">Nomor PR:</td>
                                    <td>
                                        <a href="<?= base_url('purchase_request/detail/' . ($tender->id_pengajuan_pembelian_non_investasi ?? '')) ?>"
                                            class="text-primary">
                                            <?= html_escape($tender->pr_number ?? 'N/A') ?>
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal PR:</td>
                                    <td><?= format_date($tender->pr_date ?? null) ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Departemen:</td>
                                    <td><?= html_escape($tender->department_name ?? 'Tidak ditentukan') ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" width="150">Requested by:</td>
                                    <td><?= html_escape($tender->requested_by_name ?? 'Tidak ditentukan') ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Urgency:</td>
                                    <td>
                                        <?php if (isset($tender->urgency)): ?>
                                            <?= get_priority_badge($tender->urgency) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Tidak ditentukan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Specifications and Requirements -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Spesifikasi dan Persyaratan</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary">Deskripsi Tender</h6>
                        <div class="mb-3">
                            <?php if (!empty($tender->description)): ?>
                                <?= nl2br(html_escape($tender->description)) ?>
                            <?php else: ?>
                                <span class="text-muted">Tidak ada deskripsi</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-primary">Spesifikasi Teknis</h6>
                        <div class="mb-3">
                            <?php if (!empty($tender->specifications)): ?>
                                <?= nl2br(html_escape($tender->specifications)) ?>
                            <?php else: ?>
                                <span class="text-muted">Tidak ada spesifikasi</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($tender->terms_conditions)): ?>
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary">Syarat dan Ketentuan</h6>
                            <div class="mb-3">
                                <?= nl2br(html_escape($tender->terms_conditions)) ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Jasa Konsultasi / Konstruksi Specific Details -->
<?php if (isset($tender->jenis_pengadaan) && ($tender->jenis_pengadaan === 'jasa_konsultasi' || $tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi')): ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                            <i class="fas fa-users text-success"></i> Detail Jasa Konsultasi
                        <?php else: ?>
                            <i class="fas fa-tools text-warning"></i> Detail Jasa Konstruksi
                        <?php endif; ?>
                    </h4>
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
                                            <td class="fw-bold" width="150">Nama Pekerjaan:</td>
                                            <td><?= html_escape($pr_data->nama_pekerjaan_konsultasi) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($pr_data->lokasi_konsultasi)): ?>
                                        <tr>
                                            <td class="fw-bold">Lokasi:</td>
                                            <td><?= html_escape($pr_data->lokasi_konsultasi) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($pr_data->durasi_konsultasi)): ?>
                                        <tr>
                                            <td class="fw-bold">Durasi:</td>
                                            <td>
                                                <?= html_escape($pr_data->durasi_konsultasi) ?> 
                                                <?= html_escape($pr_data->satuan_durasi_konsultasi ?? 'hari') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($pr_data->estimasi_biaya_konsultasi)): ?>
                                        <tr>
                                            <td class="fw-bold">Estimasi Biaya:</td>
                                            <td class="text-success fw-bold">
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
                                            <td class="fw-bold" width="150">Dokumen TOR:</td>
                                            <td>
                                                <a href="<?= base_url('uploads/procurement/' . $pr_data->dokumen_tor_konsultasi) ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-file-pdf"></i> Download TOR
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
                                        <?= nl2br(html_escape($pr_data->lingkup_pekerjaan_konsultasi)) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($pr_data->justifikasi_kebutuhan_konsultasi)): ?>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="text-primary">Justifikasi Kebutuhan</h6>
                                    <div class="border rounded p-3 bg-light">
                                        <?= nl2br(html_escape($pr_data->justifikasi_kebutuhan_konsultasi)) ?>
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
                                    <?php if (!empty($pr_data->nama_pekerjaan_konstruksi)): ?>
                                        <tr>
                                            <td class="fw-bold" width="150">Nama Pekerjaan:</td>
                                            <td><?= html_escape($pr_data->nama_pekerjaan_konstruksi) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($pr_data->lokasi_konstruksi)): ?>
                                        <tr>
                                            <td class="fw-bold">Lokasi:</td>
                                            <td><?= html_escape($pr_data->lokasi_konstruksi) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($pr_data->durasi_konstruksi)): ?>
                                        <tr>
                                            <td class="fw-bold">Durasi:</td>
                                            <td>
                                                <?= html_escape($pr_data->durasi_konstruksi) ?> 
                                                <?= html_escape($pr_data->satuan_durasi_konstruksi ?? 'hari') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                    <?php if (!empty($pr_data->estimasi_biaya_konstruksi)): ?>
                                        <tr>
                                            <td class="fw-bold">Estimasi Biaya:</td>
                                            <td class="text-success fw-bold">
                                                Rp <?= number_format($pr_data->estimasi_biaya_konstruksi, 0, ',', '.') ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Dokumen Terkait</h6>
                                <table class="table table-borderless table-sm">
                                    <?php if (!empty($pr_data->dokumen_tor_konstruksi)): ?>
                                        <tr>
                                            <td class="fw-bold" width="150">Dokumen TOR:</td>
                                            <td>
                                                <a href="<?= base_url('uploads/procurement/' . $pr_data->dokumen_tor_konstruksi) ?>" 
                                                   target="_blank" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-file-pdf"></i> Download TOR
                                                </a>
                                                <?php if (!empty($pr_data->dokumen_tor_konstruksi_signed)): ?>
                                                    <span class="badge badge-success ml-2">
                                                        <i class="fas fa-check-circle"></i> Dokumen sudah ditandatangani
                                                    </span>
                                                    <br>
                                                    <a href="<?= base_url('uploads/procurement/' . $pr_data->dokumen_tor_konstruksi_signed) ?>" 
                                                       target="_blank" class="btn btn-sm btn-outline-success mt-1">
                                                        <i class="fas fa-file-pdf"></i> Download TOR Signed
                                                    </a>
                                                    <?php if (!empty($pr_data->construction_tor_signature_date)): ?>
                                                        <br><small class="text-muted">Ditandatangani: <?= date('d/m/Y H:i', strtotime($pr_data->construction_tor_signature_date)) ?></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="badge badge-warning ml-2">
                                                        <i class="fas fa-clock"></i> Belum ditandatangani
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </table>
                            </div>
                        </div>
                        <?php if (!empty($pr_data->lingkup_pekerjaan_konstruksi)): ?>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="text-primary">Lingkup Pekerjaan</h6>
                                    <div class="border rounded p-3 bg-light">
                                        <?= nl2br(html_escape($pr_data->lingkup_pekerjaan_konstruksi)) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($pr_data->justifikasi_kebutuhan_konstruksi)): ?>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="text-primary">Justifikasi Kebutuhan</h6>
                                    <div class="border rounded p-3 bg-light">
                                        <?= nl2br(html_escape($pr_data->justifikasi_kebutuhan_konstruksi)) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Tender Items/Materials -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Item/Material</h4>
                <div class="card-header-action">
                    <?php if (!empty($items_source)): ?>
                        <span class="badge badge-outline-info mr-2">
                            Sumber: <?= $items_source ?>
                        </span>
                    <?php endif; ?>
                    <span class="badge badge-info">
                        Total: <?= count($pr_items ?? []) ?> item
                    </span>
                </div>
            </div>
            <div class="card-body">
                <?php if (isset($pr_items) && !empty($pr_items)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="12%">Material Number</th>
                                    <th width="20%">Item</th>
                                    <th width="25%">Description</th>
                                    <th width="8%">Qty</th>
                                    <th width="8%">Unit</th>
                                    <th width="12%">Price (Est.)</th>
                                    <th width="8%">Currency</th>
                                    <th width="12%">Total</th>
                                    <th width="10%">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $total_amount = 0;
                                foreach ($pr_items as $index => $item):
                                    $item_total = ($item->qty ?? 0) * ($item->price ?? 0);
                                    $total_amount += $item_total;
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td class="text-center">
                                            <?php if (!empty($item->material_number)): ?>
                                                <code><?= html_escape($item->material_number) ?></code>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?= html_escape($item->item ?? 'No Item Name') ?></strong>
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
                                            <?php if (isset($item->price) && $item->price > 0): ?>
                                                <?= number_format($item->price, 0, ',', '.') ?>
                                            <?php else: ?>
                                                <span class="text-muted">TBD</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-primary">
                                                <?= html_escape($item->currency ?? 'IDR') ?>
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <?php if ($item_total > 0): ?>
                                                <strong class="text-success">
                                                    <?= number_format($item_total, 0, ',', '.') ?>
                                                </strong>
                                            <?php else: ?>
                                                <span class="text-muted">TBD</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($item->note)): ?>
                                                <span class="badge badge-info"
                                                    title="<?= html_escape($item->note) ?>"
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
                                    <td colspan="8" class="text-right"><strong>Total Estimasi:</strong></td>
                                    <td class="text-right">
                                        <strong class="text-primary h5">
                                            <?= $total_amount > 0 ? 'Rp ' . number_format($total_amount, 0, ',', '.') : 'TBD' ?>
                                        </strong>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Summary Info -->
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="alert alert-info">
                                <strong><i class="fa fa-info-circle"></i> Informasi Items:</strong><br>
                                - Data item diambil dari <strong><?= $items_source ?></strong><br>
                                - Vendor dapat mengajukan harga sesuai spesifikasi<br>
                                - Qty dan unit sudah final sesuai kebutuhan
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h6 class="card-title">Budget Comparison</h6>
                                    <div class="mb-2">
                                        <small class="text-muted">Estimasi dari Items:</small><br>
                                        <h5 class="text-success mb-1">
                                            <?= $total_amount > 0 ? 'Rp ' . number_format($total_amount, 0, ',', '.') : 'TBD' ?>
                                        </h5>
                                    </div>
                                    <?php if (isset($tender->estimated_budget) && $tender->estimated_budget > 0): ?>
                                        <div>
                                            <small class="text-muted">Budget Tender:</small><br>
                                            <h5 class="text-primary mb-0">
                                                Rp <?= number_format($tender->estimated_budget, 0, ',', '.') ?>
                                            </h5>
                                            <?php if ($total_amount > 0): ?>
                                                <?php $variance = (($tender->estimated_budget - $total_amount) / $total_amount) * 100; ?>
                                                <small class="<?= $variance >= 0 ? 'text-success' : 'text-danger' ?>">
                                                    <?= $variance >= 0 ? '+' : '' ?><?= number_format($variance, 1) ?>% variance
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fa fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <p class="text-muted">Item dari Purchase Request tidak ditemukan</p>
                        <p class="text-muted">Sumber yang diharapkan: <strong><?= $items_source ?></strong></p>
                        <button type="button" class="btn btn-primary" onclick="addTenderItem()">
                            <i class="fa fa-plus"></i> Tambah Item Manual
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quotations/Submissions -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Quotation/Penawaran</h4>
                <div class="card-header-action">
                    <span class="badge badge-info">
                        Total: <?= count($quotations ?? []) ?> penawaran
                    </span>
                </div>
            </div>
            <div class="card-body">
                <?php if (isset($quotations) && !empty($quotations)): ?>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Vendor</th>
                                    <th width="15%">Harga Penawaran</th>
                                    <th width="15%">Tanggal Submit</th>
                                    <th width="10%">Status</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($quotations as $index => $quotation): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <strong><?= html_escape($quotation->vendor_name ?? 'N/A') ?></strong><br>
                                            <small class="text-muted"><?= html_escape($quotation->vendor_email ?? '') ?></small>
                                        </td>
                                        <td>
                                            <strong class="text-success">
                                                <?= format_currency($quotation->quoted_price ?? 0) ?>
                                            </strong>
                                        </td>
                                        <td><?= format_date($quotation->submission_date) ?></td>
                                        <td>
                                            <?php
                                            $status_badges = [
                                                'submitted' => 'primary',
                                                'reviewed' => 'warning',
                                                'accepted' => 'success',
                                                'rejected' => 'danger'
                                            ];
                                            $status = $quotation->status ?? 'submitted';
                                            $badge_class = $status_badges[$status] ?? 'secondary';
                                            ?>
                                            <span class="badge badge-<?= $badge_class ?>">
                                                <?= ucfirst($status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button type="button" class="btn btn-info"
                                                    onclick="viewQuotation(<?= $quotation->id_quotation ?? 0 ?>)"
                                                    title="Detail">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                                <?php if ($status === 'submitted'): ?>
                                                    <button type="button" class="btn btn-success"
                                                        onclick="acceptQuotation(<?= $quotation->id_quotation ?? 0 ?>)"
                                                        title="Terima">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger"
                                                        onclick="rejectQuotation(<?= $quotation->id_quotation ?? 0 ?>)"
                                                        title="Tolak">
                                                        <i class="fa fa-times"></i>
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
                    <div class="text-center py-4">
                        <i class="fa fa-file-text-o fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada penawaran yang masuk</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Activity Log -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Log Aktivitas</h4>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Tender Dibuat</h6>
                            <p class="timeline-text">
                                Tender dibuat oleh <?= html_escape($tender->created_by_name ?? 'System') ?>
                            </p>
                            <span class="timeline-date"><?= format_date($tender->created_at) ?></span>
                        </div>
                    </div>

                    <?php if (!empty($tender->publish_date)): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Tender Dipublish</h6>
                                <p class="timeline-text">Tender dipublish dan dapat diakses oleh vendor</p>
                                <span class="timeline-date"><?= format_date($tender->publish_date) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($quotations) && !empty($quotations)): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Penawaran Masuk</h6>
                                <p class="timeline-text">
                                    <?= count($quotations) ?> penawaran telah diterima
                                </p>
                                <span class="timeline-date">
                                    <?= format_date($quotations[0]->submission_date ?? null) ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<?php
// Helper functions yang mungkin belum ada
if (!function_exists('get_file_icon')) {
    function get_file_icon($file_type)
    {
        $icons = [
            'pdf' => 'pdf-o',
            'doc' => 'word-o',
            'docx' => 'word-o',
            'xls' => 'excel-o',
            'xlsx' => 'excel-o',
            'jpg' => 'image-o',
            'jpeg' => 'image-o',
            'png' => 'image-o'
        ];
        return isset($icons[strtolower($file_type)]) ? $icons[strtolower($file_type)] : 'file-o';
    }
}

if (!function_exists('format_file_size')) {
    function format_file_size($bytes)
    {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }
}
?>

<!-- JavaScript untuk handling actions -->
<script>
    // Initialize tooltips
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });

    function editTender(id) {
        window.location.href = '<?= base_url("admin_tender/edit/") ?>' + id;
    }

    function publishTender(id) {
        if (confirm('Apakah Anda yakin ingin mempublish tender ini?')) {
            $.ajax({
                url: '<?= base_url("admin_tender/publish/") ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert(response.message);
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat mempublish tender');
                }
            });
        }
    }

    function cancelTender(id) {
        if (confirm('Apakah Anda yakin ingin membatalkan tender ini?')) {
            $.ajax({
                url: '<?= base_url("admin_tender/cancel/") ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert(response.message);
                        location.reload();
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat membatalkan tender');
                }
            });
        }
    }

    function addTenderItem() {
        alert('Fitur tambah item akan segera tersedia');
    }

    function printTender() {
        window.print();
    }

    function viewQuotation(id) {
        window.open('<?= base_url("quotation/detail/") ?>' + id, '_blank');
    }

    function acceptQuotation(id) {
        if (confirm('Apakah Anda yakin ingin menerima penawaran ini?')) {
            alert('Fitur terima penawaran akan segera tersedia');
        }
    }

    function rejectQuotation(id) {
        if (confirm('Apakah Anda yakin ingin menolak penawaran ini?')) {
            alert('Fitur tolak penawaran akan segera tersedia');
        }
    }
</script>

<!-- CSS untuk timeline dan styling tambahan -->
<style>
    /* Print styles */
    @media print {

        .btn,
        .card-header-action,
        .timeline {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }

    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dee2e6;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -23px;
        top: 5px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 2px solid #fff;
    }

    .timeline-content {
        padding-left: 10px;
    }

    .timeline-title {
        margin-bottom: 5px;
        font-weight: 600;
    }

    .timeline-text {
        margin-bottom: 5px;
        color: #6c757d;
    }

    .timeline-date {
        font-size: 0.875rem;
        color: #adb5bd;
    }

    .badge-outline-info {
        color: #17a2b8;
        background-color: transparent;
        border: 1px solid #17a2b8;
    }

    .badge-outline-secondary {
        color: #6c757d;
        background-color: transparent;
        border: 1px solid #6c757d;
    }

    .badge-outline-primary {
        color: #007bff;
        background-color: transparent;
        border: 1px solid #007bff;
    }

    .fw-bold {
        font-weight: 600 !important;
    }

    .card-header-action {
        margin-left: auto;
    }
</style>

<!-- Quick Edit Deadline Modal -->
<div class="modal fade" id="modalQuickEditDeadline" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="fe-clock"></i> Quick Edit Deadline
                </h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="quickEditForm">
                    <input type="hidden" id="quick_tender_id" name="id_tender" value="<?= $tender->id_tender ?>">
                    <div class="form-group">
                        <label for="quick_submission_deadline">Deadline Submission Baru:</label>
                        <input type="datetime-local" 
                               class="form-control" 
                               id="quick_submission_deadline" 
                               name="submission_deadline" 
                               required>
                        <small class="form-text text-muted">
                            Deadline harus di masa depan
                        </small>
                    </div>
                    <div class="alert alert-info">
                        <i class="fe-info mr-2"></i>
                        <strong>Info:</strong> Perubahan deadline akan langsung berlaku untuk semua vendor.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" onclick="saveQuickEdit()">
                    <i class="fe-save"></i> Update Deadline
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function quickEditDeadline(tenderId, currentDeadline) {
    // Set current deadline if available
    if (currentDeadline && currentDeadline !== '' && currentDeadline !== 'null') {
        // Convert to datetime-local format
        const date = new Date(currentDeadline);
        if (!isNaN(date.getTime())) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const dateTimeLocal = `${year}-${month}-${day}T${hours}:${minutes}`;
            $('#quick_submission_deadline').val(dateTimeLocal);
        }
    }
    
    // Set minimum date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = tomorrow.toISOString().slice(0, 16);
    $('#quick_submission_deadline').attr('min', minDate);
    
    // Show modal
    $('#modalQuickEditDeadline').modal('show');
}

function saveQuickEdit() {
    const formData = $('#quickEditForm').serialize();
    const submissionDeadline = $('#quick_submission_deadline').val();

    // Validation
    if (!submissionDeadline) {
        Swal.fire('Error', 'Deadline submission harus diisi', 'error');
        return;
    }

    if (new Date(submissionDeadline) <= new Date()) {
        Swal.fire('Error', 'Deadline submission harus di masa depan', 'error');
        return;
    }

    $.ajax({
        url: '<?= base_url("admin_tender/quick_edit_deadline") ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        beforeSend: function() {
            $('.modal-footer .btn').prop('disabled', true);
            Swal.fire({
                title: 'Updating...',
                text: 'Sedang mengupdate deadline',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        },
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire({
                    title: 'Berhasil!',
                    text: response.message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(() => {
                    $('#modalQuickEditDeadline').modal('hide');
                    location.reload(); // Refresh page to show new deadline
                });
            } else {
                Swal.fire('Error', response.message, 'error');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', xhr.responseText);
            Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
        },
        complete: function() {
            $('.modal-footer .btn').prop('disabled', false);
        }
    });
}
</script>