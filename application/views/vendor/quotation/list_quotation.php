<?php

/**
 * File: application/views/vendor/quotation/list_quotation.php
 * List quotation dengan styling konsisten dengan sistem yang ada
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
</style>

<!-- Breadcrumb & Page Title - Sama seperti system yang ada -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('vendors') ?>">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Daftar Quotation</li>
                </ol>
            </div>
            <h4 class="page-title">
                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" onclick="reload_table()">
                    <i class="fe-refresh-cw"></i> Reload
                </button>
                <a href="<?= base_url('vendor_tender') ?>" class="btn btn-sm btn-info waves-effect waves-light ml-1">
                    <i class="fe-plus"></i> Lihat Tender Tersedia
                </a>
                
                <?php if ($this->session->userdata('role_id') == 1): // Only for admin ?>
                <a href="<?= base_url('tender_evaluation') ?>" class="btn btn-sm btn-success waves-effect waves-light ml-1">
                    <i class="fe-bar-chart"></i> Evaluasi Tender
                </a>
                <?php endif; ?>
            </h4>
        </div>
    </div>
</div>

<!-- Statistics Cards - Konsisten dengan design system -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-info">
                    <i class="fe-file-text text-white"></i>
                </div>
                <div class="ml-3">
                    <h3 class="mb-0" id="total-quotations">-</h3>
                    <p class="text-muted mb-0">Total Quotations</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-success">
                    <i class="fe-send text-white"></i>
                </div>
                <div class="ml-3">
                    <h3 class="mb-0" id="submitted-quotations">-</h3>
                    <p class="text-muted mb-0">Submitted</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-warning">
                    <i class="fe-edit text-white"></i>
                </div>
                <div class="ml-3">
                    <h3 class="mb-0" id="draft-quotations">-</h3>
                    <p class="text-muted mb-0">Draft</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-danger">
                    <i class="fe-award text-white"></i>
                </div>
                <div class="ml-3">
                    <h3 class="mb-0" id="won-quotations">-</h3>
                    <p class="text-muted mb-0">Won</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Section - Mengikuti pattern yang ada -->
<div class="row">
    <div class="col-sm-12">
        <div class="card card-border">
            <div class="card-header border-primary pb-0">
                <h5 class="card-title mb-0">Filter Quotation</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filter_status">Status:</label>
                            <select class="form-control" id="filter_status">
                                <option value="">Semua Status</option>
                                <option value="draft">Draft</option>
                                <option value="submitted">Submitted</option>
                                <option value="withdrawn">Withdrawn</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filter_category">Kategori:</label>
                            <select class="form-control" id="filter_category">
                                <option value="">Semua Kategori</option>
                                <option value="barang">Pengadaan Barang</option>
                                <option value="jasa_konsultasi">Jasa Konsultasi</option>
                                <option value="jasa_kontruksi">Jasa Konstruksi</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filter_date">Tanggal:</label>
                            <input type="date" class="form-control" id="filter_date" placeholder="Filter Tanggal">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label><br>
                            <button type="button" id="btn-filter" class="btn btn-primary waves-effect waves-light">
                                <i class="fe-filter"></i> Filter
                            </button>
                            <button type="button" id="btn-reset" class="btn btn-secondary waves-effect waves-light ml-1">
                                <i class="fe-x"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table - EXACT SAME STRUCTURE seperti sistem yang ada -->
<div class="row">
    <div class="col-sm-12">
        <div class="card card-border">
            <div class="card-header border-primary pb-0"></div>
            <div class="card-body table-responsive">
                <table id="quotationTable" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse:collapse;border-spacing:0;width:100%;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tender</th>
                            <th>Tipe</th>
                            <th>Harga Penawaran</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th>Tanggal Submit</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data akan diload via AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Load footer template -->
<?php $this->load->view('templates/includes/footer') ?>

<!-- JavaScript - EXACT SAME PATTERN seperti sistem yang ada -->
<script type="text/javascript">
    var QuotationTable;
    var base_url = '<?= base_url(); ?>';

    $(document).ready(function() {
        // Initialize DataTable - Sama dengan pattern yang ada
        QuotationTable = $('#quotationTable').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": base_url + "vendor_quotation/ajax_list_items",
                "type": "POST",
                "data": function(d) {
                    d.filter_status = $('#filter_status').val();
                    d.filter_category = $('#filter_category').val();
                    d.filter_date = $('#filter_date').val();
                }
            },
            "columnDefs": [{
                "targets": [7], // Aksi column (index 7 sekarang)
                "orderable": false,
            }],
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
        });

        // Filter functionality
        $('#btn-filter').click(function() {
            QuotationTable.ajax.reload();
        });

        $('#btn-reset').click(function() {
            $('#filter_status').val('');
            $('#filter_category').val('');
            $('#filter_date').val('');
            QuotationTable.ajax.reload();
        });

        // Load statistics
        loadStatistics();

        // Auto reload every 30 seconds
        setInterval(function() {
            QuotationTable.ajax.reload(null, false);
            loadStatistics();
        }, 30000);
    });

    function loadStatistics() {
        $.ajax({
            url: base_url + 'vendor_quotation/ajax_stats',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                if (!data.error) {
                    $('#total-quotations').text(data.total_quotations || 0);
                    $('#submitted-quotations').text(data.total_submitted || 0);
                    $('#draft-quotations').text(data.total_draft || 0);
                    $('#won-quotations').text(data.total_won || 0);
                }
            },
            error: function() {
                console.log('Failed to load statistics');
            }
        });
    }

    function view_quotation_detail(id_quotation) {
        // Implementation for viewing quotation detail
        Swal.fire({
            title: 'Quotation Detail',
            text: 'Fitur detail quotation akan segera tersedia.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }

    function edit_quotation(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Edit Quotation',
            text: 'Anda akan mengedit draft quotation ini.',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-edit"></i> Ya, Edit',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            confirmButtonColor: '#ffc107',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Loading...',
                    text: 'Membuka form edit quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Redirect to quotation edit page
                window.location.href = base_url + 'vendor_quotation/edit/' + id_quotation;
            }
        });
    }

    function view_quotation_detail(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        // Redirect to quotation detail page (implement later if needed)
        Swal.fire({
            title: 'Quotation Detail',
            text: 'Fitur detail quotation akan segera tersedia.',
            icon: 'info',
            confirmButtonText: 'OK'
        });
    }

    function submit_quotation(id_tender) {
        if (!id_tender) {
            Swal.fire('Error', 'ID tender tidak valid.', 'error');
            return;
        }

        // Get tender title from table row for better UX
        var tenderTitle = 'tender ini';
        var row = $('button[onclick="submit_quotation(' + id_tender + ')"]').closest('tr');
        if (row.length > 0) {
            var titleCell = row.find('td').eq(2); // Assuming tender info is in 3rd column
            if (titleCell.length > 0) {
                var titleText = titleCell.find('strong').text();
                if (titleText) {
                    tenderTitle = titleText;
                }
            }
        }

        Swal.fire({
            title: 'Submit Quotation',
            html: `Anda akan membuat quotation untuk:<br><strong>${tenderTitle}</strong>`,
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
                window.location.href = base_url + 'vendor_quotation/create/' + id_tender;
            }
        });
    }

    function withdraw_quotation(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Withdraw',
            text: 'Apakah Anda yakin ingin menarik quotation ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tarik!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    text: 'Sedang menarik quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send AJAX request
                $.ajax({
                    url: base_url + 'vendor_quotation/withdraw/' + id_quotation,
                    method: 'POST',
                    dataType: 'json',
                    timeout: 30000, // 30 seconds timeout
                    success: function(response) {
                        console.log('Withdraw response:', response); // Debug log
                        if (response && response.status) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                QuotationTable.ajax.reload();
                                loadStatistics();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: (response && response.message) || 'Terjadi kesalahan',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', {
                            status: status,
                            error: error,
                            responseText: xhr.responseText,
                            readyState: xhr.readyState,
                            statusCode: xhr.status
                        });
                        
                        let errorMessage = 'Terjadi kesalahan pada server';
                        if (status === 'timeout') {
                            errorMessage = 'Request timeout - silakan coba lagi';
                        } else if (xhr.status === 404) {
                            errorMessage = 'Endpoint tidak ditemukan';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Internal server error';
                        } else if (xhr.responseText) {
                            try {
                                const errorResponse = JSON.parse(xhr.responseText);
                                errorMessage = errorResponse.message || errorMessage;
                            } catch (e) {
                                // Keep default error message if can't parse response
                            }
                        }
                        
                        Swal.fire({
                            title: 'Error!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function submit_quotation_draft(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Submit Draft Quotation',
            text: 'Apakah Anda yakin ingin submit draft quotation ini? Data tidak dapat diubah setelah disubmit.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-paper-plane"></i> Ya, Submit!',
            cancelButtonText: '<i class="fas fa-times"></i> Batal',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Submitting...',
                    text: 'Sedang memproses quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Redirect to submit quotation endpoint
                window.location.href = base_url + 'vendor_quotation/submit/' + id_quotation;
            }
        });
    }

    // Function untuk view quotation detail
    function view_quotation_detail(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        // Redirect to quotation detail page
        window.location.href = base_url + 'vendors/quotation/detail/' + id_quotation;
    }
    
    // Alternative function name (sesuai dengan controller)
    function viewQuotationDetail(id_quotation) {
        view_quotation_detail(id_quotation);
    }

    // Tambah function untuk manage quotations
    function manage_quotations() {
        window.location.href = base_url + 'vendor_quotation';
    }

    // Tambah function untuk refresh table setelah action
    function refresh_tender_table() {
        if (typeof table !== 'undefined' && table) {
            table.ajax.reload(null, false); // false = keep current page
        }
    }

    // Auto refresh table setiap 30 detik
    setInterval(function() {
        refresh_tender_table();
    }, 30000);

    function reload_table() {
        QuotationTable.ajax.reload();
        loadStatistics();
    }

    // Additional functions for quotation item actions
    function submitQuotationItems(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Submit Quotation',
            text: 'Apakah Anda yakin ingin submit quotation ini? Data tidak dapat diubah setelah disubmit.',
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
                    title: 'Submitting...',
                    text: 'Sedang memproses quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Redirect to submit endpoint (like withdraw)
                window.location.href = base_url + 'vendor_quotation/submit/' + id_quotation;
                return;
                
                // Send AJAX request (disabled, using redirect instead)
                $.ajax({
                    url: base_url + 'vendor_quotation/ajax_submit_items/' + id_quotation,
                    method: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                QuotationTable.ajax.reload();
                                loadStatistics();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function deleteQuotationItems(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Hapus Quotation',
            text: 'Apakah Anda yakin ingin menghapus draft quotation ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Sedang menghapus quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send AJAX request
                $.ajax({
                    url: base_url + 'vendor_quotation/ajax_delete_items/' + id_quotation,
                    method: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                QuotationTable.ajax.reload();
                                loadStatistics();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function cloneQuotationItems(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        Swal.fire({
            title: 'Clone Quotation',
            text: 'Apakah Anda yakin ingin menduplikat quotation ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Clone!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#17a2b8',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Cloning...',
                    text: 'Sedang menduplikat quotation',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send AJAX request
                $.ajax({
                    url: base_url + 'vendor_quotation/ajax_clone_items/' + id_quotation,
                    method: 'POST',
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                QuotationTable.ajax.reload();
                                loadStatistics();
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function downloadQuotationFiles(id_quotation) {
        if (!id_quotation) {
            Swal.fire('Error', 'ID quotation tidak valid.', 'error');
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Preparing Download...',
            text: 'Sedang menyiapkan file untuk download',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Direct download
        window.location.href = base_url + 'vendor_quotation/download_files/' + id_quotation;
        
        // Close loading after a short delay
        setTimeout(() => {
            Swal.close();
        }, 2000);
    }
</script>

<!-- CSS Tambahan untuk icon-box dan konsistensi styling -->
<style>
    .icon-box {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 20px;
    }

    .card-box {
        background-color: #fff;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        padding: 1.5rem;
        margin-bottom: 24px;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }

    .badge {
        font-size: 0.775em;
    }

    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        .icon-box {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .card-box {
            padding: 1rem;
            margin-bottom: 15px;
        }

        .card-box h3 {
            font-size: 1.5rem;
        }

        .card-box p {
            font-size: 0.85rem;
        }
    }

    .btn-xs {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
        line-height: 1.2;
        border-radius: 0.2rem;
    }

    .mr-1 {
        margin-right: 0.25rem !important;
    }

    /* Hover effects untuk action buttons */
    .btn-xs:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        transition: all 0.2s ease;
    }

    /* Badge styles untuk status quotation */
    .badge-quotation-draft {
        background-color: #6c757d;
        color: white;
    }

    .badge-quotation-submitted {
        background-color: #28a745;
        color: white;
    }

    .badge-quotation-winner {
        background-color: #ffc107;
        color: #212529;
    }

    /* Card border styling konsisten */
    .card-border {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }

    .border-primary {
        border-color: #4e73df !important;
    }
    .btn-xs {
    padding: 0.25rem 0.4rem;
    font-size: 0.75rem;
    line-height: 1.2;
    border-radius: 0.2rem;
}

.mr-1 {
    margin-right: 0.25rem !important;
}

/* Hover effects untuk action buttons */
.btn-xs:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    transition: all 0.2s ease;
}

/* Badge styles untuk status quotation */
.badge-quotation-draft {
    background-color: #6c757d;
    color: white;
}

.badge-quotation-submitted {
    background-color: #28a745;
    color: white;
}

.badge-quotation-winner {
    background-color: #ffc107;
    color: #212529;
}
</style>

<!-- Include SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>