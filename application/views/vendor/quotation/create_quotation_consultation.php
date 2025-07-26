<?php
// Validate required data
if (!isset($tender) || empty($tender)) {
    show_error('Data tender tidak ditemukan');
}

// Determine PR data source (keekonomian for investment, direct for non-investment)
$pr_data = isset($tender->pr_keekonomian) ? $tender->pr_keekonomian : $tender;

// Helper functions
function format_currency($amount) {
    return $amount > 0 ? 'Rp ' . number_format($amount, 0, ',', '.') : 'Tidak ditentukan';
}

function get_budget_amount($pr_data, $tender) {
    // Prioritas pengambilan budget:
    // 1. total_pengajuan dari pr_data (untuk non-investasi)
    // 2. nilai_investasi dari pr_data (untuk investasi) 
    // 3. estimasi_biaya_konsultasi/konstruksi (untuk jasa)
    // 4. estimated_budget dari tender (fallback)
    
    // Skip nilai yang tidak realistis (1 atau 2147483647)
    $max_int = 2147483647;
    
    if (isset($pr_data->total_pengajuan) && $pr_data->total_pengajuan > 1 && $pr_data->total_pengajuan < $max_int) {
        return $pr_data->total_pengajuan;
    }
    
    if (isset($pr_data->nilai_investasi) && $pr_data->nilai_investasi > 1 && $pr_data->nilai_investasi < $max_int) {
        return $pr_data->nilai_investasi;
    }
    
    // Check for service-specific budget (konsultasi)
    if (isset($pr_data->estimasi_biaya_konsultasi) && $pr_data->estimasi_biaya_konsultasi > 1 && $pr_data->estimasi_biaya_konsultasi < $max_int) {
        return $pr_data->estimasi_biaya_konsultasi;
    }
    
    // Check for service-specific budget (konstruksi)
    if (isset($pr_data->estimasi_biaya_konstruksi) && $pr_data->estimasi_biaya_konstruksi > 1 && $pr_data->estimasi_biaya_konstruksi < $max_int) {
        return $pr_data->estimasi_biaya_konstruksi;
    }
    
    // Check tender object for service budgets
    if (isset($tender->estimasi_biaya_konsultasi) && $tender->estimasi_biaya_konsultasi > 1 && $tender->estimasi_biaya_konsultasi < $max_int) {
        return $tender->estimasi_biaya_konsultasi;
    }
    
    if (isset($tender->estimasi_biaya_konstruksi) && $tender->estimasi_biaya_konstruksi > 1 && $tender->estimasi_biaya_konstruksi < $max_int) {
        return $tender->estimasi_biaya_konstruksi;
    }
    
    if (isset($tender->estimated_budget) && $tender->estimated_budget > 1 && $tender->estimated_budget < $max_int) {
        return $tender->estimated_budget;
    }
    
    // Cek langsung dari tender object jika ada data investasi
    if (isset($tender->nilai_investasi) && $tender->nilai_investasi > 1 && $tender->nilai_investasi < $max_int) {
        return $tender->nilai_investasi;
    }
    
    return 0;
}

function format_date($date) {
    return $date ? date('d/m/Y', strtotime($date)) : '-';
}

// Load existing quotation data if editing
$existing_quotation = null;
$existing_services = [];
if (isset($quotation_data)) {
    $existing_quotation = $quotation_data['quotation'];
    $existing_services = $quotation_data['services'] ?? [];
}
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

.consultation-form {
    background: #f8f9fa;
}

.service-phase {
    background: #ffffff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    margin-bottom: 1rem;
    padding: 1rem;
}

.phase-header {
    background: #007bff;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    margin-bottom: 1rem;
}

.deliverable-item {
    background: #f1f3f4;
    border: 1px solid #e9ecef;
    border-radius: 4px;
    padding: 0.75rem;
    margin-bottom: 0.5rem;
}
</style>

