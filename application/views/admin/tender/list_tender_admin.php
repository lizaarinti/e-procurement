<!-- Load jQuery dan DataTables di bagian atas -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

<!-- Admin Tender List View -->
<style>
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

    /* DataTable loading styles */
    .dataTables_processing {
        background: rgba(255, 255, 255, 0.9) !important;
        color: #007bff !important;
        font-weight: bold;
        border: 1px solid #007bff;
        border-radius: 4px;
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

<!-- SATU-SATUNYA SCRIPT DATATABLE - JANGAN TAMBAH LAGI -->
<!-- GANTI SCRIPT DATATABLE DENGAN VERSI INI YANG FIXED -->
<!-- GANTI SELURUH SCRIPT DENGAN VERSI INI YANG PASTI BERHASIL -->

<script>
    $(document).ready(function() {
        console.log('Starting ultimate DataTable fix...');

        // Destroy existing table
        if ($.fn.DataTable.isDataTable('#tender_table')) {
            $('#tender_table').DataTable().destroy();
        }
        $('#tender_table').empty();

        // Rebuild table structure
        $('#tender_table').html(`
        <thead>
            <tr>
                <th>No</th>
                <th>Tender</th>
                <th>PR Number</th>
                <th>Kategori</th>
                <th>Budget</th>
                <th>Deadline</th>
                <th>Penawaran</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    `);

        // Initialize DataTable dengan konfigurasi PALING SEDERHANA
        window.tender_table = $('#tender_table').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": "<?= base_url('admin_tender/ajax_list') ?>",
                "type": "POST",
                "dataSrc": function(json) {
                    console.log('Raw AJAX data:', json);
                    console.log('Data array:', json.data);
                    console.log('First row:', json.data[0]);

                    // Return data array langsung
                    return json.data;
                },
                "data": function(d) {
                    d.filter_status = $('#filter_status').val() || '';
                    d.filter_category = $('#filter_category').val() || '';
                    d.filter_date_from = $('#filter_date_from').val() || '';
                    d.filter_date_to = $('#filter_date_to').val() || '';
                    console.log('Sending request:', d);
                    return d;
                }
            },

            // KONFIGURASI COLUMNS YANG SANGAT EKSPLISIT
            "columns": [{
                    "data": 0,
                    "name": "no",
                    "orderable": false,
                    "searchable": false
                },
                {
                    "data": 1,
                    "name": "tender",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        console.log('Rendering tender column:', data);
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 2,
                    "name": "pr_number",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 3,
                    "name": "kategori",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 4,
                    "name": "budget",
                    "orderable": false,
                    "searchable": false
                },
                {
                    "data": 5,
                    "name": "deadline",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 6,
                    "name": "penawaran",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 7,
                    "name": "status",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 8,
                    "name": "dibuat",
                    "orderable": true,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                },
                {
                    "data": 9,
                    "name": "aksi",
                    "orderable": false,
                    "searchable": false,
                    "render": function(data, type, row) {
                        return data; // Return HTML as-is
                    }
                }
            ],

            "order": [
                [8, "desc"]
            ],
            "pageLength": 25,
            "lengthMenu": [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            "language": {
                "processing": "Memuat data tender...",
                "emptyTable": "Tidak ada data tender",
                "zeroRecords": "Tidak ada data yang sesuai dengan filter",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "searching": false,
            "dom": 'rtip',

            // CALLBACK UNTUK DEBUG DAN MEMASTIKAN RENDERING
            "initComplete": function(settings, json) {
                console.log('DataTable init complete');
                console.log('Initial data:', json);
            },

            "drawCallback": function(settings) {
                console.log('Table redrawn');
                var api = this.api();
                console.log('Visible rows after draw:', api.rows({
                    page: 'current'
                }).count());

                // Debug: Check apakah rows ada tapi tidak ter-render
                $('#tender_table tbody tr').each(function(index) {
                    console.log('Row ' + index + ':', $(this).html());
                });
            },

            "rowCallback": function(row, data, index) {
                console.log('Processing row ' + index + ':', data);

                // FORCE HTML rendering untuk setiap cell
                $(row).find('td').each(function(cellIndex) {
                    var $cell = $(this);
                    var cellData = data[cellIndex];

                    if (typeof cellData === 'string') {
                        // Set HTML langsung
                        $cell.html(cellData);
                        console.log('Cell ' + cellIndex + ' set to:', cellData);
                    }
                });

                return row;
            }
        });

        console.log('DataTable initialized');

        // Event handlers
        $('#filter_status, #filter_category, #filter_date_from, #filter_date_to').on('change', function() {
            console.log('Filter changed, reloading...');
            tender_table.ajax.reload();
        });

        // Global functions
        window.apply_filters = function() {
            console.log('Apply filters clicked');
            tender_table.ajax.reload();
        };

        window.clear_filters = function() {
            console.log('Clear filters clicked');
            $('#filter_status').val('');
            $('#filter_category').val('');
            $('#filter_date_from').val('');
            $('#filter_date_to').val('');
            tender_table.ajax.reload();
        };

        window.reload_table = function() {
            console.log('Reload table clicked');
            tender_table.ajax.reload();
        };

        window.export_tender = function() {
            alert('Export function - coming soon');
        };

        // Action button handlers dengan event delegation
        $(document).on('click', '.btn-publish', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var id = $(this).data('id');
            console.log('Publish button clicked for ID:', id);

            if (confirm('Publish tender dengan ID: ' + id + '?')) {
                $.ajax({
                        url: '<?= base_url("admin_tender/publish/") ?>' + id,
                        type: 'POST',
                        dataType: 'json'
                    })
                    .done(function(response) {
                        if (response.status === 'success') {
                            alert('Tender berhasil dipublish');
                            tender_table.ajax.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    })
                    .fail(function() {
                        alert('Terjadi kesalahan sistem');
                    });
            }
        });

        $(document).on('click', '.btn-cancel', function(e) {
            e.preventDefault();
            e.stopPropagation();
            var id = $(this).data('id');
            console.log('Cancel button clicked for ID:', id);

            if (confirm('Cancel tender dengan ID: ' + id + '?')) {
                $.ajax({
                        url: '<?= base_url("admin_tender/cancel/") ?>' + id,
                        type: 'POST',
                        dataType: 'json'
                    })
                    .done(function(response) {
                        if (response.status === 'success') {
                            alert('Tender berhasil dibatalkan');
                            tender_table.ajax.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    })
                    .fail(function() {
                        alert('Terjadi kesalahan sistem');
                    });
            }
        });

        // Manual test function
        window.testManualHtml = function() {
            console.log('Testing manual HTML insertion...');

            // Insert test HTML ke table
            var testHtml = `
            <tr>
                <td>999</td>
                <td><strong>TEST</strong><br><small class="text-muted">Test Title</small></td>
                <td><span class="text-muted">Test PR</span></td>
                <td><span class="badge badge-info">Test Kategori</span></td>
                <td>Rp 999.999</td>
                <td><span class="text-primary">Test Date</span></td>
                <td><span class="text-muted">Test Penawaran</span></td>
                <td><span class="badge badge-primary">Test Status</span></td>
                <td>Test Created</td>
                <td><button class="btn btn-sm btn-info">Test Action</button></td>
            </tr>
        `;

            $('#tender_table tbody').append(testHtml);
            console.log('Manual HTML test inserted');
        };
    });
    // Auto check setelah 3 detik
    setTimeout(checkDataTableStatus, 3000);
</script>