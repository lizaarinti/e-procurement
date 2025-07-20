<?php
/**
 * View: Detail Vendor
 * File: application/views/admin/daftar_vendor/detail_vendor.php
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
                        <a href="<?= base_url('daftar_vendor') ?>">Daftar Vendor</a>
                    </li>
                    <li class="breadcrumb-item active">Detail Vendor</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-user mr-1"></i> Detail Vendor
            </h4>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            <a href="<?= base_url('daftar_vendor') ?>" class="btn btn-secondary">
                <i class="fe-arrow-left"></i> Kembali
            </a>
            
            <?php if ($vendor->registration_status === 'pending'): ?>
                <button type="button" class="btn btn-success" onclick="approve_vendor(<?= $vendor->id_vendor ?>)">
                    <i class="fe-check"></i> Approve
                </button>
                <button type="button" class="btn btn-danger" onclick="reject_vendor(<?= $vendor->id_vendor ?>)">
                    <i class="fe-x"></i> Reject
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Vendor Information -->
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-building mr-1"></i> Informasi Perusahaan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Nama Perusahaan:</td>
                                <td><?= html_escape($vendor->company_name) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">SIUP/NIB:</td>
                                <td><?= html_escape($vendor->business_license ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">NPWP:</td>
                                <td><?= html_escape($vendor->npwp ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Website:</td>
                                <td>
                                    <?php if (!empty($vendor->website)): ?>
                                        <a href="<?= html_escape($vendor->website) ?>" target="_blank">
                                            <?= html_escape($vendor->website) ?>
                                        </a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Kategori Bisnis:</td>
                                <td>
                                    <?php
                                    $categories = explode(',', $vendor->business_category);
                                    foreach ($categories as $category) {
                                        echo '<span class="badge badge-info mr-1">' . html_escape(trim($category)) . '</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Contact Person:</td>
                                <td><?= html_escape($vendor->contact_person) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Email:</td>
                                <td>
                                    <a href="mailto:<?= html_escape($vendor->email) ?>">
                                        <?= html_escape($vendor->email) ?>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Telepon:</td>
                                <td><?= html_escape($vendor->phone) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Ukuran Perusahaan:</td>
                                <td><?= html_escape($vendor->company_size ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Pengalaman:</td>
                                <td><?= html_escape($vendor->experience_years ?: 0) ?> tahun</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="font-weight-bold">Alamat:</label>
                            <p><?= nl2br(html_escape($vendor->address)) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-info mr-1"></i> Status Registrasi
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center">
                    <?php
                    $status_class = 'secondary';
                    $status_text = 'Pending';
                    
                    switch ($vendor->registration_status) {
                        case 'active':
                            $status_class = 'success';
                            $status_text = 'Active';
                            break;
                        case 'rejected':
                            $status_class = 'danger';
                            $status_text = 'Rejected';
                            break;
                        case 'suspended':
                            $status_class = 'warning';
                            $status_text = 'Suspended';
                            break;
                        case 'pending':
                        default:
                            $status_class = 'warning';
                            $status_text = 'Pending';
                            break;
                    }
                    ?>
                    
                    <div class="mb-3">
                        <span class="badge badge-<?= $status_class ?> badge-lg" style="font-size: 1.1em;">
                            <?= $status_text ?>
                        </span>
                    </div>
                    
                    <table class="table table-borderless">
                        <tr>
                            <td class="font-weight-bold">Tanggal Daftar:</td>
                            <td><?= date('d/m/Y H:i', strtotime($vendor->created_at)) ?></td>
                        </tr>
                        <?php if ($vendor->approved_date): ?>
                        <tr>
                            <td class="font-weight-bold">Tanggal Disetujui:</td>
                            <td><?= date('d/m/Y H:i', strtotime($vendor->approved_date)) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($vendor->approved_by): ?>
                        <tr>
                            <td class="font-weight-bold">Disetujui oleh:</td>
                            <td><?= html_escape($vendor->approved_by) ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                    
                    <?php if ($vendor->rejection_reason): ?>
                    <div class="alert alert-danger mt-3">
                        <strong>Alasan Penolakan:</strong><br>
                        <?= nl2br(html_escape($vendor->rejection_reason)) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Documents Section -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-file mr-1"></i> Dokumen Pendukung
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- SIUP/NIB -->
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded mb-3">
                            <i class="fe-file-text fa-2x text-primary mb-2"></i>
                            <h6>SIUP/NIB</h6>
                            <?php if (!empty($vendor->siup_file)): ?>
                                <a href="<?= base_url('daftar_vendor/download_document/' . $vendor->id_vendor . '/siup') ?>" 
                                   class="btn btn-primary btn-sm">
                                    <i class="fe-download"></i> Download
                                </a>
                                <small class="text-muted d-block mt-1">
                                    <?= html_escape($vendor->siup_file) ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">Tidak ada file</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- NPWP -->
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded mb-3">
                            <i class="fe-file-text fa-2x text-success mb-2"></i>
                            <h6>NPWP</h6>
                            <?php if (!empty($vendor->npwp_file)): ?>
                                <a href="<?= base_url('daftar_vendor/download_document/' . $vendor->id_vendor . '/npwp') ?>" 
                                   class="btn btn-success btn-sm">
                                    <i class="fe-download"></i> Download
                                </a>
                                <small class="text-muted d-block mt-1">
                                    <?= html_escape($vendor->npwp_file) ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">Tidak ada file</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Akta Pendirian -->
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded mb-3">
                            <i class="fe-file-text fa-2x text-warning mb-2"></i>
                            <h6>Akta Pendirian</h6>
                            <?php if (!empty($vendor->akta_file)): ?>
                                <a href="<?= base_url('daftar_vendor/download_document/' . $vendor->id_vendor . '/akta') ?>" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fe-download"></i> Download
                                </a>
                                <small class="text-muted d-block mt-1">
                                    <?= html_escape($vendor->akta_file) ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">Tidak ada file</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Portfolio -->
                    <div class="col-md-3">
                        <div class="text-center p-3 border rounded mb-3">
                            <i class="fe-file-text fa-2x text-info mb-2"></i>
                            <h6>Portfolio</h6>
                            <?php if (!empty($vendor->portfolio_file)): ?>
                                <a href="<?= base_url('daftar_vendor/download_document/' . $vendor->id_vendor . '/portfolio') ?>" 
                                   class="btn btn-info btn-sm">
                                    <i class="fe-download"></i> Download
                                </a>
                                <small class="text-muted d-block mt-1">
                                    <?= html_escape($vendor->portfolio_file) ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted">Tidak ada file</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <?php if (empty($vendor->siup_file) && empty($vendor->npwp_file) && empty($vendor->akta_file) && empty($vendor->portfolio_file)): ?>
                <div class="text-center py-3">
                    <i class="fe-file fa-2x text-muted mb-2"></i>
                    <p class="text-muted">Tidak ada dokumen yang diupload</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function approve_vendor(id) {
    Swal.fire({
        title: 'Approve Vendor?',
        text: 'Vendor akan diaktifkan dan dapat mengikuti tender',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Approve',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('daftar_vendor/approve_vendor/') ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Success!', response.message, 'success').then(() => {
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
    });
}

function reject_vendor(id) {
    Swal.fire({
        title: 'Reject Vendor?',
        input: 'textarea',
        inputLabel: 'Alasan Penolakan',
        inputPlaceholder: 'Masukkan alasan penolakan...',
        inputAttributes: {
            'aria-label': 'Alasan penolakan'
        },
        showCancelButton: true,
        confirmButtonText: 'Ya, Reject',
        cancelButtonText: 'Batal',
        inputValidator: (value) => {
            if (!value) {
                return 'Alasan penolakan harus diisi!'
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '<?= base_url('daftar_vendor/reject_vendor/') ?>' + id,
                type: 'POST',
                data: {
                    rejection_reason: result.value
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire('Success!', response.message, 'success').then(() => {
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
    });
}
</script>