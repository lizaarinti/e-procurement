<div class="modal fade bs-example-modal-xl" id="modal_form_investasi" role="dialog" aria-labelledby="modalInvestasiLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header badge-primary">
                <h4 class="modal-title mt-0" id="modalInvestasiLabel">Form Investasi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body form">
                <form action="#" id="form_investasi" class="form-horizontal" method="POST">
                    <div class="form-body">
                        <div class="row">

                            <input type="hidden" name="id_pengajuan_pembelian_investasi" id="id_pengajuan_pembelian_investasi" class="form-control" placeholder="Masukkan PR Number" required>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pr_number1">PR Number</label>
                                    <input type="text" name="pr_number" id="pr_number1" class="form-control" placeholder="Loading..." readonly>
                                    <small class="text-muted">PR Number akan digenerate otomatis</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis_pengadaan1">Jenis Pengadaan</label>
                                    <select class="form-control" id="jenis_pengadaan1" name="jenis_pengadaan" required>
                                        <option value="">--- Pilih ---</option>
                                        <option value="barang">Barang</option>
                                        <option value="jasa_konsultasi">Jasa Konsultasi</option>
                                        <option value="jasa_kontruksi">Jasa Konstruksi</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="perusahaan">Perusahaan</label>
                                    <input type="text" name="perusahaan" id="perusahaan" class="form-control" placeholder="Masukkan Perusahaan" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unit_bisnis">Unit Bisnis</label>
                                    <input type="text" name="unit_bisnis" id="unit_bisnis" class="form-control" placeholder="Masukkan Unit Bisnis" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="direktur">Direktur</label>
                                    <input type="text" name="direktur" id="direktur" class="form-control" placeholder="Masukkan Direktur" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nik">NIK</label>
                                    <input type="text" name="nik" id="nik" class="form-control" placeholder="Masukkan NIK" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="investasi">Nama Investasi</label>
                                    <input type="text" name="investasi" id="investasi" class="form-control" placeholder="Masukkan Investasi" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nilai_investasi">Nilai Investasi sebelum Pajak (Rp)</label>
                                    <input type="number" name="nilai_investasi" id="nilai_investasi" class="form-control" placeholder="Masukkan Nilai Investasi" required>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="pajak">Pajak (%)</label>
                                    <input type="number" name="pajak" id="pajak" class="form-control" placeholder="Masukkan Pajak" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="equity">Equity (Sumber Pendanaan) (%)</label>
                                    <input type="number" name="equity" id="equity" class="form-control" placeholder="Masukkan Equity" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="kurs">Kurs Nilai Tukar (Rp)</label>
                                    <input type="number" name="kurs" id="kurs" class="form-control" placeholder="Masukkan Kurs Nilai Tukar" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="interest_rate">Interest Rate (Tingkat Bunga %)</label>
                                    <input type="number" step="0.01" name="interest_rate" id="interest_rate" class="form-control" placeholder="Masukkan Interest Rate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="usia_ekonomis">Usia Ekonomis Investasi (Tahun)</label>
                                    <input type="number" name="usia_ekonomis" id="usia_ekonomis" class="form-control" placeholder="Masukkan Usia Ekonomis" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_tax">Company Tax (%)</label>
                                    <input type="number" name="company_tax" id="company_tax" class="form-control" placeholder="Masukkan Company Tax" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="klasifikasi">Klasifikasi</label>
                                    <select name="klasifikasi" id="klasifikasi" class="form-control" required>
                                        <option value="">-- Pilih Klasifikasi --</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sifat">Sifat</label>
                                    <select name="sifat" id="sifat" class="form-control" required>
                                        <option value="">-- Pilih Sifat --</option>
                                        <option value="1">Mandatory</option>
                                        <option value="2">Penggantian</option>
                                        <option value="3">Penambahan</option>
                                        <option value="4">Pengembangan Layanan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jumlah_unit">Jumlah Unit / Set</label>
                                    <input type="number" name="jumlah_unit" id="jumlah_unit" class="form-control" placeholder="Masukkan Jumlah Unit" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="waktu_pengerjaan">Waktu Pengerjaan</label>
                                    <input type="text" name="waktu_pengerjaan" id="waktu_pengerjaan" class="form-control" placeholder="Masukkan Waktu Pengerjaan" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="bagian">Bagian</label>
                                    <input type="text" name="bagian" id="bagian" class="form-control" placeholder="Masukkan Bagian" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="unit_layanan">Unit Layanan</label>
                                    <input type="text" name="unit_layanan" id="unit_layanan" class="form-control" placeholder="Masukkan Unit Layanan" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mata_anggaran">Mata Anggaran</label>
                                    <input type="text" name="mata_anggaran" id="mata_anggaran" class="form-control" placeholder="Masukkan Mata Anggaran" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun_anggaran">Tahun Anggaran</label>
                                    <input type="number" name="tahun_anggaran" id="tahun_anggaran" class="form-control" placeholder="Masukkan Tahun Anggaran" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="wilayah_operasi">Wilayah Operasi Unit Bisnis</label>
                                    <input type="text" name="wilayah_operasi" id="wilayah_operasi" class="form-control" placeholder="Masukkan Wilayah Operasi" required>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="justifikasi">Justifikasi Usulan Investasi</label>
                                    <textarea name="justifikasi" id="justifikasi" class="form-control" rows="5" placeholder="Masukkan Justifikasi" required></textarea>
                                </div>
                            </div>

                            <!-- Field Groups untuk Jenis Pengadaan -->

                            <!-- Fields khusus untuk Jasa Konsultasi -->
                            <div class="col-md-12 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <hr>
                                <h5 class="text-primary">Informasi Khusus Jasa Konsultasi</h5>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Nama Pekerjaan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pekerjaan_konsultasi" class="form-control" placeholder="Masukkan nama pekerjaan konsultasi">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" name="lokasi_konsultasi" class="form-control" placeholder="Lokasi pelaksanaan pekerjaan konsultasi">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Lingkup Pekerjaan <span class="text-danger">*</span></label>
                                    <textarea name="lingkup_pekerjaan_konsultasi" class="form-control" rows="4" placeholder="Jelaskan detail lingkup pekerjaan konsultasi"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Estimasi Biaya (RAB) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" name="estimasi_biaya_konsultasi" class="form-control" placeholder="0">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Durasi Pekerjaan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="durasi_konsultasi" class="form-control" placeholder="Durasi">
                                        <div class="input-group-append">
                                            <select name="satuan_durasi_konsultasi" class="form-control">
                                                <option value="hari">Hari</option>
                                                <option value="minggu">Minggu</option>
                                                <option value="bulan">Bulan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Justifikasi Kebutuhan <span class="text-danger">*</span></label>
                                    <textarea name="justifikasi_kebutuhan_konsultasi" class="form-control" rows="4" placeholder="Jelaskan justifikasi mengapa pekerjaan konsultasi ini dibutuhkan"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen TOR <span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_tor_konsultasi" name="dokumen_tor_konsultasi" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <label class="custom-file-label" for="dokumen_tor_konsultasi">Pilih file TOR...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, XLS, XLSX</small>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konsultasi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen KAK <span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_kak_konsultasi" name="dokumen_kak_konsultasi" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <label class="custom-file-label" for="dokumen_kak_konsultasi">Pilih file KAK...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, XLS, XLSX</small>
                                </div>
                            </div>

                            <!-- Fields khusus untuk Jasa Konstruksi -->
                            <div class="col-md-12 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <hr>
                                <h5 class="text-primary">Informasi Khusus Jasa Konstruksi</h5>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Nama Pekerjaan <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_pekerjaan_konstruksi" class="form-control" placeholder="Masukkan nama pekerjaan konstruksi">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Lokasi <span class="text-danger">*</span></label>
                                    <input type="text" name="lokasi_konstruksi" class="form-control" placeholder="Lokasi pelaksanaan pekerjaan konstruksi">
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Lingkup Pekerjaan <span class="text-danger">*</span></label>
                                    <textarea name="lingkup_pekerjaan_konstruksi" class="form-control" rows="4" placeholder="Jelaskan detail lingkup pekerjaan konstruksi"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Estimasi Biaya (RAB) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" name="estimasi_biaya_konstruksi" class="form-control" placeholder="0">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Durasi Pekerjaan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" name="durasi_konstruksi" class="form-control" placeholder="Durasi">
                                        <div class="input-group-append">
                                            <select name="satuan_durasi_konstruksi" class="form-control">
                                                <option value="hari">Hari</option>
                                                <option value="minggu">Minggu</option>
                                                <option value="bulan">Bulan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Justifikasi Kebutuhan <span class="text-danger">*</span></label>
                                    <textarea name="justifikasi_kebutuhan_konstruksi" class="form-control" rows="4" placeholder="Jelaskan justifikasi mengapa pekerjaan konstruksi ini dibutuhkan"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen Gambar Teknis <span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_gambar_teknis_konstruksi" name="dokumen_gambar_teknis_konstruksi" accept=".pdf,.doc,.docx,.dwg,.jpg,.jpeg,.png">
                                        <label class="custom-file-label" for="dokumen_gambar_teknis_konstruksi">Pilih file gambar teknis...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, DWG, JPG, PNG</small>
                                </div>
                            </div>
                            <div class="col-md-6 procurement-fields-investasi jasa-konstruksi-fields-investasi" style="display: none;">
                                <div class="form-group">
                                    <label>Dokumen RAB <span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" id="dokumen_rab_konstruksi" name="dokumen_rab_konstruksi" accept=".pdf,.doc,.docx,.xls,.xlsx">
                                        <label class="custom-file-label" for="dokumen_rab_konstruksi">Pilih file RAB...</label>
                                    </div>
                                    <small class="text-muted">Format file: PDF, DOC, DOCX, XLS, XLSX</small>
                                </div>
                            </div>

                            <div class="col-md-12 file_fsnbd">
                                <div class="form-group">
                                    <label for="file_fsnbd">Upload Fili FS NBD<span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" parsley-trigger="change" required id="file_fsnbd" name="file_fsnbd">
                                        <label class="custom-file-label" id="file_fsnbd_name" for="customFile">Choose file...</label>
                                    </div>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" id="btnSaveInvestasi" onclick="save_investasi()" class="btn btn-primary">
                    <i class="fe-save"></i> Save
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
            </div>

        </div>
    </div>
