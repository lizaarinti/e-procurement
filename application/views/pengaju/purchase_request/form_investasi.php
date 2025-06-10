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

<div class="modal fade bs-example-modal-xl" id="modal_form_keekonomian" tabindex="-1" role="dialog" aria-labelledby="modalKeekonomian" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header badge-info">
                <h5 class="modal-title" id="modalKeekonomian">Proses Approval Keekonomian</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body form">
                <form action="#" id="form_keekonomian" class="form-horizontal" method="POST">
                <div class="row">
                        <input type="hidden" name="id_pengajuan_pembelian_investasi" id="id_pengajuan_pembelian_investasi" class="form-control" placeholder="Masukkan PR Number" required>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="npv">NPV</label>
                                <input type="text" name="npv" id="npv" class="form-control" placeholder="Masukkan  NPV" required>
                            </div>
                        </div>
                        <div class="col-md-6">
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
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="pi">PI</label>
                                <input type="text" name="pi" id="pi" class="form-control" placeholder="Masukkan  PI" required>
                            </div>
                        </div>
                        <div class="col-md-12 file_fs">
                            <div class="form-group">
                                <label for="file_fs">Upload FS<span class="text-danger">*</span></label>
                                <div class='custom-file'>
                                    <input type="file" class="custom-file-input" parsley-trigger="change" required id="file_fs" name="file_fs">
                                    <label class="custom-file-label" id="file_fs_name" for="file_fs">Choose file FS...</label>
                                </div>
                                <span class="help-block text-danger"></span>
                            </div>
                        </div>
                        <div class="col-md-12 file_pr">
                            <div class="form-group">
                                <label for="file_pr">Upload PR<span class="text-danger">*</span></label>
                                <div class='custom-file'>
                                    <input type="file" class="custom-file-input" parsley-trigger="change" required id="file_pr" name="file_pr">
                                    <label class="custom-file-label" id="file_pr_name" for="file_pr">Choose file PR...</label>
                                </div>
                                <span class="help-block text-danger"></span>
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
            </div>
            <div class="modal-footer">

                <button type="button" id="submit_keekonomian_status" class="btn btn-info waves-effect waves-light" onclick="submit_keekonomian_status()">
                    Submit
                </button>
                <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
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
                    <div class="card-body">
                        <ul class="nav nav-tabs nav-bordered nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="home-tab-b2" data-toggle="tab" href="#home-b2" role="tab" aria-controls="home-b2" aria-selected="false">
                                    <span class="d-block d-sm-none"><i class="fa fa-home"></i></span>
                                    <span class="d-none d-sm-block">Teks</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="profile-tab-b2" data-toggle="tab" href="#profile-b2" role="tab" aria-controls="profile-b2" aria-selected="true">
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
                            <div class="tab-pane show active" id="home-b2" role="tabpanel" aria-labelledby="home-tab-b2">
                                <input type="text" class="form-control" id="inputTtdTeks" name="inputTtdTeks" placeholder="Tulis tanda tangan...">
                                <div class="mt-3">
                                    <label>Pratinjau</label>
                                    <div class="border p-3" style="font-family: 'Great Vibes', cursive; font-size: 32px;" id="previewTeks">
                                        <!-- hasil preview -->
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane" id="profile-b2" role="tabpanel" aria-labelledby="profile-tab-b2">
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

                <button type="button" class="btn btn-info waves-effect waves-light" onclick="submit_signature_form()">
                    Submit
                </button>
                <button type="button" class="btn btn-secondary waves-effect waves-light" data-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>
