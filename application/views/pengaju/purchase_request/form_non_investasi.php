<div class="modal fade bs-example-modal-xl" id="modal_form_non_investasi" role="dialog" aria-labelledby="modalNonInvestasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header badge-info">
                <h4 class="modal-title mt-0" id="modalNonInvestasiLabel">Form PR Non-Investasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body form">
                <form action="#" id="form_non_investasi" class="form-horizontal" method="POST">
                    <div class="form-body">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>PR Number</label>
                                    <input type="text" name="pr_number" class="form-control" placeholder="Auto Generate" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Document Date</label>
                                    <input type="date" name="document_date" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Delivery Date</label>
                                    <input type="date" name="delivery_date" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Order Text</label>
                                    <input type="text" name="order_text" class="form-control" placeholder="Contoh: Pengadaan Sewa Laptop untuk PT. BTM">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Location</label>
                                    <input type="text" name="location" class="form-control" value="PT. BAKTI TIMAH MEDIKA" readonly>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Address</label>
                                    <textarea name="address" class="form-control" readonly>Jl. Jend. Sudirman 51 B Pangkalpinang</textarea>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Rekanan / Vendor yang Disarankan</label>
                                    <input type="text" name="vendor1" class="form-control mb-2" placeholder="Vendor 1">
                                    <input type="text" name="vendor2" class="form-control mb-2" placeholder="Vendor 2">
                                    <input type="text" name="vendor3" class="form-control mb-2" placeholder="Vendor 3">
                                    <input type="text" name="vendor4" class="form-control" placeholder="Vendor 4">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pemohon (Nama / NIK)</label>
                                    <input type="text" name="pemohon" class="form-control" placeholder="Contoh: Eggy Febriano / 123456 / Mgr IT">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pemohon (Jabatan)</label>
                                    <input type="text" name="pemohon" class="form-control" placeholder="Contoh: Eggy Febriano / 123456 / Mgr IT">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Penyetuju (Nama / NIK)</label>
                                    <input type="text" name="penyetuju" class="form-control" placeholder="Contoh: Tommy Firmansyah / 654321 / Ast. Mgr IT">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Penyetuju (Jabatan)</label>
                                    <input type="text" name="pemohon" class="form-control" placeholder="Contoh: Eggy Febriano / 123456 / Mgr IT">
                                </div>
                            </div>


                            <div class="col-md-12">
                                <label>Daftar Barang / Jasa</label>
                                <table class="table table-bordered" id="tabel_items">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Item</th>
                                            <th>Material Number</th>
                                            <th>Material Description</th>
                                            <th>Qty</th>
                                            <th>Unit</th>
                                            <th>Price</th>
                                            <th>Curr.</th>
                                            <th>Keterangan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><input type="text" name="item[]" class="form-control"></td>
                                            <td><input type="text" name="material_number[]" class="form-control"></td>
                                            <td><textarea name="description[]" class="form-control" rows="3"></textarea></td>
                                            <td><input type="number" name="qty[]" class="form-control"></td>
                                            <td><input type="text" name="unit[]" class="form-control"></td>
                                            <td><input type="number" name="price[]" class="form-control"></td>
                                            <td>
                                                <select name="currency[]" class="form-control">
                                                    <option value="IDR">Rupiah</option>
                                                    <option value="USD">USD</option>
                                                </select>
                                            </td>
                                            <td><input type="text" name="note[]" class="form-control"></td>
                                            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">+ Tambah Item</button>
                            </div>


                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" id="btnSaveNonInvestasi" onclick="save_non_investasi()" class="btn btn-info">
                    <i class="fe-save"></i> Simpan
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<script>
    function addItem() {
        let row = `
      <tr>
        <td><input type="text" name="item[]" class="form-control"></td>
        <td><input type="text" name="material_number[]" class="form-control"></td>
        <td><textarea name="description[]" class="form-control" rows="3"></textarea></td>
        <td><input type="number" name="qty[]" class="form-control"></td>
        <td><input type="text" name="unit[]" class="form-control"></td>
        <td><input type="number" name="price[]" class="form-control"></td>
        <td>
          <select name="currency[]" class="form-control">
            <option value="IDR">Rupiah</option>
            <option value="USD">USD</option>
          </select>
        </td>
        <td><input type="text" name="note[]" class="form-control"></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
      </tr>`;
        document.querySelector('#tabel_items tbody').insertAdjacentHTML('beforeend', row);
    }

    function removeRow(btn) {
        btn.closest('tr').remove();
    }
</script>