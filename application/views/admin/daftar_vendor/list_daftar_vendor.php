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
                                <option value="1">Aktif</option>
                                <option value="2">Tidak Aktif</option>
                                <option value="3">Lolos Verifikasi</option>
                                <option value="4">Tidak Lolos Verifikasi</option>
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

<!-- Modal Approve Vendor -->
<div class="modal fade" id="modal_approve" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Approve Vendor</h4>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body form">
                <form id="formApp" class="form-horizontal">
                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label>Nama Vendor</label>
                                <input type="text" name="vendor_app" class="form-control" id="vendor_app" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Jenis Vendor</label>
                                <input type="text" name="item_app" class="form-control" id="item_app" readonly>
                            </div>
                            <div class="col-md-6">
                                <label>Status</label>
                                <select name="status" id="status" class="form-control select2">
                                    <option value="">Pilih</option>
                                    <option value="1">Setujui</option>
                                    <option value="2">Tolak</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label>Catatan</label>
                                <textarea name="catatan_app" id="catatan_app" class="form-control" rows="3"></textarea>
                            </div>
                            <input type="hidden" name="idapp" id="idapp">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnSetuju" onclick="simpan_approve()" class="btn btn-primary"><i class="fe-save"></i> Simpan</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i> Cancel</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/includes/footer') ?>

<script>
    var table;
    $(document).ready(function() {
        table = $('#table').DataTable({
            "processing": true,
            "serverSide": true,
            "order": [],
            "ajax": {
                "url": "<?= site_url('') ?>", // Ganti dengan controller Anda
                "type": "POST",
                "data": function(data) {
                    data.status = $('#filter_status').val();
                    data.length = $('#show_limit').val();
                    data.search_vendor = $('#search_vendor').val();
                }
            },
            "columnDefs": [{
                "targets": [-1, -2],
                "orderable": false
            }]
        });

        $('#btn-filter').click(function() {
            table.ajax.reload();
        });

        $('#reset').click(function() {
            $('#filter_status').val('').trigger('change');
            $('#search_vendor').val('');
            $('#show_limit').val('10').trigger('change');
            table.ajax.reload();
        });

        $('#reload').click(function() {
            table.ajax.reload();
        });
    });
</script>

<!-- Tambahkan CSS untuk hilangkan warna abu-abu di sorting -->
<style>
    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none !important;
    }
</style>