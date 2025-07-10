<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                        <a href="javascript: void(0);"><?= $m ?></a>
                    </li>
                    <li class="breadcrumb-item active"><?= $ml ?></li>
                </ol>
            </div>
            <h4 class="page-title">
                <button type="button" class="btn btn-sm btn-primary" id="reload">
                    <i class="fe-refresh-cw"></i> Reload
                </button>
                <button type="button" data-toggle="collapse" data-target="#list_filter" class="btn btn-sm btn-primary" id="filter">
                    <i class="fas fa-filter"></i> Filter
                </button>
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
                        <div class="col-md-2">
                            <label>Status Vendor</label>
                            <select name="status" id="filter_status" class="form-control select2">
                                <option value="">Semua</option>
                                <option value="pending">Pending</option>
                                <option value="active">Active</option>
                                <option value="rejected">Rejected</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <div class="col-md-2" style="padding-top:30px">
                            <button type="button" id="btn-filter" class="btn btn-block btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                        <div class="col-md-2" style="padding-top:30px">
                            <button type="button" id="reset" class="btn btn-block btn-danger">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="row">
    <div class="col-sm-12">
        <div class="card card-border">
            <div class="card-body table-responsive">
                <table id="table" class="table table-bordered table-striped dt-responsive nowrap" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Action</th>
                            <th>Status</th>
                            <th>Vendor</th>
                            <th>Jenis Vendor</th>
                            <th>Tanggal Bergabung</th>
                            <th>Kontak</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal View Detail Vendor -->
<div class="modal fade" id="modalViewVendor" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h4 class="modal-title">Detail Vendor</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Loading indicator -->
                <div id="modal-loading" class="text-center" style="display: none;">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Memuat data vendor...</p>
                </div>

                <!-- Content -->
                <div id="modal-content">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" id="vendorTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="info-tab" data-toggle="tab" href="#vendor-info" role="tab">
                                <i class="fas fa-info-circle"></i> Informasi Vendor
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="docs-tab" data-toggle="tab" href="#vendor-docs" role="tab">
                                <i class="fas fa-file-alt"></i> Dokumen
                                <span id="docs-count-badge" class="badge badge-primary ml-1">0</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Tab content -->
                    <div class="tab-content mt-3" id="vendorTabContent">
                        <!-- Tab Informasi Vendor -->
                        <div class="tab-pane fade show active" id="vendor-info" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Nama Perusahaan</strong></label>
                                        <p id="dtl_company_name" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Email</strong></label>
                                        <p id="dtl_email" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Kontak Person</strong></label>
                                        <p id="dtl_contact_person" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>No. Telepon</strong></label>
                                        <p id="dtl_phone" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Status</strong></label>
                                        <div id="dtl_status">-</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Kategori Bisnis</strong></label>
                                        <p id="dtl_business_category" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><strong>Alamat</strong></label>
                                        <p id="dtl_address" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>NPWP</strong></label>
                                        <p id="dtl_npwp" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Izin Usaha</strong></label>
                                        <p id="dtl_business_license" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Website</strong></label>
                                        <p id="dtl_website" class="form-control-static">-</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Tanggal Daftar</strong></label>
                                        <p id="dtl_created_at" class="form-control-static">-</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Dokumen -->
                        <div class="tab-pane fade" id="vendor-docs" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <!-- Loading dokumen -->
                                    <div id="docs-loading" class="text-center" style="display: none;">
                                        <i class="fas fa-spinner fa-spin text-primary"></i>
                                        <span class="ml-2">Memuat dokumen...</span>
                                    </div>

                                    <!-- Container dokumen -->
                                    <div id="docs-container">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i>
                                            Pilih tab dokumen untuk melihat file yang telah diupload vendor.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <!-- Action buttons untuk approval/reject -->
                <div id="vendor-actions" class="mr-auto">
                    <button type="button" id="btnApproveModal" class="btn btn-success" style="display: none;">
                        <i class="fas fa-check"></i> Approve
                    </button>
                    <button type="button" id="btnRejectModal" class="btn btn-danger" style="display: none;">
                        <i class="fas fa-times"></i> Reject
                    </button>
                </div>
                
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('templates/includes/footer') ?>

