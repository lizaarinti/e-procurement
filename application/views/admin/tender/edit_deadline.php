<?php
/**
 * Edit Tender Deadline View
 * File: application/views/admin/tender/edit_deadline.php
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

/* Exception for left-aligned content in confirmation modal */
.swal2-html-container .text-left {
    text-align: left !important;
}

.swal2-html-container .text-left ul {
    text-align: left !important;
}
</style>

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
                        <a href="<?= base_url('admin_tender') ?>">Tender Management</a>
                    </li>
                    <li class="breadcrumb-item active">Edit Deadline</li>
                </ol>
            </div>
            <h4 class="page-title">
                <i class="fe-clock mr-1"></i> Edit Deadline Tender
                <a href="<?= base_url('admin_tender') ?>" class="btn btn-sm btn-secondary waves-effect waves-light ml-2">
                    <i class="fe-arrow-left"></i> Kembali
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
                                <td><?= $tender->tender_number ?: 'N/A' ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Judul:</td>
                                <td><?= html_escape($tender->title) ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Status:</td>
                                <td>
                                    <?php
                                    $status_badges = [
                                        'draft' => '<span class="badge badge-secondary">Draft</span>',
                                        'published' => '<span class="badge badge-primary">Published</span>',
                                        'submission_open' => '<span class="badge badge-success">Open</span>',
                                        'evaluation' => '<span class="badge badge-warning">Evaluasi</span>',
                                        'awarded' => '<span class="badge badge-info">Awarded</span>',
                                        'cancelled' => '<span class="badge badge-danger">Cancelled</span>'
                                    ];
                                    echo isset($status_badges[$tender->status]) ? $status_badges[$tender->status] : 
                                         '<span class="badge badge-info">' . ucfirst($tender->status) . '</span>';
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="font-weight-bold" width="40%">Kategori:</td>
                                <td><?= ucfirst($tender->jenis_pengadaan ?: 'N/A') ?></td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Deadline Saat Ini:</td>
                                <td>
                                    <span class="text-primary font-weight-bold">
                                        <?= $tender->submission_deadline ? date('d/m/Y H:i', strtotime($tender->submission_deadline)) : 'Belum diset' ?>
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="font-weight-bold">Deadline Evaluasi:</td>
                                <td>
                                    <span class="text-info">
                                        <?= isset($tender->evaluation_deadline) && $tender->evaluation_deadline ? 
                                            date('d/m/Y H:i', strtotime($tender->evaluation_deadline)) : 'Belum diset' ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Deadline Form -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fe-edit mr-1"></i> Edit Deadline Submission
                </h5>
            </div>
            <div class="card-body">
                <form id="deadlineForm">
                    <input type="hidden" name="id_tender" value="<?= $tender->id_tender ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="submission_deadline" class="form-label">
                                    <i class="fe-calendar mr-1"></i> Deadline Submission <span class="text-danger">*</span>
                                </label>
                                <input type="datetime-local" 
                                       class="form-control" 
                                       id="submission_deadline" 
                                       name="submission_deadline"
                                       value="<?= $tender->submission_deadline ? date('Y-m-d\TH:i', strtotime($tender->submission_deadline)) : '' ?>"
                                       required>
                                <small class="form-text text-muted">
                                    Batas waktu vendor untuk submit penawaran
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="evaluation_deadline" class="form-label">
                                    <i class="fe-calendar mr-1"></i> Deadline Evaluasi (Opsional)
                                </label>
                                <input type="datetime-local" 
                                       class="form-control" 
                                       id="evaluation_deadline" 
                                       name="evaluation_deadline"
                                       value="<?= isset($tender->evaluation_deadline) && $tender->evaluation_deadline ? 
                                               date('Y-m-d\TH:i', strtotime($tender->evaluation_deadline)) : '' ?>">
                                <small class="form-text text-muted">
                                    Batas waktu untuk menyelesaikan evaluasi tender
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fe-info mr-2"></i>
                                <strong>Catatan:</strong>
                                <ul class="mb-0 mt-2">
                                    <li>Deadline submission harus di masa depan</li>
                                    <li>Deadline evaluasi (jika diisi) harus setelah deadline submission</li>
                                    <li>Perubahan deadline akan langsung berlaku untuk semua vendor</li>
                                    <li>Vendor akan mendapat notifikasi tentang perubahan deadline (jika fitur notifikasi aktif)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">
                            <i class="fe-save mr-1"></i> Update Deadline
                        </button>
                        <a href="<?= base_url('admin_tender') ?>" class="btn btn-secondary waves-effect waves-light ml-2">
                            <i class="fe-x mr-1"></i> Batal
                        </a>
                        <a href="<?= base_url('admin_tender/detail/' . $tender->id_tender) ?>" class="btn btn-info waves-effect waves-light ml-2">
                            <i class="fe-eye mr-1"></i> Lihat Detail Tender
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Card -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title mb-0">
                    <i class="fe-zap mr-1"></i> Quick Actions
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="extendDeadline(7)">
                            <i class="fe-plus mr-1"></i> Perpanjang 7 Hari
                        </button>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="extendDeadline(14)">
                            <i class="fe-plus mr-1"></i> Perpanjang 14 Hari
                        </button>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary btn-block" onclick="extendDeadline(30)">
                            <i class="fe-plus mr-1"></i> Perpanjang 30 Hari
                        </button>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <i class="fe-alert-triangle mr-2"></i>
                            <strong>Selesaikan Tender Sekarang:</strong> Tutup submission tender lebih awal dan langsung mulai evaluasi
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 offset-md-3">
                        <button type="button" class="btn btn-danger btn-block btn-lg" onclick="finishNow()">
                            <i class="fe-check-circle mr-1"></i> Selesaikan Tender Sekarang
                        </button>
                        <small class="text-muted d-block text-center mt-2">
                            Minimal 2 vendor harus sudah submit quotation
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Set minimum date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = tomorrow.toISOString().slice(0, 16);
    
    $('#submission_deadline').attr('min', minDate);
    $('#evaluation_deadline').attr('min', minDate);

    // Auto-update evaluation deadline when submission deadline changes
    $('#submission_deadline').on('change', function() {
        const submissionDate = new Date(this.value);
        if (submissionDate) {
            // Add 7 days to submission deadline as default evaluation deadline
            submissionDate.setDate(submissionDate.getDate() + 7);
            const evalDeadline = submissionDate.toISOString().slice(0, 16);
            $('#evaluation_deadline').attr('min', this.value);
            
            // Set evaluation deadline if empty
            if (!$('#evaluation_deadline').val()) {
                $('#evaluation_deadline').val(evalDeadline);
            }
        }
    });

    // Form submission
    $('#deadlineForm').on('submit', function(e) {
        e.preventDefault();

        const submissionDeadline = $('#submission_deadline').val();
        const evaluationDeadline = $('#evaluation_deadline').val();

        // Validation
        if (!submissionDeadline) {
            Swal.fire('Error', 'Deadline submission harus diisi', 'error');
            return;
        }

        if (new Date(submissionDeadline) <= new Date()) {
            Swal.fire('Error', 'Deadline submission harus di masa depan', 'error');
            return;
        }

        if (evaluationDeadline && new Date(evaluationDeadline) <= new Date(submissionDeadline)) {
            Swal.fire('Error', 'Deadline evaluasi harus setelah deadline submission', 'error');
            return;
        }

        // Show confirmation
        Swal.fire({
            title: 'Konfirmasi Update',
            text: 'Apakah Anda yakin ingin mengupdate deadline tender?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Update',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#5777ba'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                updateDeadline();
            }
        });
    });

    function updateDeadline() {
        const formData = $('#deadlineForm').serialize();

        $.ajax({
            url: '<?= base_url("admin_tender/update_deadline") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            beforeSend: function() {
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
                        confirmButtonColor: '#5777ba'
                    }).then(() => {
                        window.location.href = '<?= base_url("admin_tender") ?>';
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
            }
        });
    }

    // Make updateDeadline available globally
    window.updateDeadline = updateDeadline;
});

