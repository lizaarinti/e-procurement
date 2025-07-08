<?php

/**
 * VENDOR TENDER LIST VIEW - CONSISTENT WITH EXISTING SYSTEM
 * File: application/views/vendor/tender/list_tender.php
 * Menggunakan styling yang sama dengan Purchase Request system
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
                    <li class="breadcrumb-item active">Tender Tersedia</li>
                </ol>
            </div>
            <h4 class="page-title">
                <button type="button" class="btn btn-sm btn-primary waves-effect waves-light" onclick="reload_table()">
                    <i class="fe-refresh-cw"></i> Reload
                </button>
            </h4>
        </div>
    </div>
</div>

<!-- Statistics Cards - Konsisten dengan design system -->
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-primary">
                    <i class="fe-file-text text-white"></i>
                </div>
                <div class="ml-3">
                    <h3 class="mb-0"><?= isset($tender_stats['available_tenders']) ? $tender_stats['available_tenders'] : 0 ?></h3>
                    <p class="text-muted mb-0">Tender Tersedia</p>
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
                    <h3 class="mb-0"><?= isset($tender_stats['submitted_quotations']) ? $tender_stats['submitted_quotations'] : 0 ?></h3>
                    <p class="text-muted mb-0">Quotation Submit</p>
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
                    <h3 class="mb-0"><?= isset($tender_stats['draft_quotations']) ? $tender_stats['draft_quotations'] : 0 ?></h3>
                    <p class="text-muted mb-0">Draft Quotation</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-info">
                    <i class="fe-award text-white"></i>
                </div>
                <div class="ml-3">
                    <h3 class="mb-0"><?= isset($tender_stats['won_tenders']) ? $tender_stats['won_tenders'] : 0 ?></h3>
                    <p class="text-muted mb-0">Tender Dimenangkan</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Company Info - Simple Card -->
<div class="row">
    <div class="col-12">
        <div class="card-box">
            <div class="d-flex align-items-center">
                <div class="icon-box bg-secondary">
                    <i class="fe-briefcase text-white"></i>
                </div>
                <div class="ml-3">
                    <h4 class="mb-1"><?= $vendor->company_name ?></h4>
                    <p class="text-muted mb-0">
                        Kategori Bisnis:
                        <span class="badge badge-primary">
                            <?= ucfirst(str_replace(',', ', ', str_replace('_', ' ', $vendor->business_category))) ?>
                        </span>
                    </p>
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
                <h5 class="card-title mb-0">Filter Tender</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filter_category">Kategori Tender:</label>
                            <select class="form-control" id="filter_category">
                                <option value="">Semua Kategori</option>
                                <?php if (isset($tender_categories) && !empty($tender_categories)): ?>
                                    <?php foreach ($tender_categories as $category): ?>
                                        <option value="<?= $category['value'] ?>"><?= $category['label'] ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filter_deadline">Filter Deadline:</label>
                            <select class="form-control" id="filter_deadline">
                                <option value="">Semua Deadline</option>
                                <option value="urgent">Urgent (< 1 hari)</option>
                                <option value="soon">Segera (1-3 hari)</option>
                                <option value="normal">Normal (> 3 hari)</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filter_status">Status Quotation:</label>
                            <select class="form-control" id="filter_status">
                                <option value="">Semua Status</option>
                                <option value="not_submitted">Belum Submit</option>
                                <option value="submitted">Sudah Submit</option>
                                <option value="winner">Pemenang</option>
                            </select>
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

<!-- Data Table - EXACT SAME STRUCTURE seperti Purchase Request -->
<div class="row">
    <div class="col-sm-12">
        <div class="card card-border">
            <div class="card-header border-primary pb-0"></div>
            <div class="card-body table-responsive">
                <table id="table" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse:collapse;border-spacing:0;width:100%;">
                    <thead>
                        <tr>
                            <th width="2%">No</th>
                            <th class="text-center" width="8%">Aksi</th>
                            <th>Tender</th>
                            <th>Kategori</th>
                            <th>Budget</th>
                            <th>Deadline</th>
                            <th>Status Quotation</th>
                            <th>Tgl Publish</th>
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

<script type="text/javascript">
    var save_method; // for save method string
    var table;
    var base_url = '<?= base_url(); ?>';

    $(document).ready(function() {
        // DataTables - SAMA PERSIS dengan pattern yang ada
        table = $('#table').DataTable({
            "processing": true, // Feature control the processing indicator.
            "serverSide": true, // Feature control DataTables' server-side processing mode.
            "order": [], // Initial no order.

            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?= site_url('vendor_tender/ajax_list') ?>",
                "type": "POST",
                "data": function(d) {
                    d.filter_category = $('#filter_category').val();
                    d.filter_deadline = $('#filter_deadline').val();
                    d.filter_status = $('#filter_status').val();
                }
            },

            // Set column definition initialisation properties.
            "columnDefs": [{
                "targets": [0, 1], // column index (start from 0)
                "orderable": false, // set not orderable
            }],
        });

        // Filter buttons
        $('#btn-filter').click(function() {
            table.ajax.reload();
        });

        $('#btn-reset').click(function() {
            $('#filter_category').val('');
            $('#filter_deadline').val('');
            $('#filter_status').val('');
            table.ajax.reload();
        });
    });

    // =================== ACTION FUNCTIONS ===================

    function view_tender_detail(id_tender) {
        if (!id_tender) {
            Swal.fire('Error', 'ID tender tidak valid.', 'error');
            return;
        }
        window.location.href = base_url + 'vendor_tender/detail/' + id_tender;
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
            var titleCell = row.find('td').eq(2); // Tender info column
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
                console.log('Redirecting to:', base_url + 'vendor_quotation/create/' + id_tender);
                window.location.href = base_url + 'vendor_quotation/create/' + id_tender;
            }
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
                console.log('Redirecting to:', base_url + 'vendor_quotation/edit/' + id_quotation);
                window.location.href = base_url + 'vendor_quotation/edit/' + id_quotation;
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

    function manage_quotations() {
        window.location.href = base_url + 'vendor_quotation';
    }

    function reload_table() {
        table.ajax.reload();
    }

    // Auto refresh table setiap 30 detik
    setInterval(function() {
        if (table) {
            table.ajax.reload(null, false); // false = keep current page
        }
    }, 30000);

    // Debug function untuk testing
    function test_redirect(id_tender) {
        var url = base_url + 'vendor_quotation/create/' + id_tender;
        console.log('Testing redirect to:', url);
        alert('Will redirect to: ' + url);
        // Uncomment line below to actually redirect
        // window.location.href = url;
    }
</script>

<!-- Pastikan SweetAlert2 sudah di-load -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- CSS Tambahan untuk icon-box (jika belum ada) -->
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
</style>