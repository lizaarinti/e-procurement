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
                            <button type="button" id="btn-filter" class="btn btn-block btn-primary"><i class="fas fa-filter"></i> Filter</button>
                        </div>
                        <div class="col-md-2" style="padding-top:30px">
                            <button type="button" id="reset" class="btn btn-block btn-danger"><i class="fas fa-undo"></i> Reset</button>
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
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h4 class="modal-title">Detail Vendor</h4>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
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
                            <p id="dtl_status" class="form-control-static">-</p>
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
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fe-x"></i> Tutup
                </button>
                <button type="button" class="btn btn-success" id="btnApproveModal">
                    <i class="fe-check"></i> Approve
                </button>
                <button type="button" class="btn btn-danger" id="btnRejectModal">
                    <i class="fe-x-circle"></i> Reject
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
    window.APP_BASE_URL = '<?= base_url() ?>';
</script>

<script src="<?= base_url('assets/js/vendor-module.js') ?>"></script>

<script>
    VendorModule.init({
        baseUrl: window.APP_BASE_URL
    });
</script>

<style>
    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none !important;
    }

    /* Custom SweetAlert Styles */
    .swal-custom-popup {
        border-radius: 10px !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
    }

    .swal-custom-title {
        font-size: 1.5rem !important;
        font-weight: 600 !important;
        color: #2c3e50 !important;
    }

    .swal2-popup .form-control {
        display: block;
        width: 100%;
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
    }

    .swal2-popup .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .swal2-popup .text-left {
        text-align: left !important;
    }

    .swal2-popup .text-primary {
        color: #007bff !important;
        font-weight: 500;
    }

    .swal2-popup .text-danger {
        color: #dc3545 !important;
        font-weight: 500;
    }

    .swal2-popup .text-muted {
        color: #6c757d !important;
    }

    /* DataTable CSS */
    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none !important;
    }
</style>
</style>