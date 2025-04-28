<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="row mb-4">
        <div class="col-md-12">
            <h4 class="page-title">Purchase Request</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Purchase Request</a></li>
                <li class="breadcrumb-item active">Tambah Form</li>
            </ol>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card">
        <div class="card-body">
            <form action="<?= site_url('purchase_request/save') ?>" method="POST" enctype="multipart/form-data" id="form_pr">

                <div class="row">
                    <!-- Lokasi -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Lokasi<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="lokasi" placeholder="Lokasi" required>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Alamat<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="alamat" placeholder="Alamat" required>
                        </div>
                    </div>

                    <!-- Tanggal Pengiriman -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Pengiriman<span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_pengiriman" required>
                        </div>
                    </div>

                    <!-- Nomor Order -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Order<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nomor_order" placeholder="Nomor Order" required>
                        </div>
                    </div>

                    <!-- Pesan Order -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Pesan Order<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="pesan_order" placeholder="Pesan Order" required>
                        </div>
                    </div>

                    <!-- Nomor Purchase Request -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nomor Purchase Request<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nomor_pr" placeholder="Nomor PR" required>
                        </div>
                    </div>

                    <!-- Tanggal Dokumen -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Tanggal Dokumen<span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="tanggal_dokumen" required>
                        </div>
                    </div>

                    <!-- Penerima -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Penerima<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="penerima" placeholder="Penerima" required>
                        </div>
                    </div>

                    <!-- Pengaju -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Pengaju<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="pengaju" placeholder="Pengaju" required>
                        </div>
                    </div>

                    <!-- Diminta Oleh -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Diminta Oleh (Nama/NIK)<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="diminta_nama" placeholder="Nama/NIK" required>
                        </div>
                    </div>

                    <!-- Diminta Oleh (Jabatan) -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Diminta Oleh (Jabatan)<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="diminta_jabatan" placeholder="Jabatan" required>
                        </div>
                    </div>

                    <!-- Disetujui Oleh (Nama/NIK) -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Disetujui Oleh (Nama/NIK)<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="disetujui_nama" placeholder="Nama/NIK" required>
                        </div>
                    </div>

                    <!-- Disetujui Oleh (Jabatan) -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Disetujui Oleh (Jabatan)<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="disetujui_jabatan" placeholder="Jabatan" required>
                        </div>
                    </div>

                    <!-- Rekanan yang Disarankan -->
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Rekanan yang Disarankan</label>
                            <input type="text" class="form-control" name="rekanan_diusulkan" placeholder="Ketik disini...">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group"></div> <!-- Kosong supaya grid rata -->
                    </div>

                </div>

                <!-- Material Section -->
                <hr>
                <h5>Daftar Material</h5>
                <div id="material-section">
                    <div class="row material-item">

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nomor Material<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="nomor_material[]" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Deskripsi Material<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="deskripsi_material[]" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Jumlah<span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="jumlah[]" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Unit<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="unit[]" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Harga<span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="harga[]" required>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Mata Uang<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="mata_uang[]" value="Rupiah" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Keterangan<span class="text-danger">*</span></label>
                                <textarea class="form-control" name="keterangan[]" rows="2" required></textarea>
                            </div>
                        </div>

                        <div class="col-md-12 text-right">
                            <button type="button" class="btn btn-danger btn-sm remove-material">Hapus</button>
                        </div>

                    </div>
                </div>

                <div class="form-group mt-3">
                    <button type="button" class="btn btn-outline-primary" id="add-material">+ Tambah</button>
                </div>

                <!-- Submit Buttons -->
                <div class="form-group mt-4 text-right">
                    <a href="<?= site_url('purchase_request') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Ajukan</button>
                </div>

            </form>
        </div>
    </div>

</div>
<!-- End Page Content -->

<!-- Material Clone Template (Hidden) -->
<div id="material-template" style="display: none;">
    <div class="row material-item">
        <!-- isinya sama kayak atas -->
    </div>
</div>

<!-- Script untuk tambah/hapus material -->
<script>
    $(document).ready(function() {
        $('#add-material').click(function() {
            var html = $('.material-item:first').clone();
            html.find('input, textarea').val('');
            $('#material-section').append(html);
        });

        $(document).on('click', '.remove-material', function() {
            if ($('.material-item').length > 1) {
                $(this).closest('.material-item').remove();
            }
        });
    });
</script>