</div>


<!-- <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="modalKeekonomian" style="display: block; padding-right: 15px;" aria-modal="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title mt-0" id="myLargeModalLabel">Large modal</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                ...
            </div>
        </div>
    </div>
</div> -->


<!-- CSS untuk validasi keekonomian -->
<style>
.form-control.is-invalid {
    border-color: #dc3545;
}

.form-control.is-valid {
    border-color: #28a745;
}

.custom-file-input.is-invalid ~ .custom-file-label {
    border-color: #dc3545;
}

.custom-file-input.is-valid ~ .custom-file-label {
    border-color: #28a745;
}

#submit_keekonomian_status:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<div class="modal fade bs-example-modal-xl" id="modal_form_keekonomian" tabindex="-1" role="dialog" aria-labelledby="modalKeekonomian" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header badge-primary">
                <h5 class="modal-title text-white" id="modalKeekonomian">Proses Approval Keekonomian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body form">
                <div class="form-body">
                    <form action="#" id="form_keekonomian" method="POST">
                        <div class="row">
                            <div class="col-md-6" style="display: none;">
                                <input type="hidden" name="id_pengajuan_pembelian_investasi" id="id_pengajuan_pembelian_investasi" class="form-control" placeholder="Masukkan PR Number" required>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="npv">NPV</label>
                                    <input type="text" name="npv" id="npv" class="form-control" placeholder="Masukkan  NPV" required>
                                </div>

                                <div class="form-group">
                                    <label for="irr">IRR</label>
                                    <input type="text" name="irr" id="irr" class="form-control" placeholder="Masukkan  IRR" required>
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pp">PP</label>
                                    <input type="text" name="pp" id="pp" class="form-control" placeholder="Masukkan  PP" required>
                                </div>

                                <div class="form-group">
                                    <label for="pi">PI</label>
                                    <input type="text" name="pi" id="pi" class="form-control" placeholder="Masukkan  PI" required>
                                </div>
                            </div>
                            <div class="col-md-12 file_spesifikasi">
                                <div class="form-group">
                                    <label for="file_spesifikasi">Upload Spesifikasi<span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" parsley-trigger="change" required id="file_spesifikasi" name="file_spesifikasi">
                                        <label class="custom-file-label" id="file_spesifikasi_name" for="customFile">Choose file Spesifikasi...</label>
                                    </div>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                            <div class="col-md-12 file_additional">
                                <div class="form-group">
                                    <label for="file_additional">Upload Additional<span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" parsley-trigger="change" required id="file_additional" name="file_additional">
                                        <label class="custom-file-label" id="file_additional_name" for="customFile">Choose file Additional...</label>
                                    </div>
                                    <span class="help-block text-danger"></span>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="row">
                        <div class="col-md-12">
                            <div id="add_pr_investasi" class="card collapse">
                                <div class="card-header bg-primary">
                                    <h4 class="card-title text-white mb-0">Tambah</h4>
                                </div>
                                <div class="card-body">
                                    <form action="#" id="form_investasi_pr" method="POST">
                                        <div class="row">
                                            <input type="hidden" name="id_pengajuan_pembelian_non_investasi" class="form-control">
                                            <input type="hidden" name="id_pengajuan_pembelian_investasi_keekonomian" class="form-control">

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>PR Number</label>
                                                    <input type="text" name="pr_number" class="form-control" placeholder="PR Number" readonly style="background-color: #f8f9fa; cursor: not-allowed;">
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Jenis Pengadaan</label>
                                                    <select class="form-control" id="jenis_pengadaan_display" disabled style="background-color: #f8f9fa; cursor: not-allowed;">
                                                        <option default>--- Pilih ---</option>
                                                        <option value="barang">Barang</option>
                                                        <option value="jasa_konsultasi">Jasa Konsultasi</option>
                                                        <option value="jasa_kontruksi">Jasa Konstruksi</option>
                                                    </select>
                                                    <input type="hidden" name="jenis_pengadaan" id="jenis_pengadaan_hidden">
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
                                                    <div id="vendor_list_investasi">
                                                        <div class="input-group">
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
                                                    <select name="pemohon_nama" id="pemohon_nama_investasi" class="form-control select2-pemohon-investasi" style="width: 100%;" required>
                                                        <option value="">-- Pilih Pemohon --</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Pemohon (Jabatan)</label>
                                                    <input type="text" name="jabatan_pemohon" id="jabatan_pemohon_investasi" class="form-control" placeholder="Jabatan akan terisi otomatis" readonly style="background-color: #f8f9fa;">
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Penyetuju (Nama / NIK)</label>
                                                    <select name="penyetuju_nama" id="penyetuju_nama_investasi" class="form-control select2-penyetuju-investasi" style="width: 100%;" required>
                                                        <option value="">-- Pilih Penyetuju --</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Penyetuju (Jabatan)</label>
                                                    <input type="text" name="jabatan_penyetuju" id="jabatan_penyetuju_investasi" class="form-control" placeholder="Jabatan akan terisi otomatis" readonly style="background-color: #f8f9fa;">
                                                </div>
                                            </div>


                                            <div class="col-md-12 mb-2 barang-only-investasi" id="daftar_barang_section_investasi">
                                                <label>Daftar Barang</label>
                                                <div class="table-responsive">
                                                    <table class="table table-bordered" id="tabel_items_investasi" style="min-width:900px;">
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
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer border-primary pb-2">
                                    <button type="button" id="btnSateInvestasiPR" name='btnSateInvestasiPR' onclick="simpan_data_form_investasi_pr()" class="btn btn-primary"><i class="fe-save"></i>Simpan</button>
                                    <button type="button" name="btnCancelPRInvestment" id="btnCancelPRInvestment" class="btn btn-danger" onclick="cancel_input_pr_investment()">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card card-border">
                                <div class="card-header text-right border-primary pb-0">
                                    <button type="button" data-toggle="collapse" onclick="add_pr_investasi()" class="btn btn-sm btn-primary barang-only-investasi"><i class="fe-plus"> </i> Tambah</button>
                                </div>
                                <div class="card-body table-responsive barang-only-investasi">
                                    <table class="table table-striped table-bordered dt-responsive nowrap" id="list_pr_investasi">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Aksi</th>
                                                <th>Detail</th>
                                                <th>Status</th>
                                                <th>Lokasi</th>
                                                <th>Alamat</th>
                                                <th>Tanggal Pengiriman</th>
                                                <th>No Order</th>
                                                <th>Order Text</th>
                                                <th>PR Number</th>
                                                <th>Document Date</th>
                                                <th>Recepient</th>
                                                <th>Requisitioner</th>
                                                <th>Pemohon</th>
                                                <th>Jabatan Pemohon</th>
                                                <th>Penyetuju</th>
                                                <th>Jabatan Penyetuju</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="submit_keekonomian_status" class="btn btn-info" onclick="submit_keekonomian_status()" disabled>
                    Submit
                </button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal_signature" tabindex="-1" role="dialog" aria-labelledby="approvalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header badge-info">
                <h5 class="modal-title" id="approvalModalLabel">Proses Tanda Tangan Pengajuan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST" class="form-horizontal" id="form_signature">
                    <input type="hidden" id="id_pengajuan_ttd" name="id_pengajuan_ttd">
                    <input type="hidden" name="signature_type" id="signature_type" >
                    <input type="hidden" name="signature_target" id="signature_target" value="excel">
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-bordered nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="profile-tab-b2" data-toggle="tab" href="#profile-b2" role="tab" aria-controls="profile-b2" aria-selected="true">
                                    <span class="d-block d-sm-none"><i class="fa fa-user"></i></span>
                                    <span class="d-none d-sm-block">Goresan</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="message-tab-b2" data-toggle="tab" href="#message-b2" role="tab" aria-controls="message-b2" aria-selected="false">
                                    <span class="d-block d-sm-none"><i class="fa fa-envelope-o"></i></span>
                                    <span class="d-none d-sm-block">Gambar</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane show active" id="profile-b2" role="tabpanel" aria-labelledby="profile-tab-b2">
                                <canvas id="canvasTtd" width="420" height="150" style="border:1px solid #ccc;"></canvas>
                                <button class="btn btn-sm btn-warning mt-2" id="clearCanvas">Hapus</button>
                            </div>
                            <div class="tab-pane" id="message-b2" role="tabpanel" aria-labelledby="message-tab-b2">
                                <label for="file_tanda_tangan">Upload Tanda Tangan<span class="text-danger">*</span></label>
                                <div class='custom-file'>
                                    <input type="file" class="custom-file-input" parsley-trigger="change" required id="file_tanda_tangan" name='file_tanda_tangan'>
                                    <label class="custom-file-label" id='file_tanda_tangan_name' for="customFile">Choose file...</label>
                                </div>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">

                <button type="button" class="btn btn-info waves-effect waves-light" id="submit_signature_form" onclick="submit_signature_form()">
                    Submit
                </button>
                <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modal_approval_direktur" tabindex="-1" role="dialog" aria-labelledby="approvalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header badge-primary">
                <h5 class="modal-title text-white" id="approvalModalLabel">Proses Approval Direktur</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" id="form_approval_direktur" enctype="multipart/form-data">
                    <div class="row">
                        <input type="hidden" name="id_pengajuan_pembelian_investasi">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="approval_status_direktur">Pilih tindakan pelimpahan untuk pengajuan ini:</label>
                                <select class="form-control" id="approval_status_direktur" name="approval_status_direktur" onchange="handleApprovalChange()">
                                    <option value="">--- Pilih ---</option>
                                    <option value="disetujui">Setuju</option>
                                    <option value="ditolak">Tolak</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12" id="section_pelimpahan" style="display: none;">
                            <div class="form-group">
                                <label for="pelimpahan">Pilih pelimpahan ke:</label>
                                <select class="form-control" id="pelimpahan" name="pelimpahan" onchange="handlePelimpahanChange()">
                                    <option value="">--- Pilih ---</option>
                                    <option value="unit">Unit</option>
                                    <option value="korporat">Korporat</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12" id="section_upload_file" style="display: none;">
                            <div class="form-group">
                                <label for="file_pelimpahan">Upload File Pelimpahan:</label>
                                <input type="file" class="form-control" id="file_pelimpahan" name="file_pelimpahan">
                            </div>
                        </div>
                        <div class="col-sm-12" id="section_catatan" style="display: none;">
                            <div class="form-group">
                                <label for="catatan_approval">Alasan Penolakan:</label> 
                                <textarea class="form-control" rows="5" id="catatan_approval" name="catatan_approval"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info waves-effect waves-light" onclick="submit_approval_status_direktur()">
                    Submit
                </button>
                <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>