<!-- Set base URL untuk JavaScript -->
<script>
    window.APP_BASE_URL = '<?= base_url() ?>';
</script>

<!-- Page specific initialization -->
<script>
$(document).ready(function() {
    console.log('Document ready, base URL:', window.APP_BASE_URL);
    console.log('Environment:', '<?= ENVIRONMENT ?>');
    
    // Load vendor module script first, then initialize
    $.getScript('<?= base_url('assets/js/vendor-module.js') ?>')
    .done(function() {
        console.log('VendorModule script loaded successfully');
        
        // Initialize VendorModule dengan custom config
        VendorModule.init({
            baseUrl: window.APP_BASE_URL,
            debug: true, // Force debug on
            endpoints: {
                ajax_list: 'daftar_vendor/ajax_list',
                get_by_id: 'daftar_vendor/get_by_id/',
                get_documents: 'daftar_vendor/get_vendor_documents/',
                approve: 'daftar_vendor/approve_vendor/',
                reject: 'daftar_vendor/reject_vendor/',
                download_doc: 'daftar_vendor/download_document/'
            }
        });
    })
    .fail(function() {
        console.error('Failed to load VendorModule script');
    });
});
</script>
<style>
/* Custom styles untuk modal vendor */
.modal-xl {
    max-width: 1200px;
}

.nav-tabs .nav-link {
    border-radius: 4px 4px 0 0;
    transition: all 0.2s;
}

.nav-tabs .nav-link.active {
    background-color: #17a2b8;
    border-color: #17a2b8;
    color: white !important;
}

.nav-tabs .nav-link:hover {
    background-color: rgba(23, 162, 184, 0.1);
}

.file-icon {
    width: 60px;
    text-align: center;
}

.card {
    transition: all 0.2s;
    border: 1px solid #e3e6f0;
}

.card:hover {
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transform: translateY(-1px);
}

.form-control-static {
    background-color: #f8f9fa;
    padding: 8px 12px;
    border-radius: 4px;
    border: 1px solid #e9ecef;
    min-height: 38px;
    word-wrap: break-word;
    margin-bottom: 0;
}

#docs-count-badge {
    font-size: 0.75em;
    background-color: #6c757d;
}

.nav-tabs .nav-link.active #docs-count-badge {
    background-color: #fff;
    color: #17a2b8;
}

.file-meta {
    font-size: 0.85em;
}

.file-actions .btn {
    padding: 0.25rem 0.5rem;
}

/* DataTable CSS */
table.dataTable thead .sorting,
table.dataTable thead .sorting_asc,
table.dataTable thead .sorting_desc {
    background: none !important;
}

.dataTables_processing {
    background: rgba(255, 255, 255, 0.9) !important;
    border: 1px solid #ddd !important;
    border-radius: 4px !important;
}

/* Alert styles */
.alert-message {
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    border-left: 4px solid;
}

.alert-success.alert-message {
    border-left-color: #28a745;
}

.alert-danger.alert-message {
    border-left-color: #dc3545;
}

.alert-info.alert-message {
    border-left-color: #17a2b8;
}

/* Loading states */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

#modal-loading {
    padding: 3rem 0;
}

#docs-loading {
    padding: 2rem 0;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .modal-xl {
        max-width: 95%;
        margin: 1rem auto;
    }
    
    .form-control-static {
        font-size: 0.9rem;
        padding: 6px 10px;
    }
    
    .file-icon {
        width: 50px;
    }
    
    .card-body {
        padding: 1rem;
    }
}

/* Print styles */
@media print {
    .modal-header,
    .modal-footer,
    .nav-tabs,
    .file-actions {
        display: none !important;
    }
    
    .modal-body {
        padding: 0 !important;
    }
    
    .tab-content .tab-pane {
        display: block !important;
        opacity: 1 !important;
    }
}
</style>