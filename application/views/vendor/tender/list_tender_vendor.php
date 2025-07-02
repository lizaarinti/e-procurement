<!-- Vendor Tender List View -->
<style>
.vendor-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 2rem 0;
    margin-bottom: 2rem;
    border-radius: 10px;
}

.vendor-stats .card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.vendor-stats .card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.tender-card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.deadline-urgent {
    background: #fff5f5;
    border-left: 4px solid #e53e3e;
    padding: 0.5rem;
    border-radius: 4px;
}

.deadline-warning {
    background: #fffbeb;
    border-left: 4px solid #f6ad55;
    padding: 0.5rem;
    border-radius: 4px;
}

.deadline-safe {
    background: #f0fff4;
    border-left: 4px solid #48bb78;
    padding: 0.5rem;
    border-radius: 4px;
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

.vendor-info-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    padding: 1.5rem;
}
</style>

<!-- Vendor Header -->
<div class="vendor-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2 class="mb-1">Selamat Datang, <?= $vendor->company_name ?>!</h2>
                <p class="mb-0 opacity-75">Kelola partisipasi tender Anda dengan mudah</p>
            </div>
            <div class="col-md-4">
                <div class="vendor-info-card">
                    <div class="row text-center">
                        <div class="col-6">
                            <small class="text-muted">Status Vendor</small>
                            <div class="font-weight-bold text-success">AKTIF</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Kategori Bisnis</small>
                            <div class="font-weight-bold"><?= ucfirst(str_replace(',', ', ', $vendor->business_category)) ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
                    <a href="<?= base_url('vendor_tender/my_quotations') ?>" class="btn btn-info btn-sm">
                        <i class="fe-file-text"></i> Quotation Saya
                    </a>
                </div>
            </div>
            <div>
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('vendor/dashboard') ?>"><?= $m ?></a></li>
                    <li class="breadcrumb-item active"><?= $ml ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row vendor-stats mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-primary" id="total_available">0</h4>
                <p class="card-text">Tender Tersedia</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-success" id="total_submitted">0</h4>
                <p class="card-text">Quotation Submitted</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-warning" id="total_evaluation">0</h4>
                <p class="card-text">Dalam Evaluasi</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <h4 class="card-title text-info" id="total_won">0</h4>
                <p class="card-text">Tender Dimenangkan</p>
            </div>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="row">
    <div class="col-12">
        <div class="tender-card card">
            <div class="card-header">
                <h4 class="card-title">Daftar Tender Tersedia</h4>
                <p class="card-title-desc">Tender yang sesuai dengan kategori bisnis Anda: <span class="badge badge-info"><?= ucfirst(str_replace(',', ', ', $vendor->business_category)) ?></span></p>
            </div>
            
            <div class="card-body">
                <!-- Quick Filters -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="filter_category">Filter Kategori:</label>
                        <select class="form-control form-control-sm" id="filter_category">
                            <option value="">Semua Kategori</option>
                            <?php if (isset($tender_categories)): ?>
                                <?php foreach ($tender_categories as $category): ?>
                                    <option value="<?= $category['value'] ?>"><?= $category['label'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="filter_deadline">Filter Deadline:</label>
                        <select class="form-control form-control-sm" id="filter_deadline">
                            <option value="">Semua Deadline</option>
                            <option value="urgent">Urgent (< 1 hari)</option>
                            <option value="soon">Segera (< 3 hari)</option>
                            <option value="normal">Normal (> 3 hari)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="filter_status">Filter Status Quotation:</label>
                        <select class="form-control form-control-sm" id="filter_status">
                            <option value="">Semua Status</option>
                            <option value="not_submitted">Belum Submit</option>
                            <option value="submitted">Sudah Submit</option>
                            <option value="winner">Pemenang</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <button type="button" class="btn btn-primary btn-sm" onclick="apply_filters()">
                            <i class="fe-filter"></i> Terapkan Filter
                        </button>
                        <button type="button" class="btn btn-secondary btn-sm" onclick="clear_filters()">
                            <i class="fe-x"></i> Reset Filter
                        </button>
                    </div>
                </div>

                <!-- Tender Table -->
                <div class="table-responsive">
                    <table id="tender_table" class="table table-bordered table-striped dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th width="250">Tender</th>
                                <th width="120">Kategori</th>
                                <th width="120">Budget</th>
                                <th width="180">Deadline</th>
                                <th width="150">Status Quotation</th>
                                <th width="100">Tanggal Publish</th>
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

<!-- Help Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-left-info">
            <div class="card-body">
                <h5 class="text-info mb-2">
                    <i class="fe-help-circle"></i> Panduan Vendor
                </h5>
                <div class="row">
                    <div class="col-md-3">
                        <h6>📋 Melihat Tender</h6>
                        <p class="small">Klik tombol <span class="badge badge-info">👁️</span> untuk melihat detail tender dan spesifikasi.</p>
                    </div>
                    <div class="col-md-3">
                        <h6>📤 Submit Quotation</h6>
                        <p class="small">Klik tombol <span class="badge badge-success">📧</span> untuk submit quotation sebelum deadline.</p>
                    </div>
                    <div class="col-md-3">
                        <h6>✏️ Edit Draft</h6>
                        <p class="small">Quotation draft dapat diedit hingga Anda submit secara final.</p>
                    </div>
                    <div class="col-md-3">
                        <h6>🏆 Status Pemenang</h6>
                        <p class="small">Pantau status evaluasi dan pengumuman pemenang di kolom status.</p>
                    </div>
                </div>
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
            "url": "<?= base_url('vendor_tender/ajax_list') ?>",
            "type": "POST",
            "data": function(d) {
                d.filter_category = $('#filter_category').val();
                d.filter_deadline = $('#filter_deadline').val();
                d.filter_status = $('#filter_status').val();
            }
        },
        "columns": [
            {"data": 0, "orderable": false},
            {"data": 1, "orderable": false},
            {"data": 2},
            {"data": 3, "orderable": false},
            {"data": 4, "orderable": false},
            {"data": 5, "orderable": false},
            {"data": 6},
            {"data": 7, "orderable": false}
        ],
        "order": [[6, "desc"]],
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50], [10, 25, 50]],
        "language": {
            "url": "<?= base_url('assets/datatables/Indonesian.json') ?>",
            "processing": '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>',
            "emptyTable": "Tidak ada tender yang tersedia untuk kategori bisnis Anda saat ini.",
            "zeroRecords": "Tidak ada tender yang sesuai dengan filter yang dipilih."
        },
        "responsive": true,
        "autoWidth": false,
        "drawCallback": function(settings) {
            // Update statistics after table draw
            update_vendor_stats();
        }
    });

    // Filter functions
    window.apply_filters = function() {
        tender_table.ajax.reload();
    };

    window.clear_filters = function() {
        $('#filter_category').val('');
        $('#filter_deadline').val('');
        $('#filter_status').val('');
        tender_table.ajax.reload();
    };

    // Reload table
    window.reload_table = function() {
        tender_table.ajax.reload();
    };

    // Update vendor statistics
    function update_vendor_stats() {
        $.ajax({
            url: '<?= base_url("vendor_tender/get_stats") ?>',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#total_available').text(data.total_available || 0);
                $('#total_submitted').text(data.total_submitted || 0);
                $('#total_evaluation').text(data.total_evaluation || 0);
                $('#total_won').text(data.total_won || 0);
            },
            error: function() {
                console.log('Failed to load vendor statistics');
            }
        });
    }

    // Initialize stats
    update_vendor_stats();

    // Auto refresh every 5 minutes
    setInterval(function() {
        tender_table.ajax.reload(null, false); // false = keep current page
        update_vendor_stats();
    }, 300000); // 5 minutes

    // Show notification for urgent deadlines
    function check_urgent_deadlines() {
        const urgentRows = $('#tender_table tbody tr').filter(function() {
            return $(this).find('.text-danger').length > 0;
        });

        if (urgentRows.length > 0) {
            const urgentCount = urgentRows.length;
            Swal.fire({
                icon: 'warning',
                title: 'Deadline Mendesak!',
                html: `Anda memiliki <strong>${urgentCount}</strong> tender dengan deadline mendesak (< 24 jam).<br>Segera submit quotation Anda!`,
                timer: 5000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                showConfirmButton: false
            });
        }
    }

    // Check urgent deadlines after table loads
    tender_table.on('draw', function() {
        setTimeout(check_urgent_deadlines, 1000);
    });
});
</script>

<?php $this->load->view('templates/includes/footer') ?>