<!-- Page Header -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">
                <?= isset($existing_quotation) ? 'Edit Quotation' : 'Submit Quotation' ?> - <?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Jasa Konsultasi' : 'Jasa Konstruksi' ?>
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor_tender') ?>">Tender</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor_tender/detail/' . $tender->id_tender) ?>">Detail Tender</a></li>
                    <li class="breadcrumb-item active"><?= isset($existing_quotation) ? 'Edit' : 'Submit' ?> Quotation</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Display flash messages -->
<?php if ($this->session->flashdata('message')): ?>
    <div class="row">
        <div class="col-12">
            <?= $this->session->flashdata('message') ?>
        </div>
    </div>
<?php endif; ?>

<?php if (validation_errors()): ?>
    <div class="row">
        <div class="col-12">
            <div class="alert alert-danger">
                <?= validation_errors() ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Tender Information Summary -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fa fa-file-text-o"></i> 
                    Tender: <?= html_escape($tender->tender_number ?: 'N/A') ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Judul:</strong></td>
                                <td><?= html_escape($tender->title ?: 'No Title') ?></td>
                            </tr>
                            <tr>
                                <td><strong>PR Number:</strong></td>
                                <td><?= html_escape($pr_data->pr_number ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Pengadaan:</strong></td>
                                <td><span class="badge badge-info"><?= html_escape($tender->jenis_pengadaan ?: 'N/A') ?></span></td>
                            </tr>
                            <tr>
                                <td><strong>Pekerjaan:</strong></td>
                                <td>
                                    <?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        echo html_escape($pr_data->nama_pekerjaan_konsultasi ?? ($tender->nama_pekerjaan_konsultasi ?? 'N/A'));
                                    } else {
                                        echo html_escape($pr_data->nama_pekerjaan_konstruksi ?? ($tender->nama_pekerjaan_konstruksi ?? 'N/A'));
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Deadline:</strong></td>
                                <td>
                                    <span class="text-danger">
                                        <?= format_date($tender->submission_deadline) ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Budget:</strong></td>
                                <td><strong class="text-success"><?= format_currency(get_budget_amount($pr_data, $tender)) ?></strong></td>
                            </tr>
                            <tr>
                                <td><strong>Durasi:</strong></td>
                                <td>
                                    <?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        $durasi = $pr_data->durasi_konsultasi ?? ($tender->inv_durasi ?? 'N/A');
                                        $satuan = $pr_data->satuan_durasi_konsultasi ?? ($tender->inv_satuan_durasi ?? '');
                                    } else {
                                        $durasi = $pr_data->durasi_konstruksi ?? ($tender->durasi_konstruksi ?? 'N/A');
                                        $satuan = $pr_data->satuan_durasi_konstruksi ?? ($tender->satuan_durasi_konstruksi ?? '');
                                    }
                                    echo html_escape($durasi . ($satuan ? ' ' . $satuan : ''));
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Lokasi:</strong></td>
                                <td>
                                    <?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        echo html_escape($pr_data->lokasi_konsultasi ?? ($tender->inv_lokasi ?? 'N/A'));
                                    } else {
                                        echo html_escape($pr_data->lokasi_konstruksi ?? ($tender->lokasi_konstruksi ?? 'N/A'));
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Consultation Quotation Form -->
<form id="consultation_quotation_form" action="<?= base_url('vendor_quotation/' . (isset($existing_quotation) ? 'update_consultation/' . $existing_quotation->id_quotation : 'store_consultation/' . $tender->id_tender)) ?>" method="post" enctype="multipart/form-data">
    
    <!-- Consultation Overview Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-lightbulb-o"></i> Pendekatan Konsultasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="consultation_approach"><?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Pendekatan Metodologi' : 'Metode Pelaksanaan' ?> <span class="text-danger">*</span></label>
                                <select class="form-control" name="consultation_approach" id="consultation_approach" required>
                                    <option value="">Pilih <?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Pendekatan' : 'Metode' ?></option>
                                    <?php if ($tender->jenis_pengadaan === 'jasa_konsultasi'): ?>
                                        <option value="waterfall" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'waterfall') ? 'selected' : '' ?>>Waterfall</option>
                                        <option value="agile" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'agile') ? 'selected' : '' ?>>Agile</option>
                                        <option value="hybrid" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'hybrid') ? 'selected' : '' ?>>Hybrid</option>
                                        <option value="lean" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'lean') ? 'selected' : '' ?>>Lean</option>
                                        <option value="custom" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'custom') ? 'selected' : '' ?>>Custom</option>
                                    <?php else: ?>
                                        <option value="konvensional" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'konvensional') ? 'selected' : '' ?>>Konvensional</option>
                                        <option value="prefabrikasi" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'prefabrikasi') ? 'selected' : '' ?>>Prefabrikasi</option>
                                        <option value="modular" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'modular') ? 'selected' : '' ?>>Modular</option>
                                        <option value="fast_track" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'fast_track') ? 'selected' : '' ?>>Fast Track</option>
                                        <option value="green_building" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'green_building') ? 'selected' : '' ?>>Green Building</option>
                                        <option value="custom" <?= (isset($existing_quotation) && $existing_quotation->consultation_approach === 'custom') ? 'selected' : '' ?>>Custom</option>
                                    <?php endif; ?>
                                </select>
                                <small class="form-text text-muted"><?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Metodologi yang akan digunakan dalam konsultasi' : 'Metode pelaksanaan konstruksi yang akan diterapkan' ?></small>
                            </div>
                            
                            <div class="form-group">
                                <label for="estimated_duration">Estimasi Durasi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="estimated_duration" id="estimated_duration" 
                                           min="1" max="365" required
                                           value="<?= isset($existing_quotation) ? $existing_quotation->estimated_duration : '' ?>">
                                    <div class="input-group-append">
                                        <select class="form-control" name="duration_unit" id="duration_unit">
                                            <option value="days" <?= (isset($existing_quotation) && $existing_quotation->duration_unit === 'days') ? 'selected' : '' ?>>Hari</option>
                                            <option value="weeks" <?= (isset($existing_quotation) && $existing_quotation->duration_unit === 'weeks') ? 'selected' : '' ?>>Minggu</option>
                                            <option value="months" <?= (isset($existing_quotation) && $existing_quotation->duration_unit === 'months') ? 'selected' : 'selected' ?>>Bulan</option>
                                        </select>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Estimasi waktu penyelesaian konsultasi</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="team_size">Ukuran Tim <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control" name="team_size" id="team_size" 
                                           min="1" max="50" required
                                           value="<?= isset($existing_quotation) ? $existing_quotation->team_size : '3' ?>">
                                    <div class="input-group-append">
                                        <span class="input-group-text">orang</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Jumlah konsultan yang akan terlibat</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="project_location">Lokasi Pelaksanaan</label>
                                <select class="form-control" name="project_location" id="project_location">
                                    <option value="">Pilih Lokasi</option>
                                    <option value="onsite" <?= (isset($existing_quotation) && $existing_quotation->project_location === 'onsite') ? 'selected' : '' ?>>On-site (Lokasi Klien)</option>
                                    <option value="remote" <?= (isset($existing_quotation) && $existing_quotation->project_location === 'remote') ? 'selected' : '' ?>>Remote</option>
                                    <option value="hybrid" <?= (isset($existing_quotation) && $existing_quotation->project_location === 'hybrid') ? 'selected' : 'selected' ?>>Hybrid (Kombinasi)</option>
                                </select>
                                <small class="form-text text-muted">Lokasi pelaksanaan konsultasi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Phases Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-tasks"></i> Tahapan Layanan & Deliverable
                    </h5>
                    <button type="button" class="btn btn-primary btn-sm" id="add_phase_btn">
                        <i class="fa fa-plus"></i> Tambah Fase
                    </button>
                </div>
                <div class="card-body">
                    <div id="phases_container">
                        <?php if (!empty($existing_services)): ?>
                            <?php foreach ($existing_services as $index => $service): ?>
                                <div class="service-phase" data-phase="<?= $index ?>">
                                    <div class="phase-header d-flex justify-content-between">
                                        <span>Fase <?= $index + 1 ?></span>
                                        <button type="button" class="btn btn-sm btn-danger remove-phase" title="Hapus Fase">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Nama Fase <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="phases[<?= $index ?>][phase_name]" 
                                                       value="<?= html_escape($service->phase_name) ?>" 
                                                       placeholder="Contoh: Analisis Kebutuhan, Desain Solusi, dll." required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Durasi (Hari) <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control phase-duration" name="phases[<?= $index ?>][duration_days]" 
                                                       value="<?= $service->duration_days ?>" min="1" max="365" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Deskripsi Aktivitas</label>
                                        <textarea class="form-control" name="phases[<?= $index ?>][description]" 
                                                  rows="3" placeholder="Jelaskan aktivitas yang akan dilakukan dalam fase ini..."><?= html_escape($service->description) ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Deliverable <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="phases[<?= $index ?>][deliverables]" 
                                                  rows="3" placeholder="Sebutkan deliverable yang akan dihasilkan dalam fase ini..." required><?= html_escape($service->deliverables) ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Biaya Fase <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Rp</span>
                                                    </div>
                                                    <input type="number" class="form-control phase-cost" name="phases[<?= $index ?>][cost]" 
                                                           value="<?= $service->cost ?>" step="100000" min="0" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Persentase Pembayaran</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" name="phases[<?= $index ?>][payment_percentage]" 
                                                           value="<?= $service->payment_percentage ?>" min="0" max="100" step="5">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Default first phase -->
                            <div class="service-phase" data-phase="0">
                                <div class="phase-header d-flex justify-content-between">
                                    <span>Fase 1</span>
                                    <button type="button" class="btn btn-sm btn-danger remove-phase" title="Hapus Fase">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>Nama Fase <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="phases[0][phase_name]" 
                                                   placeholder="Contoh: Analisis Kebutuhan, Desain Solusi, dll." required>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Durasi (Hari) <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control phase-duration" name="phases[0][duration_days]" 
                                                   value="30" min="1" max="365" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label>Deskripsi Aktivitas</label>
                                    <textarea class="form-control" name="phases[0][description]" 
                                              rows="3" placeholder="Jelaskan aktivitas yang akan dilakukan dalam fase ini..."></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label>Deliverable <span class="text-danger">*</span></label>
                                    <textarea class="form-control" name="phases[0][deliverables]" 
                                              rows="3" placeholder="Sebutkan deliverable yang akan dihasilkan dalam fase ini..." required></textarea>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Biaya Fase <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp</span>
                                                </div>
                                                <input type="number" class="form-control phase-cost" name="phases[0][cost]" 
                                                       step="100000" min="0" placeholder="0" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Persentase Pembayaran</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" name="phases[0][payment_percentage]" 
                                                       value="30" min="0" max="100" step="5">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Total Summary -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6>Total Durasi: <span id="total_duration" class="text-primary">0 hari</span></h6>
                                </div>
                                <div class="col-md-4">
                                    <h5>Total Biaya: <strong id="total_cost" class="text-success">Rp 0</strong></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hidden field for total price -->
                    <input type="hidden" name="total_price" id="total_price" value="0">
                    <input type="hidden" id="phase_counter" value="<?= empty($existing_services) ? 1 : count($existing_services) ?>">
                </div>
            </div>
        </div>
    </div>

    <!-- Team & Expertise Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-users"></i> Tim & Keahlian
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="team_structure"><?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Struktur Tim' : 'Struktur Tim Pelaksana' ?></label>
                        <textarea class="form-control" name="team_structure" id="team_structure" 
                                  rows="4" placeholder="<?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Jelaskan struktur tim konsultan yang akan terlibat, termasuk peran dan tanggung jawab masing-masing...' : 'Jelaskan struktur tim pelaksana konstruksi yang akan terlibat, termasuk peran dan tanggung jawab masing-masing...' ?>"><?= isset($existing_quotation) ? $existing_quotation->team_structure : '' ?></textarea>
                        <small class="form-text text-muted">
                            <?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Contoh: Project Manager (1), Senior Consultant (2), Junior Consultant (1), dll.' : 'Contoh: Site Manager (1), Mandor (2), Tukang Batu (5), Tukang Kayu (3), dll.' ?>
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label for="key_expertise">Keahlian Utama</label>
                        <textarea class="form-control" name="key_expertise" id="key_expertise" 
                                  rows="3" placeholder="<?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Sebutkan keahlian dan sertifikasi utama tim yang relevan dengan proyek...' : 'Sebutkan keahlian konstruksi dan sertifikasi utama tim yang relevan dengan proyek...' ?>"><?= isset($existing_quotation) ? $existing_quotation->key_expertise : '' ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="previous_experience">Pengalaman Relevan</label>
                        <textarea class="form-control" name="previous_experience" id="previous_experience" 
                                  rows="4" placeholder="Jelaskan pengalaman proyek serupa yang pernah ditangani..."><?= isset($existing_quotation) ? $existing_quotation->previous_experience : '' ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Document Upload Section -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fa fa-upload"></i> Dokumen Pendukung
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="technical_proposal"><?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        echo 'Proposal Teknis & Metodologi';
                                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                        echo 'Dokumen Teknis & Desain';
                                    } else {
                                        echo 'Proposal Teknis';
                                    }
                                ?> <span class="text-danger">*</span></label>
                                <input type="file" class="form-control-file" name="technical_proposal" id="technical_proposal" 
                                       accept=".pdf,.doc,.docx" required>
                                <small class="form-text text-muted"><?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        echo 'File proposal teknis dan metodologi konsultasi (PDF, DOC, DOCX - Max 10MB)';
                                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                        echo 'File dokumen teknis, desain, dan metode konstruksi (PDF, DOC, DOCX - Max 10MB)';
                                    } else {
                                        echo 'File proposal teknis (PDF, DOC, DOCX - Max 10MB)';
                                    }
                                ?></small>
                                <?php if (isset($existing_quotation) && $existing_quotation->technical_proposal): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-file-alt text-primary"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->technical_proposal) ?>" target="_blank">
                                            <?= $existing_quotation->technical_proposal ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="methodology_document"><?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Dokumen Metodologi' : 'Dokumen Metode Pelaksanaan' ?></label>
                                <input type="file" class="form-control-file" name="methodology_document" id="methodology_document" 
                                       accept=".pdf,.doc,.docx">
                                <small class="form-text text-muted"><?= $tender->jenis_pengadaan === 'jasa_konsultasi' ? 'Dokumen detail metodologi (PDF, DOC, DOCX - Max 5MB)' : 'Dokumen detail metode pelaksanaan konstruksi (PDF, DOC, DOCX - Max 5MB)' ?></small>
                                <?php if (isset($existing_quotation) && $existing_quotation->methodology_document): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-file-alt text-info"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->methodology_document) ?>" target="_blank">
                                            <?= $existing_quotation->methodology_document ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="financial_proposal"><?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        echo 'Proposal Keuangan & RAB';
                                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                        echo 'RAB & Rincian Biaya';
                                    } else {
                                        echo 'Proposal Keuangan';
                                    }
                                ?> <span class="text-danger">*</span></label>
                                <input type="file" class="form-control-file" name="financial_proposal" id="financial_proposal" 
                                       accept=".pdf,.doc,.docx,.xls,.xlsx" required>
                                <small class="form-text text-muted"><?php 
                                    if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
                                        echo 'File RAB dan rincian biaya konsultasi (PDF, DOC, XLS - Max 10MB)';
                                    } elseif ($tender->jenis_pengadaan === 'jasa_konstruksi' || $tender->jenis_pengadaan === 'jasa_kontruksi') {
                                        echo 'File RAB konstruksi dan analisa harga satuan (PDF, DOC, XLS - Max 10MB)';
                                    } else {
                                        echo 'File proposal keuangan (PDF, DOC, XLS - Max 10MB)';
                                    }
                                ?></small>
                                <?php if (isset($existing_quotation) && $existing_quotation->financial_proposal): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-file-alt text-success"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->financial_proposal) ?>" target="_blank">
                                            <?= $existing_quotation->financial_proposal ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="team_cv">CV Tim Konsultan</label>
                                <input type="file" class="form-control-file" name="team_cv" id="team_cv" 
                                       accept=".pdf,.doc,.docx,.zip">
                                <small class="form-text text-muted">File CV tim konsultan (PDF, DOC, ZIP - Max 15MB)</small>
                                <?php if (isset($existing_quotation) && $existing_quotation->team_cv): ?>
                                    <div class="mt-2">
                                        <i class="fa fa-file-alt text-warning"></i>
                                        <a href="<?= base_url('uploads/quotations/' . $existing_quotation->team_cv) ?>" target="_blank">
                                            <?= $existing_quotation->team_cv ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fa fa-info-circle"></i>
                        <strong>Catatan Upload:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Proposal Teknis dan Keuangan wajib diupload</li>
                            <li>Semua file akan dienkripsi dan tersimpan aman</li>
                            <li>Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, ZIP</li>
                            <li>Pastikan proposal teknis mencakup metodologi dan timeline detail</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <a href="<?= base_url('vendor_tender/detail/' . $tender->id_tender) ?>" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Kembali ke Detail Tender
                            </a>
                        </div>
                        <div>
                            <button type="submit" name="action" value="draft" class="btn btn-warning">
                                <i class="fa fa-save"></i> Simpan Draft
                            </button>
                            <button type="submit" name="action" value="submit" class="btn btn-success">
                                <i class="fa fa-paper-plane"></i> Submit Quotation
                            </button>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            <i class="fa fa-lock"></i>
                            Data quotation Anda akan dienkripsi dan hanya dapat diakses oleh pihak yang berwenang
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

