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
                            <!-- Baris 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="pr_number1">PR Number</label>
                                    <input type="text" name="pr_number" id="pr_number1" class="form-control" placeholder="Masukkan PR Number" required>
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

                            <!-- Baris 2 -->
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

                            <!-- Baris 3 -->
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

                            <!-- Baris 4 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="investasi">Investasi</label>
                                    <input type="text" name="investasi" id="investasi" class="form-control" placeholder="Masukkan Investasi" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nilai_investasi">Nilai Investasi sebelum Pajak (Rp)</label>
                                    <input type="number" name="nilai_investasi" id="nilai_investasi" class="form-control" placeholder="Masukkan Nilai Investasi" required>
                                </div>
                            </div>

                            <!-- Baris 5 -->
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

                            <!-- Baris 6 -->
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

                            <!-- Baris 7 -->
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
                                        <!-- Opsi di-load dinamis via AJAX -->
                                    </select>
                                </div>
                            </div>

                            <!-- Baris 8 -->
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

                            <!-- Baris 9 -->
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

                            <!-- Baris 10 -->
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

                            <!-- Baris 11 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun_anggaran">Tahun Anggaran</label>
                                    <input type="number" name="tahun_anggaran" id="tahun_anggaran" class="form-control" placeholder="Masukkan Tahun Anggaran" required>
                                </div>
                            </div>

                            <!-- Baris 12 -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="wilayah_operasi">Wilayah Operasi Unit Bisnis</label>
                                    <input type="text" name="wilayah_operasi" id="wilayah_operasi" class="form-control" placeholder="Masukkan Wilayah Operasi" required>
                                </div>
                            </div>

                            <!-- Baris 13 -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="justifikasi">Justifikasi Usulan Investasi</label>
                                    <textarea name="justifikasi" id="justifikasi" class="form-control" rows="5" placeholder="Masukkan Justifikasi" required></textarea>
                                </div>
                            </div>

                            <!-- Baris 14 -->
                            <div class="col-md-12 berkas_memo">
                                <div class="form-group">
                                    <label for="berkas_fsnbd">Upload Fili FS NBD<span class="text-danger">*</span></label>
                                    <div class='custom-file'>
                                        <input type="file" class="custom-file-input" parsley-trigger="change" required id="berkas_fsnbd" name="berkas_fsnbd">
                                        <label class="custom-file-label" id="berkas_FSNBD" for="customFile">Choose file...</label>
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