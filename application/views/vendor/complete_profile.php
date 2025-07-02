<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Lengkapi Profile Vendor - E-Procurement</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="E-Procurement System" name="description" />
    <meta content="BTM" name="author" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url('templates/assets/images/favicon.ico') ?>">

    <!-- Bootstrap Css -->
    <link href="<?= base_url('templates/assets/css/bootstrap.min.css') ?>" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url('templates/assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url('templates/assets/css/app.min.css') ?>" id="app-style" rel="stylesheet" type="text/css" />
</head>

<body>
    <div class="account-pages">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-8">
                    <div class="card overflow-hidden">
                        <div class="bg-primary bg-soft">
                            <div class="row">
                                <div class="col-7">
                                    <div class="text-primary p-4">
                                        <h5 class="text-primary">Lengkapi Profile Vendor</h5>
                                        <p>Silakan lengkapi informasi vendor Anda untuk mengakses dashboard.</p>
                                    </div>
                                </div>
                                <div class="col-5 align-self-end">
                                    <img src="<?= base_url('templates/assets/images/profile-img.png') ?>" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0"> 
                            <div class="auth-logo">
                                <a href="<?= base_url() ?>" class="auth-logo-light">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <span class="avatar-title rounded-circle bg-light">
                                            <img src="<?= base_url('templates/assets/images/logo-light.svg') ?>" alt="" class="rounded-circle" height="34">
                                        </span>
                                    </div>
                                </a>

                                <a href="<?= base_url() ?>" class="auth-logo-dark">
                                    <div class="avatar-md profile-user-wid mb-4">
                                        <span class="avatar-title rounded-circle bg-light">
                                            <img src="<?= base_url('templates/assets/images/logo.svg') ?>" alt="" class="rounded-circle" height="34">
                                        </span>
                                    </div>
                                </a>
                            </div>
                            <div class="p-2">
                                <!-- Flash Message -->
                                <?php if ($this->session->flashdata('message')): ?>
                                    <?= $this->session->flashdata('message') ?>
                                <?php endif; ?>

                                <form class="needs-validation" method="POST" action="<?= base_url('vendors/process_registration') ?>" enctype="multipart/form-data" novalidate>
                                    <input type="hidden" name="user_id" value="<?= isset($user_id) ? $user_id : '' ?>">
                                    
                                    <div class="mb-3">
                                        <label for="company_name" class="form-label">Nama Perusahaan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Masukkan nama perusahaan" required>
                                        <div class="invalid-feedback">
                                            Silakan masukkan nama perusahaan
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="contact_person" class="form-label">Contact Person <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="contact_person" name="contact_person" placeholder="Masukkan nama contact person" required>
                                        <div class="invalid-feedback">
                                            Silakan masukkan contact person
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan email" required>
                                                <div class="invalid-feedback">
                                                    Silakan masukkan email yang valid
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="phone" name="phone" placeholder="Masukkan nomor telepon" required>
                                                <div class="invalid-feedback">
                                                    Silakan masukkan nomor telepon
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                                        <div class="invalid-feedback">
                                            Silakan masukkan alamat
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="business_category" class="form-label">Kategori Bisnis <span class="text-danger">*</span></label>
                                        <select class="form-select" id="business_category" name="business_category" required>
                                            <option value="">Pilih kategori bisnis</option>
                                            <option value="barang">Pengadaan Barang</option>
                                            <option value="jasa_konsultasi">Jasa Konsultasi</option>
                                            <option value="jasa_kontruksi">Jasa Konstruksi</option>
                                        </select>
                                        <div class="invalid-feedback">
                                            Silakan pilih kategori bisnis
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="business_license" class="form-label">No. Izin Usaha</label>
                                        <input type="text" class="form-control" id="business_license" name="business_license" placeholder="Masukkan nomor izin usaha">
                                    </div>

                                    <div class="mb-3">
                                        <label for="npwp" class="form-label">NPWP</label>
                                        <input type="text" class="form-control" id="npwp" name="npwp" placeholder="Masukkan NPWP">
                                    </div>

                                    <!-- Document Upload Section -->
                                    <div class="mb-3">
                                        <h6 class="text-primary">Upload Dokumen Pendukung</h6>
                                        <small class="text-muted">File yang didukung: PDF, JPG, PNG (Maksimal 5MB)</small>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="file_akta" class="form-label">Akta Pendirian</label>
                                                <input type="file" class="form-control" id="file_akta" name="file_akta" accept=".pdf,.jpg,.jpeg,.png">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="file_npwp" class="form-label">File NPWP</label>
                                                <input type="file" class="form-control" id="file_npwp" name="file_npwp" accept=".pdf,.jpg,.jpeg,.png">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="file_siup" class="form-label">SIUP</label>
                                                <input type="file" class="form-control" id="file_siup" name="file_siup" accept=".pdf,.jpg,.jpeg,.png">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="file_portfolio" class="form-label">Portfolio/Company Profile</label>
                                                <input type="file" class="form-control" id="file_portfolio" name="file_portfolio" accept=".pdf,.jpg,.jpeg,.png">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                                            <label class="form-check-label" for="agree_terms">
                                                Saya setuju dengan <a href="#" class="text-primary">syarat dan ketentuan</a> yang berlaku <span class="text-danger">*</span>
                                            </label>
                                            <div class="invalid-feedback">
                                                Anda harus menyetujui syarat dan ketentuan
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 d-grid">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit">Simpan Profile</button>
                                    </div>

                                    <div class="mt-4 text-center">
                                        <a href="<?= base_url('auth/logout') ?>" class="text-muted"><i class="mdi mdi-lock me-1"></i> Kembali ke Login</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 text-center">
                        <div>
                            <p>© <script>document.write(new Date().getFullYear())</script> E-Procurement BTM. Dibuat dengan <i class="mdi mdi-heart text-danger"></i></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="<?= base_url('templates/assets/libs/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/metismenu/metisMenu.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/simplebar/simplebar.min.js') ?>"></script>
    <script src="<?= base_url('templates/assets/libs/node-waves/waves.min.js') ?>"></script>

    <!-- validation init -->
    <script src="<?= base_url('templates/assets/js/pages/validation.init.js') ?>"></script>

    <!-- App js -->
    <script src="<?= base_url('templates/assets/js/app.js') ?>"></script>

    <script>
    // Custom validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
    </script>
</body>
</html>

<?php $this->load->view('templates/includes/footer') ?>