</form>

<!-- JavaScript for Consultation Form Management -->
<script>
$(document).ready(function() {
    let phaseCounter = parseInt($('#phase_counter').val());
    
    // Add new phase
    $('#add_phase_btn').on('click', function() {
        addNewPhase();
    });
    
    // Remove phase
    $(document).on('click', '.remove-phase', function() {
        if ($('.service-phase').length > 1) {
            $(this).closest('.service-phase').remove();
            updatePhaseNumbers();
            calculateTotals();
        } else {
            alert('Minimal harus ada 1 fase dalam quotation');
        }
    });
    
    // Auto-calculate when values change
    $(document).on('input', '.phase-cost, .phase-duration', function() {
        calculateTotals();
    });
    
    function addNewPhase() {
        const newPhase = `
            <div class="service-phase" data-phase="${phaseCounter}">
                <div class="phase-header d-flex justify-content-between">
                    <span>Fase ${phaseCounter + 1}</span>
                    <button type="button" class="btn btn-sm btn-danger remove-phase" title="Hapus Fase">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Nama Fase <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="phases[${phaseCounter}][phase_name]" 
                                   placeholder="Contoh: Analisis Kebutuhan, Desain Solusi, dll." required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Durasi (Hari) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control phase-duration" name="phases[${phaseCounter}][duration_days]" 
                                   value="30" min="1" max="365" required>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi Aktivitas</label>
                    <textarea class="form-control" name="phases[${phaseCounter}][description]" 
                              rows="3" placeholder="Jelaskan aktivitas yang akan dilakukan dalam fase ini..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Deliverable <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="phases[${phaseCounter}][deliverables]" 
                              rows="3" placeholder="Sebutkan deliverable yang akan dihasilkan dalam fase ini..." required></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Biaya Fase <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" class="form-control phase-cost" name="phases[${phaseCounter}][cost]" 
                                       step="100000" min="0" placeholder="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Persentase Pembayaran</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="phases[${phaseCounter}][payment_percentage]" 
                                       value="20" min="0" max="100" step="5">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('#phases_container').append(newPhase);
        phaseCounter++;
        $('#phase_counter').val(phaseCounter);
        updatePhaseNumbers();
        calculateTotals();
    }
    
    function updatePhaseNumbers() {
        $('.service-phase').each(function(index) {
            $(this).find('.phase-header span').text('Fase ' + (index + 1));
            
            // Update input names to maintain proper indexing
            $(this).find('input, textarea, select').each(function() {
                const name = $(this).attr('name');
                if (name && name.includes('phases[')) {
                    const newName = name.replace(/phases\[\d+\]/, `phases[${index}]`);
                    $(this).attr('name', newName);
                }
            });
            
            $(this).attr('data-phase', index);
        });
    }
    
    function calculateTotals() {
        let totalCost = 0;
        let totalDuration = 0;
        
        $('.service-phase').each(function() {
            const cost = parseFloat($(this).find('.phase-cost').val()) || 0;
            const duration = parseFloat($(this).find('.phase-duration').val()) || 0;
            
            totalCost += cost;
            totalDuration += duration;
        });
        
        $('#total_cost').text('Rp ' + number_format(totalCost, 0, ',', '.'));
        $('#total_duration').text(totalDuration + ' hari');
        $('#total_price').val(totalCost);
        
        return { cost: totalCost, duration: totalDuration };
    }
    
    // Number formatting function
    function number_format(number, decimals, dec_point, thousands_sep) {
        number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function (n, prec) {
                var k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        if (s[0].length > 3) {
            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }
    
    // Initialize calculations
    calculateTotals();
    
    // Form validation before submit
    $('#consultation_quotation_form').on('submit', function(e) {
        const action = $('button[type="submit"]:focus').val();
        
        // Validate at least one phase
        if ($('.service-phase').length === 0) {
            e.preventDefault();
            alert('Harus ada minimal 1 fase dalam quotation');
            return false;
        }
        
        // Validate required fields in phases
        let hasEmptyRequired = false;
        $('.service-phase').each(function() {
            const phaseName = $(this).find('input[name*="[phase_name]"]').val().trim();
            const deliverables = $(this).find('textarea[name*="[deliverables]"]').val().trim();
            const cost = parseFloat($(this).find('.phase-cost').val()) || 0;
            const duration = parseFloat($(this).find('.phase-duration').val()) || 0;
            
            if (!phaseName || !deliverables || cost <= 0 || duration <= 0) {
                hasEmptyRequired = true;
                return false;
            }
        });
        
        if (hasEmptyRequired) {
            e.preventDefault();
            alert('Semua fase harus memiliki Nama, Deliverable, Biaya > 0, dan Durasi > 0');
            return false;
        }
        
        if (action === 'submit') {
            // Additional validation for submission
            const consultationApproach = $('#consultation_approach').val();
            const estimatedDuration = parseInt($('#estimated_duration').val()) || 0;
            const teamSize = parseInt($('#team_size').val()) || 0;
            const technicalProposal = $('#technical_proposal')[0].files.length;
            const financialProposal = $('#financial_proposal')[0].files.length;
            const totals = calculateTotals();
            
            if (!consultationApproach) {
                e.preventDefault();
                alert('Pendekatan Metodologi harus dipilih');
                return false;
            }
            
            if (estimatedDuration <= 0) {
                e.preventDefault();
                alert('Estimasi Durasi harus diisi dan lebih dari 0');
                return false;
            }
            
            if (teamSize <= 0) {
                e.preventDefault();
                alert('Ukuran Tim harus diisi dan lebih dari 0');
                return false;
            }
            
            if (technicalProposal === 0) {
                e.preventDefault();
                alert('Proposal Teknis wajib diupload');
                return false;
            }
            
            if (financialProposal === 0) {
                e.preventDefault();
                alert('Proposal Keuangan wajib diupload');
                return false;
            }
            
            if (totals.cost <= 0) {
                e.preventDefault();
                alert('Total biaya quotation harus lebih dari 0');
                return false;
            }
            
            // Confirm submission with SweetAlert
            e.preventDefault();
            
            const form = this;
            const $submitBtn = $('button[type="submit"]:focus');
            
            // Use SweetAlert if available, fallback to confirm
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Submit Quotation Konsultasi',
                    text: 'Apakah Anda yakin ingin submit quotation ini? Data tidak dapat diubah setelah disubmit.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Submit!',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.value || result.isConfirmed) {
                        // Show loading indicator
                        $submitBtn.prop('disabled', true);
                        $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                        
                        // Submit form
                        form.submit();
                    }
                });
            } else {
                // Fallback to confirm dialog
                if (confirm('Apakah Anda yakin ingin submit quotation ini? Data tidak dapat diubah setelah disubmit.')) {
                    // Show loading indicator
                    $submitBtn.prop('disabled', true);
                    $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                    form.submit();
                } else {
                    return false;
                }
            }
        } else {
            // For draft action, just show loading
            const $submitBtn = $('button[type="submit"]:focus');
            $submitBtn.prop('disabled', true);
            $submitBtn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
        }
    });
    
    // File upload validation
    $('input[type="file"]').on('change', function() {
        const file = this.files[0];
        if (file) {
            const inputId = $(this).attr('id');
            let maxSize = 10 * 1024 * 1024; // 10MB default
            
            if (inputId === 'methodology_document') {
                maxSize = 5 * 1024 * 1024; // 5MB
            } else if (inputId === 'team_cv') {
                maxSize = 15 * 1024 * 1024; // 15MB
            }
            
            if (file.size > maxSize) {
                alert('File terlalu besar. Maksimal ' + (maxSize / (1024*1024)) + 'MB');
                $(this).val('');
                return false;
            }
        }
    });
    
    // Auto-suggest phase names
    const phaseNameSuggestions = [
        'Analisis Kebutuhan', 'Studi Kelayakan', 'Desain Konsep', 'Pengembangan Solusi',
        'Implementasi', 'Testing & Validasi', 'Pelatihan', 'Dokumentasi', 'Maintenance',
        'Evaluasi', 'Optimisasi', 'Migrasi Data', 'Integrasi Sistem', 'User Acceptance Test'
    ];
    
    $(document).on('input', 'input[name*="[phase_name]"]', function() {
        const $input = $(this);
        const value = $input.val().toLowerCase();
        
        // Simple autocomplete functionality
        if (value.length >= 2) {
            const suggestions = phaseNameSuggestions.filter(item => 
                item.toLowerCase().includes(value)
            );
            
            // You can implement dropdown suggestions here if needed
        }
    });
});
</script>

<!-- Additional CSS for consultation form -->
<style>
.consultation-form .form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.service-phase {
    transition: all 0.3s ease;
}

.service-phase:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.phase-header {
    font-weight: 600;
    font-size: 1.1rem;
}

.phase-header .btn {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}

.deliverable-item {
    transition: background-color 0.3s ease;
}

.deliverable-item:hover {
    background-color: #e9ecef;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #ced4da;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .service-phase {
        padding: 0.75rem;
    }
    
    .phase-header {
        font-size: 1rem;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
}

/* Print styles */
@media print {
    .btn, .form-control-file, .alert {
        display: none !important;
    }
    
    .service-phase {
        border: 1px solid #000;
        break-inside: avoid;
    }
    
    .phase-header {
        background-color: #000 !important;
        color: #fff !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>

<?php $this->load->view('templates/includes/footer') ?>