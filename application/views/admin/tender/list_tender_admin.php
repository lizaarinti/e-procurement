<!-- Load jQuery dan DataTables di bagian atas -->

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>


<!-- =================================================================
     SOLUSI 1: FIX METISMENU PLUGIN - Ganti JavaScript di halaman tender
     ================================================================= -->

<script>
    $(document).ready(function() {
        console.log('🔧 MetisMenu Fix Solution');

        // Cek apakah metisMenu plugin available
        if (typeof $.fn.metisMenu === 'undefined') {
            console.log('❌ MetisMenu plugin not loaded, using manual implementation');

            // Manual implementation for sidebar toggle
            initManualMetisMenu();
        } else {
            console.log('✅ MetisMenu plugin available, initializing...');

            try {
                $('#side-menu').metisMenu({
                    toggle: true,
                    doubleTapToGo: false
                });
            } catch (error) {
                console.log('❌ MetisMenu initialization failed:', error);
                console.log('Fallback to manual implementation');
                initManualMetisMenu();
            }
        }

        // Set initial sidebar state untuk admin_tender
        setTimeout(function() {
            activateTenderMenu();
        }, 300);
    });


    // Function untuk activate tender menu
    function activateTenderMenu() {
        console.log('🎯 Activating Tender Management menu...');

        var currentUrl = window.location.pathname;
        var isAdminTender = currentUrl.includes('admin_tender');

        if (isAdminTender) {
            // Find Tender Management menu
            $('#side-menu > li').each(function() {
                var $li = $(this);
                var $link = $li.children('a');
                var menuText = $link.find('span').text().trim();
                var $submenu = $li.find('.nav-second-level');

                console.log('Checking menu:', menuText);

                if (menuText.includes('Tender') && $submenu.length > 0) {
                    console.log('🎯 Found Tender Management menu');

                    // Activate parent menu
                    $li.addClass('mm-active');
                    $link.addClass('active');

                    // Show submenu
                    $submenu.addClass('mm-show').show();

                    // Find dan activate admin_tender submenu
                    $submenu.find('a').each(function() {
                        var href = $(this).attr('href');
                        if (href && href.includes('admin_tender') && !href.includes('/')) {
                            $(this).addClass('active');
                            $(this).parent().addClass('mm-active');
                            console.log('✅ Activated admin_tender submenu');
                        }
                    });

                    return false; // Break loop
                }
            });
        }
    }
</script>