// Quick extend deadline function
function extendDeadline(days) {
    const currentDeadline = $('#submission_deadline').val();
    
    if (!currentDeadline) {
        // Set from current date if no deadline set
        const newDate = new Date();
        newDate.setDate(newDate.getDate() + days);
        $('#submission_deadline').val(newDate.toISOString().slice(0, 16));
    } else {
        // Extend current deadline
        const currentDate = new Date(currentDeadline);
        currentDate.setDate(currentDate.getDate() + days);
        $('#submission_deadline').val(currentDate.toISOString().slice(0, 16));
    }

    // Trigger change event to update evaluation deadline
    $('#submission_deadline').trigger('change');
}

// Finish Now function
function finishNow() {
    const tenderId = $('input[name="id_tender"]').val();
    
    Swal.fire({
        title: 'Konfirmasi Selesaikan Tender',
        html: `
            <div class="text-left">
                <p><strong>Anda akan:</strong></p>
                <ul>
                    <li>Menutup submission tender <strong>SEKARANG</strong></li>
                    <li>Mengubah deadline menjadi waktu saat ini</li>
                    <li>Memulai proses evaluasi</li>
                    <li>Vendor tidak dapat submit quotation lagi</li>
                </ul>
                <div class="alert alert-warning mt-3">
                    <i class="fe-alert-triangle mr-2"></i>
                    <strong>Pastikan minimal 2 vendor sudah submit quotation!</strong>
                </div>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Selesaikan Sekarang',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        width: '500px'
    }).then((result) => {
        if (result.value || result.isConfirmed) {
            // AJAX call to finish now
            $.ajax({
                url: '<?= base_url("admin_tender/finish_now") ?>',
                type: 'POST',
                data: {
                    id_tender: tenderId
                },
                dataType: 'json',
                beforeSend: function() {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang menyelesaikan tender',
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
                            confirmButtonColor: '#5777ba'
                        }).then(() => {
                            window.location.href = '<?= base_url("admin_tender") ?>';
                        });
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', xhr.responseText);
                    Swal.fire('Error', 'Terjadi kesalahan sistem', 'error');
                }
            });
        }
    });
}
</script>