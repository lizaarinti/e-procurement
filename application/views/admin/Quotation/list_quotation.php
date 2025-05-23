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
                                <option value="baru">Baru</option>
                                <option value="dipilih">Dipilih</option>
                                <option value="ditolak">Ditolak</option>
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
                            <th>No RFQ</th>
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

<!-- Modal Detail Quotation -->
<div class="modal fade" id="modal_quotation_detail" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h4 class="modal-title">Detail Quotation</h4>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body" id="quotation_detail_body">
                <!-- Konten detail quotation akan di-load via Ajax -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="far fa-window-close"></i> Tutup</button>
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
                "url": "<?= site_url('quotation/ajax_list') ?>", // Ganti controller
                "type": "POST",
                "data": function(data) {
                    data.status = $('#filter_status').val();
                    data.search_vendor = $('#search_vendor').val();
                }
            },
            "columnDefs": [{
                "targets": [0, 1, 2], // Kolom No, Aksi, dan Status
                "orderable": false
            }]
        });

        $('#btn-filter').click(function() {
            table.ajax.reload();
        });

        $('#reset').click(function() {
            $('#filter_status').val('').trigger('change');
            $('#search_vendor').val('');
            table.ajax.reload();
        });

        $('#reload').click(function() {
            table.ajax.reload();
        });
    });

    function lihatDetailQuotation(id) {
        $.ajax({
            url: "<?= site_url('quotation/detail/') ?>" + id,
            type: "GET",
            success: function(response) {
                $('#quotation_detail_body').html(response);
                $('#modal_quotation_detail').modal('show');
            }
        });
    }
</script>

<!-- Hilangkan background sorting abu-abu -->
<style>
    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none !important;
    }
</style>