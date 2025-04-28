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

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama_item">Nama Item<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_item" name="nama_item" placeholder="Ketik disini..." required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="klasifikasi">Klasifikasi<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="klasifikasi" name="klasifikasi" placeholder="Ketik disini..." required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="sifat">Sifat<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="sifat" name="sifat" placeholder="Ketik disini..." required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nilai">Nilai<span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="nilai" name="nilai" placeholder="Ketik disini..." required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="lokasi">Lokasi<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Ketik disini..." required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="unit_usaha">Unit Usaha<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="unit_usaha" name="unit_usaha" placeholder="Ketik disini..." required>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="justifikasi">Justifikasi<span class="text-danger">*</span></label>
                            <textarea class="form-control" id="justifikasi" name="justifikasi" rows="3" placeholder="Ketik disini..." required></textarea>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="fs_nbd">Upload Excel FS NBD<span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="fs_nbd" name="fs_nbd" accept=".xls,.xlsx" required>
                                <label class="custom-file-label" for="fs_nbd">Seret file ke sini atau klik untuk mengunggah</label>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="form-group mt-4 text-right">
                    <a href="<?= site_url('purchase_request') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Ajukan</button>
                </div>

            </form>
        </div>
    </div>

</div>
<!-- End Page Content -->