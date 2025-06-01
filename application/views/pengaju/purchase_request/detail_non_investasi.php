<div class="modal fade" id="modal_detail" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fe-file-text"></i> Detail Purchase Request</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body p-4">

                <!-- INFO HEADER -->
                <div class="card border-light shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-md-6">
                                <p><i class="fe-hash text-info"></i> <strong>No. PR:</strong> <span class="badge badge-pill badge-info" id="detail_pr_number"></span></p>
                                <p><i class="fe-calendar text-muted"></i> <strong>Document Date:</strong> <span id="detail_document_date" class="text-dark"></span></p>
                                <p><i class="fe-truck text-muted"></i> <strong>Delivery Date:</strong> <span id="detail_delivery_date" class="text-dark"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><i class="fe-user text-muted"></i> <strong>Pemohon:</strong> <span class="text-dark" id="detail_pemohon"></span></p>
                                <p><i class="fe-briefcase text-muted"></i> <strong>Jabatan:</strong> <span class="text-dark" id="detail_jabatan_pemohon"></span></p>
                                <p><i class="fe-check-circle text-muted"></i> <strong>Penyetuju:</strong> <span class="text-dark" id="detail_penyetuju"></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DAFTAR BARANG -->
                <h5 class="mb-2 mt-4"><i class="fe-package"></i> Daftar Barang</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover table-striped table-bordered">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>No</th>
                                <th>Item</th>
                                <th>Material</th>
                                <th>Deskripsi</th>
                                <th>Qty</th>
                                <th>Unit</th>
                                <th>Harga</th>
                                <th>Mata Uang</th>
                            </tr>
                        </thead>
                        <tbody id="detail_item_list"></tbody>
                    </table>
                </div>

                <!-- REKANAN -->
                <h5 class="mb-2 mt-4"><i class="fe-users"></i> Rekanan</h5>
                <ul id="detail_rekanan_list" class="list-group border">
                    <!-- <li class="list-group-item">Nama Rekanan 1</li> -->
                </ul>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal"><i class="fe-x-circle"></i> Tutup</button>
            </div>
        </div>
    </div>
</div>