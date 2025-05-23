<div class="modal fade bs-example-modal-xl" id="modal_form_non_investasi" role="dialog" aria-labelledby="modalNonInvestasiLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header badge-info">
                <h4 class="modal-title mt-0" id="modalNonInvestasiLabel">Form Non Investasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body form">
                <form action="#" id="form_non_investasi" class="form-horizontal">
                    <div class="form-body">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="nama_pengadaan">Nama Pengadaan<span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pengadaan" class="form-control" id="nama_pengadaan" placeholder="Masukkan Nama Pengadaan" required>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="jenis_barang">Jenis Barang<span class="text-danger">*</span></label>
                                    <input type="text" name="jenis_barang" class="form-control" id="jenis_barang" placeholder="Masukkan Jenis Barang" required>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="jumlah">Jumlah<span class="text-danger">*</span></label>
                                    <input type="number" name="jumlah" class="form-control" id="jumlah" placeholder="Masukkan Jumlah Barang" required>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="harga_satuan">Harga Satuan<span class="text-danger">*</span></label>
                                    <input type="number" name="harga_satuan" class="form-control" id="harga_satuan" placeholder="Masukkan Harga Satuan" required>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi / Alasan Pengadaan</label>
                                    <textarea name="deskripsi" class="form-control" id="deskripsi" rows="4" placeholder="Masukkan Alasan atau Deskripsi Tambahan"></textarea>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" id="btnSaveNonInvestasi" onclick="save_non_investasi()" class="btn btn-info">
                    <i class="fe-save"> </i> Save
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>