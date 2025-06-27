<!-- Admin Tender List View -->
<style>
.statistics-cards .card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.statistics-cards .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.statistics-cards .card-body {
    padding: 1.5rem;
}

.statistics-cards .card-title {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.statistics-cards .card-text {
    color: #6c757d;
    margin-bottom: 0;
}

.tender-filters {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.table th {
    border-top: none;
    font-weight: 600;
    background-color: #f8f9fa;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}
</style>

<!-- Page Title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex justify-content-between align-items-center">
            <div>
                <h4 class="page-title"><?= $ml ?></h4>
                <div class="btn-group">
                    <button type="button" class="btn btn-primary btn-sm" onclick="reload_table()">
                        <i class="fe-refresh-cw"></i> Refresh
                    </button>
                    <button type="button" class="btn btn-success btn-sm" onclick="export_tender()">
                        <i class="fe-download"></i> Export
                    </button>
                </div>
            </div>
            <div>
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);"><?= $m ?></a></li>
                    <li class="breadcrumb-item active"><?= $ml ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row statistics-cards mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-primary"><?= $tender_stats['total_tenders'] ?? 0 ?></h4>
                <p class="card-text">Total Tender</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-success"><?= $tender_stats['active_count'] ?? 0 ?></h4>
                <p class="card-text">Tender Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-warning"><?= $tender_stats['evaluation_count'] ?? 0 ?></h4>
                <p class="card-text">Dalam Evaluasi</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-info"><?= $tender_stats['awarded_count'] ?? 0 ?></h4>
                <p class="card-text">Tender Awarded</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Daftar Tender - Admin Panel</h4>
                <p class="card-title-desc">Kelola semua tender dalam sistem</p>
            </div>
            
            <div class="card-body">
                <!-- Filters -->
                <div class="tender-filters">
                    <div class="row">
                        <div class="col-md-3">
                            <label for="filter_status">Filter Status:</label>
                            <select class="form-control form-control-sm" id="filter_status">
                                <option value="">Semua Status</option>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="submission_open">Open</option>
                                <option value="evaluation">Evaluasi</option>
                                <option value="awarded">Awarded</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_category">Filter Kategori:</label>
                            <select class="form-control form-control-sm" id="filter_category">
                                <option value="">Semua Kategori</option>
                                <option value="barang">Barang</option>
                                <option value="jasa">Jasa</option>
                                <option value="konstruksi">Konstruksi</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_date_from">Dari Tanggal:</label>
                            <input type="date" class="form-control form-control-sm" id="filter_date_from">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_date_to">Sampai Tanggal:</label>
                            <input type="date" class="form-control form-control-sm" id="filter_date_to">
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <button type="button" class="btn btn-primary btn-sm" onclick="apply_filters()">
                                <i class="fe-filter"></i> Terapkan Filter
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="clear_filters()">
                                <i class="fe-x"></i> Reset Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tender Table -->
                <div class="table-responsive">
                    <table id="tender_table" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th width="200">Tender</th>
                                <th width="150">PR Number</th>
                                <th width="120">Kategori</th>
                                <th width="120">Budget</th>
                                <th width="150">Deadline</th>
                                <th width="100">Penawaran</th>
                                <th width="100">Status</th>
                                <th width="120">Dibuat</th>
                                <th width="150">Aksi</th>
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
</div>

<!-- Confirmation Modals -->
<div class="modal fade" id="modalPublishConfirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-paper-plane"></i> Konfirmasi Publish Tender
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-question-circle fa-3x text-success mb-3"></i>
                    <h5>Publish Tender?</h5>
                    <p class="text-muted">Tender yang sudah dipublish akan dapat dilihat oleh vendor.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnConfirmPublish">
                    <i class="fas fa-paper-plane"></i> Ya, Publish
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalCancelConfirm" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle"></i> Konfirmasi Cancel Tender
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                    <h5>Cancel Tender?</h5>
                    <p class="text-muted">Tender yang dibatalkan tidak dapat dikembalikan. Semua quotation vendor akan ikut dibatalkan.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnConfirmCancel">
                    <i class="fas fa-times"></i> Ya, Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
$(document).ready(function() {
    // Initialize DataTable
    window.tender_table = $('#tender_table').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?= base_url('admin_tender/ajax_list') ?>",
            "type": "POST",
            "dataType": "json",
            "data": function(d) {
                d.filter_status = $('#filter_status').val();
                d.filter_category = $('#filter_category').val();
                d.filter_date_from = $('#filter_date_from').val();
                d.filter_date_to = $('#filter_date_to').val();
            },
            "error": function(xhr, error, thrown) {
                console.log('DataTables AJAX Error:', error);
                console.log('Response:', xhr.responseText);
            }
        },
        "columns": [
            {"data": 0, "orderable": false},
            {
                "data": 1, 
                "orderable": false,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            },
            {
                "data": 2,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            },
            {
                "data": 3,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            },
            {"data": 4, "orderable": false},
            {
                "data": 5,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            },
            {
                "data": 6, 
                "orderable": false,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            },
            {
                "data": 7,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            },
            {"data": 8},
            {
                "data": 9, 
                "orderable": false,
                "render": function(data, type, row) {
                    return data; // Render HTML as-is
                }
            }
        ],
        "order": [[8, "desc"]],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
        "language": {
            "processing": "Memuat data...",
            "loadingRecords": "Memuat...",
            "emptyTable": "Tidak ada data tender",
            "zeroRecords": "Tidak ada data yang sesuai"
        },
        "responsive": true,
        "autoWidth": false
    });

    // Filter functions
    window.apply_filters = function() {
        tender_table.ajax.reload();
    };

    window.clear_filters = function() {
        $('#filter_status').val('');
        $('#filter_category').val('');
        $('#filter_date_from').val('');
        $('#filter_date_to').val('');
        tender_table.ajax.reload();
    };

    // Reload table
    window.reload_table = function() {
        tender_table.ajax.reload();
    };

    // Export function
    window.export_tender = function() {
        window.location.href = '<?= base_url("admin_tender/export") ?>?' + 
                              'status=' + $('#filter_status').val() + 
                              '&category=' + $('#filter_category').val() + 
                              '&date_from=' + $('#filter_date_from').val() + 
                              '&date_to=' + $('#filter_date_to').val();
    };

    // Global variables for modal actions
    window.current_tender_id = null;

    // Publish tender function
    window.publish_tender = function(id_tender) {
        current_tender_id = id_tender;
        $('#modalPublishConfirm').modal('show');
    };

    // Cancel tender function
    window.cancel_tender = function(id_tender) {
        current_tender_id = id_tender;
        $('#modalCancelConfirm').modal('show');
    };

    // Confirm publish
    $('#btnConfirmPublish').click(function() {
        if (current_tender_id) {
            $.ajax({
                url: '<?= base_url("admin_tender/publish/") ?>' + current_tender_id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    $('#modalPublishConfirm').modal('hide');
                    
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        tender_table.ajax.reload();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function() {
                    $('#modalPublishConfirm').modal('hide');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan sistem'
                    });
                }
            });
        }
    });

    // Confirm cancel
    $('#btnConfirmCancel').click(function() {
        if (current_tender_id) {
            $.ajax({
                url: '<?= base_url("admin_tender/cancel/") ?>' + current_tender_id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    $('#modalCancelConfirm').modal('hide');
                    
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });
                        tender_table.ajax.reload();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message
                        });
                    }
                },
                error: function() {
                    $('#modalCancelConfirm').modal('hide');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan sistem'
                    });
                }
            });
        }
    });
});
</script>