<style>
    /* =================================================================
   SOLUSI 2: CSS FIX - Pastikan sidebar styling benar tanpa plugin
   ================================================================= */

   

    /* Animation for slide */
    .nav-second-level {
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .statistics-cards .card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .statistics-cards .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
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

    #tender_table {
        width: 100% !important;
    }

    #tender_table th,
    #tender_table td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
    }

    #tender_table .btn {
        margin: 1px;
    }

    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.6em;
    }

    .badge-success {
        background-color: #28a745;
    }

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }

    .badge-danger {
        background-color: #dc3545;
    }

    .badge-info {
        background-color: #17a2b8;
    }

    .badge-secondary {
        background-color: #6c757d;
    }

    .btn-xs {
        padding: 0.2rem 0.4rem;
        font-size: 0.75rem;
        line-height: 1.5;
        border-radius: 0.2rem;
    }

    @media (max-width: 768px) {
        .statistics-cards .card-title {
            font-size: 1.5rem;
        }

        .btn-group .btn {
            padding: 0.375rem 0.5rem;
            font-size: 0.875rem;
        }

        .page-title-box {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .page-title-box>div:last-child {
            margin-top: 1rem;
        }
    }

    @media (max-width: 576px) {
        .statistics-cards .card-body {
            padding: 1rem;
        }

        .tender-filters {
            padding: 0.75rem;
        }
    }

    .text-truncate-custom {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
    }

    .text-nowrap {
        white-space: nowrap;
    }

    .cursor-pointer {
        cursor: pointer;
    }

    .loading {
        opacity: 0.6;
        pointer-events: none;
    }

    /* Success/Error states */
    .has-success .form-control {
        border-color: #28a745;
    }

    .has-error .form-control {
        border-color: #dc3545;
    }

    /* Modal specific styling if needed */
    .modal-header {
        border-bottom: 1px solid #dee2e6;
    }

    .modal-footer {
        border-top: 1px solid #dee2e6;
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

<!-- Quick Edit Deadline Modal -->
<div class="modal fade" id="modalEditDeadline" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fe-clock"></i> Edit Deadline Submission
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="quickEditDeadlineForm">
                    <input type="hidden" id="edit_tender_id" name="id_tender">
                    <div class="form-group">
                        <label for="edit_submission_deadline">Deadline Submission Baru:</label>
                        <input type="datetime-local" 
                               class="form-control" 
                               id="edit_submission_deadline" 
                               name="submission_deadline" 
                               required>
                        <small class="form-text text-muted">
                            Deadline harus di masa depan
                        </small>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fe-alert-triangle mr-2"></i>
                        <strong>Perhatian:</strong> Perubahan deadline akan langsung berlaku untuk semua vendor.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-info" onclick="saveQuickEditDeadline()">
                    <i class="fe-save"></i> Update Deadline
                </button>
            </div>
        </div>
    </div>
</div>

 <?php $this->load->view('templates/includes/footer') ?>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Override/fix metismenu untuk halaman tender
    $(document).ready(function() {
        // Debug check
        console.log('Current URL:', window.location.href);
        console.log('Metismenu active items:', $('.metismenu .mm-active').length);

        // Force reinitialize metismenu khusus untuk halaman tender
        setTimeout(function() {
            // Destroy existing metismenu
            if ($('#side-menu').data('metisMenu')) {
                $('#side-menu').metisMenu('dispose');
            }

            // Reinitialize dengan konfigurasi khusus
            $('#side-menu').metisMenu({
                toggle: true,
                doubleTapToGo: false,
                activeClass: 'mm-active',
                collapseClass: 'mm-collapse',
                collapsingClass: 'mm-collapsing',
                showClass: 'mm-show'
            });

            console.log('Metismenu reinitialized for tender page');
        }, 1000);
    });
</script>

<!-- SATU-SATUNYA SCRIPT DATATABLE - JANGAN TAMBAH LAGI -->
<!-- GANTI SCRIPT DATATABLE DENGAN VERSI INI YANG FIXED -->
<!-- GANTI SELURUH SCRIPT DENGAN VERSI INI YANG PASTI BERHASIL -->
<script type="text/javascript">
    var table;
    var base_url = '<?= base_url(); ?>';

    $(document).ready(function() {
        console.log('Initializing tender admin page...');
        console.log('Base URL:', base_url);
        console.log('AJAX URL:', "<?= site_url('admin_tender/ajax_list') ?>");

        // ========================================
        // DATATABLE INITIALIZATION - SIMPLE & CLEAN
        // ========================================

        // Destroy existing table if any
        if ($.fn.DataTable.isDataTable('#tender_table')) {
            $('#tender_table').DataTable().destroy();
        }

        // Initialize DataTable - MENGIKUTI POLA VIEWS LAIN YANG NORMAL
        table = $('#tender_table').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?= site_url('admin_tender/ajax_list') ?>",
                "type": "POST",
                "data": function(d) {
                    // Add filter data
                    d.filter_status = $('#filter_status').val() || '';
                    d.filter_category = $('#filter_category').val() || '';
                    d.filter_date_from = $('#filter_date_from').val() || '';
                    d.filter_date_to = $('#filter_date_to').val() || '';
                    return d;
                },
                "dataSrc": function(json) {
                    console.log('DataTables Response:', json);
                    if (json.error) {
                        console.error('DataTables Error:', json.error);
                        alert('Error loading data: ' + json.error);
                    }
                    return json.data;
                }
            },

            // Set column definition initialization properties
            "columnDefs": [{
                    "targets": [0], // No column
                    "orderable": false,
                },
                {
                    "targets": [1], // Tender column
                    "orderable": false,
                },
                {
                    "targets": [2], // PR Number column
                    "orderable": false,
                },
                {
                    "targets": [3], // Kategori column
                    "orderable": false,
                },
                {
                    "targets": [4], // Budget column
                    "orderable": false,
                },
                {
                    "targets": [5], // Deadline column
                    "orderable": false,
                },
                {
                    "targets": [6], // Penawaran column
                    "orderable": false,
                },
                {
                    "targets": [7], // Status column
                    "orderable": false,
                },
                {
                    "targets": [8], // Dibuat column
                    "orderable": true, // Only this column can be sorted
                },
                {
                    "targets": [9], // Aksi column
                    "orderable": false,
                }
            ]
        });

        console.log('DataTable initialized successfully');

        // Filter change events
        $('#filter_status, #filter_category, #filter_date_from, #filter_date_to').on('change', function() {
            table.ajax.reload();
        });

        console.log('Page initialization complete');
    });

    // ========================================
    // GLOBAL FUNCTIONS - SAME PATTERN AS OTHER VIEWS
    // ========================================

    function reload_table() {
        table.ajax.reload();
    }

    function apply_filters() {
        table.ajax.reload();
    }

    function clear_filters() {
        $('#filter_status').val('');
        $('#filter_category').val('');
        $('#filter_date_from').val('');
        $('#filter_date_to').val('');
        table.ajax.reload();
    }

    function export_tender() {
        var filters = {
            status: $('#filter_status').val(),
            category: $('#filter_category').val(),
            date_from: $('#filter_date_from').val(),
            date_to: $('#filter_date_to').val()
        };

        var queryString = $.param(filters);
        var exportUrl = '<?= base_url("admin_tender/export") ?>?' + queryString;

        window.location.href = exportUrl;
    }

    // ========================================
    // ACTION FUNCTIONS - SAME PATTERN AS OTHER VIEWS
    // ========================================

    function publish_tender(id) {
        Swal.fire({
            title: 'Konfirmasi Publikasi',
            text: 'Apakah Anda yakin ingin mempublikasi tender ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-paper-plane"></i> Ya, Publikasi',
            cancelButtonText: '<i class="fa fa-times"></i> Batal',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Mempublikasi Tender...',
                    text: 'Mohon tunggu sebentar',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "<?= site_url('admin_tender/publish') ?>/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Tender berhasil dipublikasi!',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#28a745',
                                timer: 3000,
                                timerProgressBar: true
                            }).then(() => {
                                table.ajax.reload(null, false);
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message || 'Gagal mempublikasi tender',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan sistem: ' + error,
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            }
        });
    }

    function cancel_tender(id) {
        Swal.fire({
            title: 'Konfirmasi Pembatalan',
            text: 'Apakah Anda yakin ingin membatalkan tender ini? Tindakan ini tidak dapat dibatalkan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-times"></i> Ya, Batalkan',
            cancelButtonText: '<i class="fa fa-arrow-left"></i> Tidak',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Membatalkan Tender...',
                    text: 'Mohon tunggu sebentar',
                    icon: 'info',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "<?= site_url('admin_tender/cancel') ?>/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: 'Tender berhasil dibatalkan!',
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#28a745',
                                timer: 3000,
                                timerProgressBar: true
                            }).then(() => {
                                table.ajax.reload(null, false);
                            });
                        } else {
                            Swal.fire({
                                title: 'Gagal!',
                                text: response.message || 'Gagal membatalkan tender',
                                icon: 'error',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#dc3545'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan sistem: ' + error,
                            icon: 'error',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                });
            }
        });
    }

    function view_detail(id) {
        window.location.href = '<?= base_url("admin_tender/detail") ?>/' + id;
    }

    function edit_tender(id) {
        window.location.href = '<?= base_url("admin_tender/edit") ?>/' + id;
    }

    function edit_deadline(id) {
        window.location.href = '<?= base_url("admin_tender/edit_deadline") ?>/' + id;
    }

    function quick_edit_deadline(id, currentDeadline) {
        // Show SweetAlert untuk konfirmasi
        Swal.fire({
            title: 'Edit Deadline Submission',
            html: `
                <div class="text-left">
                    <label for="swal_deadline" class="form-label"><strong>Deadline Submission Baru:</strong></label>
                    <input type="datetime-local" 
                           id="swal_deadline" 
                           class="form-control mt-2" 
                           placeholder="Pilih tanggal dan waktu"
                           style="font-size: 14px;">
                    <small class="text-muted mt-1 d-block">Deadline harus di masa depan</small>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="fa fa-save"></i> Update Deadline',
            cancelButtonText: '<i class="fa fa-times"></i> Batal',
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            width: '500px',
            backdrop: true,
            allowOutsideClick: false,
            preConfirm: () => {
                const deadline = document.getElementById('swal_deadline').value;
                if (!deadline) {
                    Swal.showValidationMessage('Deadline harus diisi!');
                    return false;
                }
                
                if (new Date(deadline) <= new Date()) {
                    Swal.showValidationMessage('Deadline harus di masa depan!');
                    return false;
                }
                
                return deadline;
            },
            didOpen: () => {
                // Set current deadline if available
                if (currentDeadline && currentDeadline !== 'Belum diset' && currentDeadline !== '') {
                    const date = new Date(currentDeadline);
                    if (!isNaN(date.getTime())) {
                        const year = date.getFullYear();
                        const month = String(date.getMonth() + 1).padStart(2, '0');
                        const day = String(date.getDate()).padStart(2, '0');
                        const hours = String(date.getHours()).padStart(2, '0');
                        const minutes = String(date.getMinutes()).padStart(2, '0');
                        const dateTimeLocal = `${year}-${month}-${day}T${hours}:${minutes}`;
                        document.getElementById('swal_deadline').value = dateTimeLocal;
                    }
                }
                
                // Set minimum date to tomorrow
                const tomorrow = new Date();
                tomorrow.setDate(tomorrow.getDate() + 1);
                const minDate = tomorrow.toISOString().slice(0, 16);
                document.getElementById('swal_deadline').min = minDate;
                
                // Focus on input
                document.getElementById('swal_deadline').focus();
            }
        }).then((result) => {
            if (result.value || result.isConfirmed) {
                saveQuickEditDeadlineWithSwal(id, result.value);
            }
        });
    }

    function saveQuickEditDeadlineWithSwal(tenderId, newDeadline) {
        // Show loading
        Swal.fire({
            title: 'Mengupdate Deadline...',
            text: 'Mohon tunggu sebentar',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '<?= base_url("admin_tender/quick_edit_deadline") ?>',
            type: 'POST',
            data: {
                id_tender: tenderId,
                submission_deadline: newDeadline
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Deadline submission berhasil diupdate',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#28a745',
                        timer: 3000,
                        timerProgressBar: true
                    }).then(() => {
                        // Reload table data
                        table.ajax.reload(null, false); // Keep current page
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: response.message || 'Terjadi kesalahan saat mengupdate deadline',
                        icon: 'error',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#dc3545'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem. Silakan coba lagi.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#dc3545'
                });
            }
        });
    }

    function saveQuickEditDeadline() {
        const formData = $('#quickEditDeadlineForm').serialize();
        const submissionDeadline = $('#edit_submission_deadline').val();

        // Validation with SweetAlert
        if (!submissionDeadline) {
            Swal.fire({
                title: 'Error!',
                text: 'Deadline submission harus diisi',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (new Date(submissionDeadline) <= new Date()) {
            Swal.fire({
                title: 'Error!',
                text: 'Deadline submission harus di masa depan',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Show loading
        Swal.fire({
            title: 'Mengupdate Deadline...',
            text: 'Mohon tunggu sebentar',
            icon: 'info',
            allowOutsideClick: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: '<?= base_url("admin_tender/quick_edit_deadline") ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Deadline submission berhasil diupdate',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#28a745'
                    }).then(() => {
                        $('#modalEditDeadline').modal('hide');
                        table.ajax.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: response.message || 'Terjadi kesalahan saat mengupdate deadline',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan sistem. Silakan coba lagi.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    function delete_tender(id) {
        if (confirm('Apakah Anda yakin ingin menghapus tender ini?')) {
            $.ajax({
                url: "<?= site_url('admin_tender/delete') ?>/" + id,
                type: "POST",
                dataType: "JSON",
                success: function(response) {
                    if (response.status === 'success') {
                        alert('Tender berhasil dihapus!');
                        table.ajax.reload();
                    } else {
                        alert('Error: ' + (response.message || 'Gagal menghapus tender'));
                    }
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan sistem: ' + error);
                }
            });
        }
    }
</script>