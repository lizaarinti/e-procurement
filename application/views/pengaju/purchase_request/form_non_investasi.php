<div class="modal fade bs-example-modal-xl" id="modal_form_non_investasi" role="dialog" aria-labelledby="modalNonInvestasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header badge-primary">
                <h4 class="modal-title text-white mt-0" id="modalNonInvestasiLabel">Form PR Non-Investasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body form">
                <form action="#" id="form_non_investasi" class="form-horizontal" method="POST">
                    <div class="form-body">
                        <div class="row">
                            <input type="hidden" name="id_pengajuan_pembelian_non_investasi" class="form-control">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>PR Number</label>
                                    <input type="text" id="pr_number" name="pr_number" class="form-control" placeholder="Loading..." readonly>
                                    <small class="text-muted">PR Number akan digenerate otomatis</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Jenis Pengadaan</label>
                                    <select class="form-control" id="jenis_pengadaan" name="jenis_pengadaan">
                                        <option default>--- Pilih ---</option>
                                        <option value="barang">Barang</option>
                                        <option value="jasa_konsultasi">Jasa Konsultasi</option>
                                        <option value="jasa_kontruksi">Jasa Konstruksi</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Document Date</label>
                                    <input type="date" name="document_date" class="form-control" value="<?php echo date('Y-m-d') ?>" readonly>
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
                                    <label>Recepient</label>
                                    <input type="text" name="recepient" class="form-control" value="PT Bakti Timah Medika" readonly style="background-color: #f8f9fa; cursor: not-allowed;">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Requisitioner</label>
                                    <input type="text" name="requisitioner" class="form-control" value="PT Bakti Timah Medika" readonly style="background-color: #f8f9fa; cursor: not-allowed;">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>No Order</label>
                                    <input type="text" name="no_order" class="form-control" placeholder="">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Order Text</label>
                                    <input type="text" name="order_text" class="form-control" placeholder="">
                                </div>
                            </div>

                            <!-- Field Groups untuk Jenis Pengadaan -->
                            <!-- Fields khusus untuk Barang -->
                            <div class="col-md-12 procurement-fields barang-fields" style="display: none;">
                                <hr>
                                <h5 class="text-primary">Informasi Khusus Pengadaan Barang</h5>
                            </div>
                            <div class="col-md-6 procurement-fields barang-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Spesifikasi Teknis <span class="text-danger">*</span></label>
                                    <textarea name="spesifikasi_teknis" class="form-control" rows="3" placeholder="Jelaskan spesifikasi teknis barang yang dibutuhkan"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields barang-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Garansi <span class="text-danger">*</span></label>
                                    <input type="text" name="garansi" class="form-control" placeholder="Contoh: 1 tahun, 6 bulan, dll">
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields barang-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Metode Pengiriman</label>
                                    <select name="metode_pengiriman" class="form-control">
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="franco">Franco (Diantar ke lokasi)</option>
                                        <option value="loco">Loco (Diambil di tempat penjual)</option>
                                        <option value="fob">FOB (Free on Board)</option>
                                        <option value="cif">CIF (Cost, Insurance & Freight)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields barang-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Syarat Pembayaran</label>
                                    <select name="syarat_pembayaran_barang" class="form-control">
                                        <option value="">-- Pilih Syarat --</option>
                                        <option value="cod">COD (Cash on Delivery)</option>
                                        <option value="cbd">CBD (Cash Before Delivery)</option>
                                        <option value="termin">Termin</option>
                                        <option value="kredit">Kredit</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Fields khusus untuk Jasa Konsultasi -->
                            <div class="col-md-12 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <hr>
                                <h5 class="text-primary">Informasi Khusus Jasa Konsultasi</h5>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Nama Pekerjaan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pekerjaan_konsultasi" class="form-control" placeholder="Masukkan nama pekerjaan konsultasi">
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" name="lokasi_konsultasi" class="form-control" placeholder="Masukkan lokasi pekerjaan">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Lingkup Pekerjaan <span class="text-danger">*</span></label>
                                    <textarea name="lingkup_pekerjaan_konsultasi" class="form-control" rows="4" placeholder="Jelaskan detail lingkup pekerjaan konsultasi"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Estimasi Biaya (RAB) <span class="text-danger">*</span></label>
                                    <input type="number" name="estimasi_biaya_konsultasi" class="form-control" placeholder="Masukkan estimasi biaya dalam Rupiah" min="0">
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Durasi Pekerjaan (dalam hari) <span class="text-danger">*</span></label>
                                    <input type="number" name="durasi_konsultasi" class="form-control" placeholder="Masukkan durasi dalam hari" min="1">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Justifikasi Kebutuhan <span class="text-danger">*</span></label>
                                    <textarea name="justifikasi_kebutuhan_konsultasi" class="form-control" rows="3" placeholder="Jelaskan alasan mengapa jasa konsultasi ini dibutuhkan"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen TOR</label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_tor_konsultasi_ni" name="dokumen_tor_konsultasi" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <label class="custom-file-label" for="dokumen_tor_konsultasi_ni">Pilih file TOR...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, XLS, XLSX</small>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konsultasi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen KAK</label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_kak_konsultasi_ni" name="dokumen_kak_konsultasi" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <label class="custom-file-label" for="dokumen_kak_konsultasi_ni">Pilih file KAK...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, XLS, XLSX</small>
                                </div>
                            </div>

                            <!-- Fields khusus untuk Jasa Konstruksi -->
                            <div class="col-md-12 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <hr>
                                <h5 class="text-primary">Informasi Khusus Jasa Konstruksi</h5>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Nama Pekerjaan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pekerjaan_konstruksi" class="form-control" placeholder="Masukkan nama pekerjaan konstruksi">
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" name="lokasi_konstruksi" class="form-control" placeholder="Masukkan lokasi pekerjaan">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Lingkup Pekerjaan <span class="text-danger">*</span></label>
                                    <textarea name="lingkup_pekerjaan_konstruksi" class="form-control" rows="4" placeholder="Jelaskan detail lingkup pekerjaan konstruksi"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Estimasi Biaya (RAB) <span class="text-danger">*</span></label>
                                    <input type="number" name="estimasi_biaya_konstruksi" class="form-control" placeholder="Masukkan estimasi biaya dalam Rupiah" min="0">
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Durasi Pekerjaan (dalam hari) <span class="text-danger">*</span></label>
                                    <input type="number" name="durasi_konstruksi" class="form-control" placeholder="Masukkan durasi dalam hari" min="1">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Justifikasi Kebutuhan <span class="text-danger">*</span></label>
                                    <textarea name="justifikasi_kebutuhan_konstruksi" class="form-control" rows="3" placeholder="Jelaskan alasan mengapa jasa konstruksi ini dibutuhkan"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen Gambar Teknis</label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_gambar_teknis_konstruksi_ni" name="dokumen_gambar_teknis_konstruksi" accept=".pdf,.doc,.docx,.dwg,.jpg,.jpeg,.png">
                                        <label class="custom-file-label" for="dokumen_gambar_teknis_konstruksi_ni">Pilih file gambar teknis...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, DWG, JPG, PNG</small>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields jasa-konstruksi-fields" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen RAB</label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_rab_konstruksi_ni" name="dokumen_rab_konstruksi" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <label class="custom-file-label" for="dokumen_rab_konstruksi_ni">Pilih file RAB...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, XLS, XLSX</small>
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
                                    <label>Rekanan yang Disarankan</label>
                                    <div id="vendor_list">
                                        <div class="input-group mb-2">
                                            <input type="text" name="nameRekanan[]" class="form-control" placeholder="Vendor 1">
                                            <div class="input-group-append">
                                                <button class="btn btn-danger btn-sm" type="button" onclick="removeRekanan(this)">
                                                    <i class="fe-trash-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-sm mt-2" onclick="addRekanan()">+ Tambah Rekanan</button>
                                </div>
                            </div>



                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pemohon (Nama / NIK)</label>
                                    <select name="pemohon_nama" id="pemohon_nama" class="form-control select2-pemohon" style="width: 100%;" required>
                                        <option value="">-- Pilih Pemohon --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pemohon (Jabatan)</label>
                                    <input type="text" name="jabatan_pemohon" id="jabatan_pemohon" class="form-control" placeholder="Jabatan akan terisi otomatis" readonly style="background-color: #f8f9fa;">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Penyetuju (Nama / NIK)</label>
                                    <select name="penyetuju_nama" id="penyetuju_nama" class="form-control select2-penyetuju" style="width: 100%;" required>
                                        <option value="">-- Pilih Penyetuju --</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Penyetuju (Jabatan)</label>
                                    <input type="text" name="jabatan_penyetuju" id="jabatan_penyetuju" class="form-control" placeholder="Jabatan akan terisi otomatis" readonly style="background-color: #f8f9fa;">
                                </div>
                            </div>


                            <div class="col-md-12 mb-2 barang-only" id="daftar_barang_section">
                                <label>Daftar Barang</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="tabel_items" style="min-width:900px;">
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
                                                <td style="min-width:120px;">
                                                    <select name="currency[]" class="form-control" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">
                                                        <option value="IDR">Rupiah</option>
                                                        <option value="USD">USD</option>
                                                    </select>
                                                </td>
                                                <td><input type="text" name="note[]" class="form-control"></td>
                                                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">Hapus</button></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">+ Tambah Item</button>
                            </div>


                            <div class="col-md-12 berkas_memo">
                                <div class="form-group">
                                    <label for="berkas_memo">Upload Memo<span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" parsley-trigger="change" required id="berkas_memo" name='berkas_memo'>
                                        <label class="custom-file-label" id='berkas_memo_name' for="customFile">Choose file...</label>
                                    </div>
                                    <span class="help-block text-danger"></span>
                                </div>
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
        </div>
    </div>
</div>


<div class="modal fade" id="modal_approval" tabindex="-1" role="dialog" aria-labelledby="approvalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header badge-primary">
                <h5 class="modal-title text-white" id="approvalModalLabel">Proses Approval Pengajuan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Pilih tindakan approval untuk pengajuan ini:</p>
                <input type="hidden" id="id_pengajuan_approval" name="id_pengajuan_approval">
                <select class="form-control" id="approval_status" name="approval_status">
                    <option default>--- Pilih ---</option>
                    <option value="direview">Review</option>
                    <option value="disetujui">Setuju</option>
                    <option value="ditolak">Tolak</option>
                </select>
                <br>
                <label for="catatan_approval">Catatan:</label>
                <textarea class="form-control" rows="5" id="catatan_approval"></textarea>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-info waves-effect waves-light" onclick="submit_approval_status()">
                    Submit
                </button>
                <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>