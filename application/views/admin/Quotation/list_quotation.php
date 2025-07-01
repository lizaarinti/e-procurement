<!-- File: application/views/admin/Quotation/list_quotation.php -->
<!-- Mengikuti style yang sudah ada di sistem -->

<!-- Statistics Cards -->
<?php if (isset($quotation_stats)): ?>
    <div class="row mb-4 mt-3">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-primary"><?= $quotation_stats['total_quotations'] ?? 0 ?></h4>
                    <p class="text-muted mb-0">Total Quotation</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-warning"><?= $quotation_stats['pending_quotations'] ?? 0 ?></h4>
                    <p class="text-muted mb-0">Draft</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-info"><?= $quotation_stats['submitted_quotations'] ?? 0 ?></h4>
                    <p class="text-muted mb-0">Submitted</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-purple"><?= $quotation_stats['evaluated_quotations'] ?? 0 ?></h4>
                    <p class="text-muted mb-0">Evaluated</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <h4 class="text-success"><?= $quotation_stats['winner_quotations'] ?? 0 ?></h4>
                    <p class="text-muted mb-0">Winner</p>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="card text-center">
                <div class="card-body">
                    <button type="button" class="btn btn-sm btn-success" onclick="export_excel()" title="Export Excel">
                        <i class="fe-download"></i> Export
                    </button>
                    <p class="text-muted mb-0 mt-2">Actions</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Judul Halaman -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);"><?= $m ?></a></li>
                    <li class="breadcrumb-item active"><?= $ml ?></li>
                </ol>
            </div>
            <h4 class="page-title">
                <button type="button" class="btn btn-sm btn-primary" id="reload"><i class="fe-refresh-cw"></i> Reload</button>
                <button type="button" data-toggle="collapse" data-target="#list_filter" class="btn btn-sm btn-primary" id="filter"><i class="fas fa-filter"></i> Filter</button>
            </h4>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="collapse" id="list_filter">
    <div class="row">
        <div class="col-sm-12">
            <div class="card card-border">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Status Quotation</label>
                            <select name="status" id="filter_status" class="form-control select2">
                                <option value="">Semua</option>
                                <option value="draft">Draft</option>
                                <option value="submitted">Submitted</option>
                                <option value="evaluated">Evaluated</option>
                                <option value="winner">Winner</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Vendor</label>
                            <input type="text" id="search_vendor" class="form-control" placeholder="Cari vendor...">
                        </div>
                        <div class="col-md-2" style="padding-top:30px">
                            <button type="button" id="btn-filter" class="btn btn-block btn-primary"><i class="fas fa-filter"></i> Filter</button>
                        </div>
                        <div class="col-md-2" style="padding-top:30px">
                            <button type="button" id="reset" class="btn btn-block btn-danger"><i class="fas fa-undo"></i> Reset</button>
                        </div>
                        <div class="col-md-2" style="padding-top:30px">
                            <button type="button" onclick="show_bulk_actions()" class="btn btn-block btn-info"><i class="fas fa-tasks"></i> Bulk Action</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<div class="row">
    <div class="col-sm-12">
        <div class="card card-border">
            <div class="card-body table-responsive">
                <table id="table" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Aksi</th>
                            <th>Status</th>
                            <th>No Quotation</th>
                            <th>No RFQ/Tender</th>
                            <th>Vendor</th>
                            <th>Tanggal Kirim</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Quotation - Removed, now using separate detail page -->

<?php $this->load->view('templates/includes/footer') ?>

<!-- JavaScript -->
<script>
    var base_url = '<?= base_url() ?>';

    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#table').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": {
                "url": base_url + "quotation/ajax_list",
                "type": "POST",
                "data": function(data) {
                    data.status = $('#filter_status').val();
                    data.vendor = $('#search_vendor').val();
                },
                "error": function(xhr, error, code) {
                    console.log('DataTables error:', error);
                    alert('Gagal memuat data: ' + error);
                }
            },
            "columns": [{
                    "data": 0,
                    "orderable": false,
                    "searchable": false
                },
                {
                    "data": 1,
                    "orderable": false,
                    "searchable": false
                },
                {
                    "data": 2,
                    "orderable": true
                },
                {
                    "data": 3,
                    "orderable": true
                },
                {
                    "data": 4,
                    "orderable": false
                },
                {
                    "data": 5,
                    "orderable": true
                },
                {
                    "data": 6,
                    "orderable": true
                },
                {
                    "data": 7,
                    "orderable": true
                }
            ],
            "order": [
                [6, 'desc']
            ],
            "pageLength": 10,
            "lengthMenu": [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            "language": {
                "processing": "Memproses...",
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Data tidak ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });

        // Event handlers
        $('#reload').click(function() {
            table.ajax.reload();
        });

        $('#btn-filter').click(function() {
            table.ajax.reload();
        });

        $('#reset').click(function() {
            $('#filter_status').val('').trigger('change');
            $('#search_vendor').val('');
            table.ajax.reload();
        });

        // Initialize Select2
        $('.select2').select2({
            width: '100%'
        });
    });

    // Global functions
    function view_detail(id_quotation) {
        // Redirect to detail page instead of showing modal
        window.location.href = base_url + 'quotation/detail/' + id_quotation;
    }

    function number_format(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function export_excel() {
        window.location.href = base_url + 'quotation/export';
    }

    function show_bulk_actions() {
        alert('Bulk actions feature akan segera tersedia');
    }

    function evaluate_quotation(id_quotation) {
        // Redirect to detail page with evaluation focus
        window.location.href = base_url + 'quotation/detail/' + id_quotation + '#evaluation';
    }

    function set_winner(id_quotation) {
        if (confirm('Apakah Anda yakin ingin menetapkan quotation ini sebagai pemenang?')) {
            $.ajax({
                url: base_url + 'quotation/set_winner',
                type: 'POST',
                data: {
                    id_quotation: id_quotation
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert('Quotation berhasil ditetapkan sebagai pemenang');
                        $('#table').DataTable().ajax.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert('Terjadi kesalahan: ' + error);
                }
            });
        }
    }
</script>

<!-- CSS sederhana sesuai style existing -->
<style>
    .text-purple {
        color: #6f42c1 !important;
    }

    .card {
        margin-bottom: 1rem;
    }

    .badge-lg {
        font-size: 1em;
        padding: 6px 10px;
    }

    .btn-group .btn {
        margin-left: 5px;
    }

    /* Tambahan margin untuk statistics cards */
    .row.mb-4.mt-3 {
        margin-top: 2rem !important;
    }

    .row.mb-4.mt-3 .card {
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 8px;
    }

    @media (max-width: 768px) {
        .col-xl-2 {
            margin-bottom: 1rem;
        }

        .btn-block {
            width: 100%;
        }

        .row.mb-4.mt-3 {
            margin-top: 1.5rem !important;
        }
    }
</style>